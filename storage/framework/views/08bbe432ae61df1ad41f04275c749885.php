
<?php $__env->startSection('title', 'Thêm Sản Phẩm'); ?>
<?php $__env->startSection('page_heading', 'Thêm Sản Phẩm mới'); ?>
<?php $__env->startSection('content'); ?>
    <div class="card">
        <p>Form thêm Sản Phẩm sẽ xuất hiện ở đây (Sử dụng <code><?php echo csrf_field(); ?></code>).</p>
        <a href="<?php echo e(route('admin.categories.index')); ?>">Quay lại</a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cse485-ms-07\resources\views/admin/products/create.blade.php ENDPATH**/ ?>