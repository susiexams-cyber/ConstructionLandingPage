<!-- Portfolio Section -->
<section id="portfolio" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h3 class="text-4xl font-bold text-gray-800 mb-4">Our Portfolio</h3>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Explore our completed projects showcasing quality craftsmanship and innovative design solutions
            </p>
        </div>
        
        <!-- Portfolio Filter Tabs -->
        <div class="flex flex-wrap justify-center mb-12 gap-4">
            <button class="portfolio-filter active bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition" data-filter="all">
                All Projects
            </button>
            <button class="portfolio-filter bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-300 transition" data-filter="residential">
                Residential
            </button>
            <button class="portfolio-filter bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-300 transition" data-filter="commercial">
                Commercial
            </button>
            <button class="portfolio-filter bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-300 transition" data-filter="renovation">
                Renovation
            </button>
        </div>
        
        <!-- Portfolio Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Project 1: Modern Villa -->
            <div class="portfolio-item residential group cursor-pointer">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 group-hover:scale-105">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                             alt="Modern Villa Construction" 
                             class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="absolute bottom-4 left-4 text-white">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-eye"></i>
                                    <span>View Details</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Modern Villa</h4>
                        <p class="text-gray-600 mb-3">Luxury residential construction with contemporary design and premium finishes.</p>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                Residential
                            </span>
                            <span class="text-sm text-gray-500">Completed 2023</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 2: Office Complex -->
            <div class="portfolio-item commercial group cursor-pointer">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 group-hover:scale-105">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                             alt="Office Complex Construction" 
                             class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="absolute bottom-4 left-4 text-white">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-eye"></i>
                                    <span>View Details</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Corporate Office Complex</h4>
                        <p class="text-gray-600 mb-3">State-of-the-art office building with modern amenities and sustainable features.</p>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                Commercial
                            </span>
                            <span class="text-sm text-gray-500">Completed 2023</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 3: Home Renovation -->
            <div class="portfolio-item renovation group cursor-pointer">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 group-hover:scale-105">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1484154218962-a197022b5858?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                             alt="Kitchen Renovation" 
                             class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="absolute bottom-4 left-4 text-white">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-eye"></i>
                                    <span>View Details</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Kitchen Renovation</h4>
                        <p class="text-gray-600 mb-3">Complete kitchen makeover with modern appliances and custom cabinetry.</p>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Renovation
                            </span>
                            <span class="text-sm text-gray-500">Completed 2023</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 4: Apartment Complex -->
            <div class="portfolio-item residential group cursor-pointer">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 group-hover:scale-105">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                             alt="Apartment Complex" 
                             class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="absolute bottom-4 left-4 text-white">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-eye"></i>
                                    <span>View Details</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Luxury Apartments</h4>
                        <p class="text-gray-600 mb-3">Multi-story residential complex with premium amenities and modern design.</p>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                Residential
                            </span>
                            <span class="text-sm text-gray-500">Completed 2022</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 5: Shopping Mall -->
            <div class="portfolio-item commercial group cursor-pointer">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 group-hover:scale-105">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                             alt="Shopping Mall Construction" 
                             class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="absolute bottom-4 left-4 text-white">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-eye"></i>
                                    <span>View Details</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Shopping Mall</h4>
                        <p class="text-gray-600 mb-3">Large-scale retail complex with modern architecture and sustainable design.</p>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                Commercial
                            </span>
                            <span class="text-sm text-gray-500">Completed 2022</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 6: Bathroom Renovation -->
            <div class="portfolio-item renovation group cursor-pointer">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 group-hover:scale-105">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1620626011761-996317b8d101?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                             alt="Bathroom Renovation" 
                             class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="absolute bottom-4 left-4 text-white">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-eye"></i>
                                    <span>View Details</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Luxury Bathroom</h4>
                        <p class="text-gray-600 mb-3">Complete bathroom renovation with premium fixtures and elegant design.</p>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Renovation
                            </span>
                            <span class="text-sm text-gray-500">Completed 2023</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Call to Action -->
        <div class="text-center mt-16">
            <div class="bg-blue-600 text-white rounded-lg p-8 max-w-4xl mx-auto">
                <h4 class="text-2xl font-bold mb-4">Ready to Start Your Project?</h4>
                <p class="text-lg mb-6">Let's discuss your construction needs and create something amazing together.</p>
                <a href="#contact" class="inline-flex items-center bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    <i class="fas fa-phone mr-2"></i>
                    Get Free Consultation
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Portfolio filtering functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.portfolio-filter');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => {
                btn.classList.remove('active', 'bg-blue-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });
            this.classList.add('active', 'bg-blue-600', 'text-white');
            this.classList.remove('bg-gray-200', 'text-gray-700');
            
            // Filter portfolio items
            portfolioItems.forEach(item => {
                if (filter === 'all' || item.classList.contains(filter)) {
                    item.style.display = 'block';
                    item.style.animation = 'fadeIn 0.5s ease-in-out';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
