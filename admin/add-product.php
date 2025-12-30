<?php
require_once('../db.php');
include('includes/header.php');

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cat_id = $_POST['category_id'];
    $name = $_POST['product_name'];
    $slug = strtolower(str_replace(' ', '-', $name));
    $desc = $_POST['product_description'];
    $o_price = $_POST['original_price'];
    $s_price = $_POST['sale_price'];
    $featured = isset($_POST['is_featured']) ? 1 : 0;

    // Image Upload
    $image = $_FILES['product_image']['name'];
    $target = "../uploads/" . basename($image);

    if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO products (category_id, product_name, product_slug, product_description, original_price, sale_price, product_image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$cat_id, $name, $slug, $desc, $o_price, $s_price, $image, $featured]);
        $msg = "Divine Product added successfully!";
    } else {
        $msg = "Failed to upload image.";
    }
}

// Fetch categories for dropdown
$categories = $conn->query("SELECT * FROM categories")->fetchAll();
?>

<div class="max-w-3xl mx-auto">
    <h2 class="text-3xl font-black text-slate-900 uppercase mb-8">Add Sacred <span class="text-orange-600 italic">Product</span></h2>

    <?php if($msg): ?>
        <div class="bg-green-100 text-green-600 p-4 rounded-2xl mb-8 text-sm font-bold border border-green-200">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="bg-white p-10 rounded-[40px] shadow-sm border border-gray-100 space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Category</label>
                <select name="category_id" required class="w-full bg-gray-50 border-none px-6 py-4 rounded-2xl text-sm font-bold outline-none focus:ring-2 focus:ring-orange-600/20">
                    <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['category_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Product Name</label>
                <input type="text" name="product_name" required class="w-full bg-gray-50 border-none px-6 py-4 rounded-2xl text-sm font-bold outline-none focus:ring-2 focus:ring-orange-600/20">
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Description</label>
            <textarea name="product_description" rows="4" class="w-full bg-gray-50 border-none px-6 py-4 rounded-2xl text-sm font-bold outline-none focus:ring-2 focus:ring-orange-600/20 resize-none"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Original Price (₹)</label>
                <input type="number" name="original_price" class="w-full bg-gray-50 border-none px-6 py-4 rounded-2xl text-sm font-bold outline-none focus:ring-2 focus:ring-orange-600/20">
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Sale Price (₹)</label>
                <input type="number" name="sale_price" required class="w-full bg-gray-50 border-none px-6 py-4 rounded-2xl text-sm font-bold outline-none focus:ring-2 focus:ring-orange-600/20">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">Product Image</label>
                <input type="file" name="product_image" required class="text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-orange-100 file:text-orange-600 hover:file:bg-orange-600 hover:file:text-white transition-all cursor-pointer">
            </div>
            <div class="flex items-center space-x-4">
                <input type="checkbox" name="is_featured" class="w-5 h-5 accent-orange-600 rounded">
                <label class="text-[10px] font-black uppercase text-gray-400">Mark as Featured</label>
            </div>
        </div>

        <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-orange-600 transition-all shadow-xl shadow-slate-900/10">
            Enshrine Product in Sanctuary
        </button>
    </form>
</div>

<?php include('includes/footer.php'); ?>

