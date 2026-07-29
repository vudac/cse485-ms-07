
<?php $__env->startSection('title', 'Thêm Danh mục'); ?>
<?php $__env->startSection('page_heading', 'Thêm Danh mục mới'); ?>
<?php $__env->startSection('content'); ?>
    <div class="card">
        <p>Form thêm Danh mục sẽ xuất hiện ở đây (Sử dụng <code><?php echo csrf_field(); ?></code>).</p>
        <a href="<?php echo e(route('admin.categories.index')); ?>">Quay lại</a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cse485-ms-07\resources\views/admin/categories/create.blade.php ENDPATH**/ ?>