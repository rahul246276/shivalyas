<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Shivalays Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col">
            <div class="p-6 border-b border-white/10">
                <h1 class="text-xl font-black tracking-tighter">SHIVA<span class="text-orange-600">LAYS</span></h1>
                <p class="text-[8px] font-bold text-gray-500 uppercase tracking-[0.3em] mt-1">Admin Panel</p>
            </div>
            <nav class="flex-grow p-6 space-y-2">
                <a href="index.php" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-white/5 transition-all group">
                    <i class="fas fa-th-large text-gray-500 group-hover:text-orange-600"></i>
                    <span class="text-sm font-bold uppercase tracking-widest text-gray-400 group-hover:text-white">Dashboard</span>
                </a>
                <a href="products.php" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-white/5 transition-all group">
                    <i class="fas fa-gem text-gray-500 group-hover:text-orange-600"></i>
                    <span class="text-sm font-bold uppercase tracking-widest text-gray-400 group-hover:text-white">Products</span>
                </a>
                <a href="categories.php" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-white/5 transition-all group">
                    <i class="fas fa-list text-gray-500 group-hover:text-orange-600"></i>
                    <span class="text-sm font-bold uppercase tracking-widest text-gray-400 group-hover:text-white">Categories</span>
                </a>
            </nav>
            <div class="p-6 border-t border-white/10">
                <a href="logout.php" class="flex items-center space-x-4 p-3 rounded-xl hover:bg-red-600/10 text-red-500 transition-all group">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="text-sm font-bold uppercase tracking-widest">Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-grow overflow-y-auto">
            <header class="bg-white border-b border-gray-100 p-6 flex justify-between items-center">
                <h2 class="text-xs font-black uppercase tracking-[0.3em] text-gray-400">Admin Sanctuary</h2>
                <div class="flex items-center space-x-4">
                    <span class="text-xs font-bold text-slate-900"><?php echo $_SESSION['admin_user']; ?></span>
                    <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold">A</div>
                </div>
            </header>
            <div class="p-8">

