<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Shivalays</title>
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
            <h1 class="text-5xl font-black mb-16">Your Divine <span class="text-orange-600 italic">Collection.</span></h1>
            
            <div class="flex flex-col lg:flex-row gap-20">
                <!-- Cart Items -->
                <div class="flex-grow">
                    <table class="w-full text-left">
                        <thead class="border-b border-gray-100">
                            <tr>
                                <th class="pb-6 text-xs font-black uppercase tracking-widest text-slate-400">Product</th>
                                <th class="pb-6 text-xs font-black uppercase tracking-widest text-slate-400">Price</th>
                                <th class="pb-6 text-xs font-black uppercase tracking-widest text-slate-400">Quantity</th>
                                <th class="pb-6 text-xs font-black uppercase tracking-widest text-slate-400 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr class="group">
                                <td class="py-8">
                                    <div class="flex items-center space-x-6">
                                        <img src="https://shivalays.com/wp-content/uploads/2023/04/product-1.jpg" class="w-20 h-24 object-cover" alt="Product">
                                        <div>
                                            <h4 class="font-bold text-slate-900">5 Mukhi Nepali Rudraksha</h4>
                                            <p class="text-xs text-slate-400 mt-1 uppercase tracking-widest">Nepal Origins</p>
                                            <button class="text-[10px] font-bold text-red-500 uppercase tracking-widest mt-4 opacity-0 group-hover:opacity-100 transition-opacity">Remove</button>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-8 text-sm font-bold text-slate-600">₹499</td>
                                <td class="py-8">
                                    <div class="flex items-center space-x-4 border border-gray-200 w-max px-4 py-2">
                                        <button class="text-slate-400 hover:text-orange-600">-</button>
                                        <span class="text-xs font-bold w-4 text-center">1</span>
                                        <button class="text-slate-400 hover:text-orange-600">+</button>
                                    </div>
                                </td>
                                <td class="py-8 text-sm font-black text-slate-900 text-right">₹499</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Order Summary -->
                <aside class="w-full lg:w-[400px]">
                    <div class="bg-slate-50 p-10">
                        <h3 class="text-xs font-black uppercase tracking-[0.3em] text-orange-600 mb-8 pb-4 border-b">Summary</h3>
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Subtotal</span>
                                <span class="font-bold">₹499</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Shipping</span>
                                <span class="text-green-600 font-bold uppercase tracking-widest text-[10px]">Free</span>
                            </div>
                        </div>
                        <div class="pt-6 border-t border-gray-200 flex justify-between items-end mb-10">
                            <span class="text-xs font-black uppercase tracking-widest">Total Amount</span>
                            <span class="text-3xl font-black text-slate-900">₹499</span>
                        </div>
                        <a href="checkout.html" class="btn-primary w-full text-center">Proceed to Checkout</a>
                        
                        <div class="mt-8 flex items-center justify-center space-x-4 opacity-50">
                            <i class="fab fa-cc-visa text-2xl"></i>
                            <i class="fab fa-cc-mastercard text-2xl"></i>
                            <i class="fas fa-shield-alt text-xl"></i>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>

