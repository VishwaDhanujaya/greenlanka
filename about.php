<?php 
$pageTitle = "About Us | Landscape Consultant, Design Developer & Contractor";
$metaDesc = "Discover Green Lanka Group, Sri Lanka's premier authority in turnkey landscape architecture, consultation, specimen trees, and overseas landscaping across South Asia and the Middle East.";
$metaKeywords = "about green lanka, landscape architects sri lanka, landscape contractor colombo, green lanka agri, greenlanka overseas landscaping, landscape engineering";
$subheroTitle = "About Us";
$subheroBreadcrumb = "About Us";
include 'includes/head.php'; 
include 'includes/topbar.php'; 
include 'includes/navbar.php'; 
include 'includes/subhero.php'; 
?>

<!-- Main Content Area -->
<main class="flex-grow overflow-hidden bg-brand-cream/30">

    <!-- Section 1: Who We Are -->
    <section id="who-we-are" class="py-24 bg-white relative overflow-hidden">
        <!-- Subtle leaf watermark background -->
        <div class="absolute right-0 top-10 opacity-[0.03] pointer-events-none transform translate-x-12 select-none">
            <svg class="w-96 h-96 text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                
                <!-- Left Column (Brand Logo Container) -->
                <div class="lg:col-span-5 flex justify-center items-center">
                    <div class="bg-white rounded-3xl shadow-xl hover:shadow-2xl border border-gray-100/80 p-6 sm:p-8 md:p-10 flex items-center justify-center transition-all duration-500 w-full max-w-[280px] sm:max-w-xs md:max-w-sm aspect-square mx-auto">
                        <img src="assets/images/common/logo.png" alt="Greenlanka Group" class="w-full h-full object-contain max-h-[200px] sm:max-h-[260px] transform hover:scale-105 transition-transform duration-500 select-none">
                    </div>
                </div>

                <!-- Right Column (Editorial Text) -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    <div class="space-y-3">
                        <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">ABOUT GREENLANKA</span>
                        <h2 class="text-3.5xl sm:text-4.5xl font-bold text-brand-dark leading-[1.15] font-display">
                            Who We Are ?
                        </h2>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-24 mt-4 object-contain">
                    </div>
                    
                    <div class="space-y-6 text-gray-600 text-sm sm:text-base leading-relaxed font-light">
                        <p class="border-l-4 border-brand-accent/30 pl-4 py-1">
                            GREENLANKA AGRI & HORTICULTURE (PVT) LTD is Sri Lanka’s leading <strong>Landscape Consultant</strong>, <strong>Design Developer</strong>, and <strong>Landscape Contractor</strong> for the planning, creation, and maintenance of outdoor environments. We execute turnkey landscape master plans, specimen tree supply, and long-term vitality management. We export plants and execute overseas landscaping across the Middle Eastern region and Maldives while expanding globally.
                        </p>
                        <p>
                            We are professional in everything we do. At the centre of it all is our skilled, experienced employees who inspire our customers, helping them realise their dreams of creating beautiful, functional outdoor environments. We also offer care and maintenance services that maximise the lifespan of these outdoor environments. We help clients optimise returns and minimise risk, while ensuring that the development strategy is appropriate to the land, the community and the environment.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 2: Experience / Gallery Grid -->
    <section class="py-16 bg-brand-surface border-t border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Card 1: Landscape Cultivation Image -->
                <div class="group relative rounded-2xl overflow-hidden shadow-lg h-72 border border-white/20 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1">
                    <img src="assets/images/about/who_we1.jpg" alt="Cultivated Landscaping Plants" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                </div>

                <!-- Card 2: Transplanting Image -->
                <div class="group relative rounded-2xl overflow-hidden shadow-lg h-72 border border-white/20 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1">
                    <img src="assets/images/about/who_we2.jpg" alt="Specimen Tree Transplanting" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                </div>

                <!-- Card 3: Experience Green Badge -->
                <div class="relative text-white rounded-2xl h-72 flex flex-col justify-center items-center text-center overflow-hidden border border-brand-gold/20 shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1 bg-brand-dark">
                    <!-- Background Image with lowered opacity -->
                    <img src="assets/images/about/our_strength.jpg" alt="Agriculture background" class="absolute inset-0 w-full h-full object-cover opacity-20 z-0">
                    <div class="relative z-10 space-y-3 p-8">
                        <span class="text-brand-gold font-bold tracking-[0.2em] text-xs uppercase block">PROVEN EXCELLENCE</span>
                        <h3 class="font-display font-bold text-3xl sm:text-4xl text-brand-light leading-tight">
                            TOTAL OUTDOOR
                        </h3>
                        <div class="w-12 h-[2px] bg-brand-gold mx-auto my-2"></div>
                        <p class="text-sm font-semibold tracking-[0.15em] text-brand-light uppercase">
                            LANDSCAPE CONTRACTING
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 3: Vision, Mission & Values -->
    <section class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Vision Card -->
                <div class="bg-brand-cream/40 border border-brand-primary/5 rounded-2xl p-8 space-y-4 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden group flex flex-col justify-between">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-brand-accent/5 rounded-full filter blur-xl group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="space-y-4">
                        <span class="text-brand-accent font-bold text-xs uppercase tracking-widest block">OUR</span>
                        <h3 class="font-display font-bold text-2.5xl text-brand-dark uppercase tracking-wider block">VISION</h3>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                        <p class="text-sm text-gray-600 font-light leading-relaxed italic pt-2">
                            &ldquo;Our vision is to become the most sought-after provider of outdoor space services in the Middle Eastern and South Asian regions.&rdquo;
                        </p>
                    </div>
                </div>

                <!-- Mission Card -->
                <div class="bg-brand-cream/40 border border-brand-primary/5 rounded-2xl p-8 space-y-4 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden group flex flex-col justify-between">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-brand-accent/5 rounded-full filter blur-xl group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="space-y-4">
                        <span class="text-brand-accent font-bold text-xs uppercase tracking-widest block">OUR</span>
                        <h3 class="font-display font-bold text-2.5xl text-brand-dark uppercase tracking-wider block">MISSION</h3>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                        <p class="text-sm text-gray-600 font-light leading-relaxed italic pt-2">
                            &ldquo;Our mission is to improve the customer’s outdoor spaces by offering services that focus on high customer value, long term sustainability and quality that contributes towards a greener environment.&rdquo;
                        </p>
                    </div>
                </div>

                <!-- Values Card -->
                <div class="bg-brand-cream/40 border border-brand-primary/5 rounded-2xl p-8 space-y-4 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-brand-accent/5 rounded-full filter blur-xl group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="space-y-4">
                        <span class="text-brand-accent font-bold text-xs uppercase tracking-widest block">OUR</span>
                        <h3 class="font-display font-bold text-2.5xl text-brand-dark uppercase tracking-wider block">VALUES</h3>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                        <ul class="space-y-2 pt-2 text-xs sm:text-sm text-gray-700 font-normal">
                            <li class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-accent flex-shrink-0"></span>
                                <span>Integrity & Reliability</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-accent flex-shrink-0"></span>
                                <span>Customer Satisfaction</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-accent flex-shrink-0"></span>
                                <span>Attention to Detail</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-accent flex-shrink-0"></span>
                                <span>Excellence in the Field</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-accent flex-shrink-0"></span>
                                <span>Knowledge Preservation & Promotion</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-accent flex-shrink-0"></span>
                                <span>Nurturing Human Capital</span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 4: Our History (Chronology) -->
    <section id="our-history" class="py-24 bg-brand-surface border-t border-b border-gray-100 relative overflow-hidden">
        <!-- Watermark decoration -->
        <div class="absolute right-0 bottom-10 opacity-[0.015] pointer-events-none transform translate-x-12 select-none">
            <svg class="w-96 h-96 text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
            </svg>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <div class="mb-16">
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">CHRONOLOGY</span>
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">Our History</h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
            </div>

            <!-- Timeline System -->
            <div class="relative border-l border-brand-primary/20 max-w-3xl mx-auto text-left pl-6 sm:pl-10 space-y-12">
                
                <!-- Timeline item 1 (2015) -->
                <div class="relative group">
                    <!-- Dot -->
                    <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-4 h-4 rounded-full bg-brand-accent border-4 border-white shadow-md group-hover:scale-125 transition-transform duration-300"></div>
                    <div class="space-y-2">
                        <span class="text-brand-accent font-bold text-xl sm:text-2xl block font-display leading-none">2015</span>
                        <h4 class="text-brand-dark font-bold text-base sm:text-lg font-display">Establishment of C K Homes (Pvt) Ltd</h4>
                        <p class="text-gray-500 text-sm font-light leading-relaxed">
                            Established C K Homes (Pvt) Ltd for unique landscaping design and mixed development projects.
                        </p>
                    </div>
                </div>

                <!-- Timeline item 2 (2021) -->
                <div class="relative group">
                    <!-- Dot -->
                    <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-4 h-4 rounded-full bg-brand-accent border-4 border-white shadow-md group-hover:scale-125 transition-transform duration-300"></div>
                    <div class="space-y-2">
                        <span class="text-brand-accent font-bold text-xl sm:text-2xl block font-display leading-none">2021</span>
                        <h4 class="text-brand-dark font-bold text-base sm:text-lg font-display">Greenlanka Agri & Horticulture (Pvt) Ltd (GAAHPL)</h4>
                        <p class="text-gray-500 text-sm font-light leading-relaxed">
                            Greenlanka Agri & Horticulture (Pvt) Ltd (GAAHPL) was established in June 2021 as an associate business of CK Homes (Pvt) Ltd for unique landscaping design at the Kelaniya mixed development project. CK Homes identified a significant gap in professional landscaping service providers in the country, particularly for large-scale development projects. To fill this market void, GAAHPL was established as a standalone company for large-scale landscaping projects in Sri Lanka’s rapidly developing construction sector.
                        </p>
                    </div>
                </div>

                <!-- Timeline item 3 (2023) -->
                <div class="relative group">
                    <!-- Dot -->
                    <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-4 h-4 rounded-full bg-brand-accent border-4 border-white shadow-md group-hover:scale-125 transition-transform duration-300"></div>
                    <div class="space-y-2">
                        <span class="text-brand-accent font-bold text-xl sm:text-2xl block font-display leading-none">2023</span>
                        <h4 class="text-brand-dark font-bold text-base sm:text-lg font-display">Eco-Gro Trading LLC – Dubai (1st Overseas Branch)</h4>
                        <p class="text-gray-500 text-sm font-light leading-relaxed">
                            In 2023, established Eco-Gro Trading LLC in Dubai as our 1st overseas branch in the UAE to spearhead international horticultural trade and regional supply partnerships.
                        </p>
                    </div>
                </div>

                <!-- Timeline item 4 (2025) -->
                <div class="relative group">
                    <!-- Dot -->
                    <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-4 h-4 rounded-full bg-brand-accent border-4 border-white shadow-md group-hover:scale-125 transition-transform duration-300"></div>
                    <div class="space-y-2">
                        <span class="text-brand-accent font-bold text-xl sm:text-2xl block font-display leading-none">2025</span>
                        <h4 class="text-brand-dark font-bold text-base sm:text-lg font-display">Greenlanka Overseas Trading (Pvt) Ltd</h4>
                        <p class="text-gray-500 text-sm font-light leading-relaxed">
                            In 2025, established Greenlanka Overseas Trading (Pvt) Ltd as a specialized export supplier delivering specimen trees, ornamental plants, and agricultural goods globally.
                        </p>
                    </div>
                </div>

                <!-- Timeline item 5 (2026) -->
                <div class="relative group">
                    <!-- Dot -->
                    <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-4 h-4 rounded-full bg-brand-accent border-4 border-white shadow-md group-hover:scale-125 transition-transform duration-300"></div>
                    <div class="space-y-2">
                        <span class="text-brand-accent font-bold text-xl sm:text-2xl block font-display leading-none">2026</span>
                        <h4 class="text-brand-dark font-bold text-base sm:text-lg font-display">Greenlanka Overseas Landscaping (Pvt) Ltd</h4>
                        <p class="text-gray-500 text-sm font-light leading-relaxed">
                            In 2026, established our 1st overseas landscaping company, Greenlanka Overseas Landscaping (Pvt) Ltd, providing full-spectrum landscape consultancy, architecture design, and turnkey contracting abroad.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 5: Our Strengths -->
    <section id="our-strengths" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <div class="mb-16">
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">PILLARS OF US</span>
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">Our Strengths</h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                
                <!-- Left Column (Image & Badge) -->
                <div class="lg:col-span-6 relative flex justify-center">
                    <div class="absolute -inset-4 bg-brand-light rounded-2xl transform -rotate-2 z-0 border border-brand-primary/10 shadow-lg"></div>
                    <div class="absolute -inset-2 border-2 border-brand-gold/30 rounded-2xl transform rotate-1 z-0 pointer-events-none"></div>
                    
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-white hover:scale-[1.01] transition-transform duration-500 w-full">
                        <img src="assets/images/about/our_strength.jpg" alt="Cultivated Trees Plantation" class="w-full h-[400px] object-cover">
                        
                        <!-- Floating Yellow Experience Badge -->
                        <div class="absolute bottom-6 left-6 bg-brand-gold text-brand-dark px-6 py-4 rounded-2xl shadow-2xl flex flex-col justify-center items-center hover:scale-105 transition-transform duration-350 select-none">
                            <span class="font-display font-bold text-3xl leading-none block">100%</span>
                            <span class="text-[9px] font-extrabold tracking-widest uppercase block mt-1">Turnkey Delivery</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Text & Progress Bars) -->
                <div class="lg:col-span-6 text-left space-y-8">
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed font-light">
                        Our greatest strength lies in our fully integrated team of experienced Landscape Architects, Quantity Surveyors, Landscape Engineers, Irrigation Engineers, MEP and Civil Engineers and skilled field Technicians who bring technical precision to every stage of a project. Backed by strategic partnerships with leading industry suppliers.
                    </p>

                    <!-- Progress Bars -->
                    <div class="space-y-6">
                        <!-- Bar 1 -->
                        <div class="space-y-2">
                            <div class="flex justify-between text-xs sm:text-sm font-semibold text-brand-dark uppercase tracking-wider">
                                <span>Landscape Consultancy & Design</span>
                                <span class="text-brand-accent">100%</span>
                            </div>
                            <div class="h-3 bg-brand-cream rounded-full overflow-hidden border border-brand-primary/5 p-[1px]">
                                <div class="h-full bg-gradient-to-r from-brand-primary to-brand-accent rounded-full transition-all duration-1000" style="width: 100%;"></div>
                            </div>
                        </div>

                        <!-- Bar 2 -->
                        <div class="space-y-2">
                            <div class="flex justify-between text-xs sm:text-sm font-semibold text-brand-dark uppercase tracking-wider">
                                <span>Turnkey Contracting & Maintenance</span>
                                <span class="text-brand-accent">100%</span>
                            </div>
                            <div class="h-3 bg-brand-cream rounded-full overflow-hidden border border-brand-primary/5 p-[1px]">
                                <div class="h-full bg-gradient-to-r from-brand-primary to-brand-accent rounded-full transition-all duration-1000" style="width: 100%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 6: Our Leadership & Team -->
    <section id="our-leadership" class="py-24 bg-brand-surface border-t border-gray-100 relative overflow-hidden">
        <!-- Subtle leaf watermark background -->
        <div class="absolute left-0 top-1/4 opacity-[0.02] pointer-events-none transform -translate-x-12 select-none">
            <svg class="w-96 h-96 text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="mb-16">
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">EXECUTIVE TEAM</span>
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">Our Leadership & Team</h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed font-light max-w-3xl mx-auto mt-4">
                    At the heart of our business is our skilled and experienced team who inspire our customers to realise their vision of creating beautiful and functional outdoor environments. GREENLANKA GROUP has a strong team of Landscape Architects, Engineers and Technicians with extensive experience in all aspects of the horticulture industry particularly commercial landscaping.
                </p>
            </div>

            <!-- Team Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <!-- 1. Channa J Kuruppuge -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col items-center text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    
                    <!-- Profile Photo -->
                    <div class="relative mb-6">
                        <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-white shadow-lg group-hover:scale-105 group-hover:shadow-brand-accent/20 transition-all duration-500 bg-gray-100">
                            <img src="assets/images/about/channa.webp" alt="Channa J Kuruppuge" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-7 h-7 bg-brand-gold text-brand-dark rounded-full flex items-center justify-center shadow-md">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                    </div>

                    <h3 class="font-display font-bold text-lg text-brand-dark group-hover:text-brand-primary transition-colors duration-300">Channa J Kuruppuge</h3>
                    <div class="mt-1 mb-4">
                        <span class="inline-block bg-brand-gold/20 text-brand-dark text-[11px] font-bold tracking-wider px-3 py-1 rounded-full uppercase">
                            Managing Director / CEO
                        </span>
                    </div>
                    
                    <p class="text-xs text-gray-500 font-light leading-relaxed">
                        Leading Greenlanka's strategic vision with proven excellence in large-scale landscape consultancy, corporate growth, and mega development execution.
                    </p>
                </div>

                <!-- 2. Dilrukshi Wijethunge -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col items-center text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    
                    <!-- Profile Photo -->
                    <div class="relative mb-6">
                        <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-white shadow-lg group-hover:scale-105 group-hover:shadow-brand-accent/20 transition-all duration-500 bg-gray-100">
                            <img src="assets/images/about/dilrukshi.webp" alt="Dilrukshi Wijethunge" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-7 h-7 bg-brand-gold text-brand-dark rounded-full flex items-center justify-center shadow-md">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18C8.5 3 5.5 5.5 5.5 9c0 2.5 1.5 4.5 4 5.5V21M12 3c3.5 0 6.5 2.5 6.5 6 0 2.5-1.5 4.5-4 5.5V21"/></svg>
                        </div>
                    </div>

                    <h3 class="font-display font-bold text-lg text-brand-dark group-hover:text-brand-primary transition-colors duration-300">Dilrukshi Wijethunge</h3>
                    <div class="mt-1 mb-4">
                        <span class="inline-block bg-brand-primary/10 text-brand-primary text-[11px] font-bold tracking-wider px-3 py-1 rounded-full uppercase">
                            Landscape Architect
                        </span>
                    </div>
                    
                    <p class="text-xs text-gray-500 font-light leading-relaxed">
                        Spearheading visionary design development, conceptual architecture, and spatial harmony across luxury residential, commercial, and resort landscape projects.
                    </p>
                </div>

                <!-- 3. Kishan Thrimanna -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col items-center text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    
                    <!-- Profile Photo -->
                    <div class="relative mb-6">
                        <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-white shadow-lg group-hover:scale-105 group-hover:shadow-brand-accent/20 transition-all duration-500 bg-gray-100">
                            <img src="assets/images/about/kishan.webp" alt="Kishan Thrimanna" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-7 h-7 bg-brand-gold text-brand-dark rounded-full flex items-center justify-center shadow-md">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.67 2.67 0 0021 17.25l-5.83-5.83M11.42 15.17l2.496-3.03c.315-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.07a4.5 4.5 0 004.486-6.32l-3.27 3.27-2.5-2.5 3.27-3.27a4.5 4.5 0 00-6.32 4.486c.118.58.094 1.193-.07 1.743"/></svg>
                        </div>
                    </div>

                    <h3 class="font-display font-bold text-lg text-brand-dark group-hover:text-brand-primary transition-colors duration-300">Kishan Thrimanna</h3>
                    <div class="mt-1 mb-4">
                        <span class="inline-block bg-brand-primary/10 text-brand-primary text-[11px] font-bold tracking-wider px-3 py-1 rounded-full uppercase">
                            Manager - Projects & Maintenance
                        </span>
                    </div>
                    
                    <p class="text-xs text-gray-500 font-light leading-relaxed">
                        Directing site engineering operations, big-tree transplantation logistics, and ongoing horticultural maintenance standards with precision contracting quality.
                    </p>
                </div>

                <!-- 4. Ahamed Azeem -->
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:border-brand-gold/40 hover:-translate-y-2 transition-all duration-500 ease-out flex flex-col items-center text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-accent to-brand-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                    
                    <!-- Profile Photo -->
                    <div class="relative mb-6">
                        <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-white shadow-lg group-hover:scale-105 group-hover:shadow-brand-accent/20 transition-all duration-500 bg-gray-100">
                            <img src="assets/images/about/azeem.webp" alt="Ahamed Azeem" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-7 h-7 bg-brand-gold text-brand-dark rounded-full flex items-center justify-center shadow-md">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.75h-15a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 004.5 21h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5z"/></svg>
                        </div>
                    </div>

                    <h3 class="font-display font-bold text-lg text-brand-dark group-hover:text-brand-primary transition-colors duration-300">Ahamed Azeem</h3>
                    <div class="mt-1 mb-4">
                        <span class="inline-block bg-brand-primary/10 text-brand-primary text-[11px] font-bold tracking-wider px-3 py-1 rounded-full uppercase">
                            Manager - QS
                        </span>
                    </div>
                    
                    <p class="text-xs text-gray-500 font-light leading-relaxed">
                        Managing project quantity surveying, procurement management, cost engineering, and contractual compliance for high-value infrastructure and landscaping tenders.
                    </p>
                </div>

            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
