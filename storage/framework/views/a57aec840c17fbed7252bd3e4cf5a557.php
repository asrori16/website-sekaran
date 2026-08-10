<?php defined('BASEPATH') || exit('No direct script access allowed'); ?>

<!-- Top Thin Bar -->
<div class="header-top-bar">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
        <div class="top-bar-left">
            <i class="fa fa-map-marker"></i> Desa Sekaran, Kec. Sekaran, Kab. Lamongan, Jawa Timur
        </div>
        <div class="top-bar-right" style="display: flex; gap: 15px; align-items: center;">
            <span><i class="fa fa-envelope"></i> info@desasekaran.id</span>
            <span>|</span>
            <span><i class="fa fa-phone"></i> 0322-XXXXXXX</span>
            <span class="social-links">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-instagram"></i></a>
                <a href="#"><i class="fa fa-youtube-play"></i></a>
            </span>
        </div>
    </div>
</div>

<!-- Main Integrated Navbar -->
<div class="navbar-wrapper">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0;">
        <!-- Logo & Title -->
        <a href="<?php echo e(site_url()); ?>" class="navbar-brand-logo">
            <img src="<?php echo e(gambar_desa($desa['logo'])); ?>" alt="<?php echo e($desa['nama_desa']); ?>" />
            <div>
                <div style="font-size: 20px; font-weight: 800; color: #111; line-height: 1.1; font-family: 'Outfit', sans-serif;">DESA SEKARAN</div>
                <div style="font-size: 11px; color: #666; font-weight: 500;">Kec. Sekaran, Kab. Lamongan</div>
            </div>
        </a>

        <!-- Navigation Menu -->
        <div class="navbar-menu-container">
            <ul class="nav navbar-nav custom-nav-new">
                <li class="<?php echo e(request()->is('/') ? 'active' : ''); ?>"><a href="<?php echo e(site_url()); ?>">Beranda</a></li>
                <?php echo createDropdownMenu(menu_tema()); ?>

            </ul>
        </div>

        <!-- Action Items (Search + CTA Button) -->
        <div class="navbar-actions" style="display: flex; align-items: center; gap: 20px;">
            <form method="get" action="<?php echo e(site_url()); ?>" class="navbar-search-form" style="display: flex; align-items: center; border: 1px solid #ddd; border-radius: 20px; padding: 4px 12px; background: #fafafa;">
                <input type="text" name="cari" maxlength="50" value="<?php echo e(html_escape($cari ?? '')); ?>" placeholder="Cari Artikel..." style="border: none; background: transparent; outline: none; font-size: 13px; width: 140px; color: #333;">
                <button type="submit" style="background: none; border: none; padding: 0; color: #666; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-search"></i>
                </button>
            </form>
            <a href="#footer" class="btn btn-cta-hubungi">Hubungi Kami</a>
        </div>
    </div>
</div>

<?php /**PATH D:\laragon\www\website-sekaran\/desa/themes/natra/resources/views/partials/header.blade.php ENDPATH**/ ?>