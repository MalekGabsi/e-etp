export type ActivityOption = { id: string; label: string; emoji?: string; imageUrl?: string };

export type Activity = {
  id: string;
  type: "quiz" | "photolangage" | "emotions" | "open-question" | string;
  title: string;
  question?: string;
  multiple?: boolean;
  options?: ActivityOption[];
  correct?: string[]; // jamais envoyé au patient
};

export type Workshop = {
  id: number;
  title: string;
  description: string | null;
  currentVersion: number | null;
  currentVersionId: number | null;
  nbActivities: number;
  activities?: Activity[];
};

export type Program = {
  id: number;
  title: string;
  description: string | null;
  objectives: string[];
  workshops?: Workshop[];
};

export type EtpAppointment = {
  id: number;
  name: string;
  appDateStart: string;
  appDateEnd: string;
  nbPlaces: number;
  nbTaken: number;
  animator: string | null;
  session: { id: number; status: "live" | "ended" } | null;
  participants?: { profileId: number; name: string }[]; // vue pro uniquement
};

export type Attempt = {
  id: number;
  activityId: string;
  round: number;
  number: number;
  patientProfileId: number | null;
  patientName: string | null;
  payload: { choices?: string[]; text?: string } | null;
  summary: string | null;
  score: number | null;
  createdAt: string;
};

type SessionBase = {
  id: number;
  appointmentId: number;
  title: string;
  workshopTitle: string;
  workshopVersion: number;
  status: "live" | "ended";
  activeActivityId: string | null;
  mode: "send" | "display" | null;
  round: number;
  sharedResults: string[];
  topic: string;
};

export type ProSession = SessionBase & {
  activities: Activity[];
  participants: { profileId: number; name: string }[];
  answers: Attempt[];
};

export type PatientSession = SessionBase & {
  activeActivity: Activity | null;
  myAnswers: Attempt[];
};

export const ACTIVITY_LABELS: Record<string, string> = {
  quiz: "Quiz",
  photolangage: "Photolangage",
  emotions: "Carte des émotions",
  "open-question": "Question ouverte",
};
