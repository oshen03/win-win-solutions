import Link from "next/link";
import { ArrowLeft, Compass } from "lucide-react";

export default function NotFound() {
  return (
    <div className="bg-white py-20 text-[#0B0B0B]">
      <div className="mx-auto flex min-h-[55vh] max-w-2xl flex-col items-center justify-center px-4 text-center">
        <div className="flex h-16 w-16 items-center justify-center rounded-2xl border border-brand-red/20 bg-brand-red/5 text-brand-red">
          <Compass className="h-8 w-8" />
        </div>
        <p className="mt-5 text-xs font-bold uppercase tracking-[0.2em] text-brand-red">
          404 &mdash; Page Not Found
        </p>
        <h1 className="mt-2 font-heading text-3xl font-extrabold text-[#0B0B0B] sm:text-4xl">
          We couldn&apos;t locate that page
        </h1>
        <p className="mt-3 text-sm text-[#525252]">
          The listing may have been sold, archived, or moved. Browse our
          available properties or return home.
        </p>
        <div className="mt-8 flex flex-wrap items-center justify-center gap-3">
          <Link href="/" className="btn-pill-red">
            <ArrowLeft className="h-4 w-4" />
            <span>Back to Home</span>
          </Link>
          <Link href="/properties" className="btn-pill-light">
            <span>Browse Properties</span>
          </Link>
        </div>
      </div>
    </div>
  );
}
