<?php $__env->startSection('content'); ?>
    <?php if($single_artikel['id']): ?>
        <?php echo $__env->make('theme::commons.asset_highcharts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="single_page_area" id="<?php echo e('artikel-' . $single_artikel['judul']); ?>">
            <div style="margin-top:0px;">
                <?php if(!empty($teks_berjalan)): ?>
                    <marquee onmouseover="this.stop()" onmouseout="this.start()">
                        <?php echo $__env->make('theme::layouts.teks_berjalan', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </marquee>
                <?php endif; ?>
            </div>
            <div class="single_category wow fadeInDown">
                <h2> <span class="bold_line"><span></span></span> <span class="solid_line"></span> <span class="title_text">Artikel</span> </h2>
            </div>
            <div id="printableArea">
                <h4 class="catg_titile" style="font-family: Oswald">
                    <font color="#FFFFFF"><?php echo e($single_artikel['judul']); ?></font>
                </h4>
                <div class="post_commentbox">
                    <span class="meta_date"><?php echo e($single_artikel['tgl_upload_local']); ?>&nbsp;
                        <i class="fa fa-user"></i><?php echo e($single_artikel['owner']); ?>&nbsp;
                        <i class="fa fa-eye"></i><?php echo e(hit($single_artikel['hit'])); ?> Dibaca&nbsp;
                        <?php if(trim($single_artikel['kategori']) != ''): ?>
                            <a href="<?php echo e(ci_route('artikel/kategori/' . $single_artikel['kat_slug'])); ?>"><i class='fa fa-tag'></i><?php echo e($single_artikel['kategori']); ?></a>
                        <?php endif; ?>
                    </span>
                    <div
                        class="fb-like"
                        data-href="<?php echo e(ci_route('artikel.' . buat_slug($single_artikel))); ?>"
                        data-width=""
                        data-layout="button_count"
                        data-action="like"
                        data-size="small"
                        data-share="true"
                    ></div>
                </div>
                <div class="single_page_content" style="margin-bottom:10px;">
                    <?php if($single_artikel['tipe'] == 'agenda'): ?>
                        <div class="row">
                            <div class="col-md-4 col-xs-12">
                                <div class="info-box bg-info">
                                    <span class="info-box-icon"><i class="fa fa-calendar"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Tanggal & Jam</span>
                                        <span class="progress-description">
                                            <?php echo e(tgl_indo2($detail_agenda['tgl_agenda'])); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="info-box bg-success box-primary-shadow">
                                    <span class="info-box-icon"><i class="fa fa-map-marker"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Lokasi</span>
                                        <span class="progress-description">
                                            <?php echo e($detail_agenda['lokasi_kegiatan']); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="info-box bg-danger">
                                    <span class="info-box-icon"><i class="fa fa-bullhorn"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Koordinator</span>
                                        <span class="progress-description">
                                            <?php echo e($detail_agenda['koordinator_kegiatan']); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="sampul">
                        <?php if($single_artikel['gambar'] != ''): ?>
                            <a data-fancybox="gallery" href="<?php echo e(AmbilFotoArtikel($single_artikel['gambar'], 'sedang')); ?>">
                                <img width="270px" style="float:left; margin:0 8px 4px 0;" class="img-fluid img-thumbnail" src="<?php echo e(AmbilFotoArtikel($single_artikel['gambar'], 'sedang')); ?>" />
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="title_text"><?php echo $single_artikel['isi']; ?></div>
                    <?php if($single_artikel['dokumen'] != '' && is_file(LOKASI_DOKUMEN . $single_artikel['dokumen'])): ?>
                        <p>Unduh Lampiran:<br><a href='<?php echo e(ci_route('first.unduh_dokumen_artikel', $single_artikel['id'])); ?>' title=""><?php echo e($single_artikel['link_dokumen']); ?></a></p>
                    <?php endif; ?>
                    <?php if($single_artikel['gambar1'] != '' && is_file(LOKASI_FOTO_ARTIKEL . 'sedang_' . $single_artikel['gambar1'])): ?>
                        <div class="sampul">
                            <a data-fancybox="gallery" href="<?php echo e(AmbilFotoArtikel($single_artikel['gambar1'], 'sedang')); ?>">
                                <img width="270px" style="float:left; margin:0 8px 4px 0;" class="img-fluid img-thumbnail" src="<?php echo e(AmbilFotoArtikel($single_artikel['gambar1'], 'sedang')); ?>" />
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if($single_artikel['gambar2'] != '' && is_file(LOKASI_FOTO_ARTIKEL . 'sedang_' . $single_artikel['gambar2'])): ?>
                        <div class="sampul">
                            <a data-fancybox="gallery" href="<?php echo e(AmbilFotoArtikel($single_artikel['gambar2'], 'sedang')); ?>">
                                <img width="270px" style="float:left; margin:0 8px 4px 0;" class="img-fluid img-thumbnail" src="<?php echo e(AmbilFotoArtikel($single_artikel['gambar2'], 'sedang')); ?>" />
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if($single_artikel['gambar3'] != '' && is_file(LOKASI_FOTO_ARTIKEL . 'sedang_' . $single_artikel['gambar3'])): ?>
                        <div class="sampul">
                            <a data-fancybox="gallery" href="<?php echo e(AmbilFotoArtikel($single_artikel['gambar3'], 'sedang')); ?>">
                                <img width="270px" style="float:left; margin:0 8px 4px 0;" class="img-fluid img-thumbnail" src="<?php echo e(AmbilFotoArtikel($single_artikel['gambar3'], 'sedang')); ?>" />
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php
                $share = [
                    'link' => $single_artikel['url_slug'],
                    'judul' => htmlspecialchars($single_artikel['judul']),
                ];
            ?>

            <?php echo $__env->make('theme::commons.share', $share, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        </div>
        <?php if($single_artikel['boleh_komentar'] == 1): ?>
            <div class="fb-comments" data-href="<?php echo e($single_artikel['url_slug']); ?>" width="100%" data-numposts="5"></div>
        <?php endif; ?>
        <div class="contact_bottom">
            <?php if(!empty($komentar)): ?>
                <div class="contact_bottom">
                    <div class="box-body">
                        <?php $__currentLoopData = $komentar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <table class="table table-bordered table-striped dataTable table-hover">
                                <thead class="bg-gray disabled color-palette">
                                    <tr>
                                        <th colspan="2" style="text-align: left;"><i class="fa fa-comment"></i> <?php echo e($data['pengguna']['nama']); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="2">
                                            <font color='green'><small><?php echo e(tgl_indo2($data['tgl_upload'])); ?></small></font><br /><?php echo e($data['komentar']); ?>

                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="10%"></td>
                                        <td>
                                            <?php if(count($data['children']) > 0): ?>
                                                <?php $__currentLoopData = $data['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $children): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <table class="table table-bordered table-striped dataTable table-hover">
                                                        <thead class="bg-gray disabled color-palette">
                                                            <tr>
                                                                <th style="text-align: left;"><i class="fa fa-comment"></i> <?php echo e($children['pengguna']['nama']); ?>

                                                                    <code>(<?php echo e($children['pengguna']['level']); ?>)</code>
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <font color='green'><small><?php echo e(tgl_indo2($children['tgl_upload'])); ?></small>
                                                                    </font><br /><?php echo e($children['komentar']); ?>

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php echo $__env->make('theme::partials.artikel.comment', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php else: ?>
        <?php echo $__env->make('theme::commons.not_found', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('theme::layouts.' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\website-sekaran\/storage/app/themes/natra/resources/views/partials/artikel/detail.blade.php ENDPATH**/ ?>