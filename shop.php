<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Collection | Shivalays - Rudraksha, Gems & Vastu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#fdfcfb]">

    <!-- Top Announcement Bar (Vibrant) -->
    <div class="bg-gradient-to-r from-primary to-primary-light text-white py-2 px-4 shadow-lg">
        <div class="container mx-auto">
            <p class="text-[10px] md:text-xs font-black tracking-[0.2em] uppercase text-center animate__animated animate__fadeInDown">
                ⚡ Special Divine Sale: Extra 5% OFF on Prepaid Orders | Lab Certified Artifacts ⚡
            </p>
        </div>
    </div>

    <!-- Shared Header -->
    <header class="bg-white/80 sticky top-0 z-50 backdrop-blur-xl border-b border-orange-50 h-20 md:h-24 flex items-center" id="main-header">
        <div class="container mx-auto px-6">
            <div class="flex items-center justify-between">
                <a href="index.html" class="flex flex-col items-center group animate__animated animate__fadeInLeft">
                    <span class="text-2xl md:text-3xl font-black tracking-tight text-secondary leading-none group-hover:scale-105 transition-transform duration-500">
                        SHIVA<span class="text-primary">LAYS</span>
                    </span>
                    <span class="text-[8px] tracking-[0.5em] text-gray-400 uppercase font-bold mt-1 group-hover:text-primary transition-colors">Divine Heritage</span>
                </a>
                <nav class="hidden xl:flex items-center space-x-2">
                    <a href="index.html" class="nav-link px-4 text-[11px] font-black uppercase tracking-widest text-secondary hover:text-primary">Home</a>
                    <a href="shop.html" class="nav-link px-4 text-[11px] font-black uppercase tracking-widest text-primary border-b-2 border-primary">Shop</a>
                    <a href="about.html" class="nav-link px-4 text-[11px] font-black uppercase tracking-widest text-secondary hover:text-primary">Our Story</a>
                    <a href="blog.html" class="nav-link px-4 text-[11px] font-black uppercase tracking-widest text-secondary hover:text-primary">Blogs</a>
                    <a href="contact.html" class="nav-link px-4 text-[11px] font-black uppercase tracking-widest text-secondary hover:text-primary">Contact</a>
                </nav>
                <div class="flex items-center space-x-4 md:space-x-6">
                    <a href="cart.html" class="group flex items-center bg-secondary text-white py-2.5 px-5 rounded-full hover:bg-primary transition-all duration-500 shadow-xl shadow-secondary/20">
                        <div class="relative mr-3">
                            <i class="fas fa-shopping-bag group-hover:scale-110 transition-transform"></i>
                            <span class="cart-count absolute -top-2 -right-2 bg-primary text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold border-2 border-secondary group-hover:border-primary">0</span>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-widest hidden md:block">Divine Cart</span>
                    </a>
                    <button class="xl:hidden text-secondary text-2xl" id="mobile-menu-btn">
                        <i class="fas fa-bars-staggered"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Shop Banner -->
    <section class="bg-secondary py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <img src="https://images.unsplash.com/photo-1590192131653-a18519656828?auto=format&fit=crop&q=80&w=2000" class="w-full h-full object-cover" alt="Shop Banner">
        </div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter mb-4">Divine <span class="text-primary italic">Collection</span></h1>
            <nav class="flex justify-center items-center space-x-3 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">
                <a href="index.html" class="hover:text-white transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[8px]"></i>
                <span class="text-white">Shop</span>
            </nav>
        </div>
    </section>

    <!-- Main Shop Area -->
    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-16">
                
                <!-- Filters Sidebar -->
                <aside class="w-full lg:w-72 flex-shrink-0">
                    <div class="space-y-12">
                        <!-- Search -->
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                            <h4 class="text-xs font-black uppercase tracking-widest text-secondary mb-6 border-b pb-2">Search Items</h4>
                            <div class="relative">
                                <input type="text" placeholder="Search products..." class="w-full bg-gray-50 border-none px-5 py-3 rounded-xl text-sm outline-none focus:ring-2 focus:ring-primary/20">
                                <i class="fas fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                            </div>
                        </div>

                        <!-- Categories -->
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                            <h4 class="text-xs font-black uppercase tracking-widest text-secondary mb-6 border-b pb-2">Sacred Categories</h4>
                            <ul class="space-y-4 text-sm font-bold text-gray-500">
                                <li><a href="#" class="hover:text-primary transition-all flex justify-between items-center group">Nepali Rudraksha <span class="text-[10px] bg-gray-50 px-2 py-1 rounded group-hover:bg-primary/10 transition-colors">45</span></a></li>
                                <li><a href="#" class="hover:text-primary transition-all flex justify-between items-center group text-primary font-black">Certified Gemstones <span class="text-[10px] bg-primary/10 px-2 py-1 rounded">32</span></a></li>
                                <li><a href="#" class="hover:text-primary transition-all flex justify-between items-center group">Holy Malas & Rosaries <span class="text-[10px] bg-gray-50 px-2 py-1 rounded group-hover:bg-primary/10 transition-colors">18</span></a></li>
                                <li><a href="#" class="hover:text-primary transition-all flex justify-between items-center group">Silver Jewellery <span class="text-[10px] bg-gray-50 px-2 py-1 rounded group-hover:bg-primary/10 transition-colors">24</span></a></li>
                                <li><a href="#" class="hover:text-primary transition-all flex justify-between items-center group">Vastu Remedies <span class="text-[10px] bg-gray-50 px-2 py-1 rounded group-hover:bg-primary/10 transition-colors">12</span></a></li>
                            </ul>
                        </div>

                        <!-- Featured Offer -->
                        <div class="bg-primary p-10 rounded-2xl text-white relative overflow-hidden group">
                            <i class="fas fa-om absolute -right-10 -bottom-10 text-[150px] opacity-10 group-hover:rotate-45 transition-transform duration-700"></i>
                            <h4 class="text-2xl font-black mb-4 leading-tight">Extra 5% Discount</h4>
                            <p class="text-[11px] font-bold uppercase tracking-widest opacity-80 mb-6">On all prepaid orders today.</p>
                            <a href="#" class="bg-white text-primary px-6 py-2 rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-secondary hover:text-white transition-all inline-block">Order Now</a>
                        </div>
                    </div>
                </aside>

                <!-- Products Grid Area -->
                <div class="flex-grow">
                    <!-- Sorting & View -->
                    <div class="flex flex-col md:flex-row justify-between items-center mb-10 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 gap-6">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Showing 1-12 of 150 Spiritual Items</p>
                        <div class="flex items-center space-x-6">
                            <span class="text-xs font-black text-secondary uppercase tracking-widest">Sort By:</span>
                            <select class="bg-gray-50 border-none text-[11px] font-black uppercase tracking-widest py-2 px-6 rounded-lg outline-none focus:ring-2 focus:ring-primary/20">
                                <option>Most Relevant</option>
                                <option>Price: Low to High</option>
                                <option>Price: High to Low</option>
                                <option>New Arrivals</option>
                            </select>
                        </div>
                    </div>

                    <!-- Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Product 1 -->
                        <div class="product-card group rounded-2xl overflow-hidden flex flex-col">
                            <div class="relative aspect-[3/4] overflow-hidden bg-white p-6">
                                <img src="https://shivalays.com/wp-content/uploads/2023/04/ring.jpg" class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-110" alt="Sulemani Hakik Ring">
                                <div class="sale-badge absolute top-6 left-6 text-white text-[9px] font-black px-3 py-1 uppercase rounded-full tracking-widest">Sale</div>
                                <div class="absolute inset-x-0 bottom-0 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                    <button class="add-to-cart-btn w-full bg-secondary text-white py-3.5 text-[10px] font-bold uppercase tracking-widest hover:bg-primary transition-colors rounded-xl shadow-xl">Add to Collection</button>
                                </div>
                            </div>
                            <div class="p-8 text-center bg-white flex-grow">
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-[0.2em] mb-2">Jewellery</p>
                                <h4 class="text-base font-black text-secondary mb-3 leading-tight group-hover:text-primary transition-colors cursor-pointer">Sulemani Hakik Adjustable Ring</h4>
                                <div class="flex items-center justify-center space-x-3">
                                    <span class="text-gray-300 line-through text-xs font-bold">₹2,999</span>
                                    <span class="text-primary font-black text-lg">₹1,599</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product 2 -->
                        <div class="product-card group rounded-2xl overflow-hidden flex flex-col">
                            <div class="relative aspect-[3/4] overflow-hidden bg-white p-6">
                                <img src="https://shivalays.com/wp-content/uploads/2023/04/blue-sapphire.jpg" class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-110" alt="Blue Sapphire">
                                <div class="absolute inset-x-0 bottom-0 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                    <button class="add-to-cart-btn w-full bg-secondary text-white py-3.5 text-[10px] font-bold uppercase tracking-widest hover:bg-primary transition-colors rounded-xl shadow-xl">Add to Collection</button>
                                </div>
                            </div>
                            <div class="p-8 text-center bg-white flex-grow">
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-[0.2em] mb-2">Gemstones</p>
                                <h4 class="text-base font-black text-secondary mb-3 leading-tight group-hover:text-primary transition-colors cursor-pointer">Natural Blue Sapphire (Neelam)</h4>
                                <div class="flex items-center justify-center space-x-3">
                                    <span class="text-primary font-black text-lg">₹3,750</span>
                                </div>
                            </div>
                        </div>

                        <!-- Product 3 -->
                        <div class="product-card group rounded-2xl overflow-hidden flex flex-col">
                            <div class="relative aspect-[3/4] overflow-hidden bg-white p-6">
                                <img src="https://shivalays.com/wp-content/uploads/2023/04/coral.jpg" class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-110" alt="Coral">
                                <div class="absolute inset-x-0 bottom-0 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                    <button class="add-to-cart-btn w-full bg-secondary text-white py-3.5 text-[10px] font-bold uppercase tracking-widest hover:bg-primary transition-colors rounded-xl shadow-xl">Add to Collection</button>
                                </div>
                            </div>
                            <div class="p-8 text-center bg-white flex-grow">
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-[0.2em] mb-2">Gemstones</p>
                                <h4 class="text-base font-black text-secondary mb-3 leading-tight group-hover:text-primary transition-colors cursor-pointer">Natural Coral (Moonga) Stone</h4>
                                <div class="flex items-center justify-center space-x-3">
                                    <span class="text-primary font-black text-lg">₹3,400</span>
                                </div>
                            </div>
                        </div>

                        <!-- Add more placeholders as needed -->
                    </div>

                    <!-- Pagination -->
                    <div class="mt-20 flex justify-center space-x-4">
                        <a href="#" class="w-12 h-12 flex items-center justify-center bg-primary text-white text-[11px] font-black rounded-xl shadow-xl">1</a>
                        <a href="#" class="w-12 h-12 flex items-center justify-center bg-white text-secondary text-[11px] font-black rounded-xl shadow-sm border border-gray-100 hover:bg-primary hover:text-white transition-all">2</a>
                        <a href="#" class="w-12 h-12 flex items-center justify-center bg-white text-secondary text-[11px] font-black rounded-xl shadow-sm border border-gray-100 hover:bg-primary hover:text-white transition-all">3</a>
                        <a href="#" class="w-12 h-12 flex items-center justify-center bg-white text-secondary text-[11px] font-black rounded-xl shadow-sm border border-gray-100 hover:bg-primary hover:text-white transition-all"><i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vibrant Footer -->
    <footer class="bg-secondary text-white pt-24 pb-12 overflow-hidden relative">
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary/10 rounded-full blur-[100px]"></div>
        
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 mb-20 reveal">
            <div class="space-y-8">
                <a href="#" class="flex flex-col">
                    <span class="text-3xl font-black tracking-tighter">SHIVA<span class="text-primary">LAYS</span></span>
                    <span class="text-[9px] tracking-[0.5em] text-gray-500 uppercase font-bold mt-1">Divine Purity</span>
                </a>
                <p class="text-gray-400 text-sm font-medium leading-relaxed italic">"Bringing the sacred energy of New Delhi to seekers across the globe through energized artifacts."</p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center hover:bg-primary transition-all duration-500"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center hover:bg-primary transition-all duration-500"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center hover:bg-primary transition-all duration-500"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <div class="space-y-8">
                <h4 class="text-[10px] font-black uppercase tracking-[0.4em] text-primary">Sacred Links</h4>
                <ul class="space-y-4 text-sm font-bold text-gray-400">
                    <li><a href="shop.html" class="hover:text-white transition-colors">Nepali Rudraksha</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Lab Gemstones</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Spiritual Vastu</a></li>
                    <li><a href="blog.html" class="hover:text-white transition-colors">Vedic Blogs</a></li>
                </ul>
            </div>

            <div class="space-y-8">
                <h4 class="text-[10px] font-black uppercase tracking-[0.4em] text-primary">Support</h4>
                <ul class="space-y-4 text-sm font-bold text-gray-400">
                    <li><a href="contact.html" class="hover:text-white transition-colors">Contact Sanctuary</a></li>
                    <li><a href="about.html" class="hover:text-white transition-colors">Our Heritage</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Privacy Rituals</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Shipping Path</a></li>
                </ul>
            </div>

            <div class="space-y-8">
                <h4 class="text-[10px] font-black uppercase tracking-[0.4em] text-primary">Sanctuary Info</h4>
                <div class="text-sm font-medium text-gray-400 space-y-4">
                    <p class="flex items-start"><i class="fas fa-map-marker-alt text-primary mr-4 mt-1"></i> Rajapuri, Uttam Nagar, New Delhi</p>
                    <p class="flex items-center"><i class="fas fa-phone-alt text-primary mr-4"></i> +91 9311990041</p>
                    <p class="flex items-center"><i class="fas fa-envelope text-primary mr-4"></i> info@shivalays.com</p>
                </div>
                <div class="pt-6 border-t border-white/5">
                    <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-2">Soul Visitors</p>
                    <p class="text-3xl font-black text-white font-mono leading-none">270185</p>
                </div>
            </div>
        </div>
        
        <div class="container mx-auto px-6 border-t border-white/5 pt-12 flex flex-col md:flex-row justify-between items-center text-[10px] font-black uppercase tracking-widest text-gray-600">
            <p>© 2025 SHIVALAYS. SPIRITUALLY ENERGIZED ARTIFACTS.</p>
            <div class="flex space-x-8 mt-6 md:mt-0 opacity-30">
                <i class="fab fa-cc-visa text-2xl"></i>
                <i class="fab fa-cc-mastercard text-2xl"></i>
                <i class="fab fa-google-pay text-2xl"></i>
            </div>
        </div>
    </footer>

    <!-- Better Mobile Menu -->
    <div class="fixed inset-0 bg-secondary z-[100] hidden opacity-0 transition-opacity duration-500 flex flex-col items-center justify-center p-10" id="mobile-menu">
        <button class="absolute top-10 right-10 text-white text-4xl" id="close-mobile-menu">
            <i class="fas fa-times"></i>
        </button>
        <div class="flex flex-col space-y-10 text-center">
            <a href="index.html" class="text-4xl font-black text-primary tracking-tighter uppercase opacity-0 translate-y-5 transition-all">Home</a>
            <a href="shop.html" class="text-4xl font-black text-white tracking-tighter uppercase opacity-0 translate-y-5 transition-all">Shop</a>
            <a href="about.html" class="text-4xl font-black text-white tracking-tighter uppercase opacity-0 translate-y-5 transition-all">Story</a>
            <a href="blog.html" class="text-4xl font-black text-white tracking-tighter uppercase opacity-0 translate-y-5 transition-all">Blogs</a>
            <a href="contact.html" class="text-4xl font-black text-white tracking-tighter uppercase opacity-0 translate-y-5 transition-all">Contact</a>
        </div>
        <div class="mt-20 pt-10 border-t border-white/10 flex space-x-8 text-white text-2xl">
            <i class="fab fa-facebook"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-whatsapp"></i>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
