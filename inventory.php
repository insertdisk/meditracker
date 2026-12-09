<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USC Clinic Inventory System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #0099cc;
            --secondary-color: #007bff;
            --light-blue: #e6f7ff;
            --border-color: #ddd;
            --header-bg: #f8f9fa;
            --delete-color: #e74c3c;
            --exit-color: #f39c12;
        }
        
        body {
            background: url("./images/usc.jpg");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            padding: 0.5px 0.5px;
            background-color: #f5f5f5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        header {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            background-color: var(--header-bg);
            border-bottom: 1px solid var(--border-color);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo img {
            height: 56px;
            width: auto;
            max-width: 140px;
            object-fit: contain;
        }
        
        .logo h1 {
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }
        
        .search-bar {
            margin-left: auto;
            margin-right: 20px;
            position: relative;
            width: 300px;
        }
        
        .search-bar input {
            width: 100%;
            padding: 8px 15px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            outline: none;
            padding-left: 35px;
        }
        
        .search-bar i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn {
            padding: 8px 12px;
            border-radius: 5px;
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
            transition: background-color 0.2s;
            font-size: 14px;
        }
        
        .btn-sort {
            background-color: var(--primary-color);
        }
        
        .btn-add {
            background-color: #00b8d4;
        }
        
        .btn-edit {
            background-color: #00b8d4;
        }

        .btn-print {
            background-color: #00b8d4;
        }
        
        .btn-delete {
            background-color: var(--delete-color);
        }
        
        .btn-exit {
            background-color: var(--exit-color);
        }
        
        .btn:hover {
            opacity: 0.9;
        }
        
        .inventory-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .inventory-table th {
            background-color: #f0f0f0;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 1px solid var(--border-color);
            position: relative;
            cursor: pointer;
        }
        
        .inventory-table th i {
            margin-left: 5px;
            font-size: 12px;
        }
        
        .inventory-table td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .inventory-table tbody tr {
            cursor: pointer;
        }
        
        .inventory-table tr:nth-child(even) {
            background-color: var(--light-blue);
        }
        
        .inventory-table tr.selected {
            background-color: #d4edff;
        }

        /* Low-stock row highlight (Red) */
        .inventory-table tr.low-stock,
        .inventory-table tr:nth-child(even).low-stock,
        .inventory-table tr.selected.low-stock {
            background-color: #fde8e8 !important;
        }

        /* Near-expiry only row highlight (Yellow) */
        .inventory-table tr.near-expiry:not(.low-stock),
        .inventory-table tr:nth-child(even).near-expiry:not(.low-stock),
        .inventory-table tr.selected.near-expiry:not(.low-stock) {
            background-color: #fef9c3 !important;
        }

        /* Yellow pill badge for Expiry cell (stays visible even when row is red for low stock) */
        .expiry-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background-color: #fef08a;
            color: #854d0e;
            border: 1px solid #facc15;
            padding: 2px 8px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 13px;
        }

        .expiry-badge.expired-badge {
            background-color: #fde047;
            color: #713f12;
            border-color: #eab308;
        }

        .low-stock-icon {
            color: var(--delete-color);
            margin-right: 5px;
            font-size: 15px;
        }

        .inventory-table tr.low-stock .quantity-cell {
            color: var(--delete-color);
        }

        .checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .quantity-cell {
            font-weight: bold;
            font-size: 18px;
            color: var(--primary-color);
            text-align: center;
        }
        
        .info-icon {
            color: var(--primary-color);
            cursor: pointer;
            font-size: 18px;
        }
        
        .responsive-table {
            overflow-x: auto;
        }

        /* Email-style Pagination Footer */
        .pagination-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            background-color: var(--header-bg);
            border-top: 1px solid var(--border-color);
            font-size: 14px;
            color: #555;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border: 1px solid var(--border-color);
            background-color: white;
            color: #333;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.15s;
        }

        .page-btn:hover:not(:disabled) {
            background-color: var(--light-blue);
            border-color: var(--primary-color);
        }

        .page-btn.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .page-ellipsis {
            padding: 0 4px;
            color: #888;
        }

        .page-jump {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-left: 8px;
        }

        .page-jump input {
            width: 60px;
            height: 32px;
            padding: 4px 8px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            text-align: center;
            font-size: 13px;
        }
        
        @media (max-width: 768px) {
            .search-bar {
                width: 200px;
            }
            
            .action-buttons {
                flex-wrap: wrap;
            }
            
            .btn {
                padding: 6px 10px;
                font-size: 13px;
            }
            
            .inventory-table th, 
            .inventory-table td {
                padding: 8px 10px;
                font-size: 14px;
            }
        }
        
        @media (max-width: 576px) {
            header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .search-bar {
                width: 100%;
                margin: 10px 0;
            }
            
            .action-buttons {
                width: 100%;
                justify-content: space-between;
            }
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .modal-body {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .modal-body label {
            font-size: 14px;
            font-weight: 500;
        }

        .modal-body input[type="text"],
        .modal-body input[type="date"],
        .modal-body input[type="number"] {
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            width: 100%;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 12px;
        }

        .modal-footer button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-cancel {
            background-color: #ccc;
            color: #333;
        }

        .btn-save {
            background-color: var(--primary-color);
            color: white;
        }

        /* Item Log entries */
        .log-entry {
            padding: 4px 0;
            border-bottom: 1px dashed #e0e0e0;
            line-height: 1.4;
        }

        .log-entry:last-child {
            border-bottom: none;
        }

        /* Delete modal styles */
        .modal-delete {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-delete-content {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .modal-delete-header {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .modal-delete-body {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .modal-delete-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 10px;
        }

        .modal-delete-footer button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-cancel-delete {
            background-color: #ccc;
            color: #333;
        }

        .btn-confirm-delete {
            background-color: var(--delete-color);
            color: white;
        }

        /* Edit modal styles */
        .modal-edit {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-edit-content {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .modal-edit-header {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .modal-edit-body {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .modal-edit-body label {
            font-size: 14px;
            font-weight: 500;
        }

        .modal-edit-body input {
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            width: 100%;
        }

        .modal-edit-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 10px;
        }

        .modal-edit-footer button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-cancel-edit {
            background-color: #ccc;
            color: #333;
        }

        .btn-save-edit {
            background-color: var(--primary-color);
            color: white;
        }

        /* Sort dropdown */
        .sort-container {
            position: relative;
            display: inline-block;
        }

        .sort-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #f9f9f9;
            min-width: 160px;
            max-height: 300px;
            overflow-y: auto;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1000;
            border-radius: 5px;
        }

        .sort-dropdown a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            cursor: pointer;
        }

        .sort-dropdown a:hover {
            background-color: #f1f1f1;
        }

        .show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <img src="images/meditracker-logo.png" alt="MediTracker Logo">
                <h1>USC Clinic Inventory System</h1>
            </div>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search...">
            </div>
            <div class="action-buttons">
                <div class="sort-container">
                    <button class="btn btn-sort" id="sortBtn">
                        <i class="fas fa-sort"></i> Sort
                    </button>
                    <div id="sortDropdown" class="sort-dropdown">
                        <a href="#" data-column="name" data-order="asc">Name (A-Z)</a>
                        <a href="#" data-column="name" data-order="desc">Name (Z-A)</a>
                        <a href="#" data-column="expiry_date" data-order="asc">Expiry (Earliest)</a>
                        <a href="#" data-column="expiry_date" data-order="desc">Expiry (Latest)</a>
                        <a href="#" data-column="quantity" data-order="asc">Quantity (Low-High)</a>
                        <a href="#" data-column="quantity" data-order="desc">Quantity (High-Low)</a>
                    </div>
                </div>
                <button class="btn btn-add" id="addBtn">
                    <i class="fas fa-plus"></i> Add
                </button>
                <button class="btn btn-edit" id="editBtn">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-print" id="printBtn" title="Print Alert Report">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="btn btn-delete" id="deleteBtn">
                    <i class="fas fa-trash"></i>
                </button>
                <button class="btn btn-exit" id="exitBtn">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </div>
        </header>
        
        <div class="responsive-table">
            <table class="inventory-table">
                <thead>
                    <tr>
                        <th style="width: 40px;"></th>
                        <th data-column="name">Product <i class="fas fa-sort"></i></th>
                        <th data-column="unique_id">ID <i class="fas fa-sort"></i></th>
                        <th data-column="form">Form <i class="fas fa-sort"></i></th>
                        <th data-column="expiry_date">Expiry <i class="fas fa-sort"></i></th>
                        <th data-column="location">Location <i class="fas fa-sort"></i></th>
                        <th data-column="quantity">Quantity <i class="fas fa-sort"></i></th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody id="inventoryTableBody">
                    <!-- Table data loaded dynamically via fetch_items.php -->
                </tbody>
            </table>
        </div>

        <div class="pagination-bar" id="paginationBar">
            <div class="pagination-info" id="paginationInfo">0–0 of 0</div>
            <div class="pagination-controls" id="paginationControls"></div>
        </div>
    </div>

    <!-- Modal for adding a new item -->
    <div class="modal" id="addItemModal">
        <div class="modal-content">
            <div class="modal-header">Add New Item</div>
            <div class="modal-body">
                <label for="product">Product</label>
                <input type="text" id="product" placeholder="Enter product name">
                <label for="productId">ID</label>
                <input type="text" id="productId" placeholder="Enter product ID">
                <label for="form">Form</label>
                <input type="text" id="form" placeholder="Enter form (e.g., 50 mg Tablet)">
                <label for="expiry">Expiry</label>
                <input type="date" id="expiry">
                <label for="location">Location</label>
                <input type="text" id="location" placeholder="Enter location">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" step="any" min="0" placeholder="Enter quantity">
                <label for="remarks">Remarks</label>
                <input type="text" id="remarks" placeholder="Enter remarks">
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" id="cancelAdd">Cancel</button>
                <button class="btn-save" id="saveAdd">Save</button>
            </div>
        </div>
    </div>

    <!-- Modal for editing an item -->
    <div class="modal-edit" id="editItemModal">
        <div class="modal-edit-content">
            <div class="modal-edit-header">Edit Item</div>
            <div class="modal-edit-body">
                <input type="hidden" id="editId">
                <label for="editProduct">Product</label>
                <input type="text" id="editProduct" placeholder="Enter product name">
                <label for="editProductId">ID</label>
                <input type="text" id="editProductId" placeholder="Enter product ID">
                <label for="editForm">Form</label>
                <input type="text" id="editForm" placeholder="Enter form (e.g., 50 mg Tablet)">
                <label for="editExpiry">Expiry</label>
                <input type="date" id="editExpiry">
                <label for="editLocation">Location</label>
                <input type="text" id="editLocation" placeholder="Enter location">
                <label for="editQuantity">Quantity</label>
                <input type="number" id="editQuantity" step="any" min="0" placeholder="Enter quantity">
                <label for="editRemarks">Remarks</label>
                <input type="text" id="editRemarks" placeholder="Enter remarks">
            </div>
            <div class="modal-edit-footer">
                <button class="btn-cancel-edit" id="cancelEdit">Cancel</button>
                <button class="btn-save-edit" id="saveEdit">Save</button>
            </div>
        </div>
    </div>

    <!-- Modal for deleting an item -->
    <div class="modal-delete" id="deleteItemModal">
        <div class="modal-delete-content">
            <div class="modal-delete-header">Delete Selected Items</div>
            <div class="modal-delete-body">
                <p id="deleteItemsList">Are you sure you want to delete the following items?</p>
            </div>
            <div class="modal-delete-footer">
                <button class="btn-cancel-delete" id="cancelDelete">Cancel</button>
                <button class="btn-confirm-delete" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>

    <!-- Modal for viewing item activity logs -->
    <div class="modal" id="itemLogModal">
        <div class="modal-content" style="width: 550px; max-width: 95%;">
            <div class="modal-header" id="logModalTitle">ITEM LOG</div>
            <div class="modal-body" id="logModalBody" style="max-height: 320px; overflow-y: auto; font-family: monospace; font-size: 13px; background: #f8f9fa; padding: 12px; border-radius: 5px; border: 1px solid #ddd;">
                Loading logs...
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" id="closeLogModal">Close</button>
            </div>
        </div>
    </div>

    <!-- Modal for selecting Print / PDF Report options -->
    <div class="modal" id="printOptionsModal">
        <div class="modal-content" style="width: 390px; max-width: 92%;">
            <div class="modal-header">Select Report Filters</div>
            <div class="modal-body" style="padding: 10px 0; font-size: 15px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" id="chkPrintLowStock" checked style="width: 18px; height: 18px;">
                    <span>Low stock (Quantity < 10)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" id="chkPrintNearExpiry" style="width: 18px; height: 18px;">
                    <span>Near expiry (Within 7 days / expired)</span>
                </label>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" id="cancelPrintBtn">CANCEL</button>
                <button class="btn-save" id="confirmPrintBtn">PRINT</button>
            </div>
        </div>
    </div>

    <script>
        let currentPage = 1;
        let totalPages = 1;
        let currentSortColumn = 'name';
        let currentSortOrder = 'asc';
        let currentSearchTerm = '';

        document.addEventListener('DOMContentLoaded', function() {
            loadInventoryData(1);
            
            document.getElementById('sortBtn').addEventListener('click', toggleSortDropdown);
            document.getElementById('addBtn').addEventListener('click', showAddModal);
            document.getElementById('editBtn').addEventListener('click', showEditModal);
            document.getElementById('printBtn').addEventListener('click', function() {
                document.getElementById('printOptionsModal').style.display = 'flex';
            });
            document.getElementById('deleteBtn').addEventListener('click', showDeleteModal);
            document.getElementById('exitBtn').addEventListener('click', exitApplication);
            
            document.getElementById('cancelAdd').addEventListener('click', hideAddModal);
            document.getElementById('saveAdd').addEventListener('click', saveNewItem);
            document.getElementById('cancelEdit').addEventListener('click', hideEditModal);
            document.getElementById('saveEdit').addEventListener('click', saveEditedItem);
            document.getElementById('cancelDelete').addEventListener('click', hideDeleteModal);
            document.getElementById('confirmDelete').addEventListener('click', deleteSelectedItems);
            document.getElementById('closeLogModal').addEventListener('click', function() {
                document.getElementById('itemLogModal').style.display = 'none';
            });

            document.getElementById('cancelPrintBtn').addEventListener('click', function() {
                document.getElementById('printOptionsModal').style.display = 'none';
            });

            document.getElementById('confirmPrintBtn').addEventListener('click', function() {
                const lowStock = document.getElementById('chkPrintLowStock').checked;
                const nearExpiry = document.getElementById('chkPrintNearExpiry').checked;

                if (!lowStock && !nearExpiry) {
                    alert('Please select at least one report option.');
                    return;
                }

                document.getElementById('printOptionsModal').style.display = 'none';
                const params = new URLSearchParams({
                    low_stock: lowStock ? '1' : '0',
                    near_expiry: nearExpiry ? '1' : '0'
                });
                window.open(`print_report.php?${params.toString()}`, '_blank');
            });
            
            document.getElementById('searchInput').addEventListener('input', searchItems);
            
            document.querySelectorAll('#sortDropdown a').forEach(option => {
                option.addEventListener('click', function(e) {
                    e.preventDefault();
                    const column = this.getAttribute('data-column');
                    const order = this.getAttribute('data-order');
                    sortTable(column, order);
                    document.getElementById('sortDropdown').classList.remove('show');
                });
            });
            
            document.querySelectorAll('.inventory-table th[data-column]').forEach(header => {
                header.addEventListener('click', function() {
                    const column = this.getAttribute('data-column');
                    const currentOrder = this.getAttribute('data-order') || 'asc';
                    const newOrder = currentOrder === 'asc' ? 'desc' : 'asc';
                    
                    document.querySelectorAll('.inventory-table th[data-column]').forEach(h => {
                        h.setAttribute('data-order', '');
                        h.querySelector('i').className = 'fas fa-sort';
                    });
                    
                    this.setAttribute('data-order', newOrder);
                    this.querySelector('i').className = newOrder === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down';
                    
                    sortTable(column, newOrder);
                });
            });
            
            window.addEventListener('click', function(event) {
                if (!event.target.matches('.btn-sort') && !event.target.matches('.fa-sort')) {
                    const dropdown = document.getElementById('sortDropdown');
                    if (dropdown.classList.contains('show')) {
                        dropdown.classList.remove('show');
                    }
                }
            });
        });
        
        function loadInventoryData(page = 1) {
            currentPage = page;
            const url = `fetch_items.php?page=${encodeURIComponent(currentPage)}&sort=${encodeURIComponent(currentSortColumn)}&order=${encodeURIComponent(currentSortOrder)}&searchTerm=${encodeURIComponent(currentSearchTerm)}`;

            const xhr = new XMLHttpRequest();
            xhr.open('GET', url, true);
            
            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        document.getElementById('inventoryTableBody').innerHTML = data.html;
                        currentPage = data.currentPage;
                        totalPages = data.totalPages;

                        attachCheckboxListeners();
                        highlightAlertRows();
                        renderPagination(data.totalItems, data.currentPage, data.totalPages, data.limit);
                    } catch (e) {
                        document.getElementById('inventoryTableBody').innerHTML = xhr.responseText;
                        attachCheckboxListeners();
                        highlightAlertRows();
                    }
                } else {
                    alert('Error loading inventory data.');
                }
            };
            
            xhr.onerror = function() {
                alert('Error loading inventory data. Please check your connection.');
            };
            
            xhr.send();
        }

        function renderPagination(totalItems, page, pages, limit) {
            const infoEl = document.getElementById('paginationInfo');
            const controlsEl = document.getElementById('paginationControls');

            if (totalItems === 0) {
                infoEl.textContent = '0–0 of 0';
                controlsEl.innerHTML = '';
                return;
            }

            const start = (page - 1) * limit + 1;
            const end = Math.min(page * limit, totalItems);
            infoEl.textContent = `${start.toLocaleString()}–${end.toLocaleString()} of ${totalItems.toLocaleString()}`;

            let html = `<button class="page-btn" id="prevPageBtn" ${page <= 1 ? 'disabled' : ''} title="Previous page"><i class="fas fa-chevron-left"></i></button>`;

            const pageNumbers = new Set([1, pages]);
            for (let i = Math.max(1, page - 2); i <= Math.min(pages, page + 2); i++) {
                pageNumbers.add(i);
            }
            const sortedPages = Array.from(pageNumbers).sort((a, b) => a - b);

            let lastPage = 0;
            sortedPages.forEach(p => {
                if (lastPage && p - lastPage > 1) {
                    html += `<span class="page-ellipsis">...</span>`;
                }
                html += `<button class="page-btn ${p === page ? 'active' : ''}" data-page="${p}">${p}</button>`;
                lastPage = p;
            });

            html += `<button class="page-btn" id="nextPageBtn" ${page >= pages ? 'disabled' : ''} title="Next page"><i class="fas fa-chevron-right"></i></button>`;

            html += `
                <div class="page-jump">
                    <span>Go to:</span>
                    <input type="number" id="pageJumpInput" min="1" max="${pages}" placeholder="${page}">
                </div>
            `;

            controlsEl.innerHTML = html;

            document.getElementById('prevPageBtn').addEventListener('click', () => {
                if (currentPage > 1) loadInventoryData(currentPage - 1);
            });

            document.getElementById('nextPageBtn').addEventListener('click', () => {
                if (currentPage < totalPages) loadInventoryData(currentPage + 1);
            });

            controlsEl.querySelectorAll('.page-btn[data-page]').forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetPage = parseInt(this.getAttribute('data-page'), 10);
                    if (targetPage !== currentPage) {
                        loadInventoryData(targetPage);
                    }
                });
            });

            const jumpInput = document.getElementById('pageJumpInput');
            jumpInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    let targetPage = parseInt(this.value, 10);
                    if (!Number.isNaN(targetPage)) {
                        targetPage = Math.max(1, Math.min(totalPages, targetPage));
                        loadInventoryData(targetPage);
                    }
                }
            });
        }
        
        function toggleSortDropdown() {
            document.getElementById('sortDropdown').classList.toggle('show');
        }
        
        function showAddModal() {
            document.getElementById('addItemModal').style.display = 'flex';
            document.querySelectorAll('#addItemModal input').forEach(input => {
                input.value = '';
            });
        }
        
        function hideAddModal() {
            document.getElementById('addItemModal').style.display = 'none';
        }
        
        function saveNewItem() {
            const product = document.getElementById('product').value;
            const productId = document.getElementById('productId').value;
            const form = document.getElementById('form').value;
            const expiry = document.getElementById('expiry').value;
            const location = document.getElementById('location').value;
            const quantity = document.getElementById('quantity').value;
            const remarks = document.getElementById('remarks').value;
            
            if (!product || !productId || !form || !expiry || !location || !quantity) {
                alert('Please fill in all required fields.');
                return;
            }
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'add_item.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                if (xhr.status === 200) {
                    if (xhr.responseText.includes('Error')) {
                        alert(xhr.responseText);
                    } else {
                        if (xhr.responseText.includes('<script>alert')) {
                            const alertMatch = xhr.responseText.match(/<script>alert\('(.*?)'\);<\/script>/);
                            if (alertMatch && alertMatch[1]) {
                                alert(alertMatch[1]);
                            }
                        } else {
                            alert('Item added successfully!');
                        }
                        hideAddModal();
                        loadInventoryData(currentPage);
                    }
                } else {
                    alert('Error adding item.');
                }
            };
            
            xhr.onerror = function() {
                alert('Error adding item. Please check your connection.');
            };
            
            xhr.send(`product=${encodeURIComponent(product)}&productId=${encodeURIComponent(productId)}&form=${encodeURIComponent(form)}&expiry=${encodeURIComponent(expiry)}&location=${encodeURIComponent(location)}&quantity=${encodeURIComponent(quantity)}&remarks=${encodeURIComponent(remarks)}`);
        }
        
        function showEditModal() {
            const selectedRows = document.querySelectorAll('tr.selected');
            
            if (selectedRows.length !== 1) {
                alert('Please select exactly one item to edit.');
                return;
            }
            
            const row = selectedRows[0];
            const id = row.getAttribute('data-id');
            const product = row.cells[1].textContent.trim();
            const productId = row.cells[2].textContent.trim();
            const form = row.cells[3].textContent.trim();
            const expiry = formatDateForInput(row.cells[4].textContent.trim());
            const location = row.cells[5].textContent.trim();
            const quantity = row.cells[6].textContent.trim();
            const remarks = row.querySelector('.info-icon').getAttribute('data-remarks') || '';
            
            document.getElementById('editId').value = id;
            document.getElementById('editProduct').value = product;
            document.getElementById('editProductId').value = productId;
            document.getElementById('editForm').value = form;
            document.getElementById('editExpiry').value = expiry;
            document.getElementById('editLocation').value = location;
            document.getElementById('editQuantity').value = quantity;
            document.getElementById('editRemarks').value = remarks;
            
            document.getElementById('editItemModal').style.display = 'flex';
        }
        
        function hideEditModal() {
            document.getElementById('editItemModal').style.display = 'none';
        }
        
        function saveEditedItem() {
            const id = document.getElementById('editId').value;
            const product = document.getElementById('editProduct').value;
            const productId = document.getElementById('editProductId').value;
            const form = document.getElementById('editForm').value;
            const expiry = document.getElementById('editExpiry').value;
            const location = document.getElementById('editLocation').value;
            const quantity = document.getElementById('editQuantity').value;
            const remarks = document.getElementById('editRemarks').value;
            
            if (!product || !productId || !form || !expiry || !location || !quantity) {
                alert('Please fill in all required fields.');
                return;
            }
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'edit_item.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                if (xhr.status === 200) {
                    if (xhr.responseText.includes('Error')) {
                        alert(xhr.responseText);
                    } else {
                        hideEditModal();
                        loadInventoryData(currentPage);
                        alert('Item updated successfully!');
                    }
                } else {
                    alert('Error updating item.');
                }
            };
            
            xhr.onerror = function() {
                alert('Error updating item. Please check your connection.');
            };
            
            xhr.send(`id=${encodeURIComponent(id)}&product=${encodeURIComponent(product)}&productId=${encodeURIComponent(productId)}&form=${encodeURIComponent(form)}&expiry=${encodeURIComponent(expiry)}&location=${encodeURIComponent(location)}&quantity=${encodeURIComponent(quantity)}&remarks=${encodeURIComponent(remarks)}`);
        }
        
        // Highlight both Low Stock (<10) and Near Expiry (<=7 days / past-due) rows
        function highlightAlertRows() {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const sevenDaysFromNow = new Date(today);
            sevenDaysFromNow.setDate(today.getDate() + 7);

            document.querySelectorAll('#inventoryTableBody tr').forEach(row => {
                const expiryCell = row.cells[4];
                const qtyCell = row.cells[6];
                if (!expiryCell || !qtyCell) return;

                const qty = parseFloat(qtyCell.textContent.trim());
                const expiryText = expiryCell.textContent.trim();
                const expiryDate = expiryText ? new Date(expiryText) : null;

                const isLowStock = !Number.isNaN(qty) && qty < 10;
                const isNearExpiry = expiryDate && !Number.isNaN(expiryDate.getTime()) && expiryDate <= sevenDaysFromNow;
                const isExpired = expiryDate && !Number.isNaN(expiryDate.getTime()) && expiryDate < today;

                if (isLowStock) {
                    row.classList.add('low-stock');
                    if (!qtyCell.querySelector('.low-stock-icon')) {
                        qtyCell.innerHTML = `<i class="fas fa-exclamation-triangle low-stock-icon" title="Low Stock"></i> ${qtyCell.textContent.trim()}`;
                    }
                } else {
                    row.classList.remove('low-stock');
                    const existingIcon = qtyCell.querySelector('.low-stock-icon');
                    if (existingIcon) existingIcon.remove();
                }

                if (isNearExpiry) {
                    row.classList.add('near-expiry');
                    if (!expiryCell.querySelector('.expiry-badge')) {
                        expiryCell.innerHTML = `<span class="expiry-badge ${isExpired ? 'expired-badge' : ''}"><i class="fas fa-clock"></i> ${expiryText}</span>`;
                    }
                } else {
                    row.classList.remove('near-expiry');
                }
            });
        }

        function showDeleteModal() {
            const selectedRows = document.querySelectorAll('tr.selected');
            
            if (selectedRows.length === 0) {
                alert('Please select at least one item to delete.');
                return;
            }
            
            const deleteItemsList = document.getElementById('deleteItemsList');
            deleteItemsList.innerHTML = 'Are you sure you want to delete the following items?<ul>';
            
            selectedRows.forEach(row => {
                const productName = row.cells[1].textContent;
                const productId = row.cells[2].textContent;
                deleteItemsList.innerHTML += `<li>${productName} (${productId})</li>`;
            });
            
            deleteItemsList.innerHTML += '</ul>';
            document.getElementById('deleteItemModal').style.display = 'flex';
        }
        
        function hideDeleteModal() {
            document.getElementById('deleteItemModal').style.display = 'none';
        }
        
        function deleteSelectedItems() {
            const selectedRows = document.querySelectorAll('tr.selected');
            let deletedCount = 0;
            let totalCount = selectedRows.length;
            
            selectedRows.forEach(row => {
                const productId = row.cells[2].textContent.trim();
                
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'delete_item.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                
                xhr.onload = function() {
                    if (xhr.status === 200) {
                        deletedCount++;
                        
                        if (deletedCount === totalCount) {
                            hideDeleteModal();
                            loadInventoryData(currentPage);
                            alert('Selected items deleted successfully!');
                        }
                    } else {
                        alert('Error deleting item.');
                    }
                };
                
                xhr.onerror = function() {
                    alert('Error deleting item. Please check your connection.');
                };
                
                xhr.send(`productId=${encodeURIComponent(productId)}`);
            });
        }
        
        function searchItems() {
            currentSearchTerm = document.getElementById('searchInput').value.trim();
            loadInventoryData(1);
        }
        
        function sortTable(column, order) {
            currentSortColumn = column;
            currentSortOrder = order;
            loadInventoryData(1);
            
            document.querySelectorAll('.inventory-table th[data-column]').forEach(header => {
                const headerColumn = header.getAttribute('data-column');
                if (headerColumn === column) {
                    header.setAttribute('data-order', order);
                    header.querySelector('i').className = order === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down';
                } else {
                    header.setAttribute('data-order', '');
                    header.querySelector('i').className = 'fas fa-sort';
                }
            });
        }
        
        function attachCheckboxListeners() {
            document.querySelectorAll('.inventory-table tbody tr').forEach(row => {
                const checkbox = row.querySelector('.checkbox');
                if (checkbox) {
                    checkbox.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });

                    checkbox.addEventListener('change', function() {
                        if (this.checked) {
                            row.classList.add('selected');
                        } else {
                            row.classList.remove('selected');
                        }
                    });
                }

                row.addEventListener('click', function() {
                    const medicineId = this.getAttribute('data-id');
                    const productName = this.cells[1] ? this.cells[1].textContent.trim() : '';
                    if (medicineId) {
                        showItemLogs(medicineId, productName);
                    }
                });
            });
            
            document.querySelectorAll('.info-icon').forEach(icon => {
                icon.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const remarks = this.getAttribute('data-remarks') || 'No additional information available.';
                    alert(remarks);
                });
            });
        }

        function showItemLogs(medicineId, productName) {
            document.getElementById('logModalTitle').textContent = productName.toUpperCase();
            document.getElementById('logModalBody').innerHTML = 'Loading logs...';
            document.getElementById('itemLogModal').style.display = 'flex';

            const xhr = new XMLHttpRequest();
            xhr.open('GET', `fetch_logs.php?id=${encodeURIComponent(medicineId)}`, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    document.getElementById('logModalBody').innerHTML = xhr.responseText;
                } else {
                    document.getElementById('logModalBody').innerHTML = 'Error loading logs.';
                }
            };
            xhr.onerror = function() {
                document.getElementById('logModalBody').innerHTML = 'Error loading logs. Please check your connection.';
            };
            xhr.send();
        }
        
        function formatDateForInput(dateString) {
            if (!dateString) return '';
            
            const parts = dateString.split('/');
            if (parts.length !== 3) return dateString;
            
            return `${parts[2]}-${parts[0].padStart(2, '0')}-${parts[1].padStart(2, '0')}`;
        }
        
        function exitApplication() {
            if (confirm('Are you sure you want to exit?')) {
                window.location.href = 'login.html';
            }
        }
    </script>
</body>
</html>