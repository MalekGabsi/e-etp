"use client";
import { Alert, Button, Card, Form, Input, Typography } from "antd";
import { useState } from "react";
import jwtAxios from "@/lib/jwtAxios";
import Logo from "@/components/Logo";

export default function SignInPage() {
  const [error, setError] = useState<string | null>(null);
  const [loading, setLoading] = useState(false);

  const onFinish = async (values: { email: string; password: string }) => {
    setLoading(true);
    setError(null);
    try {
      const r = await jwtAxios.post("api/login", values);
      localStorage.setItem("token", r.data.token);
      window.location.href = "/etp";
    } catch (e: unknown) {
      const status = (e as { response?: { status?: number } })?.response?.status;
      if (status === 401) setError("Email ou mot de passe incorrect.");
      else if (!status) setError(`Impossible de joindre le serveur (${process.env.NEXT_API_URL}). Le back Symfony est-il lancé ?`);
      else setError(`Erreur du serveur (code ${status}). Regardez le terminal du back.`);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div style={{ minHeight: "100vh", display: "grid", placeItems: "center", background: "#efefff" }}>
      <Card style={{ width: 400 }}>
        <div style={{ display: "flex", justifyContent: "center", marginBottom: 8 }}><Logo height={48} /></div>
        <Typography.Title level={3}>Connexion</Typography.Title>
        <Alert type="info" showIcon style={{ marginBottom: 16 }} message="Prototype — comptes fictifs : pro@demo.fr, alice@demo.fr, bruno@demo.fr (mot de passe demo1234)" />
        {error && <Alert type="error" message={error} style={{ marginBottom: 16 }} />}
        <Form layout="vertical" onFinish={onFinish}>
          <Form.Item name="email" label="Email" rules={[{ required: true, type: "email" }]}>
            <Input size="large" autoComplete="username" />
          </Form.Item>
          <Form.Item name="password" label="Mot de passe" rules={[{ required: true }]}>
            <Input.Password size="large" autoComplete="current-password" />
          </Form.Item>
          <Button type="primary" htmlType="submit" size="large" block loading={loading}>Se connecter</Button>
        </Form>
      </Card>
    </div>
  );
}
