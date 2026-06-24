<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/ForumAuth.php';
require_once __DIR__ . '/../../lib/ForumMediaPaths.php';

$pdo = DB::getConnection();
ForumAuth::startSession();
$currentUser = ForumAuth::currentUser($pdo);
$profileUrl = $currentUser !== null ? 'forum_profile.php' : 'forum_account_creation.php';
$headerAvatarUrl = ForumMediaPaths::forumHeaderAvatarUrl($currentUser);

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

$commentErrors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_body'])) {
	if ($currentUser === null) {
		$commentErrors[] = 'You must be logged in to comment.';
	} else {
		$commentBody = trim((string) $_POST['comment_body']);

		if ($commentBody === '') {
			$commentErrors[] = 'Comment cannot be empty.';
		}

		if (mb_strlen($commentBody) > 2000) {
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

			header('Location: forum_detail.php?id=' . $postId . '#comments');
			exit;
		}
	}
}

$comments = fetchComments($pdo, $postId);
$postMedia = fetchPostMedia($pdo, $postId);
$renderedBodyHtml = sanitizePostBodyHtml((string) $post['body']);

$currentTheme = isset($_COOKIE['forum_theme']) && in_array($_COOKIE['forum_theme'], ['aero','aqua','eco','miku','teto','neru','ussr'], true)
    ? (string) $_COOKIE['forum_theme'] : 'aero';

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
					$node->setAttribute('rel', 'noopener noreferrer');
					if (!$node->hasAttribute('target')) {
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

