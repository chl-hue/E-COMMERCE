<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makeup E-commerce Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f39090ff; 
        }
        .color-pink-primary { background-color: #b9417fff; } 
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
            box-shadow: 0 10px 15px -3px rgba(219, 39, 119, 0.1), 0 4px 6px -2px rgba(219, 39, 119, 0.05);
        }
    </style>
</head>
<body class="bg-[var(--color-primary-bg)] text-[var(--color-primary-text)] min-h-screen flex antialiased">

    <div id="app" class="flex flex-grow bg-pink-light">
        
        {{-- The @include directive pulls in the admin.sidebar view content --}}
        @include('admin.sidebar') 

        <div class="flex-1 flex flex-col overflow-hidden">
            {{-- You might include a header/navbar here later --}}
            
            <main class="flex-1 overflow-x-hidden overflow-y-auto">
                {{-- The @yield directive marks the spot where unique page content will be injected --}}
                @yield('content') 
            </main>
        </div>

    </div>
    
    @stack('scripts')
</body>
</html>