"use client";
import { Button, Card, Empty, Tag } from "antd";
import { CalendarOutlined, VideoCameraOutlined } from "@ant-design/icons";
import { useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import jwtAxios from "@/lib/jwtAxios";
import type { EtpAppointment } from "@/lib/etpTypes";

const fmt = (iso: string) => new Date(iso).toLocaleString("fr-FR", { weekday: "long", day: "numeric", month: "long", hour: "2-digit", minute: "2-digit" });

/** Séances e-ETP du profil courant, présentées en cartes comme dans Lovable. */
export default function SeancesList({ isPro, refreshKey = 0 }: { isPro: boolean; refreshKey?: number }) {
  const router = useRouter();
  const [items, setItems] = useState<EtpAppointment[] | null>(null);
  useEffect(() => {
    jwtAxios.get("api/etp/appointments").then((r) => setItems(r.data.data)).catch(() => setItems([]));
  }, [refreshKey]);

  if (items === null) return <Card loading />;
  if (items.length === 0) return <Card><Empty description="Aucune séance e-ETP prévue" /></Card>;

  return (
    <div style={{ display: "grid", gap: 12 }}>
      {items.map((a) => (
        <Card key={a.id} styles={{ body: { display: "flex", alignItems: "center", gap: 16, flexWrap: "wrap", padding: isPro ? 20 : 24 } }}>
          <div className="sano-icon-tile"><CalendarOutlined /></div>
          <div style={{ flex: 1, minWidth: 220 }}>
            <div style={{ fontSize: isPro ? 17 : 20, fontWeight: 800 }}>{a.name}</div>
            <div className="sano-muted" style={{ fontSize: isPro ? 14 : 17 }}>{fmt(a.appDateStart)}</div>
            <div style={{ marginTop: 6, display: "flex", gap: 6, flexWrap: "wrap" }}>
              {isPro && <Tag>{a.nbTaken}/{a.nbPlaces} participants</Tag>}
              {!isPro && a.animator && <Tag>avec {a.animator}</Tag>}
              {a.session?.status === "live" && <Tag color="green">En cours</Tag>}
              {a.session?.status === "ended" && <Tag>Terminée</Tag>}
              {!a.session && <Tag>Planifiée</Tag>}
            </div>
          </div>
          <Button
            type="primary"
            size="large"
            icon={<VideoCameraOutlined />}
            style={isPro ? undefined : { height: 56, fontSize: 18, paddingInline: 28 }}
            onClick={() => router.push(isPro ? `/etp/cockpit/${a.id}` : `/etp/seance/${a.id}`)}
          >
            {isPro ? "Ouvrir le cockpit" : "Rejoindre la séance"}
          </Button>
        </Card>
      ))}
    </div>
  );
}
