<?php
$currentNavPage = isset($activePage) ? $activePage : basename($_SERVER['PHP_SELF'], '.php');
$isHome = ($currentNavPage === 'index' || empty($currentNavPage));
$isAbout = ($currentNavPage === 'about');
$isLandscaping = in_array($currentNavPage, ['garden-designs', 'maintenance']);
$isGardenDesigns = ($currentNavPage === 'garden-designs');
$isMaintenance = ($currentNavPage === 'maintenance');
$isProjects = ($currentNavPage === 'projects');
$isExport = ($currentNavPage === 'export');
$isContact = ($currentNavPage === 'contact');
?>
<!-- Navigation Menu Bar with Global Search -->
<header id="site-header" x-data="siteNavSearch()" 
     @scroll.window="scrolled = (window.pageYOffset > 50)"
     @keydown.window="handleGlobalKey($event)"
     class="sticky top-0 z-50 transition-all duration-300">
    <!-- Sticky Nav Wrapper -->
    <nav :class="scrolled ? 'bg-brand-cream/95 backdrop-blur-md shadow-md py-1' : 'bg-brand-cream py-1.5 sm:py-2'" 
         class="transition-all duration-300 relative border-b border-gray-200/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div :class="scrolled ? 'h-14 md:h-16' : 'h-16 md:h-20'" class="flex items-center justify-between transition-all duration-300">
                
                <!-- Logo (Left) -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="./" class="flex items-center group py-0.5" aria-label="Green Lanka Homepage">
                        <img src="assets/images/common/logo.png" 
                             alt="Green Lanka Group" 
                             :class="scrolled ? 'h-9 sm:h-10 md:h-12' : 'h-11 sm:h-12 md:h-14 lg:h-16'" 
                             class="h-11 sm:h-12 md:h-14 lg:h-16 w-auto max-h-full object-contain transition-all duration-300 rounded group-hover:scale-105 select-none">
                    </a>
                </div>

                <!-- Desktop Menu (Center) -->
                <div class="hidden md:flex items-center justify-center space-x-6 lg:space-x-8">
                    <!-- Home -->
                    <a href="./" class="relative group py-2 <?= $isHome ? 'text-brand-accent font-bold' : 'text-gray-800 hover:text-brand-accent font-semibold' ?> text-xs tracking-widest uppercase transition-colors duration-300">
                        <span>Home</span>
                        <span class="absolute bottom-0 left-0 <?= $isHome ? 'w-full' : 'w-0 group-hover:w-full' ?> h-0.5 bg-brand-accent transition-all duration-300"></span>
                    </a>
                    
                    <!-- About Us Dropdown -->
                    <div class="relative" @mouseenter="activeDropdown = 'about'" @mouseleave="activeDropdown = null">
                        <a href="about" class="relative group flex items-center gap-1.5 py-2 <?= $isAbout ? 'text-brand-accent font-bold' : 'text-gray-800 hover:text-brand-accent font-semibold' ?> text-xs tracking-widest uppercase focus:outline-none transition-colors duration-300">
                            <span>About Us</span>
                            <svg class="w-3 h-3 transition-transform duration-300 <?= $isAbout ? 'text-brand-accent' : 'text-gray-500' ?>" :class="activeDropdown === 'about' ? 'rotate-180 text-brand-accent' : '<?= $isAbout ? 'text-brand-accent' : 'text-gray-500' ?>'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                            </svg>
                            <span class="absolute bottom-0 left-0 <?= $isAbout ? 'w-full' : 'w-0 group-hover:w-full' ?> h-0.5 bg-brand-accent transition-all duration-300"></span>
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
                                <a href="about#who-we-are" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">Who We Are</a>
                                <a href="about#our-history" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">Our History</a>
                                <a href="about#our-leadership" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">Our Leadership</a>
                            </div>
                        </div>
                    </div>

                    <!-- Landscaping Dropdown -->
                    <div class="relative" @mouseenter="activeDropdown = 'landscaping'" @mouseleave="activeDropdown = null">
                        <button class="relative group flex items-center gap-1.5 py-2 <?= $isLandscaping ? 'text-brand-accent font-bold' : 'text-gray-800 hover:text-brand-accent font-semibold' ?> text-xs tracking-widest uppercase focus:outline-none transition-colors duration-300">
                            <span>Landscaping</span>
                            <svg class="w-3 h-3 transition-transform duration-300 <?= $isLandscaping ? 'text-brand-accent' : 'text-gray-500' ?>" :class="activeDropdown === 'landscaping' ? 'rotate-180 text-brand-accent' : '<?= $isLandscaping ? 'text-brand-accent' : 'text-gray-500' ?>'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                            </svg>
                            <span class="absolute bottom-0 left-0 <?= $isLandscaping ? 'w-full' : 'w-0 group-hover:w-full' ?> h-0.5 bg-brand-accent transition-all duration-300"></span>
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
                                <a href="garden-designs" <?php echo $isGardenDesigns ? 'class="block px-5 py-2.5 text-xs font-bold bg-brand-subtle text-brand-primary border-l-2 border-brand-accent transition-colors duration-200"' : 'class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200"'; ?>>GARDEN DESIGNS</a>
                                <a href="maintenance" <?php echo $isMaintenance ? 'class="block px-5 py-2.5 text-xs font-bold bg-brand-subtle text-brand-primary border-l-2 border-brand-accent transition-colors duration-200"' : 'class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200"'; ?>>MAINTENANCE</a>
                                <a href="./#services" class="block px-5 py-2.5 text-xs font-medium text-gray-700 hover:bg-brand-light hover:text-brand-primary transition-colors duration-200">CORE SERVICES</a>
                            </div>
                        </div>
                    </div>

                    <!-- Projects -->
                    <a href="projects" class="relative group py-2 <?= $isProjects ? 'text-brand-accent font-bold' : 'text-gray-800 hover:text-brand-accent font-semibold' ?> text-xs tracking-widest uppercase transition-colors duration-300">
                        <span>Projects</span>
                        <span class="absolute bottom-0 left-0 <?= $isProjects ? 'w-full' : 'w-0 group-hover:w-full' ?> h-0.5 bg-brand-accent transition-all duration-300"></span>
                    </a>

                    <!-- Export -->
                    <a href="export" class="relative group py-2 <?= $isExport ? 'text-brand-accent font-bold' : 'text-gray-800 hover:text-brand-accent font-semibold' ?> text-xs tracking-widest uppercase transition-colors duration-300">
                        <span>Export</span>
                        <span class="absolute bottom-0 left-0 <?= $isExport ? 'w-full' : 'w-0 group-hover:w-full' ?> h-0.5 bg-brand-accent transition-all duration-300"></span>
                    </a>

                    <!-- Contact Us -->
                    <a href="contact" class="relative group py-2 <?= $isContact ? 'text-brand-accent font-bold' : 'text-gray-800 hover:text-brand-accent font-semibold' ?> text-xs tracking-widest uppercase transition-colors duration-300">
                        <span>Contact Us</span>
                        <span class="absolute bottom-0 left-0 <?= $isContact ? 'w-full' : 'w-0 group-hover:w-full' ?> h-0.5 bg-brand-accent transition-all duration-300"></span>
                    </a>
                </div>

                <!-- Right Actions: Search Button + Mobile Menu Toggle -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Search Trigger Button -->
                    <button id="search-toggle"
                            @click="openSearch()" 
                            class="text-gray-700 hover:text-brand-accent p-2 sm:p-2.5 rounded-full focus:outline-none transition-all duration-300 hover:bg-black/5 flex items-center gap-1.5 group" 
                            aria-label="Search website"
                            title="Search services, projects, garden designs (Ctrl + K)">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>

                    <!-- Mobile Menu Button -->
                    <div class="md:hidden flex items-center">
                        <button id="mobile-menu-toggle"
                                @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-800 hover:text-brand-accent focus:outline-none transition-all duration-300 hover:bg-black/5" aria-expanded="false" aria-label="Toggle Navigation">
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
             class="md:hidden bg-brand-cream border-t border-gray-200/50 shadow-inner overflow-hidden absolute left-0 right-0 z-40" 
             style="display: none;">
            
            <!-- Mobile Quick Search Trigger -->
            <div class="px-4 pt-3 pb-2">
                <button @click="openSearch()" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl bg-white border border-brand-primary/20 text-gray-500 shadow-sm text-xs font-medium hover:border-brand-accent hover:text-brand-primary transition-all">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-accent" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <span>Search services, projects, trees...</span>
                    </span>
                    <span class="text-[10px] bg-brand-primary/10 text-brand-primary px-2 py-0.5 rounded font-bold uppercase">Search</span>
                </button>
            </div>

            <div class="px-4 pt-1 pb-5 space-y-1.5 text-center">
                <a href="./" <?php echo $isHome ? 'class="block px-4 py-2.5 rounded-lg text-sm bg-brand-primary text-white font-bold shadow-sm transition-all duration-200"' : 'class="block px-4 py-2.5 rounded-lg text-sm text-gray-800 font-semibold hover:bg-brand-primary hover:text-white transition-all duration-200"'; ?>>Home</a>
                
                <!-- About mobile dropdown -->
                <div x-data="{ subOpen: <?= $isAbout ? 'true' : 'false' ?> }">
                    <button @click="subOpen = !subOpen" <?php echo $isAbout ? 'class="w-full flex items-center justify-center gap-1 px-4 py-2.5 rounded-lg text-sm bg-brand-primary/10 text-brand-primary font-bold transition-all duration-200"' : 'class="w-full flex items-center justify-center gap-1 px-4 py-2.5 rounded-lg text-sm text-gray-800 font-semibold hover:bg-brand-primary hover:text-white transition-all duration-200"'; ?>>
                        <span>About Us</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="subOpen ? 'rotate-180 text-brand-accent' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="subOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="bg-black/5 py-1.5 rounded-lg my-1.5 space-y-1" <?= $isAbout ? '' : 'style="display: none;"' ?>>
                        <a href="about#who-we-are" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">Who We Are</a>
                        <a href="about#our-history" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">Our History</a>
                        <a href="about#our-leadership" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">Our Leadership</a>
                    </div>
                </div>

                <!-- Landscaping mobile dropdown -->
                <div x-data="{ subOpen: <?= $isLandscaping ? 'true' : 'false' ?> }">
                    <button @click="subOpen = !subOpen" <?php echo $isLandscaping ? 'class="w-full flex items-center justify-center gap-1 px-4 py-2.5 rounded-lg text-sm bg-brand-primary/10 text-brand-primary font-bold transition-all duration-200"' : 'class="w-full flex items-center justify-center gap-1 px-4 py-2.5 rounded-lg text-sm text-gray-800 font-semibold hover:bg-brand-primary hover:text-white transition-all duration-200"'; ?>>
                        <span>Landscaping</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="subOpen ? 'rotate-180 text-brand-accent' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="subOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="bg-black/5 py-1.5 rounded-lg my-1.5 space-y-1" <?= $isLandscaping ? '' : 'style="display: none;"' ?>>
                        <a href="garden-designs" <?php echo $isGardenDesigns ? 'class="block px-4 py-2 text-xs text-brand-primary font-bold bg-white/80 rounded transition-colors"' : 'class="block px-4 py-2 text-xs text-gray-600 font-semibold hover:text-brand-primary transition-colors"'; ?>>GARDEN DESIGNS</a>
                        <a href="maintenance" <?php echo $isMaintenance ? 'class="block px-4 py-2 text-xs text-brand-primary font-bold bg-white/80 rounded transition-colors"' : 'class="block px-4 py-2 text-xs text-gray-600 font-semibold hover:text-brand-primary transition-colors"'; ?>>MAINTENANCE</a>
                        <a href="./#services" class="block px-4 py-2 text-xs font-semibold text-gray-600 hover:text-brand-primary transition-colors">CORE SERVICES</a>
                    </div>
                </div>

                <a href="projects" <?php echo $isProjects ? 'class="block px-4 py-2.5 rounded-lg text-sm bg-brand-primary text-white font-bold shadow-sm transition-all duration-200"' : 'class="block px-4 py-2.5 rounded-lg text-sm text-gray-800 font-semibold hover:bg-brand-primary hover:text-white transition-all duration-200"'; ?>>Projects</a>
                <a href="export" <?php echo $isExport ? 'class="block px-4 py-2.5 rounded-lg text-sm bg-brand-primary text-white font-bold shadow-sm transition-all duration-200"' : 'class="block px-4 py-2.5 rounded-lg text-sm text-gray-800 font-semibold hover:bg-brand-primary hover:text-white transition-all duration-200"'; ?>>Export</a>
                <a href="contact" <?php echo $isContact ? 'class="block px-4 py-2.5 rounded-lg text-sm bg-brand-primary text-white font-bold shadow-sm transition-all duration-200"' : 'class="block px-4 py-2.5 rounded-lg text-sm text-gray-800 font-semibold hover:bg-brand-primary hover:text-white transition-all duration-200"'; ?>>Contact Us</a>
            </div>
        </div>

        <!-- Organic paint-stroke bottom edge -->
        <div class="absolute left-0 right-0 -bottom-[12px] h-[14px] overflow-hidden pointer-events-none z-10">
            <svg class="w-full h-full fill-brand-cream" viewBox="0 0 1440 28" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,0 C240,15.3 480,24.6 720,24.6 C960,24.6 1200,15.3 1440,0 L1440,28 L0,28 Z" opacity="0.6"/>
                <path d="M0,0 C180,9.3 360,18.6 720,18.6 C1080,18.6 1260,9.3 1440,0 L1440,20 L0,20 Z" opacity="0.8"/>
                <path d="M0,0 C300,12 600,20 720,20 C840,20 1140,12 1440,0 L1440,14 L0,14 Z"/>
            </svg>
        </div>
    </nav>

    <!-- Global Interactive Search Modal Overlay -->
    <div x-show="showSearch" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="closeSearch()"
         class="fixed inset-0 z-[100] flex items-start justify-center p-3 sm:p-6 md:pt-16 bg-brand-dark/80 backdrop-blur-md overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop Click to Close -->
        <div class="fixed inset-0 z-0" @click="closeSearch()"></div>

        <!-- Search Modal Container -->
        <div x-show="showSearch"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 -translate-y-6 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-6 scale-95"
             @click.stop
             class="relative z-10 w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-brand-primary/15 overflow-hidden flex flex-col my-auto max-h-[85vh]">
            
            <!-- Search Header with Search Input -->
            <div class="p-4 sm:p-5 border-b border-gray-100 flex items-center gap-3 bg-gradient-to-r from-brand-light/60 to-white">
                <div class="w-10 h-10 rounded-2xl bg-brand-subtle flex items-center justify-center text-brand-primary flex-shrink-0 shadow-inner">
                    <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                
                <div class="flex-grow relative">
                    <input id="global-search-input"
                           type="text" 
                           x-model="searchQuery"
                           @keydown="handleKeydown($event)"
                           placeholder="Search services, designs, projects, trees..." 
                           class="w-full bg-transparent py-2 pl-1 pr-8 text-sm sm:text-base text-brand-dark placeholder-gray-400 font-medium focus:outline-none"
                           autocomplete="off">
                </div>

                <!-- Clear query button if text present -->
                <button x-show="searchQuery.length > 0" 
                        @click="searchQuery = ''; document.getElementById('global-search-input').focus()"
                        class="p-1.5 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-100 transition-colors"
                        title="Clear search"
                        style="display: none;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <!-- Close Modal Button -->
                <button @click="closeSearch()" 
                        class="p-2 text-gray-400 hover:text-brand-dark rounded-xl hover:bg-gray-100 transition-colors flex items-center gap-1"
                        aria-label="Close search">
                    <kbd class="hidden sm:inline-block px-1.5 py-0.5 text-[10px] font-bold text-gray-500 bg-gray-100 border border-gray-200 rounded">ESC</kbd>
                    <svg class="w-5 h-5 sm:hidden" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Body (Results / Suggestions) -->
            <div class="overflow-y-auto p-4 sm:p-6 flex-grow space-y-4 max-h-[58vh]">
                
                <!-- State 1: Blank Query -> Show Popular Tags & Quick Links -->
                <div x-show="searchQuery.trim() === ''" class="space-y-6">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-bold tracking-widest text-brand-accent uppercase">Popular Searches</span>
                            <span class="text-[10px] text-gray-400">Click to search</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="tag in popularTags" :key="tag">
                                <button @click="searchQuery = tag; document.getElementById('global-search-input').focus()"
                                        class="px-3 py-1.5 rounded-xl bg-brand-cream hover:bg-brand-primary hover:text-white text-brand-dark text-xs font-medium transition-all duration-200 shadow-sm flex items-center gap-1.5 group">
                                    <svg class="w-3 h-3 text-brand-accent group-hover:text-brand-gold transition-colors" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    <span x-text="tag"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Quick Navigation Cards -->
                    <div class="space-y-2.5 pt-3 border-t border-gray-100">
                        <span class="text-[11px] font-bold tracking-widest text-gray-400 uppercase block">Quick Links</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <a href="garden-designs" @click="closeSearch()" class="p-3 rounded-2xl bg-white border border-gray-100 hover:border-brand-primary/30 hover:bg-brand-light/50 transition-all flex items-center gap-3 group shadow-sm">
                                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center flex-shrink-0 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/></svg>
                                </div>
                                <div class="text-left">
                                    <h4 class="text-xs font-bold text-brand-dark group-hover:text-brand-primary">Garden Designs</h4>
                                    <p class="text-[10px] text-gray-500 font-light">12 curated luxury outdoor concepts</p>
                                </div>
                            </a>

                            <a href="projects" @click="closeSearch()" class="p-3 rounded-2xl bg-white border border-gray-100 hover:border-brand-primary/30 hover:bg-brand-light/50 transition-all flex items-center gap-3 group shadow-sm">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21"/></svg>
                                </div>
                                <div class="text-left">
                                    <h4 class="text-xs font-bold text-brand-dark group-hover:text-brand-primary">Landmark Projects</h4>
                                    <p class="text-[10px] text-gray-500 font-light">Resorts, urban parks & corporate grounds</p>
                                </div>
                            </a>

                            <a href="maintenance" @click="closeSearch()" class="p-3 rounded-2xl bg-white border border-gray-100 hover:border-brand-primary/30 hover:bg-brand-light/50 transition-all flex items-center gap-3 group shadow-sm">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18C8.5 3 5.5 5.5 5.5 9c0 2.5 1.5 4.5 4 5.5V21M12 3c3.5 0 6.5 2.5 6.5 6 0 2.5-1.5 4.5-4 5.5V21"/></svg>
                                </div>
                                <div class="text-left">
                                    <h4 class="text-xs font-bold text-brand-dark group-hover:text-brand-primary">Grounds Maintenance</h4>
                                    <p class="text-[10px] text-gray-500 font-light">Turf care, tree pruning & irrigation</p>
                                </div>
                            </a>

                            <a href="export" @click="closeSearch()" class="p-3 rounded-2xl bg-white border border-gray-100 hover:border-brand-primary/30 hover:bg-brand-light/50 transition-all flex items-center gap-3 group shadow-sm">
                                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center flex-shrink-0 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                                </div>
                                <div class="text-left">
                                    <h4 class="text-xs font-bold text-brand-dark group-hover:text-brand-primary">Plant Exporting</h4>
                                    <p class="text-[10px] text-gray-500 font-light">Worldwide air & sea freight logistics</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- State 2: Active Search Matches Found -->
                <div x-show="searchQuery.trim() !== '' && filteredResults.length > 0" class="space-y-3" style="display: none;">
                    <div class="flex items-center justify-between pb-1 border-b border-gray-100">
                        <span class="text-[11px] font-bold tracking-widest text-brand-accent uppercase" x-text="filteredResults.length + (filteredResults.length === 1 ? ' Result' : ' Results')"></span>
                        <span class="text-[10px] text-gray-400">Press Enter to select top result</span>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(item, idx) in filteredResults" :key="item.title + idx">
                            <div @click="selectResult(item.url)"
                                 class="p-3 sm:p-3.5 rounded-2xl bg-white border border-gray-100 hover:border-brand-accent/40 hover:bg-brand-light/60 transition-all duration-200 cursor-pointer flex items-center justify-between gap-3 group shadow-sm hover:shadow-md">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <!-- Image Thumbnail if available, else Category Icon -->
                                    <template x-if="item.image">
                                        <img :src="item.image" :alt="item.title" class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl object-cover flex-shrink-0 border border-black/5 shadow-inner">
                                    </template>
                                    <template x-if="!item.image">
                                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center flex-shrink-0 shadow-inner"
                                             :class="{
                                                 'bg-emerald-50 text-emerald-700': item.category === 'Service',
                                                 'bg-amber-50 text-amber-700': item.category === 'Garden Design',
                                                 'bg-blue-50 text-blue-700': item.category === 'Project',
                                                 'bg-purple-50 text-purple-700': item.category === 'Export',
                                                 'bg-teal-50 text-teal-700': item.category === 'About Us' || item.category === 'Leadership',
                                                 'bg-rose-50 text-rose-700': item.category === 'Contact'
                                             }">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                        </div>
                                    </template>

                                    <!-- Content -->
                                    <div class="text-left min-w-0">
                                        <div class="flex items-center gap-2 mb-0.5">
                                            <span class="text-[9px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full border"
                                                  :class="{
                                                      'bg-emerald-50 text-emerald-800 border-emerald-200': item.category === 'Service',
                                                      'bg-amber-50 text-amber-800 border-amber-200': item.category === 'Garden Design',
                                                      'bg-blue-50 text-blue-800 border-blue-200': item.category === 'Project',
                                                      'bg-purple-50 text-purple-800 border-purple-200': item.category === 'Export',
                                                      'bg-teal-50 text-teal-800 border-teal-200': item.category === 'About Us' || item.category === 'Leadership',
                                                      'bg-rose-50 text-rose-800 border-rose-200': item.category === 'Contact'
                                                  }"
                                                  x-text="item.category">
                                            </span>
                                            <h4 class="text-xs sm:text-sm font-bold text-brand-dark group-hover:text-brand-primary truncate" x-text="item.title"></h4>
                                        </div>
                                        <p class="text-[11px] text-gray-500 font-light truncate" x-text="item.desc"></p>
                                    </div>
                                </div>

                                <!-- Action Arrow -->
                                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-brand-primary group-hover:text-white transition-all flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- State 3: Search Query with NO results -->
                <div x-show="searchQuery.trim() !== '' && filteredResults.length === 0" class="py-8 text-center space-y-4" style="display: none;">
                    <div class="w-14 h-14 bg-amber-50 text-brand-gold rounded-full flex items-center justify-center mx-auto shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                    </div>
                    <div class="space-y-1">
                        <h4 class="font-bold text-sm sm:text-base text-brand-dark">No direct matches for &ldquo;<span x-text="searchQuery"></span>&rdquo;</h4>
                        <p class="text-xs text-gray-500 font-light max-w-sm mx-auto">
                            Looking for a custom landscape solution, tree transplantation, or commercial tender?
                        </p>
                    </div>
                    <a :href="'contact?subject=' + encodeURIComponent('Inquiry regarding: ' + searchQuery)" 
                       @click="closeSearch()"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-brand-primary text-white text-xs font-bold hover:bg-brand-dark transition-all shadow-md">
                        <span>Send an Inquiry &amp; Get Advice</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>

            </div>

            <!-- Modal Footer Controls -->
            <div class="p-3.5 px-6 bg-gray-50/90 border-t border-gray-100 flex items-center justify-between text-[10px] text-gray-500">
                <div class="flex items-center gap-3">
                    <span class="flex items-center gap-1">
                        <kbd class="px-1.5 py-0.5 bg-white border border-gray-200 rounded font-semibold text-gray-600">Enter</kbd> to select
                    </span>
                    <span class="hidden sm:flex items-center gap-1">
                        <kbd class="px-1.5 py-0.5 bg-white border border-gray-200 rounded font-semibold text-gray-600">Esc</kbd> to close
                    </span>
                    <span class="hidden md:flex items-center gap-1">
                        <kbd class="px-1.5 py-0.5 bg-white border border-gray-200 rounded font-semibold text-gray-600">Ctrl + K</kbd> shortcut
                    </span>
                </div>
                <div class="flex items-center gap-1 text-brand-primary font-semibold">
                    <img src="assets/images/common/logo.png" alt="Greenlanka" class="h-3.5 w-auto">
                    <span>Search</span>
                </div>
            </div>

        </div>
    </div>
</header>

<script>
function siteNavSearch() {
    return {
        open: false,
        activeDropdown: null,
        scrolled: false,
        showSearch: false,
        searchQuery: '',
        popularTags: [
            'Garden Designs', 'Specimen Trees', 'Resort Projects', 'Maintenance', 'Export Plants', 'Who We Are', 'Quotations & BOQ', 'Contact'
        ],
        searchItems: [
            // Services
            {
                title: 'Landscape Consultation',
                category: 'Service',
                desc: 'Strategic site assessments, ecological analysis, soil testing & environmental guidance.',
                url: 'contact?subject=Inquiry about Landscape Consultation',
                tags: 'consultation site assessment ecological analysis soil strategic advisory developer estate advisory'
            },
            {
                title: 'Landscape Architecture & Master Planning',
                category: 'Service',
                desc: 'Visionary 2D/3D master plans, spatial layout development, water features & luxury concepts.',
                url: 'garden-designs',
                tags: 'architecture design 2d 3d master planning design development concepts render layout drawing'
            },
            {
                title: 'BOQ & Cost Engineering Quotations',
                category: 'Service',
                desc: 'Itemized Bill of Quantities (BOQ), tender valuation, cost engineering & competitive project estimation.',
                url: 'contact?subject=Request for BOQ and Quotations',
                tags: 'boq quotations estimation tender quantity surveying pricing cost takeoffs estimates rates'
            },
            {
                title: 'Landscape Civil Work & Earthworks',
                category: 'Service',
                desc: 'Ground contouring, retaining walls, hardscaping, pathways, drainage & mature tree planting.',
                url: 'contact?subject=Inquiry about Landscape Civil Work',
                tags: 'civil work earthworks ground contouring retaining walls hardscaping pathways drainage grading'
            },
            {
                title: 'Automated Landscape Irrigation Systems',
                category: 'Service',
                desc: 'Automated drip & pop-up sprinkler networks, computerized zone control & water-efficient management.',
                url: 'maintenance',
                tags: 'irrigation sprinkler drip pop up watering systems hydraulic pumps pipes automated water saving'
            },
            {
                title: 'Landscape Management & Maintenance',
                category: 'Service',
                desc: 'Lawn dressing, turf care, pruning, fertilizing, pest control & long-term grounds maintenance.',
                url: 'maintenance',
                tags: 'maintenance grounds lawn mowing turf care pruning trimming fertilizing weed pest control tree surgery'
            },
            {
                title: 'Export & Overseas Landscaping Works',
                category: 'Export',
                desc: 'Live plants and mature specimen trees shipping by sea and air freight across the Middle East & Maldives.',
                url: 'export',
                tags: 'export overseas live plants trees middle east maldives uae dubai logistics freight cargo phytosanitary'
            },

            // Garden Designs
            {
                title: 'Formal Garden Design',
                category: 'Garden Design',
                desc: 'Symmetrical, geometrical patterned classic luxury estate gardens.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/formal-garden.png',
                tags: 'formal garden symmetry geometric hedges straight lines classic estate lawn'
            },
            {
                title: 'Forest Garden Design',
                category: 'Garden Design',
                desc: 'Natural woodland garden where framework is disguised by lush organic planting.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/forest-garden.jpg',
                tags: 'forest garden natural woodland informal canopy lush organic nature canopy wild'
            },
            {
                title: 'Japanese & Zen Garden Design',
                category: 'Garden Design',
                desc: 'Serene rock, water, bonsai, and stone ornament oriental landscapes.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/japanese-garden.png',
                tags: 'japanese zen garden rocks water stone ornaments oriental bonsai peaceful serene'
            },
            {
                title: 'Water Garden & Aquatic Waterscapes',
                category: 'Garden Design',
                desc: 'Ponds, waterfalls, streams, and reflective water features rooted in ancient Sri Lankan heritage.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/water-garden.jpg',
                tags: 'water garden ponds lakes streams waterfalls fountains aquatic koi reflective ancient'
            },
            {
                title: 'Mini Garden Design',
                category: 'Garden Design',
                desc: 'Optimized front and backyard gardens crafted for compact and intimate spaces.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/mini-garden.png',
                tags: 'mini garden small space compact backyard frontyard balcony urban intimate'
            },
            {
                title: 'Green Rooftop & Terrace Landscaping',
                category: 'Garden Design',
                desc: 'Full-planted rooftop turf and flora for thermal insulation and modern aesthetics.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/green-rooftop.jpg',
                tags: 'green rooftop roof terrace turf building roof garden eco thermal insulation green'
            },
            {
                title: 'Courtyard Garden Design',
                category: 'Garden Design',
                desc: 'Enclosed nature retreats integrating indoor and outdoor living harmoniously.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/courtyard.jpg',
                tags: 'courtyard garden indoor atrium enclosed villa patio interior outdoor tranquil'
            },
            {
                title: 'Private Compound Landscaping',
                category: 'Garden Design',
                desc: 'Extensive greenery boundary planning for apartments, villas, and industrial estates.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/private-compound.png',
                tags: 'private compound residential apartments factory estate boundary walls villa enclosure'
            },
            {
                title: 'Public Compound & Urban Landscaping',
                category: 'Garden Design',
                desc: 'Roadside development, UDA/RDA beautification, and municipal public spaces.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/public-compound.png',
                tags: 'public compound roadside rda uda municipality street avenue beautification urban government'
            },
            {
                title: 'Green City Transformation',
                category: 'Garden Design',
                desc: 'Urban tree canopies, rootball trees, and municipal irrigation infrastructure.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/green-city.jpg',
                tags: 'green city urban trees municipal rootball trees boulevard avenue planting city'
            },
            {
                title: '“DIY” Garden Project Assistance',
                category: 'Garden Design',
                desc: 'Guidance, soil, specimen plants, and technical materials for self-built dream gardens.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/diy-garden.png',
                tags: 'diy garden do it yourself materials soil advice supply plants tools self'
            },
            {
                title: 'Greenery Building & Vertical Landscaping',
                category: 'Garden Design',
                desc: 'Indoor plantscapes, green walls, and commercial building interior landscaping.',
                url: 'garden-designs',
                image: 'assets/images/landscaping/garden_designs/greenery-building.jpg',
                tags: 'greenery building vertical garden green wall indoor plants pots interior commercial facade'
            },

            // Projects
            {
                title: 'Water Garden Sigiriya (Project)',
                category: 'Project',
                desc: 'Luxury 5-star resort waterscapes, lotus ponds, and central pavilions in Sigiriya.',
                url: 'projects',
                image: 'assets/images/projects/watergarden_sigiriya.jpg',
                tags: 'water garden sigiriya resort hotel luxury tourism lake pavilion landmark'
            },
            {
                title: 'Port City Colombo (Project)',
                category: 'Project',
                desc: 'Landmark urban park development, master landscaping & coastal green spaces in Colombo.',
                url: 'projects',
                image: 'assets/images/projects/port_city.jpg',
                tags: 'port city colombo urban park development coastal marina financial city reclamation'
            },
            {
                title: 'Amaya Beach Pasikudah (Project)',
                category: 'Project',
                desc: 'Luxury beachfront turf lawns, tropical palm groves, and resort amenities.',
                url: 'projects',
                image: 'assets/images/projects/amaya_pasikudah.jpg',
                tags: 'amaya beach pasikudah beachfront turf lawn resort hotel palms east coast'
            },
            {
                title: 'Mövenpick Hotel Colombo (Project)',
                category: 'Project',
                desc: 'Urban vertical greenery, rooftop garden landscapes, and luxury hotel indoor plantscaping.',
                url: 'projects',
                image: 'assets/images/projects/movenpick.jpg',
                tags: 'movenpick colombo urban vertical garden rooftop 5 star hotel colombo 03'
            },
            {
                title: 'Anilana Nilaveli (Project)',
                category: 'Project',
                desc: 'Coastal beachfront resort landscaping with salt-tolerant palms and foliage.',
                url: 'projects',
                image: 'assets/images/projects/nilaweli.jpg',
                tags: 'anilana nilaveli trincomalee coastal beach resort palm trees'
            },
            {
                title: 'Sun Aqua Pasikudah (Project)',
                category: 'Project',
                desc: 'Tropical resort gardens, pathways, and turf lawns in the eastern coast.',
                url: 'projects',
                image: 'assets/images/projects/sunaqua.jpg',
                tags: 'sun aqua pasikudah resort gardens beachfront east coast'
            },
            {
                title: 'MAS Thurulie Thulhiriya (Project)',
                category: 'Project',
                desc: 'World-renowned eco-friendly green manufacturing facility landscape grounds.',
                url: 'projects',
                image: 'assets/images/projects/mas_thuruliye.jpg',
                tags: 'mas thurulie thulhiriya eco green manufacturing factory sustainability apparel'
            },
            {
                title: 'MAS Ayathi Biyagama (Project)',
                category: 'Project',
                desc: 'Institutional grounds, open courtyards, and corporate landscaping in Biyagama.',
                url: 'projects',
                image: 'assets/images/projects/mas_ayathi.jpg',
                tags: 'mas ayathi biyagama export zone institutional grounds corporate center'
            },
            {
                title: 'University of Sri Jayewardenepura (Project)',
                category: 'Project',
                desc: 'Expansive educational campus landscaping, tree groves, and student outdoor areas.',
                url: 'projects',
                image: 'assets/images/projects/japura.jpg',
                tags: 'japura university campus nugegoda educational institutional gardens'
            },
            {
                title: 'Floating Market Pettah (Project)',
                category: 'Project',
                desc: 'Waterfront boardwalk landscaping and urban canal rejuvenation in Pettah.',
                url: 'projects',
                image: 'assets/images/projects/floating_market.jpg',
                tags: 'floating market pettah colombo urban waterfront canal boardwalk'
            },

            // Company & About
            {
                title: 'Who We Are (About Us)',
                category: 'About Us',
                desc: 'Leading landscape consultant, design developer & turnkey contractor in Sri Lanka.',
                url: 'about#who-we-are',
                tags: 'who we are about us profile green lanka agri horticulture group overview contractor'
            },
            {
                title: 'Our History & Milestones (2015 - 2026)',
                category: 'About Us',
                desc: 'The journey from CK Homes to Greenlanka Group and global overseas expansions in Dubai & Maldives.',
                url: 'about#our-history',
                tags: 'history timeline chronology 2015 2021 2023 2025 2026 ck homes eco gro dubai overseas'
            },
            {
                title: 'Leadership & Executive Team',
                category: 'Leadership',
                desc: 'Meet Managing Director Channa Kuruppuge, Landscape Architects & Project Managers.',
                url: 'about#our-leadership',
                tags: 'leadership executive team channa kuruppuge dilrukshi wijethunge kishan thrimanna ahamed azeem'
            },
            {
                title: 'Our Strengths & Turnkey Capabilities',
                category: 'About Us',
                desc: '100% turnkey landscape execution, integrated engineering, and dedicated machinery.',
                url: 'about#our-strengths',
                tags: 'strengths capabilities turnkey team engineers architects machinery guarantee'
            },

            // Contact & Inquiries
            {
                title: 'Contact Us & Head Office',
                category: 'Contact',
                desc: 'Reach our team in Kelaniya (Head Office) or Pasyala (Operations Centre) for direct inquiries.',
                url: 'contact',
                tags: 'contact phone email address location kelaniya pasyala head office map directions call'
            },
            {
                title: 'Request a Project Quotation / Consultation',
                category: 'Contact',
                desc: 'Submit your architectural site drawings or request on-site landscape consultation.',
                url: 'contact?subject=Request for Quotation and Consultation',
                tags: 'quotation estimate quote boq consultation inquiry form proposal pricing bid tender'
            },
            {
                title: 'Live Plants & Specimen Trees Export',
                category: 'Export',
                desc: 'Phytosanitary certified plant packing, root-balled tree container shipping worldwide.',
                url: 'export',
                tags: 'export live plants shipping root balled trees overseas foliage international phytosanitary freight'
            }
        ],
        get filteredResults() {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return [];
            const terms = q.split(/\s+/).filter(t => t.length > 0);
            return this.searchItems.filter(item => {
                const searchCorpus = (item.title + ' ' + item.category + ' ' + item.desc + ' ' + (item.tags || '')).toLowerCase();
                return terms.every(term => searchCorpus.includes(term));
            }).slice(0, 8);
        },
        openSearch() {
            this.showSearch = true;
            this.open = false; // close mobile menu drawer if open
            this.$nextTick(() => {
                const el = document.getElementById('global-search-input');
                if (el) el.focus();
            });
        },
        closeSearch() {
            this.showSearch = false;
            this.searchQuery = '';
        },
        selectResult(url) {
            this.closeSearch();
            window.location.href = url;
        },
        handleKeydown(e) {
            if (e.key === 'Enter') {
                const res = this.filteredResults;
                if (res.length > 0) {
                    this.selectResult(res[0].url);
                } else if (this.searchQuery.trim()) {
                    this.selectResult('contact?subject=' + encodeURIComponent('Inquiry regarding: ' + this.searchQuery.trim()));
                }
            }
        },
        handleGlobalKey(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if (this.showSearch) {
                    this.closeSearch();
                } else {
                    this.openSearch();
                }
            }
        }
    };
}
</script>
