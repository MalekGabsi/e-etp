"use client";
// Création d'une séance e-ETP. SIMULATION de l'agenda Sanomoov : à l'intégration,
// les séances sont créées dans l'agenda existant (acte ETP, modalité Virtuel groupe).
import { DatePicker, Form, Input, InputNumber, Modal, Select, message } from "antd";
import dayjs, { type Dayjs } from "dayjs";
import { useEffect, useState } from "react";
import jwtAxios, { apiError } from "@/lib/jwtAxios";

type Values = { name: string; start: Dayjs; duration: number; nbPlaces: number; patientProfileIds: number[] };

export default function NewSeanceModal({ open, onClose, onCreated }: { open: boolean; onClose: () => void; onCreated: () => void }) {
  const [form] = Form.useForm<Values>();
  const [patients, setPatients] = useState<{ profileId: number; name: string }[]>([]);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (!open) return;
    jwtAxios.get("api/mock/patients").then((r) => setPatients(r.data.data));
    form.setFieldsValue({ start: dayjs().add(1, "hour").startOf("hour"), duration: 90, nbPlaces: 8, patientProfileIds: [] });
  }, [open, form]);

  const submit = async () => {
    const v = await form.validateFields();
    setSaving(true);
    try {
      await jwtAxios.post("api/mock/appointments", { ...v, start: v.start.toISOString() });
      message.success("Séance créée");
      form.resetFields();
      onCreated();
      onClose();
    } catch (e) {
      message.error(apiError(e));
    } finally {
      setSaving(false);
    }
  };

  return (
    <Modal title="Nouvelle séance e-ETP" open={open} onCancel={onClose} onOk={submit} okText="Créer la séance" confirmLoading={saving} destroyOnClose>
      <p className="sano-muted" style={{ marginTop: 0, fontSize: 13 }}>
        Séance collective en visio. L'atelier sera choisi au démarrage, dans le cockpit.
      </p>
      <Form form={form} layout="vertical">
        <Form.Item name="name" label="Titre" rules={[{ required: true, message: "Titre obligatoire" }]}>
          <Input placeholder="Ex. Atelier « Gérer la fatigue »" />
        </Form.Item>
        <Form.Item name="start" label="Date et heure" rules={[{ required: true }]}>
          <DatePicker showTime={{ format: "HH:mm", minuteStep: 5 }} format="DD/MM/YYYY HH:mm" style={{ width: "100%" }} />
        </Form.Item>
        <div style={{ display: "flex", gap: 12 }}>
          <Form.Item name="duration" label="Durée (min)" rules={[{ required: true }]} style={{ flex: 1 }}>
            <InputNumber min={15} max={480} step={15} style={{ width: "100%" }} />
          </Form.Item>
          <Form.Item name="nbPlaces" label="Places" rules={[{ required: true }]} style={{ flex: 1 }}>
            <InputNumber min={1} max={50} style={{ width: "100%" }} />
          </Form.Item>
        </div>
        <Form.Item name="patientProfileIds" label="Patients inscrits">
          <Select mode="multiple" placeholder="Choisir des patients" options={patients.map((p) => ({ value: p.profileId, label: p.name }))} />
        </Form.Item>
      </Form>
    </Modal>
  );
}
