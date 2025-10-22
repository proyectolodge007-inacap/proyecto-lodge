import axios from "axios";

export const api = axios.create({
  baseURL: "http://127.0.0.1:8000",
  withCredentials: true, // envia/recibe cookies
  headers: { Accept: "application/json" },
});

// flujo de login Sanctum
export async function login(email, password) {
  await api.get("/sanctum/csrf-cookie"); // 1) CSRF
  return api.post("/login", { email, password }); // 2) login (web)
}

export function me() {
  return api.get("/api/me"); // 3) recurso protegido
}