<?php $__env->startPush('styles'); ?>
    <style>
        .web .content-wrapper {
            margin-left: 0px !important;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('layout'); ?>
    <section id="mainContent">
        <div class="content_bottom">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div id="contentwrapper" class="web">
                        <?php echo $__env->yieldContent('content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('theme::template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\website-sekaran\/storage/app/themes/natra/resources/views/layouts/full-content.blade.php ENDPATH**/ ?>