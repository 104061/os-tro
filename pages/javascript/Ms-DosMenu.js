let dosStep = 0;

const dosInput = document.getElementById("dosInput");
const dosOutput = document.getElementById("dosOutput");

dosInput.addEventListener("keydown", function(event) {

    if (event.key !== "Enter") return;

    const command = dosInput.value.trim().toUpperCase();

    switch (command) {

        case "UPGRADE":



            dosOutput.innerHTML = `
                <p>
                    Launching Macintosh...
                </p>
            `;

            setTimeout(() => {

                document.querySelector('[ms-dosMenu]').style.display = 'none';
                document.querySelector('[macOS_V1]').style.display = 'block';

                // Auto-show the upgrade dialog after 5 seconds
                setTimeout(() => {
                    if (typeof window.showMacV1UpgradeDialog === 'function') {
                        window.showMacV1UpgradeDialog();
                    }
                }, 5000);

            }, 2000);

            break;

        default:

            dosOutput.innerHTML = `
                <p>
                    Bad command or file name
                </p>
            `;
            break;
    }

    dosInput.value = "";
});