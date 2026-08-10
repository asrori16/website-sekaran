<?php $__env->startPush('styles'); ?>
<style>
    .pagination {
        position: relative;
        z-index: 1000;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('layout'); ?>
<div class="homepage-main">
    <!-- Marquee Text -->
    <?php if(!empty($teks_berjalan)): ?>
    <div class="marquee-container">
        <marquee onmouseover="this.stop()" onmouseout="this.start()">
            <?php echo $__env->make('theme::layouts.teks_berjalan', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </marquee>
    </div>
    <?php endif; ?>

    <!-- Hero Slider -->
    <?php echo $__env->make('theme::partials.slider', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Corona Widgets -->
    <?php if(setting('covid_data')): ?>
    <div class="container" style="margin: 40px auto;">
        <?php echo $__env->make('theme::partials.corona-widget', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <?php endif; ?>
    <?php if(setting('covid_desa')): ?>
    <div class="container" style="margin: 40px auto;">
        <?php echo $__env->make('theme::partials.corona-local', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <?php endif; ?>

    <!-- Latest News Section -->
    <div class="news-section">
        <div class="container">
            <div class="section-header-flex">
                <h2 class="section-title-new">Berita Terbaru</h2>
                <a href="<?php echo e(site_url('arsip')); ?>" class="section-link-new">Lihat Semua Berita <i class="fa fa-angle-right"></i></a>
            </div>

            <?php if($artikel->count() > 0 || $headline): ?>
            <div class="news-grid">
                <?php if($headline): ?>
                <?php echo $__env->make('theme::partials.artikel.card-item', ['post' => $headline], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endif; ?>
                <?php $__currentLoopData = $artikel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('theme::partials.artikel.card-item', ['post' => $post], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination -->
            <div style="text-align: center; margin-top: 40px;">
                <?php echo $__env->make('theme::commons.page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <?php else: ?>
            <?php echo $__env->make('theme::partials.artikel.empty', ['title' => 'Artikel'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Potensi Desa Section -->
    <?php echo $__env->make('theme::partials.potensi', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
                        <h4><?php echo e(isset($desa['jumlah_penduduk']) ? number_format($desa['jumlah_penduduk']) : '6.245'); ?></h4>
                        <p>Jumlah Penduduk</p>
                    </div>
                </div>
                <div class="stat-item-new">
                    <div class="stat-icon"><i class="fa fa-male"></i></div>
                    <div>
                        <h4><?php echo e(isset($desa['laki_laki']) ? number_format($desa['laki_laki']) : '3.145'); ?></h4>
                        <p>Laki-laki</p>
                    </div>
                </div>
                <div class="stat-item-new">
                    <div class="stat-icon"><i class="fa fa-female"></i></div>
                    <div>
                        <h4><?php echo e(isset($desa['perempuan']) ? number_format($desa['perempuan']) : '3.100'); ?></h4>
                        <p>Perempuan</p>
                    </div>
                </div>
                <div class="stat-item-new">
                    <div class="stat-icon"><i class="fa fa-home"></i></div>
                    <div>
                        <h4><?php echo e(isset($desa['jumlah_kk']) ? number_format($desa['jumlah_kk']) : '1.842'); ?></h4>
                        <p>Jumlah KK</p>
                    </div>
                </div>
                <div class="stat-item-new">
                    <div class="stat-icon"><i class="fa fa-map-o"></i></div>
                    <div>
                        <h4><?php echo e(isset($desa['luas_wilayah']) ? number_format($desa['luas_wilayah']) : '1.256'); ?> Ha</h4>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('theme::template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\website-sekaran\/desa/themes/natra/resources/views/partials/artikel/index.blade.php ENDPATH**/ ?>