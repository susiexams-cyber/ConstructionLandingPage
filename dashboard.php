<?php
/**
 * Admin Dashboard
 * Main admin panel with statistics and overview
 */

require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/InquiryController.php';

$authController = new AuthController();
$inquiryController = new InquiryController();

// Require authentication
$authController->requireAuth();

// Get current user
$currentUser = $authController->getCurrentUser();

// Get dashboard statistics
$stats = $inquiryController->getDashboardStats();

// Get flash messages
$flashMessage = $authController->getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bloom Constructions Admin</title>
    
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-hammer text-blue-600 text-2xl"></i>
                    <h1 class="text-xl font-bold text-gray-800">Bloom Constructions Admin</h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Welcome, <?php echo htmlspecialchars($currentUser['username']); ?></span>
                    <a href="../public/" target="_blank" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-external-link-alt mr-1"></i>View Website
                    </a>
                    <a href="logout.php" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Flash Messages -->
        <?php if ($flashMessage): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $flashMessage['type'] === 'error' ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-green-100 text-green-700 border border-green-200'; ?>">
                <div class="flex items-center">
                    <i class="fas <?php echo $flashMessage['type'] === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'; ?> mr-2"></i>
                    <?php echo htmlspecialchars($flashMessage['message']); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Dashboard</h2>
            <p class="text-gray-600">Overview of your construction business inquiries and statistics</p>
        </div>
        
        <!-- Statistics Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-envelope text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['total_inquiries'] ?? 0; ?></h3>
                        <p class="text-gray-600">Total Inquiries</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-calendar-week text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $stats['this_week_inquiries'] ?? 0; ?></h3>
                        <p class="text-gray-600">This Week</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-chart-line text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <?php echo count($stats['service_stats'] ?? []); ?>
                        </h3>
                        <p class="text-gray-600">Services Requested</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-clock text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <?php echo date('H:i'); ?>
                        </h3>
                        <p class="text-gray-600">Current Time</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Recent Inquiries -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-xl font-bold text-gray-800">Recent Inquiries</h3>
                        <a href="inquiries.php" class="text-blue-600 hover:text-blue-800 text-sm">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <?php if (!empty($stats['latest_inquiries'])): ?>
                        <div class="space-y-4">
                            <?php foreach ($stats['latest_inquiries'] as $inquiry): ?>
                                <div class="border-l-4 border-blue-500 pl-4 py-2">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-semibold text-gray-800">
                                                <?php echo htmlspecialchars($inquiry['name']); ?>
                                            </h4>
                                            <p class="text-sm text-gray-600">
                                                <?php echo htmlspecialchars($inquiry['service_required']); ?>
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <?php echo htmlspecialchars($inquiry['email']); ?> | 
                                                <?php echo htmlspecialchars($inquiry['phone']); ?>
                                            </p>
                                        </div>
                                        <span class="text-xs text-gray-500">
                                            <?php echo date('M j, Y', strtotime($inquiry['created_at'])); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-gray-400 text-4xl mb-4"></i>
                            <p class="text-gray-500">No inquiries yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Service Statistics -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-800">Popular Services</h3>
                </div>
                <div class="p-6">
                    <?php if (!empty($stats['service_stats'])): ?>
                        <div class="space-y-4">
                            <?php foreach ($stats['service_stats'] as $service): ?>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700"><?php echo htmlspecialchars($service['service_required']); ?></span>
                                    <div class="flex items-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo min(100, ($service['count'] / max(1, $stats['total_inquiries'])) * 100); ?>%"></div>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-800"><?php echo $service['count']; ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="fas fa-chart-bar text-gray-400 text-4xl mb-4"></i>
                            <p class="text-gray-500">No service data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="mt-8 bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h3>
            <div class="grid md:grid-cols-3 gap-4">
                <a href="inquiries.php" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                    <i class="fas fa-list text-blue-600 text-xl mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">Manage Inquiries</h4>
                        <p class="text-sm text-gray-600">View and manage customer inquiries</p>
                    </div>
                </a>
                
                <a href="../public/" target="_blank" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition">
                    <i class="fas fa-globe text-green-600 text-xl mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">View Website</h4>
                        <p class="text-sm text-gray-600">Check the public website</p>
                    </div>
                </a>
                
                <a href="logout.php" class="flex items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition">
                    <i class="fas fa-sign-out-alt text-red-600 text-xl mr-3"></i>
                    <div>
                        <h4 class="font-semibold text-gray-800">Logout</h4>
                        <p class="text-sm text-gray-600">Sign out of admin panel</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
