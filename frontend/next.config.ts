import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  // Mêmes noms de variables que Sanomoov (NEXT_API_URL), exposés au navigateur.
  env: {
    NEXT_API_URL: process.env.NEXT_API_URL,
    NEXT_MERCURE_URL: process.env.NEXT_MERCURE_URL,
  },
};

export default nextConfig;
