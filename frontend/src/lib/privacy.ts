export const PRIVACY_POLICY_VERSION = "2026-12-24";
export const PRIVACY_POLICY_EFFECTIVE_DATE = "24 December 2026";

export const COMPANY_LEGAL_NAME = "Win Win Solutions Com (Pvt) Ltd";
export const COMPANY_REG_NO = "PV 00357665";
export const REGISTERED_OFFICE_ADDRESS =
  "No. 16, Perakumba Mawatha, Kegalle, 71000, Sri Lanka";
export const BRANCH_OFFICE_ADDRESS =
  "No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle, 71000, Sri Lanka";
export const PRIVACY_CONTROLLER_EMAIL = "winwinsolutions.services@gmail.com";
export const CALL_PHONE_DISPLAY = "070 150 4210";
export const CALL_PHONE_HREF = "tel:+94701504210";
export const WHATSAPP_DISPLAY = "+94 74 258 6690";
export const WHATSAPP_URL = "https://wa.me/94742586690";
export const WEBSITE_CANONICAL_ORIGIN = "https://winwinsolutions.lk";

export type PrivacyFormSource =
  | "property_inquiry"
  | "lot_reservation"
  | "seller_submission"
  | "service_quote";

/**
 * Synced verbatim with config/privacy.php -> acknowledgment_texts.
 */
export const PRIVACY_ACKNOWLEDGMENT_TEXTS: Record<PrivacyFormSource, string> = {
  property_inquiry:
    "I have read and understood the Privacy Policy and acknowledge that Win Win Solutions Com (Pvt) Ltd will process the details I submit to respond to this property inquiry and coordinate site visits.",
  lot_reservation:
    "I have read and understood the Privacy Policy and acknowledge that Win Win Solutions Com (Pvt) Ltd will process the details I submit to respond to this lot reservation inquiry.",
  seller_submission:
    "I have read and understood the Privacy Policy and acknowledge that Win Win Solutions Com (Pvt) Ltd will process the details I submit for property listing review, verification, and brokerage representation (and, where a transaction proceeds, contract and legal/AML-KYC obligations). I will not share third-party personal ID documents without lawful authority.",
  service_quote:
    "I have read and understood the Privacy Policy and acknowledge that Win Win Solutions Com (Pvt) Ltd will process the details I submit to prepare and respond to this service quotation request.",
};

/**
 * Synced verbatim with config/privacy.php -> marketing_text.
 */
export const MARKETING_CONSENT_TEXT =
  "[Optional] I agree to receive property updates, offers, and announcements from Win Win Solutions Com (Pvt) Ltd via email, SMS, or WhatsApp (+94 74 258 6690). I can withdraw this consent free of charge at any time.";
