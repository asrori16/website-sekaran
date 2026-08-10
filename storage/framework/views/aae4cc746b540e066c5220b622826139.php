<div class="hero-section">
    <div class="slick_slider" style="width: 100%; height: 550px; max-height: 550px;">
        <?php $active = true; ?>
        <?php $__currentLoopData = $slider_gambar['gambar']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gambar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $file_gambar = $slider_gambar['lokasi'] . 'sedang_' . $gambar['gambar']; ?>
        <?php if(is_file($file_gambar)): ?>
        <div class="single_iteam <?php echo e($active ? 'active' : ''); ?>" data-artikel="<?php echo e($gambar['id']); ?>"
            <?php if($slider_gambar['sumber'] !=3): ?> onclick="location.href='<?php echo e(ci_route('artikel.' . buat_slug($gambar))); ?>'" <?php endif; ?>
            style="position: relative; height: 550px;">
            <img class="tlClogo" src="<?php echo e(base_url($file_gambar)); ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
            <div class="<?php echo e($gambar['judul'] ? 'textgambar' : ''); ?> hidden-xs"><?php echo e($gambar['judul']); ?></div>
        </div>
        <?php $active = false; ?>
        <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <!-- Hero Overlay -->
    <div class="hero-overlay">
        <div class="container hero-container">
            <div class="hero-content-left">
                <span class="hero-welcome">Selamat Datang di</span>
                <h1 class="hero-title"><?php echo e($desa['nama_desa'] ?? 'Desa Sekaran'); ?></h1>
                <p class="hero-description">Mewujudkan desa yang maju, mandiri, sejahtera dan berdaya saing.</p>
                <a href="#potensi-section" class="btn-hero-cta">
                    <span>Profil Desa</span>
                    <i class="fa fa-arrow-right"></i>
                </a>
            </div>
            <div class="hero-content-right">
                <div class="hero-floating-card">
                    <div class="hero-card-item">
                        <div class="hero-card-icon"><i class="fa fa-eye"></i></div>
                        <div class="hero-card-text">
                            <h3>Transparan</h3>
                            <p>Informasi desa terbuka untuk semua</p>
                        </div>
                    </div>
                    <div class="hero-card-item">
                        <div class="hero-card-icon"><i class="fa fa-users"></i></div>
                        <div class="hero-card-text">
                            <h3>Melayani</h3>
                            <p>Pelayanan cepat dan mudah</p>
                        </div>
                    </div>
                    <div class="hero-card-item">
                        <div class="hero-card-icon"><i class="fa fa-shield"></i></div>
                        <div class="hero-card-text">
                            <h3>Mandiri</h3>
                            <p>Membangun desa dengan potensi lokal</p>
                        </div>
                    </div>
                    <div class="hero-card-item">
                        <div class="hero-card-icon"><i class="fa fa-leaf"></i></div>
                        <div class="hero-card-text">
                            <h3>Sejahtera</h3>
                            <p>Bersama menuju masyarakat sejahtera</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $('.tlClogo').bind('contextmenu', function(e) {
        return false;
    });
</script><?php /**PATH D:\laragon\www\website-sekaran\/desa/themes/natra/resources/views/partials/slider.blade.php ENDPATH**/ ?>