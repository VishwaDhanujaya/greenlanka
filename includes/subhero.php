<!-- Sub-Hero Section -->
<div class="relative h-[240px] md:h-[320px] bg-brand-dark overflow-hidden flex items-center justify-center">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: linear-gradient(to bottom, rgba(20, 45, 29, 0.75), rgba(20, 45, 29, 0.85)), url('assets/images/home/hero_nature_2.png');"></div>
    
    <!-- Content -->
    <div class="relative z-10 text-center space-y-2 px-4 mt-8">
        <h1 class="text-white text-3xl sm:text-4xl md:text-5xl font-bold font-display uppercase tracking-widest leading-tight">
            <?php echo isset($subheroTitle) ? $subheroTitle : 'About Us'; ?>
        </h1>
        <div class="flex items-center justify-center gap-2 text-xs sm:text-sm text-brand-light/80 font-medium uppercase tracking-wider">
            <a href="index.php" class="hover:text-brand-gold transition-colors duration-200">Home</a>
            <span class="text-white/40">/</span>
            <span class="text-brand-gold"><?php echo isset($subheroBreadcrumb) ? $subheroBreadcrumb : 'About Us'; ?></span>
        </div>
    </div>
    
    <!-- Bottom Paint-Stroke/Wave Separator -->
    <div class="absolute left-0 right-0 bottom-0 h-4 overflow-hidden pointer-events-none z-20">
        <svg class="w-full h-full fill-[#f5f2e9]" viewBox="0 0 1440 28" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 C240,15.3 480,24.6 720,24.6 C960,24.6 1200,15.3 1440,0 L1440,28 L0,28 Z" opacity="0.6"/>
            <path d="M0,0 C180,9.3 360,18.6 720,18.6 C1080,18.6 1260,9.3 1440,0 L1440,20 L0,20 Z" opacity="0.8"/>
            <path d="M0,0 C300,12 600,20 720,20 C840,20 1140,12 1440,0 L1440,14 L0,14 Z"/>
        </svg>
    </div>
</div>
