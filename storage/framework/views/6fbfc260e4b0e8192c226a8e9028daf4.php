

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page_heading', 'Tổng quan thống kê'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <h3>Thống kê kho (CORE)</h3>
        <ul>
            <li>Tổng số Danh mục: <strong><?php echo e($stats['categories']); ?></strong></li>
            <li>Tổng số Sản phẩm: <strong><?php echo e($stats['products']); ?></strong></li>
            <li>Tổng giá trị Tồn kho: <strong><?php echo e(number_format($stats['inventory_value'])); ?> VNĐ</strong></li>
        </ul>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cse485-ms-07\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>