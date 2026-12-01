"use client";
// Enveloppe commune : vérifie la connexion, puis affiche la mise en page pro (barre latérale)
// ou patient (en-tête simple), comme dans le prototype Lovable.
import { Badge, Button, Layout, Spin, Tag } from "antd";
import { BellOutlined, BookOutlined, CalendarOutlined, HomeOutlined, LogoutOutlined, VideoCameraOutlined } from "@ant-design/icons";
import Link from "next/link";
import { usePathname, useRouter } from "next/navigation";
import { useEffect } from "react";
import { useAuthUser, type AuthUser } from "@/lib/useAuthUser";
import Logo from "./Logo";

const logout = () => {
  localStorage.removeItem("token");
  window.location.href = "/signin";
};

type NavLeaf = { href: string; label: string };
type NavItem = { icon: React.ReactNode; label: string; href: string; children?: NavLeaf[] };

const NAV: NavItem[] = [
  { icon: <HomeOutlined />, label: "Accueil", href: "/etp" },
  { icon: <CalendarOutlined />, label: "Mes séances", href: "/etp/seances" },
  {
    icon: <BookOutlined />, label: "eETP", href: "/etp/programmes",
    children: [
      { href: "/etp/programmes", label: "Programmes et ateliers" },
      { href: "/etp/workshops", label: "Bibliothèque d'ateliers" },
    ],
  },
];

function ProLayout({ user, children }: { user: AuthUser; children: React.ReactNode }) {
  const path = usePathname();
  const router = useRouter();
  const isActive = (href: string) => (href === "/etp" ? path === "/etp" : path.startsWith(href));

  return (
    <Layout style={{ minHeight: "100vh", background: "#fff" }}>
      <Layout.Sider width={256} className="sano-sider" breakpoint="md" collapsedWidth={0}>
        <div style={{ padding: "8px 8px 20px" }}><Logo height={40} /></div>
        <nav className="sano-nav" aria-label="Navigation principale">
          {NAV.map((item) => (
            <div key={item.label}>
              <Link href={item.href} className={`sano-nav-item ${isActive(item.href) && !item.children ? "active" : ""}`}>
                <span style={{ fontSize: 18 }}>{item.icon}</span>
                {item.label}
              </Link>
              {item.children && (
                <div className="sano-nav-sub">
                  {item.children.map((c) => (
                    <Link key={c.href} href={c.href} className={path.startsWith(c.href) ? "active" : ""}>{c.label}</Link>
                  ))}
                </div>
              )}
            </div>
          ))}
        </nav>
      </Layout.Sider>
      <Layout style={{ background: "#fff" }}>
        <Layout.Header className="sano-header">
          <div>
            <div className="sano-kicker">SANOMOOV <span>/ {user.profile.establishment?.denomination ?? "Professionnel"}</span></div>
            <div style={{ fontWeight: 800, fontSize: 14, lineHeight: 1.4 }}>
              {user.firstName} {user.lastName} <Tag color="orange" style={{ marginLeft: 6 }}>Prototype · données fictives</Tag>
            </div>
          </div>
          <div style={{ display: "flex", gap: 8, alignItems: "center" }}>
            <Button icon={<VideoCameraOutlined />} onClick={() => router.push("/etp/seances")}>Lancer une visio</Button>
            <Badge count={0} size="small"><Button type="text" icon={<BellOutlined />} aria-label="Notifications" /></Badge>
            <Button type="text" icon={<LogoutOutlined />} onClick={logout}>Déconnexion</Button>
          </div>
        </Layout.Header>
        <Layout.Content style={{ padding: 24 }}>
          <div style={{ maxWidth: 1280 }}>{children}</div>
        </Layout.Content>
      </Layout>
    </Layout>
  );
}

function PatientLayout({ user, children }: { user: AuthUser; children: React.ReactNode }) {
  return (
    <div style={{ minHeight: "100vh", background: "#fff" }}>
      <header className="sano-header">
        <Link href="/etp" aria-label="Accueil"><Logo height={36} /></Link>
        <div style={{ display: "flex", gap: 12, alignItems: "center" }}>
          <span style={{ fontWeight: 700 }}>{user.firstName}</span>
          <Button size="large" onClick={logout}>Déconnexion</Button>
        </div>
      </header>
      <main style={{ maxWidth: 960, margin: "0 auto", padding: 16 }}>{children}</main>
    </div>
  );
}

export default function AppShell({ children, bare }: { children: (user: AuthUser) => React.ReactNode; bare?: boolean }) {
  const { user, isLoading } = useAuthUser();
  const router = useRouter();

  useEffect(() => {
    if (!isLoading && !user) router.replace("/signin");
  }, [isLoading, user, router]);

  if (isLoading || !user) return <Spin fullscreen />;
  if (bare) return <div style={{ minHeight: "100vh", padding: 16 }}>{children(user)}</div>;
  return user.profile.isHealthcareProvider
    ? <ProLayout user={user}>{children(user)}</ProLayout>
    : <PatientLayout user={user}>{children(user)}</PatientLayout>;
}
