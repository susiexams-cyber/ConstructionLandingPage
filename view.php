<?php
/**
 * Admin View Inquiry Details
 * View detailed information about a specific inquiry
 */

require_once dirname(__DIR__) . '/app/controllers/AuthController.php';
require_once dirname(__DIR__) . '/app/controllers/InquiryController.php';

$authController = new AuthController();
$inquiryController = new InquiryController();

// Require authentication
$authController->requireAuth();

// Get inquiry ID
$inquiryId = intval($_GET['id'] ?? 0);

if (!$inquiryId) {
    $authController->setFlashMessage('Invalid inquiry ID.', 'error');
    header('Location: inquiries.php');
    exit;
}

// Get inquiry details
$inquiry = $inquiryController->getInquiryById($inquiryId);

if (!$inquiry) {
    $authController->setFlashMessage('Inquiry not found.', 'error');
    header('Location: inquiries.php');
    exit;
}

// Get flash messages
$flashMessage = $authController->getFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Inquiry #<?php echo $inquiry['id']; ?> - Bloom Constructions Admin</title>
    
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
                    <a href="inquiries.php" class="text-gray-600 hover:text-blue-600">Inquiries</a>
                    <span class="text-gray-400">|</span>
                    <span class="text-gray-600">View #<?php echo $inquiry['id']; ?></span>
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
    
    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Flash Messages -->
        <?php if ($flashMessage): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $flashMessage['type'] === 'error' ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-green-100 text-green-700 border border-green-200'; ?>">
                <div class="flex items-center">
                    <i class="fas <?php echo $flashMessage['type'] === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'; ?> mr-2"></i>
                    <?php echo htmlspecialchars($flashMessage['message']); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Back Button -->
        <div class="mb-6">
            <a href="inquiries.php" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <i class="fas fa-arrow-left mr-2"></i>Back to Inquiries
            </a>
        </div>
        
        <!-- Inquiry Details -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-white">Inquiry #<?php echo $inquiry['id']; ?></h2>
                        <p class="text-blue-100">
                            Received on <?php echo date('F j, Y \a\t g:i A', strtotime($inquiry['created_at'])); ?>
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full 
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
                    </div>
                </div>
            </div>
            
            <!-- Customer Information -->
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Customer Information</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <div class="flex items-center">
                            <i class="fas fa-user text-gray-400 mr-3"></i>
                            <span class="text-lg text-gray-800"><?php echo htmlspecialchars($inquiry['name']); ?></span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-gray-400 mr-3"></i>
                            <a href="mailto:<?php echo htmlspecialchars($inquiry['email']); ?>" 
                               class="text-lg text-blue-600 hover:text-blue-800">
                                <?php echo htmlspecialchars($inquiry['email']); ?>
                            </a>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <div class="flex items-center">
                            <i class="fas fa-phone text-gray-400 mr-3"></i>
                            <a href="tel:<?php echo htmlspecialchars($inquiry['phone']); ?>" 
                               class="text-lg text-blue-600 hover:text-blue-800">
                                <?php echo htmlspecialchars($inquiry['phone']); ?>
                            </a>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Service Required</label>
                        <div class="flex items-center">
                            <i class="fas fa-tools text-gray-400 mr-3"></i>
                            <span class="text-lg text-gray-800"><?php echo htmlspecialchars($inquiry['service_required']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Message -->
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Message</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-start">
                        <i class="fas fa-comment-alt text-gray-400 mr-3 mt-1"></i>
                        <div class="flex-1">
                            <p class="text-gray-800 leading-relaxed whitespace-pre-wrap"><?php echo htmlspecialchars($inquiry['message']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h3>
                <div class="flex flex-wrap gap-4">
                    <a href="mailto:<?php echo htmlspecialchars($inquiry['email']); ?>?subject=Re: Your Construction Inquiry&body=Dear <?php echo htmlspecialchars($inquiry['name']); ?>,%0A%0AThank you for your inquiry about <?php echo htmlspecialchars($inquiry['service_required']); ?>. We have received your message and would like to discuss your project further.%0A%0ABest regards,%0ABloom Constructions Team" 
                       class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-envelope mr-2"></i>Send Email Reply
                    </a>
                    
                    <a href="tel:<?php echo htmlspecialchars($inquiry['phone']); ?>" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-phone mr-2"></i>Call Customer
                    </a>
                    
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $inquiry['phone']); ?>?text=Hello <?php echo urlencode($inquiry['name']); ?>, thank you for your inquiry about <?php echo urlencode($inquiry['service_required']); ?>. We would like to discuss your project further." 
                       target="_blank" 
                       class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                        <i class="fab fa-whatsapp mr-2"></i>WhatsApp
                    </a>
                    
                    <button onclick="printInquiry()" 
                            class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                        <i class="fas fa-print mr-2"></i>Print
                    </button>
                    
                    <button onclick="deleteInquiry(<?php echo $inquiry['id']; ?>)" 
                            class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-trash mr-2"></i>Delete Inquiry
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Additional Information -->
        <div class="mt-8 bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Additional Information</h3>
            <div class="grid md:grid-cols-2 gap-6 text-sm text-gray-600">
                <div>
                    <label class="block font-medium mb-1">Inquiry ID</label>
                    <span><?php echo $inquiry['id']; ?></span>
                </div>
                <div>
                    <label class="block font-medium mb-1">Submission Date</label>
                    <span><?php echo date('F j, Y', strtotime($inquiry['created_at'])); ?></span>
                </div>
                <div>
                    <label class="block font-medium mb-1">Submission Time</label>
                    <span><?php echo date('g:i A', strtotime($inquiry['created_at'])); ?></span>
                </div>
                <div>
                    <label class="block font-medium mb-1">Days Since Inquiry</label>
                    <span><?php echo floor((time() - strtotime($inquiry['created_at'])) / (24 * 60 * 60)); ?> days</span>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function printInquiry() {
            window.print();
        }
        
        function deleteInquiry(id) {
            if (confirm('Are you sure you want to delete this inquiry? This action cannot be undone.')) {
                window.location.href = 'delete.php?id=' + id + '&<?php echo CSRF::getTokenName(); ?>=<?php echo CSRF::getToken(); ?>';
            }
        }
        
        // Print styles
        const printStyles = `
            @media print {
                nav, .no-print { display: none !important; }
                body { background: white !important; }
                .bg-gradient-to-r { background: #1e40af !important; }
                .shadow { box-shadow: none !important; }
            }
        `;
        const styleSheet = document.createElement("style");
        styleSheet.type = "text/css";
        styleSheet.innerText = printStyles;
        document.head.appendChild(styleSheet);
    </script>
</body>
</html>
