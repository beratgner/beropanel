<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LayoutController extends Controller
{
    public function getLayout(): JsonResponse
    {
        try {
            \Log::info('🔍 getLayout() called');
            
            // Try to get from Settings table first
            $layoutSetting = DB::table('settings')->where('name', 'layout_data')->first();
            $components = [];
            $navbarConfig = [];
            $source = null;
            
            \Log::info('🔍 Layout setting found: ' . ($layoutSetting ? 'YES' : 'NO'));
            
            if ($layoutSetting) {
                $rawData = json_decode($layoutSetting->value, true);
                $source = 'settings_table';
                \Log::info('Loaded layout data from settings table');
                \Log::info('🔍 Raw data keys: ' . (is_array($rawData) ? implode(', ', array_keys($rawData)) : 'NOT_ARRAY'));
                
                // ALWAYS normalize to { components: [...], navbar_config: {...} } format
                if (isset($rawData['layout_data']) && is_array($rawData['layout_data'])) {
                    // Database format: { name, layout_data: [...], navbar_config: {...}, updated_at }
                    $components = $rawData['layout_data'];
                    $navbarConfig = $rawData['navbar_config'] ?? [];
                    \Log::info('Normalized from database format (layout_data -> components)');
                } elseif (isset($rawData['components']) && is_array($rawData['components'])) {
                    // Already normalized format: { components: [...], navbar_config: {...} }
                    $components = $rawData['components'];
                    $navbarConfig = $rawData['navbar_config'] ?? [];
                    \Log::info('Using already normalized format');
                }
            } else {
                // Create default layout_data record
                $this->ensureLayoutDataRecord();
                $source = 'default';
                \Log::info('Created default layout_data record');
            }
            
            // Ensure navbar_config has proper structure
            if (empty($navbarConfig) || !isset($navbarConfig['buttons'])) {
                $navbarConfig = [
                    'buttons' => [
                        ['id' => 1, 'icon' => 'home', 'text' => 'Home', 'color' => '#3B82F6', 'link' => '/'],
                        ['id' => 2, 'icon' => 'heart', 'text' => 'Favorites', 'color' => '#EF4444', 'link' => '/favorites'],
                        ['id' => 3, 'icon' => 'shopping-cart', 'text' => 'Cart', 'color' => '#10B981', 'link' => '/cart'],
                        ['id' => 4, 'icon' => 'user', 'text' => 'Profile', 'color' => '#8B5CF6', 'link' => '/profile']
                    ]
                ];
                $source = $source ?: 'default';
                \Log::info('Using default navbar configuration');
            }
            
            // Build normalized response - ALWAYS return { components: [...], navbar_config: {...} }
            $normalizedData = [
                'components' => $components,
                'navbar_config' => $navbarConfig
            ];
            
            \Log::info('✅ Layout loaded and normalized successfully', [
                'source' => $source,
                'components_count' => count($components),
                'navbar_buttons_count' => count($navbarConfig['buttons']),
                'response_format' => 'normalized'
            ]);
            
            \Log::info('🔍 Returning normalized data:', [
                'components_count' => count($components),
                'navbar_buttons_count' => count($navbarConfig['buttons'] ?? []),
                'response_keys' => array_keys($normalizedData)
            ]);
            
            // Return the normalized format directly (not wrapped in 'data')
            return response()->json($normalizedData);
        } catch (\Exception $e) {
            \Log::error('❌ Failed to load layout: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load layout: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function save(Request $request): JsonResponse
    {
        try {
            \Log::info('💾 save() called');
            \Log::info('Request data:', $request->all());
            
            $layoutData = $request->all();
            
            // Validate required fields
            if (!isset($layoutData['layout_data']) || !isset($layoutData['navbar_config'])) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Missing required fields: layout_data and navbar_config'
                ], 400);
            }
            
            // Clean component data
            $cleanedComponents = array_map([$this, 'cleanComponentData'], $layoutData['layout_data']);
            
            // Build full layout data structure
            $fullLayoutData = [
                'name' => $layoutData['name'] ?? 'Layout ' . now()->format('d.m.Y'),
                'layout_data' => $cleanedComponents,
                'navbar_config' => $layoutData['navbar_config'],
                'updated_at' => $layoutData['updated_at'] ?? now()->toISOString()
            ];
            
            // Convert to JSON
            $jsonData = json_encode($fullLayoutData, JSON_PRETTY_PRINT);
            
            \Log::info('💾 Saving layout data:', [
                'components_count' => count($cleanedComponents),
                'navbar_buttons_count' => count($layoutData['navbar_config']['buttons'] ?? []),
                'json_length' => strlen($jsonData)
            ]);
            
            // Save to settings table
            DB::table('settings')->updateOrInsert(
                ['name' => 'layout_data'],
                ['value' => $jsonData, 'updated_at' => now()]
            );
            
            \Log::info('✅ Layout saved successfully');
            
            return response()->json([
                'ok' => true,
                'message' => 'Layout saved successfully',
                'saved' => $fullLayoutData
            ]);
            
        } catch (\Exception $e) {
            \Log::error('❌ Failed to save layout: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'ok' => false,
                'error' => 'Failed to save layout: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function uploadImage(Request $request): JsonResponse
    {
        try {
            \Log::info('📸 uploadImage() called');
            \Log::info('📸 Request files:', $request->allFiles());
            
            if (!$request->hasFile('image')) {
                \Log::error('❌ No image file in request');
                return response()->json([
                    'ok' => false,
                    'error' => 'No image file provided'
                ], 400);
            }
            
            $file = $request->file('image');
            \Log::info('📸 File details:', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'is_valid' => $file->isValid()
            ]);
            
            // Validate image
            if (!$file->isValid()) {
                \Log::error('❌ File is not valid');
                return response()->json([
                    'ok' => false,
                    'error' => 'Invalid image file'
                ], 400);
            }
            
            // Ensure storage/images/banner directory exists
            $bannerPath = storage_path('app/public/images/banner');
            if (!file_exists($bannerPath)) {
                mkdir($bannerPath, 0755, true);
                \Log::info('📁 Created banner directory: ' . $bannerPath);
            }
            
            // Check if directory is writable
            if (!is_writable($bannerPath)) {
                \Log::error('❌ Banner directory is not writable');
                chmod($bannerPath, 0755);
            }
            
            // Store image in storage/images/banner/
            $path = $file->store('images/banner', 'public');
            \Log::info('📸 File stored at path: ' . $path);
            
            // Check if file actually exists
            $fullPath = storage_path('app/public/' . $path);
            \Log::info('📸 Full file path: ' . $fullPath);
            \Log::info('📸 File exists: ' . (file_exists($fullPath) ? 'YES' : 'NO'));
            
            if (file_exists($fullPath)) {
                \Log::info('📸 File size: ' . filesize($fullPath) . ' bytes');
            }
            
            // Get website URL from settings
            $websiteUrl = $this->getWebsiteUrl();
            
            // Build full URL - storage link ile doğru yol
            $url = rtrim($websiteUrl, '/') . '/storage/' . $path;
            
            \Log::info('✅ Image uploaded successfully', [
                'path' => $path,
                'url' => $url,
                'file_exists' => file_exists($fullPath)
            ]);
            
            return response()->json([
                'ok' => true,
                'url' => $url
            ]);
            
        } catch (\Exception $e) {
            \Log::error('❌ Failed to upload image: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'ok' => false,
                'error' => 'Failed to upload image: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function resetLayout(): JsonResponse
    {
        try {
            \Log::info('🔄 resetLayout() called');
            
            // Reset to default layout
            $defaultLayout = [
                'name' => 'Layout ' . now()->format('d.m.Y'),
                'layout_data' => [],
                'navbar_config' => [
                    'buttons' => [
                        ['id' => 1, 'icon' => 'home', 'text' => 'Home', 'color' => '#3B82F6', 'link' => '/'],
                        ['id' => 2, 'icon' => 'heart', 'text' => 'Favorites', 'color' => '#EF4444', 'link' => '/favorites'],
                        ['id' => 3, 'icon' => 'shopping-cart', 'text' => 'Cart', 'color' => '#10B981', 'link' => '/cart'],
                        ['id' => 4, 'icon' => 'user', 'text' => 'Profile', 'color' => '#8B5CF6', 'link' => '/profile']
                    ]
                ],
                'updated_at' => now()->toISOString()
            ];
            
            $jsonData = json_encode($defaultLayout, JSON_PRETTY_PRINT);
            
            DB::table('settings')->updateOrInsert(
                ['name' => 'layout_data'],
                ['value' => $jsonData, 'updated_at' => now()]
            );
            
            \Log::info('✅ Layout reset successfully');
            
            return response()->json([
                'ok' => true,
                'message' => 'Layout reset successfully'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('❌ Failed to reset layout: ' . $e->getMessage());
            return response()->json([
                'ok' => false,
                'error' => 'Failed to reset layout: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function cleanComponentData($component)
    {
        if (!is_array($component)) {
            return $component;
        }
        
        // Clean null values
        $cleaned = array_filter($component, function($value) {
            return $value !== null && $value !== '';
        });
        
        // Handle nested structures
        if (isset($cleaned['data']) && is_array($cleaned['data'])) {
            // Special handling for image-banner type
            if (isset($cleaned['type']) && $cleaned['type'] === 'image-banner') {
                // Keep image-banner data structure intact
                return $cleaned;
            }
            
            $cleaned['data'] = array_filter($cleaned['data'], function($value) {
                return $value !== null && $value !== '';
            });
            
            // Handle banners array
            if (isset($cleaned['data']['banners']) && is_array($cleaned['data']['banners'])) {
                $cleaned['data']['banners'] = array_map(function($banner) {
                    return array_filter($banner, function($value) {
                        return $value !== null && $value !== '';
                    });
                }, $cleaned['data']['banners']);
            }
        }
        
        return $cleaned;
    }
    
    private function getWebsiteUrl(): string
    {
        // Hardcode the correct domain for now
        $correctUrl = 'https://cicekweb.goodbilisim.com';
        \Log::info('🌐 Using hardcoded URL: ' . $correctUrl);
        return $correctUrl;
        
        // TODO: Fix database website_url later
        /*
        try {
            $websiteUrl = DB::table('settings')->where('name', 'website_url')->value('value');
            if ($websiteUrl) {
                \Log::info('🌐 Using website_url from database: ' . $websiteUrl);
                return $websiteUrl;
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to get website_url from settings: ' . $e->getMessage());
        }
        
        // Fallback to request host
        $fallbackUrl = request()->getSchemeAndHttpHost();
        \Log::info('🌐 Using fallback URL: ' . $fallbackUrl);
        return $fallbackUrl;
        */
    }
    
    private function ensureLayoutDataRecord(): void
    {
        try {
            $existing = DB::table('settings')->where('name', 'layout_data')->first();
            
            if (!$existing) {
                $defaultLayout = [
                    'name' => 'Layout ' . now()->format('d.m.Y'),
                    'layout_data' => [],
                    'navbar_config' => [
                        'buttons' => [
                            ['id' => 1, 'icon' => 'home', 'text' => 'Home', 'color' => '#3B82F6', 'link' => '/'],
                            ['id' => 2, 'icon' => 'heart', 'text' => 'Favorites', 'color' => '#EF4444', 'link' => '/favorites'],
                            ['id' => 3, 'icon' => 'shopping-cart', 'text' => 'Cart', 'color' => '#10B981', 'link' => '/cart'],
                            ['id' => 4, 'icon' => 'user', 'text' => 'Profile', 'color' => '#8B5CF6', 'link' => '/profile']
                        ]
                    ],
                    'updated_at' => now()->toISOString()
                ];
                
                $jsonData = json_encode($defaultLayout, JSON_PRETTY_PRINT);
                
                DB::table('settings')->insert([
                    'name' => 'layout_data',
                    'value' => $jsonData,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                \Log::info('✅ Created default layout_data record');
            }
        } catch (\Exception $e) {
            \Log::error('❌ Failed to ensure layout_data record: ' . $e->getMessage());
        }
    }
}