"use client";
// Écran de projection : c'est CETTE page que le pro partage dans Jitsi (Partager l'écran → onglet).
// Elle n'affiche jamais de nom ni de réponse individuelle : seulement la question, les propositions
// et, une fois que le pro a choisi de restituer, les résultats agrégés et anonymes.
import { Progress } from "antd";
import { useParams } from "next/navigation";
import AppShell from "@/components/AppShell";
import Logo from "@/components/Logo";
import { aggregate } from "@/components/activities/ActivityResults";
import { useLiveSession } from "@/lib/useLiveSession";
import type { ProSession } from "@/lib/etpTypes";

function Screen({ children }: { children: React.ReactNode }) {
  return (
    <div style={{ minHeight: "100vh", background: "#efefff", display: "flex", flexDirection: "column", margin: -16 }}>
      <div style={{ padding: "20px 32px" }}><Logo height={44} /></div>
      <div style={{ flex: 1, display: "grid", placeItems: "center", padding: "0 48px 48px" }}>
        <div style={{ width: "100%", maxWidth: 1100 }}>{children}</div>
      </div>
    </div>
  );
}

const Big = ({ children }: { children: React.ReactNode }) => (
  <h1 style={{ fontSize: 44, lineHeight: 1.2, textAlign: "center", margin: "0 0 32px" }}>{children}</h1>
);

function Projection({ appointmentId }: { appointmentId: string }) {
  const { session } = useLiveSession<ProSession>(appointmentId);
  const activity = session?.activities.find((a) => a.id === session.activeActivityId);

  if (!session) return <Screen><Big>La séance va bientôt commencer</Big></Screen>;
  if (session.status === "ended") return <Screen><Big>Merci pour votre participation !</Big></Screen>;
  if (!activity) {
    return (
      <Screen>
        <Big>{session.workshopTitle}</Big>
        <p style={{ textAlign: "center", fontSize: 24 }} className="sano-muted">{session.title}</p>
      </Screen>
    );
  }

  const showResults = session.mode === "send" && session.sharedResults.length > 0;
  const results = aggregate(activity, session.answers);

  return (
    <Screen>
      <Big>{activity.question}</Big>
      {activity.type !== "open-question" && (
        <div style={{ display: "grid", gridTemplateColumns: `repeat(${Math.min(activity.options?.length ?? 1, 4)}, 1fr)`, gap: 20 }}>
          {results.map((o) => (
            <div key={o.id} style={{ background: "#fff", borderRadius: 20, padding: 28, textAlign: "center", boxShadow: "0 1px 3px rgba(33,30,80,.1)" }}>
              {o.emoji && <div style={{ fontSize: 64 }}>{o.emoji}</div>}
              <div style={{ fontSize: 26, fontWeight: 800 }}>{o.label}</div>
              {showResults && <Progress percent={o.pct} format={() => `${o.n}`} strokeColor="#ff5a00" style={{ marginTop: 12 }} />}
            </div>
          ))}
        </div>
      )}
      {session.mode === "send" && !showResults && (
        <p style={{ textAlign: "center", fontSize: 24, marginTop: 32 }}>
          Répondez sur votre écran · {session.answers.length} / {session.participants.length} réponse(s)
        </p>
      )}
    </Screen>
  );
}

export default function ProjectionPage() {
  const { appointmentId } = useParams<{ appointmentId: string }>();
  return (
    <AppShell bare>
      {(user) => user.profile.isHealthcareProvider
        ? <Projection appointmentId={appointmentId} />
        : <p>Cet écran est réservé à l'animateur.</p>}
    </AppShell>
  );
}
