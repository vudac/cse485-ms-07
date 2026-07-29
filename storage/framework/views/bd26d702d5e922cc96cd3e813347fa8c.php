<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>MiniShop Admin — Dashboard</title>
</head>

<body>
    <h1>MiniShop Admin — Dashboard</h1>
    <nav>
        <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a> |
        <a href="<?php echo e(route('admin.categories.index')); ?>">Categories</a> |
        <a href="<?php echo e(route('admin.products.index')); ?>">Products</a> |
        <a href="<?php echo e(route('admin.about')); ?>">About</a>
    </nav>
    <hr>
    <h2>Thống kê kho</h2>
    <ul>
        <li>Danh mục: <?php echo e($stats['categories']); ?></li>
        <li>Sản phẩm: <?php echo e($stats['products']); ?></li>
        <li>Giá trị tồn kho: <?php echo e($stats['inventory_value']); ?> VNĐ</li>
    </ul>
</body>

</html><?php /**PATH C:\xampp\htdocs\cse485-ms-06\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>