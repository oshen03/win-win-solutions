<?php

namespace App\Services;

use App\Support\MediaUrl;
use InvalidArgumentException;

class PortalCatalogService
{
    public function __construct(
        private readonly SystemSettingsService $settings
    ) {}

    /**
     * Core corporate service offerings rendered on the portal and /api/v1/services.
     *
     * @return list<array<string, mixed>>
     */
    public function getServices(): array
    {
        $configured = $this->settings->getArray('services_catalog_json', []);
        if ($configured !== []) {
            return array_values($configured);
        }

        return [
            [
                'id' => 1,
                'number' => '01',
                'slug' => 'real-estate-land-sales',
                'title' => 'Real Estate & Land Sales',
                'shortDescription' => 'Premium land plots, verified property brokering, and full legal documentation across Sri Lanka.',
                'icon' => 'building',
                'highlights' => [
                    'Land Sale & Brokerage',
                    'Land Development & Maintenance',
                    'Comprehensive Documentation',
                    'Expert Property Law Advice',
                ],
            ],
            [
                'id' => 2,
                'number' => '02',
                'slug' => 'house-construction-architecture',
                'title' => 'House Construction & Architecture',
                'shortDescription' => 'End-to-end architectural design, BOQ estimation, and turnkey residential construction.',
                'icon' => 'hard-hat',
                'highlights' => [
                    'Custom House Plan Designing',
                    'Full Residential Construction',
                    'Accurate Estimations (BOQ)',
                ],
            ],
            [
                'id' => 3,
                'number' => '03',
                'slug' => 'engineering-energy',
                'title' => 'Engineering & Energy',
                'shortDescription' => 'Solar energy installations, certified electrical wiring, and civil water/road infrastructure.',
                'icon' => 'solar-panel',
                'highlights' => [
                    'Solar Panel Installation',
                    'Professional Electrical Wiring',
                    'Water & Road Engineering',
                ],
            ],
            [
                'id' => 4,
                'number' => '04',
                'slug' => 'digital-growth',
                'title' => 'Digital & Growth',
                'shortDescription' => 'Modern web engineering and targeted digital marketing for growing enterprises.',
                'icon' => 'laptop-code',
                'highlights' => [
                    'Professional Web Development',
                    'Strategic Advertising Services',
                ],
            ],
        ];
    }

    /**
     * Real Estate highlight pillars shown beneath the homepage hero.
     *
     * @return list<array<string, string>>
     */
    public function getRealEstateHighlights(): array
    {
        return [
            [
                'id' => 'land-sales',
                'icon' => 'home',
                'title' => 'Land Sales',
                'description' => 'Premium plots in prime Sri Lankan locations with clear titles and legal guidance.',
            ],
            [
                'id' => 'property-development',
                'icon' => 'building',
                'title' => 'Property Development',
                'description' => 'Full-scale land development, subdivisions, and property enhancement services.',
            ],
            [
                'id' => 'legal-documentation',
                'icon' => 'key',
                'title' => 'Legal & Documentation',
                'description' => 'Expert property law advice, deed preparation, and seamless ownership transfer.',
            ],
        ];
    }

    /**
     * 3-step visual guide to locate the Kegalle head office.
     *
     * @return list<array<string, mixed>>
     */
    public function getOfficeLocationGuide(): array
    {
        return [
            [
                'step' => 1,
                'title' => 'The Jubilee Building',
                'description' => 'Look for the Jubilee Building complex from the main road. This is the main exterior.',
                'imageUrl' => MediaUrl::absolute('img/Jubilee Building Kegalle.jpeg'),
                'imageAlt' => 'Jubilee Building Complex Kegalle',
            ],
            [
                'step' => 2,
                'title' => 'Main Road View',
                'description' => 'This is the view of the Colombo - Kandy main road taken directly from our entrance.',
                'imageUrl' => MediaUrl::absolute('img/Main Road POV from Entrance.jpeg'),
                'imageAlt' => 'Main Road View from Jubilee Building',
            ],
            [
                'step' => 3,
                'title' => 'Office Entrance',
                'description' => 'Head inside the complex to find our welcoming main office entrance.',
                'imageUrl' => MediaUrl::absolute('img/entrance.jpeg'),
                'imageAlt' => 'Win Win Solutions Office Entrance',
            ],
        ];
    }

    /**
     * Verified corporate identity and contact metadata powered by SystemSettingsService.
     *
     * @return array<string, mixed>
     */
    public function getCompanyProfile(): array
    {
        $legalName = (string) $this->settings->get('company_legal_name', 'Win Win Solutions Com (Pvt) Ltd');
        $regNo = (string) $this->settings->get('company_reg_no', 'PV 00357665');
        $address = (string) $this->settings->get('company_address', 'NO 08, Jubilee Shopping Mall, Kandy Road, Kegalle');
        $hotline = (string) $this->settings->get('company_hotline', '+94 74 258 6690');
        $whatsapp = preg_replace('/[^0-9]/', '', (string) $this->settings->get('company_whatsapp', '94742586690'));
        $email = (string) $this->settings->get('company_email', 'winwinsolutions.services@gmail.com');
        $tagline = (string) $this->settings->get('hero_subheadline', "Sri Lanka's Trusted Real Estate & Construction Partner");
        $officeHours = (string) $this->settings->get('office_hours', 'Mon – Sat: 8:30 AM – 5:30 PM');

        return [
            'name' => 'Win Win Solutions',
            'legalName' => $legalName,
            'registrationNumber' => $regNo,
            'tagline' => $tagline,
            'heroHeadline' => (string) $this->settings->get('hero_headline', 'Premium Land Sales, Brokering & Construction'),
            'officeHours' => $officeHours,
            'logoUrl' => MediaUrl::absolute('img/win win solutions.png'),
            'logoWhiteBgUrl' => MediaUrl::absolute('img/win win solutions-white-bg.jpg'),
            'officeEntranceImageUrl' => MediaUrl::absolute('img/entrance.jpeg'),
            'address' => [
                'street' => $address,
                'city' => 'Kegalle',
                'region' => 'Sabaragamuwa Province',
                'postalCode' => '71000',
                'country' => 'LK',
            ],
            'branches' => [
                'Kegalle (Head Office)',
                'Kandy Branch',
                'Kurunegala',
                'Colombo Office',
            ],
            'contact' => [
                'phone' => $hotline,
                'phoneRaw' => '+' . ltrim(preg_replace('/[^0-9]/', '', $hotline) ?: '94742586690', '+'),
                'landline' => '081 5655564',
                'whatsappUrl' => 'https://wa.me/' . ($whatsapp ?: '94742586690'),
                'email' => $email,
            ],
            'socials' => [
                'facebook' => 'https://web.facebook.com/winwinsolutions.lk',
                'instagram' => 'https://www.instagram.com/winwinsolutions.lk/',
                'linkedin' => 'https://www.linkedin.com/company/win-win-solutions-lk',
            ],
        ];
    }

    /**
     * Centralized SEO & structured data metadata per portal page.
     *
     * @return array<string, mixed>
     */
    public function getPageMeta(string $page): array
    {
        $frontendBase = rtrim((string) config('app.frontend_url', 'https://winwinsolutions.lk'), '/');
        $defaultOgImage = MediaUrl::absolute('img/win win solutions-white-bg.jpg');
        $homeTitle = (string) $this->settings->get(
            'site_meta_title',
            'Win Win Solutions | Real Estate, Land Sales & Construction in Sri Lanka'
        );
        $homeDescription = (string) $this->settings->get(
            'site_meta_description',
            'Win Win Solutions offers premium land sales, property brokering, real estate, house construction, architecture, and engineering services in Kegalle, Sri Lanka. Contact our trusted experts today.'
        );
        $hotline = (string) $this->settings->get('company_hotline', '+94701504210');
        $legalName = (string) $this->settings->get('company_legal_name', 'Win Win Solutions Com (Pvt) Ltd');
        $streetAddress = (string) $this->settings->get('company_address', 'No. 08, Jubilee Shopping Mall, Kandy Road, Kegalle');

        $pages = [
            'home' => [
                'page' => 'home',
                'title' => $homeTitle,
                'description' => $homeDescription,
                'keywords' => [
                    'land sale Kegalle',
                    'real estate Sabaragamuwa',
                    'property brokering',
                    'construction company Sri Lanka',
                    'buy land Sri Lanka',
                    'house construction Kegalle',
                    'home builders',
                    'property developers',
                    'solar panel installation',
                    'Win Win Solutions',
                ],
                'canonicalUrl' => $frontendBase . '/',
                'openGraph' => [
                    'type' => 'website',
                    'siteName' => 'Win Win Solutions',
                    'title' => $homeTitle,
                    'description' => $homeDescription,
                    'imageUrl' => $defaultOgImage,
                ],
                'structuredData' => [
                    [
                        '@context' => 'https://schema.org',
                        '@type' => 'Organization',
                        'name' => $legalName,
                        'alternateName' => 'Win Win Solutions',
                        'url' => $frontendBase,
                        'logo' => $frontendBase . '/images/brand/winwin-logo.png',
                        'address' => [
                            '@type' => 'PostalAddress',
                            'streetAddress' => $streetAddress,
                            'addressLocality' => 'Kegalle',
                            'addressRegion' => 'Sabaragamuwa Province',
                            'postalCode' => '71000',
                            'addressCountry' => 'LK',
                        ],
                        'telephone' => $hotline,
                        'sameAs' => [
                            'https://web.facebook.com/winwinsolutions.lk',
                            'https://www.instagram.com/winwinsolutions.lk/',
                            'https://www.linkedin.com/company/win-win-solutions-lk',
                        ],
                    ],
                    [
                        '@context' => 'https://schema.org',
                        '@type' => 'WebSite',
                        'name' => 'Win Win Solutions',
                        'url' => $frontendBase,
                        'inLanguage' => 'en-LK',
                    ],
                    [
                        '@context' => 'https://schema.org',
                        '@type' => 'RealEstateAgent',
                        'name' => 'Win Win Solutions',
                        'image' => $defaultOgImage,
                        'description' => "Sri Lanka's trusted partner for land sales, real estate, and property development.",
                        'address' => [
                            '@type' => 'PostalAddress',
                            'streetAddress' => $streetAddress,
                            'addressLocality' => 'Kegalle',
                            'addressRegion' => 'Sabaragamuwa Province',
                            'postalCode' => '71000',
                            'addressCountry' => 'LK',
                        ],
                        'areaServed' => 'Sri Lanka',
                        'telephone' => $hotline,
                        'url' => $frontendBase,
                        'sameAs' => [
                            'https://web.facebook.com/winwinsolutions.lk',
                            'https://www.instagram.com/winwinsolutions.lk/',
                            'https://www.linkedin.com/company/win-win-solutions-lk',
                        ],
                    ],
                    [
                        '@context' => 'https://schema.org',
                        '@type' => 'GeneralContractor',
                        'name' => 'Win Win Solutions Construction',
                        'image' => $defaultOgImage,
                        'description' => 'Expert residential construction, architecture, and engineering services in Sri Lanka.',
                        'address' => [
                            '@type' => 'PostalAddress',
                            'streetAddress' => $streetAddress,
                            'addressLocality' => 'Kegalle',
                            'addressRegion' => 'Sabaragamuwa Province',
                            'postalCode' => '71000',
                            'addressCountry' => 'LK',
                        ],
                        'areaServed' => 'Sri Lanka',
                        'telephone' => $hotline,
                        'url' => $frontendBase,
                        'knowsAbout' => [
                            'House Construction',
                            'Architecture',
                            'Solar Panel Installation',
                            'Electrical Wiring',
                        ],
                    ],
                ],
            ],
            'properties' => [
                'page' => 'properties',
                'title' => 'Real Estate Brokering & Verified Land Listings | Win Win Solutions',
                'description' => 'Explore verified clear-deed bare lands, commercial plots, residential houses, and plantation estates across Kegalle, Kandy, Kurunegala, and Colombo.',
                'keywords' => [
                    'properties for sale Sri Lanka',
                    'clear deed land Kegalle',
                    'commercial land Kandy',
                    'real estate brokering Sri Lanka',
                ],
                'canonicalUrl' => $frontendBase . '/properties',
                'openGraph' => [
                    'type' => 'website',
                    'siteName' => 'Win Win Solutions',
                    'title' => 'Verified Properties For Sale | Win Win Solutions',
                    'description' => 'Browse clear Sinnakkara and Bim Saviya properties brokered by Win Win Solutions.',
                    'imageUrl' => $defaultOgImage,
                ],
                'structuredData' => [],
            ],
            'projects' => [
                'page' => 'projects',
                'title' => 'Land Development Projects & Feasibility ERP | Win Win Solutions',
                'description' => 'Review systematically engineered land subdivision projects with lot availability, BOQ feasibility summaries, and Director-approved governance.',
                'keywords' => [
                    'land development projects Sri Lanka',
                    'subdivided land blocks Kegalle',
                    'Kandy cabana land investment',
                    'land feasibility ERP',
                ],
                'canonicalUrl' => $frontendBase . '/projects',
                'openGraph' => [
                    'type' => 'website',
                    'siteName' => 'Win Win Solutions',
                    'title' => 'Land Development Projects | Win Win Solutions',
                    'description' => 'Subdivided residential and tourism land development projects with verified feasibility metrics.',
                    'imageUrl' => $defaultOgImage,
                ],
                'structuredData' => [],
            ],
            'oshen' => [
                'page' => 'oshen',
                'title' => 'Oshen Sathsara Hettiwana | Software Engineer & Director at Win Win Solutions',
                'description' => 'Official portfolio of Oshen Sathsara Hettiwana, Director at Win Win Solutions and Software Engineer from Sri Lanka.',
                'keywords' => [
                    'Oshen Sathsara Hettiwana',
                    'Oshen Sathsara',
                    'Software Engineer Sri Lanka',
                    'Win Win Solutions Director',
                    'Full Stack Developer',
                ],
                'canonicalUrl' => $frontendBase . '/oshen',
                'openGraph' => [
                    'type' => 'profile',
                    'siteName' => 'Win Win Solutions',
                    'title' => 'Oshen Sathsara Hettiwana | Software Engineer & Director',
                    'description' => 'Official portfolio of Oshen Sathsara Hettiwana, Director at Win Win Solutions and Software Engineer.',
                    'imageUrl' => MediaUrl::absolute('img/oshen-sathsara-hettiwana.jpg'),
                ],
                'structuredData' => [
                    [
                        '@context' => 'https://schema.org',
                        '@type' => 'Person',
                        'name' => 'Oshen Sathsara Hettiwana',
                        'jobTitle' => 'Director & Software Engineer',
                        'worksFor' => [
                            '@type' => 'Organization',
                            'name' => 'Win Win Solutions',
                        ],
                        'image' => MediaUrl::absolute('img/oshen-sathsara-hettiwana.jpg'),
                        'sameAs' => [
                            'https://www.linkedin.com/in/oshen-sathsara03/',
                            'https://github.com/oshen03',
                            'https://www.instagram.com/oshen.sathsara.03/',
                        ],
                    ],
                ],
            ],
        ];

        $key = strtolower(trim($page));
        if (! isset($pages[$key])) {
            throw new InvalidArgumentException("Unknown portal metadata page [{$page}].");
        }

        return $pages[$key];
    }
}
