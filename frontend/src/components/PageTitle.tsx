import { Typography } from "antd";

export default function PageTitle({ title, subtitle, extra }: { title: string; subtitle?: string; extra?: React.ReactNode }) {
  return (
    <div style={{ display: "flex", alignItems: "flex-start", justifyContent: "space-between", gap: 12, flexWrap: "wrap", marginBottom: 24 }}>
      <div>
        <Typography.Title level={2} style={{ margin: 0, fontWeight: 900 }}>{title}</Typography.Title>
        {subtitle && <div className="sano-muted" style={{ marginTop: 4 }}>{subtitle}</div>}
      </div>
      {extra}
    </div>
  );
}
