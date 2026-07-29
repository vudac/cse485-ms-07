<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> - MiniShop</title>
    <style>
        :root {
            --bg: #f3f4f6;
            --sidebar: #111827;
            --text: #111827;
            --accent: #2563eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: var(--sidebar);
            color: #fff;
            padding: 1.25rem;
        }

        .sidebar h2 {
            color: #fff;
            margin-top: 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #374151;
        }

        .sidebar a {
            display: block;
            color: #9ca3af;
            text-decoration: none;
            padding: 10px 15px;
            margin-bottom: 5px;
            border-radius: 6px;
        }

        .sidebar a:hover {
            color: #fff;
            background: #1f2937;
        }

        /* Active menu highlight */
        .sidebar a.active {
            color: #fff;
            background: var(--accent);
            font-weight: bold;
        }

        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 1.5rem;
            font-size: 1.25rem;
            font-weight: bold;
        }

        .content {
            padding: 1.5rem;
            flex: 1;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f9fafb;
        }

        .btn {
            display: inline-block;
            background: var(--accent);
            color: #fff;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-size: 14px;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        .btn-danger {
            background: #dc2626;
        }
    </style>
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <h2>MiniShop Admin</h2>
            <a href="<?php echo e(route('admin.dashboard')); ?>"
                class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">Dashboard</a>
            <a href="<?php echo e(route('admin.categories.index')); ?>"
                class="<?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>">Danh mục</a>
            <a href="<?php echo e(route('admin.products.index')); ?>"
                class="<?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">Sản phẩm</a>
            <a href="<?php echo e(route('admin.about')); ?>" class="<?php echo e(request()->routeIs('admin.about') ? 'active' : ''); ?>">Giới
                thiệu</a>

            <!-- Nút test Flash demo -->
            <a href="<?php echo e(route('admin.flash-demo')); ?>"
                style="margin-top: 30px; border: 1px dashed #6b7280; text-align: center;">⚡ Test Flash Demo</a>
        </aside>
        <div class="main">
            <header class="topbar"><?php echo $__env->yieldContent('page_heading', 'Dashboard'); ?></header>
            <main class="content">
                <!-- Nhúng file thông báo vào layout -->
                <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <!-- Nơi các trang con sẽ đổ dữ liệu vào -->
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>
</body>

</html><?php /**PATH C:\xampp\htdocs\cse485-ms-07\resources\views/layouts/admin.blade.php ENDPATH**/ ?>