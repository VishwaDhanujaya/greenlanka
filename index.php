<?php 
$pageTitle = "Landscape Consultant, Design Developer & Contractor in Sri Lanka";
$metaDesc = "Green Lanka Group (Greenlanka Agri & Horticulture & Greenlanka Overseas Landscaping) is Sri Lanka's leading Landscape Consultant, Design Developer, and Turnkey Landscape Contractor.";
$metaKeywords = "landscape consultant sri lanka, landscape contractor sri lanka, turnkey landscape architecture, green lanka agri, greenlanka overseas landscaping, commercial landscaping, garden design colombo, plant export";
include 'includes/head.php'; 
include 'includes/topbar.php'; 
include 'includes/navbar.php'; 
?>

<!-- Main Content Area -->
<main class="flex-grow overflow-hidden">

    <?php
    $heroSlides = [
        [
            'image' => 'assets/images/home/hero_nature_1.png',
            'tagline' => 'END-TO-END LANDSCAPE CONSULTATION, DESIGN & CONSTRUCTION',
            'title' => 'LANDSCAPE CONSULTANT & CONTRACTOR',
            'subtitle' => 'Discover how our professional landscaping services can enhance your home\'s curb appeal and value.',
            'cta' => 'Explore Landscaping',
            'link' => 'garden-designs'
        ],
        [
            'image' => 'assets/images/home/hero_nature_2.png',
            'tagline' => 'DESIGN DEVELOPMENT & CONTRACTING',
            'title' => 'TURNKEY LANDSCAPE ARCHITECTURE',
            'subtitle' => 'With a dedicated multidisciplinary team of landscape professionals, delivering world-class landscape contracting',
            'cta' => 'View Our Projects',
            'link' => 'projects'
        ],
        [
            'image' => 'assets/images/home/hero_nature_3.png',
            'tagline' => 'END-TO-END LANDSCAPE EXCELLENCE',
            'title' => 'TOTAL OUTDOOR SPACE DEVELOPMENT',
            'subtitle' => 'Guiding clients from visionary concept designs to turnkey landscape contracting across Locally & Internationally',
            'cta' => 'Contact Us Now',
            'link' => 'contact'
        ]
    ];
    ?>

    <!-- Dynamic Header Offset Measurement Script with ResizeObserver -->
    <script>
        function syncHeroViewportHeight() {
            const topbar = document.getElementById('topbar');
            const header = document.getElementById('site-header');
            const topbarH = topbar ? topbar.getBoundingClientRect().height : 0;
            const headerH = header ? header.getBoundingClientRect().height : 0;
            const totalH = Math.round(topbarH + headerH);
            document.documentElement.style.setProperty('--header-total-height', (totalH > 0 ? totalH : 100) + 'px');
        }
        
        // Immediate and reactive listeners
        if (window.ResizeObserver) {
            const ro = new ResizeObserver(() => syncHeroViewportHeight());
            document.addEventListener('DOMContentLoaded', () => {
                const topbar = document.getElementById('topbar');
                const header = document.getElementById('site-header');
                if (topbar) ro.observe(topbar);
                if (header) ro.observe(header);
                syncHeroViewportHeight();
            });
        }
        window.addEventListener('DOMContentLoaded', syncHeroViewportHeight);
        window.addEventListener('load', syncHeroViewportHeight);
        window.addEventListener('resize', syncHeroViewportHeight);
        syncHeroViewportHeight();
    </script>

    <!-- Section: Hero Slider (Dynamic Perfect Viewport Height) -->
    <section id="hero-slider" x-data="{ 
        totalSlides: <?php echo count($heroSlides); ?>,
        activeSlide: 0,
        next() { this.activeSlide = (this.activeSlide + 1) % this.totalSlides },
        prev() { this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides },
        init() {
            setInterval(() => this.next(), 8000);
        }
    }" class="relative w-full bg-brand-dark overflow-hidden flex flex-col justify-center"
       style="height: calc(100vh - var(--header-total-height, 100px)); height: calc(100dvh - var(--header-total-height, 100px)); max-height: calc(100vh - var(--header-total-height, 100px)); max-height: calc(100dvh - var(--header-total-height, 100px));">
        
        <!-- Slides Wrapper -->
        <?php foreach ($heroSlides as $i => $slide): ?>
            <div x-show="activeSlide === <?php echo $i; ?>"
                 x-transition:enter="transition ease-out duration-1000 transform"
                 x-transition:enter-start="opacity-0 scale-105"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-700 transform absolute inset-0"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 bg-cover bg-center <?php echo $i > 0 ? 'hidden' : ''; ?>"
                 :class="{ 'hidden': false }"
                 style="background-image: linear-gradient(to bottom, rgba(15, 35, 22, 0.85) 0%, rgba(15, 35, 22, 0.55) 50%, rgba(10, 20, 13, 0.9) 100%), url('<?php echo $slide['image']; ?>'); <?php if ($i > 0) echo 'display: none;'; ?>">
                
                <!-- Content Overlay with fluid scaling -->
                <div class="h-full w-full max-w-4xl lg:max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center items-center text-center relative z-20 py-2 sm:py-4 my-auto">
                    <?php if (!empty($slide['tagline'])): ?>
                    <span class="text-brand-gold font-bold tracking-[0.2em] sm:tracking-[0.25em] text-[9px] sm:text-xs md:text-sm uppercase mb-1 sm:mb-2 animate-fade-in block">
                        <?php echo $slide['tagline']; ?>
                    </span>
                    <?php endif; ?>
                    
                    <h2 class="text-white text-2xl sm:text-3.5xl md:text-4.5xl lg:text-5.5xl xl:text-6xl font-bold tracking-wide leading-[1.12] sm:leading-[1.1] max-w-4xl uppercase font-display drop-shadow-md">
                        <?php echo $slide['title']; ?>
                    </h2>
                    
                    <div class="h-[2px] bg-brand-gold/60 w-10 sm:w-16 md:w-20 mx-auto my-1.5 sm:my-2.5 md:my-3 animate-pulse"></div>
                    
                    <p class="text-gray-200 text-[11px] sm:text-xs md:text-sm lg:text-base font-light tracking-wide max-w-2xl leading-relaxed font-sans mb-3 sm:mb-5 md:mb-6 drop-shadow-sm px-2 line-clamp-3 sm:line-clamp-none">
                        <?php echo $slide['subtitle']; ?>
                    </p>
                    
                    <div class="flex justify-center">
                        <a href="<?php echo $slide['link']; ?>" 
                           class="inline-flex items-center gap-2 bg-brand-gold hover:bg-white text-brand-dark hover:text-brand-primary font-bold text-[11px] sm:text-xs md:text-sm px-4 py-2 sm:px-6 sm:py-3 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-0.5 group/btn">
                            <span><?php echo $slide['cta']; ?></span>
                            <svg class="w-3.5 h-3.5 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Slider Navigation Controls -->
        <!-- Left Arrow -->
        <button @click="prev()" class="absolute left-2 sm:left-4 md:left-6 top-1/2 -translate-y-1/2 w-7 h-7 sm:w-10 sm:h-10 rounded-full border border-white/20 text-white flex items-center justify-center hover:bg-white hover:text-brand-dark hover:border-white transition-all duration-300 focus:outline-none z-30 bg-black/20 hover:scale-105" aria-label="Previous Slide">
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        </button>
        <!-- Right Arrow -->
        <button @click="next()" class="absolute right-2 sm:right-4 md:right-6 top-1/2 -translate-y-1/2 w-7 h-7 sm:w-10 sm:h-10 rounded-full border border-white/20 text-white flex items-center justify-center hover:bg-white hover:text-brand-dark hover:border-white transition-all duration-300 focus:outline-none z-30 bg-black/20 hover:scale-105" aria-label="Next Slide">
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
        </button>

        <!-- Slide Indicators (Luxury Line Style) -->
        <div class="absolute bottom-2.5 sm:bottom-4 md:bottom-5 left-0 right-0 flex justify-center gap-2 sm:gap-3 z-30">
            <?php for ($i = 0; $i < count($heroSlides); $i++): ?>
                <button @click="activeSlide = <?php echo $i; ?>" 
                        class="h-1 rounded-full transition-all duration-500 focus:outline-none" 
                        :class="activeSlide === <?php echo $i; ?> ? 'w-6 sm:w-8 md:w-10 bg-brand-gold' : 'w-3 sm:w-4 md:w-5 bg-white/30 hover:bg-white/60'"></button>
            <?php endfor; ?>
        </div>
    </section>

    <!-- Section: About Brief ("Largest Root Balled Tree Supplier") -->
    <section id="about" class="py-24 bg-white relative overflow-hidden">
        <!-- Subtle leaf watermark background -->
        <div class="absolute right-0 top-10 opacity-[0.03] pointer-events-none transform translate-x-12 select-none">
            <svg class="w-96 h-96 text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                
                <!-- Left Column (Editorial Text & Callout) -->
                <div class="lg:col-span-6 space-y-8">
                    <div class="space-y-3">
                        <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">WELCOME TO GREENLANKA</span>
                        <h1 class="text-3.5xl sm:text-4.5xl lg:text-5xl font-bold text-brand-dark leading-[1.15] font-display">
                            Landscape <br>
                            <span class="font-accent text-brand-accent italic font-normal">Consultant, Design Developer</span> & Contractor
                        </h1>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-24 mt-4 object-contain">
                    </div>
                    
                    <p class="text-gray-600 text-base md:text-lg leading-relaxed font-light">
                        GREENLANKA AGRI & HORTICULTURE (PVT) LTD is Sri Lanka’s premier authority in total outdoor environment creation. Operating as a Professional <strong>Landscape Consultant</strong>, visionary <strong>Design Developer</strong>, and turnkey <strong>Landscape Contractor</strong>.
                    </p>
                    
                    <!-- Callout Accent Box (Luxury Green Card) -->
                    <div class="flex items-start gap-5 bg-gradient-to-br from-brand-primary to-brand-dark text-white p-7 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex-shrink-0 w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-brand-gold shadow-inner">
                            <!-- Premium badge icon -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0110 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0114 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg text-brand-light mb-1">Our Core Pillars</h4>
                            <p class="text-xs text-brand-subtle leading-relaxed font-light italic">
                                &ldquo;Strategic Landscape Consultancy • Visionary Design Development • Master Turnkey Contracting&rdquo;
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Overlapping Frames & Stat Badge) -->
                <div class="lg:col-span-6 relative flex justify-center">
                    <!-- Background Decorative Frame -->
                    <div class="absolute -inset-2 sm:-inset-4 bg-brand-light rounded-2xl transform rotate-2 z-0 border border-brand-primary/10 shadow-lg"></div>
                    <div class="absolute -inset-1 sm:-inset-2 border-2 border-brand-gold/30 rounded-2xl transform -rotate-1 z-0 pointer-events-none"></div>
                    
                    <!-- Main Image Frame -->
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-white hover:scale-[1.01] transition-transform duration-500 w-full">
                        <img src="assets\images\home\welcome.jpg" alt="Landscape Architecture & Development" class="w-full h-[480px] sm:h-[500px] object-cover">
                        
                        <!-- Floating Glassmorphic Stat & Strengths Badge -->
                        <div class="absolute bottom-5 left-5 right-5 bg-white/95 backdrop-blur-md p-5 sm:p-6 rounded-2xl shadow-2xl border border-white/40 transition-all duration-300">
                            <div class="flex items-center gap-3.5 pb-3 border-b border-gray-100">
                                <div class="w-10 h-10 bg-brand-primary/10 rounded-xl flex items-center justify-center text-brand-primary flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <span class="text-brand-primary font-bold text-xl sm:text-2xl tracking-tight block font-display leading-none mb-1">Why Choose Us?</span>
                                    <span class="text-gray-500 text-[10px] font-bold tracking-wider uppercase block leading-none">Landscape Development</span>
                                </div>
                            </div>
                            
                            <!-- 4 Main Strengths Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2.5 pt-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-brand-accent flex-shrink-0"></span>
                                    <span class="text-xs font-semibold text-brand-dark">Professional Team Services</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-brand-accent flex-shrink-0"></span>
                                    <span class="text-xs font-semibold text-brand-dark">Quality End Result</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-brand-accent flex-shrink-0"></span>
                                    <span class="text-xs font-semibold text-brand-dark">On-Time Services</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-brand-accent flex-shrink-0"></span>
                                    <span class="text-xs font-semibold text-brand-dark">Trusted After Sales Services</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section: Core Services & Specialties -->
    <section id="services" class="py-24 bg-brand-surface border-t border-b border-gray-100 relative overflow-hidden">
        <!-- Ambient decorative blur background -->
        <div class="absolute -right-64 top-1/4 w-128 h-128 bg-brand-subtle/30 rounded-full filter blur-3xl pointer-events-none"></div>
        <div class="absolute -left-64 bottom-1/4 w-128 h-128 bg-brand-light/40 rounded-full filter blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            
            <div class="mb-16">
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">LANDSCAPING ENGINEERING & CONSULTANCY</span>
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">OUR CORE SERVICES</h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
                <p class="text-gray-500 text-sm sm:text-base leading-relaxed font-light max-w-2xl mx-auto mt-4">
                    Providing end-to-end technical mastery from preliminary environmental consultation and landscape architecture to BOQ cost engineering, civil earthworks, and global logistics.
                </p>
            </div>

            <!-- Core Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left">
                
                <!-- 1. Landscape Consultation -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary group-hover:bg-brand-primary group-hover:text-white transition-all duration-300 shadow-inner">
                                <!-- Compass / Advisory Icon -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 9.192-9.192 3.536 3.536-9.192 9.192-3.536z"/>
                                </svg>
                            </div>
                            <span class="bg-brand-primary/10 text-brand-primary text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">
                                Strategic Advisory
                            </span>
                        </div>
                        <h3 class="font-display font-bold text-xl text-brand-dark group-hover:text-brand-primary transition-colors duration-300">
                            Landscape Consultation
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">
                            Comprehensive site assessments, ecological analysis, soil composition optimization, and strategic environmental guidance for developers, architects, and estate owners.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-gray-50 flex items-center justify-between">
                        <a href="contact?subject=Inquiry about Landscape Consultation" class="inline-flex items-center gap-2 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary uppercase transition-colors">
                            <span>Inquire Now</span>
                            <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 2. Landscape Architecture & Design -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary group-hover:bg-brand-primary group-hover:text-white transition-all duration-300 shadow-inner">
                                <!-- Architecture / Design Icon -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/>
                                </svg>
                            </div>
                            <span class="bg-brand-gold/20 text-brand-dark text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">
                                Design Development
                            </span>
                        </div>
                        <h3 class="font-display font-bold text-xl text-brand-dark group-hover:text-brand-primary transition-colors duration-300">
                            Landscape Architecture & Design
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">
                            Visionary 2D/3D master plans, spatial layout development, water features, luxury courtyard concepts, and bespoke outdoor living environments that harmonize with architecture.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-gray-50 flex items-center justify-between">
                        <a href="garden-designs" class="inline-flex items-center gap-2 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary uppercase transition-colors">
                            <span>View Designs</span>
                            <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 3. BOQ and Quotations -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary group-hover:bg-brand-primary group-hover:text-white transition-all duration-300 shadow-inner">
                                <!-- QS / Calculator / Document Icon -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                            </div>
                            <span class="bg-brand-primary/10 text-brand-primary text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">
                                Cost Engineering & QS
                            </span>
                        </div>
                        <h3 class="font-display font-bold text-xl text-brand-dark group-hover:text-brand-primary transition-colors duration-300">
                            BOQ and Quotations
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">
                            Accurate quantity take-offs, transparent itemized Bill of Quantities (BOQ), tender valuation, cost engineering, and competitive commercial project estimation.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-gray-50 flex items-center justify-between">
                        <a href="contact?subject=Request for BOQ and Quotations" class="inline-flex items-center gap-2 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary uppercase transition-colors">
                            <span>Request Quote</span>
                            <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 4. Landscape Civil Work & Earthworks -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary group-hover:bg-brand-primary group-hover:text-white transition-all duration-300 shadow-inner">
                                <!-- Civil / Earthworks / Construction Icon -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.67 2.67 0 0021 17.25l-5.83-5.83M11.42 15.17l2.496-3.03c.315-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.07a4.5 4.5 0 004.486-6.32l-3.27 3.27-2.5-2.5 3.27-3.27a4.5 4.5 0 00-6.32 4.486c.118.58.094 1.193-.07 1.743"/>
                                </svg>
                            </div>
                            <span class="bg-brand-primary/10 text-brand-primary text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">
                                Civil Engineering
                            </span>
                        </div>
                        <h3 class="font-display font-bold text-xl text-brand-dark group-hover:text-brand-primary transition-colors duration-300">
                            Landscape Civil Work & Earthworks
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">
                            Ground contouring, retaining walls, hardscaping, pathway construction, site grading, outdoor drainage networks, and heavy specimen tree transplantation.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-gray-50 flex items-center justify-between">
                        <a href="contact?subject=Inquiry about Landscape Civil Work" class="inline-flex items-center gap-2 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary uppercase transition-colors">
                            <span>Inquire Now</span>
                            <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 5. Landscape Irrigation -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary group-hover:bg-brand-primary group-hover:text-white transition-all duration-300 shadow-inner">
                                <!-- Irrigation / Water Drops Icon -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                                </svg>
                            </div>
                            <span class="bg-brand-primary/10 text-brand-primary text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">
                                Hydraulic Systems
                            </span>
                        </div>
                        <h3 class="font-display font-bold text-xl text-brand-dark group-hover:text-brand-primary transition-colors duration-300">
                            Landscape Irrigation
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">
                            Automated drip and pop-up sprinkler networks, computerized zone control, hydraulic pressure optimization, rainwater recycling, and water-efficient irrigation management.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-gray-50 flex items-center justify-between">
                        <a href="maintenance" class="inline-flex items-center gap-2 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary uppercase transition-colors">
                            <span>Learn More</span>
                            <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 6. Landscape Management & Maintenance -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 bg-brand-subtle rounded-2xl flex items-center justify-center text-brand-primary group-hover:bg-brand-primary group-hover:text-white transition-all duration-300 shadow-inner">
                                <!-- Botanical Maintenance / Plant Care Icon -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18C8.5 3 5.5 5.5 5.5 9c0 2.5 1.5 4.5 4 5.5V21M12 3c3.5 0 6.5 2.5 6.5 6 0 2.5-1.5 4.5-4 5.5V21"/>
                                </svg>
                            </div>
                            <span class="bg-brand-gold/20 text-brand-dark text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">
                                Contracting & Care
                            </span>
                        </div>
                        <h3 class="font-display font-bold text-xl text-brand-dark group-hover:text-brand-primary transition-colors duration-300">
                            Landscape Management & Maintenance
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">
                            Scheduled horticultural care, lawn dressing and turf manicuring, topiary pruning, organic soil fertilization, pest control, and lifetime property vitality preservation.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-gray-50 flex items-center justify-between">
                        <a href="maintenance" class="inline-flex items-center gap-2 text-xs font-bold tracking-widest text-brand-accent group-hover:text-brand-primary uppercase transition-colors">
                            <span>Maintenance Care</span>
                            <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 7. Export and Overseas Landscaping Works -->
                <div class="group bg-gradient-to-br from-brand-dark to-[#163824] text-white rounded-3xl p-8 border border-brand-primary/20 shadow-xl hover:shadow-2xl hover:border-brand-gold/50 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col justify-between relative overflow-hidden md:col-span-2 lg:col-span-3">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    <!-- Ambient Glow -->
                    <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-brand-accent/20 rounded-full filter blur-3xl pointer-events-none"></div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center relative z-10">
                        <div class="lg:col-span-8 space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-brand-gold flex-shrink-0 shadow-inner">
                                    <!-- Globe / Export Logistics Icon -->
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253"/>
                                    </svg>
                                </div>
                                <span class="bg-brand-gold/20 text-brand-gold border border-brand-gold/30 text-[10px] font-bold tracking-wider uppercase px-3 py-1 rounded-full">
                                    International Distribution
                                </span>
                            </div>
                            <h3 class="font-display font-bold text-2xl text-white group-hover:text-brand-gold transition-colors duration-300">
                                Export and Overseas Landscaping Works
                            </h3>
                            <p class="text-xs sm:text-sm text-gray-300 font-light leading-relaxed max-w-2xl">
                                Specialized packing and global shipment of specimen root-balled trees and tropical flora by sea and air freight. Delivering turnkey landscaping consultation and contracting across the Middle East, Maldives, and overseas destinations.
                            </p>
                        </div>
                        <div class="lg:col-span-4 flex lg:justify-end">
                            <a href="export" class="inline-flex items-center gap-2.5 px-7 py-3.5 bg-brand-gold hover:bg-white text-brand-dark font-bold text-xs tracking-widest uppercase rounded-full shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                                <span>Export Details</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section: Catalogue CTA -->
    <section class="py-16 bg-gradient-to-r from-brand-dark via-brand-primary to-brand-dark text-white relative overflow-hidden border-y border-brand-gold/20 shadow-2xl">
        <!-- Floating abstract ambient glow circle -->
        <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-brand-accent/20 rounded-full filter blur-3xl pointer-events-none"></div>
        <div class="absolute -left-16 -top-16 w-64 h-64 bg-brand-gold/10 rounded-full filter blur-3xl pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
                
                <div class="flex items-center gap-5 text-center lg:text-left flex-col md:flex-row">
                    <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-brand-gold flex-shrink-0 shadow-inner">
                        <!-- Leaf/Sprout Icon SVG -->
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18C8.5 3 5.5 5.5 5.5 9c0 2.5 1.5 4.5 4 5.5V21M12 3c3.5 0 6.5 2.5 6.5 6 0 2.5-1.5 4.5-4 5.5V21"></path>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-2xl font-bold font-display uppercase tracking-widest text-brand-light">END-TO-END LANDSCAPE CONSULTATION, DESIGN & CONSTRUCTION</h3>
                        <p class="text-brand-subtle text-sm font-light max-w-xl">Discover how our professional landscaping services can enhance your home's curb appeal and value.</p>
                    </div>
                </div>

                <div class="flex-shrink-0 w-full lg:w-auto flex justify-center">
                    <a href="contact" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4 border border-brand-gold bg-brand-gold hover:bg-white hover:text-brand-dark hover:border-white text-brand-dark font-bold text-xs tracking-widest uppercase rounded-full shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        <span>Consult With Us</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Section: Recent Projects -->
    <section id="projects" x-data="{ 
        open: false, 
        activeImage: '',
        currentIndex: 0,
        projects: [
            {
                title: 'Water Garden',
                subtitle: 'Water Garden - Sigiriya',
                tag: 'Resort Landscape',
                image: 'assets/images/projects/watergarden_sigiriya.jpg'
            },
            {
                title: 'Anilana Nilaveli',
                subtitle: 'Anilana - Nilaveli',
                tag: 'Coastal Gardening',
                image: 'assets/images/projects/nilaweli.jpg'
            },
            {
                title: 'Port City',
                subtitle: 'Port City - Colombo',
                tag: 'Urban Park Development',
                image: 'assets/images/projects/port_city.jpg'
            },
            {
                title: 'Sun Aqua',
                subtitle: 'Sun Aqua - Pasikudah',
                tag: 'Resort Gardens',
                image: 'assets/images/projects/sunaqua.jpg'
            },
            {
                title: 'Movenpick',
                subtitle: 'Movenpick - Colombo',
                tag: 'Urban Vertical Garden',
                image: 'assets/images/projects/movenpick.jpg'
            },
            {
                title: 'MAS Thurulie',
                subtitle: 'MAS THURULIE - THULHIRIYA',
                tag: 'Eco Manufacturing Site',
                image: 'assets/images/projects/mas_thuruliye.jpg'
            }
        ],
        next() {
            const visible = window.innerWidth >= 768 ? 3 : 1;
            this.currentIndex = (this.currentIndex + 1) > (this.projects.length - visible) ? 0 : this.currentIndex + 1;
        },
        prev() {
            const visible = window.innerWidth >= 768 ? 3 : 1;
            this.currentIndex = (this.currentIndex - 1) < 0 ? (this.projects.length - visible) : this.currentIndex - 1;
        }
    }" class="py-24 bg-white border-b border-gray-100 overflow-hidden relative">
        <!-- Background circular blur element -->
        <div class="absolute -left-32 top-1/2 -translate-y-1/2 w-96 h-96 bg-brand-subtle/30 rounded-full filter blur-3xl pointer-events-none"></div>
        <div class="absolute -right-32 top-0 w-96 h-96 bg-brand-light/40 rounded-full filter blur-3xl pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="flex flex-col md:flex-row items-center justify-between mb-16">
                <div class="text-center md:text-left space-y-1">
                    <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">EXPLORE PROJECTS</span>
                    <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark font-display uppercase tracking-wider">OUR RECENT PROJECTS</h2>
                    <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mt-4 mx-auto md:mx-0 object-contain">
                    <p class="text-gray-500 text-sm sm:text-base leading-relaxed font-light max-w-xl mt-3">
                        Showcasing iconic resort landscapes, urban spaces, and private residential developments delivered across Sri Lanka.
                    </p>
                </div>
                
                <!-- Navigation Buttons -->
                <div class="flex gap-3 mt-6 md:mt-0">
                    <button id="project-prev" @click="prev()" class="w-12 h-12 rounded-full border border-brand-primary/20 text-brand-primary hover:bg-brand-primary hover:text-white transition-all duration-300 flex items-center justify-center focus:outline-none hover:shadow-lg" aria-label="Previous Project">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </button>
                    <button id="project-next" @click="next()" class="w-12 h-12 rounded-full border border-brand-primary/20 text-brand-primary hover:bg-brand-primary hover:text-white transition-all duration-300 flex items-center justify-center focus:outline-none hover:shadow-lg" aria-label="Next Project">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                </div>
            </div>

            <!-- Projects Carousel Slider -->
            <div class="overflow-hidden -mx-4">
                <div class="flex transition-transform duration-500 ease-out"
                     :style="`transform: translateX(-${currentIndex * (100 / (window.innerWidth >= 768 ? 3 : 1))}%);`"
                     class="w-full">
                    
                    <template x-for="project in projects" :key="project.title">
                        <div class="w-full md:w-1/3 flex-shrink-0 px-4">
                            <div @click="activeImage = project.image; open = true" class="group relative rounded-2xl overflow-hidden shadow-lg h-[420px] border border-gray-200/20 hover:shadow-2xl transition-all duration-500 cursor-pointer transform hover:-translate-y-1.5">
                                <img :src="project.image" :alt="project.title" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/95 via-brand-dark/45 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 right-6 text-left flex items-end justify-between gap-4">
                                    <div class="space-y-1">
                                        <span class="text-brand-gold text-[10px] font-bold uppercase tracking-[0.2em] block" x-text="project.tag"></span>
                                        <h3 class="text-white font-bold text-xl md:text-2xl font-display group-hover:text-brand-gold transition-colors duration-300" x-text="project.title"></h3>
                                        <p class="text-gray-300 text-xs font-light tracking-wide" x-text="project.subtitle"></p>
                                    </div>
                                    <div class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 group-hover:bg-brand-gold group-hover:text-brand-dark group-hover:border-brand-gold transition-all duration-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                </div>
            </div>

        </div>

        <!-- Lightbox Modal -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @keydown.escape.window="open = false"
             class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4 sm:p-8 backdrop-blur-sm"
             style="display: none;">
            
            <!-- Close button -->
            <button @click="open = false" class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors duration-200 z-50 bg-white/10 hover:bg-white/20 p-2.5 rounded-full focus:outline-none" aria-label="Close modal">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Backdrop clickable area -->
            <div class="absolute inset-0 z-0" @click="open = false"></div>

            <!-- Modal Content (Image) -->
            <div class="relative z-10 max-w-5xl max-h-[85vh] overflow-hidden flex items-center justify-center"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="scale-95 opacity-0"
                 x-transition:enter-end="scale-100 opacity-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="scale-100 opacity-100"
                 x-transition:leave-end="scale-95 opacity-0">
                <img :src="activeImage" alt="Full screen preview" class="max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl border border-white/10">
            </div>
        </div>
    </section>

    <!-- Section: Services Gallery -->
    <section id="gallery" x-data="{ open: false, activeImage: '' }" class="py-24 bg-brand-surface border-t border-gray-100 relative overflow-hidden">
        <!-- Ambient decorative glow elements -->
        <div class="absolute -right-48 top-1/4 w-96 h-96 bg-brand-subtle/40 rounded-full filter blur-3xl pointer-events-none"></div>
        <div class="absolute -left-48 bottom-1/4 w-96 h-96 bg-brand-light/50 rounded-full filter blur-3xl pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            
            <div class="mb-16">
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">OUR GALLERY</span>
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">SERVICES GALLERY</h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
                <p class="text-gray-500 text-sm sm:text-base leading-relaxed font-light max-w-2xl mx-auto mt-4">
                    A visual curation of our living landscapes, master hardscapes, environmental earthworks, and signature outdoor creations.
                </p>
            </div>

            <!-- Bento Grid 5-item collage (Clean image showcase, no text overlays) -->
            <div class="grid grid-cols-1 sm:grid-cols-6 gap-6 max-w-6xl mx-auto mt-16">
                 
                 <!-- Gallery Item 1: Service 1 (Large Featured) -->
                <div @click="activeImage = 'assets/images/home/services-1.jpg'; open = true" class="sm:col-span-3 sm:row-span-2 group relative rounded-[32px] overflow-hidden shadow-md hover:shadow-[0_20px_50px_rgba(44,94,59,0.15)] h-80 sm:h-full border-2 border-transparent hover:border-brand-gold/40 transition-all duration-500 cursor-pointer bg-gray-50 before:absolute before:inset-0 before:-translate-x-full hover:before:translate-x-full before:bg-gradient-to-r before:from-transparent before:via-white/30 before:to-transparent before:transition-transform before:duration-1000 before:z-10">
                    <img src="assets/images/home/services-1.jpg" alt="Greenlanka Service 1" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></div>
                </div>

                 <!-- Gallery Item 2: Service 2 -->
                <div @click="activeImage = 'assets/images/home/services-2.jpg'; open = true" class="sm:col-span-3 group relative rounded-[32px] overflow-hidden shadow-md hover:shadow-[0_20px_50px_rgba(44,94,59,0.15)] h-72 sm:h-[260px] border-2 border-transparent hover:border-brand-gold/40 transition-all duration-500 cursor-pointer bg-gray-50 before:absolute before:inset-0 before:-translate-x-full hover:before:translate-x-full before:bg-gradient-to-r before:from-transparent before:via-white/30 before:to-transparent before:transition-transform before:duration-1000 before:z-10">
                    <img src="assets/images/home/services-2.jpg" alt="Greenlanka Service 2" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></div>
                </div>

                 <!-- Gallery Item 3: Service 3 -->
                <div @click="activeImage = 'assets/images/home/services-3.jpg'; open = true" class="sm:col-span-2 lg:col-span-1 group relative rounded-[32px] overflow-hidden shadow-md hover:shadow-[0_20px_50px_rgba(44,94,59,0.15)] h-72 sm:h-[260px] border-2 border-transparent hover:border-brand-gold/40 transition-all duration-500 cursor-pointer bg-gray-50 before:absolute before:inset-0 before:-translate-x-full hover:before:translate-x-full before:bg-gradient-to-r before:from-transparent before:via-white/30 before:to-transparent before:transition-transform before:duration-1000 before:z-10">
                    <img src="assets/images/home/services-3.jpg" alt="Greenlanka Service 3" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></div>
                </div>

                 <!-- Gallery Item 4: Service 4 -->
                <div @click="activeImage = 'assets/images/home/services-4.jpg'; open = true" class="sm:col-span-2 lg:col-span-1 group relative rounded-[32px] overflow-hidden shadow-md hover:shadow-[0_20px_50px_rgba(44,94,59,0.15)] h-72 sm:h-[260px] border-2 border-transparent hover:border-brand-gold/40 transition-all duration-500 cursor-pointer bg-gray-50 before:absolute before:inset-0 before:-translate-x-full hover:before:translate-x-full before:bg-gradient-to-r before:from-transparent before:via-white/30 before:to-transparent before:transition-transform before:duration-1000 before:z-10">
                    <img src="assets/images/home/services-4.jpg" alt="Greenlanka Service 4" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></div>
                </div>

                 <!-- Gallery Item 5: Service 5 -->
                <div @click="activeImage = 'assets/images/home/services-05-min.jpg'; open = true" class="sm:col-span-2 lg:col-span-1 group relative rounded-[32px] overflow-hidden shadow-md hover:shadow-[0_20px_50px_rgba(44,94,59,0.15)] h-72 sm:h-[260px] border-2 border-transparent hover:border-brand-gold/40 transition-all duration-500 cursor-pointer bg-gray-50 before:absolute before:inset-0 before:-translate-x-full hover:before:translate-x-full before:bg-gradient-to-r before:from-transparent before:via-white/30 before:to-transparent before:transition-transform before:duration-1000 before:z-10">
                    <img src="assets/images/home/services-05-min.jpg" alt="Greenlanka Service 5" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></div>
                </div>

            </div>
        </div>

        <!-- Lightbox Modal -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @keydown.escape.window="open = false"
             class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4 sm:p-8 backdrop-blur-sm"
             style="display: none;">
            
            <!-- Close button -->
            <button @click="open = false" class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors duration-200 z-50 bg-white/10 hover:bg-white/20 p-2.5 rounded-full focus:outline-none" aria-label="Close modal">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Backdrop clickable area -->
            <div class="absolute inset-0 z-0" @click="open = false"></div>

            <!-- Modal Content (Image) -->
            <div class="relative z-10 max-w-5xl max-h-[85vh] overflow-hidden flex items-center justify-center"
                 x-show="open"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="scale-95 opacity-0"
                 x-transition:enter-end="scale-100 opacity-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="scale-100 opacity-100"
                 x-transition:leave-end="scale-95 opacity-0">
                <img :src="activeImage" alt="Full screen preview" class="max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl border border-white/10">
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
