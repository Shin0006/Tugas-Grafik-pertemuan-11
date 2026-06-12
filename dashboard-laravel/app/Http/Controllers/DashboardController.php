<?php

namespace App\Http\Controllers;

use App\Services\DashboardAnalyticsService;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardAnalyticsService $analytics) {}

    public function index(): Response
    {
        return response()->view('dashboard.index', $this->analytics->getDashboardData());
    }

    public function export(): StreamedResponse
    {
        $sales = $this->analytics->getDashboardData()['sales'];

        return response()->streamDownload(function () use ($sales): void {
            $stream = fopen('php://output', 'wb');
            fputcsv($stream, ['Bulan', 'Pendapatan (Juta Rp)', 'Jumlah Pesanan', 'Tingkat Retur (%)']);

            foreach ($sales as $row) {
                fputcsv($stream, [$row['month'], $row['revenue'], $row['orders'], $row['return_rate']]);
            }

            fclose($stream);
        }, 'data-dashboard-penjualan-2025.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
