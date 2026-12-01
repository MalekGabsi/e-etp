"use client";
import { useCallback, useEffect, useState } from "react";
import jwtAxios from "./jwtAxios";

/**
 * Charge la séance d'un rendez-vous et la recharge à chaque événement Mercure.
 * Les événements ne contiennent aucune donnée de santé : on relit toujours via l'API sécurisée.
 * Un rechargement toutes les 10 s sert de filet si Mercure est indisponible.
 */
export function useLiveSession<T extends { topic: string }>(appointmentId: string) {
  const [session, setSession] = useState<T | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const reload = useCallback(async () => {
    try {
      const r = await jwtAxios.get(`api/etp/appointments/${appointmentId}/session`);
      setSession(r.data.data);
      setError(null);
    } catch (e: unknown) {
      const status = (e as { response?: { status?: number } })?.response?.status;
      setError(status === 403 ? "Vous n'avez pas accès à cette séance." : "Connexion difficile, nouvelle tentative…");
    } finally {
      setLoading(false);
    }
  }, [appointmentId]);

  useEffect(() => {
    reload();
    const t = setInterval(reload, 10000);
    return () => clearInterval(t);
  }, [reload]);

  const topic = session?.topic;
  useEffect(() => {
    if (!topic || !process.env.NEXT_MERCURE_URL) return;
    const url = new URL(process.env.NEXT_MERCURE_URL);
    url.searchParams.append("topic", topic);
    const es = new EventSource(url);
    es.onmessage = () => reload();
    return () => es.close();
  }, [topic, reload]);

  return { session, setSession, loading, error, reload };
}
