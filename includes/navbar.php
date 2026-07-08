<!-- Navigation Menu Bar -->
<div x-data="{ open: false, activeDropdown: null, scrolled: false, showSearch: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 50)"
     class="sticky top-0 z-50 transition-all duration-300">
    <!-- Sticky Nav Wrapper -->
    <nav :class="scrolled ? 'bg-[#f5f2e9]/95 backdrop-blur-md shadow-md py-1' : 'bg-[#f5f2e9] py-3'" 
         class="transition-all duration-300 relative border-b border-gray-200/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div :class="scrolled ? 'h-14' : 'h-16 md:h-20'" class="flex items-center justify-between transition-all duration-300">
                
                <!-- Logo (Left) -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="index.php" class="flex items-center group">
                        <img src="assets/images/common/logo.jpg" 
                             alt="Greenlanka" 
                             :class="scrolled ? 'h-10' : 'h-12 md:h-15'" 
                             class="w-auto object-contain transition-all duration-300 rounded group-hover:scale-105">
                    </a>
                </div>

                <!-- Desktop Menu (Center) -->
                <div class="hidden md:flex items-center justify-center space-x-6 lg:space-x-8">
                    <a href="index.php" class="relative group py-2 text-gray-800 hover:text-brand-accent font-semibold text-xs tracking-widest uppercase transition-colors duration-300">
                        <span>Home</span>
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-accent transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    
                    <!-- About Us Dropdown -->
                    <div class="relative" @mouseenter="activeDropdown = 'about'" @mouseleave="activeDropdown = null">
                        <a href="about.php" class="flex items-center gap-1.5 py-2 text-gray-800 hover:text-brand-accent font-semibold text-xs tracking-widest uppercase focus:outline-none transition-colors duration-300">
                            <span>About Us</span>
                            <svg class="w-3 h-3 transition-transform duration-300" :class="activeDropdown === 'about' ? 'rotate-180 text-brand-accent' : 'text-gray-500'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                            </svg>
                        </a>
                        <!-- Premium Dropdown Card -->
                        <div x-show="activeDropdown === 'about'" 
                             x-transition:enter="transition ease-out duration-200" 
                             x-transition:enter-start="opacity-0 translate-y-3 scale-95" 
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave="transition ease-in duration-150" 
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave-end="opacity-0 translate-y-3 scale-95"
                             class="absolute left-1/2 -translate-x-1/2 mt-1 w-52 rounded-xl shadow-xl bg-white/95 backdrop-blur-md ring-1 ring-brand-primary/5 border border-brand-primary/10 overflow-hidden divide-y divide-gray-100/50 focus:outline-none z-50" 
                             style="display: none;">
                            <div class="py-1.5">
                                <a href="about.php#who-we-are" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">Who We Are</a>
                                <a href="about.php#our-history" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">Our History</a>
                                <a href="about.php#our-strengths" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">Our Leadership</a>
                            </div>
                        </div>
                    </div>

                    <!-- Landscaping Dropdown -->
                    <div class="relative" @mouseenter="activeDropdown = 'landscaping'" @mouseleave="activeDropdown = null">
                        <button class="flex items-center gap-1.5 py-2 text-gray-800 hover:text-brand-accent font-semibold text-xs tracking-widest uppercase focus:outline-none transition-colors duration-300">
                            <span>Landscaping</span>
                            <svg class="w-3 h-3 transition-transform duration-300" :class="activeDropdown === 'landscaping' ? 'rotate-180 text-brand-accent' : 'text-gray-500'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                            </svg>
                        </button>
                        <!-- Premium Dropdown Card -->
                        <div x-show="activeDropdown === 'landscaping'" 
                             x-transition:enter="transition ease-out duration-200" 
                             x-transition:enter-start="opacity-0 translate-y-3 scale-95" 
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave="transition ease-in duration-150" 
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
                             x-transition:leave-end="opacity-0 translate-y-3 scale-95"
                             class="absolute left-1/2 -translate-x-1/2 mt-1 w-60 rounded-xl shadow-xl bg-white/95 backdrop-blur-md ring-1 ring-brand-primary/5 border border-brand-primary/10 overflow-hidden divide-y divide-gray-100/50 focus:outline-none z-50" 
                             style="display: none;">
                            <div class="py-1.5">
                                <a href="#" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">GARDEN DESIGNS</a>
                                <a href="#" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">CONCEPT DEVELOPMENT</a>
                                <a href="#" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">MAINTENANCE</a>
                                <a href="#" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">IRRIGATION SYSTEMS</a>
                            </div>
                        </div>
                    </div>

                    <a href="products.php" class="relative group py-2 text-gray-800 hover:text-brand-accent font-semibold text-xs tracking-widest uppercase transition-colors duration-300">
                        <span>Products</span>
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-accent transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="projects.php" class="relative group py-2 text-gray-800 hover:text-brand-accent font-semibold text-xs tracking-widest uppercase transition-colors duration-300">
                        <span>Projects</span>
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-accent transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="export.php" class="relative group py-2 text-gray-800 hover:text-brand-accent font-semibold text-xs tracking-widest uppercase transition-colors duration-300">
                        <span>Export</span>
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-accent transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="contact.php" class="relative group py-2 text-gray-800 hover:text-brand-accent font-semibold text-xs tracking-widest uppercase transition-colors duration-300">
                        <span>Contact Us</span>
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-accent transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </div>

                <!-- Right Actions: Search + CTA + Mobile Menu Button -->
                <div class="flex items-center gap-3">
                    <!-- Search Trigger & Slide-out Input -->
                    <div class="flex items-center gap-2 relative">
                        <button @click="showSearch = !showSearch" 
                                class="text-gray-700 hover:text-brand-accent p-2.5 rounded-full focus:outline-none transition-all duration-300 hover:bg-black/5" 
                                aria-label="Toggle Search">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                        <!-- Slide-out Search Input (Right-aligned layout) -->
                        <div x-show="showSearch"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-x-4 scale-95"
                             x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-x-4 scale-95"
                             @click.away="showSearch = false"
                             class="absolute right-10 w-44 sm:w-56" style="display: none;">
                            <input type="text" 
                                   placeholder="Search trees, pots..." 
                                   class="w-full bg-white/90 border border-brand-primary/20 rounded-full px-4 py-1.5 text-xs text-brand-dark placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-brand-accent focus:border-brand-accent shadow-sm backdrop-blur-sm">
                        </div>
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="md:hidden flex items-center">
                        <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-800 hover:text-brand-accent focus:outline-none transition-all duration-300 hover:bg-black/5" aria-expanded="false">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" x-show="!open" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" x-show="open" style="display: none;" />
                            </svg>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- Mobile Menu (Dropdown drawer) -->
        <div x-show="open" @click.away="open = false" 
             x-transition:enter="transition ease-out duration-250" 
             x-transition:enter-start="opacity-0 -translate-y-4" 
             x-transition:enter-end="opacity-100 translate-y-0" 
             x-transition:leave="transition ease-in duration-200" 
             x-transition:leave-start="opacity-100 translate-y-0" 
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="md:hidden bg-[#f5f2e9] border-t border-gray-200/50 shadow-inner overflow-hidden absolute left-0 right-0 z-40" 
             style="display: none;">
            <div class="px-4 pt-2 pb-5 space-y-1.5 text-center">
                <a href="index.php" class="block px-4 py-2.5 rounded-lg text-sm font-semibold text-gray-800 hover:bg-brand-primary hover:text-white transition-all duration-200">Home</a>
                
                <!-- About mobile dropdown -->
                <div x-data="{ subOpen: false }">
                    <button @click="subOpen = !subOpen" class="w-full flex items-center justify-center gap-1 px-4 py-2.5 rounded-lg text-sm font-semibold text-gray-800 hover:bg-brand-primary hover:text-white transition-all duration-200">
                        <span>About Us</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="subOpen ? 'rotate-180 text-brand-accent' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="subOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="bg-black/5 py-1.5 rounded-lg my-1.5 space-y-1" style="display: none;">
                        <a href="about.php#who-we-are" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">Who We Are</a>
                        <a href="about.php#our-history" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">Our History</a>
                        <a href="about.php#our-strengths" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">Our Leadership</a>
                    </div>
                </div>

                <!-- Landscaping mobile dropdown -->
                <div x-data="{ subOpen: false }">
                    <button @click="subOpen = !subOpen" class="w-full flex items-center justify-center gap-1 px-4 py-2.5 rounded-lg text-sm font-semibold text-gray-800 hover:bg-brand-primary hover:text-white transition-all duration-200">
                        <span>Landscaping</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="subOpen ? 'rotate-180 text-brand-accent' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="subOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="bg-black/5 py-1.5 rounded-lg my-1.5 space-y-1" style="display: none;">
                        <a href="#" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">GARDEN DESIGNS</a>
                        <a href="#" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">CONCEPT DEVELOPMENT</a>
                        <a href="#" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">MAINTENANCE</a>
                        <a href="#" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">IRRIGATION SYSTEMS</a>
                    </div>
                </div>

                <a href="products.php" class="block px-4 py-2.5 rounded-lg text-sm font-semibold text-gray-800 hover:bg-brand-primary hover:text-white transition-all duration-200">Products</a>
                <a href="projects.php" class="block px-4 py-2.5 rounded-lg text-sm font-semibold text-gray-800 hover:bg-brand-primary hover:text-white transition-all duration-200">Projects</a>
                <a href="export.php" class="block px-4 py-2.5 rounded-lg text-sm font-semibold text-gray-800 hover:bg-brand-primary hover:text-white transition-all duration-200">Export</a>
                <a href="contact.php" class="block px-4 py-2.5 rounded-lg text-sm font-semibold text-gray-800 hover:bg-brand-primary hover:text-white transition-all duration-200">Contact Us</a>
            </div>
        </div>

        <!-- Organic paint-stroke bottom edge -->
        <div class="absolute left-0 right-0 -bottom-[12px] h-[14px] overflow-hidden pointer-events-none z-10">
            <svg class="w-full h-full fill-[#f5f2e9]" viewBox="0 0 1440 28" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,0 C240,15.3 480,24.6 720,24.6 C960,24.6 1200,15.3 1440,0 L1440,28 L0,28 Z" opacity="0.6"/>
                <path d="M0,0 C180,9.3 360,18.6 720,18.6 C1080,18.6 1260,9.3 1440,0 L1440,20 L0,20 Z" opacity="0.8"/>
                <path d="M0,0 C300,12 600,20 720,20 C840,20 1140,12 1440,0 L1440,14 L0,14 Z"/>
            </svg>
        </div>
    </nav>
</div>
