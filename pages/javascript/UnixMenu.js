


    const unixInput = document.getElementById("unixInput");

    unixInput.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {

    const command = unixInput.value.trim();

    if (command === "/upgrade") {

    document.querySelector('[unixMenu]').style.display = 'none';
    document.querySelector('[ms-dosMenu]').style.display = 'block';

} else {

    alert("Unknown command: " + command);

}

    unixInput.value = "";
}
});