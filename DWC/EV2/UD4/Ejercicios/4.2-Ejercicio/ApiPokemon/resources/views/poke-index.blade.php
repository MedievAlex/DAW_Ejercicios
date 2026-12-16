<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ariketa 2 - Login con cookies (Vite)</title>
    <link rel="stylesheet" href="/resources/css/style.css">
    @vite(["resources/css/style.css", "resources/js/main.js"]);
  </head>
  <body>
    <main class="container">
      <h1>Ariketa 2: Login + Cookies</h1>
      <p class="intro">
        Objetivo: enviar una petición de login al servidor con JavaScript moderno
        (<code>fetch</code>, <code>async/await</code>, <code>type="module"</code>).
      </p>

      <form id="login-form" class="card" novalidate>
        <label for="username">Usuario</label>
        <input id="username" name="username" type="text" required />

        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" required />

        <button type="submit">Iniciar sesión</button>
      </form>

      <section class="card">
        <h2>Resultado</h2>
        <pre id="result">Esperando petición...</pre>
      </section>
    </main>

    <script type="module" src="/resources/js/main.js"></script>
  </body>
</html>
