import { iniciarSesion } from "./login.js";

document.addEventListener("DOMContentLoaded", (e) => {
    //console.log("Iniciando el script sin caché");
    if(location.pathname.endsWith("panel.html")) validarSesion();
});

document.addEventListener("submit", (e) => {
    e.preventDefault();
    if(e.target.id === "form-login") iniciarSesion();
})

function validarSesion() {
    const token = localStorage.getItem("token");
    const iduser = localStorage.getItem("iduser");
    const usuario = localStorage.getItem("usuario");
    if(!token || !iduser || !usuario){
        alert("No tienes permisos para acceder a esta página. Por favor, inicia sesión.");
        location.href = "login.html";
    }else{
        document.getElementById("datos-usuario").innerHTML = `
        <p><strong>Usuario:</strong> ${JSON.parse(usuario)}</p>
        <p><strong>ID:</strong> ${JSON.parse(iduser)}</p>
        <p><strong>Token:</strong> ${token}</p>
        `;
    }
}