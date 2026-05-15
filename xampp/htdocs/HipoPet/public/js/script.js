const params = new URLSearchParams(window.location.search);
const errorBox = document.getElementById("error");

if (errorBox && params.get("error") === "credenciales") {
    errorBox.textContent = "Usuario o contraseña incorrectos";
}
