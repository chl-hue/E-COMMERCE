@extends('admin.admin_dashboard')

@section('content')

<script src="https://cdn.tailwindcss.com"></script>

<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    'pink-primary': '#ff4aa8', 
                    'pink-light': '#f382bc',  
                    'pink-50': '#FFF1F7',     
                    'button-pink': '#f549b3', 
                    'button-pink-hover': '#ff4aa8'
                }
            }
        }
    }
</script>

<style>
    .main-content-wrapper {
        display: flex;
        justify-content: center;
        align-items: flex-start; 
        padding: 2.5rem 3rem; 
        flex-grow: 1; 
        min-height: 100vh;
        background-color: #FFF1F7; 
    }
    .product-form-container { /* Renaming this to 'category-form-container' in a real app would be better, but keeping 'product-form-container' to use existing styles */
        background-color: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 600px; 
        margin-top: 20px; 
    }
    
    .product-form-container h2 {
        text-align: center;
        color: #333333; 
        margin-bottom: 25px;
        font-size: 1.75rem; 
        font-weight: 600;
    }
    
    .product-form-container label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #4B5563;
        font-size: 0.95rem;
    }
    
    .product-form-container input:not([type="file"]), 
    .product-form-container textarea,
    .product-form-container select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #f382bc; 
        border-radius: 5px; 
        box-sizing: border-box; 
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .product-form-container input:focus, 
    .product-form-container textarea:focus,
    .product-form-container select:focus {
        outline: none;
        border-color: #ff4aa8;
        box-shadow: 0 0 0 1px #ff4aa8; 
    }

    .product-form-container textarea {
        resize: vertical;
    }

    .product-form-container input[type="file"] {
        padding: 8px 0;
        margin-bottom: 15px;
        border: none;
    }
    
    .product-form-container button {
        width: 100%;
        background-color: #f549b3; 
        color: white;
        padding: 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .product-form-container button:hover {
        background-color: #ff4aa8; 
    }
    .product-form-container .form-group {
        margin-bottom: 15px;
    }
</style>

<div class="main-content-wrapper">
    
    <div class="product-form-container">
        <h2>Add New Category</h2> 
        
        <form action="/admin/categories/store" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="category_name">Category Name:</label> 
                <input type="text" id="category_name" name="category_name" placeholder="Example: Lip Makeup" required>
            </div>
            
            <div class="form-group">
                <label for="category_slug">Category Slug (URL-friendly code):</label> 
                <input type="text" id="category_slug" name="category_slug" placeholder="Example: lip_makeup"> 
            </div>

            <div class="form-group">
                <label for="category_image">Upload Icon/Image (Optional):</label> 
                <input type="file" id="category_image" name="category_image" accept="image/*">
            </div>

            <button type="submit">Create Category</button> 
        </form>
    </div>

</div>

@endsection