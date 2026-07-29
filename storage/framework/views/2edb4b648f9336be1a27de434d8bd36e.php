
<?php $__env->startSection('title', 'Quản lý Sản phẩm'); ?>
<?php $__env->startSection('page_heading', 'Danh sách Sản phẩm'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn">+ Thêm mới</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <!-- fake data P07; thay Eloquent P09–11 -->
                <tr>
                    <td>1</td>
                    <td>Bàn phím Logitech</td>
                    <td>Bàn phím</td>
                    <td>500,000đ</td>
                    <td><a href="#" class="btn btn-sm">Sửa</a></td>
                </tr>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cse485-ms-07\resources\views/admin/products/index.blade.php ENDPATH**/ ?>