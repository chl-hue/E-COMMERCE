@extends('admin.admin_dashboard')

@section('content')
    <style>
        /* Base Card and Layout Styling */
        .products-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
            margin: 50px auto 0 auto;
        }

        /* Header Styling */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #d81b60; 
            font-size: 1.8em;
            margin: 0;
            font-weight: 500;
        }

        .header-buttons {
            display: flex;
            gap: 10px; 
        }

        /* Button Styling */
        .add-button, .category-button { 
            background-color: #ec407a; 
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s;
            white-space: nowrap; 
        }

        .add-button:hover, .category-button:hover {
            background-color: #d81b60;
        }

        /* Table Styling */
        .products-table {
            width: 100%;
            border-collapse: collapse;
        }

        .products-table th, .products-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        .products-table th {
            font-weight: bold;
            color: #757575;
            text-transform: uppercase;
            font-size: 0.85em;
        }

        .products-table tr:last-child td {
            border-bottom: none;
        }
    </style>

    <div class="products-card">
        <div class="header">
            <h1>Products Management</h1>
            <div class="header-buttons"> 
                <a href="{{ route('admin.categories.add_category') }}" class="category-button">Manage Categories</a> 
                <a href="{{ route('admin.products.add_product') }}" class="add-button">Manage Product</a> 
            </div>
        </div>

        <table class="products-table">
            <thead>
                <tr>
                    <th>PRODUCT NAME</th>
                    <th>CATEGORY</th>
                    <th>PRICE</th>
                    <th>STOCK</th>
                    </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
    </div>
@endsection