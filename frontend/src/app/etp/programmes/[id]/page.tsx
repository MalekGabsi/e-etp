"use client";
import { Button, Card, Empty, Input, Popconfirm, Select, Space, Tag, message } from "antd";
import { ArrowDownOutlined, ArrowLeftOutlined, ArrowUpOutlined, DeleteOutlined, EditOutlined, PlusOutlined } from "@ant-design/icons";
import { useParams, useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import AppShell from "@/components/AppShell";
import PageTitle from "@/components/PageTitle";
import jwtAxios, { apiError } from "@/lib/jwtAxios";
import type { Program, Workshop } from "@/lib/etpTypes";

/** Fiche programme : infos + ateliers ordonnés (création si id = "new"). */
export default function ProgrammePage() {
  const { id } = useParams<{ id: string }>();
  const router = useRouter();
  const isNew = id === "new";
  const [title, setTitle] = useState("");
  const [description, setDescription] = useState("");
  const [objectives, setObjectives] = useState("");
  const [workshops, setWorkshops] = useState<Workshop[]>([]);
  const [library, setLibrary] = useState<Workshop[]>([]);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    jwtAxios.get("api/etp/workshops").then((r) => setLibrary(r.data.data.items));
    if (isNew) return;
    jwtAxios.get(`api/etp/programs/${id}`).then((r) => {
      const p: Program = r.data.data;
      setTitle(p.title);
      setDescription(p.description ?? "");
      setObjectives(p.objectives.join("\n"));
      setWorkshops(p.workshops ?? []);
    });
  }, [id, isNew]);

  const move = (i: number, d: -1 | 1) => setWorkshops((l) => { const n = [...l]; [n[i], n[i + d]] = [n[i + d], n[i]]; return n; });

  const save = async () => {
    setSaving(true);
    const body = { title, description, objectives: objectives.split("\n"), workshopIds: workshops.map((w) => w.id) };
    try {
      if (isNew) {
        const r = await jwtAxios.post("api/etp/programs", body);
        router.replace(`/etp/programmes/${r.data.data.id}`);
      } else {
        await jwtAxios.put(`api/etp/programs/${id}`, body);
      }
      message.success("Programme enregistré");
    } catch (e) {
      message.error(apiError(e));
    } finally {
      setSaving(false);
    }
  };

  const archive = async () => {
    await jwtAxios.delete(`api/etp/programs/${id}`);
    router.push("/etp/programmes");
  };

  const available = library.filter((w) => !workshops.some((x) => x.id === w.id));

  return (
    <AppShell>
      {() => (
        <div style={{ maxWidth: 1024 }}>
          <Button type="text" icon={<ArrowLeftOutlined />} onClick={() => router.push("/etp/programmes")} style={{ marginBottom: 8 }}>Programmes</Button>
          <PageTitle
            title={isNew ? "Nouveau programme" : title || "Programme"}
            extra={<Space>
              {!isNew && <Popconfirm title="Archiver ce programme ? Les séances passées restent consultables." onConfirm={archive}><Button danger>Archiver</Button></Popconfirm>}
              <Button type="primary" loading={saving} disabled={!title.trim()} onClick={save}>Enregistrer</Button>
            </Space>}
          />
          <Card style={{ marginBottom: 16 }}>
            <Space direction="vertical" style={{ width: "100%" }}>
              <label style={{ fontWeight: 700 }}>Titre</label>
              <Input size="large" value={title} onChange={(e) => setTitle(e.target.value)} placeholder="Ex. Mieux vivre avec son cancer" />
              <label style={{ fontWeight: 700 }}>Description</label>
              <Input.TextArea value={description} onChange={(e) => setDescription(e.target.value)} />
              <label style={{ fontWeight: 700 }}>Objectifs pédagogiques (un par ligne)</label>
              <Input.TextArea rows={3} value={objectives} onChange={(e) => setObjectives(e.target.value)} />
            </Space>
          </Card>

          <Card title={`Ateliers (${workshops.length})`} extra={<Button icon={<PlusOutlined />} onClick={() => router.push("/etp/workshops/new")}>Créer un atelier</Button>}>
            {workshops.length === 0 && <Empty description="Ajoutez des ateliers depuis la bibliothèque" />}
            <div style={{ display: "grid", gap: 8 }}>
              {workshops.map((w, i) => (
                <div key={w.id} style={{ display: "flex", alignItems: "center", gap: 12, border: "1px solid #e4e3f3", borderRadius: 12, padding: 12 }}>
                  <Tag color="orange">{i + 1}</Tag>
                  <div style={{ flex: 1 }}>
                    <div style={{ fontWeight: 800 }}>{w.title}</div>
                    <div className="sano-muted" style={{ fontSize: 13 }}>{w.nbActivities} activité(s) · version {w.currentVersion}</div>
                  </div>
                  <Button size="small" icon={<ArrowUpOutlined />} disabled={i === 0} onClick={() => move(i, -1)} aria-label="Monter" />
                  <Button size="small" icon={<ArrowDownOutlined />} disabled={i === workshops.length - 1} onClick={() => move(i, 1)} aria-label="Descendre" />
                  <Button size="small" icon={<EditOutlined />} onClick={() => router.push(`/etp/workshops/${w.id}`)}>Éditer</Button>
                  <Button size="small" icon={<DeleteOutlined />} onClick={() => setWorkshops((l) => l.filter((x) => x.id !== w.id))} aria-label="Retirer du programme" />
                </div>
              ))}
            </div>
            <Select
              style={{ width: "100%", marginTop: 12 }}
              placeholder="+ Ajouter un atelier de la bibliothèque"
              value={null}
              options={available.map((w) => ({ value: w.id, label: w.title }))}
              onChange={(wid) => { const w = library.find((x) => x.id === wid); if (w) setWorkshops((l) => [...l, w]); }}
            />
            <div className="sano-muted" style={{ fontSize: 13, marginTop: 8 }}>Pensez à enregistrer après avoir modifié la liste.</div>
          </Card>
        </div>
      )}
    </AppShell>
  );
}
