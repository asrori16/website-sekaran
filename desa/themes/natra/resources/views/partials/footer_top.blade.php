@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

@if (!is_null($transparansi))
    @include('theme::partials.apbdesa-tema', $transparansi)
@endif

@if (theme_config('statistik_desa'))
    <div class="col-md-12" align="center">
        <h2>Statistik {{ ucwords(setting('sebutan_desa')) }}</h2>
        <hr>
        <div class="col-md-6">
            <a href="{{ site_url('data-wilayah') }}"><img alt="Statistik Wilayah" width="30%" src="{{ theme_asset('images/statistik_wil.png') }}" /></a>
            <a href="{{ site_url('data-statistik/pendidikan-dalam-kk') }}"><img alt="Statistik Pendidikan Dalam Kartu Keluarga" width="30%" src="{{ theme_asset('images/statistik_pend.png') }}" /></a>
            <a href="{{ site_url('data-statistik/pekerjaan') }}"><img alt="Statistik Pekerjaan" width="30%" src="{{ theme_asset('images/statistik_pekerjaan.png') }}" /></a>
            <hr>
        </div>
        <div class="col-md-6">
            <a href="{{ site_url('data-statistik/agama') }}"><img alt="Statistik Agama" width="30%" src="{{ theme_asset('images/statistik_agama.png') }}" /></a>
            <a href="{{ site_url('data-statistik/jenis-kelamin') }}"><img alt="Statistik Jenis Kelamin" width="30%" src="{{ theme_asset('images/statistik_kelamin.png') }}" /></a>
            <a href="{{ site_url('data-statistik/rentang-umur') }}"><img alt="Statistik Umur" width="30%" src="{{ theme_asset('images/statistik_umur.png') }}" /></a>
            <hr>
        </div>
    </div>
@endif

<div class="footer_top_new">
    <div class="container">
        <div class="row">
            <!-- Column 1: Brand Info -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 30px;">
                <div class="footer-logo-brand">
                    <img src="{{ gambar_desa($desa['logo']) }}" alt="{{ $desa['nama_desa'] }}" />
                    <div>
                        <h3>DESA SEKARAN</h3>
                        <span style="font-size: 12px; color: #b3d4c6; font-weight: 500;">Kec. Sekaran, Kab. Lamongan</span>
                    </div>
                </div>
                <p class="footer-desc">
                    Desa Sekaran, Kecamatan Sekaran, Kabupaten Lamongan, Provinsi Jawa Timur.
                </p>
                <div class="footer-social-links">
                    @foreach ($sosmed as $data)
                        @if (!empty($data['link']))
                            @php
                                $icon_class = 'fa-globe';
                                if (stripos($data['nama'], 'facebook') !== false) $icon_class = 'fa-facebook';
                                elseif (stripos($data['nama'], 'instagram') !== false) $icon_class = 'fa-instagram';
                                elseif (stripos($data['nama'], 'youtube') !== false) $icon_class = 'fa-youtube-play';
                                elseif (stripos($data['nama'], 'twitter') !== false) $icon_class = 'fa-twitter';
                                elseif (stripos($data['nama'], 'whatsapp') !== false) $icon_class = 'fa-whatsapp';
                                elseif (stripos($data['nama'], 'telegram') !== false) $icon_class = 'fa-telegram';
                            @endphp
                            <a href="{{ $data['link'] }}" class="social-icon-btn" rel="noopener noreferrer" target="_blank" title="{{ $data['nama'] }}">
                                <i class="fa {{ $icon_class }}"></i>
                            </a>
                        @endif
                    @endforeach
                    <a href="mailto:{{ $desa['email_desa'] ?? 'info@desasekaran.id' }}" class="social-icon-btn"><i class="fa fa-envelope"></i></a>
                </div>
            </div>

            <!-- Column 2: Menu -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 30px;">
                <h4 class="footer-col-title">Menu</h4>
                <ul class="footer-links">
                    <li><a href="{{ site_url() }}">Beranda</a></li>
                    @foreach (menu_tema() as $menu)
                        <li><a href="{{ $menu['link'] }}">{{ $menu['nama'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Column 3: Informasi / Kategori -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 30px;">
                <h4 class="footer-col-title">Informasi</h4>
                <ul class="footer-links">
                    @if (count($menu_kiri) > 0)
                        @foreach ($menu_kiri as $data)
                            <li><a href="{{ site_url('artikel/kategori/' . $data['slug']) }}">{{ $data['kategori'] }}</a></li>
                        @endforeach
                    @else
                        <li><a href="{{ site_url('arsip') }}">Arsip Artikel</a></li>
                        <li><a href="{{ site_url('galeri') }}">Galeri Foto</a></li>
                        <li><a href="{{ site_url('dokumen') }}">Dokumen Publik</a></li>
                    @endif
                </ul>
            </div>

            <!-- Column 4: Kontak Kami -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 30px;">
                <h4 class="footer-col-title">Kontak Kami</h4>
                
                <div class="footer-contact-item">
                    <i class="fa fa-map-marker"></i>
                    <p>
                        {{ $desa['alamat_kantor'] ?? 'Desa Sekaran' }}, Kec. Sekaran, Kab. Lamongan, Jawa Timur {{ $desa['kode_pos'] ?? '62261' }}
                    </p>
                </div>
                
                <div class="footer-contact-item">
                    <i class="fa fa-phone"></i>
                    <p>{{ $desa['telepon'] ?? '0322-XXXXXXX' }}</p>
                </div>
                
                <div class="footer-contact-item">
                    <i class="fa fa-envelope"></i>
                    <p>{{ $desa['email_desa'] ?? 'info@desasekaran.id' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
