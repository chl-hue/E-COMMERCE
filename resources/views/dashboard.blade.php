<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makeup E-commerce Dashboard</title>
    <!-- Load Tailwind CSS from CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles and color variables defined for the dashboard theme */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f39090ff; /* Light pink background */
        }
        /* Custom Color Definitions (using Tailwind's direct color injection is often cleaner, but keeping user's defined colors here) */
        .color-pink-primary { background-color: #b9417fff; } /* Defined but unused in this HTML */
        .text-pink-primary { color: #DB2777; }
        .border-pink-light { border-color: #e08fbdff; }

        .sidebar {
            width: 250px;
        }

        .product-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            /* Custom shadow using the primary pink color for a lift effect */
            box-shadow: 0 10px 15px -3px rgba(219, 39, 119, 0.1), 0 4px 6px -2px rgba(219, 39, 119, 0.05);
        }
    </style>
</head>
<body class="h-screen overflow-hidden flex">

    <!-- Sidebar Navigation -->
    <nav class="sidebar flex-shrink-0 bg-white border-r border-pink-light flex flex-col shadow-2xl">
        
        <div class="p-6 border-b border-pink-light">
            <h2 class="text-2xl font-black text-pink-primary">Beauty Central</h2>
            <p class="text-xs text-gray-500">Admin Dashboard</p>
        </div>

        <div class="flex-1 p-4 space-y-2 overflow-y-auto">
            
            <!-- Dashboard Link (Active) -->
            <a href="#" class="flex items-center p-3 rounded-lg bg-pink-50 text-pink-primary font-semibold transition-colors hover:bg-pink-100">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-10v10a1 1 0 001 1h3m-10 0h-4"></path></svg>
                Dashboard
            </a>

            <!-- Products Link -->
            <a href="#" class="flex items-center p-3 rounded-lg text-gray-600 font-medium transition-colors hover:bg-pink-50 hover:text-pink-primary">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Products
            </a>

            <!-- Sales Reports Link -->
            <a href="#" class="flex items-center p-3 rounded-lg text-gray-600 font-medium transition-colors hover:bg-pink-50 hover:text-pink-primary">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6m10 0V7a1 1 0 00-1-1h-2a1 1 0 00-1 1v12m4 0V3a1 1 0 00-1-1h-2a1 1 0 00-1 1v16"></path></svg>
                Sales Reports
            </a>

            <!-- Customers Link -->
            <a href="#" class="flex items-center p-3 rounded-lg text-gray-600 font-medium transition-colors hover:bg-pink-50 hover:text-pink-primary">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20v-2h-2m2 2H7m12-9A8 8 0 003 14h18"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9a3 3 0 100-6 3 3 0 000 6z"></path></svg>
                Customers
            </a>
            
            <!-- Settings Link -->
            <a href="#" class="flex items-center p-3 rounded-lg text-gray-600 font-medium transition-colors hover:bg-pink-50 hover:text-pink-primary">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.748 2.316-1.748 2.742 0A1.5 1.5 0 0015 5.5v2m.5-2a1.5 1.5 0 00-3 0v2m2 0a1 1 0 002 0zM12 18V8"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21h.01M12 3v.01"></path></svg>
                Settings
            </a>
            
        </div>

    </nav>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto">
        <div class="p-6 lg:p-8">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white overflow-hidden shadow-2xl sm:rounded-xl">

                    <!-- Dashboard Header -->
                    <div class="p-6 lg:p-8 bg-white border-b border-pink-light">
                        <h1 class="text-4xl font-extrabold text-black mb-2 tracking-tight">
                            Welcome to Beauty Central!
                        </h1>
                        <p class="text-lg text-gray-600">
                            Review your performance and manage your products.
                        </p>
                    </div>

                    <div class="p-6 lg:p-8">

                        <!-- Metrics Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

                            <!-- Total Sales Card -->
                            <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-pink-primary transition duration-300 hover:shadow-xl">
                                <p class="text-sm font-medium uppercase text-gray-500">Total Sales</p>
                                <p class="text-3xl font-bold text-black mt-1">$0</p>
                                <p class="text-xs text-pink-primary mt-2 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                    +0% vs. Last Month
                                </p>
                            </div>

                            <!-- New Orders Card -->
                            <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-pink-primary transition duration-300 hover:shadow-xl">
                                <p class="text-sm font-medium uppercase text-gray-500">New Orders</p>
                                <p class="text-3xl font-bold text-black mt-1">0</p>
                                <p class="text-xs text-gray-500 mt-2">
                                    Demand is high!
                                </p>
                            </div>

                            <!-- Conversion Rate Card -->
                            <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-pink-primary transition duration-300 hover:shadow-xl">
                                <p class="text-sm font-medium uppercase text-gray-500">Conversion Rate</p>
                                <p class="text-3xl font-bold text-black mt-1">0%</p>
                                <p class="text-xs text-pink-primary mt-2 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                    Steady Growth
                                </p>
                            </div>

                            <!-- Available Items Card -->
                            <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-pink-primary transition duration-300 hover:shadow-xl">
                                <p class="text-sm font-medium uppercase text-gray-500">Available Items</p>
                                <p class="text-3xl font-bold text-black mt-1">0</p>
                                <p class="text-xs text-red-500 mt-2">
                                    <span class="font-semibold">0</span> items low stock!
                                </p>
                            </div>
                        </div>

                        <!-- Sales Chart Placeholder -->
                        <div class="grid grid-cols-1 gap-6 mb-10">
                            <div class="bg-white p-6 rounded-xl shadow-lg">
                                <h2 class="text-xl font-bold text-black mb-4 border-b border-gray-100 pb-2">Sales Performance (Monthly)</h2>
                                <div class="h-64 flex items-center justify-center bg-pink-50 rounded-lg border border-pink-100">
                                    <p class="text-gray-500 italic">
                                        [Placeholder for Chart Visualization]
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Product Showcase -->
                        <div class="bg-white p-6 rounded-xl shadow-lg">
                            <h2 class="text-2xl font-bold text-pink-primary mb-6 border-b border-pink-light pb-2">
                                🌸 Floral & Whimsical Product Showcase
                            </h2>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">

                                <!-- Product Card 1: Foundation (Gumagamit na ng Inline SVG) -->
                                <div class="product-card p-4 rounded-xl shadow-md bg-pink-50 text-center cursor-pointer">
                                    <div class="w-full h-24 flex items-center justify-center mb-3 rounded-lg bg-pink-100 text-pink-primary p-4">
                                        <!-- Inline SVG for Foundation/Base (Compact Case) -->
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v.01M12 20v.01M4 12h.01M20 12h.01M18.364 5.636l-1.414 1.414M5.636 18.364l1.414-1.414M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 12c-1.105 0-2 .895-2 2s.895 2 2 2 2-.895 2-2-.895-2-2-2zM12 4a8 8 0 100 16 8 8 0 000-16z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Foundation</p>
                                    <p class="text-sm font-bold text-black">Petal Mist Filter</p>
                                </div>
                                
                                <!-- Product Card 2: Blush (Gumagamit na ng Inline SVG) -->
                                <div class="product-card p-4 rounded-xl shadow-md bg-pink-50 text-center cursor-pointer">
                                    <div class="w-full h-24 flex items-center justify-center mb-3 rounded-lg bg-pink-100 text-pink-primary p-4">
                                        <!-- Inline SVG for Blush (Circle brush stroke) -->
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9 9 0 009-9H3a9 9 0 009 9z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Blush</p>
                                    <p class="text-sm font-bold text-black">Fairy Bloom</p>
                                </div>

                                <!-- Product Card 3: Eyeshadow (Gumagamit na ng Inline SVG) -->
                                <div class="product-card p-4 rounded-xl shadow-md bg-pink-50 text-center cursor-pointer">
                                    <div class="w-full h-24 flex items-center justify-center mb-3 rounded-lg bg-pink-100 text-pink-primary p-4">
                                        <!-- Inline SVG for Eyeshadow Palette (Rectangle with color swatches) -->
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="4" y="4" width="16" height="16" rx="2" ry="2" fill="none"></rect>
                                            <rect x="6" y="6" width="5" height="5" rx="1" fill="#f0abfc" stroke="none"></rect>
                                            <rect x="13" y="6" width="5" height="5" rx="1" fill="#ec4899" stroke="none"></rect>
                                            <rect x="6" y="13" width="5" height="5" rx="1" fill="#fbcfe8" stroke="none"></rect>
                                            <rect x="13" y="13" width="5" height="5" rx="1" fill="#d946ef" stroke="none"></rect>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Eyeshadow</p>
                                    <p class="text-sm font-bold text-black">Stardust Whisper Palette</p>
                                </div>

                                <!-- Product Card 4: Lip Gloss (Gumagamit na ng Inline SVG) -->
                                <div class="product-card p-4 rounded-xl shadow-md bg-pink-50 text-center cursor-pointer">
                                    <div class="w-full h-24 flex items-center justify-center mb-3 rounded-lg bg-pink-100 text-pink-primary p-4">
                                        <!-- Inline SVG for Lip Gloss/Stick -->
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18V6M12 6c1.105 0 2 .895 2 2v10a2 2 0 01-4 0V8c0-1.105.895-2 2-2z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9 9 0 100-18 9 9 0 000 18z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-500">Lip Gloss</p>
                                    <p class="text-sm font-bold text-black">Pixie Potion</p>
                                </div>
                                
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

</body>
</html>
