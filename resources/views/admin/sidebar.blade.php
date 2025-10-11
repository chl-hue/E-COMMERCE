<nav class="sidebar flex-shrink-0 bg-white border-r border-pink-light flex flex-col shadow-2xl">
    
    <div class="p-6 border-b border-pink-light">
        <h2 class="text-2xl font-black text-pink-primary">Beauty Central</h2>
        <p class="text-xs text-gray-500">Admin Dashboard</p>
    </div>

    <div class="flex-1 p-4 space-y-2 overflow-y-auto">
        
        <a href="{{ route('admin.admin_dashboard') }}" class="flex items-center p-3 rounded-lg text-gray-600 font-medium transition-colors hover:bg-pink-50 hover:text-pink-primary">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-10v10a1 1 0 001 1h3m-10 0h-4"></path></svg>
            Dashboard
        </a>

        <a href="{{ route('admin.products.index') }}" class="flex items-center p-3 rounded-lg text-gray-600 font-medium transition-colors hover:bg-pink-50 hover:text-pink-primary">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            Products
        </a>

        <a href="#" class="flex items-center p-3 rounded-lg text-gray-600 font-medium transition-colors hover:bg-pink-50 hover:text-pink-primary">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6m10 0V7a1 1 0 00-1-1h-2a1 1 0 00-1 1v12m4 0V3a1 1 0 00-1-1h-2a1 1 0 00-1 1v16"></path></svg>
            Sales Reports
        </a>

        <a href="#" class="flex items-center p-3 rounded-lg text-gray-600 font-medium transition-colors hover:bg-pink-50 hover:text-pink-primary">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20v-2h-2m2 2H7m12-9A8 8 0 003 14h18"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9a3 3 0 100-6 3 3 0 000 6z"></path></svg>
            Customers
        </a>
        
        <a href="#" class="flex items-center p-3 rounded-lg text-gray-600 font-medium transition-colors hover:bg-pink-50 hover:text-pink-primary">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.748 2.316-1.748 2.742 0A1.5 1.5 0 0015 5.5v2m.5-2a1.5 1.5 0 00-3 0v2m2 0a1 1 0 002 0zM12 18V8"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21h.01M12 3v.01"></path></svg>
            Settings
        </a>
        
    </div>

</nav>