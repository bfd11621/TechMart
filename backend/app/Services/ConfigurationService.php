<?php

namespace App\Services;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\WebsiteContent;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ConfigurationService
{
    /**
     * 1. Get All Administrative Settings Grouped by Module
     */
    public function getAllSettings(bool $maskEncrypted = true): array
    {
        $settings = SystemSetting::all();
        $grouped = [];

        foreach ($settings as $setting) {
            $grouped[$setting->group][$setting->key] = $setting->getParsedValue($maskEncrypted);
        }

        // Merge defaults if database hasn't been seeded yet
        return $this->mergeDefaultSettings($grouped);
    }

    /**
     * 2. Update a Group of Settings (Company, General, Merchandising, Navigation, Email)
     */
    public function updateSettingsGroup(string $group, array $values, ?User $user = null): array
    {
        return DB::transaction(function () use ($group, $values, $user) {
            $updatedKeys = [];

            foreach ($values as $key => $val) {
                $setting = SystemSetting::firstOrNew(['key' => $key]);
                $setting->group = $group;

                // Determine type & public flag from existing or schema definitions
                $meta = $this->getSettingMetadata($key, $group);
                $setting->type = $meta['type'];
                $setting->is_public = $meta['is_public'];
                $setting->description = $meta['description'];

                // Skip omitted / masked encrypted secrets so Save does not wipe SMTP password.
                if ($meta['type'] === 'encrypted' && (
                    $val === null
                    || $val === ''
                    || (is_string($val) && preg_match('/^•+$/u', $val))
                )) {
                    continue;
                }

                $setting->setParsedValue($val);
                $setting->save();
                $updatedKeys[] = $key;
            }

            AuditService::log('SETTINGS_UPDATED', null, null, [
                'group' => $group,
                'updated_keys' => $updatedKeys,
                'updated_by' => $user?->name ?? 'Administrator',
            ]);

            return $this->getAllSettings(true)[$group] ?? [];
        });
    }

    /**
     * 3. Get Public Configuration for Frontend Website
     */
    public function getPublicSettings(): array
    {
        $all = $this->getAllSettings(true);

        return [
            'company' => $all['company'] ?? [],
            'merchandising' => $all['merchandising'] ?? [],
            'navigation' => $all['navigation'] ?? [],
            'system' => [
                'currency_code' => $all['system']['currency_code'] ?? 'ETB',
                'currency_symbol' => $all['system']['currency_symbol'] ?? 'ETB',
                'date_format' => $all['system']['date_format'] ?? 'Y-m-d',
                'timezone' => $all['system']['timezone'] ?? 'Africa/Nairobi',
            ],
            'stats' => [
                'categories' => \App\Models\Category::where('is_active', true)->whereNull('parent_id')->count(),
                'products' => \App\Models\Product::where('is_published', true)->count(),
                'brands' => \App\Models\Brand::where('is_active', true)->count(),
                'stores' => \App\Models\Store::where('is_active', true)->count(),
            ],
        ];
    }

    /**
     * 4. Banners Management
     */
    public function getBanners(bool $activeOnly = false)
    {
        return Banner::query()
            ->when($activeOnly, fn($q) => $q->active())
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    public function saveBanner(array $data, ?int $id = null, User $user): Banner
    {
        return DB::transaction(function () use ($data, $id, $user) {
            $banner = $id ? Banner::findOrFail($id) : new Banner();
            $banner->fill([
                'title' => $data['title'],
                'subtitle' => $data['subtitle'] ?? null,
                'badge_text' => $data['badge_text'] ?? null,
                'image_url' => $data['image_url'],
                'cta_button_text' => $data['cta_button_text'] ?? 'Explore Hardware',
                'cta_button_link' => $data['cta_button_link'] ?? '/catalog',
                'secondary_button_text' => $data['secondary_button_text'] ?? null,
                'secondary_button_link' => $data['secondary_button_link'] ?? null,
                'sort_order' => $data['sort_order'] ?? 0,
                'is_active' => $data['is_active'] ?? true,
            ]);
            $banner->save();

            AuditService::log($id ? 'BANNER_UPDATED' : 'BANNER_CREATED', $banner, null, [
                'title' => $banner->title,
                'is_active' => $banner->is_active,
            ]);

            return $banner;
        });
    }

    public function deleteBanner(Banner $banner, User $user): bool
    {
        $bannerTitle = $banner->title;
        $banner->delete();

        AuditService::log('BANNER_DELETED', null, null, [
            'title' => $bannerTitle,
        ]);

        return true;
    }

    public function reorderBanners(array $orderIds, User $user): void
    {
        DB::transaction(function () use ($orderIds, $user) {
            foreach ($orderIds as $index => $bannerId) {
                Banner::where('id', $bannerId)->update(['sort_order' => $index]);
            }

            AuditService::log('BANNERS_REORDERED', null, null, [
                'order_count' => count($orderIds),
            ]);
        });
    }

    /**
     * 5. Website Content Pages Management
     */
    public function getWebsiteContent(string $slug): ?WebsiteContent
    {
        return WebsiteContent::where('slug', $slug)->first();
    }

    public function updateWebsiteContent(string $slug, array $data, User $user): WebsiteContent
    {
        return DB::transaction(function () use ($slug, $data, $user) {
            $content = WebsiteContent::firstOrNew(['slug' => $slug]);
            $payload = [
                'title' => $data['title'],
                'subtitle' => $data['subtitle'] ?? null,
                'content' => $data['content'] ?? null,
                'meta_title' => $data['meta_title'] ?? $data['title'],
                'meta_description' => $data['meta_description'] ?? null,
                'sections_data' => $data['sections_data'] ?? null,
                'is_published' => filter_var($data['is_published'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'updated_by_user_id' => $user->id,
            ];

            if (array_key_exists('hero_image_url', $data)) {
                $payload['hero_image_url'] = $data['hero_image_url'];
            }

            $content->fill($payload);
            $content->save();

            AuditService::log('CONTENT_PAGE_UPDATED', $content, null, [
                'slug' => $slug,
                'title' => $content->title,
            ]);

            return $content;
        });
    }

    /**
     * 6. Test Email Connection & Send Sample RFQ Alert
     */
    public function testEmailConnection(array $config, ?User $user = null): array
    {
        try {
            MailSettingsService::applyFromDatabase();

            $testRecipient = $config['test_recipient']
                ?? ($user?->email)
                ?? (MailSettingsService::notificationRecipients()[0] ?? null)
                ?? MailSettingsService::fromAddress();

            if (!$testRecipient || !filter_var($testRecipient, FILTER_VALIDATE_EMAIL)) {
                return [
                    'success' => false,
                    'message' => 'No valid test recipient. Set RFQ recipients or mail from address in Email settings.',
                ];
            }

            $sampleRfq = null;
            try {
                $sampleRfq = \App\Models\RfqRequest::with(['items.product', 'preferredStore'])->latest()->first();
            } catch (\Throwable) {
                // Ignore DB error if table not yet migrated
            }

            if (!$sampleRfq) {
                $sampleRfq = new \App\Models\RfqRequest([
                    'rfq_number' => 'RFQ-' . date('Y') . '-SAMPLE',
                    'customer_name' => 'Test Customer',
                    'company_name' => SystemSetting::get('company_name', 'iRACK IT Solution'),
                    'customer_email' => $testRecipient,
                    'customer_phone' => SystemSetting::get('company_phone', ''),
                    'location' => SystemSetting::get('company_address', 'Addis Ababa'),
                    'city' => 'Addis Ababa',
                    'customer_notes' => 'SMTP connection test from System Settings.',
                    'submitted_at' => now(),
                ]);

                $sampleProduct1 = new \App\Models\Product([
                    'name' => 'PowerEdge R760 Enterprise 2U Rack Server',
                    'sku' => 'SRV-PE-R760-01',
                ]);
                $item1 = new \App\Models\RfqItem(['quantity' => 1]);
                $item1->setRelation('product', $sampleProduct1);
                $sampleRfq->setRelation('items', collect([$item1]));
            }

            $mailer = config('mail.default', 'log');
            $host = config('mail.mailers.smtp.host');

            try {
                Mail::to($testRecipient)->send(new \App\Mail\AdminRfqNotificationMail($sampleRfq));
                $sentStatus = "Test email dispatched to {$testRecipient} via [{$mailer}]".($host ? " ({$host})" : '').". Reference: {$sampleRfq->rfq_number}.";
            } catch (\Throwable $mailErr) {
                \Illuminate\Support\Facades\Log::info("Admin RFQ notification mail test for {$testRecipient}: " . $mailErr->getMessage());
                return [
                    'success' => false,
                    'message' => 'SMTP delivery failed: '.$mailErr->getMessage(),
                    'recipient' => $testRecipient,
                    'mailer' => $mailer,
                    'host' => $host,
                ];
            }

            return [
                'success' => true,
                'message' => $sentStatus,
                'recipient' => $testRecipient,
                'rfq_number' => $sampleRfq->rfq_number,
                'mailer' => $mailer,
                'host' => $host,
                'from' => MailSettingsService::fromAddress(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Email test failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Metadata definitions for all settings keys
     */
    private function getSettingMetadata(string $key, string $group): array
    {
        $schema = [
            // Company Group
            'company_name' => ['type' => 'string', 'is_public' => true, 'description' => 'Official corporate entity name'],
            'company_logo_url' => ['type' => 'string', 'is_public' => true, 'description' => 'Primary corporate logo URL'],
            'company_description' => ['type' => 'string', 'is_public' => true, 'description' => 'Brief corporate mission statement'],
            'header_tagline' => ['type' => 'string', 'is_public' => true, 'description' => 'Short text shown in the top public header bar'],
            'header_location' => ['type' => 'string', 'is_public' => true, 'description' => 'Short office location shown in the top public header bar'],
            'company_address' => ['type' => 'string', 'is_public' => true, 'description' => 'Headquarters physical address'],
            'company_phone' => ['type' => 'string', 'is_public' => true, 'description' => 'Customer solutions hotline'],
            'company_email' => ['type' => 'string', 'is_public' => true, 'description' => 'Official inquiries email address'],
            'company_website' => ['type' => 'string', 'is_public' => true, 'description' => 'Official website domain'],
            'social_links' => ['type' => 'json', 'is_public' => true, 'description' => 'Social media channels (LinkedIn, X, YouTube)'],

            // General System Group
            'date_format' => ['type' => 'string', 'is_public' => true, 'description' => 'Standard display date format'],
            'timezone' => ['type' => 'string', 'is_public' => true, 'description' => 'Application default timezone'],
            'currency_code' => ['type' => 'string', 'is_public' => true, 'description' => 'Standard commercial currency code (e.g. SAR)'],
            'currency_symbol' => ['type' => 'string', 'is_public' => true, 'description' => 'Display currency symbol'],
            'default_quotation_validity_days' => ['type' => 'integer', 'is_public' => false, 'description' => 'Default proposal price lock days'],
            'stock_min_alert_default' => ['type' => 'integer', 'is_public' => false, 'description' => 'Default low stock warning threshold'],
            'inventory_aging_brackets' => ['type' => 'json', 'is_public' => false, 'description' => 'Days brackets for aging analysis'],
            'pdf_cr_number' => ['type' => 'string', 'is_public' => true, 'description' => 'Commercial Registration (CR) number for PDF headers'],
            'pdf_vat_number' => ['type' => 'string', 'is_public' => true, 'description' => 'Tax / VAT identification number for PDF documents'],
            'pdf_footer_note' => ['type' => 'string', 'is_public' => true, 'description' => 'Standard legal disclosure on PDF documents'],

            // Merchandising Group
            'featured_product_ids' => ['type' => 'json', 'is_public' => true, 'description' => 'Pinned product IDs for homepage showcase'],
            'featured_category_ids' => ['type' => 'json', 'is_public' => true, 'description' => 'Pinned category IDs for homepage'],
            'popular_brand_ids' => ['type' => 'json', 'is_public' => true, 'description' => 'Pinned partner brand IDs for homepage carousel'],
            'show_hero_banner' => ['type' => 'boolean', 'is_public' => true, 'description' => 'Enable or disable homepage hero slider'],
            'show_featured_products' => ['type' => 'boolean', 'is_public' => true, 'description' => 'Display featured datacenter hardware section'],
            'show_categories_grid' => ['type' => 'boolean', 'is_public' => true, 'description' => 'Display 9-category hardware grid'],
            'show_brand_carousel' => ['type' => 'boolean', 'is_public' => true, 'description' => 'Display authorized manufacturer carousel'],
            'home_about_image_url' => ['type' => 'string', 'is_public' => true, 'description' => 'Homepage About section image'],

            // Navigation Group
            'header_navigation' => ['type' => 'json', 'is_public' => true, 'description' => 'Top navigation menu items'],
            'footer_navigation_groups' => ['type' => 'json', 'is_public' => true, 'description' => 'Footer grouped navigation links'],

            // Email Group (Sensitive Encryption)
            'smtp_host' => ['type' => 'string', 'is_public' => false, 'description' => 'SMTP mail server hostname'],
            'smtp_port' => ['type' => 'integer', 'is_public' => false, 'description' => 'SMTP mail server port (587, 465)'],
            'smtp_username' => ['type' => 'string', 'is_public' => false, 'description' => 'SMTP authentication username'],
            'smtp_password' => ['type' => 'encrypted', 'is_public' => false, 'description' => 'Encrypted SMTP password'],
            'smtp_encryption' => ['type' => 'string', 'is_public' => false, 'description' => 'TLS, SSL, or none'],
            'mail_from_name' => ['type' => 'string', 'is_public' => false, 'description' => 'Outgoing notification sender name'],
            'mail_from_address' => ['type' => 'string', 'is_public' => false, 'description' => 'Outgoing notification sender email'],
            'rfq_recipients' => ['type' => 'json', 'is_public' => false, 'description' => 'Administrative email notification recipients for new RFQs'],

            // Notifications Group
            'notify_on_new_rfq' => ['type' => 'boolean', 'is_public' => false, 'description' => 'Email notification when customer submits RFQ'],
            'notify_on_low_stock' => ['type' => 'boolean', 'is_public' => false, 'description' => 'Email notification when SKU reaches threshold'],
            'notify_on_quote_approved' => ['type' => 'boolean', 'is_public' => false, 'description' => 'Notify sales staff upon client quote approval'],
            'notify_on_new_order' => ['type' => 'boolean', 'is_public' => false, 'description' => 'Notify warehouse team upon sales order confirmation'],
        ];

        return $schema[$key] ?? ['type' => 'string', 'is_public' => false, 'description' => ucfirst(str_replace('_', ' ', $key))];
    }

    /**
     * Default baseline settings when database is uninitialized
     */
    private function mergeDefaultSettings(array $grouped): array
    {
        $defaults = [
            'company' => [
                'company_name' => 'iRACK IT Solution Commercial Co.',
                'company_logo_url' => '',
                'company_description' => 'Enterprise datacenter servers, spine-leaf networking, SAN/NAS storage, and online power protection systems.',
                'header_tagline' => 'Official Enterprise IT Hardware & Datacenter Solutions',
                'header_location' => 'Addis Ababa office · General Wingate St',
                'company_address' => '3rd Floor, Wastna Commercial Building, General Wingate St, Addis Ababa',
                'company_phone' => '+251 94 642 8560',
                'company_email' => 'sales@iracktech.com',
                'company_website' => 'https://www.irack.com',
                'social_links' => [
                    'linkedin' => 'https://linkedin.com/company/irack-solutions',
                    'twitter' => 'https://twitter.com/irack_it',
                    'youtube' => 'https://youtube.com/@irack-it',
                    'facebook' => '',
                    'tiktok' => '',
                ],
            ],
            'system' => [
                'date_format' => 'Y-m-d',
                'timezone' => 'Africa/Nairobi',
                'currency_code' => 'ETB',
                'currency_symbol' => 'ETB',
                'default_quotation_validity_days' => 30,
                'stock_min_alert_default' => 5,
                'inventory_aging_brackets' => [30, 60, 90, 180],
                'pdf_cr_number' => '1010892019',
                'pdf_vat_number' => '310982019200003',
                'pdf_footer_note' => 'Certified ISO 9001:2015 Tier-1 hardware distributor. All products backed by manufacturer SLA warranty.',
            ],
            'merchandising' => [
                'featured_product_ids' => [1, 2, 3, 4],
                'featured_category_ids' => [1, 2, 3, 4],
                'popular_brand_ids' => [1, 2, 3, 4],
                'show_hero_banner' => true,
                'show_featured_products' => true,
                'show_categories_grid' => true,
                'show_brand_carousel' => true,
                'home_about_image_url' => '',
            ],
            'navigation' => [
                'header_navigation' => [
                    ['label' => 'Home', 'path' => '/', 'is_active' => true],
                    ['label' => 'Products & Showroom', 'path' => '/catalog', 'is_active' => true],
                    ['label' => 'Categories', 'path' => '/categories', 'is_active' => true],
                    ['label' => 'Compare', 'path' => '/compare', 'is_active' => true],
                    ['label' => 'Brands', 'path' => '/brands', 'is_active' => true],
                    ['label' => 'Solutions & Services', 'path' => '/services', 'is_active' => true],
                    ['label' => 'About Us', 'path' => '/about', 'is_active' => true],
                    ['label' => 'Contact Us', 'path' => '/contact', 'is_active' => true],
                ],
                'footer_navigation_groups' => [
                    [
                        'title' => 'Hardware Categories',
                        'links' => [
                            ['label' => 'Servers & Compute', 'path' => '/catalog?category=servers'],
                            ['label' => 'Networking Switches', 'path' => '/catalog?category=networking'],
                            ['label' => 'Storage SAN/NAS', 'path' => '/catalog?category=storage'],
                            ['label' => 'Online UPS & Power', 'path' => '/catalog?category=power'],
                        ],
                    ],
                    [
                        'title' => 'Solutions & Engineering',
                        'links' => [
                            ['label' => 'Datacenter Containment', 'path' => '/services'],
                            ['label' => 'Structured Fiber Cabling', 'path' => '/services'],
                            ['label' => 'Mission-Critical 24/7 SLA', 'path' => '/services'],
                            ['label' => 'Request for Quotation (RFQ)', 'path' => '/cart'],
                        ],
                    ],
                    [
                        'title' => 'Corporate Governance',
                        'links' => [
                            ['label' => 'About iRACK IT Solution', 'path' => '/about'],
                            ['label' => 'Partner Manufacturers', 'path' => '/brands'],
                            ['label' => 'Procurement Terms', 'path' => '/terms'],
                            ['label' => 'Privacy & Compliance', 'path' => '/privacy'],
                        ],
                    ],
                ],
            ],
            'email' => [
                'smtp_host' => 'smtp.irack.com',
                'smtp_port' => 587,
                'smtp_username' => 'notifications@irack.com',
                'smtp_password' => '••••••••••••',
                'smtp_encryption' => 'tls',
                'mail_from_name' => 'iRACK IT Solution Solutions Desk',
                'mail_from_address' => 'notifications@irack.com',
                'rfq_recipients' => ['sales@iracktech.com'],
            ],
            'notifications' => [
                'notify_on_new_rfq' => true,
                'notify_on_low_stock' => true,
                'notify_on_quote_approved' => true,
                'notify_on_new_order' => true,
            ],
        ];

        foreach ($defaults as $grp => $items) {
            if (!isset($grouped[$grp])) {
                $grouped[$grp] = $items;
            } else {
                $grouped[$grp] = array_merge($items, $grouped[$grp]);
            }
        }

        return $grouped;
    }
}
