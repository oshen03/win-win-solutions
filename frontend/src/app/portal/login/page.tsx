"use client";

import { useState, type FormEvent } from "react";
import Link from "next/link";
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
    <div className="bg-white py-16 text-[#0B0B0B] sm:py-24">
      <div className="mx-auto flex max-w-md flex-col justify-center px-4 sm:px-6">
        <div className="rounded-3xl border border-black/10 bg-[#F6F6F5] p-6 shadow-sm sm:p-8">
          <div className="inline-flex items-center gap-2 rounded-full border border-brand-red/20 bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-red">
            <ShieldCheck className="h-3.5 w-3.5" />
            <span>Customer Portal</span>
          </div>

          <h1 className="mt-4 font-heading text-2xl font-extrabold text-[#0B0B0B]">
            Sign In to Your Account
          </h1>
          <p className="mt-1.5 text-xs leading-relaxed text-[#525252]">
            Track your land reservations, Easy Payment balances, official PDF
            receipts, deed transfers, and construction logs.
          </p>

          <form onSubmit={handleSubmit} className="mt-6 space-y-4">
            {errorMsg && (
              <div className="rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-800">
                {errorMsg}
              </div>
            )}

            <div>
              <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
                NIC / Passport Number or Email
              </label>
              <input
                type="text"
                required
                value={identifier}
                onChange={(e) => setIdentifier(e.target.value)}
                placeholder="e.g. 911234567V or email@example.com"
                className="input-light"
              />
            </div>

            <div>
              <label className="mb-1.5 block text-xs font-semibold text-[#0B0B0B]">
                Portal Password
              </label>
              <div className="relative">
                <Lock className="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-[#737373]" />
                <input
                  type="password"
                  required
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="Enter your password"
                  className="input-light pl-10"
                />
              </div>
            </div>

            <button
              type="submit"
              disabled={submitting}
              className="btn-pill-red w-full py-3"
            >
              {submitting ? (
                <>
                  <Loader2 className="h-4 w-4 animate-spin" />
                  <span>Signing In...</span>
                </>
              ) : (
                <>
                  <KeyRound className="h-4 w-4" />
                  <span>Access Portal</span>
                </>
              )}
            </button>

            <p className="text-center text-[11px] leading-relaxed text-[#525252]">
              Your credentials are processed solely to authenticate your
              existing account. See our{" "}
              <Link
                href="/privacy-policy"
                className="font-semibold text-[#0B0B0B] underline underline-offset-2 hover:text-brand-red"
              >
                Privacy Policy
              </Link>
              .
            </p>
          </form>
        </div>
      </div>
    </div>
  );
}
