let dosStep = 0;

const dosInput = document.getElementById("dosInput");
const dosOutput = document.getElementById("dosOutput");

dosInput.addEventListener("keydown", function(event) {

    if (event.key !== "Enter") return;

    const command = dosInput.value.trim().toUpperCase();

    switch (command) {

        case "HELP MSDOS":

            dosOutput.innerHTML = `
                <p>
                    MS-DOS is a command line operating system.<br>
                    Try using DIR to view files.
                </p>
            `;

            dosStep = 1;
            break;

        case "DIR":

            if (dosStep < 1) {
                dosOutput.innerHTML = `
                    <p>
                        Try HELP MSDOS first.
                    </p>
                `;
                break;
            }

            dosOutput.innerHTML = `
                <p>
                    Volume in drive C has no label.<br><br>

                    Directory of C:\\<br><br>

                    DOS\\<br>
                    GAMES\\<br>
                    DOCS\\<br>
                    WINDOWS.EXE
                </p>
            `;

            dosStep = 2;
            break;

        case "UPGRADE":

            if (dosStep < 2) {
                dosOutput.innerHTML = `
                    <p>
                        Learn DOS first.<br>
                        Use HELP MSDOS and DIR.
                    </p>
                `;
                break;
            }

            dosOutput.innerHTML = `
                <p>
                    Launching Macintosh...
                </p>
            `;

            setTimeout(() => {

                document.querySelector('[ms-dosMenu]').style.display = 'none';
                document.querySelector('[macOS_V1]').style.display = 'block';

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