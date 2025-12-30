<?php
require_once('../db.php');
include('includes/header.php');

// Fetch Stats
$prodCount = $conn->query("SELECT count(*) FROM products")->fetchColumn();
$catCount = $conn->query("SELECT count(*) FROM categories")->fetchColumn();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <div class="bg-white p-8 rounded-[30px] border border-gray-100 shadow-sm group hover:border-orange-600 transition-all">
        <div class="w-12 h-12 rounded-2xl bg-orange-100 flex items-center justify-center text-orange-600 mb-6 group-hover:bg-orange-600 group-hover:text-white transition-all">
            <i class="fas fa-gem text-xl"></i>
        </div>
        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Total Products</h3>
        <p class="text-4xl font-black text-slate-900"><?php echo $prodCount; ?></p>
    </div>

    <div class="bg-white p-8 rounded-[30px] border border-gray-100 shadow-sm group hover:border-orange-600 transition-all">
        <div class="w-12 h-12 rounded-2xl bg-orange-100 flex items-center justify-center text-orange-600 mb-6 group-hover:bg-orange-600 group-hover:text-white transition-all">
            <i class="fas fa-list text-xl"></i>
        </div>
        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Total Categories</h3>
        <p class="text-4xl font-black text-slate-900"><?php echo $catCount; ?></p>
    </div>

    <div class="bg-white p-8 rounded-[30px] border border-gray-100 shadow-sm group hover:border-orange-600 transition-all">
        <div class="w-12 h-12 rounded-2xl bg-orange-100 flex items-center justify-center text-orange-600 mb-6 group-hover:bg-orange-600 group-hover:text-white transition-all">
            <i class="fas fa-eye text-xl"></i>
        </div>
        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Live Visitors</h3>
        <p class="text-4xl font-black text-slate-900">270,190</p>
    </div>
</div>

<div class="bg-white p-8 rounded-[40px] border border-gray-100 shadow-sm">
    <div class="flex justify-between items-center mb-8">
        <h3 class="text-xl font-black text-slate-900 uppercase">Recent Products</h3>
        <a href="add-product.php" class="bg-orange-600 text-white px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-900 transition-all">Add New Item</a>
    </div>
    
    <table class="w-full text-left">
        <thead>
            <tr class="text-[10px] font-black uppercase text-gray-400 border-b border-gray-50">
                <th class="pb-4">Image</th>
                <th class="pb-4">Product Name</th>
                <th class="pb-4">Category</th>
                <th class="pb-4 text-right">Price</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php
            $recent = $conn->query("SELECT p.*, c.category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC LIMIT 5");
            while($row = $recent->fetch()):
            ?>
            <tr class="group">
                <td class="py-4">
                    <img src="../uploads/<?php echo $row['product_image']; ?>" class="w-12 h-12 rounded-lg object-cover bg-gray-50">
                </td>
                <td class="py-4 text-sm font-bold text-slate-900"><?php echo $row['product_name']; ?></td>
                <td class="py-4 text-[10px] font-black uppercase text-gray-400"><?php echo $row['category_name']; ?></td>
                <td class="py-4 text-sm font-black text-orange-600 text-right">₹<?php echo $row['sale_price']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('includes/footer.php'); ?>

