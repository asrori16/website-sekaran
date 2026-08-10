@extends('theme::template')

@push('styles')
<style>
    .pagination {
        position: relative;
        z-index: 1000;
    }
</style>
@endpush

@section('layout')
<div class="homepage-main">
    <!-- Marquee Text -->
    @if (!empty($teks_berjalan))
    <div class="marquee-container">
        <marquee onmouseover="this.stop()" onmouseout="this.start()">
            @include('theme::layouts.teks_berjalan')
        </marquee>
    </div>
    @endif

    <!-- Hero Slider -->
    @include('theme::partials.slider')

    <!-- Corona Widgets -->
    @if (setting('covid_data'))
    <div class="container" style="margin: 40px auto;">
        @include('theme::partials.corona-widget')
    </div>
    @endif
    @if (setting('covid_desa'))
    <div class="container" style="margin: 40px auto;">
        @include('theme::partials.corona-local')
    </div>
    @endif

    <!-- Latest News Section -->
    <div class="news-section">
        <div class="container">
            <div class="section-header-flex">
                <h2 class="section-title-new">Berita Terbaru</h2>
                <a href="{{ site_url('arsip') }}" class="section-link-new">Lihat Semua Berita <i class="fa fa-angle-right"></i></a>
            </div>

            @if ($artikel->count() > 0 || $headline)
            <div class="news-grid">
                @if ($headline)
                @include('theme::partials.artikel.card-item', ['post' => $headline])
                @endif
                @foreach ($artikel as $post)
                @include('theme::partials.artikel.card-item', ['post' => $post])
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="text-align: center; margin-top: 40px;">
                @include('theme::commons.page')
            </div>
            @else
            @include('theme::partials.artikel.empty', ['title' => 'Artikel'])
            @endif
        </div>
    </div>

    <!-- Potensi Desa Section -->
    @include('theme::partials.potensi')

    <!-- Statistics Section -->
    <div class="stats-section-new">
        <div class="container">
            <div class="section-header-flex" style="margin-bottom: 45px;">
                <h2 class="section-title-new">Statistik Desa</h2>
            </div>

            <div class="stats-row-new">
                <div class="stat-item-new">
                    <div class="stat-icon"><i class="fa fa-users"></i></div>
                    <div>
                        <h4>{{ isset($desa['jumlah_penduduk']) ? number_format($desa['jumlah_penduduk']) : '6.245' }}</h4>
                        <p>Jumlah Penduduk</p>
                    </div>
                </div>
                <div class="stat-item-new">
                    <div class="stat-icon"><i class="fa fa-male"></i></div>
                    <div>
                        <h4>{{ isset($desa['laki_laki']) ? number_format($desa['laki_laki']) : '3.145' }}</h4>
                        <p>Laki-laki</p>
                    </div>
                </div>
                <div class="stat-item-new">
                    <div class="stat-icon"><i class="fa fa-female"></i></div>
                    <div>
                        <h4>{{ isset($desa['perempuan']) ? number_format($desa['perempuan']) : '3.100' }}</h4>
                        <p>Perempuan</p>
                    </div>
                </div>
                <div class="stat-item-new">
                    <div class="stat-icon"><i class="fa fa-home"></i></div>
                    <div>
                        <h4>{{ isset($desa['jumlah_kk']) ? number_format($desa['jumlah_kk']) : '1.842' }}</h4>
                        <p>Jumlah KK</p>
                    </div>
                </div>
                <div class="stat-item-new">
                    <div class="stat-icon"><i class="fa fa-map-o"></i></div>
                    <div>
                        <h4>{{ isset($desa['luas_wilayah']) ? number_format($desa['luas_wilayah']) : '1.256' }} Ha</h4>
                        <p>Luas Wilayah</p>
                    </div>
                </div>
            </div>
            <div class="stat-note">
                Sumber: Data Monografi Desa Sekaran Tahun 2026
            </div>
        </div>
    </div>
</div>

</div>
@endsection