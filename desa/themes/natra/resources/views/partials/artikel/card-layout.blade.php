<!-- Latest News Card Layout -->
<div class="berita-card">
    <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-3">
            <div class="news-card" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s; height: 100%; display: flex; flex-direction: column;">
                <div class="news-image" style="overflow: hidden; height: 220px; background: #f0f0f0;">
                    <a href="{{ $post->url_slug }}" title="Baca Selengkapnya">
                        @if ($post['gambar'])
                        <img data-src="{{ AmbilFotoArtikel($post['gambar'], 'sedang') }}" src="{{ asset('images/img-loader.gif') }}" alt="{{ $post['judul'] }}" style="width: 100%; height: 100%; object-fit: cover;" class="yall_lazy" />
                        @else
                        <img src="{{ theme_asset('images/noimage.png') }}" alt="{{ $post['judul'] }}" style="width: 100%; height: 100%; object-fit: cover;" />
                        @endif
                    </a>
                </div>
                <div class="news-content" style="padding: 20px; flex: 1; display: flex; flex-direction: column;">
                    <div class="news-meta" style="font-size: 12px; color: #999; margin-bottom: 10px;">
                        <span><i class="fa fa-calendar"></i> {{ tgl_indo($post['tgl_upload']) }}</span>
                    </div>
                    <h5 class="news-title" style="font-size: 16px; font-weight: bold; color: #333; margin: 0 0 10px 0; line-height: 1.4;">
                        <a href="{{ $post->url_slug }}" title="Baca Selengkapnya" style="color: #333; text-decoration: none;">{{ $post['judul'] }}</a>
                    </h5>
                    <p class="news-excerpt" style="font-size: 13px; color: #666; margin: 0 0 15px 0; flex: 1; line-height: 1.5;">
                        {{ potong_teks($post['isi'], 100) }}...
                    </p>
                    <a href="{{ $post->url_slug }}" class="read-more" style="color: #27ae60; font-weight: bold; text-decoration: none; font-size: 13px;">Baca Selengkapnya →</a>
                </div>
            </div>
        </div>