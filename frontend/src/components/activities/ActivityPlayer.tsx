"use client";
// Ce que voit le patient pour chaque type d'activité. Interface volontairement simple :
// gros boutons, peu de texte, une seule action « Valider ».
import { Button, Input, Space, Typography } from "antd";
import { useState } from "react";
import type { Activity } from "@/lib/etpTypes";

type Props = { activity: Activity; onSubmit: (payload: { choices?: string[]; text?: string }) => Promise<void> };

export default function ActivityPlayer({ activity, onSubmit }: Props) {
  const [choices, setChoices] = useState<string[]>([]);
  const [text, setText] = useState("");
  const [sending, setSending] = useState(false);
  const multiple = activity.type === "quiz" && !!activity.multiple;

  const toggle = (id: string) =>
    setChoices((c) => (multiple ? (c.includes(id) ? c.filter((x) => x !== id) : [...c, id]) : [id]));

  const send = async () => {
    setSending(true);
    try {
      await onSubmit(activity.type === "open-question" ? { text } : { choices });
    } finally {
      setSending(false);
    }
  };

  const canSend = activity.type === "open-question" ? text.trim().length > 0 : choices.length > 0;

  return (
    <Space direction="vertical" size="large" style={{ width: "100%" }}>
      <Typography.Title level={3} style={{ margin: 0 }}>{activity.question}</Typography.Title>
      {multiple && <Typography.Text type="secondary">Plusieurs réponses possibles.</Typography.Text>}

      {activity.type === "open-question" ? (
        <Input.TextArea
          rows={5}
          maxLength={2000}
          value={text}
          onChange={(e) => setText(e.target.value)}
          placeholder="Écrivez votre réponse ici"
          style={{ fontSize: 18 }}
          aria-label="Votre réponse"
        />
      ) : (
        <div style={{ display: "grid", gridTemplateColumns: "repeat(auto-fill, minmax(180px, 1fr))", gap: 12 }}>
          {activity.options?.map((o) => {
            const on = choices.includes(o.id);
            return (
              <Button
                key={o.id}
                type={on ? "primary" : "default"}
                onClick={() => toggle(o.id)}
                aria-pressed={on}
                style={{ height: "auto", minHeight: 72, padding: 16, fontSize: 18, whiteSpace: "normal" }}
              >
                {o.emoji && <span style={{ fontSize: 32, display: "block" }} aria-hidden>{o.emoji}</span>}
                {o.label}
              </Button>
            );
          })}
        </div>
      )}

      <Button type="primary" size="large" block disabled={!canSend} loading={sending} onClick={send} style={{ height: 56, fontSize: 20 }}>
        Valider
      </Button>
    </Space>
  );
}
