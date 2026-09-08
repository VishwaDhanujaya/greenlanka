<?php 
$pageTitle = "Landmark Projects Portfolio | Landscape Contractor Sri Lanka";
$metaDesc = "View our portfolio of landmark turnkey landscape contracting and design projects across Sri Lanka, including luxury hotel resorts, corporate headquarters, and high-end residences.";
$metaKeywords = "landscape projects sri lanka, turnkey landscaping portfolio, resort landscaping colombo, commercial landscape contractor";
$subheroTitle = "Our Projects";
$subheroBreadcrumb = "Projects";
include 'includes/head.php'; 
include 'includes/topbar.php'; 
include 'includes/navbar.php'; 
include 'includes/subhero.php'; 
?>

<!-- Main Content Area -->
<main class="flex-grow overflow-hidden bg-brand-cream/30">

    <!-- Intro Header Section -->
    <section class="py-24 bg-white relative overflow-hidden">
        <!-- Subtle leaf watermark background -->
        <div class="absolute right-0 top-10 opacity-[0.03] pointer-events-none transform translate-x-12 select-none">
            <svg class="w-96 h-96 text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
            </svg>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-4">
            <div>
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">PROVEN EXECUTION</span>
                <h2 class="text-3xl sm:text-4.5xl font-bold text-brand-dark mt-2 font-display uppercase tracking-wider">
                    OUR RECENT PROJECTS
                </h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-20 mx-auto mt-4 object-contain">
            </div>
            <p class="text-gray-500 text-sm sm:text-base leading-relaxed font-light max-w-2xl mx-auto">
                Discover our turnkey landscape contracting landmarks, design development master plans, and mature big-tree transplanting achievements completed for luxury resorts, commercial parks, and institutions across Sri Lanka.
            </p>
        </div>
    </section>

    <!-- Projects Grid Section -->
    <section class="py-24 bg-brand-surface border-t border-b border-gray-100" x-data="{ open: false, activeImage: '' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <?php
                $projects = [
                    [
                        "title" => "WATERGARDEN",
                        "subtitle" => "WATER GARDEN - SIGIRIYA",
                        "tag" => "Resort Landscape",
                        "image" => "assets/images/projects/watergarden_sigiriya.jpg"
                    ],
                    [
                        "title" => "ANILANA NILAVELI",
                        "subtitle" => "ANILANA - NILAVELI",
                        "tag" => "Coastal Gardening",
                        "image" => "assets/images/projects/nilaweli.jpg"
                    ],
                    [
                        "title" => "PORT CITY",
                        "subtitle" => "PORT CITY - COLOMBO",
                        "tag" => "Urban Park Development",
                        "image" => "assets/images/projects/port_city.jpg"
                    ],
                    [
                        "title" => "SUNAQUA",
                        "subtitle" => "SUN AQUA - PASIKUDAH",
                        "tag" => "Resort Gardens",
                        "image" => "assets/images/projects/sunaqua.jpg"
                    ],
                    [
                        "title" => "MOVENPICK",
                        "subtitle" => "MOVENPICK - COLOMBO",
                        "tag" => "Urban Vertical Garden",
                        "image" => "assets/images/projects/movenpick.jpg"
                    ],
                    [
                        "title" => "MAS THURULIE",
                        "subtitle" => "MAS THURULIE - THULHIRIYA",
                        "tag" => "Eco Manufacturing Site",
                        "image" => "assets/images/projects/mas_thuruliye.jpg"
                    ],
                    [
                        "title" => "MAS AYATHI",
                        "subtitle" => "MAS AYATHI - EXPORT ZONE BIYAGAMA",
                        "tag" => "Institutional Grounds",
                        "image" => "assets/images/projects/mas_ayathi.jpg"
                    ],
                    [
                        "title" => "J'PURA CAMPUS",
                        "subtitle" => "SRI JAYAWARDENAPURA UNIVERSITY - NUGEGODA",
                        "tag" => "University Landscape",
                        "image" => "assets/images/projects/japura.jpg"
                    ],
                    [
                        "title" => "FLOATING MARKET",
                        "subtitle" => "FLOATING MARKET - PETTAH",
                        "tag" => "Urban Waterfront Development",
                        "image" => "assets/images/projects/floating_market.jpg"
                    ],
                    [
                        "title" => "AMAYA PASIKUDAH",
                        "subtitle" => "AMAYA BEACH - PASIKUDAH",
                        "tag" => "Luxury Beachfront Turf",
                        "image" => "assets/images/projects/amaya_pasikudah.jpg"
                    ]
                ];

                foreach ($projects as $project):
                ?>
                
                <!-- Project Card -->
                <div @click="activeImage = '<?php echo $project['image']; ?>'; open = true" class="group relative rounded-2xl overflow-hidden shadow-md h-80 sm:h-[420px] border border-gray-200/20 hover:shadow-2xl transition-all duration-500 cursor-pointer transform hover:-translate-y-1">
                    <img src="<?php echo $project['image']; ?>" alt="<?php echo $project['subtitle']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    
                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/95 via-brand-dark/45 to-transparent"></div>
                    
                    <!-- Content Overlay -->
                    <div class="absolute bottom-6 left-6 right-6 text-left flex items-end justify-between gap-4">
                        <div class="space-y-1">
                            <span class="text-brand-gold text-[10px] font-bold uppercase tracking-[0.2em] block">
                                <?php echo $project['tag']; ?>
                            </span>
                            <h3 class="text-white font-bold text-xl md:text-2xl font-display group-hover:text-brand-gold transition-colors duration-300">
                                <?php echo $project['title']; ?>
                            </h3>
                            <p class="text-gray-300 text-xs font-light tracking-wide">
                                <?php echo $project['subtitle']; ?>
                            </p>
                        </div>
                        
                        <!-- Premium Action Circle -->
                        <div class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 group-hover:bg-brand-gold group-hover:text-brand-dark group-hover:border-brand-gold transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        </div>
                    </div>
                </div>

                <?php endforeach; ?>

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
