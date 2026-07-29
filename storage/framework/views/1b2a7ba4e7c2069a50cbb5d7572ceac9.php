
<?php $__env->startSection('title', 'Quản lý Danh mục'); ?>
<?php $__env->startSection('page_heading', 'Danh sách Danh mục'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn">+ Thêm mới</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <!-- fake data P07; thay Eloquent P09–11 -->
                <tr>
                    <td>1</td>
                    <td>Bàn phím</td>
                    <td>Bàn phím cơ văn phòng</td>
                    <td>
                        <a href="#" class="btn btn-sm">Sửa</a>
                        <button class="btn btn-sm btn-danger">Xóa</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Chuột</td>
                    <td>Chuột không dây</td>
                    <td>
                        <a href="#" class="btn btn-sm">Sửa</a>
                        <button class="btn btn-sm btn-danger">Xóa</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cse485-ms-07\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>