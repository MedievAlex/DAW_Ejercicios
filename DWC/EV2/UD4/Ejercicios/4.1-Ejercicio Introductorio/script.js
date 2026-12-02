let url_servidor = "./servidor-cine.php";

const btnLogin = document.getElementById("btnLogin");
const btnPerfil = document.getElementById("btnPerfil");
const debugCookie = document.getElementById("debugCookie");
const listaPeliculas = document.getElementById("listaPeliculas");

btnLogin.addEventListener("click", function (event) {
    iniciarSesionCookie();
});

btnPerfil.addEventListener("click", function (event) {
    mostrarPerfil();
});

// [ INICIAR SESIÓN ]
// Ejemplo con JSON
async function iniciarSesionJSON() {
    let url = url_servidor + "?action=login&user=user123";

    let resp = await fetch(url);
    let data = await resp.json();

    console.log("ok: " + data.ok);
    console.log("accion: " + data.accion);
    console.log("mensaje: " + data.mensaje);
    console.log("user: " + data.user);
    console.log("cookie_enviada: " + data.cookie_enviada);
    console.log("expira_en_segundos: " + data.expira_en_segundos);

    debugCookie.textContent = data.cookie_enviada;
}

// Ejemplo con Cookie
async function iniciarSesionCookie() {
    let url = url_servidor + "?action=login&user=user123";
    await fetch(url);

    debugCookie.textContent = Cookies.get("cine_session");
}

// [ MOSTRAR PERFIL ]
async function mostrarPerfil() {
    let url = url_servidor + "?user=user123";

    let resp = await fetch(url);
    let data = await resp.json();

    data.peliculas.forEach(titulo => {
        let li_pelicula = document.createElement("li");
        li_pelicula.textContent = titulo;
        listaPeliculas.appendChild(li_pelicula);
    });
}