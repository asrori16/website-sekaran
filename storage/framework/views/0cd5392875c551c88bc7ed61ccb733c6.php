<!-- News Card Item -->
<div class="news-card">
    <div class="news-image">
        <a href="<?php echo e($post->url_slug); ?>" title="Baca Selengkapnya">
            <?php if(!empty($post['kategori'])): ?>
            <span class="category-badge"><?php echo e($post['kategori']); ?></span>
            <?php endif; ?>
            <?php if($post['gambar']): ?>
            <img data-src="<?php echo e(AmbilFotoArtikel($post['gambar'], 'sedang')); ?>" src="<?php echo e(asset('images/img-loader.gif')); ?>" alt="<?php echo e($post['judul']); ?>" class="yall_lazy" />
            <?php else: ?>
            <img src="<?php echo e(theme_asset('images/noimage.png')); ?>" alt="<?php echo e($post['judul']); ?>" />
            <?php endif; ?>
        </a>
    </div>
    <div class="news-content">
        <div class="news-meta">
            <i class="fa fa-calendar"></i> <?php echo e(tgl_indo($post['tgl_upload'])); ?>

        </div>
        <h5 class="news-title">
            <a href="<?php echo e($post->url_slug); ?>" title="Baca Selengkapnya"><?php echo e($post['judul']); ?></a>
        </h5>
        <p class="news-excerpt">
            <?php echo e(potong_teks($post['isi'], 80)); ?>...
        </p>
        <a href="<?php echo e($post->url_slug); ?>" class="read-more">Baca Selengkapnya <i class="fa fa-arrow-right"></i></a>
    </div>
</div><?php /**PATH D:\laragon\www\website-sekaran\/desa/themes/natra/resources/views/partials/artikel/card-item.blade.php ENDPATH**/ ?>