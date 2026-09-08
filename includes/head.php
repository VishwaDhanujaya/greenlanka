<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " | Green Lanka" : "Green Lanka - Landscape Consultant, Design Developer & Contractor"; ?></title>
    <meta name="description" content="<?php echo isset($metaDesc) ? $metaDesc : "Green Lanka Agri & Horticulture is Sri Lanka's leading Landscape Consultant, Design Developer, and Landscape Contractor delivering turnkey excellence."; ?>">
    
    <!-- Primary SEO Meta Tags -->
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Green Lanka Group">
    <meta name="keywords" content="<?php echo isset($metaKeywords) ? $metaKeywords : 'landscape consultant sri lanka, landscape contractor sri lanka, turnkey landscaping, landscape architecture, garden design colombo, plant export sri lanka, root balled trees, green lanka agri, greenlanka overseas landscaping, commercial landscaping'; ?>">
    <meta name="geo.region" content="LK">
    <meta name="geo.placename" content="Kelaniya, Sri Lanka">

    <!-- Canonical & Social Metadata -->
    <?php 
        $currentSlug = basename($_SERVER['PHP_SELF'], '.php');
        $canonicalUrl = 'https://www.greenlankagroup.com/' . ($currentSlug === 'index' ? '' : $currentSlug);
    ?>
    <link rel="canonical" href="<?php echo $canonicalUrl; ?>">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo isset($pageTitle) ? $pageTitle . " | Green Lanka" : "Green Lanka - Landscape Consultant, Design Developer & Contractor"; ?>">
    <meta property="og:description" content="<?php echo isset($metaDesc) ? $metaDesc : "Green Lanka Agri & Horticulture is Sri Lanka's leading Landscape Consultant, Design Developer, and Landscape Contractor."; ?>">
    <meta property="og:url" content="<?php echo $canonicalUrl; ?>">
    <meta property="og:site_name" content="Green Lanka Group">
    <meta property="og:image" content="https://www.greenlankagroup.com/assets/images/common/logo.png">
    <meta property="og:image:alt" content="Green Lanka Group Corporate Logo">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo isset($pageTitle) ? $pageTitle . " | Green Lanka" : "Green Lanka - Landscape Consultant, Design Developer & Contractor"; ?>">
    <meta name="twitter:description" content="<?php echo isset($metaDesc) ? $metaDesc : "Green Lanka Agri & Horticulture is Sri Lanka's leading Landscape Consultant, Design Developer, and Landscape Contractor."; ?>">
    <meta name="twitter:image" content="https://www.greenlankagroup.com/assets/images/common/logo.png">
    
    <!-- Schema.org JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": ["Organization", "LandscapeService", "HomeAndConstructionBusiness"],
          "@id": "https://www.greenlankagroup.com/#organization",
          "name": "Green Lanka Group",
          "alternateName": [
            "Greenlanka Agri & Horticulture (Pvt) Ltd",
            "Greenlanka Overseas Landscaping (Pvt) Ltd",
            "Green Lanka"
          ],
          "url": "https://www.greenlankagroup.com/",
          "logo": {
            "@type": "ImageObject",
            "@id": "https://www.greenlankagroup.com/#logo",
            "url": "https://www.greenlankagroup.com/assets/images/common/logo.png",
            "caption": "Green Lanka Group Logo"
          },
          "image": "https://www.greenlankagroup.com/assets/images/common/logo.png",
          "description": "Sri Lanka's leading Landscape Consultant, Design Developer, and Landscape Contractor delivering turnkey excellence locally and internationally.",
          "telephone": ["+94-113-458585", "+94-744-106835"],
          "email": "info@greenlankagroup.com",
          "address": [
            {
              "@type": "PostalAddress",
              "name": "Registered Office",
              "streetAddress": "310, Waragoda Road",
              "addressLocality": "Kelaniya",
              "postalCode": "11600",
              "addressCountry": "LK"
            },
            {
              "@type": "PostalAddress",
              "name": "Operations Centre",
              "streetAddress": "1A, Lakmal Pedesa",
              "addressLocality": "Pasyala",
              "addressCountry": "LK"
            }
          ],
          "sameAs": [
            "https://www.facebook.com/share/19cEo6xVHg/",
            "https://www.linkedin.com/in/greenlanka-agri-368a37339/"
          ],
          "areaServed": [
            { "@type": "Country", "name": "Sri Lanka" },
            { "@type": "Country", "name": "Maldives" },
            { "@type": "AdministrativeArea", "name": "Middle East" }
          ],
          "priceRange": "$$$$"
        },
        {
          "@type": "WebSite",
          "@id": "https://www.greenlankagroup.com/#website",
          "url": "https://www.greenlankagroup.com/",
          "name": "Green Lanka Group",
          "publisher": { "@id": "https://www.greenlankagroup.com/#organization" }
        }
      ]
    }
    </script>
    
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
                            surface: '#eaefe8',    // Unified alternating section separating background (darker tone)
                            cream: '#f5f2e9',      // Header & warm page backdrop
                            accent: '#4e9f3d',     // bright green accent
                            primary: '#2c5e3b',    // main brand dark green
                            dark: '#142d1d',       // deep forest color
                            gold: '#e2b13c',       // yellow-gold accent for icons/dividers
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

    <!-- Compiled Tailwind CSS & Custom Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Global Custom Styles & Overrides -->
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
            background-color: #fbfdfb;
            color: #1f2937;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        ::selection {
            background-color: rgba(44, 94, 59, 0.2);
            color: #142d1d;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: "Cinzel", serif;
            letter-spacing: 0.025em;
            color: #142d1d;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            border: 1px solid transparent;
            font-size: 1rem;
            font-weight: 500;
            border-radius: 0.375rem;
            color: #ffffff;
            background-color: #2c5e3b;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .btn-primary:hover {
            background-color: #142d1d;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .btn-accent {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            border: 1px solid transparent;
            font-size: 1rem;
            font-weight: 500;
            border-radius: 0.375rem;
            color: #ffffff;
            background-color: #4e9f3d;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .btn-accent:hover {
            background-color: #2c5e3b;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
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
