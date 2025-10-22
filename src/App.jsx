import { useState } from "react";
import { login, me } from "./api";

export default function App() {
  const [out, setOut] = useState("");

  const doLogin = async () => {
    try {
      await login("admin@lodge.test", "12345678");
      setOut("Login OK");
    } catch (e) {
      setOut("Login FAIL");
    }
  };

  const getMe = async () => {
    try {
      const { data } = await me();
      setOut(JSON.stringify(data));
    } catch (e) {
      setOut("401/403");
    }
  };

  return (
    <div style={{ padding: 24 }}>
      <button onClick={doLogin}>Login</button>{" "}
      <button onClick={getMe}>/api/me</button>
      <pre>{out}</pre>
    </div>
  );
}