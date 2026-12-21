import { createServer } from "node:http";
import { randomUUID } from "node:crypto";

const PORT = 3000;
const ORIGIN = "http://localhost:5173";
const USERS = [
  {
    username: "misty",
    password: "water123",
    name: "Misty",
    favoritePokemon: ["Starmie", "Psyduck", "Gyarados"]
  },
  {
    username: "brock",
    password: "rock123",
    name: "Brock",
    favoritePokemon: ["Onix", "Geodude", "Vulpix"]
  },
  {
    username: "ash",
    password: "pikachu123",
    name: "Ash Ketchum",
    favoritePokemon: ["Pikachu", "Charizard", "Greninja"]
  }
];
const sessions = new Map();

function sendJson(res, statusCode, payload) {
  res.writeHead(statusCode, {
    "Content-Type": "application/json; charset=utf-8",
    "Access-Control-Allow-Origin": ORIGIN,
    "Access-Control-Allow-Credentials": "true"
  });
  res.end(JSON.stringify(payload));
}

function parseCookies(cookieHeader) {
  if (!cookieHeader) {
    return {};
  }

  return cookieHeader
    .split(";")
    .map((pair) => pair.trim())
    .filter(Boolean)
    .reduce((cookies, pair) => {
      const separatorIndex = pair.indexOf("=");
      if (separatorIndex === -1) {
        return cookies;
      }

      const key = pair.slice(0, separatorIndex);
      const value = pair.slice(separatorIndex + 1);
      cookies[key] = value;
      return cookies;
    }, {});
}

const server = createServer((req, res) => {
  if (req.method === "OPTIONS") {
    res.writeHead(204, {
      "Access-Control-Allow-Origin": ORIGIN,
      "Access-Control-Allow-Credentials": "true",
      "Access-Control-Allow-Headers": "Content-Type",
      "Access-Control-Allow-Methods": "GET, POST, OPTIONS"
    });
    res.end();
    return;
  }

  if (req.method === "GET" && req.url === "/session") {
    const cookies = parseCookies(req.headers.cookie);
    const user = sessions.get(cookies.sessionId);
    if (!user) {
      sendJson(res, 401, { error: "No autenticado" });
      return;
    }

    sendJson(res, 200, {
      message: "Sesión válida",
      user
    });
    return;
  }

  if (req.method !== "POST" || req.url !== "/login") {
    sendJson(res, 200, { log: "Servidor en marcha" });
    return;
  }

  let rawBody = "";
  req.on("data", (chunk) => {
    rawBody += chunk;
  });

  req.on("end", () => {
    try {
      const body = JSON.parse(rawBody || "{}");
      const { username, password } = body;

      if (!username || !password) {
        sendJson(res, 400, { error: "Faltan credenciales" });
        return;
      }

      const matchedUser = USERS.find(
        (user) => user.username === username && user.password === password
      );
      if (!matchedUser) {
        sendJson(res, 401, { error: "Usuario o contraseña incorrectos" });
        return;
      }

      const sessionId = randomUUID();
      const safeUser = {
        username: matchedUser.username,
        name: matchedUser.name,
        favoritePokemon: matchedUser.favoritePokemon
      };
      sessions.set(sessionId, safeUser);
      const expiresAt = new Date(Date.now() + 20 * 1000).toUTCString();

      res.setHeader(
        "Set-Cookie",
        `sessionId=${sessionId}; HttpOnly; Path=/; Max-Age=20; Expires=${expiresAt}; SameSite=Lax`
      );
      sendJson(res, 200, {
        message: "Login correcto",
        user: safeUser
      });
    } catch {
      sendJson(res, 400, { error: "JSON inválido" });
    }
  });
});

server.listen(PORT, () => {
  console.log(`Mock server listo en http://localhost:${PORT}`);
});
