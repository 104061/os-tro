function startWaitForSeconds() {
    setTimeout(() => {
        document.querySelector('[bootMenu]').style.display = 'none';
        document.querySelector('[unixMenu]').style.display = 'block';
    }, 5000);
}

startWaitForSeconds();