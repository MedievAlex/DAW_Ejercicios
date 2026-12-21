let url_servidor = "http://localhost:3000";

const username = document.getElementById("username");
const password = document.getElementById("password");

btnLogin.addEventListener("click", function (event) {
    iniciarSesion();
});

// [ INICIAR SESIÓN: usando POST ]
async function iniciarSesion() {
    let url = url_servidor + "/login";
    let data = [{
        "username": username,
        "password": password
    }];
    // username, password

    let response = await fetch(url, { // Peticion al servidor
        method: "POST", // Metodo de peticion
        headers: { "Content-type": "aplication/json" },
        credentias: "include", // Obtiene la Cookie del navegador
        body: JSON.stringify(data) // Contenido
    });

    const result = await response.json();
    return result;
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

    // window.location.href = "URL"; Redirige al URL 
    // window.location.replace("URL"); Redirige al URL 

}