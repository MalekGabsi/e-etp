"use client";
import { Button, Card, Empty, Tag } from "antd";
import { BookOutlined, PlusOutlined } from "@ant-design/icons";
import { useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import AppShell from "@/components/AppShell";
import PageTitle from "@/components/PageTitle";
import jwtAxios from "@/lib/jwtAxios";
import type { Program } from "@/lib/etpTypes";

export default function ProgrammesPage() {
  const router = useRouter();
  const [programs, setPrograms] = useState<Program[] | null>(null);

  useEffect(() => {
    (async () => {
      const r = await jwtAxios.get("api/etp/programs");
      const full = await Promise.all(r.data.data.items.map((p: Program) => jwtAxios.get(`api/etp/programs/${p.id}`).then((x) => x.data.data)));
      setPrograms(full);
    })().catch(() => setPrograms([]));
  }, []);

  return (
    <AppShell>
      {() => (
        <div style={{ maxWidth: 1024 }}>
          <PageTitle
            title="Programmes pédagogiques"
            subtitle="Programme → ateliers → activités. Un programme se déroule sur plusieurs rendez-vous."
            extra={<Button type="primary" icon={<PlusOutlined />} onClick={() => router.push("/etp/programmes/new")}>Nouveau programme</Button>}
          />
          {programs === null ? <Card loading /> : programs.length === 0 ? <Card><Empty description="Aucun programme" /></Card> : (
            <div style={{ display: "grid", gap: 12 }}>
              {programs.map((p) => (
                <Card key={p.id} styles={{ body: { display: "flex", alignItems: "center", gap: 16, flexWrap: "wrap" } }}>
                  <div className="sano-icon-tile"><BookOutlined /></div>
                  <div style={{ flex: 1, minWidth: 220 }}>
                    <div style={{ fontSize: 18, fontWeight: 800 }}>{p.title}</div>
                    <div className="sano-muted">{p.description}</div>
                    <div style={{ marginTop: 8, display: "flex", gap: 6, flexWrap: "wrap" }}>
                      <Tag>{p.workshops?.length ?? 0} ateliers</Tag>
                      <Tag>{p.workshops?.reduce((n, w) => n + w.nbActivities, 0) ?? 0} activités</Tag>
                    </div>
                  </div>
                  <Button type="primary" onClick={() => router.push(`/etp/programmes/${p.id}`)}>Ouvrir</Button>
                </Card>
              ))}
            </div>
          )}
        </div>
      )}
    </AppShell>
  );
}
