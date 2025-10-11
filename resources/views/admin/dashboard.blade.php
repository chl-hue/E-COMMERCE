@extends('admin.admin_dashboard')

@section('content')
<div class="main-content">
    <div class="p-6 lg:p-8">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-xl">

                {{-- Welcome Card --}}
                <div class="p-6 lg:p-8 bg-white border-b border-pink-light">
                    <h1 class="text-4xl font-extrabold text-black mb-2 tracking-tight">
                        Welcome to Beauty Central!
                    </h1>
                    <p class="text-lg text-gray-600">
                        Review your performance and manage your products.
                    </p>
                </div>

                <div class="p-6 lg:p-8">

                    {{-- Stats Cards Grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

                        <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-pink-primary transition duration-300 hover:shadow-xl">
                            <p class="text-sm font-medium uppercase text-gray-500">Total Sales</p>
                            <p class="text-3xl font-bold text-black mt-1">$0</p>
                            <p class="text-xs text-pink-primary mt-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                +0% vs. Last Month
                            </p>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-pink-primary transition duration-300 hover:shadow-xl">
                            <p class="text-sm font-medium uppercase text-gray-500">New Orders</p>
                            <p class="text-3xl font-bold text-black mt-1">0</p>
                            <p class="text-xs text-gray-500 mt-2">
                                Demand is high!
                            </p>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-pink-primary transition duration-300 hover:shadow-xl">
                            <p class="text-sm font-medium uppercase text-gray-500">Conversion Rate</p>
                            <p class="text-3xl font-bold text-black mt-1">0%</p>
                            <p class="text-xs text-pink-primary mt-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                Steady Growth
                            </p>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-lg border-b-4 border-pink-primary transition duration-300 hover:shadow-xl">
                            <p class="text-sm font-medium uppercase text-gray-500">Available Items</p>
                            <p class="text-3xl font-bold text-black mt-1">0</p>
                            <p class="text-xs text-red-500 mt-2">
                                <span class="font-semibold">0</span> items low stock!
                            </p>
                        </div>
                    </div>

                    {{-- Chart Placeholder --}}
                    <div class="grid grid-cols-1 gap-6 mb-10">
                        <div class="bg-white p-6 rounded-xl shadow-lg">
                            <h2 class="text-xl font-bold text-black mb-4 border-b border-gray-100 pb-2">Sales Performance (Monthly)</h2>
                            <div class="h-64 flex items-center justify-center bg-pink-50 rounded-lg border border-pink-100">
                                <p class="text-gray-500 italic">
                                    Chart Placeholder
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Product Showcase --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <h2 class="text-2xl font-bold text-pink-primary mb-6 border-b border-pink-light pb-2">
                            🌸 Floral & Whimsical Product Showcase
                        </h2>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">

                            <div class="product-card p-4 rounded-xl shadow-md bg-pink-50 text-center cursor-pointer">
                                <div class="w-full h-24 flex items-center justify-center mb-3 rounded-lg bg-pink-100 text-pink-primary p-4">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v.01M12 20v.01M4 12h.01M20 12h.01M18.364 5.636l-1.414 1.414M5.636 18.364l1.414-1.414M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 12c-1.105 0-2 .895-2 2s.895 2 2 2 2-.895 2-2-.895-2-2-2zM12 4a8 8 0 100 16 8 8 0 000-16z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-gray-500">Foundation</p>
                                <p class="text-sm font-bold text-black">Petal Mist Filter</p>
                            </div>
                            
                            <div class="product-card p-4 rounded-xl shadow-md bg-pink-50 text-center cursor-pointer">
                                <div class="w-full h-24 flex items-center justify-center mb-3 rounded-lg bg-pink-100 text-pink-primary p-4">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9 9 0 009-9H3a9 9 0 009 9z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-gray-500">Blush</p>
                                <p class="text-sm font-bold text-black">Fairy Bloom</p>
                            </div>

                            <div class="product-card p-4 rounded-xl shadow-md bg-pink-50 text-center cursor-pointer">
                                <div class="w-full h-24 flex items-center justify-center mb-3 rounded-lg bg-pink-100 text-pink-primary p-4">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4h16M4 20h16M4 4v16M20 4v16"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 6h4v4H6zM14 6h4v4h-4zM6 14h4v4H6zM14 14h4v4h-4z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-gray-500">Eyeshadow</p>
                                <p class="text-sm font-bold text-black">Stardust Whisper Palette</p>
                            </div>
                            <div class="product-card p-4 rounded-xl shadow-md bg-pink-50 text-center cursor-pointer">
                                <div class="w-full h-24 flex items-center justify-center mb-3 rounded-lg bg-pink-100 text-pink-primary p-4">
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
@endsection