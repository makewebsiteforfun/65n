<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Rivals - Board Game | Checkout</title>
    <link rel="icon" href="cover.png" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
            @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Playfair+Display:wght@400;700&display=swap');

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .thumbnail:hover {
            opacity: 0.9;
            transform: scale(1.02);
            transition: all 0.3s ease;
        }
        .border-gray-200 {
            transition: all 0.3s ease;
        }
        .border-gray-200:hover {
            border-color: #3B82F6;
        }
        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        .lg\:hidden.fixed {
            animation: slideUp 0.3s ease-out;
        }
        @media (max-width: 640px) {
            .grid-cols-4 { grid-template-columns: repeat(2, 1fr); }
        }
        .confetti {
            position: fixed;
            width: 8px;
            height: 8px;
            top: -10px;
            animation: fall 3s linear forwards;
            z-index: 9999;
        }
        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #722F37;
            border-radius: 4px;
        }
        .input-error {
            border-color: #ef4444 !important;
            animation: shake 0.5s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .payment-card.selected {
            border-color: #722F37;
            background-color: #fef2f2;
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #722F37;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .western-title {
            font-family: 'Playfair Display', serif;
        }
        .input-animated {
            transition: all 0.3s ease;
            border: 2px solid #8b4513;
            background: rgba(255, 255, 255, 0.9);
        }
        .input-animated:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(139, 69, 19, 0.2);
            border-color: #722F37;
        }
        .input-animated::placeholder {
            color: rgba(139, 69, 19, 0.5);
        }
        .nav-link {
            position: relative;
            color: #f5f5dc;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #f5f5dc;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
   <header class="bg-gradient-to-r from-[#722f37] to-[#4a1f25] shadow-xl sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <a href="./index.html">
                        <img src="./dika studios main logo.png" alt="DikaStudios Logo" class="h-12 rounded-xl shadow-lg hover:scale-105 transition-transform">
                    </a>
                    <div class="hidden md:block">
                        <h5 class="text-xl font-bold text-[#f5f5dc]">The Rivals</h5>
                        <p class="text-xs text-[#f5f5dc]/70">Pruduct-checkout</p>
                    </div>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex space-x-6">
                    <a href="./rulebook.html" class="nav-link">Home</a>
                    <a href="./rulebook.html#rulebook" class="nav-link">Rules</a>
                    <a href="./cardgallery.html" class="nav-link text-[#f5f5dc]">Cards</a>
                    <a href="./endings.html" class="nav-link">Endings</a>
                    <a href="./product-checkout.php" class="bg-[#f5f5dc] text-[#722f37] px-4 py-2 rounded-full font-semibold hover:bg-white transition">
                        <i class="fas fa-shopping-cart mr-2"></i>Buy Now
                    </a>
                </nav>

                <!-- Mobile Menu Button -->
                <button id="menuBtn" class="md:hidden text-[#f5f5dc] focus:outline-none">
                    <i data-feather="menu" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Mobile Nav -->
            <nav id="mobileMenu" class="hidden md:hidden pb-4">
                <ul class="flex flex-col space-y-2">
                    <li><a href="./index.html" class="block text-[#f5f5dc] hover:text-white py-2">Home</a></li>
                    <li><a href="./rulebook.html" class="block text-[#f5f5dc] hover:text-white py-2">Rules</a></li>
                    <li><a href="#" class="block text-white font-semibold py-2">Cards</a></li>
                    <li><a href="./endings.html" class="block text-[#f5f5dc] hover:text-white py-2">Endings</a></li>
                    <li><a href="./product-checkout.php" class="block bg-[#f5f5dc] text-[#722f37] px-4 py-2 rounded-full font-semibold text-center">Buy Now</a></li>
                </ul>
            </nav>
        </div>
    </header>
       <div class="bg-black text-white text-center py-2 text-sm">
    ⚔ First Print Edition Now Available – Limited Quantity
</div>
    <main class="container mx-auto px-4 py-8">

        <!-- Discount Banner -->
        <div id="discount-banner" class="bg-red-600 text-white text-center py-3 px-4 rounded-lg mb-6 animate-pulse">
            <p class="font-bold">🎉 Launch Offer: Buy 2 get 5% off | Buy 3+ get 10% off + Free Delivery!</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - Product Info -->
            <div class="lg:w-1/2">
                <div class="bg-white rounded-xl shadow-md overflow-hidden mb-4">
                    <img id="main-image" src="./The Rivals - BoardGame.jpg" alt="Board Game Box" class="w-full h-auto object-cover rounded-lg">
                </div>
                <div class="grid grid-cols-4 gap-2">
                    <div class="cursor-pointer border-2 border-transparent hover:border-blue-500 rounded-lg transition">
                        <img src="./The Rivals - BoardGame.jpg" alt="Game Box Front" class="thumbnail w-full h-20 object-cover rounded-lg" onclick="changeMainImage(this)">
                    </div>
                    <div class="cursor-pointer border-2 border-transparent hover:border-blue-500 rounded-lg transition">
                        <img src="./cover.png" alt="Game Box Back" class="thumbnail w-full h-20 object-cover rounded-lg" onclick="changeMainImage(this)">
                    </div>
                    <div class="cursor-pointer border-2 border-transparent hover:border-blue-500 rounded-lg transition">
                        <img src="./topcover.png" alt="Game Board" class="thumbnail w-full h-20 object-cover rounded-lg" onclick="changeMainImage(this)">
                    </div>
                    <div class="cursor-pointer border-2 border-transparent hover:border-blue-500 rounded-lg transition">
                        <img src="./The Rivals - BoardGame.jpg" alt="Game Components" class="thumbnail w-full h-20 object-cover rounded-lg" onclick="changeMainImage(this)">
                    </div>
                </div>

                <div class="mt-8 bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">About The Rivals</h2>
                    <p class="text-gray-700 mb-6">Embark on a magical journey through enchanted lands in this award-winning board game. Perfect for families and friends, The Rivals combines strategy, adventure, and teamwork in an exciting package that keeps players coming back for more.</p>
                    
                    <h3 class="text-xl font-bold text-gray-800 mt-6 mb-3">What's Inside the Box</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div class="flex items-center">
                            <i data-feather="box" class="text-blue-500 mr-2"></i>
                            <span>Game Board</span>
                        </div>
                        <div class="flex items-center">
                            <i data-feather="layers" class="text-blue-500 mr-2"></i>
                            <span>6 Character Pieces</span>
                        </div>
                        <div class="flex items-center">
                            <i data-feather="award" class="text-blue-500 mr-2"></i>
                            <span>70+ Cards</span>
                        </div>
                        <div class="flex items-center">
                            <i data-feather="disc" class="text-blue-500 mr-2"></i>
                            <span>100+ Tokens</span>
                        </div>
                        <div class="flex items-center">
                            <i data-feather="disc" class="text-blue-500 mr-2"></i>
                            <span>2 Brown Dice<br>1 Blue Diamond Dice</span>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-800 mt-6 mb-3">Educational Benefits</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <i data-feather="brain" class="text-blue-600 mr-2"></i>
                                <h4 class="font-bold">Critical Thinking</h4>
                            </div>
                            <p class="text-sm text-gray-600">Strategic planning and problem-solving</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <i data-feather="users" class="text-green-600 mr-2"></i>
                                <h4 class="font-bold">Social Skills</h4>
                            </div>
                            <p class="text-sm text-gray-600">Teamwork and communication</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <i data-feather="lightbulb" class="text-yellow-600 mr-2"></i>
                                <h4 class="font-bold">Creativity</h4>
                            </div>
                            <p class="text-sm text-gray-600">Imagination and storytelling</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <i data-feather="hash" class="text-purple-600 mr-2"></i>
                                <h4 class="font-bold">Math Skills</h4>
                            </div>
                            <p class="text-sm text-gray-600">Counting and arithmetic</p>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-800 mt-6 mb-3">Specifications</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-3 text-gray-700 font-medium">Game Type</td>
                                    <td class="px-4 py-3 text-gray-600">Adventure/Strategy</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-gray-700 font-medium">Age Range</td>
                                    <td class="px-4 py-3 text-gray-600">12 years and up</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-gray-700 font-medium">Players</td>
                                    <td class="px-4 py-3 text-gray-600">3-6</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-gray-700 font-medium">Play Time</td>
                                    <td class="px-4 py-3 text-gray-600">1-5 Hours</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-gray-700 font-medium">Materials</td>
                                    <td class="px-4 py-3 text-gray-600">Cardboard, Wood, Plastic</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                     <!-- Why Players Love It -->
            <div class="bg-white p-6 rounded-xl shadow-md mb-8">
                <h3 class="text-2xl font-extrabold mb-4">
                    Why Players Can’t Stop Playing
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li>🧠 Deep, evolving strategy gameplay</li>
                    <li>⚔ Alliances, deception & betrayal mechanics</li>
                    <li>👥 Perfect for 3–6 competitive players</li>
                    <li>⏱ 1-5 hours of pure tension</li>
                    <li>🎁 Premium crafted components</li>
                </ul>
            </div>
             <!-- Who Is This Game For -->
            <div class="bg-white p-6 rounded-xl shadow-md mb-8">
                <h3 class="text-2xl font-extrabold mb-4">
                    🎯 Who Is This Game For?
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li>🔥 Competitive friends who love winning</li>
                    <li>🧠 Strategy lovers</li>
                    <li>🎲 Game night groups</li>
                    <li>🏰 Fans of medieval warfare themes</li>
                </ul>
            </div>
                    <h3 class="text-xl font-bold text-gray-800 mt-6 mb-3">FAQ</h3>
                    <div class="space-y-3">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center cursor-pointer" onclick="toggleFAQ(this)">
                                <h4 class="font-medium text-gray-800">Is this game suitable for younger children?</h4>
                                <i data-feather="chevron-down" class="text-gray-500 transition-transform"></i>
                            </div>
                            <p class="mt-2 text-gray-600 hidden">While the recommended age is 12+, younger children around 8-9 can enjoy playing with adult guidance.</p>
                        </div>
                        <!--<div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center cursor-pointer" onclick="toggleFAQ(this)">
                                <h4 class="font-medium text-gray-800">How does Cash on Delivery work?</h4>
                                <i data-feather="chevron-down" class="text-gray-500 transition-transform"></i>
                            </div>
                            <p class="mt-2 text-gray-600 hidden">Pay when the game arrives at your doorstep. No online payment required.</p>
                        </div>/*-->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center cursor-pointer" onclick="toggleFAQ(this)">
                                <h4 class="font-medium text-gray-800">How does Whish Money work?</h4>
                                <i data-feather="chevron-down" class="text-gray-500 transition-transform"></i>
                            </div>
                            <p class="mt-2 text-gray-600 hidden">Pay via Whish Money link. Receipt will be sent to your phone, or by cash in any which money store on this number: +961 81652310</p>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center cursor-pointer" onclick="toggleFAQ(this)">
                                <h4 class="font-medium text-gray-800">How long does delivery take?</h4>
                                <i data-feather="chevron-down" class="text-gray-500 transition-transform"></i>
                            </div>
                            <p class="mt-2 text-gray-600 hidden">Delivery in 2-3 business days.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Checkout Form -->
            <div class="lg:w-1/2">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-4">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">The Rivals</h1>
                    <p class="text-lg text-blue-600 mb-4">Embark on an epic adventure!</p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">Ages 12+</span>
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">3-6 Players</span>
                    </div>

                    <div class="border-t border-b border-gray-200 py-4 mb-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-gray-600">Quantity:</span>
                            <div class="flex items-center gap-3">
                                <button onclick="adjustQuantity(-1)" class="px-3 py-1 bg-gray-200 rounded text-xl hover:bg-gray-300">−</button>
                                <input type="text" id="quantity" value="1" readonly class="w-12 text-center border rounded">
                                <button onclick="adjustQuantity(1)" class="px-3 py-1 bg-gray-200 rounded text-xl hover:bg-gray-300">+</button>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Price:</span>
                            <span class="text-2xl font-bold">$<span id="price">49.99</span></span>
                        </div>
                        
                        <div id="discount-info" class="mt-2 text-green-600 font-semibold hidden">
                            <span id="discount-text"></span>
                        </div>
                        
                        <div class="mt-2 text-green-600 font-semibold">
                            <span id="delivery-message">Free Delivery</span>
                        </div>
                    </div>

                    <form id="checkout-form" action="paypal-payment.php" method="POST" class="space-y-4 white p-6 rounded-lg shadow-lg">
                        <!-- CSRF Token - Server-side generated, no client-side fetch needed -->
                        <input type="hidden" name="csrf_token" id="csrfToken" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <input type="text" name="_gotcha" style="display:none">
                        <h2 class="text-xl font-bold mb-4 text-[#3d2314] flex items-center western-title">
                            <i data-feather="user" class="w-5 h-5 mr-2"></i> Customer Information
                        </h2>
                        
                        <div>
                            <label class="block mb-1 font-medium text-[#3d2314]">Full Name *</label>
                            <input type="text" name="name" id="nameInput" placeholder="Enter your full name" 
                                   pattern="[A-Za-z\s]{3,50}" required
                                   class="w-full p-3 border-2 border-[#8b4513] rounded input-animated">
                            <p id="nameError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <div class="flex gap-2 mt-2">
                            <select id="countryCode" name="country_code" required class="p-3 border-2 border-[#8b4513] rounded w-1/3 input-animated">
                                <option value="">Code</option>
                                <option value="+961">🇱🇧 +961</option>
                                <option value="+963">🇸🇾 +963</option>
                                <option value="+974">🇶🇦 +974</option>
                                <option value="+1">🇺🇸 +1</option>
                            </select>
                            <input type="tel" name="phone" id="phoneInput" placeholder="Phone Number" 
                                   inputmode="numeric" required
                                   class="w-2/3 p-3 border-2 border-[#8b4513] rounded input-animated">
                        </div>
                        <p id="phoneError" class="text-red-500 text-sm mt-1 hidden"></p>

                        <div class="mt-4">
                            <label class="block mb-1 font-medium text-[#3d2314]">Email *</label>
                            <input type="email" name="email" id="emailInput" placeholder="example@email.com" required
                                   class="w-full p-3 border-2 border-[#8b4513] rounded input-animated">
                            <p id="emailError" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <h3 class="font-semibold mt-4 text-[#3d2314]">Delivery Address</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            <input type="text" name="city" placeholder="City *" required
                                   class="p-3 border-2 border-[#8b4513] rounded input-animated">
                            <input type="text" name="street" placeholder="Street *" required
                                   class="p-3 border-2 border-[#8b4513] rounded input-animated">
                            <input type="text" name="building" placeholder="Building"
                                   class="p-3 border-2 border-[#8b4513] rounded input-animated">
                            <input type="text" name="floor" placeholder="Floor"
                                   class="p-3 border-2 border-[#8b4513] rounded input-animated">
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg mt-4">
                            <h3 class="font-bold mb-2 text-[#3d2314]">Order Summary</h3>
                            <div class="space-y-1 text-sm">
                                <div class="flex justify-between">
                                    <span>Subtotal:</span>
                                    <span>$<span id="summary-subtotal">49.99</span></span>
                                </div>
                                <div class="flex justify-between text-green-600 hidden" id="summary-discount-row">
                                    <span>Discount:</span>
                                    <span>-$<span id="summary-discount">0.00</span></span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Delivery:</span>
                                    <span class="text-green-600 font-semibold" id="summary-delivery">Free</span>
                                </div>
                                <div class="flex justify-between font-bold text-lg border-t pt-2 mt-2">
                                    <span>Total:</span>
                                    <span class="text-green-600">$<span id="summary-total">49.99</span></span>
                                </div>
                            </div>
                        </div>

                        <h3 class="font-bold mt-4 text-[#3d2314]">Payment Method</h3>
                        
                        <label class="flex items-center justify-between p-4 border-2 border-[#8b4513] rounded-lg cursor-pointer payment-card hover:bg-amber-50" onclick="selectPayment('paypal')">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment" value="paypal" class="w-4 h-4">
                                <div>
                                    <p class="font-semibold text-[#3d2314]">Pay by Card</p>
                                    <p class="text-sm text-gray-500">Visa, Mastercard, PayPal</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <img src="./visa.jpg" class="h-5" alt="Visa">
                                <img src="./mastercard.jpeg" class="h-5" alt="Mastercard">
                                <img src="./paypal.png" class="h-5" alt="PayPal">
                            </div>
                        </label>

                        <label class="flex items-center justify-between p-4 border-2 border-[#8b4513] rounded-lg cursor-pointer payment-card hover:bg-amber-50" onclick="selectPayment('whish-money')">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment" value="whish-money" class="w-4 h-4">
                                <div>
                                    <p class="font-semibold text-[#3d2314]">Whish Money</p>
                                    <p class="text-sm text-gray-500">Fast & secure digital wallet</p>
                                </div>
                            </div>
                            <i data-feather="wallet" class="w-5 h-5 text-gray-400"></i>
                        </label>
                        <p id="paymentError" class="text-red-500 text-sm hidden">Please select a payment method</p>

                        <input type="hidden" name="payment_method" id="paymentMethodInput">

                        <button type="submit" id="submitBtn" disabled
                                class="w-full bg-gradient-to-r from-[#8b4513] to-[#cd853f] hover:from-[#722F37] hover:to-[#8b4513] disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-bold py-4 rounded-lg mt-6 transition flex items-center justify-center gap-2">
                            <span id="btnText">Complete Order</span>
                            <span id="btnSpinner" class="hidden">
                                <div class="spinner border-white border-t-transparent"></div>
                            </span>
                        </button>

                        <!-- Trust Boosters -->
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="grid grid-cols-2 gap-3 text-center">
                                <div class="flex items-center justify-center gap-2 text-gray-600">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <i data-feather="shield" class="w-4 h-4 text-green-600"></i>
                                    </div>
                                    <span class="text-xs font-medium">Secure Payment</span>
                                </div>
                                <div class="flex items-center justify-center gap-2 text-gray-600">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i data-feather="truck" class="w-4 h-4 text-blue-600"></i>
                                    </div>
                                    <span class="text-xs font-medium">2-3 Day Delivery</span>
                                </div>
                                <div class="flex items-center justify-center gap-2 text-gray-600">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <i data-feather="check-circle" class="w-4 h-4 text-purple-600"></i>
                                    </div>
                                    <span class="text-xs font-medium">No Hidden Fees</span>
                                </div>
                                <div class="flex items-center justify-center gap-2 text-gray-600">
                                    <div class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center">
                                        <i data-feather="headphones" class="w-4 h-4 text-amber-600"></i>
                                    </div>
                                    <span class="text-xs font-medium">Support Available</span>
                                </div>
                            </div>
                        </div>

                        <p class="text-center text-sm text-gray-500 mt-4">
                            🔒 Secure checkout • Trusted payments
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Mobile Sticky Bar -->
    <div id="mobile-bar" class="lg:hidden fixed bottom-0 left-0 right-0 bg-white shadow-lg p-4 border-t border-gray-200 z-[70]">
        <div class="flex justify-between items-center gap-3">
            <div>
                <p class="font-bold text-gray-800">The Rivals</p>
                <p class="text-blue-600 font-bold">$<span id="mobile-price">49.99</span></p>
                <p id="mobile-delivery-msg" class="text-green-600 text-sm font-semibold mt-1">🎉 1 item = Free Delivery</p>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="changeMobileQty(-1)" class="w-8 h-8 rounded-full bg-gray-200 text-xl font-bold">−</button>
                <span id="mobile-qty" class="font-bold w-6 text-center">1</span>
                <button onclick="changeMobileQty(1)" class="w-8 h-8 rounded-full bg-gray-200 text-xl font-bold">+</button>
            </div>
            <button onclick="scrollToCheckout()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-5 rounded-lg transition">
                Buy Now
            </button>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 hidden items-center justify-center bg-black/50 z-50" onclick="closeModalOnOutsideClick(event)">
        <div class="bg-white rounded-xl p-8 max-w-md mx-4 text-center transform scale-95 opacity-0 transition-all duration-300 relative" id="modalContent" onclick="event.stopPropagation()">
            <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-feather="check" class="w-8 h-8 text-green-600"></i>
            </div>
            <h3 class="text-2xl font-bold mb-2">Order Submitted!</h3>
            <p id="successMessage" class="text-gray-600 mb-4"></p>
            <div id="paymentInstructions" class="bg-gray-50 p-4 rounded-lg text-left mb-4 hidden"></div>
            <button onclick="closeModal()" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Close
            </button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 mt-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center md:text-left">
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-3 mb-4">
                        <img src="./dika studios main logo.png" alt="DikaStudios Logo" class="h-12 rounded-xl shadow-lg">
                    </div>
                    <h3 class="text-xl font-extrabold">
                        <span class="text-blue-500">DikaStudios:</span>
                        <span class="text-red-500">GameVerse</span>
                    </h3>
                    <p class="text-gray-400 text-sm mt-2">Making the world more playful one board game at a time.</p>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-4">Games</h4>
                    <ul class="space-y-2">
                        <li><a href="./rulebook.html" class="text-gray-400 hover:text-white transition">The Rivals</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Legal</h4>
                    <ul class="space-y-2">
                        <li><a href="privacy.html" class="text-gray-400 hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="terms.html" class="text-gray-400 hover:text-white transition">Terms & Conditions</a></li>
                        <li><a href="refund.html" class="text-gray-400 hover:text-white transition">Refund Policy</a></li>
                        <li><a href="shipping.html" class="text-gray-400 hover:text-white transition">Shipping Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2024-2026 DikaStudios:GameVerse. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        const IS_LAUNCH = true;
        const unitPrice = 49.99;
        const TEST_MODE = true;

        let qty = 1;
        let selectedPayment = null;

        // CSRF token is provided server-side via PHP - no client-side fetch needed

        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
            updateDisplay();
            setupValidation();
        });

        function changeMainImage(element) {
            document.getElementById('main-image').src = element.src;
        }

        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('i');
            answer.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }

        function adjustQuantity(change) {
            qty = Math.max(1, qty + change);
            updateDisplay();
        }

        function changeMobileQty(change) {
            qty = Math.max(1, qty + change);
            updateDisplay();
        }

        function scrollToCheckout() {
            document.getElementById('checkout-form').scrollIntoView({ behavior: 'smooth' });
        }

        function updateDisplay() {
            const subtotal = unitPrice * qty;
            let discountRate = 0;
            
            if (IS_LAUNCH) {
                if (qty >= 3) discountRate = 0.10;
                else if (qty === 2) discountRate = 0.05;
            }
            
            const discountAmount = subtotal * discountRate;
            const deliveryFee = (IS_LAUNCH || qty >= 2) ? 0 : 4;
            const total = subtotal - discountAmount + deliveryFee;

            // Update desktop
            document.getElementById('quantity').value = qty;
            document.getElementById('price').textContent = total.toFixed(2);
            document.getElementById('summary-subtotal').textContent = subtotal.toFixed(2);
            document.getElementById('summary-total').textContent = total.toFixed(2);

            // Discount display
            const discountInfo = document.getElementById('discount-info');
            const discountText = document.getElementById('discount-text');
            const summaryDiscountRow = document.getElementById('summary-discount-row');
            const summaryDiscount = document.getElementById('summary-discount');

            if (discountRate > 0) {
                discountInfo.classList.remove('hidden');
                discountText.textContent = `🎉 ${discountRate * 100}% discount applied!`;
                discountInfo.classList.add('animate-pulse');
                
                summaryDiscountRow.classList.remove('hidden');
                summaryDiscount.textContent = discountAmount.toFixed(2);
            } else {
                discountInfo.classList.add('hidden');
                summaryDiscountRow.classList.add('hidden');
            }

            // Delivery message
            const deliveryMsg = IS_LAUNCH || qty >= 2 ? 'Free Delivery' : '$4.00 Delivery';
            document.getElementById('delivery-message').textContent = deliveryMsg;
            document.getElementById('summary-delivery').textContent = IS_LAUNCH || qty >= 2 ? 'Free' : '$4.00';

            // Mobile delivery message with quantity-specific text
            let mobileDeliveryMsg = "🎉 1 item = Free Delivery";
            if (qty === 2) {
                mobileDeliveryMsg = "🎉 2 items = 5% discount + Free Delivery";
            } else if (qty >= 3) {
                mobileDeliveryMsg = "🎉 3+ items = 10% discount + Free Delivery";
            }
            document.getElementById('mobile-delivery-msg').textContent = mobileDeliveryMsg;
            
            // Mobile
            document.getElementById('mobile-qty').textContent = qty;
            document.getElementById('mobile-price').textContent = total.toFixed(2);

            // Save to localStorage
            localStorage.setItem('cartProduct', JSON.stringify({
                product: 'The Rivals',
                qty: qty,
                unitPrice: unitPrice,
                discountRate: discountRate,
                discountAmount: discountAmount,
                deliveryFee: deliveryFee,
                total: total.toFixed(2)
            }));

            validateForm();
        }

        function selectPayment(method) {
            selectedPayment = method;
            
            document.querySelectorAll('.payment-card').forEach(card => {
                card.classList.remove('selected');
                card.style.borderColor = '#8b4513';
            });
            
            const selectedCard = document.querySelector(`input[value="${method}"]`).closest('.payment-card');
            selectedCard.classList.add('selected');
            selectedCard.style.borderColor = '#722F37';
            
            document.getElementById('paymentError').classList.add('hidden');
            document.getElementById('paymentMethodInput').value = method;
            
            validateForm();
        }

        const rules = {
            "+961": { mobileCheck: v => /^[3-9]\d{6,7}$/.test(v), error: "Lebanon numbers must start with 3–9 and be 7–8 digits" },
            "+963": { mobileCheck: v => /^9\d{8}$/.test(v), error: "Syria numbers must start with 9 and be 9 digits" },
            "+974": { mobileCheck: v => /^[3567]\d{7}$/.test(v), error: "Qatar numbers must start with 3,5,6,7 and be 8 digits" },
            "+1":   { mobileCheck: v => /^[2-9]\d{9}$/.test(v), error: "US numbers must be 10 digits and start with 2–9" }
        };

        function setupValidation() {
            const nameInput = document.getElementById('nameInput');
            const phoneInput = document.getElementById('phoneInput');
            const emailInput = document.getElementById('emailInput');
            const countrySelect = document.getElementById('countryCode');

            nameInput.addEventListener('input', validateForm);
            phoneInput.addEventListener('input', validateForm);
            emailInput.addEventListener('input', validateForm);
            countrySelect.addEventListener('change', () => { phoneInput.value = ''; validateForm(); });
        }

        function validateForm() {
            const nameInput = document.getElementById('nameInput');
            const phoneInput = document.getElementById('phoneInput');
            const emailInput = document.getElementById('emailInput');
            const countrySelect = document.getElementById('countryCode');
            const submitBtn = document.getElementById('submitBtn');

            let nameValid = nameInput.value.length >= 3 && /^[A-Za-z\s]{3,50}$/.test(nameInput.value);
            toggleError('nameError', nameValid, nameInput.value.length < 3 ? 'Name too short' : 'Invalid name format', nameInput);

            let phoneValid = false;
            const countryRule = rules[countrySelect.value];
            let phone = phoneInput.value.replace(/\D/g, '');
            
            if (countryRule) {
                if (phone.startsWith('0')) phone = phone.slice(1);
                phoneValid = countryRule.mobileCheck(phone);
                toggleError('phoneError', phoneValid, countryRule.error, phoneInput);
            }

            const email = emailInput.value.trim().toLowerCase();
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
            const blockedDomains = ["mailinator.com", "tempmail.com", "10minutemail.com", "guerrillamail.com", "yopmail.com"];
            let emailValid = false;
            
            if (!emailPattern.test(email)) {
                toggleError('emailError', false, 'Please enter a valid email format', emailInput);
            } else if (blockedDomains.some(domain => email.endsWith(domain))) {
                toggleError('emailError', false, 'Temporary emails are not allowed', emailInput);
                emailInput.classList.add('input-error');
                setTimeout(() => emailInput.classList.remove('input-error'), 500);
            } else if (/^(.)\1+$/.test(email.split("@")[0])) {
                toggleError('emailError', false, 'Invalid email username', emailInput);
            } else if (/^(test|admin|info|qwerty|asdf)/.test(email)) {
                toggleError('emailError', false, 'Suspicious email detected', emailInput);
            } else {
                emailValid = true;
                toggleError('emailError', true, '', emailInput);
            }

            let paymentValid = selectedPayment !== null;
            document.getElementById('paymentError').classList.toggle('hidden', paymentValid);

            submitBtn.disabled = !(nameValid && phoneValid && emailValid && paymentValid);
        }

        function toggleError(elementId, isValid, errorMessage, inputElement) {
            const element = document.getElementById(elementId);
            
            if (!isValid && inputElement.value.length > 0) {
                element.textContent = errorMessage;
                element.classList.remove('hidden');
                inputElement.classList.add('input-error');
                setTimeout(() => inputElement.classList.remove('input-error'), 500);
            } else if (isValid) {
                element.classList.add('hidden');
                inputElement.classList.remove('input-error');
                inputElement.style.borderColor = '#8b4513';
            }
        }

        // Form submit handler - handle different payment methods
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            const form = this;
            
            // For Whish Money and COD, show instructions instead of redirecting to PayPal
            if (selectedPayment === 'whish-money') {
                e.preventDefault();
                
                const total = document.getElementById('summary-total').textContent;
                const name = document.getElementById('nameInput').value;
                const phone = document.getElementById('countryCode').value + ' ' + document.getElementById('phoneInput').value;
                
                let message = '';
                let instructions = '';
                
                if (selectedPayment === 'whish-money') {
                    message = 'Thank you! Your Whish Money order has been submitted.';
                    instructions = `
                        <div class="bg-amber-50 border-l-4 border-amber-500 p-4 mb-4">
                            <h4 class="font-bold text-amber-800 mb-2">Dear Customer - How to Pay with Whish Money</h4>
                            <p class="text-sm text-amber-700 mb-3">Choose one of the following options:</p>
                            
                            <div class="flex flex-col gap-3">
                                <button onclick="payWhishMoneyOnline('${total}')" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                                    💳 Pay by whish money card (Online)
                                </button>
                                
                                <button onclick="payWhishMoneyStore('${total}')" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                                    🏪 Pay at Whish Money Store (Cash)
                                </button>
                            </div>
                        </div>
                        <div class="text-left bg-gray-50 p-3 rounded-lg">
                            <p><strong>Order Total:</strong> $${total}</p>
                            <p><strong>Customer:</strong> ${name}</p>
                            <p><strong>Phone:</strong> ${phone}</p>
                        </div>
                    `;
                } //else if (selectedPayment === 'cod') {
                    //message = 'Thank you! Your Cash on Delivery order has been submitted.';
                    //instructions = `
                      //  <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4">
//<h4 class="font-bold text-green-800 mb-2">Dear Customer - Cash on Delivery Order Confirmed!</h4>
                            //<p class="text-sm text-green-700">Your order will be delivered to your address.</p>
                            //<p class="text-sm text-green-700 mt-2">Please have <strong>$${total}</strong> ready to pay when the delivery arrives.</p>
                            //<p class="text-sm text-green-700 mt-2">📦 Delivery time: 2-3 business days</p>
                       // </div>
                       // <div class="text-left bg-gray-50 p-3 rounded-lg">
                         //   <p><strong>Order Total:</strong> $${total}</p>
                          //  <p><strong>Customer:</strong> ${name}</p>
                          //  <p><strong>Phone:</strong> ${phone}</p>
                       // </div>
                   // `;
               // }
                
                // Show success modal with instructions
                showSuccessModal({ 
                    total: total, 
                    message: message,
                    instructions: instructions,
                    redirect: null
                });
                
                return;
            }
            
            // For PayPal, submit normally to paypal-payment.php
            // Add quantity to form before submit
            let qtyInput = form.querySelector('input[name="quantity"]');
            if (!qtyInput) {
                qtyInput = document.createElement('input');
                qtyInput.type = 'hidden';
                qtyInput.name = 'quantity';
                form.appendChild(qtyInput);
            }
            qtyInput.value = qty;
            
            // Add payment method to form
            let paymentInput = form.querySelector('input[name="payment_method"]');
            if (!paymentInput) {
                paymentInput = document.createElement('input');
                paymentInput.type = 'hidden';
                paymentInput.name = 'payment_method';
                form.appendChild(paymentInput);
            }
            paymentInput.value = selectedPayment;
            
            // Note: Total is NOT sent - server recalculates it for security
            // Let form submit normally to PayPal
        });

        // Whish Money payment functions
        function payWhishMoneyOnline(total) {
            window.open('https://wishmoney.com/pay', '_blank');
        }
        
        function payWhishMoneyStore(total) {
            const name = document.getElementById('nameInput').value;
            const phone = document.getElementById('countryCode').value + ' ' + document.getElementById('phoneInput').value;
            
            const instructions = `
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                    <h4 class="font-bold text-red-800 mb-2">Important - Send Your Receipt</h4>
                    <p class="text-sm text-red-700 mb-3">Dear customer, please send us your receipt after payment via WhatsApp:</p>
                    <a href="https://wa.me/96181652310?text=Hi! I just made a payment of $${total} for my order. Here is my receipt." 
                       class="block w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition text-center">
                        Send Receipt on WhatsApp
                    </a>
                    <p class="text-sm text-red-700 mt-3"><strong>WhatsApp Number:</strong> +961 81652310</p>
                    <p class="text-sm text-red-700 mt-2">Any payment without a receipt will NOT be confirmed!</p>
                </div>
                <div class="text-left bg-gray-50 p-3 rounded-lg">
                    <p><strong>Order Total:</strong> $${total}</p>
                    <p><strong>Customer:</strong> ${name}</p>
                    <p><strong>Phone:</strong> ${phone}</p>
                </div>
            `;
            
            document.getElementById('paymentInstructions').innerHTML = instructions;
            document.getElementById('paymentInstructions').classList.remove('hidden');
        }
        
        function showSuccessModal(data) {
            const modal = document.getElementById('successModal');
            const modalContent = document.getElementById('modalContent');
            const successMessage = document.getElementById('successMessage');
            const paymentInstructions = document.getElementById('paymentInstructions');
            
            successMessage.textContent = data.message;
            
            if (data.instructions) {
                paymentInstructions.innerHTML = data.instructions;
                paymentInstructions.classList.remove('hidden');
            } else {
                paymentInstructions.classList.add('hidden');
            }
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }
        
        function closeModal() {
            const modal = document.getElementById('successModal');
            const modalContent = document.getElementById('modalContent');
            
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.getElementById('checkout-form').reset();
                qty = 1;
                selectedPayment = null;
                updateDisplay();
        }, 300);
        }
        
        function closeModalOnOutsideClick(event) {
            if (event.target === event.currentTarget) {
                closeModal();
            }
        }

        // Mobile navbar discount banner toggle
        document.addEventListener('DOMContentLoaded', () => {
            const navbar = document.querySelector('custom-navbar-mobile');
            const discountBanner = document.getElementById('discount-banner');

            if (!navbar || !discountBanner) return;

            setTimeout(() => {
                const shadow = navbar.shadowRoot;
                if (!shadow) return;

                const menuBtn = shadow.getElementById('menuToggle');
                const navLinks = shadow.getElementById('navLinks');

                if (!menuBtn || !navLinks) return;

                menuBtn.addEventListener('click', () => {
                    setTimeout(() => {
                        if (navLinks.classList.contains('show')) {
                            discountBanner.classList.add('hidden');
                        } else {
                            discountBanner.classList.remove('hidden');
                        }
                    }, 10);
                });

            }, 100);
        });
    </script>

    <!-- Navbar Components -->
    <script>
        class CustomNavbarPC extends HTMLElement {
            connectedCallback() {
                this.attachShadow({ mode: 'open' });
                this.shadowRoot.innerHTML = `
                    <style>
                        nav {
                            background-color: #722F37;
                            padding: 1rem 2rem;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                        }
                        .logo {
                            color: white;
                            font-family: 'Playfair Display', serif;
                            font-weight: 700;
                            font-size: 1.5rem;
                        }
                        .nav-links {
                            display: flex;
                            gap: 2rem;
                            list-style: none;
                            margin: 0;
                            padding: 0;
                        }
                        a {
                            color: white;
                            text-decoration: none;
                            font-weight: 500;
                            font-size: 1.1rem;
                            transition: opacity 0.2s;
                        }
                        a:hover { opacity: 0.8; }
                    </style>
                    <nav>
                        <a href="rulebook.html" class="logo">The Rivals</a>
                        <ul class="nav-links">
                            <li><a href="rulebook.html">Home</a></li>
                            <li><a href="./countbar.html">Scoreboard</a></li>
                            <li><a href="./endings.html">Endings</a></li>
                            <li><a href="./cardgallery.html">Cards</a></li>
                            <li><a href="./rulebook.html#contact">Contact</a></li>
                        </ul>
                    </nav>
                `;
            }
        }
        customElements.define('custom-navbar-pc', CustomNavbarPC);

        class CustomNavbarMobile extends HTMLElement {
            connectedCallback() {
                this.attachShadow({ mode: 'open' });
                this.shadowRoot.innerHTML = `
                    <style>
                        nav {
                            background-color: #722F37;
                            padding: 1rem 1.5rem;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                            position: relative;
                        }
                        .logo {
                            color: white;
                            font-family: 'Playfair Display', serif;
                            font-weight: 700;
                            font-size: 1.25rem;
                        }
                        .menu-btn {
                            background: none;
                            border: none;
                            color: white;
                            font-size: 1.5rem;
                            cursor: pointer;
                        }
                        .nav-links {
                            display: none;
                            width: 100%;
                            flex-direction: column;
                            position: absolute;
                            top: 100%;
                            left: 0;
                            background-color: #722F37;
                            padding: 1rem;
                            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                        }
                        .nav-links.show {
                            display: flex;
                        }
                        .nav-links a {
                            color: white;
                            text-decoration: none;
                            padding: 0.5rem 0;
                            border-bottom: 1px solid rgba(255,255,255,0.2);
                        }
                    </style>
                    <nav>
                        <a href="product-checkout.php" class="logo">The Rivals</a>
                        <button class="menu-btn" id="menuToggle">☰</button>
                        <div class="nav-links" id="navLinks">
                            <a href="rulebook.html">Home</a>
                            <a href="./countbar.html">Scoreboard</a>
                            <a href="./endings.html">Endings</a>
                            <a href="./cardgallery.html">Cards</a>
                            <a href="./rulebook.html#contact">Contact</a>
                        </div>
                    </nav>
                `;
                
                const menuBtn = this.shadowRoot.getElementById('menuToggle');
                const navLinks = this.shadowRoot.getElementById('navLinks');
                menuBtn.addEventListener('click', () => {
                    navLinks.classList.toggle('show');
                });
            }
        }
        customElements.define('custom-navbar-mobile', CustomNavbarMobile);
    </script>
</body>
</html>  




