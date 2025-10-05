// Tab navigation
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const navItems = document.querySelectorAll('.nav-item');
    const tabContent = document.getElementById('tab-content');
    
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all items
            navItems.forEach(nav => nav.classList.remove('active', 'bg-blue-50', 'text-blue-700'));
            navItems.forEach(nav => nav.classList.add('text-gray-700', 'hover:bg-gray-100'));
            
            // Add active class to clicked item
            this.classList.remove('text-gray-700', 'hover:bg-gray-100');
            this.classList.add('active', 'bg-blue-50', 'text-blue-700');
            
            const tabName = this.getAttribute('data-tab');
            loadTabContent(tabName);
        });
    });
    
    // Load default tab
    loadTabContent('dashboard');
});

function loadTabContent(tabName) {
    const tabContent = document.getElementById('tab-content');
    
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Show selected tab content if it exists, otherwise load via AJAX
    const existingTab = document.getElementById(tabName);
    if (existingTab) {
        existingTab.classList.add('active');
    } else {
        fetch(`ajax/${tabName}.php`)
            .then(response => response.text())
            .then(data => {
                tabContent.innerHTML = data;
                initializeTabScripts(tabName);
            })
            .catch(error => {
                tabContent.innerHTML = '<div class="bg-white rounded-lg shadow-md p-6">Error loading content</div>';
            });
    }
}

function initializeTabScripts(tabName) {
    switch (tabName) {
        case 'manage_users':
            initializeUsersTab();
            break;

        case 'manage_stocks': // corrected spelling
            initializeProductsTab();
            break;

        case 'minimarket':
        case 'restaurant':
            initializeStocksTab(tabName);
            break;

        case 'finished':
            initializeFinishedTab();
            break;

        case 'dashboard':
            initializeDashboardTab();
            break;

        default:
            console.warn("Unknown tab:", tabName);
            break;
    }

}

// Users Management
function initializeUsersTab() {
    loadUsers();
    
    document.getElementById('addUserForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        addUser();
    });
}

function loadUsers() {
    fetch('ajax/manage_users.php?action=get_users')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('dashboard');
            tbody.innerHTML = '';
            
            data.users.forEach(user => {
                const row = document.createElement('tr');
                row.className = 'border-b';
                row.innerHTML = `
                    <td class="px-4 py-3">${user.username}</td>
                    <td class="px-4 py-3">${user.full_name}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs ${user.role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800'}">
                            ${user.role}
                        </span>
                    </td>
                    <td class="px-4 py-3">${user.created_at}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs ${user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                            ${user.is_active ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <button onclick="toggleUserStatus(${user.id}, ${!user.is_active})" 
                                class="px-3 py-1 text-sm ${user.is_active ? 'bg-red-100 text-red-600 hover:bg-red-200' : 'bg-green-100 text-green-600 hover:bg-green-200'} rounded-md">
                            ${user.is_active ? 'Deactivate' : 'Activate'}
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        });
}

function addUser() {
    const formData = new FormData(document.getElementById('addUserForm'));
    
    fetch('ajax/manage_users.php?action=add_user', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('User added successfully!');
            document.getElementById('addUserForm').reset();
            loadUsers();
        } else {
            alert('Error: ' + data.message);
        }
    });
}

function toggleUserStatus(userId, newStatus) {
    const formData = new FormData();
    formData.append('user_id', userId);
    formData.append('is_active', newStatus);
    
    fetch('ajax/manage_users.php?action=toggle_user', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadUsers();
        } else {
            alert('Error: ' + data.message);
        }
    });
}

// Stocks Management
function initializeStocksTab(type) {
    loadStocks(type);
}

function loadStocks(type) {
    fetch(`ajax/manage_stocks.php?action=get_stocks&type=${type}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('stocksTableBody');
            tbody.innerHTML = '';
            
            data.products.forEach(product => {
                const isLowStock = product.current_stock <= product.min_stock;
                const stockClass = isLowStock ? 'text-red-600 font-semibold' : 'text-gray-800';
                
                const row = document.createElement('tr');
                row.className = 'border-b';
                row.innerHTML = `
                    <td class="px-4 py-3">${product.name}</td>
                    <td class="px-4 py-3">${product.category_name}</td>
                    <td class="px-4 py-3 ${stockClass}">
                        ${product.current_stock} ${product.unit}
                        ${isLowStock ? '<i class="fas fa-exclamation-circle ml-1 text-red-500"></i>' : ''}
                    </td>
                    <td class="px-4 py-3">${product.min_stock} ${product.unit}</td>
                    <td class="px-4 py-3">
                        <button onclick="showAdjustStockModal(${product.id}, '${product.name}', 'finished')" 
                                class="px-3 py-1 bg-red-100 text-red-600 hover:bg-red-200 rounded-md text-sm mr-2">
                            <i class="fas fa-times mr-1"></i>Mark Finished
                        </button>
                        <button onclick="showAdjustStockModal(${product.id}, '${product.name}', 'restock')" 
                                class="px-3 py-1 bg-green-100 text-green-600 hover:bg-green-200 rounded-md text-sm">
                            <i class="fas fa-plus mr-1"></i>Restock
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        });
}

function showAdjustStockModal(productId, productName, type) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    modal.innerHTML = `
        <div class="bg-white rounded-lg p-6 w-96">
            <h3 class="text-lg font-semibold mb-4">
                ${type === 'finished' ? 'Mark as Finished' : 'Restock'} - ${productName}
            </h3>
            <form id="adjustStockForm">
                <input type="hidden" name="product_id" value="${productId}">
                <input type="hidden" name="type" value="${type}">
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        ${type === 'finished' ? 'Finished Quantity' : 'Restock Quantity'}
                    </label>
                    <input type="number" name="quantity" step="0.01" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Reason</label>
                    <textarea name="reason" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              rows="3"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" 
                            class="px-4 py-2 text-gray-600 hover:text-gray-800">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        ${type === 'finished' ? 'Mark Finished' : 'Add Stock'}
                    </button>
                </div>
            </form>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    document.getElementById('adjustStockForm').addEventListener('submit', function(e) {
        e.preventDefault();
        adjustStock();
    });
    
    window.closeModal = function() {
        document.body.removeChild(modal);
    };
}

function adjustStock() {
    const formData = new FormData(document.getElementById('adjustStockForm'));
    
    fetch('../../ajax/manage_stocks.php?action=adjust_stock', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Stock updated successfully!');
            closeModal();
            // Reload current tab
            const activeTab = document.querySelector('.nav-item.active').getAttribute('data-tab');
            loadTabContent(activeTab);
        } else {
            alert('Error: ' + data.message);
        }
    });
}