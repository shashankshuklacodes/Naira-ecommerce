<!DOCTYPE html>
<html>

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8" />
    <title>E-Com</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="vendors/images/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="vendors/images/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="admin-panel/vendors/images/favicon-16x16.png" />

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('admin-panel/vendors/styles/core.css')); ?>" />
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('admin-panel/vendors/styles/icon-font.min.css')); ?>" />
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('admin-panel/src/plugins/datatables/css/dataTables.bootstrap4.min.css')); ?>" />
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('admin-panel/src/plugins/datatables/css/responsive.bootstrap4.min.css')); ?>" />
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('admin-panel/vendors/styles/style.css')); ?>" />

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-GBZ3SGGX85"></script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2973766580778258"
        crossorigin="anonymous"></script>
        <style>
       .sidebar {
              display: flex;
              flex-direction: column;
              min-height: 100%;
       }

       .sidebar-footer {
              margin-top: auto;
              background: #f8f9fa;
              border-top: 1px solid #dee2e6;
              text-align: center;
              padding: 10px;
       }
</style>
</head>

<body>


    <!-- Header -->
    <?php echo $__env->make('adminLayouts.a-header-top', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Sidebar -->
    <?php echo $__env->make('adminLayouts.a-sidebar-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <div class="content-wrapper">
        <?php echo $__env->yieldContent('adminContent'); ?>
    </div>

    <!-- Footer -->
    <?php echo $__env->make('adminLayouts.a-footer-bottom', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <!-- js -->
    <script src="<?php echo e(asset('admin-panel/vendors/scripts/core.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-panel/vendors/scripts/script.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-panel/vendors/scripts/process.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-panel/vendors/scripts/layout-settings.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-panel/src/plugins/apexcharts/apexcharts.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-panel/src/plugins/datatables/js/jquery.dataTables.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-panel/src/plugins/datatables/js/dataTables.bootstrap4.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-panel/src/plugins/datatables/js/dataTables.responsive.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-panel/src/plugins/datatables/js/responsive.bootstrap4.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-panel/vendors/scripts/dashboard3.js')); ?>"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>
<?php /**PATH C:\PROJECTS\zen-x\resources\views/adminLayouts/a-masterLayout.blade.php ENDPATH**/ ?>