<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NeonCyanButtonStylingTest extends TestCase
{
    use RefreshDatabase;

    public function test_retro_neon_scss_defines_black_or_dark_text_color_for_btn_neon_cyan(): void
    {
        $scssContent = file_get_contents(resource_path('sass/retro-neon.scss'));

        $this->assertNotFalse($scssContent);

        // Verify .btn-neon-cyan rules exist
        $this->assertStringContainsString('.btn-neon-cyan', $scssContent);

        // Verify black/dark text color is explicitly applied to .btn-neon-cyan
        $this->assertMatchesRegularExpression(
            '/\.btn-neon-cyan[^{]*\{[^}]*color:\s*(#000000|#0a0814|black)[^;]*!important/s',
            $scssContent
        );

        // Verify hover/focus/active states maintain black/dark text color
        $this->assertMatchesRegularExpression(
            '/\.btn-neon-cyan:hover[^{]*\{[^}]*color:\s*(#000000|#0a0814|black)[^;]*!important/s',
            $scssContent
        );

        // Verify child elements maintain black/dark text color
        $this->assertMatchesRegularExpression(
            '/(\*|span|i)[^}]*color:\s*(#000000|#0a0814|black)[^;]*!important/s',
            $scssContent
        );
    }

    public function test_all_blade_templates_with_btn_neon_cyan_include_text_black(): void
    {
        $viewsPath = resource_path('views');
        $directory = new \RecursiveDirectoryIterator($viewsPath);
        $iterator = new \RecursiveIteratorIterator($directory);
        $bladeFiles = new \RegexIterator($iterator, '/^.+\.blade\.php$/i', \RecursiveRegexIterator::GET_MATCH);

        $matchesFound = 0;

        foreach ($bladeFiles as $file) {
            $filePath = $file[0];
            $content = file_get_contents($filePath);

            if (str_contains($content, 'btn-neon-cyan')) {
                // Find all HTML elements or class attributes with btn-neon-cyan
                preg_match_all('/class="[^"]*btn-neon-cyan[^"]*"/i', $content, $classMatches);
                foreach ($classMatches[0] as $classAttr) {
                    $matchesFound++;
                    $this->assertStringContainsString(
                        'text-black',
                        $classAttr,
                        "Failed asserting that {$classAttr} in {$filePath} includes text-black"
                    );
                }
            }
        }

        $this->assertGreaterThan(0, $matchesFound);
    }

    public function test_pages_with_btn_neon_cyan_render_correctly(): void
    {
        $role = Role::firstOrCreate(['name' => 'Marshall']);
        $user = User::factory()->create();
        $user->assignRole($role);

        // Test plans index which has the "Apply Filters" button with .btn-neon-cyan
        $response = $this->actingAs($user)->get(route('plans.index'));

        $response->assertStatus(200);
        $response->assertSee('btn-neon-cyan');
        $response->assertSee('btn-neon-cyan text-black');

        // Test executors index which has .btn-neon-cyan action buttons
        $response = $this->actingAs($user)->get(route('executors.index'));

        $response->assertStatus(200);
        $response->assertSee('btn-neon-cyan');
        $response->assertSee('btn-neon-cyan text-black');
    }
}
