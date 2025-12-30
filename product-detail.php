<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details | Shivalays</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#fdfcfb]">

    <!-- Shared Header -->
    <header class="bg-white sticky top-0 z-50 border-b border-gray-100">
        <!-- (Header same as sub-pages) -->
    </header>

    <section class="py-24">
        <div class="container mx-auto px-6">
            <!-- Breadcrumbs -->
            <nav class="flex mb-12 text-[10px] uppercase tracking-widest font-bold text-slate-400">
                <a href="index.html" class="hover:text-orange-600">Home</a>
                <span class="mx-3">/</span>
                <a href="shop.html" class="hover:text-orange-600">Rudraksha</a>
                <span class="mx-3">/</span>
                <span class="text-slate-900">5 Mukhi Nepali Rudraksha</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20">
                <!-- Product Image Gallery -->
                <div class="space-y-6">
                    <div class="aspect-[3/4] overflow-hidden bg-gray-50">
                        <img src="https://shivalays.com/wp-content/uploads/2023/04/product-1.jpg" class="w-full h-full object-cover" alt="Main Product">
                    </div>
                    <div class="grid grid-cols-4 gap-4">
                        <div class="aspect-square bg-gray-100 cursor-pointer border-2 border-orange-600">
                            <img src="https://shivalays.com/wp-content/uploads/2023/04/product-1.jpg" class="w-full h-full object-cover">
                        </div>
                        <div class="aspect-square bg-gray-100 cursor-pointer opacity-50 hover:opacity-100 transition-opacity">
                            <img src="https://shivalays.com/wp-content/uploads/2023/04/product-1-side.jpg" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div>
                    <span class="text-orange-600 uppercase tracking-[0.4em] font-bold text-[10px] mb-4 block">Hand-Selected Origins</span>
                    <h1 class="text-4xl md:text-5xl font-black mb-6">5 Mukhi Nepali <span class="text-orange-600 italic">Rudraksha.</span></h1>
                    
                    <div class="flex items-center space-x-4 mb-8">
                        <div class="flex text-orange-400 text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">(15 Divine Reviews)</span>
                    </div>

                    <p class="text-3xl font-black text-slate-900 mb-8">₹499 <span class="text-sm text-slate-400 font-normal line-through ml-2">₹999</span></p>
                    
                    <div class="text-slate-500 font-light leading-relaxed mb-10 text-lg">
                        This authentic 5 Mukhi Rudraksha from Nepal is known for its incredible spiritual energy. It helps in balancing the five elements of the human body and brings peace of mind and health.
                    </div>

                    <!-- Actions -->
                    <div class="space-y-6">
                        <div class="flex items-center space-x-6">
                            <div class="flex items-center space-x-6 border border-gray-200 px-6 py-4">
                                <button class="text-slate-400 hover:text-orange-600">-</button>
                                <span class="text-sm font-bold w-4 text-center">1</span>
                                <button class="text-slate-400 hover:text-orange-600">+</button>
                            </div>
                            <button class="btn-primary flex-grow">Add to Divine Collection</button>
                        </div>
                        <button class="w-full border-2 border-slate-900 py-4 text-xs font-bold uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all">Buy It Now</button>
                    </div>

                    <!-- Details Accordion -->
                    <div class="mt-16 border-t border-gray-100">
                        <div class="py-6 border-b border-gray-100">
                            <button class="w-full flex justify-between items-center text-xs font-bold uppercase tracking-[0.2em]">
                                Spiritual Benefits <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div class="py-6 border-b border-gray-100">
                            <button class="w-full flex justify-between items-center text-xs font-bold uppercase tracking-[0.2em]">
                                Authenticity & Certification <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div class="py-6 border-b border-gray-100">
                            <button class="w-full flex justify-between items-center text-xs font-bold uppercase tracking-[0.2em]">
                                Shipping & Returns <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shared Footer -->

    <script src="script.js"></script>
</body>
</html>

