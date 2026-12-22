<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WarningButtonStylingTest extends TestCase
{
    use RefreshDatabase;

    public function test_retro_neon_scss_defines_black_text_color_for_btn_warning(): void
    {
        $scssContent = file_get_contents(resource_path('sass/retro-neon.scss'));

        $this->assertNotFalse($scssContent);

        // Verify .btn-warning rules exist
        $this->assertStringContainsString('.btn-warning', $scssContent);

        // Verify black text color is explicitly applied to .btn-warning
        $this->assertMatchesRegularExpression(
            '/\.btn-warning[^{]*\{[^}]*color:\s*(#000000|#0a0814|black)[^;]*!important/s',
            $scssContent
        );

        // Verify hover/focus/active states maintain black text color
        $this->assertMatchesRegularExpression(
            '/\.btn-warning:hover[^{]*\{[^}]*color:\s*(#000000|#0a0814|black)[^;]*!important/s',
            $scssContent
        );

        // Verify child elements maintain black text color
        $this->assertMatchesRegularExpression(
            '/\.btn-warning[^{]*\{[^}]*(\*|span|i)[^}]*color:\s*(#000000|#0a0814|black)[^;]*!important/s',
            $scssContent
        );
    }

    public function test_all_blade_templates_with_btn_warning_include_text_black(): void
    {
        $viewsPath = resource_path('views');
        $directory = new \RecursiveDirectoryIterator($viewsPath);
        $iterator = new \RecursiveIteratorIterator($directory);
        $bladeFiles = new \RegexIterator($iterator, '/^.+\.blade\.php$/i', \RecursiveRegexIterator::GET_MATCH);

        $matchesFound = 0;

        foreach ($bladeFiles as $file) {
            $filePath = $file[0];
            $content = file_get_contents($filePath);

            if (str_contains($content, 'btn-warning')) {
                // Find all HTML elements or class attributes with btn-warning
                preg_match_all('/class="[^"]*\bbtn-warning\b[^"]*"/i', $content, $classMatches);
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

    public function test_profile_page_with_btn_warning_renders_correctly(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $executorRole = Role::firstOrCreate(['name' => 'Executor']);

        $admin = User::factory()->create(['name' => 'System Admin']);
        $admin->assignRole($adminRole);

        $executor = User::factory()->create(['name' => 'Agent Neo']);
        $executor->assignRole($executorRole);

        // When viewing another operative's profile as Admin, the Edit Operative btn-warning button is rendered
        $response = $this->actingAs($admin)->get(route('profile.show', $executor));

        $response->assertStatus(200);
        $response->assertSee('btn-warning');
        $response->assertSee('btn-warning text-black');
    }
}
