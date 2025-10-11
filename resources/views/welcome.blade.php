<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BEAUTY CENTRAL - Your Glam Empire</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Load Tailwind CSS from CDN for simplicity -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Custom Tailwind Configuration for Beauty Theme
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'accent-pink': '#E83E8C', // Main brand color
                        'light-pink': '#FEECEF',  // Light background color
                        'primary-bg': '#F8F8F8',  // Light grey background
                        'primary-text': '#1F2937', // Dark text
                    },
                    fontFamily: {
                        sans: ['Instrument Sans', 'sans-serif'],
                    }
                },
            }
        }
    </script>
    
</head>
<body class="bg-primary-bg text-primary-text min-h-screen antialiased font-sans flex flex-col">

    <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-10"> 
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            
            <!-- LOGO (BEAUTY CENTRAL) -->
            <a href="{{ url('/') }}" class="text-2xl font-bold tracking-tight text-accent-pink">
                BEAUTY CENTRAL
            </a>

            <!-- Main Navigation Links -->
            <nav class="hidden md:flex space-x-6 text-base">
                <!-- Link to the Shop All page -->
                <a href="{{ url('/shop') }}" class="text-gray-600 hover:text-accent-pink font-semibold transition duration-150">Shop All</a> 
                <a href="#" class="text-gray-600 hover:text-accent-pink font-semibold transition duration-150">New Arrivals</a>
                <a href="#" class="text-gray-600 hover:text-accent-pink font-semibold transition duration-150">Sale</a>
            </nav>

            <!-- Actions and Auth Buttons -->
            <div class="flex items-center space-x-4">
                
                <!-- Cart Icon -->
                <button class="p-2 rounded-full hover:bg-light-pink transition duration-150" aria-label="View Cart">
                    <svg class="h-6 w-6 text-primary-text" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </button>

                @if (Route::has('login'))
                    <nav class="flex items-center justify-end gap-3">
                        
                        <!-- 1. Guest/Unauthenticated User -->
                        @guest 
                            <a
                                href="{{ route('login') }}"
                                class="text-accent-pink px-3 py-1.5 text-sm font-bold rounded-md hover:bg-light-pink transition duration-150">
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="bg-accent-pink text-white px-3 py-1.5 text-sm font-bold rounded-md shadow-md hover:bg-[#C7307A] transition duration-150 hidden sm:inline-flex">
                                    Register
                                </a>
                            @endif
                        @endguest
                        
                        <!-- 2. Authenticated User -->
                        @auth
                            <!-- Link to Dashboard/Profile (where user lands after login) -->
                            <a href="{{ route('dashboard') }}" class="text-accent-pink px-3 py-1.5 text-sm font-bold rounded-md hover:bg-light-pink transition duration-150">
                                Dashboard
                            </a>
                            
                            <!-- Log Out Button (moved here for consistency) -->
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <button type="submit" class="bg-accent-pink text-white px-3 py-1.5 text-sm font-bold rounded-md shadow-md hover:bg-[#C7307A] transition duration-150">
                                    Log Out
                                </button>
                            </form>
                        @endauth
                        
                    </nav>
                @endif
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow"> 
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            
            <!-- GLAM WELCOME BANNER -->
            <section class="bg-light-pink p-8 sm:p-16 rounded-3xl shadow-2xl mb-12 text-center border-4 border-accent-pink border-opacity-50">
                <h1 class="text-4xl sm:text-5xl font-extrabold text-primary-text mb-4 leading-tight">
                    Unleash Your Inner <span class="text-accent-pink">Glow</span> ✨
                </h1>
                <p class="text-md sm:text-xl text-gray-700 mb-8 max-w-4xl mx-auto font-medium">
                    Discover the finest selection of cruelty-free makeup, skincare, and beauty tools.
                </p>
                <!-- Shop The Collection link now points to the /shop path -->
                <a href="{{ url('/shop') }}" class="inline-flex items-center bg-accent-pink text-white px-8 py-3 rounded-full font-bold text-lg shadow-xl hover:bg-[#C7307A] transition transform hover:scale-105 duration-300 ease-in-out">
                    Shop The Collection &rarr;
                </a>
            </section>

            <!-- FEATURED CATEGORIES -->
            <section class="mb-12">
                <h2 class="text-3xl font-bold text-center mb-10 text-primary-text">Top Categories</h2>
            
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    
                    @php
                        // PHP array definition for categories
                        $categories = [
                            ['title' => 'FACE', 'icon' => 'Foundation, Concealer, Contour', 'emoji' => '🌸'],
                            ['title' => 'EYES', 'icon' => 'Eyeshadow, Mascara, Liner', 'emoji' => '👁️'],
                            ['title' => 'LIPS', 'icon' => 'Lipstick, Gloss, Liners', 'emoji' => '💄'],
                            ['title' => 'TOOLS', 'icon' => 'Brushes, Sponges, Kits', 'emoji' => '🖌️'],
                        ];
                    @endphp
                    
                    @foreach($categories as $cat)
                        <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-2xl transition duration-300 text-center overflow-hidden cursor-pointer border-t-4 border-accent-pink hover:border-b-4 hover:border-t-0">
                            <div class="transform hover:scale-[1.02] transition duration-300">
                                <!-- Using emoji -->
                                <span class="text-5xl mb-3 inline-block">{{ $cat['emoji'] }}</span>
                                <h3 class="text-xl font-extrabold text-primary-text mb-1">{{ $cat['title'] }}</h3>
                                <p class="text-sm text-gray-500 mt-2">{{ $cat['icon'] }}</p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </section>
            
            <!-- PROMISE BANNER -->
            <section class="mt-16 bg-white p-8 rounded-xl shadow-lg border border-gray-200 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="space-y-2">
                    <span class="text-3xl text-accent-pink block">🌿</span>
                    <h4 class="font-bold text-lg">Cruelty-Free</h4>
                    <p class="text-sm text-gray-500">Committed to ethical and sustainable beauty.</p>
                </div>
                <div class="space-y-2">
                    <span class="text-3xl text-accent-pink block">🚚</span>
                    <h4 class="font-bold text-lg">Fast Shipping</h4>
                    <p class="text-sm text-gray-500">Get your glow delivered in 3-5 working days.</p>
                </div>
                <div class="space-y-2">
                    <span class="text-3xl text-accent-pink block">⭐</span>
                    <h4 class="font-bold text-lg">5-Star Quality</h4>
                    <p class="text-sm text-gray-500">Rated highly by thousands of beauty lovers.</p>
                </div>
            </section>

        </div>
    </main>
    
</body>
</html>

can you do this code in offline please