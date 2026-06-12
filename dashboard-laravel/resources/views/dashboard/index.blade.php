<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Dashboard analisis penjualan ritel tahun 2025">
    <title>Dashboard Analisis Penjualan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="page-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">DA</span>
            <span><strong>DataScope</strong><small>Retail Analytics</small></span>
        </a>
        <nav class="navigation" aria-label="Navigasi utama">
            <a class="active" href="#overview">Overview</a>
            <a href="#tren">Tren Penjualan</a>
            <a href="#segmentasi">Segmentasi</a>
            <a href="#insight">Insight</a>
            <a href="#rekomendasi">Rekomendasi</a>
        </nav>
        <div class="sidebar-note">
            <span class="status-dot"></span>
            <div><strong>Data simulasi</strong><small>Terakhir diperbarui: 31 Des 2025</small></div>
        </div>
    </aside>

    <main class="content">
        <header class="topbar">
            <div>
                <p class="eyebrow">Analisis Kinerja Bisnis</p>
                <h1>Dashboard Penjualan Ritel</h1>
                <p>Overview hingga detail untuk menemukan pola, tren, anomali, dan rekomendasi.</p>
            </div>
            <div class="topbar-actions">
                <span class="period">{{ $period }}</span>
                <a class="button" href="{{ route('dashboard.export') }}">Unduh CSV</a>
            </div>
        </header>

        <section id="overview" class="section-block">
            <div class="section-heading">
                <div><span class="section-index">01</span><h2>Ringkasan Kinerja</h2></div>
                <p>Indikator utama performa tahunan</p>
            </div>
            <div class="kpi-grid">
                <article class="kpi-card">
                    <span class="kpi-label">Total Pendapatan</span>
                    <strong>Rp{{ number_format($kpis['total_revenue'] / 1000, 3, ',', '.') }} M</strong>
                    <small>Rata-rata Rp{{ number_format($kpis['total_revenue'] / 12, 1, ',', '.') }} juta/bulan</small>
                </article>
                <article class="kpi-card">
                    <span class="kpi-label">Total Pesanan</span>
                    <strong>{{ number_format($kpis['total_orders'], 0, ',', '.') }}</strong>
                    <small>Rata-rata {{ number_format($kpis['total_orders'] / 12, 0, ',', '.') }} pesanan/bulan</small>
                </article>
                <article class="kpi-card">
                    <span class="kpi-label">Nilai Pesanan Rata-rata</span>
                    <strong>Rp{{ number_format($kpis['average_order_value'] / 1000, 1, ',', '.') }} rb</strong>
                    <small>Pendapatan dibagi jumlah pesanan</small>
                </article>
                <article class="kpi-card accent">
                    <span class="kpi-label">Pertumbuhan Jan-Des</span>
                    <strong>+{{ number_format($kpis['growth'], 1, ',', '.') }}%</strong>
                    <small>Rp420 juta menjadi Rp720 juta</small>
                </article>
            </div>
        </section>

        <section id="tren" class="section-block">
            <div class="section-heading">
                <div><span class="section-index">02</span><h2>Tren dan Anomali</h2></div>
                <p>Pendapatan bulanan dan kualitas transaksi</p>
            </div>
            <div class="chart-layout">
                <article class="panel chart-panel">
                    <div class="panel-heading">
                        <div><h3>Tren Pendapatan Bulanan</h3><p>Dalam juta rupiah</p></div>
                        <span class="trend-pill">+{{ number_format($kpis['growth'], 1, ',', '.') }}% setahun</span>
                    </div>
                    <div class="chart-container">
                        <canvas id="revenueChart" data-sales='@json($sales)' aria-label="Grafik pendapatan bulanan" role="img"></canvas>
                    </div>
                </article>
                <article class="panel anomaly-card">
                    <span class="alert-label">Anomali terdeteksi</span>
                    <div class="anomaly-value">{{ number_format($highlights['return_anomaly']['return_rate'], 1, ',', '.') }}%</div>
                    <h3>Retur {{ $highlights['return_anomaly']['month'] }}</h3>
                    <p>Lebih dari dua kali pola normal sekitar 3%. Perlu audit per SKU, pemasok, alasan retur, dan gudang.</p>
                    <div class="mini-stats">
                        <div><span>Rata-rata tahunan</span><strong>{{ number_format($kpis['average_return_rate'], 2, ',', '.') }}%</strong></div>
                        <div><span>Batas peringatan</span><strong>4,00%</strong></div>
                    </div>
                </article>
            </div>
        </section>

        <section id="segmentasi" class="section-block">
            <div class="section-heading">
                <div><span class="section-index">03</span><h2>Segmentasi Pendapatan</h2></div>
                <p>Kontribusi kategori dan wilayah</p>
            </div>
            <div class="segment-grid">
                <article class="panel">
                    <div class="panel-heading"><div><h3>Menurut Kategori</h3><p>Persentase pendapatan tahunan</p></div></div>
                    <div class="donut-layout">
                        <div class="donut-chart"><span><strong>100%</strong><small>Total</small></span></div>
                        <div class="legend-list">
                            @foreach ($categories as $category)
                                <div>
                                    <span><i style="background: {{ $category['color'] }}"></i>{{ $category['name'] }}</span>
                                    <strong>{{ $category['share'] }}%</strong>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>
                <article class="panel">
                    <div class="panel-heading"><div><h3>Menurut Wilayah</h3><p>Nilai dan kontribusi pendapatan</p></div></div>
                    <div class="region-list">
                        @foreach ($regions as $region)
                            <div class="region-row">
                                <div><span>{{ $region['name'] }}</span><strong>Rp{{ number_format($region['revenue'] / 1000, 3, ',', '.') }} M</strong></div>
                                <div class="progress"><span style="width: {{ $region['share'] / 39 * 100 }}%"></span></div>
                                <small>{{ $region['share'] }}%</small>
                            </div>
                        @endforeach
                    </div>
                </article>
            </div>
        </section>

        <section id="insight" class="section-block">
            <div class="section-heading">
                <div><span class="section-index">04</span><h2>Insight Analitis</h2></div>
                <p>Temuan, penyebab, dampak, dan rekomendasi</p>
            </div>
            <div class="insight-list">
                @foreach ($insights as $insight)
                    <article class="insight-card {{ $insight['tone'] }}">
                        <div class="insight-title">
                            <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div><small>Prioritas {{ $insight['priority'] }}</small><h3>{{ $insight['title'] }}</h3></div>
                        </div>
                        <div class="insight-flow">
                            <div><b>Temuan</b><p>{{ $insight['finding'] }}</p></div>
                            <div><b>Penyebab</b><p>{{ $insight['cause'] }}</p></div>
                            <div><b>Dampak</b><p>{{ $insight['impact'] }}</p></div>
                            <div><b>Rekomendasi</b><p>{{ $insight['recommendation'] }}</p></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="rekomendasi" class="section-block">
            <div class="section-heading">
                <div><span class="section-index">05</span><h2>Target Tindak Lanjut</h2></div>
                <p>Indikator untuk memantau hasil keputusan</p>
            </div>
            <div class="table-wrap panel">
                <table>
                    <thead><tr><th>Indikator</th><th>Baseline</th><th>Target</th><th>Frekuensi Pantau</th></tr></thead>
                    <tbody>
                    @foreach ($targets as $target)
                        <tr>
                            <td>{{ $target['indicator'] }}</td>
                            <td>{{ $target['baseline'] }}</td>
                            <td><strong>{{ $target['target'] }}</strong></td>
                            <td>{{ $target['frequency'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="conclusion">
                <span>Kesimpulan Utama</span>
                <p>Bisnis tumbuh kuat dengan kenaikan pendapatan 71,4% dari Januari ke Desember. Fokus keputusan berikutnya adalah menurunkan retur, menjaga profitabilitas promosi kuartal IV, mendiversifikasi kategori, dan mengembangkan pasar Indonesia Timur secara terukur.</p>
            </div>
        </section>

        <footer>
            <p>Dashboard akademik berbasis data simulasi. Dibangun dengan Laravel {{ app()->version() }}.</p>
            <p>Analisis Penjualan Ritel 2025</p>
        </footer>
    </main>
</div>
</body>
</html>
