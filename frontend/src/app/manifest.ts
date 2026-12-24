import type { MetadataRoute } from "next";

export default function manifest(): MetadataRoute.Manifest {
  return {
    name: "Win Win Solutions Com (Pvt) Ltd",
    short_name: "Win Win Solutions",
    description:
      "Real estate brokerage, land sales, residential construction, solar engineering, and digital services in Kegalle, Sri Lanka.",
    start_url: "/",
    display: "standalone",
    background_color: "#ffffff",
    theme_color: "#E53935",
    icons: [
      {
        src: "/favicon.ico",
        sizes: "any",
        type: "image/x-icon",
      },
      {
        src: "/img/win%20win%20solutions.png",
        sizes: "512x512",
        type: "image/png",
      },
    ],
  };
}
