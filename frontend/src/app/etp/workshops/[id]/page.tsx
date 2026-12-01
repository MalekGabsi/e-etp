"use client";
import { Button, Card, Dropdown, Empty, Input, Space, Tag, Typography, message } from "antd";
import { ArrowDownOutlined, ArrowUpOutlined, DeleteOutlined, PlusOutlined } from "@ant-design/icons";
import { useParams, useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import AppShell from "@/components/AppShell";
import ActivityEditor, { emptyActivity } from "@/components/activities/ActivityEditor";
import jwtAxios, { apiError } from "@/lib/jwtAxios";
import { ACTIVITY_LABELS, type Activity, type Workshop } from "@/lib/etpTypes";

/** Création (id = "new") ou édition d'un atelier. Chaque enregistrement crée une nouvelle version. */
export default function WorkshopPage() {
  const { id } = useParams<{ id: string }>();
  const router = useRouter();
  const isNew = id === "new";
  const [title, setTitle] = useState("");
  const [description, setDescription] = useState("");
  const [version, setVersion] = useState<number | null>(null);
  const [activities, setActivities] = useState<Activity[]>([]);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (isNew) return;
    jwtAxios.get(`api/etp/workshops/${id}`).then((r) => {
      const w: Workshop = r.data.data;
      setTitle(w.title);
      setDescription(w.description ?? "");
      setVersion(w.currentVersion);
      setActivities(w.activities ?? []);
    });
  }, [id, isNew]);

  const move = (i: number, d: -1 | 1) =>
    setActivities((list) => {
      const next = [...list];
      [next[i], next[i + d]] = [next[i + d], next[i]];
      return next;
    });

  const save = async () => {
    setSaving(true);
    try {
      if (isNew) {
        const r = await jwtAxios.post("api/etp/workshops", { title, description, activities });
        message.success("Atelier créé");
        router.replace(`/etp/workshops/${r.data.data.id}`);
      } else {
        await jwtAxios.put(`api/etp/workshops/${id}`, { title, description });
        const r = await jwtAxios.post(`api/etp/workshops/${id}/versions`, { activities });
        setVersion(r.data.data.currentVersion);
        message.success(`Version ${r.data.data.currentVersion} enregistrée`);
      }
    } catch (e) {
      message.error(apiError(e));
    } finally {
      setSaving(false);
    }
  };

  return (
    <AppShell>
      {() => (
        <Space direction="vertical" size="large" style={{ width: "100%", maxWidth: 1024 }}>
          <Space>
            <Button type="text" onClick={() => router.push("/etp/workshops")}>← Bibliothèque d'ateliers</Button>
          </Space>
          <Space align="center">
            <Typography.Title level={2} style={{ margin: 0, fontWeight: 900 }}>{isNew ? "Nouvel atelier" : title || "Atelier"}</Typography.Title>
            {version && <Tag color="orange">version {version}</Tag>}
          </Space>
          <Card>
            <Space direction="vertical" style={{ width: "100%" }}>
              <Input size="large" placeholder="Titre de l'atelier" value={title} onChange={(e) => setTitle(e.target.value)} />
              <Input.TextArea placeholder="Description" value={description} onChange={(e) => setDescription(e.target.value)} />
            </Space>
          </Card>

          <Typography.Title level={4}>Déroulé ({activities.length} activité(s))</Typography.Title>
          {activities.length === 0 && <Empty description="Ajoutez une première activité" />}
          {activities.map((a, i) => (
            <Card
              key={a.id}
              size="small"
              title={<Space><Tag color="orange">{i + 1}</Tag>{ACTIVITY_LABELS[a.type] ?? a.type}</Space>}
              extra={
                <Space>
                  <Button size="small" icon={<ArrowUpOutlined />} disabled={i === 0} onClick={() => move(i, -1)} aria-label="Monter" />
                  <Button size="small" icon={<ArrowDownOutlined />} disabled={i === activities.length - 1} onClick={() => move(i, 1)} aria-label="Descendre" />
                  <Button size="small" danger icon={<DeleteOutlined />} onClick={() => setActivities((l) => l.filter((_, j) => j !== i))} aria-label="Supprimer" />
                </Space>
              }
            >
              <ActivityEditor value={a} onChange={(v) => setActivities((l) => l.map((x, j) => (j === i ? v : x)))} />
            </Card>
          ))}

          <Space>
            <Dropdown
              menu={{
                items: Object.entries(ACTIVITY_LABELS).map(([key, label]) => ({ key, label })),
                onClick: ({ key }) => setActivities((l) => [...l, emptyActivity(key)]),
              }}
            >
              <Button icon={<PlusOutlined />}>Ajouter une activité</Button>
            </Dropdown>
            <Button type="primary" loading={saving} disabled={!title.trim()} onClick={save}>
              {isNew ? "Créer l'atelier" : "Enregistrer une nouvelle version"}
            </Button>
          </Space>
        </Space>
      )}
    </AppShell>
  );
}
