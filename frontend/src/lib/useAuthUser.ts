"use client";
// Même contrat que le hook useAuthUser() de Sanomoov (contrat § 4.2).
import { useEffect, useState } from "react";
import jwtAxios from "./jwtAxios";

export type CurrentProfile = {
  id: number;
  profileType: { id: number; label: "Patient" | "Provider" | "Administrateur" };
  establishment: { id: number; denomination: string } | null;
  isAdministrator: boolean;
  isPartnerEstablishment: boolean;
  isHealthcareProvider: boolean;
};
export type AuthUser = { id: number; email: string; firstName: string; lastName: string; profile: CurrentProfile };

export function useAuthUser(): { user: AuthUser | null; isLoading: boolean } {
  const [user, setUser] = useState<AuthUser | null>(null);
  const [isLoading, setLoading] = useState(true);
  useEffect(() => {
    if (!localStorage.getItem("token")) {
      setLoading(false);
      return;
    }
    jwtAxios
      .get("api/get-current-user")
      .then((r) => setUser(r.data.data))
      .catch(() => setUser(null))
      .finally(() => setLoading(false));
  }, []);
  return { user, isLoading };
}
