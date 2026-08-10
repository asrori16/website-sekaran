<?php defined('BASEPATH') || exit('No direct script access allowed'); ?>

<div class="footer_bottom_new">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-left">
                &copy; <?php echo e(date('Y')); ?> Pemerintah Desa Sekaran. All rights reserved.
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right">
                <a href="https://github.com/OpenSID/OpenSID" rel="noopener noreferrer" target="_blank">OpenSID <?php echo e(AmbilVersi()); ?></a>
                <?php if(file_exists('mitra')): ?>
                    | Hosting didukung <a href="https://my.idcloudhost.com/aff.php?aff=3172" rel="noopener noreferrer" target="_blank">IDCloudHost</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    function printDiv(divName) {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>
<?php /**PATH D:\laragon\www\website-sekaran\/desa/themes/natra/resources/views/partials/footer_bottom.blade.php ENDPATH**/ ?>