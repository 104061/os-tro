const notePad = document.querySelector(".macOS_V1_NotePad");

let dragging = false;
let offsetX = 0;
let offsetY = 0;

notePad.addEventListener("mousedown", (e) => {
    dragging = true;

    offsetX = e.clientX - notePad.offsetLeft;
    offsetY = e.clientY - notePad.offsetTop;

    notePad.style.cursor = "grabbing";
});

document.addEventListener("mousemove", (e) => {
    if (!dragging) return;

    notePad.style.left = `${e.clientX - offsetX}px`;
    notePad.style.top = `${e.clientY - offsetY}px`;
});

document.addEventListener("mouseup", () => {
    dragging = false;
    notePad.style.cursor = "grab";
});