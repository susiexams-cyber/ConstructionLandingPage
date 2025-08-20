<?php
/**
 * Admin Inquiries Management
 * View, filter, search, and manage customer inquiries
 */

require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/InquiryController.php';

$authController = new AuthController();
$inquiryController = new InquiryController();

// Require authentication
$authController->requireAuth();

// Get current user
$currentUser = $authController->getCurrentUser();

// Handle filters and pagination
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$filters = [
    'search' => $_GET['search'] ?? '',
    'service' => $_GET['service'] ?? '',
    'start_date' => $_GET['start_date'] ?? '',
    'end_date' => $_GET['end_date'] ?? ''
];

// Get inquiries with filters
$result = $inquiryController->getInquiries($page, $limit, $filters);
$inquiries = $result['inquiries'] ?? [];
$pagination = $result['pagination'] ?? [];

// Get flash messages
$flashMessage = $authController->getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries - Bloom Constructions Admin</title>
    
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
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="flex items-center space-x-2">
                        <i class="fas fa-hammer text-blue-600 text-2xl"></i>
                        <h1 class="text-xl font-bold text-gray-800">Bloom Constructions Admin</h1>
                    </a>
                    <span class="text-gray-400">|</span>
                    <span class="text-gray-600">Inquiries</span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                    </a>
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
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Customer Inquiries</h2>
            <p class="text-gray-600">Manage and respond to customer inquiries</p>
        </div>
        
        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <form method="GET" class="grid md:grid-cols-4 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($filters['search']); ?>" 
                           placeholder="Name, email, phone..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="service" class="block text-sm font-medium text-gray-700 mb-2">Service</label>
                    <select id="service" name="service" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Services</option>
                        <option value="Residential Construction" <?php echo $filters['service'] === 'Residential Construction' ? 'selected' : ''; ?>>Residential Construction</option>
                        <option value="Commercial Construction" <?php echo $filters['service'] === 'Commercial Construction' ? 'selected' : ''; ?>>Commercial Construction</option>
                        <option value="Renovation" <?php echo $filters['service'] === 'Renovation' ? 'selected' : ''; ?>>Renovation</option>
                        <option value="Interiors" <?php echo $filters['service'] === 'Interiors' ? 'selected' : ''; ?>>Interior Design</option>
                        <option value="Project Management" <?php echo $filters['service'] === 'Project Management' ? 'selected' : ''; ?>>Project Management</option>
                    </select>
                </div>
                
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">From Date</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($filters['start_date']); ?>" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">To Date</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($filters['end_date']); ?>" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div class="md:col-span-4 flex space-x-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                    <a href="inquiries.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">
                        <i class="fas fa-times mr-2"></i>Clear
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Inquiries Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800">
                        Inquiries 
                        <?php if ($pagination['total_count'] > 0): ?>
                            <span class="text-sm font-normal text-gray-600">
                                (<?php echo $pagination['total_count']; ?> total)
                            </span>
                        <?php endif; ?>
                    </h3>
                </div>
            </div>
            
            <?php if (!empty($inquiries)): ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($inquiries as $inquiry): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div>
                                            <div class="font-semibold text-gray-800">
                                                <?php echo htmlspecialchars($inquiry['name']); ?>
                                            </div>
                                            <div class="text-sm text-gray-600">
                                                <?php echo htmlspecialchars($inquiry['email']); ?>
                                            </div>
                                            <div class="text-sm text-gray-600">
                                                <?php echo htmlspecialchars($inquiry['phone']); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            <?php 
                                            switch($inquiry['service_required']) {
                                                case 'Residential Construction': echo 'bg-blue-100 text-blue-800'; break;
                                                case 'Commercial Construction': echo 'bg-green-100 text-green-800'; break;
                                                case 'Renovation': echo 'bg-yellow-100 text-yellow-800'; break;
                                                case 'Interiors': echo 'bg-purple-100 text-purple-800'; break;
                                                case 'Project Management': echo 'bg-gray-100 text-gray-800'; break;
                                                default: echo 'bg-gray-100 text-gray-800';
                                            }
                                            ?>">
                                            <?php echo htmlspecialchars($inquiry['service_required']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-800 max-w-xs truncate" title="<?php echo htmlspecialchars($inquiry['message']); ?>">
                                            <?php echo htmlspecialchars(substr($inquiry['message'], 0, 100)); ?>
                                            <?php if (strlen($inquiry['message']) > 100): ?>...<?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?php echo date('M j, Y', strtotime($inquiry['created_at'])); ?>
                                        <br>
                                        <?php echo date('g:i A', strtotime($inquiry['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            <a href="view.php?id=<?php echo $inquiry['id']; ?>" 
                                               class="text-blue-600 hover:text-blue-800" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="mailto:<?php echo htmlspecialchars($inquiry['email']); ?>" 
                                               class="text-green-600 hover:text-green-800" title="Send Email">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                            <a href="tel:<?php echo htmlspecialchars($inquiry['phone']); ?>" 
                                               class="text-yellow-600 hover:text-yellow-800" title="Call">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                            <button onclick="deleteInquiry(<?php echo $inquiry['id']; ?>)" 
                                                    class="text-red-600 hover:text-red-800" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                    <div class="px-6 py-4 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                Showing <?php echo (($pagination['current_page'] - 1) * $pagination['limit']) + 1; ?> 
                                to <?php echo min($pagination['current_page'] * $pagination['limit'], $pagination['total_count']); ?> 
                                of <?php echo $pagination['total_count']; ?> results
                            </div>
                            <div class="flex space-x-2">
                                <?php if ($pagination['current_page'] > 1): ?>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] - 1])); ?>" 
                                       class="px-3 py-2 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                        Previous
                                    </a>
                                <?php endif; ?>
                                
                                <?php for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++): ?>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                                       class="px-3 py-2 text-sm <?php echo $i === $pagination['current_page'] ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> rounded">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>
                                
                                <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] + 1])); ?>" 
                                       class="px-3 py-2 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                        Next
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="p-12 text-center">
                    <i class="fas fa-inbox text-gray-400 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No inquiries found</h3>
                    <p class="text-gray-500">
                        <?php if (array_filter($filters)): ?>
                            Try adjusting your filters or search terms.
                        <?php else: ?>
                            Customer inquiries will appear here when they submit the contact form.
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function deleteInquiry(id) {
            if (confirm('Are you sure you want to delete this inquiry? This action cannot be undone.')) {
                window.location.href = 'delete.php?id=' + id + '&<?php echo CSRF::getTokenName(); ?>=<?php echo CSRF::getToken(); ?>';
            }
        }
    </script>
</body>
</html>
