let url_servidor = "http://localhost:3000";

const username = document.getElementById("username");
const password = document.getElementById("password");
const estado = document.getElementById("estado");
const debugCookie = document.getElementById("debugCookie");
const listaPeliculas = document.getElementById("listaPeliculas");

btnLogin.addEventListener("click", function (event) {
    iniciarSesionCookie();
});

btnPerfil.addEventListener("click", function (event) {
    mostrarPerfil();
});

// [ INICIAR SESIÓN ]
async function iniciarSesionCookie() {
    let url = url_servidor + "?action=login&user=user123";

    let resp = await fetch(url);
    let data = await resp.json();

    estado.textContent = data.mensaje + ".";
    listaPeliculas.innerHTML = "";

    debugCookie.textContent = Cookies.get("cine_session");
}

// [ MOSTRAR PERFIL ]
async function mostrarPerfil() {
    let url = url_servidor + "?action=perfil&user=user123";

    let resp = await fetch(url);
    let data = await resp.json();

    if (data.mensaje) {
        estado.textContent = data.mensaje + ".";
    } else {
        estado.textContent = "Películas cargadas.";
    }

    listaPeliculas.innerHTML = "";

    data.peliculas.forEach(titulo => {
        let li_pelicula = document.createElement("li");
        li_pelicula.textContent = titulo;
        listaPeliculas.appendChild(li_pelicula);
    });
}