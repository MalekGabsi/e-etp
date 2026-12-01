"use client";
// Restitution des réponses côté pro : agrégats anonymes (projetables) + détail nominatif (privé).
import { Progress, Space, Table, Tag, Typography } from "antd";
import type { Activity, Attempt } from "@/lib/etpTypes";

export function aggregate(activity: Activity, answers: Attempt[]) {
  return (activity.options ?? []).map((o) => {
    const n = answers.filter((a) => a.payload?.choices?.includes(o.id)).length;
    return { ...o, n, pct: answers.length ? Math.round((n * 100) / answers.length) : 0 };
  });
}

export default function ActivityResults({ activity, answers, total }: { activity: Activity; answers: Attempt[]; total: number }) {
  return (
    <Space direction="vertical" style={{ width: "100%" }}>
      <Typography.Text strong>{answers.length} / {total} réponse(s)</Typography.Text>

      {activity.type !== "open-question" &&
        aggregate(activity, answers).map((o) => (
          <div key={o.id}>
            <span>{o.emoji} {o.label}</span>{" "}
            {activity.type === "quiz" && activity.correct?.includes(o.id) && <Tag color="green">bonne réponse</Tag>}
            <Progress percent={o.pct} format={() => `${o.n}`} />
          </div>
        ))}

      <Typography.Text type="secondary">Détail privé (ne pas partager à l'écran)</Typography.Text>
      <Table
        size="small"
        rowKey="id"
        pagination={false}
        dataSource={answers}
        columns={[
          { title: "Participant", dataIndex: "patientName" },
          { title: "Réponse", dataIndex: "summary" },
          {
            title: "Résultat",
            dataIndex: "score",
            render: (s: number | null) => (s === null ? "—" : s === 1 ? <Tag color="green">juste</Tag> : <Tag>à revoir</Tag>),
          },
        ]}
      />
    </Space>
  );
}
