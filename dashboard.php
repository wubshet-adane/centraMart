<?php
include_once 'includes/auth.php';
$auth = new Auth();

if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = new Database();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Stock Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-gray-900 text-gray-100 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <img src="assets/images/centra mart.png" alt="" width="80px">
                    <h1 class="text-xl font-semibold">Stock Management System</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-200 font-medium">
                        <i class="fas fa-user-circle text-blue-500 text-lg"></i>    
                        Welcome, <span class="text-green-500 font-semibold">
                            <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                        </span>
                    </span>
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                        <?php echo ucfirst($_SESSION['role']); ?>
                    </span>
                    <a href="logout.php" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="flex h-screen">
       <!-- Sidebar -->
<aside class="w-64 h-screen bg-gray-600 text-gray-200 flex flex-col shadow-lg">
    <!-- Logo / Brand -->
    <div class="p-6 text-2xl font-bold text-white border-b border-gray-700">
        Inventory System
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-2">
        <a href="#dashboard" class="nav-item flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 transition" data-tab="dashboard">
            <i class="fas fa-tachometer-alt mr-3 w-5 text-indigo-400"></i> Dashboard
        </a>

        <?php if ($auth->isAdmin()): ?>
        <a href="#users" class="nav-item flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 transition" data-tab="manage_users">
            <i class="fas fa-users mr-3 w-5 text-green-400"></i> Manage Users
        </a>
        <?php endif; ?>

        <a href="#products" class="nav-item flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 transition" data-tab="manage_stocks">
            <i class="fas fa-boxes mr-3 w-5 text-yellow-400"></i> Products
        </a>

        <a href="#minimarket" class="nav-item flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 transition" data-tab="minimarket">
            <i class="fas fa-store mr-3 w-5 text-blue-400"></i> Minimarket Stocks
        </a>

        <a href="#restaurant" class="nav-item flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 transition" data-tab="restaurant">
            <i class="fas fa-utensils mr-3 w-5 text-red-400"></i> Restaurant Stocks
        </a>

        <a href="#finished" class="nav-item flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 transition" data-tab="finished">
            <i class="fas fa-exclamation-triangle mr-3 w-5 text-pink-400"></i> Finished Stocks
        </a>

        <?php if ($auth->isAdmin()): ?>
        <a href="#reports" class="nav-item flex items-center px-4 py-2 rounded-lg hover:bg-gray-800 transition" data-tab="reports">
            <i class="fas fa-chart-bar mr-3 w-5 text-purple-400"></i> Reports
        </a>
        <?php endif; ?>
    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-700 text-sm text-gray-400">
        Logged in as <span class="text-white font-medium"><?= ucfirst($_SESSION['role']);?></span>
    </div>
</aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 overflow-y-auto">
            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab-content active">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <!-- Statistics Cards -->
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-lg">
                                <i class="fas fa-boxes text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-gray-500">Total Products</h3>
                                <p class="text-2xl font-semibold text-gray-800">
                                    <?php
                                    $result = $db->conn->query("SELECT COUNT(*) as total FROM products");
                                    echo $result->fetch_assoc()['total'];
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-lg">
                                <i class="fas fa-store text-green-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-gray-500">Minimarket Items</h3>
                                <p class="text-2xl font-semibold text-gray-800">
                                    <?php
                                    $result = $db->conn->query("SELECT COUNT(*) as total FROM products WHERE type='minimarket'");
                                    echo $result->fetch_assoc()['total'];
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <div class="p-3 bg-orange-100 rounded-lg">
                                <i class="fas fa-utensils text-orange-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-gray-500">Restaurant Items</h3>
                                <p class="text-2xl font-semibold text-gray-800">
                                    <?php
                                    $result = $db->conn->query("SELECT COUNT(*) as total FROM products WHERE type='restaurant'");
                                    echo $result->fetch_assoc()['total'];
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="flex items-center">
                            <div class="p-3 bg-red-100 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-gray-500">Low Stock Alerts</h3>
                                <p class="text-2xl font-semibold text-gray-800">
                                    <?php
                                    $result = $db->conn->query("SELECT COUNT(*) as total FROM products WHERE current_stock <= min_stock");
                                    echo $result->fetch_assoc()['total'];
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-lg font-semibold mb-4">Recent Stock Adjustments</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 text-left">Product</th>
                                    <th class="px-4 py-2 text-left">Type</th>
                                    <th class="px-4 py-2 text-left">Adjustment</th>
                                    <th class="px-4 py-2 text-left">Reason</th>
                                    <th class="px-4 py-2 text-left">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = $db->conn->query("
                                    SELECT sa.*, p.name as product_name, p.type, u.full_name 
                                    FROM stock_adjustments sa 
                                    JOIN products p ON sa.product_id = p.id 
                                    JOIN users u ON sa.adjusted_by = u.id 
                                    ORDER BY sa.created_at DESC 
                                    LIMIT 10
                                ");
                                
                                while ($row = $result->fetch_assoc()): 
                                    $adjustmentClass = $row['adjustment'] < 0 ? 'text-red-600' : 'text-green-600';
                                    $adjustmentIcon = $row['adjustment'] < 0 ? 'fa-arrow-down' : 'fa-arrow-up';
                                ?>
                                <tr class="border-b">
                                    <td class="px-4 py-3"><?php echo $row['product_name']; ?></td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs <?php echo $row['type'] === 'minimarket' ? 'bg-blue-100 text-blue-800' : 'bg-orange-100 text-orange-800'; ?>">
                                            <?php echo ucfirst($row['type']); ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 <?php echo $adjustmentClass; ?>">
                                        <i class="fas <?php echo $adjustmentIcon; ?> mr-1"></i>
                                        <?php echo $row['adjustment']; ?>
                                    </td>
                                    <td class="px-4 py-3"><?php echo $row['reason']; ?></td>
                                    <td class="px-4 py-3"><?php echo date('M j, Y H:i', strtotime($row['created_at'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Other tabs will be loaded via AJAX -->
            <div id="tab-content"></div>
        </main>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>