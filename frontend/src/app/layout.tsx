import type { Metadata } from "next";
import { Nunito, Nunito_Sans } from "next/font/google";
import { AntdRegistry } from "@ant-design/nextjs-registry";
import { ConfigProvider } from "antd";
import frFR from "antd/locale/fr_FR";
import AntdReact19Patch from "@/components/AntdReact19Patch";
import { SANO } from "@/lib/theme";
import "./sanomoov.css";

// Polices du prototype Lovable : Nunito Sans (texte) et Nunito (titres).
const nunitoSans = Nunito_Sans({ subsets: ["latin"], weight: ["400", "600", "700", "800", "900"], variable: "--font-nunito-sans" });
const nunito = Nunito({ subsets: ["latin"], weight: ["700", "800", "900"], variable: "--font-nunito" });

export const metadata: Metadata = { title: "Sanomoov · e-ETP (prototype)" };


export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="fr">
      <body className={`${nunitoSans.variable} ${nunito.variable}`} style={{ margin: 0, fontFamily: "var(--font-nunito-sans), system-ui, sans-serif" }}>
        <AntdReact19Patch />
        <AntdRegistry>
          <ConfigProvider locale={frFR} theme={{
              token: { colorPrimary: SANO.orange, colorText: SANO.navy, colorTextSecondary: SANO.muted, colorBorderSecondary: SANO.border, borderRadius: 12, fontFamily: "var(--font-nunito-sans), system-ui, sans-serif", fontSize: 15 },
              components: { Button: { fontWeight: 700, primaryShadow: "none" }, Card: { headerFontSize: 16 } },
            }}>
            {children}
          </ConfigProvider>
        </AntdRegistry>
      </body>
    </html>
  );
}
