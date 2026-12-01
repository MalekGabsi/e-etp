"use client";
import { Card, Col, Row } from "antd";
import { AppstoreOutlined, BookOutlined } from "@ant-design/icons";
import Link from "next/link";
import AppShell from "@/components/AppShell";
import PageTitle from "@/components/PageTitle";
import SeancesList from "@/components/SeancesList";

export default function EtpHome() {
  return (
    <AppShell>
      {(user) =>
        user.profile.isHealthcareProvider ? (
          <>
            <PageTitle title={`Bonjour ${user.firstName}`} subtitle="Éducation thérapeutique du patient à distance" />
            <Row gutter={[16, 16]} style={{ marginBottom: 24 }}>
              <Col xs={24} md={12}>
                <Link href="/etp/programmes">
                  <Card hoverable styles={{ body: { display: "flex", gap: 16, alignItems: "center" } }}>
                    <div className="sano-icon-tile"><BookOutlined /></div>
                    <div><div style={{ fontWeight: 800, fontSize: 17 }}>Programmes et ateliers</div><div className="sano-muted">Programme → ateliers → activités</div></div>
                  </Card>
                </Link>
              </Col>
              <Col xs={24} md={12}>
                <Link href="/etp/workshops">
                  <Card hoverable styles={{ body: { display: "flex", gap: 16, alignItems: "center" } }}>
                    <div className="sano-icon-tile"><AppstoreOutlined /></div>
                    <div><div style={{ fontWeight: 800, fontSize: 17 }}>Bibliothèque d'ateliers</div><div className="sano-muted">Quiz, photolangage, émotions, question ouverte</div></div>
                  </Card>
                </Link>
              </Col>
            </Row>
            <h3 style={{ fontSize: 20, marginBottom: 12 }}>Prochaines séances à animer</h3>
            <SeancesList isPro />
          </>
        ) : (
          <>
            <PageTitle title={`Bonjour ${user.firstName}`} subtitle="Vos séances d'éducation thérapeutique" />
            <SeancesList isPro={false} />
          </>
        )
      }
    </AppShell>
  );
}
