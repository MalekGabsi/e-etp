"use client";
import { Button, Card, Empty, Tag } from "antd";
import { BarChartOutlined, CalendarOutlined, VideoCameraOutlined } from "@ant-design/icons";
import { useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import jwtAxios from "@/lib/jwtAxios";
import type { EtpAppointment } from "@/lib/etpTypes";

const fmt = (iso: string) => new Date(iso).toLocaleString("fr-FR", { weekday: "long", day: "numeric", month: "long", hour: "2-digit", minute: "2-digit" });

/** Une séance est passée si elle est terminée, ou si sa date est dépassée sans avoir été démarrée. */
export const isPast = (a: EtpAppointment) =>
  a.session?.status === "ended" || (!a.session && new Date(a.appDateEnd).getTime() < Date.now());

type Props = { isPro: boolean; refreshKey?: number; filter?: "upcoming" | "past"; emptyText?: string; limit?: number };

/** Séances e-ETP du profil courant, présentées en cartes comme dans Lovable. */
export default function SeancesList({ isPro, refreshKey = 0, filter = "upcoming", emptyText, limit }: Props) {
  const router = useRouter();
  const [all, setAll] = useState<EtpAppointment[] | null>(null);
  useEffect(() => {
    jwtAxios.get("api/etp/appointments").then((r) => setAll(r.data.data)).catch(() => setAll([]));
  }, [refreshKey]);

  if (all === null) return <Card loading />;
  let items = all.filter((a) => (filter === "past" ? isPast(a) : !isPast(a)));
  if (filter === "past") items = [...items].reverse(); // plus récentes d'abord
  if (limit) items = items.slice(0, limit);
  if (items.length === 0) {
    return <Card><Empty description={emptyText ?? (filter === "past" ? "Aucune séance passée" : "Aucune séance à venir")} /></Card>;
  }

  return (
    <div style={{ display: "grid", gap: 12 }}>
      {items.map((a) => {
        const past = isPast(a);
        const done = a.session?.status === "ended";
        return (
          <Card key={a.id} styles={{ body: { display: "flex", alignItems: "center", gap: 16, flexWrap: "wrap", padding: isPro ? 20 : 24 } }}
            style={past ? { background: "#fafaff" } : undefined}>
            <div className="sano-icon-tile" style={past ? { color: "#5b5880" } : undefined}><CalendarOutlined /></div>
            <div style={{ flex: 1, minWidth: 220 }}>
              <div style={{ fontSize: isPro ? 17 : 20, fontWeight: 800 }}>{a.name}</div>
              <div className="sano-muted" style={{ fontSize: isPro ? 14 : 17 }}>{fmt(a.appDateStart)}</div>
              <div style={{ marginTop: 6, display: "flex", gap: 6, flexWrap: "wrap" }}>
                {isPro && <Tag>{a.nbTaken}/{a.nbPlaces} participants</Tag>}
                {!isPro && a.animator && <Tag>avec {a.animator}</Tag>}
                {a.session?.status === "live" && <Tag color="green">En cours</Tag>}
                {done && <Tag>Terminée</Tag>}
                {!a.session && !past && <Tag>Planifiée</Tag>}
                {!a.session && past && <Tag color="default">Non réalisée</Tag>}
              </div>
            </div>
            {!past && (
              <Button type="primary" size="large" icon={<VideoCameraOutlined />}
                style={isPro ? undefined : { height: 56, fontSize: 18, paddingInline: 28 }}
                onClick={() => router.push(isPro ? `/etp/cockpit/${a.id}` : `/etp/seance/${a.id}`)}>
                {isPro ? "Ouvrir le cockpit" : "Rejoindre la séance"}
              </Button>
            )}
            {past && isPro && done && (
              <Button size="large" icon={<BarChartOutlined />} onClick={() => router.push(`/etp/resultats/${a.id}`)}>
                Voir les résultats
              </Button>
            )}
          </Card>
        );
      })}
    </div>
  );
}
