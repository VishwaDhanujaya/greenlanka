<?php 
$pageTitle = "Home";
include 'includes/head.php'; 
include 'includes/topbar.php'; 
include 'includes/navbar.php'; 
?>

<!-- Main Content Area -->
<main class="flex-grow overflow-hidden">

    <!-- Section: Hero Slider -->
    <section x-data="{ 
        slides: [
            {
                image: 'assets/images/home/hero_nature_1.png',
                tagline: '',
                title: 'GREENLANKA',
                subtitle: 'One stop for total garden solutions',
                cta: 'Explore Products',
                link: '#products'
            },
            {
                image: 'assets/images/home/hero_nature_2.png',
                tagline: '',
                title: '82 ACRES OF NURSERY LAND',
                subtitle: 'With a workforce of 160 personnel, our owned Nurseries are across 82 acres of land',
                cta: 'View Our Projects',
                link: '#projects'
            },
            {
                image: 'assets/images/home/hero_nature_3.png',
                tagline: '',
                title: 'OVER 25 YEARS OF SERVICE EXCELLENCE',
                subtitle: 'We have served local & foreign Happy customers over the past 25 years',
                cta: 'Contact Us Now',
                link: '#about'
            }
        ],
        activeSlide: 0,
        next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length },
        prev() { this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length },
        init() {
            setInterval(() => this.next(), 8000);
        }
    }" class="relative h-[550px] md:h-[750px] bg-brand-dark overflow-hidden">
        
        <!-- Slides Wrapper -->
        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="activeSlide === index"
                 x-transition:enter="transition ease-out duration-1000 transform"
                 x-transition:enter-start="opacity-0 scale-105"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-700 transform absolute inset-0"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 bg-cover bg-center"
                 :style="`background-image: linear-gradient(to bottom, rgba(15, 35, 22, 0.85) 0%, rgba(15, 35, 22, 0.55) 50%, rgba(10, 20, 13, 0.9) 100%), url('${slide.image}');`"
                 style="display: none;">
                
                <!-- Content Overlay -->
                <div class="h-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center items-center text-center relative z-20">
                    <span x-show="slide.tagline" x-text="slide.tagline"
                          class="text-brand-gold font-bold tracking-[0.3em] text-xs sm:text-sm uppercase mb-4 animate-fade-in block">
                    </span>
                    <h1 class="text-white text-4xl sm:text-6xl md:text-7xl font-bold tracking-wide leading-[1.1] max-w-4xl uppercase font-display drop-shadow-md">
                        <span x-text="slide.title"></span>
                    </h1>
                    <div class="h-[2px] bg-brand-gold/60 w-24 mx-auto my-6 animate-pulse"></div>
                    <p class="text-gray-200 text-base sm:text-xl md:text-2xl font-light tracking-wide max-w-3xl leading-relaxed font-sans mb-10 drop-shadow-sm">
                        <span x-text="slide.subtitle"></span>
                    </p>
                    <div class="flex justify-center">
                        <a :href="slide.link" 
                           class="inline-flex items-center gap-3 bg-brand-gold hover:bg-white text-brand-dark hover:text-brand-primary font-bold px-8 py-4 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-0.5 group/btn">
                            <span x-text="slide.cta"></span>
                            <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </template>

        <!-- Slider Navigation Controls -->
        <!-- Left Arrow -->
        <button @click="prev()" class="absolute left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full border border-white/20 text-white flex items-center justify-center hover:bg-white hover:text-brand-dark hover:border-white transition-all duration-300 focus:outline-none z-30 bg-black/10 hover:scale-105" aria-label="Previous Slide">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        </button>
        <!-- Right Arrow -->
        <button @click="next()" class="absolute right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full border border-white/20 text-white flex items-center justify-center hover:bg-white hover:text-brand-dark hover:border-white transition-all duration-300 focus:outline-none z-30 bg-black/10 hover:scale-105" aria-label="Next Slide">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
        </button>

        <!-- Slide Indicators (Luxury Line Style) -->
        <div class="absolute bottom-12 left-0 right-0 flex justify-center gap-3.5 z-30">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="activeSlide = index" 
                        class="h-1 rounded-full transition-all duration-500 focus:outline-none" 
                        :class="activeSlide === index ? 'w-10 bg-brand-gold' : 'w-5 bg-white/30 hover:bg-white/60'"></button>
            </template>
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
                        <h2 class="text-3.5xl sm:text-4.5xl lg:text-5xl font-bold text-brand-dark leading-[1.15] font-display">
                            Greenlanka is the <br>
                            <span class="font-accent text-brand-accent italic font-normal">Largest Root Balled</span> Tree Supplier in Sri Lanka
                        </h2>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-24 mt-4 object-contain">
                    </div>
                    
                    <p class="text-gray-600 text-base md:text-lg leading-relaxed font-light">
                        We are armed with our owned nurseries across 82 acres and over 160 workforce enabling us to positioned as Sri Lanka’s largest supplier of widest varieties of Root balled trees, Ground covers & other plants. Over 25 years we have served clients from private residences owners to mega developers and delivered outdoor spaces with 100% guaranteed satisfaction.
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
                            <h4 class="font-bold text-lg text-brand-light mb-1">Our Brand Goal</h4>
                            <p class="text-xs text-brand-subtle leading-relaxed font-light italic">
                                &ldquo;Our goal is to add real value by creating greener environments where people can thrive&rdquo;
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
                        <img src="assets\images\home\welcome.jpg" alt="Root Balled Tree Plantation" class="w-full h-[450px] object-cover">
                        
                        <!-- Floating Glassmorphic Stat Badge -->
                        <div class="absolute bottom-6 left-6 right-6 sm:right-auto bg-white/90 backdrop-blur-md px-6 py-4 rounded-2xl shadow-2xl border border-white/20 flex items-center gap-4 hover:scale-105 transition-transform duration-300">
                            <div class="w-10 h-10 bg-brand-primary/10 rounded-xl flex items-center justify-center text-brand-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 3v18M3 12h18"/></svg>
                            </div>
                            <div>
                                <span class="text-brand-primary font-bold text-2xl tracking-tight block font-display leading-none mb-1">82+ Acres</span>
                                <span class="text-gray-500 text-[10px] font-bold tracking-wider uppercase block leading-none">Owned Nurseries stock</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section: Product Categories (Circular cards) -->
    <section id="products" class="py-24 bg-[#f9fbf9] border-t border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <div class="mb-16">
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">WHAT WE DO</span>
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">OUR PRODUCTS</h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12 max-w-5xl mx-auto">
                
                <!-- Category 1: Plants -->
                <div class="group flex flex-col items-center cursor-pointer">
                    <div class="p-2 rounded-full border border-gray-200/80 group-hover:border-brand-gold/60 transition-all duration-500 transform group-hover:scale-105">
                        <div class="relative w-36 h-36 sm:w-44 sm:h-44 rounded-full overflow-hidden border border-white shadow-md group-hover:shadow-2xl transition-all duration-500">
                            <img src="assets/images/products/nursery_plants.jpg" alt="Plants" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                        </div>
                    </div>
                    <h3 class="mt-6 font-bold text-xs sm:text-sm tracking-widest uppercase text-brand-dark group-hover:text-brand-accent transition-colors duration-300 font-display">Plants</h3>
                </div>

                <!-- Category 2: Furniture -->
                <div class="group flex flex-col items-center cursor-pointer">
                    <div class="p-2 rounded-full border border-gray-200/80 group-hover:border-brand-gold/60 transition-all duration-500 transform group-hover:scale-105">
                        <div class="relative w-36 h-36 sm:w-44 sm:h-44 rounded-full overflow-hidden border border-white shadow-md group-hover:shadow-2xl transition-all duration-500">
                            <img src="https://images.unsplash.com/photo-1581428982868-e410dd047a90?w=500&auto=format&fit=crop&q=80" alt="Furniture" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                        </div>
                    </div>
                    <h3 class="mt-6 font-bold text-xs sm:text-sm tracking-widest uppercase text-brand-dark group-hover:text-brand-accent transition-colors duration-300 font-display">Furniture</h3>
                </div>

                <!-- Category 3: Pots -->
                <div class="group flex flex-col items-center cursor-pointer">
                    <div class="p-2 rounded-full border border-gray-200/80 group-hover:border-brand-gold/60 transition-all duration-500 transform group-hover:scale-105">
                        <div class="relative w-36 h-36 sm:w-44 sm:h-44 rounded-full overflow-hidden border border-white shadow-md group-hover:shadow-2xl transition-all duration-500">
                            <img src="assets/images/products/cement_garden.jpg" alt="Pots" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                        </div>
                    </div>
                    <h3 class="mt-6 font-bold text-xs sm:text-sm tracking-widest uppercase text-brand-dark group-hover:text-brand-accent transition-colors duration-300 font-display">Pots</h3>
                </div>

                <!-- Category 4: Pebbles & Paving -->
                <div class="group flex flex-col items-center cursor-pointer">
                    <div class="p-2 rounded-full border border-gray-200/80 group-hover:border-brand-gold/60 transition-all duration-500 transform group-hover:scale-105">
                        <div class="relative w-36 h-36 sm:w-44 sm:h-44 rounded-full overflow-hidden border border-white shadow-md group-hover:shadow-2xl transition-all duration-500">
                            <img src="assets/images/products/pebbles_stepping.jpg" alt="Pebbles & Paving" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                        </div>
                    </div>
                    <h3 class="mt-6 font-bold text-xs sm:text-sm tracking-widest uppercase text-brand-dark group-hover:text-brand-accent transition-colors duration-300 font-display">Pebbles & Paving</h3>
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
                        <h3 class="text-2xl font-bold font-display uppercase tracking-widest text-brand-light">YOUR GREENERY PARTNER</h3>
                        <p class="text-brand-subtle text-sm font-light max-w-xl">As the one stop garden shop we deliver a unique portfolio of widest varieties of plants, trees, turf, garden accessories and garden beautification products in align with client’s needs</p>
                    </div>
                </div>

                <div class="flex-shrink-0 w-full lg:w-auto flex justify-center">
                    <a href="contact" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4 border border-brand-gold bg-brand-gold hover:bg-white hover:text-brand-dark hover:border-white text-brand-dark font-bold text-xs tracking-widest uppercase rounded-full shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        <span>Discover More</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Section: Top Products -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <div class="mb-16">
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">Top Products</h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                             <!-- Product Card 1: Fruit Trees -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-1.5 border border-gray-100 transition-all duration-500">
                    <div class="relative h-64 overflow-hidden bg-gray-100">
                        <img src="assets/images/home/fruit_trees.jpg" alt="Fruit Trees" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    </div>
                    <div class="p-6 text-left space-y-2">
                        <span class="text-brand-accent text-[10px] font-bold uppercase tracking-widest block">Home Nursery</span>
                        <h3 class="font-bold text-base sm:text-lg text-brand-dark font-display group-hover:text-brand-primary transition-colors duration-300">Fruit Trees</h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">Specially grown disease-resistant sweet fruit varieties ideal for home gardens.</p>
                    </div>
                </div>

                <!-- Product Card 2: Bamboo -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-1.5 border border-gray-100 transition-all duration-500">
                    <div class="relative h-64 overflow-hidden bg-gray-100">
                        <img src="assets/images/home/bamboo.jpg" alt="Bamboo" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    </div>
                    <div class="p-6 text-left space-y-2">
                        <span class="text-brand-accent text-[10px] font-bold uppercase tracking-widest block">Screening</span>
                        <h3 class="font-bold text-base sm:text-lg text-brand-dark font-display group-hover:text-brand-primary transition-colors duration-300">Bamboo</h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">Lush green privacy hedges and bamboo screens for premium landscaping borders.</p>
                    </div>
                </div>

                <!-- Product Card 3: Nursery Plants -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-1.5 border border-gray-100 transition-all duration-500">
                    <div class="relative h-64 overflow-hidden bg-gray-100">
                        <img src="assets/images/home/nursery_plants.jpg" alt="Nursery Plants" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    </div>
                    <div class="p-6 text-left space-y-2">
                        <span class="text-brand-accent text-[10px] font-bold uppercase tracking-widest block">Foliage</span>
                        <h3 class="font-bold text-base sm:text-lg text-brand-dark font-display group-hover:text-brand-primary transition-colors duration-300">Nursery Plants</h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">Widest collection of acclimatized ground covers, flowers, and ornamental shrubs.</p>
                    </div>
                </div>

                <!-- Product Card 4: Root Balled Trees -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-1.5 border border-gray-100 transition-all duration-500">
                    <div class="relative h-64 overflow-hidden bg-gray-100">
                        <img src="assets/images/home/root%20balled%20trees.jpg" alt="Root Badded Trees" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    </div>
                    <div class="p-6 text-left space-y-2">
                        <span class="text-brand-accent text-[10px] font-bold uppercase tracking-widest block">Specimen Trees</span>
                        <h3 class="font-bold text-base sm:text-lg text-brand-dark font-display group-hover:text-brand-primary transition-colors duration-300">Root Balled Trees</h3>
                        <p class="text-xs sm:text-sm text-gray-500 font-light leading-relaxed">Mature trees ready for instant transplantation with guaranteed survival rates.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section: Recent Projects -->
    <section id="projects" x-data="{ open: false, activeImage: '' }" class="py-24 bg-[#f9fbf9] border-t border-gray-100 overflow-hidden relative">
        <!-- Background circular blur element -->
        <div class="absolute -left-32 top-1/2 -translate-y-1/2 w-96 h-96 bg-brand-subtle/30 rounded-full filter blur-3xl pointer-events-none"></div>
        <div class="absolute -right-32 top-0 w-96 h-96 bg-brand-light/40 rounded-full filter blur-3xl pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="flex flex-col md:flex-row items-center justify-between mb-16">
                <div class="text-center md:text-left space-y-1">
                    <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">EXPLORE PROJECTS</span>
                    <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark font-display uppercase tracking-wider">OUR RECENT PROJECTS</h2>
                    <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mt-4 mx-auto md:mx-0 object-contain">
                </div>
                
                <!-- Navigation Buttons -->
                <div class="flex gap-3 mt-6 md:mt-0">
                    <button class="w-12 h-12 rounded-full border border-brand-primary/20 text-brand-primary hover:bg-brand-primary hover:text-white transition-all duration-300 flex items-center justify-center focus:outline-none hover:shadow-lg" aria-label="Previous Project">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </button>
                    <button class="w-12 h-12 rounded-full border border-brand-primary/20 text-brand-primary hover:bg-brand-primary hover:text-white transition-all duration-300 flex items-center justify-center focus:outline-none hover:shadow-lg" aria-label="Next Project">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                </div>
            </div>

            <!-- Projects Carousel Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Project 1: Watergarden -->
                <div @click="activeImage = 'assets/images/projects/watergarden_sigiriya.jpg'; open = true" class="group relative rounded-2xl overflow-hidden shadow-lg h-[420px] border border-gray-200/20 hover:shadow-2xl transition-all duration-500 cursor-pointer transform hover:-translate-y-1.5">
                    <img src="assets/images/projects/watergarden_sigiriya.jpg" alt="Water Garden Sigiriya" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/95 via-brand-dark/45 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6 text-left flex items-end justify-between gap-4">
                        <div class="space-y-1">
                            <span class="text-brand-gold text-[10px] font-bold uppercase tracking-[0.2em] block">Lush Garden Design</span>
                            <h3 class="text-white font-bold text-xl md:text-2xl font-display group-hover:text-brand-gold transition-colors duration-300">Water Garden</h3>
                            <p class="text-gray-300 text-xs font-light tracking-wide">Water Garden - Sigiriya</p>
                        </div>
                        <div class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 group-hover:bg-brand-gold group-hover:text-brand-dark group-hover:border-brand-gold transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Project 2: Anilana Nilaveli -->
                <div @click="activeImage = 'assets/images/projects/nilaweli.jpg'; open = true" class="group relative rounded-2xl overflow-hidden shadow-lg h-[420px] border border-gray-200/20 hover:shadow-2xl transition-all duration-500 cursor-pointer transform hover:-translate-y-1.5">
                    <img src="assets/images/projects/nilaweli.jpg" alt="Anilana Nilaveli resort garden" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/95 via-brand-dark/45 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6 text-left flex items-end justify-between gap-4">
                        <div class="space-y-1">
                            <span class="text-brand-gold text-[10px] font-bold uppercase tracking-[0.2em] block">Coastal Landscaping</span>
                            <h3 class="text-white font-bold text-xl md:text-2xl font-display group-hover:text-brand-gold transition-colors duration-300">Anilana Nilaveli</h3>
                            <p class="text-gray-300 text-xs font-light tracking-wide">Anilana - Nilaveli Resort</p>
                        </div>
                        <div class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 group-hover:bg-brand-gold group-hover:text-brand-dark group-hover:border-brand-gold transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Project 3: Port City -->
                <div @click="activeImage = 'assets/images/projects/port_city.jpg'; open = true" class="group relative rounded-2xl overflow-hidden shadow-lg h-[420px] border border-gray-200/20 hover:shadow-2xl transition-all duration-500 cursor-pointer transform hover:-translate-y-1.5">
                    <img src="assets/images/projects/port_city.jpg" alt="Port City Colombo park development" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/95 via-brand-dark/45 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6 text-left flex items-end justify-between gap-4">
                        <div class="space-y-1">
                            <span class="text-brand-gold text-[10px] font-bold uppercase tracking-[0.2em] block">Urban Park Architecture</span>
                            <h3 class="text-white font-bold text-xl md:text-2xl font-display group-hover:text-brand-gold transition-colors duration-300">Port City</h3>
                            <p class="text-gray-300 text-xs font-light tracking-wide">Port City - Colombo</p>
                        </div>
                        <div class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 group-hover:bg-brand-gold group-hover:text-brand-dark group-hover:border-brand-gold transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        </div>
                    </div>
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
    <section id="gallery" x-data="{ open: false, activeImage: '' }" class="py-24 bg-gradient-to-b from-[#f9fbf9] to-white border-t border-gray-100 relative overflow-hidden">
        <!-- Ambient decorative glow elements -->
        <div class="absolute -right-48 top-1/4 w-96 h-96 bg-brand-subtle/40 rounded-full filter blur-3xl pointer-events-none"></div>
        <div class="absolute -left-48 bottom-1/4 w-96 h-96 bg-brand-light/50 rounded-full filter blur-3xl pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            
            <div class="mb-16">
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">OUR GALLERY</span>
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">SERVICES GALLERY</h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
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
