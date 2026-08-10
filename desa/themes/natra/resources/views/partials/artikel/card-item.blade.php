<!-- News Card Item -->
<div class="news-card">
    <div class="news-image">
        <a href="{{ $post->url_slug }}" title="Baca Selengkapnya">
            @if (!empty($post['kategori']))
            <span class="category-badge">{{ $post['kategori'] }}</span>
            @endif
            @if ($post['gambar'])
            <img data-src="{{ AmbilFotoArtikel($post['gambar'], 'sedang') }}" src="{{ asset('images/img-loader.gif') }}" alt="{{ $post['judul'] }}" class="yall_lazy" />
            @else
            <img src="{{ theme_asset('images/noimage.png') }}" alt="{{ $post['judul'] }}" />
            @endif
        </a>
    </div>
    <div class="news-content">
        <div class="news-meta">
            <i class="fa fa-calendar"></i> {{ tgl_indo($post['tgl_upload']) }}
        </div>
        <h5 class="news-title">
            <a href="{{ $post->url_slug }}" title="Baca Selengkapnya">{{ $post['judul'] }}</a>
        </h5>
        <p class="news-excerpt">
            {{ potong_teks($post['isi'], 80) }}...
        </p>
        <a href="{{ $post->url_slug }}" class="read-more">Baca Selengkapnya <i class="fa fa-arrow-right"></i></a>
    </div>
</div>