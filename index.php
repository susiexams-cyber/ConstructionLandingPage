<?php
// Initialize CSRF token for the contact form
require_once dirname(__DIR__) . '/app/utils/csrf.php';
$csrfToken = CSRF::getToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloom Constructions - Quality Construction Services in Peravurani</title>
    <meta name="description" content="Bloom Constructions offers premium residential, commercial construction, renovation and interior services in Peravurani. Founded by Subulakshmanan.">
    
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .service-card:hover { transform: translateY(-5px); }
        .floating-btn {
            position: fixed;
            z-index: 1000;
            border-radius: 50px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        .whatsapp-btn { bottom: 20px; right: 20px; }
        .call-btn { bottom: 80px; right: 20px; }
    </style>
</head>
<body class="bg-white">
    <!-- Header -->
    <header class="bg-white shadow-lg fixed w-full top-0 z-50">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-hammer text-blue-600 text-2xl"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Bloom Constructions</h1>
                </div>
                
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#home" class="text-gray-700 hover:text-blue-600 transition">Home</a>
                    <a href="#about" class="text-gray-700 hover:text-blue-600 transition">About</a>
                    <a href="#services" class="text-gray-700 hover:text-blue-600 transition">Services</a>
                    <a href="#portfolio" class="text-gray-700 hover:text-blue-600 transition">Portfolio</a>
                    <a href="#contact" class="text-gray-700 hover:text-blue-600 transition">Contact</a>
                </div>
                
                <div class="flex items-center space-x-3">
                    <a href="tel:+919876543210" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-phone mr-2"></i>Call Now
                    </a>
                    <a href="https://wa.me/919876543210" target="_blank" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
                        <i class="fab fa-whatsapp mr-2"></i>WhatsApp
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-bg min-h-screen flex items-center justify-center text-white">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">
                Building Dreams Into Reality
            </h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                Premium construction services in Peravurani. From residential homes to commercial spaces, 
                we deliver excellence with every project.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#contact" class="bg-yellow-500 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-yellow-600 transition transform hover:scale-105">
                    Get Free Quote
                </a>
                <a href="#portfolio" class="border-2 border-white text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-white hover:text-blue-600 transition transform hover:scale-105">
                    View Our Work
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">About Bloom Constructions</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Founded by Subulakshmanan in Peravurani, we are committed to delivering 
                    exceptional construction services with integrity, quality, and innovation.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                         alt="About Bloom Constructions" 
                         class="rounded-lg shadow-lg w-full">
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-gray-800 mb-6">Our Story</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        With years of experience in the construction industry, Bloom Constructions has established 
                        itself as a trusted name in Peravurani and surrounding areas. Under the leadership of 
                        founder Subulakshmanan, we have successfully completed numerous residential and commercial projects.
                    </p>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Our commitment to quality craftsmanship, timely delivery, and customer satisfaction 
                        has earned us the trust of hundreds of satisfied clients.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">100+</div>
                            <div class="text-gray-600">Projects Completed</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">5+</div>
                            <div class="text-gray-600">Years Experience</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">50+</div>
                            <div class="text-gray-600">Happy Clients</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">24/7</div>
                            <div class="text-gray-600">Support</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Our Services</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    We offer comprehensive construction services to meet all your building needs, 
                    from concept to completion.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Residential Construction -->
                <div class="service-card bg-white rounded-lg shadow-lg p-8 text-center border-t-4 border-blue-600">
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Residential Construction" 
                         class="w-full h-48 object-cover">
                    <div class="text-5xl text-blue-600 mb-6">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Residential Construction</h3>
                    <p class="text-gray-600 mb-6">
                        Custom homes, villas, and residential complexes built with precision and care.
                    </p>
                    <ul class="text-left text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Custom Home Design</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Villa Construction</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Apartment Buildings</li>
                    </ul>
                </div>
                
                <!-- Commercial Construction -->
                <div class="service-card bg-white rounded-lg shadow-lg p-8 text-center border-t-4 border-blue-600">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Commercial Construction" 
                         class="w-full h-48 object-cover">
                    <div class="text-5xl text-blue-600 mb-6">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Commercial Construction</h3>
                    <p class="text-gray-600 mb-6">
                        Office buildings, retail spaces, and commercial complexes designed for functionality.
                    </p>
                    <ul class="text-left text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Office Buildings</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Retail Spaces</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Warehouses</li>
                    </ul>
                </div>
                
                <!-- Renovation -->
                <div class="service-card bg-white rounded-lg shadow-lg p-8 text-center border-t-4 border-blue-600">
                    <img src="https://images.unsplash.com/photo-1581858726788-75bc0f6a952d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Renovation Services" 
                         class="w-full h-48 object-cover">
                    <div class="text-5xl text-blue-600 mb-6">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Renovation</h3>
                    <p class="text-gray-600 mb-6">
                        Transform your existing spaces with our expert renovation services.
                    </p>
                    <ul class="text-left text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Home Renovations</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Kitchen Remodeling</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Bathroom Upgrades</li>
                    </ul>
                </div>
                
                <!-- Interiors -->
                <div class="service-card bg-white rounded-lg shadow-lg p-8 text-center border-t-4 border-blue-600">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Interior Design" 
                         class="w-full h-48 object-cover">
                    <div class="text-5xl text-blue-600 mb-6">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Interior Design</h3>
                    <p class="text-gray-600 mb-6">
                        Complete interior solutions that reflect your personality and lifestyle.
                    </p>
                    <ul class="text-left text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Space Planning</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Custom Furniture</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Lighting Design</li>
                    </ul>
                </div>
                
                <!-- Project Management -->
                <div class="service-card bg-white rounded-lg shadow-lg p-8 text-center border-t-4 border-blue-600">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Project Management" 
                         class="w-full h-48 object-cover">
                    <div class="text-5xl text-blue-600 mb-6">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Project Management</h3>
                    <p class="text-gray-600 mb-6">
                        End-to-end project management ensuring timely delivery and quality control.
                    </p>
                    <ul class="text-left text-gray-600 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Timeline Management</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Quality Control</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Budget Planning</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Continue with remaining sections... -->
    <?php include 'includes/portfolio.php'; ?>
    <?php include 'includes/contact.php'; ?>
    <?php include 'includes/footer.php'; ?>
    
    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>
