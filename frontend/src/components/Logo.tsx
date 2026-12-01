/* eslint-disable @next/next/no-img-element */
// Logo Sanomoov : version texte bleu nuit pour fonds clairs, version blanche pour fonds sombres.
export default function Logo({ height = 36, white = false }: { height?: number; white?: boolean }) {
  return (
    <img
      src={white ? "/sanomoov-logo-white.png" : "/sanomoov-logo.png"}
      alt="Sanomoov"
      height={height}
      style={{ height, width: "auto", display: "block" }}
    />
  );
}
