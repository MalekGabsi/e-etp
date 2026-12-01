"use client";
import dynamic from "next/dynamic";
import { useEffect, useState } from "react";
import { Alert, Spin } from "antd";
import jwtAxios from "@/lib/jwtAxios";

const JitsiMeeting = dynamic(() => import("@jitsi/react-sdk").then((m) => m.JitsiMeeting), { ssr: false });

type Access = { domain: string; roomName: string; jwt: string | null; moderator: boolean };

/** Salle de visio de la séance, via le service VideoRoomProvider du contrat. */
export default function JitsiRoom({ appointmentId, displayName, height = 420 }: { appointmentId: string; displayName: string; height?: number | string }) {
  const [access, setAccess] = useState<Access | null>(null);
  const [error, setError] = useState(false);

  useEffect(() => {
    jwtAxios.get(`api/etp/appointments/${appointmentId}/video-room`).then((r) => setAccess(r.data.data)).catch(() => setError(true));
  }, [appointmentId]);

  if (error) return <Alert type="warning" message="La visio n'est pas disponible pour le moment." />;
  if (!access) return <Spin />;

  return (
    <JitsiMeeting
      domain={access.domain}
      roomName={access.roomName}
      jwt={access.jwt ?? undefined}
      userInfo={{ displayName, email: "" }}
      configOverwrite={{ prejoinPageEnabled: false, prejoinConfig: { enabled: false }, startWithAudioMuted: true, disableDeepLinking: true }}
      interfaceConfigOverwrite={{ MOBILE_APP_PROMO: false }}
      getIFrameRef={(node) => {
        node.style.height = typeof height === "number" ? `${height}px` : height;
        if (height === "100%" && node.parentElement) node.parentElement.style.height = "100%";
        node.style.width = "100%";
      }}
    />
  );
}
