<?php
require_once('../db.php');
include('includes/header.php');

// Delete Logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Delete image file first
    $stmt = $conn->prepare("SELECT product_image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if (file_exists("../uploads/" . $img)) {
        unlink("../uploads/" . $img);
    }
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: products.php?msg=Product Removed");
    exit();
}

$products = $conn->query("SELECT p.*, c.category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
?>

<div class="flex justify-between items-center mb-12">
    <h2 class="text-3xl font-black text-slate-900 uppercase">Manage <span class="text-orange-600 italic">Sanctuary</span></h2>
    <a href="add-product.php" class="bg-orange-600 text-white px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-900 transition-all shadow-xl shadow-orange-600/20">Add New Product</a>
</div>

<?php if(isset($_GET['msg'])): ?>
    <div class="bg-orange-100 text-orange-600 p-4 rounded-2xl mb-8 text-sm font-bold border border-orange-200">
        <?php echo $_GET['msg']; ?>
    </div>
<?php endif; ?>

<div class="bg-white p-10 rounded-[40px] shadow-sm border border-gray-100">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[10px] font-black uppercase text-gray-400 border-b border-gray-50">
                <th class="pb-6">Preview</th>
                <th class="pb-6">Name</th>
                <th class="pb-6">Category</th>
                <th class="pb-6">Price</th>
                <th class="pb-6 text-center">Status</th>
                <th class="pb-6 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach($products as $p): ?>
            <tr class="group">
                <td class="py-6">
                    <img src="../uploads/<?php echo $p['product_image']; ?>" class="w-16 h-16 rounded-2xl object-cover bg-gray-50 shadow-sm">
                </td>
                <td class="py-6">
                    <p class="text-sm font-black text-slate-900 leading-tight"><?php echo $p['product_name']; ?></p>
                    <p class="text-[9px] text-gray-400 mt-1 uppercase tracking-widest font-bold">Slug: <?php echo $p['product_slug']; ?></p>
                </td>
                <td class="py-6">
                    <span class="text-[10px] font-black uppercase tracking-widest text-orange-600 bg-orange-50 px-3 py-1 rounded-full"><?php echo $p['category_name']; ?></span>
                </td>
                <td class="py-6">
                    <p class="text-sm font-black text-slate-900">₹<?php echo $p['sale_price']; ?></p>
                    <?php if($p['original_price']): ?>
                        <p class="text-[10px] text-gray-300 line-through font-bold uppercase tracking-widest mt-1">₹<?php echo $p['original_price']; ?></p>
                    <?php endif; ?>
                </td>
                <td class="py-6 text-center">
                    <?php if($p['is_featured']): ?>
                        <span class="text-[8px] font-black uppercase tracking-widest bg-yellow-100 text-yellow-600 px-2 py-1 rounded">Featured</span>
                    <?php else: ?>
                        <span class="text-[8px] font-black uppercase tracking-widest bg-gray-100 text-gray-400 px-2 py-1 rounded">Standard</span>
                    <?php endif; ?>
                </td>
                <td class="py-6 text-right">
                    <div class="flex justify-end space-x-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all"><i class="fas fa-edit text-xs"></i></button>
                        <a href="?delete=<?php echo $p['id']; ?>" onclick="return confirm('Remove this divine artifact?')" class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-600 hover:text-white transition-all"><i class="fas fa-trash text-xs"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include('includes/footer.php'); ?>

