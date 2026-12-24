<?php

namespace Tests\Feature\Api;

use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class V1PortalApiTest extends TestCase
{
    public function test_home_endpoint_returns_camel_case_payload_with_absolute_urls_and_no_pii(): void
    {
        $response = $this->getJson('/api/v1/home');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'propertyAds',
                    'featuredProperties',
                    'activeProjects',
                    'stats' => [
                        'totalPerches',
                        'totalProjectValue',
                        'activeListingsCount',
                        'activePropertyAdsCount',
                        'activeProjectsCount',
                    ],
                    'services',
                    'highlights',
                    'officeLocationGuide',
                    'company' => [
                        'name',
                        'legalName',
                        'registrationNumber',
                        'logoUrl',
                        'contact',
                    ],
                    'meta' => [
                        'page',
                        'title',
                        'description',
                        'canonicalUrl',
                        'openGraph',
                        'structuredData',
                    ],
                ],
            ]);

        $ads = $response->json('data.propertyAds');
        $this->assertNotEmpty($ads);
        foreach ($ads as $ad) {
            $this->assertStringStartsWith('http', $ad['imageUrl']);
            $this->assertStringNotContainsString(' ', $ad['imageUrl']);
        }

        $body = $response->getContent();
        $this->assertStringNotContainsString('seller_nic', $body);
        $this->assertStringNotContainsString('expected_net_price', $body);
        $this->assertStringNotContainsString('agreed_commission_pct', $body);
        $this->assertStringNotContainsString('landowner_nic', $body);
        $this->assertStringNotContainsString('introducer_commission', $body);
    }

    public function test_properties_index_supports_filters_pagination_and_strips_seller_pii(): void
    {
        $response = $this->getJson('/api/v1/properties');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'slug',
                        'title',
                        'propertyType',
                        'status',
                        'isFeatured',
                        'location' => ['province', 'district', 'city', 'address', 'googleMapsPin', 'coordinates'],
                        'extent' => ['acres', 'roods', 'perches', 'totalPerches', 'formatted'],
                        'pricing' => ['currency', 'priceType', 'askingPrice', 'pricePerPerch'],
                        'legal' => ['deedType', 'surveyPlanNumber', 'surveyDate', 'surveyorName'],
                        'primaryImageUrl',
                        'heroImageUrl',
                        'gallery',
                        'whatsappUrl',
                    ],
                ],
                'facets' => ['districts', 'propertyTypes', 'priceRanges'],
                'meta' => ['currentPage', 'lastPage', 'perPage', 'total'],
                'links' => ['first', 'last', 'prev', 'next'],
            ]);

        // Ensure unpublished listings (e.g. 'Inspection Scheduled') are excluded
        foreach ($response->json('data') as $item) {
            $this->assertSame('Published', $item['status']);
            $this->assertStringStartsWith('http', $item['primaryImageUrl']);
            $this->assertStringNotContainsString(' ', $item['primaryImageUrl']);
        }

        // Verify strict seller PII exclusion
        $content = $response->getContent();
        foreach ([
            'seller_name',
            'seller_phone',
            'seller_address',
            'seller_nic',
            'expected_net_price',
            'agreed_commission_pct',
            'agreed_commission_fixed',
            '541290871V',
            '077 789 4512',
            'Deshamanya Sarath Jayawardena',
        ] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $content);
        }

        // Filter by district & priceRange
        $filtered = $this->getJson('/api/v1/properties?district=Kandy&priceRange=above_50m');
        $filtered->assertOk();
        $filteredItems = $filtered->json('data');
        $this->assertNotEmpty($filteredItems);
        foreach ($filteredItems as $item) {
            $this->assertSame('Kandy', $item['location']['district']);
            $this->assertGreaterThan(50000000, $item['pricing']['askingPrice']);
        }
    }

    public function test_property_show_returns_detail_with_related_properties_and_404_for_missing(): void
    {
        $property = BrokerageProperty::where('status', 'Published')->firstOrFail();

        $response = $this->getJson('/api/v1/properties/' . $property->slug);

        $response->assertOk()
            ->assertJsonPath('data.slug', $property->slug)
            ->assertJsonStructure([
                'data' => ['id', 'slug', 'title', 'pricing', 'extent', 'legal', 'primaryImageUrl'],
                'relatedProperties',
            ]);

        $this->getJson('/api/v1/properties/non-existent-property-slug')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_property_ads_endpoint_filters_by_category(): void
    {
        $response = $this->getJson('/api/v1/property-ads?category=' . urlencode('House for Sale'));

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'slug', 'title', 'category', 'aspectRatio', 'imageUrl', 'whatsappUrl', 'specs'],
                ],
                'meta' => ['total', 'categories'],
            ]);

        $this->assertNotEmpty($response->json('data'));
        foreach ($response->json('data') as $ad) {
            $this->assertSame('House for Sale', $ad['category']);
            $this->assertStringStartsWith('http', $ad['imageUrl']);
        }
    }

    public function test_projects_endpoints_return_feasibility_data_strip_pii_and_serve_reports(): void
    {
        $listResponse = $this->getJson('/api/v1/projects');
        $listResponse->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'code', 'name', 'location', 'branch', 'status', 'extent', 'financials', 'governance', 'reports'],
                ],
                'meta' => ['total'],
            ]);

        $detailResponse = $this->getJson('/api/v1/projects/PRJ-CAB-001');
        $detailResponse->assertOk()
            ->assertJsonPath('data.code', 'PRJ-CAB-001')
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'code',
                    'name',
                    'extent' => ['totalPerches', 'saleablePerches', 'reservationsPerches'],
                    'financials' => ['currency', 'totalEstimatedCost', 'totalProjectedSales', 'projectedProfit', 'roiOnCost'],
                    'lots' => [
                        '*' => ['id', 'lotNumber', 'extentPerches', 'pricePerPerch', 'totalPrice', 'status', 'salesMethod'],
                    ],
                    'governance' => ['assistantManager', 'accountsManager', 'branchManager', 'director'],
                    'reports' => ['pdfUrl', 'excelUrl'],
                ],
            ]);

        // Verify strict landowner, introducer, and buyer PII exclusion
        $body = $detailResponse->getContent();
        foreach ([
            'landowner_name',
            'landowner_phone',
            'landowner_nic',
            'introducer_name',
            'introducer_phone',
            'introducer_commission',
            'buyer_name',
            'buyer_phone',
            'buyer_nic',
            '841520981V',
            '0706373040',
            'Mr Asitha Bandara Herath',
            'Dr. Samantha W.',
        ] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $body);
        }

        // Report downloads via /api/v1
        $pdfResponse = $this->get('/api/v1/projects/PRJ-CAB-001/reports/pdf');
        $pdfResponse->assertOk();
        $this->assertSame('application/pdf', $pdfResponse->headers->get('content-type'));

        $excelResponse = $this->get('/api/v1/projects/PRJ-CAB-001/reports/excel');
        $excelResponse->assertOk();
    }

    public function test_services_and_meta_endpoints_work(): void
    {
        $this->getJson('/api/v1/services')
            ->assertOk()
            ->assertJsonPath('meta.total', 4)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'number', 'slug', 'title', 'shortDescription', 'icon', 'highlights'],
                ],
            ]);

        $this->getJson('/api/v1/meta/home')
            ->assertOk()
            ->assertJsonPath('data.page', 'home')
            ->assertJsonStructure(['data' => ['title', 'description', 'keywords', 'canonicalUrl', 'openGraph', 'structuredData']]);

        $this->getJson('/api/v1/meta/unknown-page')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_inquiry_submission_validates_persists_and_throttles(): void
    {
        $property = BrokerageProperty::where('status', 'Published')->firstOrFail();

        // Validation error returns 422 with camelCase field keys
        $invalid = $this->postJson('/api/v1/inquiries', [
            'customerName' => '',
            'customerPhone' => '',
            'customerEmail' => 'not-an-email',
            'propertyId' => 999999,
        ]);

        $invalid->assertStatus(422)
            ->assertJsonValidationErrors(['customerName', 'customerPhone', 'customerEmail', 'propertyId']);

        // Valid inquiry submission returns 201 and creates BrokerageLead
        $phone = '077 889 4411';
        BrokerageLead::where('customer_phone', $phone)->forceDelete();

        $valid = $this->postJson('/api/v1/inquiries', [
            'customerName' => 'API Test Buyer',
            'customerPhone' => $phone,
            'customerEmail' => 'apibuyer@example.lk',
            'propertyId' => $property->id,
            'budget' => 45000000,
            'notes' => 'Requesting site visit via headless Next.js API.',
            'privacy_acknowledged' => true,
            'marketing_consent' => false,
            'privacy_policy_version' => '2026-12-24',
        ]);

        $valid->assertCreated()
            ->assertJsonPath('data.customerName', 'API Test Buyer')
            ->assertJsonPath('data.propertyId', $property->id)
            ->assertJsonPath('data.stage', 'New');

        $this->assertDatabaseHas('brokerage_leads', [
            'customer_name' => 'API Test Buyer',
            'customer_phone' => $phone,
            'property_id' => $property->id,
        ]);

        // Cleanup created test lead & consent audit row
        $leadIds = BrokerageLead::where('customer_phone', $phone)->pluck('id');
        \App\Models\PrivacyConsent::where('phone', $phone)->delete();
        BrokerageLead::whereIn('id', $leadIds)->forceDelete();

        // Rate limiting: 5 requests/minute allowed on inquiries limiter; test from an isolated IP
        $rateTestIp = '198.51.100.42';
        RateLimiter::clear('inquiries|' . $rateTestIp);

        for ($i = 0; $i < 5; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $rateTestIp])
                ->postJson('/api/v1/inquiries', [
                    'customerName' => '',
                ])
                ->assertStatus(422);
        }

        $this->withServerVariables(['REMOTE_ADDR' => $rateTestIp])
            ->postJson('/api/v1/inquiries', [
                'customerName' => 'Rate Limited User',
                'customerPhone' => '077 111 2222',
            ])
            ->assertStatus(429)
            ->assertJsonStructure(['message']);
    }

    public function test_cors_headers_allow_nextjs_origin_with_credentials(): void
    {
        $response = $this->withHeaders([
            'Origin' => 'http://localhost:3000',
        ])->getJson('/api/v1/services');

        $response->assertOk();
        $this->assertSame('http://localhost:3000', $response->headers->get('Access-Control-Allow-Origin'));
        $this->assertSame('true', $response->headers->get('Access-Control-Allow-Credentials'));
    }

    public function test_sanctum_token_authentication_flow(): void
    {
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();

        $user = User::where('email', 'director@winwinsolutions.lk')->firstOrFail();

        $tokenResponse = $this->postJson('/api/v1/auth/token', [
            'email' => $user->email,
            'password' => 'WinWin@2026',
            'deviceName' => 'phpunit-nextjs',
        ]);

        $tokenResponse->assertOk()
            ->assertJsonPath('data.tokenType', 'Bearer')
            ->assertJsonPath('data.user.email', $user->email);

        $token = $tokenResponse->json('data.accessToken');
        $this->assertNotEmpty($token);

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();
    }
}
