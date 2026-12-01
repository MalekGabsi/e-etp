"use client";
// Éditeur d'une activité. Pour ajouter un format : ajouter un cas ici, dans ActivityPlayer
// et dans ActivityResults, puis une classe PHP dans backend/src/Service/Etp/Activity.
import { Button, Checkbox, Input, Space, Switch } from "antd";
import { DeleteOutlined, PlusOutlined } from "@ant-design/icons";
import type { Activity, ActivityOption } from "@/lib/etpTypes";

const newId = () => Math.random().toString(36).slice(2, 8);

export function emptyActivity(type: string): Activity {
  const base = { id: newId(), type, title: "", question: "" };
  if (type === "open-question") return base;
  const options: ActivityOption[] = [
    { id: newId(), label: "" },
    { id: newId(), label: "" },
  ];
  return type === "quiz" ? { ...base, options, multiple: false, correct: [] } : { ...base, options };
}

export default function ActivityEditor({ value, onChange }: { value: Activity; onChange: (a: Activity) => void }) {
  const set = (patch: Partial<Activity>) => onChange({ ...value, ...patch });
  const setOption = (i: number, patch: Partial<ActivityOption>) =>
    set({ options: value.options?.map((o, j) => (j === i ? { ...o, ...patch } : o)) });
  const hasEmoji = value.type === "emotions" || value.type === "photolangage";

  return (
    <Space direction="vertical" style={{ width: "100%" }}>
      <Input placeholder="Titre (visible dans le déroulé)" value={value.title} onChange={(e) => set({ title: e.target.value })} />
      <Input.TextArea placeholder="Question posée aux participants" value={value.question} onChange={(e) => set({ question: e.target.value })} />

      {value.type === "quiz" && (
        <Space>
          <Switch checked={!!value.multiple} onChange={(multiple) => set({ multiple })} /> Plusieurs bonnes réponses
        </Space>
      )}

      {value.options?.map((o, i) => (
        <Space key={o.id} style={{ width: "100%" }}>
          {value.type === "quiz" && (
            <Checkbox
              checked={value.correct?.includes(o.id)}
              onChange={(e) => {
                const others = (value.correct ?? []).filter((c) => c !== o.id);
                set({ correct: e.target.checked ? (value.multiple ? [...others, o.id] : [o.id]) : others });
              }}
            >
              juste
            </Checkbox>
          )}
          {hasEmoji && (
            <Input style={{ width: 64 }} placeholder="🙂" value={o.emoji} onChange={(e) => setOption(i, { emoji: e.target.value })} />
          )}
          <Input placeholder={`Proposition ${i + 1}`} value={o.label} onChange={(e) => setOption(i, { label: e.target.value })} style={{ width: 320 }} />
          <Button
            icon={<DeleteOutlined />}
            aria-label="Supprimer la proposition"
            disabled={(value.options?.length ?? 0) <= 2}
            onClick={() => set({ options: value.options?.filter((_, j) => j !== i), correct: value.correct?.filter((c) => c !== o.id) })}
          />
        </Space>
      ))}
      {value.options && (
        <Button icon={<PlusOutlined />} onClick={() => set({ options: [...(value.options ?? []), { id: newId(), label: "" }] })}>
          Ajouter une proposition
        </Button>
      )}
    </Space>
  );
}
