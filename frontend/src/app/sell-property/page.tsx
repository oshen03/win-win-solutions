import { permanentRedirect } from "next/navigation";

export default function LegacySellPropertyRedirectPage() {
  permanentRedirect("/sell-your-land");
}
