<?php

namespace App\Services;

use Illuminate\Support\Collection;

class DashboardAnalyticsService
{
    public function getDashboardData(): array
    {
        $sales = collect(config('dashboard.monthly_sales'));
        $categories = collect(config('dashboard.categories'));
        $regions = collect(config('dashboard.regions'));
        $totalRevenue = (int) $sales->sum('revenue');
        $totalOrders = (int) $sales->sum('orders');
        $firstRevenue = (int) $sales->first()['revenue'];
        $lastRevenue = (int) $sales->last()['revenue'];
        $fourthQuarterRevenue = (int) $sales->slice(9, 3)->sum('revenue');

        return [
            'period' => config('dashboard.period'),
            'sales' => $sales->values()->all(),
            'categories' => $this->withRevenue($categories, $totalRevenue),
            'regions' => $this->withRevenue($regions, $totalRevenue),
            'kpis' => [
                'total_revenue' => $totalRevenue,
                'total_orders' => $totalOrders,
                'average_order_value' => (int) round(($totalRevenue * 1_000_000) / $totalOrders),
                'growth' => round((($lastRevenue - $firstRevenue) / $firstRevenue) * 100, 1),
                'average_return_rate' => round((float) $sales->avg('return_rate'), 2),
            ],
            'highlights' => [
                'peak_month' => $sales->sortByDesc('revenue')->first(),
                'return_anomaly' => $sales->sortByDesc('return_rate')->first(),
                'fourth_quarter_revenue' => $fourthQuarterRevenue,
                'fourth_quarter_share' => round(($fourthQuarterRevenue / $totalRevenue) * 100, 1),
            ],
            'insights' => $this->insights(),
            'targets' => $this->targets(),
        ];
    }

    private function withRevenue(Collection $segments, int $totalRevenue): array
    {
        return $segments->map(fn (array $segment): array => [
            ...$segment,
            'revenue' => round($totalRevenue * $segment['share'] / 100, 1),
        ])->values()->all();
    }

    private function insights(): array
    {
        return [
            [
                'priority' => 'Tinggi', 'tone' => 'danger',
                'title' => 'Retur Agustus menjadi anomali operasional utama',
                'finding' => 'Tingkat retur mencapai 6,8%, lebih dari dua kali pola normal sekitar 3%.',
                'cause' => 'Kemungkinan masalah kualitas produk, kesalahan pemenuhan, atau informasi produk yang tidak akurat.',
                'impact' => 'Biaya logistik balik meningkat, margin tertekan, dan kepercayaan pelanggan dapat menurun.',
                'recommendation' => 'Audit retur per SKU, pemasok, alasan retur, dan gudang. Aktifkan peringatan ketika retur melebihi 4%.',
            ],
            [
                'priority' => 'Peluang', 'tone' => 'success',
                'title' => 'Momentum kuartal IV perlu direplikasi secara terukur',
                'finding' => 'Oktober-Desember menghasilkan Rp2,16 miliar atau 31,4% dari pendapatan tahunan.',
                'cause' => 'Permintaan musiman dan promosi akhir tahun kemungkinan menaikkan trafik serta konversi.',
                'impact' => 'Volume dan akuisisi pelanggan meningkat, tetapi diskon berlebihan dapat mengurangi margin.',
                'recommendation' => 'Evaluasi promosi berdasarkan margin kontribusi dan ROI, kemudian ulangi kanal dengan hasil terbaik.',
            ],
            [
                'priority' => 'Sedang', 'tone' => 'warning',
                'title' => 'Pendapatan terkonsentrasi pada kategori Elektronik',
                'finding' => 'Elektronik menyumbang 38% pendapatan, tertinggi dibanding kategori lain.',
                'cause' => 'Harga satuan dan permintaan kategori Elektronik relatif tinggi.',
                'impact' => 'Gangguan stok, pemasok, atau tren teknologi dapat berdampak besar terhadap total pendapatan.',
                'recommendation' => 'Bangun bundling lintas kategori dan promosikan produk non-Elektronik dengan margin sehat.',
            ],
            [
                'priority' => 'Sedang', 'tone' => 'warning',
                'title' => 'Indonesia Timur menyimpan ruang pertumbuhan',
                'finding' => 'Kontribusi Indonesia Timur sebesar 15%, jauh di bawah Jabodetabek sebesar 39%.',
                'cause' => 'Jaringan distribusi, waktu kirim, dan promosi lokal kemungkinan belum optimal.',
                'impact' => 'Potensi pasar belum dimanfaatkan dan bisnis masih bergantung pada wilayah matang.',
                'recommendation' => 'Uji kampanye lokal dan subsidi pengiriman terbatas dengan pengukuran konversi serta margin.',
            ],
        ];
    }

    private function targets(): array
    {
        return [
            ['indicator' => 'Tingkat retur', 'baseline' => '3,52%', 'target' => '<= 3,0%', 'frequency' => 'Mingguan'],
            ['indicator' => 'Nilai pesanan rata-rata', 'baseline' => 'Rp652,6 ribu', 'target' => '>= Rp685 ribu', 'frequency' => 'Bulanan'],
            ['indicator' => 'Kontribusi Indonesia Timur', 'baseline' => '15%', 'target' => '>= 18%', 'frequency' => 'Bulanan'],
            ['indicator' => 'Kontribusi non-Elektronik', 'baseline' => '62%', 'target' => '>= 66%', 'frequency' => 'Bulanan'],
        ];
    }
}
