"use client";
// Cockpit du professionnel : déroulé | activité | visio + groupe.
// La visio reste toujours au même endroit de l'arbre React : démarrer la séance ne coupe pas l'appel.
import { Alert, Button, Card, Empty, Popconfirm, Space, Tag, message } from "antd";
import {
  AppstoreOutlined, ArrowLeftOutlined, DesktopOutlined, CheckCircleFilled, ClockCircleOutlined, EyeOutlined, PlayCircleOutlined, SendOutlined, UserOutlined,
} from "@ant-design/icons";
import { useParams, useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import AppShell from "@/components/AppShell";
import JitsiRoom from "@/components/JitsiRoom";
import ActivityResults, { aggregate } from "@/components/activities/ActivityResults";
import jwtAxios, { apiError } from "@/lib/jwtAxios";
import { useLiveSession } from "@/lib/useLiveSession";
import { ACTIVITY_LABELS, type EtpAppointment, type ProSession, type Workshop } from "@/lib/etpTypes";

const fmt = (iso?: string) =>
  iso ? new Date(iso).toLocaleString("fr-FR", { weekday: "long", day: "numeric", month: "long", hour: "2-digit", minute: "2-digit" }) : "";

/** Avant le démarrage : choix de l'atelier en cartes + rappel des inscrits. */
function StartSession({ appointmentId, onStarted }: { appointmentId: string; onStarted: () => void }) {
  const [workshops, setWorkshops] = useState<Workshop[] | null>(null);
  const [versionId, setVersionId] = useState<number | null>(null);
  const [starting, setStarting] = useState(false);
  useEffect(() => {
    jwtAxios.get("api/etp/workshops").then((r) => setWorkshops(r.data.data.items)).catch(() => setWorkshops([]));
  }, []);

  const start = async () => {
    setStarting(true);
    try {
      await jwtAxios.post(`api/etp/appointments/${appointmentId}/session`, { workshopVersionId: versionId });
      onStarted();
    } catch (e) {
      message.error(apiError(e));
    } finally {
      setStarting(false);
    }
  };

  return (
    <Card title="1. Choisir l'atelier de cette séance" loading={workshops === null}>
      <p className="sano-muted" style={{ marginTop: 0 }}>
        La visio continue pendant ce choix. Au démarrage, le contenu de l'atelier est figé : les modifications ultérieures n'affecteront pas cette séance.
      </p>
      {workshops?.length === 0 && <Empty description="Aucun atelier dans la bibliothèque" />}
      <div style={{ display: "grid", gap: 8, marginBottom: 16 }}>
        {workshops?.map((w) => (
          <button
            key={w.id}
            className={`sano-workshop-pick ${versionId === w.currentVersionId ? "selected" : ""}`}
            onClick={() => setVersionId(w.currentVersionId)}
          >
            <div style={{ fontWeight: 800, fontSize: 16 }}>{w.title}</div>
            <div className="sano-muted" style={{ fontSize: 13 }}>
              {w.nbActivities} activité(s) · version {w.currentVersion}{w.description ? ` · ${w.description}` : ""}
            </div>
          </button>
        ))}
      </div>
      <Button type="primary" size="large" icon={<PlayCircleOutlined />} disabled={!versionId} loading={starting} onClick={start} block>
        Démarrer la séance
      </Button>
    </Card>
  );
}

export default function CockpitPage() {
  const { appointmentId } = useParams<{ appointmentId: string }>();
  const router = useRouter();
  const { session, setSession, loading, error, reload } = useLiveSession<ProSession>(appointmentId);
  const [appt, setAppt] = useState<EtpAppointment | null>(null);
  const [selected, setSelected] = useState(0);

  useEffect(() => {
    jwtAxios.get("api/etp/appointments").then((r) => setAppt(r.data.data.find((a: EtpAppointment) => String(a.id) === appointmentId) ?? null));
  }, [appointmentId]);

  // Suit l'activité en cours quand elle change.
  useEffect(() => {
    if (!session?.activeActivityId) return;
    const i = session.activities.findIndex((a) => a.id === session.activeActivityId);
    if (i >= 0) setSelected(i);
  }, [session?.activeActivityId, session?.activities]);

  const call = async (path: string, body: object = {}) => {
    try {
      const r = await jwtAxios.post(`api/etp/appointments/${appointmentId}/session/${path}`, body);
      setSession(r.data.data);
    } catch (e) {
      message.error(apiError(e));
    }
  };

  const started = !!session;
  const seq = session?.activities[selected];
  const isActive = !!seq && seq.id === session?.activeActivityId;
  const collecting = !!session?.activeActivityId && session.mode === "send";
  const answeredIds = new Set(session?.answers.map((a) => a.patientProfileId));
  const participants = session?.participants ?? appt?.participants ?? [];
  const done = session ? session.activities.findIndex((a) => a.id === session.activeActivityId) : -1;
  // Disposition adaptative : visio en grand pendant les échanges, réponses en grand pendant une activité envoyée.
  const focus = collecting ? "focus-activity" : "focus-video";
  const openProjection = () => window.open(`/etp/projection/${appointmentId}`, `projection-${appointmentId}`);

  return (
    <AppShell bare>
      {(user) => (
        <div style={{ maxWidth: 1680, margin: "0 auto" }}>
          {/* En-tête */}
          <div style={{ display: "flex", alignItems: "center", gap: 12, flexWrap: "wrap", marginBottom: 16 }}>
            <Button type="text" icon={<ArrowLeftOutlined />} onClick={() => router.push("/etp/seances")}>Mes séances</Button>
            <div style={{ flex: 1, minWidth: 240 }}>
              <h1 style={{ fontSize: 20, margin: 0 }}>{appt?.name ?? session?.title ?? "Séance e-ETP"}</h1>
              <div className="sano-muted" style={{ fontSize: 13 }}>
                {fmt(appt?.appDateStart)}{session ? ` · ${session.workshopTitle} (v${session.workshopVersion})` : ""}
              </div>
            </div>
            {session && <Button icon={<DesktopOutlined />} onClick={openProjection}>Écran de projection</Button>}
            {session && <Button onClick={() => router.push(`/etp/resultats/${appointmentId}`)}>Résultats</Button>}
            <Tag color={session?.status === "live" ? "green" : undefined}>
              {!session ? "Planifiée" : session.status === "live" ? "En cours" : "Terminée"}
            </Tag>
            {session?.status === "live" && (
              <Popconfirm title="Terminer la séance pour tous les participants ?" onConfirm={() => call("end")}>
                <Button danger>Terminer la séance</Button>
              </Popconfirm>
            )}
          </div>
          {error && <Alert type="warning" message={error} style={{ marginBottom: 12 }} />}

          <div className={`sano-cockpit ${focus}`}>
            {/* Colonne 1 : déroulé + groupe */}
            <div className="col-steps sticky">
              {started ? (
              <Card size="small">
                  <div style={{ fontWeight: 800, fontSize: 14, marginBottom: 6 }}>Déroulé</div>
                  {session.activities.map((a, i) => (
                    <button key={a.id} className={`sano-step ${i === selected ? "active" : ""}`} onClick={() => setSelected(i)}>
                      <b>{i + 1}. {a.title || ACTIVITY_LABELS[a.type]}</b>
                      <small>
                        {ACTIVITY_LABELS[a.type] ?? a.type}
                        {a.id === session.activeActivityId ? (session.mode === "send" ? " · envoyée" : " · affichée") : ""}
                      </small>
                    </button>
                  ))}
                  <div className="sano-muted" style={{ fontSize: 12, paddingTop: 8 }}>
                    {done >= 0 ? `Activité ${done + 1} / ${session.activities.length} en cours` : `${session.activities.length} activités`}
                  </div>
                </Card>
              ) : null}
              <Card size="small" title={`Groupe · ${participants.length} inscrit(s)`}>
                {participants.length === 0 && <div className="sano-muted">Aucun patient inscrit.</div>}
                {participants.map((p) => (
                  <div key={p.profileId} style={{ display: "flex", alignItems: "center", gap: 8, padding: "6px 0" }}>
                    {collecting
                      ? answeredIds.has(p.profileId)
                        ? <CheckCircleFilled style={{ color: "#2fa36b" }} />
                        : <ClockCircleOutlined className="sano-muted" />
                      : <UserOutlined className="sano-muted" />}
                    <span style={{ flex: 1 }}>{p.name}</span>
                    {collecting && (
                      <span className="sano-muted" style={{ fontSize: 12 }}>{answeredIds.has(p.profileId) ? "a répondu" : "en attente"}</span>
                    )}
                  </div>
                ))}
              </Card>
            </div>

            {/* Colonne 2 : la visio, en grand (toujours montée au même endroit pour ne pas couper l'appel) */}
            <div className="col-visio">
              <Card size="small" styles={{ body: { padding: 6 } }}>
                <div className="sano-visio-frame">
                  <JitsiRoom appointmentId={appointmentId} displayName={`${user.firstName} ${user.lastName}`} height="100%" />
                </div>
              </Card>
              <div className="sano-muted" style={{ fontSize: 12, marginTop: 8 }}>
                Pour montrer une activité au groupe : ouvrez l'écran de projection et partagez cet onglet dans Jitsi. Ne partagez jamais ce cockpit (noms et réponses individuelles).
              </div>
            </div>

            {/* Colonne 3 : activité sélectionnée et réponses, ou choix de l'atelier */}
            <div className="col-main">
              {!loading && !started && <StartSession appointmentId={appointmentId} onStarted={reload} />}
              {started && seq && (
                <Space direction="vertical" size={16} style={{ width: "100%" }}>
                  <Card>
                    <div style={{ display: "flex", alignItems: "center", gap: 8, marginBottom: 4, flexWrap: "wrap" }}>
                      <Tag color="orange">{selected + 1}</Tag>
                      <h2 style={{ fontSize: 20, margin: 0, flex: 1 }}>{seq.title || ACTIVITY_LABELS[seq.type]}</h2>
                      <Tag>{ACTIVITY_LABELS[seq.type]}</Tag>
                      {isActive && <Tag color="green">manche {session.round}</Tag>}
                    </div>
                    <p style={{ fontSize: 18, fontWeight: 700, margin: "12px 0 16px" }}>{seq.question}</p>
                    {session.status === "live" && (
                      <Space wrap>
                        <Button type={!isActive ? "primary" : "default"} icon={<AppstoreOutlined />} onClick={() => isActive && call("stop")}>
                          Vue globale
                        </Button>
                        <Button type={isActive && session.mode === "display" ? "primary" : "default"} icon={<EyeOutlined />}
                          onClick={() => { openProjection(); call("launch", { activityId: seq.id, mode: "display" }); }}>
                          Afficher au groupe
                        </Button>
                        <Button type={isActive && session.mode === "send" ? "primary" : "default"} icon={<SendOutlined />}
                          onClick={() => call("launch", { activityId: seq.id, mode: "send" })}>
                          {isActive && session.mode === "send" ? "Relancer (nouvelle manche)" : "Envoyer aux participants"}
                        </Button>
                      </Space>
                    )}
                  </Card>

                  {isActive && session.mode === "display" && (
                    <Card>
                      <div style={{ fontWeight: 800, marginBottom: 4 }}>Affichée sur l'écran de projection</div>
                      <p className="sano-muted" style={{ marginTop: 0 }}>
                        Partagez l'onglet « écran de projection » dans Jitsi : les patients voient la question et les propositions, sans répondre.
                      </p>
                      <Button icon={<DesktopOutlined />} onClick={openProjection}>Ouvrir l'écran de projection</Button>
                    </Card>
                  )}

                  {isActive && session.mode === "send" && (
                    <Card
                      title={`Réponses (${session.answers.length}/${session.participants.length})`}
                      extra={seq.type !== "open-question" && (
                        <Button onClick={() => call("share", { texts: aggregate(seq, session.answers).map((o) => `${o.label} : ${o.n}`) })}>
                          Montrer les résultats (anonymes)
                        </Button>
                      )}
                    >
                      <ActivityResults activity={seq} answers={session.answers} total={session.participants.length} />
                    </Card>
                  )}

                  {!isActive && session.status === "live" && (
                    <Card><Empty description="Activité non lancée : les participants voient seulement la visio." /></Card>
                  )}
                  {session.status === "ended" && (
                    <Alert type="info" message="Séance terminée. Les réponses restent consultables."
                      action={<Button size="small" type="primary" onClick={() => router.push(`/etp/resultats/${appointmentId}`)}>Voir les résultats</Button>} />
                  )}
                </Space>
              )}
            </div>

          </div>
        </div>
      )}
    </AppShell>
  );
}
