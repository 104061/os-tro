const profileButton = document.getElementsByClassName("profile-pic")[0];

if (profileButton) {
    profileButton.addEventListener("click", () => {
        window.location = profileButton.dataset.profileUrl || "forum_account_creation.php";
    });
}

