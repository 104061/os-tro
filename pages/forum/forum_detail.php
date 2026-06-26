<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';
require_once __DIR__ . '/../../lib/ForumTheme.php';
require_once __DIR__ . '/../../lib/ForumCsrf.php';
require_once __DIR__ . '/../../lib/ForumDateTime.php';
require_once __DIR__ . '/../../lib/ForumRateLimit.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);
$profileUrl = $currentUser !== null ? 'forum_profile.php' : 'forum_account_creation.php';
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);
$csrfToken = ForumCsrf::token('detail');

$postId = (int) ($_GET['id'] ?? 0);
if ($postId <= 0) {
	http_response_code(404);
	exit('Post not found.');
}

$post = fetchPost($pdo, $postId);
if ($post === null) {
	http_response_code(404);
	exit('Post not found.');
}
$post['author_avatar_url'] = ForumMediaPaths::forumAvatarUrlFromPath((string) ($post['avatar_path'] ?? ''));
$isPostOwner = $currentUser !== null && (int) $post['user_id'] === (int) $currentUser['id'];

$commentErrors = [];
$flashNotice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!ForumCsrf::validate('detail', (string) ($_POST['csrf_token'] ?? ''))) {
		$commentErrors[] = 'Your session expired. Please refresh the page and try again.';
	} elseif ($currentUser === null) {
		$commentErrors[] = 'You must be logged in to do that.';
	} else {
		$action = (string) ($_POST['detail_action'] ?? 'comment_create');

		if ($action === 'comment_create') {
			if (!ForumRateLimit::check('comment_post', 10, 60)) {
				$commentErrors[] = 'You are commenting too quickly. Please slow down.';
			} else {
				$commentBody = trim((string) ($_POST['comment_body'] ?? ''));

				if ($commentBody === '') {
					$commentErrors[] = 'Comment cannot be empty.';
				} elseif (mb_strlen($commentBody) > 2000) {
					$commentErrors[] = 'Comment is too long (max 2000 characters).';
				}

				if (!$commentErrors) {
					$stmt = $pdo->prepare(
						'INSERT INTO forum_comments (post_id, user_id, body) VALUES (:post_id, :user_id, :body)'
					);
					$stmt->execute([
						':post_id' => $postId,
						':user_id' => (int) $currentUser['id'],
						':body' => $commentBody,
					]);
					$newCommentId = (int) $pdo->lastInsertId();
					header('Location: forum_detail.php?id=' . $postId . '&notice=comment_posted#comment-' . $newCommentId);
					exit;
				}
			}
		} elseif ($action === 'comment_delete') {
			$commentId = (int) ($_POST['comment_id'] ?? 0);
			$stmt = $pdo->prepare(
				'DELETE FROM forum_comments
				 WHERE id = :id AND user_id = :user_id AND post_id = :post_id'
			);
			$stmt->execute([
				':id' => $commentId,
				':user_id' => (int) $currentUser['id'],
				':post_id' => $postId,
			]);
			header('Location: forum_detail.php?id=' . $postId . '&notice=comment_deleted#comments');
			exit;
		} elseif ($action === 'post_delete' && $isPostOwner) {
			$pdo->beginTransaction();
			try {
				$pdo->prepare('DELETE FROM forum_post_media WHERE post_id = :id')
					->execute([':id' => $postId]);
				$pdo->prepare('DELETE FROM forum_comments WHERE post_id = :id')
					->execute([':id' => $postId]);
				$pdo->prepare('DELETE FROM forum_posts WHERE id = :id AND user_id = :user_id')
					->execute([
						':id' => $postId,
						':user_id' => (int) $currentUser['id'],
					]);
				$pdo->commit();
			} catch (Throwable $e) {
				if ($pdo->inTransaction()) {
					$pdo->rollBack();
				}
			}
			header('Location: forum_posts.php?deleted=1');
			exit;
		}
	}
}

switch ((string) ($_GET['notice'] ?? '')) {
	case 'comment_posted':   $flashNotice = 'Comment posted.'; break;
	case 'comment_deleted':  $flashNotice = 'Comment deleted.'; break;
}

$comments = fetchComments($pdo, $postId);
$postMedia = fetchPostMedia($pdo, $postId);
$renderedBodyHtml = sanitizePostBodyHtml((string) $post['body']);

$currentTheme = ForumTheme::current();

include_once __DIR__ . '/forum_detail_view.php';

function fetchPost(PDO $pdo, int $postId): ?array
{
	$stmt = $pdo->prepare(
		'SELECT fp.*, u.username, u.email, p.avatar_path, p.banner_path
		 FROM forum_posts fp
		 INNER JOIN users u ON u.id = fp.user_id
		 LEFT JOIN profiles p ON p.user_id = u.id
		 WHERE fp.id = :id
		 LIMIT 1'
	);
	$stmt->execute([':id' => $postId]);
	$row = $stmt->fetch();

	return $row === false ? null : $row;
}

function fetchComments(PDO $pdo, int $postId): array
{
	$stmt = $pdo->prepare(
		'SELECT fc.*, u.username, p.avatar_path
		 FROM forum_comments fc
		 INNER JOIN users u ON u.id = fc.user_id
		 LEFT JOIN profiles p ON p.user_id = u.id
		 WHERE fc.post_id = :post_id
		 ORDER BY fc.created_at ASC, fc.id ASC'
	);
	$stmt->execute([':post_id' => $postId]);

	$rows = $stmt->fetchAll();
	foreach ($rows as &$row) {
		$row['author_avatar_url'] = ForumMediaPaths::forumAvatarUrlFromPath((string) ($row['avatar_path'] ?? ''));
	}
	unset($row);

	return $rows;
}

function fetchPostMedia(PDO $pdo, int $postId): array
{
	$stmt = $pdo->prepare(
		'SELECT media_path, media_type, mime_type
		 FROM forum_post_media
		 WHERE post_id = :post_id
		 ORDER BY id ASC'
	);
	$stmt->execute([':post_id' => $postId]);

	return $stmt->fetchAll();
}

function sanitizePostBodyHtml(string $html): string
{
	if (trim($html) === '') {
		return '';
	}

	$allowedTags = [
		'p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li',
		'pre', 'code', 'blockquote', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
		'a', 'img', 'span',
	];

	$allowedAttributes = [
		'a' => ['href', 'target', 'rel'],
		'img' => ['src', 'alt', 'title'],
		'span' => ['class'],
	];

	$dom = new DOMDocument('1.0', 'UTF-8');
	$flags = LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR | LIBXML_NOWARNING;
	$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, $flags);

	$xpath = new DOMXPath($dom);
	foreach ($xpath->query('//*') as $node) {
		if (!$node instanceof DOMElement) {
			continue;
		}

		$tag = strtolower($node->tagName);
		if (!in_array($tag, $allowedTags, true)) {
			if ($node->parentNode !== null) {
				$node->parentNode->replaceChild($dom->createTextNode($node->textContent), $node);
			}
			continue;
		}

		$attributesToRemove = [];
		foreach (iterator_to_array($node->attributes ?? []) as $attribute) {
			$name = strtolower($attribute->nodeName);
			$allowed = $allowedAttributes[$tag] ?? [];
			if (!in_array($name, $allowed, true)) {
				$attributesToRemove[] = $name;
				continue;
			}

			$value = trim($attribute->nodeValue);
			if ($tag === 'a' && $name === 'href') {
				if (!preg_match('#^(https?://|mailto:|/|\./|\.\./)#i', $value)) {
					$attributesToRemove[] = $name;
				} else {
					$node->setAttribute('rel', 'noopener noreferrer nofollow');
					$existingTarget = strtolower((string) $node->getAttribute('target'));
					if ($existingTarget !== '_self') {
						$node->setAttribute('target', '_blank');
					}
				}
			}

			if ($tag === 'img' && $name === 'src') {
				$normalizedPath = ForumMediaPaths::normalizeStoredPathFromHtml($value);
				if ($normalizedPath !== null) {
					$node->setAttribute('src', ForumMediaPaths::forumPagePathFromStored($normalizedPath));
				} elseif (!preg_match('#^(https?://|data:image/)#i', $value)) {
					$attributesToRemove[] = $name;
				}
			}
		}

		foreach ($attributesToRemove as $attributeName) {
			$node->removeAttribute($attributeName);
		}
	}

	return (string) $dom->saveHTML();
}

