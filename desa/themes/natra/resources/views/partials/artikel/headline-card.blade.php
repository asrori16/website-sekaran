<!-- Featured/Headline News Card -->
<div class="headline-card" style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
    <div class="row" style="margin: 0;">
        <div class="col-lg-6 col-md-6" style="padding: 0;">
            <div class="headline-image" style="overflow: hidden; height: 300px; background: #f0f0f0;">
                <a href="{{ $post->url_slug }}" title="Baca Selengkapnya">
                    @if ($post['gambar'])
                    <img data-src="{{ AmbilFotoArtikel($post['gambar'], 'sedang') }}" src="{{ asset('images/img-loader.gif') }}" alt="{{ $post['judul'] }}" style="width: 100%; height: 100%; object-fit: cover;" class="yall_lazy" />
                    @else
                    <img src="{{ theme_asset('images/noimage.png') }}" alt="{{ $post['judul'] }}" style="width: 100%; height: 100%; object-fit: cover;" />
                    @endif
                </a>
            </div>
        </div>
        <div class="col-lg-6 col-md-6" style="padding: 30px;">
            <div class="headline-content" style="display: flex; flex-direction: column; justify-content: center; height: 100%;">
                <div class="news-meta" style="font-size: 12px; color: #999; margin-bottom: 10px;">
                    <span><i class="fa fa-calendar"></i> {{ tgl_indo($post['tgl_upload']) }}</span>
                    <span style="margin-left: 15px;"><i class="fa fa-user"></i> {{ $post['owner'] }}</span>
                </div>
                <h3 class="news-title" style="font-size: 22px; font-weight: bold; color: #333; margin: 0 0 15px 0; line-height: 1.4;">
                    <a href="{{ $post->url_slug }}" title="Baca Selengkapnya" style="color: #333; text-decoration: none;">{{ $post['judul'] }}</a>
                </h3>
                <p class="news-excerpt" style="font-size: 14px; color: #666; margin: 0 0 20px 0; line-height: 1.6;">
                    {{ potong_teks($post['isi'], 150) }}...
                </p>
                <a href="{{ $post->url_slug }}" class="read-more" style="color: white; background: #27ae60; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; display: inline-block; width: fit-content;">Baca Selengkapnya →</a>
            </div>
        </div>
    </div>
</div>