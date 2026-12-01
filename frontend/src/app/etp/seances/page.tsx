"use client";
import { Button } from "antd";
import { PlusOutlined } from "@ant-design/icons";
import { useState } from "react";
import AppShell from "@/components/AppShell";
import NewSeanceModal from "@/components/NewSeanceModal";
import PageTitle from "@/components/PageTitle";
import SeancesList from "@/components/SeancesList";

export default function SeancesPage() {
  const [open, setOpen] = useState(false);
  const [refreshKey, setRefreshKey] = useState(0);

  return (
    <AppShell>
      {(user) => {
        const isPro = user.profile.isHealthcareProvider;
        return (
          <>
            <PageTitle
              title="Mes séances"
              subtitle="Rendez-vous e-ETP collectifs en visio (agenda Sanomoov)"
              extra={isPro && <Button type="primary" icon={<PlusOutlined />} onClick={() => setOpen(true)}>Nouvelle séance</Button>}
            />
            <SeancesList isPro={isPro} refreshKey={refreshKey} />
            {isPro && <NewSeanceModal open={open} onClose={() => setOpen(false)} onCreated={() => setRefreshKey((k) => k + 1)} />}
          </>
        );
      }}
    </AppShell>
  );
}
