"use client";
// Résultats d'une séance pour le professionnel : par activité (collectif + détail) et par patient
// (ce qui serait versé au dossier du patient dans Sanomoov).
import { Alert, Button, Card, Col, Empty, Row, Select, Statistic, Table, Tabs, Tag } from "antd";
import { ArrowLeftOutlined } from "@ant-design/icons";
import { useParams, useRouter } from "next/navigation";
import { useEffect, useMemo, useState } from "react";
import AppShell from "@/components/AppShell";
import PageTitle from "@/components/PageTitle";
import ActivityResults from "@/components/activities/ActivityResults";
import jwtAxios from "@/lib/jwtAxios";
import { ACTIVITY_LABELS, type Activity, type Attempt } from "@/lib/etpTypes";

type Results = {
  title: string;
  workshopTitle: string;
  workshopVersion: number;
  status: "live" | "ended";
  startedAt: string | null;
  endedAt: string | null;
  activities: Activity[];
  participants: { profileId: number; name: string }[];
  attempts: Attempt[];
};

const fmt = (iso: string | null) => (iso ? new Date(iso).toLocaleString("fr-FR", { dateStyle: "long", timeStyle: "short" }) : "—");

/** Dernière réponse de chaque patient pour une activité (toutes manches confondues). */
function latestByPatient(attempts: Attempt[], activityId: string): Attempt[] {
  const last = new Map<number, Attempt>();
  for (const t of attempts) if (t.activityId === activityId && t.patientProfileId !== null) last.set(t.patientProfileId, t);
  return [...last.values()];
}

const scoreTag = (s: number | null) => (s === null ? <Tag>non corrigé</Tag> : s === 1 ? <Tag color="green">juste</Tag> : <Tag color="orange">à revoir</Tag>);

export default function ResultatsPage() {
  const { appointmentId } = useParams<{ appointmentId: string }>();
  const router = useRouter();
  const [data, setData] = useState<Results | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [patientId, setPatientId] = useState<number | null>(null);

  useEffect(() => {
    jwtAxios.get(`api/etp/appointments/${appointmentId}/session/results`)
      .then((r) => { setData(r.data.data); setPatientId(r.data.data.participants[0]?.profileId ?? null); })
      .catch((e) => setError(e?.response?.status === 403 ? "Seul l'animateur de la séance peut voir ses résultats." : "Résultats introuvables : la séance n'a peut-être pas été démarrée."));
  }, [appointmentId]);

  const stats = useMemo(() => {
    if (!data) return null;
    const launched = new Set(data.attempts.map((t) => t.activityId)).size;
    const answered = new Set(data.attempts.map((t) => t.patientProfileId)).size;
    return { launched, answered };
  }, [data]);

  return (
    <AppShell>
      {() => (
        <div style={{ maxWidth: 1100 }}>
          <Button type="text" icon={<ArrowLeftOutlined />} onClick={() => router.push("/etp/seances")} style={{ marginBottom: 8 }}>Mes séances</Button>
          {error && <Alert type="warning" message={error} />}
          {!data && !error && <Card loading />}
          {data && stats && (
            <>
              <PageTitle
                title={`Résultats · ${data.title}`}
                subtitle={`${data.workshopTitle} (v${data.workshopVersion}) · démarrée le ${fmt(data.startedAt)}${data.endedAt ? ` · terminée le ${fmt(data.endedAt)}` : " · en cours"}`}
              />
              <Row gutter={16} style={{ marginBottom: 16 }}>
                <Col xs={12} md={6}><Card><Statistic title="Inscrits" value={data.participants.length} /></Card></Col>
                <Col xs={12} md={6}><Card><Statistic title="Ont répondu" value={stats.answered} suffix={`/ ${data.participants.length}`} /></Card></Col>
                <Col xs={12} md={6}><Card><Statistic title="Activités réalisées" value={stats.launched} suffix={`/ ${data.activities.length}`} /></Card></Col>
                <Col xs={12} md={6}><Card><Statistic title="Réponses enregistrées" value={data.attempts.length} /></Card></Col>
              </Row>

              <Tabs
                items={[
                  {
                    key: "activites",
                    label: "Par activité",
                    children: (
                      <div style={{ display: "grid", gap: 16 }}>
                        {data.activities.map((a, i) => {
                          const answers = latestByPatient(data.attempts, a.id);
                          const rounds = new Set(data.attempts.filter((t) => t.activityId === a.id).map((t) => t.round)).size;
                          return (
                            <Card key={a.id} title={<span><Tag color="orange">{i + 1}</Tag>{a.title || ACTIVITY_LABELS[a.type]}</span>}
                              extra={<span><Tag>{ACTIVITY_LABELS[a.type]}</Tag>{rounds > 1 && <Tag>{rounds} manches</Tag>}</span>}>
                              <p style={{ fontWeight: 700, fontSize: 16, marginTop: 0 }}>{a.question}</p>
                              {answers.length === 0
                                ? <Empty description="Activité non lancée ou sans réponse" image={Empty.PRESENTED_IMAGE_SIMPLE} />
                                : <ActivityResults activity={a} answers={answers} total={data.participants.length} />}
                            </Card>
                          );
                        })}
                      </div>
                    ),
                  },
                  {
                    key: "patients",
                    label: "Par patient",
                    children: (
                      <Card>
                        <div style={{ display: "flex", gap: 12, alignItems: "center", marginBottom: 16, flexWrap: "wrap" }}>
                          <b>Patient :</b>
                          <Select style={{ width: 280 }} value={patientId} onChange={setPatientId}
                            options={data.participants.map((p) => ({ value: p.profileId, label: p.name }))} />
                        </div>
                        <Alert type="info" showIcon style={{ marginBottom: 16 }}
                          message="Ces réponses sont des données de santé. Dans Sanomoov, elles pourraient être versées au dossier du patient (à valider avec le référent RGPD)." />
                        <Table
                          rowKey="id"
                          pagination={false}
                          dataSource={data.activities.map((a, i) => {
                            const mine = data.attempts.filter((t) => t.activityId === a.id && t.patientProfileId === patientId);
                            const last = mine.at(-1);
                            return { id: a.id, n: i + 1, activity: a.title || ACTIVITY_LABELS[a.type], type: ACTIVITY_LABELS[a.type], answer: last?.summary, score: last?.score ?? null, tries: mine.length, has: !!last };
                          })}
                          columns={[
                            { title: "#", dataIndex: "n", width: 48 },
                            { title: "Activité", dataIndex: "activity", render: (v, r) => <><b>{v}</b><div className="sano-muted" style={{ fontSize: 12 }}>{r.type}</div></> },
                            { title: "Réponse", dataIndex: "answer", render: (v, r) => (r.has ? v : <span className="sano-muted">Pas de réponse</span>) },
                            { title: "Résultat", dataIndex: "score", width: 120, render: (v, r) => (r.has ? scoreTag(v) : null) },
                            { title: "Envois", dataIndex: "tries", width: 80 },
                          ]}
                        />
                      </Card>
                    ),
                  },
                ]}
              />
            </>
          )}
        </div>
      )}
    </AppShell>
  );
}
