@extends('admin.admin_dashboard')

@section('content')
    <style>
        /* Main Container/Card Styling */
        .products-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
            /* === KOREKSI DI SINI: Centering the card horizontally === */
            margin: 50px auto 0 auto;
            /* margin-top: 50px; diubah menjadi margin: 50px auto 0 auto; */
        }

        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #d81b60; /* Pink color for the title */
            font-size: 1.8em;
            margin: 0;
            font-weight: 500;
        }

        /* === NEW: Buttons Container for multiple buttons === */
        .header-buttons {
            display: flex;
            gap: 10px; /* Space between buttons */
        }
        /* =================================================== */

        .add-button, .category-button { /* Applied styles to both buttons */
            background-color: #ec407a; /* Button pink color */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s;
            /* === KOREKSI DI SINI: Ensures button size consistency === */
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

        /* Status Styling */
        .status-tag {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
            font-weight: bold;
            display: inline-block;
        }

        .status-active {
            background-color: #e8f5e9; /* Light green */
            color: #4caf50; /* Darker green */
        }

        .status-lowstock {
            background-color: #ffebee; /* Light red/pink */
            color: #e53935; /* Darker red */
        }

        .status-draft {
            background-color: #fff3e0; /* Light orange */
            color: #ff9800; /* Darker orange */
        }

        /* Edit Button Styling */
        .action-edit {
            color: #42a5f5; /* Blue color for the Edit text */
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .action-edit:hover {
            color: #1e88e5;
        }
    </style>
{{-- Removed the body tag as it's part of the layout master --}}

    <div class="products-card">
        <div class="header">
            <h1>Products Management</h1>
            <div class="header-buttons"> 
                <a href="/admin/categories" class="category-button">Manage Categories</a> 
                <a href="/admin/products/create" class="add-button">Manage Product</a> 
            </div>
        </div>

        <table class="products-table">
            <thead>
                <tr>
                    <th>PRODUCT NAME</th>
                    <th>SKU</th>
                    <th>CATEGORY</th>
                    <th>PRICE</th>
                    <th>STOCK</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Matte Velvet Liquid Lipstick</td>
                    <td>MVSL-101</td>
                    <td>Lipstick</td>
                    <td>$15.00</td>
                    <td>55</td>
                    <td><span class="status-tag status-active">Active</span></td>
                    <td><a href="#" class="action-edit">Edit</a></td>
                </tr>
                <tr>
                    <td>Hydrating Renewal Serum</td>
                    <td>HRS-205</td>
                    <td>Skincare</td>
                    <td>$35.50</td>
                    <td>8</td>
                    <td><span class="status-tag status-lowstock">Low Stock</span></td>
                    <td><a href="#" class="action-edit">Edit</a></td>
                </tr>
                <tr>
                    <td>Sunset Eyeshadow Palette</td>
                    <td>SEP-312</td>
                    <td>Eye Makeup</td>
                    <td>$49.99</td>
                    <td>120</td>
                    <td><span class="status-tag status-draft">Draft</span></td>
                    <td><a href="#" class="action-edit">Edit</a></td>
                </tr>
            </tbody>
        </table>
    </div>

{{-- Removed the closing body and html tags --}}
@endsection