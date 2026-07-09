<?php 
$pageTitle = "Root Balled Trees, Nursery Plants & Garden Ware Portfolio";
$metaDesc = "Browse our product range including mature specimen root-balled trees, ground covers, natural pebbles, stepping stones, and titanium cement garden-ware.";
$subheroTitle = "Products";
$subheroBreadcrumb = "Products";
include 'includes/head.php'; 
include 'includes/topbar.php'; 
include 'includes/navbar.php'; 
include 'includes/subhero.php'; 
?>

<!-- Main Content Area -->
<main class="flex-grow overflow-hidden bg-[#f5f2e9]/30">

    <!-- Intro Header Section -->
    <section class="py-24 bg-white relative overflow-hidden">
        <!-- Subtle leaf watermark background -->
        <div class="absolute right-0 top-10 opacity-[0.03] pointer-events-none transform translate-x-12 select-none">
            <svg class="w-96 h-96 text-brand-primary" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17 8C8 10 5.9 16.1 5.1 19c-.1.4-.5.4-.6.1-.8-2.6-.9-7.2 2-11.2c2.5-3.5 6.6-4.9 10-5c.4 0 .6.4.5.7c-.5.8-1 1.7-1.5 2.5c-.3.4-.2.9.2 1.2c.7.5 1.1 1.3 1.3 2.1c.1.3 0 .6-.2.6zm-1.8.8c-.5.2-.8.8-.7 1.3c.2 1 .8 1.9 1.5 2.5c.3.3.8.2 1-.2c.5-.8 1-1.7 1.5-2.5c.2-.4.1-.9-.3-1.1c-.9-.6-2-1-3-1z"/>
            </svg>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-6">
            <div>
                <span class="text-xs font-bold tracking-[0.25em] text-brand-accent uppercase block">OUR PORTFOLIO</span>
                <h2 class="text-3.5xl sm:text-4.5xl font-bold text-brand-dark leading-[1.15] font-display uppercase tracking-wider mt-2">
                    OUR PRODUCTS
                </h2>
                <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-24 mx-auto mt-4 object-contain">
            </div>
            
            <p class="text-gray-600 text-sm sm:text-base md:text-lg leading-relaxed font-light max-w-3xl mx-auto italic">
                &ldquo;As the one stop garden shop we deliver a unique portfolio of widest varieties of plants, trees, turf, garden accessories and garden beautification products in align with client’s need&rdquo;
            </p>
        </div>
    </section>

    <!-- Product Category Items List -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">
            
            <!-- Category 1: Root Balled Trees -->
            <div id="root-balled-trees" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center scroll-mt-24">
                <!-- Image -->
                <div class="lg:col-span-6 relative flex justify-center group">
                    <div class="absolute -inset-4 bg-brand-light rounded-2xl transform -rotate-1.5 z-0 border border-brand-primary/10 shadow-lg"></div>
                    <div class="absolute -inset-2 border-2 border-brand-gold/30 rounded-2xl transform rotate-1 z-0 pointer-events-none"></div>
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-white w-full">
                        <img src="assets/images/products/root_balled_trees.jpg" alt="Root Balled Trees" class="w-full h-[320px] object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                    </div>
                </div>
                <!-- Text / List -->
                <div class="lg:col-span-6 text-left space-y-6">
                    <div class="space-y-2">
                        <h3 class="text-2.5xl sm:text-3.5xl font-bold text-brand-dark font-display">Root Balled Trees</h3>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                    </div>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3.5">
                        <?php 
                        $items = ["Flowering", "Shades", "Shrubs & Bushes", "Forests", "Palms", "Bamboos", "Fruits"];
                        foreach ($items as $item): 
                        ?>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-gray-700 font-light">
                            <span class="w-5 h-5 rounded-full bg-brand-accent/10 flex items-center justify-center text-brand-accent flex-shrink-0">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </span>
                            <span><?php echo $item; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Category 2: Nursery's Plants (Alternating) -->
            <div id="nursery-plants" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center scroll-mt-24">
                <!-- Text / List (Left on Desktop) -->
                <div class="lg:col-span-6 text-left space-y-6 lg:order-1 order-2">
                    <div class="space-y-2">
                        <h3 class="text-2.5xl sm:text-3.5xl font-bold text-brand-dark font-display">Nursery's Plants</h3>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                    </div>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3.5">
                        <?php 
                        $items = ["Flowering", "Foliage", "Fruits", "Forests", "Palms", "Bamboos"];
                        foreach ($items as $item): 
                        ?>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-gray-700 font-light">
                            <span class="w-5 h-5 rounded-full bg-brand-accent/10 flex items-center justify-center text-brand-accent flex-shrink-0">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </span>
                            <span><?php echo $item; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <!-- Image (Right on Desktop) -->
                <div class="lg:col-span-6 relative flex justify-center group lg:order-2 order-1">
                    <div class="absolute -inset-4 bg-brand-light rounded-2xl transform rotate-1.5 z-0 border border-brand-primary/10 shadow-lg"></div>
                    <div class="absolute -inset-2 border-2 border-brand-gold/30 rounded-2xl transform -rotate-1 z-0 pointer-events-none"></div>
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-white w-full">
                        <img src="assets/images/products/nursery_plants.jpg" alt="Nursery Plants" class="w-full h-[320px] object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                    </div>
                </div>
            </div>

            <!-- Category 3: Ground Covers -->
            <div id="ground-covers" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center scroll-mt-24">
                <!-- Image -->
                <div class="lg:col-span-6 relative flex justify-center group">
                    <div class="absolute -inset-4 bg-brand-light rounded-2xl transform -rotate-1.5 z-0 border border-brand-primary/10 shadow-lg"></div>
                    <div class="absolute -inset-2 border-2 border-brand-gold/30 rounded-2xl transform rotate-1 z-0 pointer-events-none"></div>
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-white w-full">
                        <img src="assets/images/products/ground_covers.jpg" alt="Ground Covers" class="w-full h-[320px] object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                    </div>
                </div>
                <!-- Text / List -->
                <div class="lg:col-span-6 text-left space-y-6">
                    <div class="space-y-2">
                        <h3 class="text-2.5xl sm:text-3.5xl font-bold text-brand-dark font-display">Ground Covers</h3>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                    </div>
                    <ul class="space-y-3.5">
                        <?php 
                        $items = ["Malaysian Grass", "Australian Grass"];
                        foreach ($items as $item): 
                        ?>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-gray-700 font-light">
                            <span class="w-5 h-5 rounded-full bg-brand-accent/10 flex items-center justify-center text-brand-accent flex-shrink-0">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </span>
                            <span><?php echo $item; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Category 4: Pebbles & Stepping Stones (Alternating) -->
            <div id="pebbles-stepping-stones" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center scroll-mt-24">
                <!-- Text / List (Left on Desktop) -->
                <div class="lg:col-span-6 text-left space-y-6 lg:order-1 order-2">
                    <div class="space-y-2">
                        <h3 class="text-2.5xl sm:text-3.5xl font-bold text-brand-dark font-display">Pebbles & Stepping Stones</h3>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                    </div>
                    <ul class="space-y-3.5">
                        <?php 
                        $items = ["Natural Stones", "Pebbles"];
                        foreach ($items as $item): 
                        ?>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-gray-700 font-light">
                            <span class="w-5 h-5 rounded-full bg-brand-accent/10 flex items-center justify-center text-brand-accent flex-shrink-0">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </span>
                            <span><?php echo $item; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <!-- Image (Right on Desktop) -->
                <div class="lg:col-span-6 relative flex justify-center group lg:order-2 order-1">
                    <div class="absolute -inset-4 bg-brand-light rounded-2xl transform rotate-1.5 z-0 border border-brand-primary/10 shadow-lg"></div>
                    <div class="absolute -inset-2 border-2 border-brand-gold/30 rounded-2xl transform -rotate-1 z-0 pointer-events-none"></div>
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-white w-full">
                        <img src="assets/images/products/pebbles_stepping.jpg" alt="Pebbles and Stepping Stones" class="w-full h-[320px] object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                    </div>
                </div>
            </div>

            <!-- Category 5: Cement Garden-Ware -->
            <div id="cement-garden-ware" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center scroll-mt-24">
                <!-- Image -->
                <div class="lg:col-span-6 relative flex justify-center group">
                    <div class="absolute -inset-4 bg-brand-light rounded-2xl transform -rotate-1.5 z-0 border border-brand-primary/10 shadow-lg"></div>
                    <div class="absolute -inset-2 border-2 border-brand-gold/30 rounded-2xl transform rotate-1 z-0 pointer-events-none"></div>
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-white w-full">
                        <img src="assets/images/products/cement_garden.jpg" alt="Cement Garden-Ware" class="w-full h-[320px] object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-brand-dark/10 group-hover:bg-transparent transition-all duration-300"></div>
                    </div>
                </div>
                <!-- Text / List -->
                <div class="lg:col-span-6 text-left space-y-6">
                    <div class="space-y-2">
                        <h3 class="text-2.5xl sm:text-3.5xl font-bold text-brand-dark font-display">Cement Garden-Ware</h3>
                        <img src="assets/images/common/separator.png" alt="separator" class="h-auto w-16 object-contain">
                    </div>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3.5">
                        <?php 
                        $items = ["Cement Titanium Pots", "Concrete Curbs", "Concrete Sleepers", "Paving Blocks", "Water Fountains", "Garden Furniture"];
                        foreach ($items as $item): 
                        ?>
                        <li class="flex items-center gap-3 text-sm sm:text-base text-gray-700 font-light">
                            <span class="w-5 h-5 rounded-full bg-brand-accent/10 flex items-center justify-center text-brand-accent flex-shrink-0">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </span>
                            <span><?php echo $item; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
