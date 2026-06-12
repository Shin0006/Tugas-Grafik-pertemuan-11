<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_displays_calculated_metrics_and_insights(): void
    {
        $response = $this->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('Dashboard Penjualan Ritel')
            ->assertSee('Rp6,875 M')
            ->assertSee('10.535')
            ->assertSee('+71,4%')
            ->assertSee('Retur Agustus menjadi anomali operasional utama')
            ->assertSee('Indonesia Timur menyimpan ruang pertumbuhan');
    }

    public function test_sales_data_can_be_exported_as_csv(): void
    {
        $response = $this->get(route('dashboard.export'));

        $response
            ->assertOk()
            ->assertDownload('data-dashboard-penjualan-2025.csv');

        $content = $response->streamedContent();

        $this->assertStringContainsString('Januari,420,700,3.1', $content);
        $this->assertStringContainsString('Desember,720,1040,3.5', $content);
    }
}
