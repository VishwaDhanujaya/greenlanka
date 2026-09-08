<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " | Green Lanka" : "Green Lanka - Landscape Consultant, Design Developer & Contractor"; ?></title>
    <meta name="description" content="<?php echo isset($metaDesc) ? $metaDesc : "Green Lanka Agri & Horticulture is Sri Lanka's leading Landscape Consultant, Design Developer, and Landscape Contractor delivering turnkey excellence."; ?>">
    
    <!-- Canonical & Social Metadata -->
    <link rel="canonical" href="https://www.greenlankagroup.com/<?php echo (basename($_SERVER['PHP_SELF'], '.php') == 'index') ? '' : basename($_SERVER['PHP_SELF'], '.php'); ?>">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo isset($pageTitle) ? $pageTitle . " | Green Lanka" : "Green Lanka - Landscape Consultant, Design Developer & Contractor"; ?>">
    <meta property="og:description" content="<?php echo isset($metaDesc) ? $metaDesc : "Green Lanka Agri & Horticulture is Sri Lanka's leading Landscape Consultant, Design Developer, and Landscape Contractor."; ?>">
    <meta property="og:url" content="https://www.greenlankagroup.com/<?php echo (basename($_SERVER['PHP_SELF'], '.php') == 'index') ? '' : basename($_SERVER['PHP_SELF'], '.php'); ?>">
    <meta property="og:site_name" content="Green Lanka">
    <meta property="og:image" content="https://www.greenlankagroup.com/assets/images/common/logo.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo isset($pageTitle) ? $pageTitle . " | Green Lanka" : "Green Lanka - Landscape Consultant, Design Developer & Contractor"; ?>">
    <meta name="twitter:description" content="<?php echo isset($metaDesc) ? $metaDesc : "Green Lanka Agri & Horticulture is Sri Lanka's leading Landscape Consultant, Design Developer, and Landscape Contractor."; ?>">
    <meta name="twitter:image" content="https://www.greenlankagroup.com/assets/images/common/logo.png">
    
    <!-- AlpineJS for micro-interactions (collapsible menus, sliders, modals) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Google Fonts CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            light: '#f4f9f4',
                            subtle: '#e7f1e7',
                            accent: '#4e9f3d',      // bright green accent
                            primary: '#2c5e3b',     // main brand dark green
                            dark: '#142d1d',        // deep forest color
                            gold: '#e2b13c',        // yellow-gold accent for icons/dividers
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['"Cinzel"', 'serif'],
                        accent: ['"Playfair Display"', 'serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out forwards',
                        'slide-up': 'slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Custom CSS Components & Global Styles -->
    <style type="text/tailwindcss">
        @layer base {
            html {
                scroll-behavior: smooth;
            }
            body {
                @apply font-sans bg-[#fbfdfb] text-gray-800 antialiased selection:bg-brand-primary/20 selection:text-brand-dark;
            }
            h1, h2, h3, h4, h5, h6 {
                @apply font-display tracking-wide text-brand-dark;
            }
        }

        @layer components {
            .btn-primary {
                @apply inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-brand-primary hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-primary transition-all duration-300 transform hover:-translate-y-0.5 shadow-md hover:shadow-lg;
            }
            .btn-accent {
                @apply inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-brand-accent hover:bg-brand-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-accent transition-all duration-300 transform hover:-translate-y-0.5 shadow-md hover:shadow-lg;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1fdf3;
        }
        ::-webkit-scrollbar-thumb {
            background: #2c5e3b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #142d1d;
        }

        /* Glassmorphism Classes */
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .glass-panel-dark {
            background: rgba(20, 45, 29, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* Text stroke helper for decorative elements */
        .text-outline {
            -webkit-text-stroke: 1px rgba(44, 94, 59, 0.3);
            color: transparent;
        }
    </style>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/common/logo.png">
</head>
<body class="flex flex-col min-h-screen">
