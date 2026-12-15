<?php

namespace Tests\Feature;

use App\Models\Periode;
use App\Models\Symptom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_reports(): void
    {
        $this->get(route('laporan.periode'))->assertRedirect(route('login'));
        $this->get(route('laporan.gejala'))->assertRedirect(route('login'));
    }

    public function test_periode_report_is_a_pdf(): void
    {
        Periode::factory()->count(3)->create();

        $response = $this->actingAs(User::factory()->create())->get(route('laporan.periode'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_symptom_report_is_a_pdf(): void
    {
        Symptom::factory()->count(3)->create();

        $response = $this->actingAs(User::factory()->create())->get(route('laporan.gejala'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_report_with_many_rows_spans_several_pages(): void
    {
        Periode::factory()->count(80)->create();

        $response = $this->actingAs(User::factory()->create())->get(route('laporan.periode'));

        $response->assertOk();
        $this->assertGreaterThan(1, preg_match_all('/\/Type\s*\/Page\b/', $response->getContent()));
    }
}
