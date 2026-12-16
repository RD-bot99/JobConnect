<?php

namespace Tests\Feature;

use App\Support\JobCardTheme;
use Tests\TestCase;

class JobCardThemeTest extends TestCase
{
    public function test_known_companies_get_distinct_visual_motifs(): void
    {
        $netflix = JobCardTheme::for('Netflix');
        $spotify = JobCardTheme::for('Spotify');
        $paypal = JobCardTheme::for('PayPal Maroc');

        $this->assertSame('cinema', $netflix['motif']);
        $this->assertSame('soundwave', $spotify['motif']);
        $this->assertSame('network', $paypal['motif']);
        $this->assertSame('NETFLIX', $netflix['label']);
        $this->assertSame('#E50914', $netflix['start']);
        $this->assertSame('#141414', $netflix['end']);
        $this->assertSame('#1DB954', $spotify['start']);
        $this->assertSame('#121212', $spotify['end']);
        $this->assertSame('#003087', $paypal['start']);
        $this->assertNotSame($netflix['start'], $spotify['start']);
        $this->assertNotSame($spotify['start'], $paypal['start']);
    }

    public function test_other_companies_get_a_stable_custom_theme(): void
    {
        $theme = JobCardTheme::for('Nova Atelier');

        $this->assertSame($theme, JobCardTheme::for('Nova Atelier'));
        $this->assertSame('custom', $theme['brand']);
        $this->assertContains($theme['motif'], ['aurora', 'orbit', 'grid', 'prism']);
        $this->assertNotSame($theme['start'], JobCardTheme::for('Cedar Digital')['start']);
    }

    public function test_accented_company_name_uses_its_configured_theme(): void
    {
        $theme = JobCardTheme::for('Médina Studio');

        $this->assertSame('medina', $theme['brand']);
        $this->assertSame('prism', $theme['motif']);
    }
}
