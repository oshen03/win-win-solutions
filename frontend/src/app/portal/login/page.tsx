"use client";

import { useState, type FormEvent } from "react";
import { useRouter } from "next/navigation";
import { KeyRound, Loader2, Lock, ShieldCheck } from "lucide-react";
import { ApiError, ApiValidationError, portalLogin } from "@/lib/api";

export default function CustomerPortalLoginPage() {
  const router = useRouter();
  const [identifier, setIdentifier] = useState("");
  const [password, setPassword] = useState("");
  const [submitting, setSubmitting] = useState(false);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault();
    setSubmitting(true);
    setErrorMsg(null);

    try {
      const res = await portalLogin(identifier, password);
      if (typeof window !== "undefined") {
        window.sessionStorage.setItem("wws_portal_token", res.data.accessToken);
      }
      router.push("/portal");
    } catch (err) {
      if (err instanceof ApiValidationError) {
        const firstErr = Object.values(err.errors)[0]?.[0];
        setErrorMsg(firstErr || "Invalid credentials.");
      } else if (err instanceof ApiError) {
        setErrorMsg(err.message);
      } else if (err instanceof Error) {
        setErrorMsg(err.message);
      } else {
        setErrorMsg("Unable to sign in. Please check your credentials.");
      }
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <div className="mx-auto flex max-w-md flex-col justify-center px-4 py-20 sm:px-6">
      <div className="rounded-2xl border border-line bg-canvas-surface p-7 shadow-card">
        <div className="inline-flex items-center gap-2 rounded-md border border-brand-red/30 bg-brand-red/10 px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-brand-red">
          <ShieldCheck className="h-3.5 w-3.5" />
          <span>Customer Self-Service Portal</span>
        </div>

        <h1 className="mt-4 font-heading text-2xl font-black text-white">
          Sign In to Your Account
        </h1>
        <p className="mt-1.5 text-xs text-ink-muted">
          Track your land reservations, Easy Payment balances, official PDF receipts,
          deed transfer milestones, and construction site logs.
        </p>

        <form onSubmit={handleSubmit} className="mt-6 space-y-4">
          {errorMsg && (
            <div className="rounded-xl border border-brand-red/40 bg-brand-red/10 p-3 text-xs text-red-300">
              {errorMsg}
            </div>
          )}

          <div>
            <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
              NIC / Passport Number or Email
            </label>
            <input
              type="text"
              required
              value={identifier}
              onChange={(e) => setIdentifier(e.target.value)}
              placeholder="e.g. 911234567V or email@example.com"
              className="w-full rounded-lg border border-line bg-canvas px-3.5 py-2.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
            />
          </div>

          <div>
            <label className="mb-1.5 block text-xs font-bold uppercase tracking-wider text-ink-muted">
              Portal Password
            </label>
            <div className="relative">
              <Lock className="pointer-events-none absolute left-3 top-3 h-4 w-4 text-ink-muted" />
              <input
                type="password"
                required
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                placeholder="Enter your password"
                className="w-full rounded-lg border border-line bg-canvas py-2.5 pl-10 pr-3.5 text-sm text-white placeholder:text-ink-muted focus:border-brand-red focus:outline-none"
              />
            </div>
          </div>

          <button
            type="submit"
            disabled={submitting}
            className="btn-crimson w-full justify-center py-3 text-sm"
          >
            {submitting ? (
              <>
                <Loader2 className="h-4 w-4 animate-spin" />
                <span>Signing In...</span>
              </>
            ) : (
              <>
                <KeyRound className="h-4 w-4" />
                <span>Access Customer Portal</span>
              </>
            )}
          </button>
        </form>
      </div>
    </div>
  );
}
