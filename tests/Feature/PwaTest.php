<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_manifest_is_valid_and_icons_exist(): void
    {
        $m = json_decode(file_get_contents(public_path('manifest.webmanifest')), true);
        $this->assertSame('HaloDek', $m['name']);
        $this->assertSame('standalone', $m['display']);
        $purposes = collect($m['icons'])->pluck('purpose')->unique()->sort()->values()->all();
        $this->assertSame(['any', 'maskable'], $purposes);
        foreach ($m['icons'] as $icon) {
            $this->assertFileExists(public_path($icon['src']));
        }
        $this->assertFileExists(public_path('offline.html'));
    }

    public function test_pages_link_manifest_and_service_worker_never_caches_html(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('rel="manifest"', false)->assertSee('name="halodek-sw"', false)->assertSee('theme-color', false);

        $sw = file_get_contents(public_path('sw.js'));
        $this->assertStringContainsString("req.mode === 'navigate'", $sw);
        // halaman (navigate) hanya fetch + fallback offline; cache.put hanya di cabang berkas statis
        $this->assertSame(1, substr_count($sw, 'cache.put('));
        $this->assertStringContainsString('STATIC_RE', $sw);
    }

    public function test_install_prompt_once_per_login_and_header_button_always(): void
    {
        $this->seedTeams();
        $u = $this->user(User::ROLE_KARYAWAN, null, ['phone' => '6281234567890', 'must_change_password' => false]);
        $this->post('/login', ['nik' => $u->nik])->assertRedirect();
        $home = route('dashboard');
        $this->get($home)->assertOk()->assertSee('data-pwa-auto', false)->assertSee('data-pwa-chip', false);
        // Halaman berikutnya: tombol di header tetap ada, ajakan otomatis tidak muncul lagi.
        $this->get($home)->assertOk()->assertDontSee('data-pwa-auto', false)->assertSee('data-pwa-chip', false)->assertSee('id="pwa-modal"', false);
        // Login ulang: muncul lagi (browser yang menyembunyikannya bila aplikasi sudah terpasang).
        $this->post('/logout');
        $this->post('/login', ['nik' => $u->nik]);
        $this->get($home)->assertSee('data-pwa-auto', false);
    }

    public function test_login_wording_and_compact_install_button(): void
    {
        $this->get(route('login'))->assertSee('Bidang Umum &amp; IT', false)->assertDontSee('Umum dan IT');
        $this->assertStringContainsString('.topnav .app-chip-t { display: none; }', file_get_contents(public_path('css/halodek.css')));
    }

    public function test_empty_checkbox_cell_only_hidden_in_card_layout(): void
    {
        // Sel centang kosong (laporan selesai/batal) hanya disembunyikan di tampilan kartu HP; di tabel desktop harus tetap ada agar kolom sejajar.
        $css = file_get_contents(public_path('css/halodek.css'));
        $global = preg_replace('/@media[^{]*\{(?:[^{}]*\{[^{}]*\})*[^{}]*\}/', '', $css);
        $this->assertStringNotContainsString('td.bulk-col:empty', $global);
        $this->assertMatchesRegularExpression('/@media \(max-width: 760px\) \{[^@]*td\.bulk-col:empty \{ display: none; \}/', $css);
    }
}
