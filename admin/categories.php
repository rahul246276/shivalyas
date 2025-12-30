<?php
require_once('../db.php');
include('includes/header.php');

$msg = "";

// Add Category Logic
if (isset($_POST['add_category'])) {
    $name = $_POST['category_name'];
    $slug = strtolower(str_replace(' ', '-', $name));
    
    $stmt = $conn->prepare("INSERT INTO categories (category_name, category_slug) VALUES (?, ?)");
    if ($stmt->execute([$name, $slug])) {
        $msg = "Category added successfully!";
    }
}

// Delete Category Logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    if ($stmt->execute([$id])) {
        header("Location: categories.php?msg=Category Removed");
        exit();
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
?>

<div class="flex justify-between items-center mb-12">
    <h2 class="text-3xl font-black text-slate-900 uppercase">Sacred <span class="text-orange-600 italic">Categories</span></h2>
</div>

<?php if($msg || isset($_GET['msg'])): ?>
    <div class="bg-green-100 text-green-600 p-4 rounded-2xl mb-8 text-sm font-bold border border-green-200">
        <?php echo $msg ? $msg : $_GET['msg']; ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
    <!-- Add Category Form -->
    <div class="lg:col-span-1">
        <div class="bg-white p-8 rounded-[40px] shadow-sm border border-gray-100">
            <h3 class="text-lg font-black text-slate-900 uppercase mb-6">New Category</h3>
            <form action="" method="POST" class="space-y-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Category Name</label>
                    <input type="text" name="category_name" required class="w-full bg-gray-50 border-none px-6 py-4 rounded-2xl text-sm font-bold outline-none focus:ring-2 focus:ring-orange-600/20">
                </div>
                <button type="submit" name="add_category" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-orange-600 transition-all shadow-xl shadow-slate-900/10">
                    Create Category
                </button>
            </form>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="lg:col-span-2">
        <div class="bg-white p-10 rounded-[40px] shadow-sm border border-gray-100">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black uppercase text-gray-400 border-b border-gray-50">
                        <th class="pb-6">ID</th>
                        <th class="pb-6">Name</th>
                        <th class="pb-6">Slug</th>
                        <th class="pb-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach($categories as $cat): ?>
                    <tr class="group">
                        <td class="py-6 text-sm font-bold text-gray-400"><?php echo $cat['id']; ?></td>
                        <td class="py-6 text-sm font-black text-slate-900"><?php echo $cat['category_name']; ?></td>
                        <td class="py-6 text-xs text-gray-400 font-bold italic"><?php echo $cat['category_slug']; ?></td>
                        <td class="py-6 text-right">
                            <a href="?delete=<?php echo $cat['id']; ?>" onclick="return confirm('Remove this category?')" class="w-10 h-10 rounded-xl bg-red-50 text-red-600 inline-flex items-center justify-center hover:bg-red-600 hover:text-white transition-all opacity-0 group-hover:opacity-100">
                                <i class="fas fa-trash text-xs"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

