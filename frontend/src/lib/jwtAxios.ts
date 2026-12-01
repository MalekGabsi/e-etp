// Même comportement que le client HTTP jwtAxios de Sanomoov (contrat § 4.2) :
//  - baseURL = NEXT_API_URL + '/'
//  - Authorization: Bearer <token lu dans localStorage['token']>
//  - 401 : suppression du jeton et retour à /signin
import axios from "axios";

const jwtAxios = axios.create({ baseURL: (process.env.NEXT_API_URL ?? "") + "/" });

jwtAxios.interceptors.request.use((config) => {
  if (typeof window !== "undefined") {
    const token = localStorage.getItem("token");
    if (token) config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

jwtAxios.interceptors.response.use(
  (r) => r,
  (error) => {
    if (error?.response?.status === 401 && typeof window !== "undefined") {
      localStorage.removeItem("token");
      if (!window.location.pathname.startsWith("/signin")) window.location.href = "/signin";
    }
    return Promise.reject(error);
  },
);

/** Message d'erreur lisible depuis une réponse { message } de l'API. */
export function apiError(e: unknown): string {
  const m = (e as { response?: { data?: { message?: string } } })?.response?.data?.message;
  return m ?? "Une erreur est survenue. Réessayez.";
}

export default jwtAxios;
