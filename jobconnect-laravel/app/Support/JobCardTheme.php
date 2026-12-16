<?php

namespace App\Support;

use Illuminate\Support\Str;

class JobCardTheme
{
    /**
     * @return array{brand: string, motif: string, mark: string, start: string, end: string, glow: string, accent: string, label?: string}
     */
    public static function for(?string $companyName): array
    {
        $key = Str::slug(Str::ascii($companyName ?? ''));
        $themes = config('job_card_themes.companies', []);
        $brandKey = $key;

        if (! isset($themes[$brandKey])) {
            foreach (['netflix', 'spotify', 'paypal'] as $brand) {
                if (str_contains($key, $brand)) {
                    $brandKey = $brand;
                    break;
                }
            }
        }

        $knownTheme = $themes[$brandKey] ?? null;

        if (is_array($knownTheme)) {
            return $knownTheme;
        }

        $hue = crc32($key) % 360;
        $endHue = ($hue + 34) % 360;
        $motifs = ['aurora', 'orbit', 'grid', 'prism'];

        return [
            'brand' => 'custom',
            'motif' => $motifs[crc32($key) % count($motifs)],
            'mark' => strtoupper(substr($key ?: 'j', 0, 1)),
            'start' => "hsl({$hue} 58% 25%)",
            'end' => "hsl({$endHue} 48% 12%)",
            'glow' => "hsla({$hue} 85% 68% / .2)",
            'accent' => "hsl({$hue} 88% 78%)",
        ];
    }
}
