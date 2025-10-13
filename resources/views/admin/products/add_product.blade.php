@extends('admin.admin_dashboard')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    'pink-primary': '#fd41a2ff', 
                    'pink-light': '#f382bc',  
                    'pink-50': '#FFF1F7',        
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

    .product-form-container {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 700px; 
    }
    .product-form-container h2 {
        color: #333; 
        text-align: center;
        margin-bottom: 25px;
        font-size: 1.75rem; 
        font-weight: 600; 
    }
    .product-form-container label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }
    .product-form-container input[type="text"], 
    .product-form-container input[type="number"], 
    .product-form-container textarea,
    .product-form-container select,
    .product-form-container input[type="file"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #f382bc; 
        border-radius: 5px; 
        box-sizing: border-box; 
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
        <h2>Enter Product Information</h2> 
        
        <form action="/submit_product_data" method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="product_name">Product Name: *</label> 
                <input type="text" id="product_name" name="product_name" placeholder="Example: T-Shirt - Blue" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label> 
                <textarea id="description" name="description" rows="4" placeholder="Brief product description..."></textarea> 
            </div>

            <div class="form-group">
                <label for="category">Category: *</label> 
                <select id="category" name="category" required>
                    <option value="" disabled selected>Select Category</option> 
                    <option value="Face Cosmetics">Face Cosmetics</option>
                    <option value="Eye Cosmetics">Eye Cosmetics</option>
                    <option value="Lip Cosmetics">Lip Cosmetics</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="price">Price (PHP): *</label> 
                <input type="number" id="price" name="price" step="0.01" min="0" placeholder="Example: 499.50" required>
            </div>

            <div class="form-group">
                <label for="stock">Stock Quantity: *</label> 
                <input type="number" id="stock" name="stock" min="0" placeholder="How many units are available?" required> 
            </div>

            <div class="form-group">
                <label for="sku">SKU (Product Code):</label> 
                <input type="text" id="sku" name="sku" placeholder="Example: TS-BLU-S">
            </div>

            <div class="form-group">
                <label for="product_image">Upload Image:</label> 
                <input type="file" id="product_image" name="product_image" accept="image/*">
            </div>

            <button type="submit">Save Product</button> 
        </form>
    </div>

</div>

@endsection