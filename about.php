<?php 
$pageTitle = "About Us";
$subheroTitle = "About Us";
$subheroBreadcrumb = "About Us";
include 'includes/head.php'; 
include 'includes/topbar.php'; 
include 'includes/navbar.php'; 
include 'includes/subhero.php'; 
?>

<!-- Main Content Area -->
<main class="flex-grow overflow-hidden bg-[#f5f2e9]/30">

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
                <div class="lg:col-span-5 relative flex justify-center">
                    <div class="absolute -inset-4 bg-brand-light rounded-2xl transform rotate-2 z-0 border border-brand-primary/10 shadow-lg"></div>
                    <div class="absolute -inset-2 border-2 border-brand-gold/30 rounded-2xl transform -rotate-1 z-0 pointer-events-none"></div>
                    
                    <div class="relative z-10 bg-[#f5f2e9]/50 p-8 rounded-2xl shadow-2xl border border-white flex flex-col items-center justify-center min-h-[300px] w-full">
                        <img src="assets/images/common/logo.jpg" alt="Greenlanka Logo" class="h-28 sm:h-36 object-contain rounded-lg p-2 bg-white shadow-inner mb-4">
                        <span class="text-xl font-bold font-display tracking-[0.2em] text-brand-dark uppercase">Greenlanka</span>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mt-3 object-contain">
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
                            GREENLANKA AGRI & HORTICULTURE (PVT) LTD is the Sri Lanka’s 🇱🇰 leading provider for maintenance and landscaping of outdoor environments. We carry on the business to plant, grow, formulate, rootball or otherwise process, buy, sell, import, export or otherwise deal in plants, shrubs, sod and trees. We export our products to Middle Eastern region and Maldives and also in the process of expanding to other regions also.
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
    <section class="py-16 bg-[#f9fbf9] border-t border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Card 1: Nursery Image -->
                <div class="group relative rounded-2xl overflow-hidden shadow-lg h-72 border border-white/20 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1">
                    <img src="assets/images/about/who_we1.jpg" alt="Nursery Plants" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                </div>

                <!-- Card 2: Transplanting Image -->
                <div class="group relative rounded-2xl overflow-hidden shadow-lg h-72 border border-white/20 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1">
                    <img src="assets/images/about/who_we2.jpg" alt="Specimen Tree Transplanting" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                </div>

                <!-- Card 3: Experience Green Badge -->
                <div class="bg-gradient-to-br from-brand-primary to-brand-dark text-white rounded-2xl p-8 flex flex-col justify-center items-center text-center relative overflow-hidden border border-brand-gold/20 shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1">
                    <!-- Background leaf pattern -->
                    <div class="absolute inset-0 opacity-[0.04] pointer-events-none transform scale-125">
                        <svg class="w-full h-full text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3v18M3 12h18"/>
                        </svg>
                    </div>
                    <div class="relative z-10 space-y-3">
                        <span class="text-brand-gold font-bold tracking-[0.2em] text-xs uppercase block">SINCE 1999</span>
                        <h3 class="font-display font-bold text-3xl sm:text-4xl text-brand-light leading-tight">
                            WE'VE 25 YEARS
                        </h3>
                        <div class="w-12 h-[2px] bg-brand-gold mx-auto my-2"></div>
                        <p class="text-sm font-semibold tracking-[0.15em] text-brand-light uppercase">
                            AGRICULTURE EXPERIENCE
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 3: Vision, Mission & Goal -->
    <section class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Vision Card -->
                <div class="bg-[#f5f2e9]/40 border border-brand-primary/5 rounded-2xl p-8 space-y-4 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-brand-accent/5 rounded-full filter blur-xl group-hover:scale-150 transition-transform duration-500"></div>
                    <span class="text-brand-accent font-bold text-xs uppercase tracking-widest block">OUR</span>
                    <h3 class="font-display font-bold text-2.5xl text-brand-dark uppercase tracking-wider block">VISION</h3>
                    <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                    <p class="text-sm text-gray-600 font-light leading-relaxed italic pt-2">
                        &ldquo;Our vision is to become most sought after Outdoor Spaces Company in Middle East & South Asia regions&rdquo;
                    </p>
                </div>

                <!-- Mission Card -->
                <div class="bg-[#f5f2e9]/40 border border-brand-primary/5 rounded-2xl p-8 space-y-4 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-brand-accent/5 rounded-full filter blur-xl group-hover:scale-150 transition-transform duration-500"></div>
                    <span class="text-brand-accent font-bold text-xs uppercase tracking-widest block">OUR</span>
                    <h3 class="font-display font-bold text-2.5xl text-brand-dark uppercase tracking-wider block">MISSION</h3>
                    <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                    <p class="text-sm text-gray-600 font-light leading-relaxed italic pt-2">
                        &ldquo;Our vision is to become most sought after Outdoor Spaces Company in Middle East & South Asia regions&rdquo;
                    </p>
                </div>

                <!-- Goal Card -->
                <div class="bg-[#f5f2e9]/40 border border-brand-primary/5 rounded-2xl p-8 space-y-4 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-20 h-20 bg-brand-accent/5 rounded-full filter blur-xl group-hover:scale-150 transition-transform duration-500"></div>
                    <span class="text-brand-accent font-bold text-xs uppercase tracking-widest block">OUR</span>
                    <h3 class="font-display font-bold text-2.5xl text-brand-dark uppercase tracking-wider block">GOAL</h3>
                    <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                    <p class="text-sm text-gray-600 font-light leading-relaxed italic pt-2">
                        &ldquo;Our goal is to add real value by creating greener environments where people can thrive&rdquo;
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 4: Our History (Chronology) -->
    <section id="our-history" class="py-24 bg-[#f5f2e9]/20 border-t border-b border-gray-100 relative overflow-hidden">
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
                
                <!-- Timeline item 1 (1996) -->
                <div class="relative group">
                    <!-- Dot -->
                    <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-4 h-4 rounded-full bg-brand-accent border-4 border-white shadow-md group-hover:scale-125 transition-transform duration-300"></div>
                    <div class="space-y-2">
                        <span class="text-brand-accent font-bold text-xl sm:text-2xl block font-display leading-none">1996</span>
                        <h4 class="text-brand-dark font-bold text-base sm:text-lg font-display">Greenlanka Plants Commencement</h4>
                        <p class="text-gray-500 text-sm font-light leading-relaxed">
                            Greenlanka Plants was commenced in 1996 to plant, grow, rootball and supply of wide varieties of plants & trees for commercial landscaping and has become the one of the top landscaping architects in Sri Lanka at present.
                        </p>
                    </div>
                </div>

                <!-- Timeline item 2 (2015 - 2019) -->
                <div class="relative group">
                    <!-- Dot -->
                    <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-4 h-4 rounded-full bg-brand-accent border-4 border-white shadow-md group-hover:scale-125 transition-transform duration-300"></div>
                    <div class="space-y-2">
                        <span class="text-brand-accent font-bold text-xl sm:text-2xl block font-display leading-none">2015 - 2019</span>
                        <h4 class="text-brand-dark font-bold text-base sm:text-lg font-display">CK Homes & Condominium Development</h4>
                        <p class="text-gray-500 text-sm font-light leading-relaxed">
                            CK Homes (Pvt) ltd was established under the umbrella of CK Group as a condominium developer in 2015 and has successfully completed its maiden mixed development project “City Edge Residencies” in 2019.
                        </p>
                    </div>
                </div>

                <!-- Timeline item 3 (Joint Venture) -->
                <div class="relative group">
                    <!-- Dot -->
                    <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-4 h-4 rounded-full bg-brand-accent border-4 border-white shadow-md group-hover:scale-125 transition-transform duration-300"></div>
                    <div class="space-y-2">
                        <span class="text-brand-accent font-bold text-xl sm:text-2xl block font-display leading-none">Joint Venture Establishment</span>
                        <h4 class="text-brand-dark font-bold text-base sm:text-lg font-display">Sri Lanka Agri Horticulture (Pvt) Ltd</h4>
                        <p class="text-gray-500 text-sm font-light leading-relaxed">
                            GREENLANKA AGRI & HORTICULTURE (PVT) LTD is established as a joint venture of Greenlanka Plants & CK Homes (Pvt) Ltd to develop into a full-scale supplier in the market for landscaping & maintenance of outdoor environments. Since then, a number of operational efficiencies have been implemented to increase profitability and create a platform for profitable growth. Major focus areas have been increasing the quality of our services, pricing and a reduction in the cost base.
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
                        <img src="assets/images/about/our_strength.jpg" alt="Nursery Trees Plantation" class="w-full h-[400px] object-cover">
                        
                        <!-- Floating Yellow Experience Badge -->
                        <div class="absolute bottom-6 left-6 bg-brand-gold text-brand-dark px-6 py-4 rounded-2xl shadow-2xl flex flex-col justify-center items-center hover:scale-105 transition-transform duration-350 select-none">
                            <span class="font-display font-bold text-3xl leading-none block">25</span>
                            <span class="text-[9px] font-extrabold tracking-widest uppercase block mt-1">Years of Experience</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Text & Progress Bars) -->
                <div class="lg:col-span-6 text-left space-y-8">
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed font-light">
                        We are armed with our owned nurseries across 82 acres and over 160 workforce enabling us to positioned as Sri Lanka’s largest supplier of widest varieties of Root balled trees, Ground covers & other plants. Over 25 years we have served clients from private residences owners to mega developers and delivered outdoor spaces with 100% guaranteed satisfaction.
                    </p>

                    <!-- Progress Bars -->
                    <div class="space-y-6">
                        <!-- Bar 1 -->
                        <div class="space-y-2">
                            <div class="flex justify-between text-xs sm:text-sm font-semibold text-brand-dark uppercase tracking-wider">
                                <span>Landscaping</span>
                                <span class="text-brand-accent">100%</span>
                            </div>
                            <div class="h-3 bg-[#f5f2e9] rounded-full overflow-hidden border border-brand-primary/5 p-[1px]">
                                <div class="h-full bg-gradient-to-r from-brand-primary to-brand-accent rounded-full transition-all duration-1000" style="width: 100%;"></div>
                            </div>
                        </div>

                        <!-- Bar 2 -->
                        <div class="space-y-2">
                            <div class="flex justify-between text-xs sm:text-sm font-semibold text-brand-dark uppercase tracking-wider">
                                <span>Garden Maintaince</span>
                                <span class="text-brand-accent">100%</span>
                            </div>
                            <div class="h-3 bg-[#f5f2e9] rounded-full overflow-hidden border border-brand-primary/5 p-[1px]">
                                <div class="h-full bg-gradient-to-r from-brand-primary to-brand-accent rounded-full transition-all duration-1000" style="width: 100%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
