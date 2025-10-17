<?php

namespace App\Helpers;

class ViteHelper
{
    /**
     * Check if Vite manifest exists
     */
    public static function manifestExists(): bool
    {
        return file_exists(public_path('build/manifest.json'));
    }

    /**
     * Get Vite assets with fallback
     */
    public static function getViteAssets(array $assets): array
    {
        if (self::manifestExists()) {
            return $assets;
        }

        // Return empty array if manifest doesn't exist
        return [];
    }

    /**
     * Check if we're in development mode
     */
    public static function isDevelopment(): bool
    {
        return app()->environment('local', 'development');
    }

    /**
     * Get fallback warning HTML
     */
    public static function getFallbackWarning(): string
    {
        if (self::manifestExists()) {
            return '';
        }

        return '
        <div class="alert alert-warning" style="margin: 20px; padding: 15px; border: 1px solid #f0ad4e; background-color: #fcf8e3; border-radius: 4px;">
            <h4 style="margin-top: 0; color: #8a6d3b;">⚠️ Assets Not Built</h4>
            <p style="margin-bottom: 10px; color: #8a6d3b;">
                The Vite manifest file is missing. This usually means the assets haven\'t been built for production.
            </p>
            <p style="margin-bottom: 0; color: #8a6d3b;">
                <strong>To fix this:</strong> Run <code>npm run build</code> locally and upload the <code>public/build</code> folder to your server.
            </p>
        </div>';
    }

    /**
     * Get development server URL
     */
    public static function getDevServerUrl(): string
    {
        return 'http://localhost:5173';
    }

    /**
     * Check if Vite dev server is running
     */
    public static function isDevServerRunning(): bool
    {
        if (!self::isDevelopment()) {
            return false;
        }

        $context = stream_context_create([
            'http' => [
                'timeout' => 1,
                'method' => 'GET'
            ]
        ]);

        $result = @file_get_contents(self::getDevServerUrl(), false, $context);
        return $result !== false;
    }
}
