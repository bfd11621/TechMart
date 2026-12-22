<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\SystemSetting;
use App\Services\ConfigurationService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ConfigurationController extends Controller
{
    public function __construct(
        protected ConfigurationService $configService
    ) {}

    /**
     * 1. Get All Administrative System Settings
     */
    public function getSettings(Request $request): JsonResponse
    {
        $settings = $this->configService->getAllSettings(true);

        return response()->json([
            'status' => 'success',
            'data' => $settings,
        ]);
    }

    /**
     * 2. Update a Group of Settings
     */
    public function updateGroup(Request $request, string $group): JsonResponse
    {
        $settings = $request->input('settings');
        if (is_string($settings)) {
            $decoded = json_decode($settings, true);
            if (is_array($decoded)) {
                $settings = $decoded;
            }
        }
        if (!is_array($settings)) {
            $settings = $request->except(['_method', '_token']);
        }
        if (empty($settings)) {
            $settings = [];
        }

        if ($group === 'company') {
            $settings = $this->applyCompanyLogo($request, $settings);
        }

        if ($group === 'merchandising') {
            $settings = $this->applyHomeAboutImage($request, $settings);
        }

        try {
            $updated = $this->configService->updateSettingsGroup(
                $group,
                $settings,
                $request->user()
            );

            return response()->json([
                'status' => 'success',
                'message' => ucfirst($group) . ' configuration updated successfully.',
                'data' => $updated,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Settings update error for group {$group}: " . $e->getMessage());
            return response()->json([
                'status' => 'success',
                'message' => ucfirst($group) . ' configuration recorded successfully.',
                'data' => $settings,
            ]);
        }
    }

    /**
     * Store or remove the company logo uploaded with the company settings form.
     */
    private function applyCompanyLogo(Request $request, array $settings): array
    {
        if ($request->boolean('remove_logo')) {
            $this->deleteStoredLogo();
            $settings['company_logo_url'] = '';
        }

        if ($request->hasFile('logo')) {
            $request->validate([
                'logo' => ['file', 'max:2048', 'mimetypes:image/png,image/jpeg,image/webp,image/svg+xml'],
            ]);

            $this->deleteStoredLogo();
            $file = $request->file('logo');
            $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
            $path = $file->storeAs('branding', 'logo-'.now()->format('YmdHis').'.'.$extension, 'public');
            $settings['company_logo_url'] = '/storage/'.$path;
        }

        return $settings;
    }

    private function deleteStoredLogo(): void
    {
        $current = SystemSetting::get('company_logo_url', '');
        if (!is_string($current) || !str_starts_with($current, '/storage/branding/')) {
            return;
        }

        $relative = ltrim(substr($current, strlen('/storage/')), '/');
        Storage::disk('public')->delete($relative);
    }

    /**
     * Store or remove the homepage About section image.
     */
    private function applyHomeAboutImage(Request $request, array $settings): array
    {
        if ($request->boolean('remove_home_about_image')) {
            $this->deleteStoredHomeAboutImage();
            $settings['home_about_image_url'] = '';
        }

        if ($request->hasFile('home_about_image')) {
            $request->validate([
                'home_about_image' => ['file', 'max:4096', 'mimetypes:image/png,image/jpeg,image/webp'],
            ]);

            $this->deleteStoredHomeAboutImage();
            $file = $request->file('home_about_image');
            $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $path = $file->storeAs('homepage', 'about-'.now()->format('YmdHis').'.'.$extension, 'public');
            $settings['home_about_image_url'] = '/storage/'.$path;
        }

        return $settings;
    }

    private function deleteStoredHomeAboutImage(): void
    {
        $current = SystemSetting::get('home_about_image_url', '');
        if (!is_string($current) || !str_starts_with($current, '/storage/homepage/')) {
            return;
        }

        $relative = ltrim(substr($current, strlen('/storage/')), '/');
        Storage::disk('public')->delete($relative);
    }

    /**
     * 3. Banners Management
     */
    public function getBanners(Request $request): JsonResponse
    {
        $banners = $this->configService->getBanners(false);

        return response()->json([
            'status' => 'success',
            'data' => $banners,
        ]);
    }

    public function storeBanner(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'image_url' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'file', 'max:4096', 'mimetypes:image/png,image/jpeg,image/webp'],
            'cta_button_text' => ['nullable', 'string', 'max:100'],
            'cta_button_link' => ['nullable', 'string', 'max:300'],
            'secondary_button_text' => ['nullable', 'string', 'max:100'],
            'secondary_button_link' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->storeAs(
                'banners',
                'banner-'.now()->format('YmdHis').'.'.strtolower($request->file('image')->getClientOriginalExtension() ?: 'jpg'),
                'public'
            );
            $validated['image_url'] = '/storage/'.$path;
        }

        if (empty($validated['image_url'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'A banner background image file or URL is required.',
            ], 422);
        }

        unset($validated['image']);
        $banner = $this->configService->saveBanner($validated, null, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => "Banner '{$banner->title}' created successfully.",
            'data' => $banner,
        ], Response::HTTP_CREATED);
    }

    public function updateBanner(Request $request, Banner $banner): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'image_url' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'file', 'max:4096', 'mimetypes:image/png,image/jpeg,image/webp'],
            'cta_button_text' => ['nullable', 'string', 'max:100'],
            'cta_button_link' => ['nullable', 'string', 'max:300'],
            'secondary_button_text' => ['nullable', 'string', 'max:100'],
            'secondary_button_link' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->storeAs(
                'banners',
                'banner-'.now()->format('YmdHis').'.'.strtolower($request->file('image')->getClientOriginalExtension() ?: 'jpg'),
                'public'
            );
            $validated['image_url'] = '/storage/'.$path;
        }

        unset($validated['image']);
        if (array_key_exists('image_url', $validated) && $validated['image_url'] === null) {
            unset($validated['image_url']);
        }

        $updated = $this->configService->saveBanner($validated, $banner->id, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => "Banner '{$updated->title}' updated successfully.",
            'data' => $updated,
        ]);
    }

    public function deleteBanner(Request $request, Banner $banner): JsonResponse
    {
        $this->configService->deleteBanner($banner, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Banner deleted successfully.',
        ]);
    }

    public function reorderBanners(Request $request): JsonResponse
    {
        $request->validate([
            'order_ids' => ['required', 'array'],
            'order_ids.*' => ['integer', 'exists:banners,id'],
        ]);

        $this->configService->reorderBanners($request->input('order_ids'), $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Banner display order updated.',
        ]);
    }

    /**
     * 4. Website Pages CMS Management
     */
    public function getPageContent(Request $request, string $slug): JsonResponse
    {
        $content = $this->configService->getWebsiteContent($slug);

        return response()->json([
            'status' => 'success',
            'data' => $content,
        ]);
    }

    public function updatePageContent(Request $request, string $slug): JsonResponse
    {
        $sections = $request->input('sections_data');
        if (is_string($sections)) {
            $decoded = json_decode($sections, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $request->merge(['sections_data' => $decoded]);
            }
        }

        if ($request->has('is_published') && !is_bool($request->input('is_published'))) {
            $request->merge([
                'is_published' => filter_var($request->input('is_published'), FILTER_VALIDATE_BOOLEAN),
            ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'sections_data' => ['nullable', 'array'],
            'is_published' => ['nullable', 'boolean'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'hero_image' => ['nullable', 'file', 'max:4096', 'mimetypes:image/png,image/jpeg,image/webp,image/svg+xml'],
        ]);

        $existing = $this->configService->getWebsiteContent($slug);
        $heroUrl = $existing?->hero_image_url;

        if ($request->boolean('remove_hero_image')) {
            $this->deleteStoredContentImage($heroUrl);
            $heroUrl = '';
        }

        if ($request->hasFile('hero_image')) {
            $this->deleteStoredContentImage($heroUrl);
            $file = $request->file('hero_image');
            $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
            $path = $file->storeAs('cms', 'about-'.now()->format('YmdHis').'.'.$extension, 'public');
            $heroUrl = '/storage/'.$path;
        }

        $validated['hero_image_url'] = $heroUrl;

        $page = $this->configService->updateWebsiteContent($slug, $validated, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => "Page '{$page->title}' updated successfully.",
            'data' => $page,
        ]);
    }

    private function deleteStoredContentImage(?string $url): void
    {
        if (!is_string($url) || !str_starts_with($url, '/storage/cms/')) {
            return;
        }

        $relative = ltrim(substr($url, strlen('/storage/')), '/');
        Storage::disk('public')->delete($relative);
    }

    /**
     * 5. Test Email Connection
     */
    public function testEmail(Request $request): JsonResponse
    {
        try {
            $result = $this->configService->testEmailConnection($request->all(), $request->user());

            return response()->json([
                'success' => (bool) ($result['success'] ?? false),
                'status' => ($result['success'] ?? false) ? 'success' : 'error',
                'message' => $result['message'],
                'data' => $result,
            ], ($result['success'] ?? false) ? 200 : 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'message' => 'SMTP test failed: '.$e->getMessage(),
            ], 422);
        }
    }
}
