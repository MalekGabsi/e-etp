"use client";
import { Button, Card, Empty, Tag } from "antd";
import { AppstoreOutlined, PlusOutlined } from "@ant-design/icons";
import { useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import AppShell from "@/components/AppShell";
import PageTitle from "@/components/PageTitle";
import jwtAxios from "@/lib/jwtAxios";
import type { Workshop } from "@/lib/etpTypes";

export default function WorkshopsPage() {
  const router = useRouter();
  const [items, setItems] = useState<Workshop[] | null>(null);
  useEffect(() => {
    jwtAxios.get("api/etp/workshops").then((r) => setItems(r.data.data.items)).catch(() => setItems([]));
  }, []);

  return (
    <AppShell>
      {() => (
        <div style={{ maxWidth: 1024 }}>
          <PageTitle
            title="Bibliothèque d'ateliers"
            subtitle="Un atelier peut servir dans plusieurs programmes. Chaque modification crée une nouvelle version."
            extra={<Button type="primary" icon={<PlusOutlined />} onClick={() => router.push("/etp/workshops/new")}>Nouvel atelier</Button>}
          />
          {items === null ? <Card loading /> : items.length === 0 ? <Card><Empty /></Card> : (
            <div style={{ display: "grid", gap: 12 }}>
              {items.map((w) => (
                <Card key={w.id} styles={{ body: { display: "flex", alignItems: "center", gap: 16, flexWrap: "wrap" } }}>
                  <div className="sano-icon-tile"><AppstoreOutlined /></div>
                  <div style={{ flex: 1, minWidth: 220 }}>
                    <div style={{ fontSize: 18, fontWeight: 800 }}>{w.title}</div>
                    <div className="sano-muted">{w.description}</div>
                    <div style={{ marginTop: 8 }}><Tag>{w.nbActivities} activités</Tag><Tag>version {w.currentVersion}</Tag></div>
                  </div>
                  <Button type="primary" onClick={() => router.push(`/etp/workshops/${w.id}`)}>Ouvrir</Button>
                </Card>
              ))}
            </div>
          )}
        </div>
      )}
    </AppShell>
  );
}
