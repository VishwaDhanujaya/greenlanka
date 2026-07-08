<?php 
$pageTitle = "Export";
$subheroTitle = "Export";
$subheroBreadcrumb = "Export";
include 'includes/head.php'; 
include 'includes/topbar.php'; 
include 'includes/navbar.php'; 
include 'includes/subhero.php'; 
?>

<!-- Main Content Area -->
<main class="flex-grow overflow-hidden bg-[#f5f2e9]/30">

    <!-- Section: Plants Exporting Details -->
    <section class="py-24 bg-white relative overflow-hidden">
        <!-- Subtle leaf watermark background -->
        <div class="absolute right-0 top-10 opacity-[0.03] pointer-events-none transform translate-x-12 select-none">
            <svg class="w-96 h-96 text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                
                <!-- Left Column (Text copy and details) -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    <div class="space-y-3">
                        <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">GLOBAL LOGISTICS</span>
                        <h2 class="text-3.5xl sm:text-4.5xl font-bold text-brand-dark leading-[1.15] font-display uppercase tracking-wider">
                            PLANTS EXPORTING
                        </h2>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-24 mt-4 object-contain">
                    </div>
                    
                    <div class="space-y-6 text-gray-600 text-sm sm:text-base leading-relaxed font-light">
                        <p class="border-l-4 border-brand-accent/30 pl-4 py-1">
                            We are fully specialized in the packing and shipping of high-quality live plants and root-balled trees by sea and air freight worldwide from our own nurseries in Sri Lanka.
                        </p>
                        <p>
                            As an exporter we meet exporters and importing country’s requirements and provide export compliant goods for inspection.
                        </p>
                    </div>
                </div>

                <!-- Right Column (Global Logistics Visual Card) -->
                <div class="lg:col-span-5 relative flex justify-center">
                    <div class="absolute -inset-4 bg-brand-light rounded-2xl transform rotate-2 z-0 border border-brand-primary/10 shadow-lg"></div>
                    <div class="absolute -inset-2 border-2 border-brand-gold/30 rounded-2xl transform -rotate-1 z-0 pointer-events-none"></div>
                    
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-white w-full">
                        <img src="assets/images/export/export.jpg" alt="Plants Export Sea Freight" class="w-full h-[400px] object-cover">
                        <div class="absolute top-6 left-6 bg-brand-primary/95 text-white text-[10px] font-bold tracking-widest uppercase px-4 py-2 rounded-full shadow-lg backdrop-blur-sm">
                            Phytosanitary Compliant
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Section: Global Map and Export Destinations -->
    <section class="py-24 bg-[#f9fbf9] border-t border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            
            <div class="mb-16">
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">DISTRIBUTION NETWORK</span>
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">EXPORT TO THE GLOBAL MARKET</h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
            </div>



            <!-- Route Map Graphic Box -->
            <div class="mt-16 bg-white border border-brand-primary/5 rounded-2xl p-6 sm:p-10 shadow-lg max-w-5xl mx-auto relative overflow-hidden">
                <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-brand-gold/10 rounded-full filter blur-3xl pointer-events-none"></div>
                <div class="relative z-10 flex flex-col items-center">
                    <span class="text-[10px] font-bold text-brand-accent uppercase tracking-widest">Global Maritime & Air Corridors</span>
                    <h4 class="text-lg font-bold text-brand-dark font-display uppercase mt-1">Lanka-Global Logistics Routes</h4>
                    <div class="w-12 h-[2px] bg-brand-gold my-3 mx-auto"></div>
                    
                    <!-- Route Graphic (Pure SVG illustration of routes originating from Sri Lanka 🇱🇰) -->
                    <div class="w-full max-w-2xl mt-8">
                        <svg viewBox="0 0 800 400" class="w-full h-auto text-brand-dark" xmlns="http://www.w3.org/2000/svg">
                            <!-- Background Map Dots / Outlines (Conceptual) -->
                            <rect width="800" height="400" fill="#f5f2e9" rx="16" opacity="0.3"/>
                            
                            <!-- Destination nodes -->
                            <!-- Middle East -->
                            <circle cx="200" cy="150" r="10" fill="#142d1d"/>
                            <text x="200" y="130" text-anchor="middle" font-weight="bold" font-size="12" fill="#142d1d">MIDDLE EAST (UAE/Oman)</text>
                            
                            <!-- Maldives -->
                            <circle cx="360" cy="300" r="10" fill="#142d1d"/>
                            <text x="360" y="325" text-anchor="middle" font-weight="bold" font-size="12" fill="#142d1d">MALDIVES (Male)</text>
                            
                            <!-- Sri Lanka (Origin) -->
                            <circle cx="420" cy="240" r="14" fill="#a48c44" class="animate-pulse"/>
                            <text x="420" y="215" text-anchor="middle" font-weight="extrabold" font-size="14" fill="#a48c44">SRI LANKA (Origin)</text>
                            
                            <!-- Thailand -->
                            <circle cx="620" cy="180" r="10" fill="#142d1d"/>
                            <text x="620" y="160" text-anchor="middle" font-weight="bold" font-size="12" fill="#142d1d">THAILAND (Bangkok)</text>
                            
                            <!-- Curved Animated Shipping Paths -->
                            <!-- Sri Lanka to Maldives -->
                            <path d="M 420 240 Q 380 270 360 300" fill="none" stroke="#a48c44" stroke-width="4" stroke-linecap="round" stroke-dasharray="10 6"/>
                            
                            <!-- Sri Lanka to Middle East -->
                            <path d="M 420 240 Q 300 200 200 150" fill="none" stroke="#a48c44" stroke-width="4" stroke-linecap="round" stroke-dasharray="10 6"/>
                            
                            <!-- Sri Lanka to Thailand -->
                            <path d="M 420 240 Q 520 200 620 180" fill="none" stroke="#a48c44" stroke-width="4" stroke-linecap="round" stroke-dasharray="10 6"/>
                            
                            <!-- Legend / Ship Icon -->
                            <g transform="translate(680, 340)" font-size="10" fill="#666">
                                <circle cx="10" cy="10" r="6" fill="#a48c44"/>
                                <text x="22" y="14" font-weight="bold">Logistics Hubs</text>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
