import Link from "next/link";
import { ArrowLeft, Compass } from "lucide-react";

export default function NotFound() {
  return (
    <div className="mx-auto flex min-h-[60vh] max-w-2xl flex-col items-center justify-center px-4 py-16 text-center">
      <div className="flex h-16 w-16 items-center justify-center rounded-2xl border border-brand-red/30 bg-brand-red/10 text-brand-red">
        <Compass className="h-8 w-8" />
      </div>
      <p className="mt-5 text-xs font-bold uppercase tracking-[0.2em] text-brand-red">
        404 — Page Not Found
      </p>
      <h1 className="mt-2 font-heading text-3xl font-black text-white sm:text-4xl">
        We couldn&apos;t locate that listing or page
      </h1>
      <p className="mt-3 text-sm text-ink-muted">
        The property may have been sold, archived, or moved. Browse our live
        verified catalog or land development projects below.
      </p>
      <div className="mt-8 flex flex-wrap items-center justify-center gap-3">
        <Link href="/" className="btn-crimson">
          <ArrowLeft className="h-4 w-4" />
          <span>Back to Home</span>
        </Link>
        <Link href="/properties" className="btn-ghost-dark">
          <span>Browse Properties</span>
        </Link>
        <Link href="/projects" className="btn-ghost-dark">
          <span>Land Projects</span>
        </Link>
      </div>
    </div>
  );
}
