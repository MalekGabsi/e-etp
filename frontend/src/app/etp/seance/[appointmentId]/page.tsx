"use client";
// Écran patient, repris de Lovable : en-tête simple, visio, puis l'activité quand le pro l'envoie.
import { Alert, Button, Card, Result, Tag, message } from "antd";
import { useParams, useRouter } from "next/navigation";
import { useState } from "react";
import AppShell from "@/components/AppShell";
import JitsiRoom from "@/components/JitsiRoom";
import ActivityPlayer from "@/components/activities/ActivityPlayer";
import jwtAxios, { apiError } from "@/lib/jwtAxios";
import { useLiveSession } from "@/lib/useLiveSession";
import type { PatientSession } from "@/lib/etpTypes";

export default function SeancePage() {
  const { appointmentId } = useParams<{ appointmentId: string }>();
  const router = useRouter();
  const { session, error, reload } = useLiveSession<PatientSession>(appointmentId);
  const [editing, setEditing] = useState(false);

  const submit = async (payload: object) => {
    try {
      await jwtAxios.post(`api/etp/appointments/${appointmentId}/session/answers`, { clientId: crypto.randomUUID(), payload });
      setEditing(false);
      message.success("Réponse envoyée au professionnel");
      await reload();
    } catch (e) {
      message.error(apiError(e) + " Votre réponse n'a pas été enregistrée, réessayez.");
    }
  };

  const activity = session?.activeActivity;
  const answered = (session?.myAnswers.length ?? 0) > 0;

  return (
    <AppShell bare>
      {(user) => (
        <div style={{ margin: -16 }}>
          <header className="sano-header" style={{ height: "auto", padding: "12px 16px" }}>
            <div style={{ display: "flex", alignItems: "center", gap: 12, minWidth: 0 }}>
              <Button size="large" onClick={() => router.push("/etp")}>← Retour</Button>
              <div style={{ minWidth: 0 }}>
                <div style={{ fontWeight: 900, fontSize: 16 }}>{session?.title ?? "Séance e-ETP"}</div>
                <div className="sano-muted" style={{ fontSize: 13 }}>Connecté(e) en tant que <b>{user.firstName}</b></div>
              </div>
            </div>
            {session?.status === "live" && <Tag color="green">En direct</Tag>}
          </header>

          <main style={{ maxWidth: 720, margin: "0 auto", padding: 16, display: "grid", gap: 16 }}>
            {error && <Alert type="warning" message={error} />}

            <Card size="small" styles={{ body: { padding: 8 } }}>
              <JitsiRoom appointmentId={appointmentId} displayName={`${user.firstName} ${user.lastName}`} height={activity ? 260 : 420} />
            </Card>

            {session?.sharedResults.length ? (
              <Card title="Résultats du groupe">
                {session.sharedResults.map((t) => <p key={t} style={{ fontSize: 18, margin: "4px 0" }}>{t}</p>)}
              </Card>
            ) : null}

            {!session && !error && (
              <Card style={{ textAlign: "center", padding: 24 }}>
                <p style={{ fontWeight: 800, fontSize: 18, marginBottom: 4 }}>La séance n'a pas encore commencé</p>
                <p className="sano-muted">Restez sur cette page, elle s'ouvrira automatiquement.</p>
              </Card>
            )}

            {session?.status === "live" && !activity && (
              <Card style={{ textAlign: "center", padding: 24 }}>
                <p style={{ fontWeight: 800, fontSize: 18, marginBottom: 4 }}>En attente du professionnel…</p>
                <p className="sano-muted">L'activité suivante s'affichera dès qu'elle sera lancée.</p>
              </Card>
            )}

            {activity && (
              <Card>
                <div style={{ display: "flex", justifyContent: "space-between", gap: 8, marginBottom: 12, flexWrap: "wrap" }}>
                  <Tag>{activity.title || "Activité"}</Tag>
                  {answered && <Tag color="green">Réponse envoyée</Tag>}
                </div>
                {answered && !editing ? (
                  <Result
                    status="success"
                    title="Merci, votre réponse est envoyée."
                    subTitle={`Votre réponse : ${session!.myAnswers.at(-1)?.summary}`}
                    extra={<Button size="large" onClick={() => setEditing(true)}>Modifier ma réponse</Button>}
                  />
                ) : (
                  <ActivityPlayer key={`${activity.id}-${session!.round}`} activity={activity} onSubmit={submit} />
                )}
              </Card>
            )}

            {session?.status === "ended" && <Alert type="info" message="La séance est terminée. Merci de votre participation !" />}
          </main>
        </div>
      )}
    </AppShell>
  );
}
