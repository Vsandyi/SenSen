<?php

session_start();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Señora's Restaurant</title>
    <link rel="icon" type="image/png" href="img/senora.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                fontFamily: {
                    sans: ['Inter', 'system-ui', 'sans-serif'],
                    display: ['Poppins', 'sans-serif'],
                    pacifico: ['Pacifico', 'cursive'],
                    heading: ['Georgia', 'serif'],
                    body: ['Inter', 'sans-serif'],
                },
                extend: {
                    colors: {
                        primary: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            200: '#fed7aa',
                            300: '#fdba74',
                            400: '#fb923c',
                            500: '#f39200',
                            600: '#ea580c',
                            700: '#c2410c',
                            800: '#9a3412',
                            900: '#7c2d12',
                            950: '#431407'
                        },
                        secondary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617'
                        },
                        light: {
                            DEFAULT: '#F8FAFC',
                            50: '#ffffff',
                            100: '#f8fafc',
                            200: '#f1f5f9',
                            300: '#e2e8f0'
                        },
                        accent: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            200: '#fecaca',
                            300: '#fca5a5',
                            400: '#f87171',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'scale-in': 'scaleIn 0.2s ease-out',
                        'pulse-soft': 'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'bounce-soft': 'bounce 1s infinite',
                        'gradient': 'gradient 15s ease infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        slideUp: {
                            '0%': {
                                transform: 'translateY(10px)',
                                opacity: '0'
                            },
                            '100%': {
                                transform: 'translateY(0)',
                                opacity: '1'
                            }
                        },
                        scaleIn: {
                            '0%': {
                                transform: 'scale(0.95)',
                                opacity: '0'
                            },
                            '100%': {
                                transform: 'scale(1)',
                                opacity: '1'
                            }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' }
                        },
                        gradient: {
                            '0%, 100%': {
                                'background-size': '200% 200%',
                                'background-position': 'left center'
                            },
                            '50%': {
                                'background-size': '200% 200%',
                                'background-position': 'right center'
                            }
                        }
                    },
                    backdropBlur: {
                        xs: '2px',
                    }
                },
            },
        };
    </script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&family=Pacifico&display=swap');

        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .text-gradient {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #ffffff;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(243, 146, 0, 0.15);
            background-color: #ffffff;
        }

        .fade-in {
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .glow {
            box-shadow: 0 0 20px rgba(243, 146, 0, 0.3);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #f39200;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #fb923c;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(248, 250, 252, 0.95);
            backdrop-filter: blur(6px);
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            max-width: 90%;
            max-height: 90vh;
            animation: zoomIn 0.3s ease;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(243, 146, 0, 0.2);
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Glassmorphism effects */
        .glass {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .glass-dark {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Gradient backgrounds */
        .gradient-primary {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
        }

        .gradient-secondary {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        /* Mobile-specific improvements */
        @media (max-width: 768px) {
            .mobile-text-xl {
                font-size: 1.25rem;
            }

            .mobile-text-3xl {
                font-size: 1.875rem;
            }

            .mobile-text-4xl {
                font-size: 2.25rem;
            }

            .mobile-p-4 {
                padding: 1rem;
            }

            .mobile-py-12 {
                padding-top: 3rem;
                padding-bottom: 3rem;
            }

            .mobile-py-16 {
                padding-top: 4rem;
                padding-bottom: 4rem;
            }

            .mobile-gap-4 {
                gap: 1rem;
            }

            .mobile-gap-6 {
                gap: 1.5rem;
            }

            .mobile-min-h-40 {
                min-height: 10rem;
            }

            .mobile-menu-item {
                height: auto;
            }

            .mobile-menu-item img {
                height: 12rem;
            }

            .mobile-grid-1 {
                grid-template-columns: 1fr;
            }

            .mobile-flex-col {
                flex-direction: column;
            }

            .mobile-w-full {
                width: 100%;
            }

            .mobile-text-center {
                text-align: center;
            }

            .mobile-space-y-4 > * + * {
                margin-top: 1rem;
            }

            .mobile-space-y-6 > * + * {
                margin-top: 1.5rem;
            }
        }

        /* Enhanced Navigation Styles */
        #navbar {
            background: rgba(248, 250, 252, 0.95);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid #cbd5e1;
        }

        #navbar.scrolled {
            background: rgba(248, 250, 252, 0.98);
            box-shadow: 0 4px 30px rgba(243, 146, 0, 0.15);
        }

        /* Smooth hover animations */
        .nav-link {
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #334155;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #f39200, #fb923c);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover {
            color: #f39200;
        }

        .nav-link:hover::after {
            width: 80%;
        }

        /* Mobile menu enhancements */
        #mobileMenu {
            animation: slideDown 0.3s ease-out;
            background: rgba(248, 250, 252, 0.95);
            border-top: 1px solid #cbd5e1;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* New Shape Design Styles */
        .shape-bg {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }

        .shape-bg::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            top: -50%;
            left: -50%;
            background: radial-gradient(circle, rgba(243, 146, 0, 0.03) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
            z-index: 0;
        }

        .shape-bg::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(243, 146, 0, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(243, 146, 0, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(243, 146, 0, 0.03) 0%, transparent 50%);
            z-index: 0;
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            overflow: hidden;
            z-index: 0;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(243, 146, 0, 0.1) 0%, rgba(251, 146, 60, 0.05) 100%);
            animation: float 15s ease-in-out infinite;
        }

        .floating-shape:nth-child(1) {
            width: 150px;
            height: 150px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            width: 100px;
            height: 100px;
            top: 20%;
            right: 10%;
            animation-delay: 2s;
        }

        .floating-shape:nth-child(3) {
            width: 120px;
            height: 120px;
            bottom: 15%;
            left: 15%;
            animation-delay: 4s;
        }

        .floating-shape:nth-child(4) {
            width: 80px;
            height: 80px;
            bottom: 25%;
            right: 5%;
            animation-delay: 6s;
        }

        .floating-shape:nth-child(5) {
            width: 200px;
            height: 200px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: 8s;
        }

        .geometric-pattern {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background-image: 
                linear-gradient(30deg, rgba(243, 146, 0, 0.03) 12%, transparent 12.5%, transparent 87%, rgba(243, 146, 0, 0.03) 87.5%, rgba(243, 146, 0, 0.03)),
                linear-gradient(150deg, rgba(243, 146, 0, 0.03) 12%, transparent 12.5%, transparent 87%, rgba(243, 146, 0, 0.03) 87.5%, rgba(243, 146, 0, 0.03)),
                linear-gradient(30deg, rgba(243, 146, 0, 0.03) 12%, transparent 12.5%, transparent 87%, rgba(243, 146, 0, 0.03) 87.5%, rgba(243, 146, 0, 0.03)),
                linear-gradient(150deg, rgba(243, 146, 0, 0.03) 12%, transparent 12.5%, transparent 87%, rgba(243, 146, 0, 0.03) 87.5%, rgba(243, 146, 0, 0.03)),
                linear-gradient(60deg, rgba(243, 146, 0, 0.05) 25%, transparent 25.5%, transparent 75%, rgba(243, 146, 0, 0.05) 75%, rgba(243, 146, 0, 0.05)),
                linear-gradient(60deg, rgba(243, 146, 0, 0.05) 25%, transparent 25.5%, transparent 75%, rgba(243, 146, 0, 0.05) 75%, rgba(243, 146, 0, 0.05));
            background-size: 80px 140px;
            background-position: 0 0, 0 0, 40px 70px, 40px 70px, 0 0, 40px 70px;
            opacity: 0.3;
            z-index: 0;
        }

        .section-content {
            position: relative;
            z-index: 10;
        }

        /* Additional custom styles for enhanced UI */
        .animate-pulse-soft {
            animation: pulseSoft 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulseSoft {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.8;
            }
        }

        /* Enhanced Menu Item Cards */
        .menu-card {
            background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
            border-radius: 20px;
            overflow: hidden;
            border: 2px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            height: 100%;
            cursor: pointer;
        }
        
        .menu-card:hover {
            border-color: #f39200;
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(243, 146, 0, 0.15);
        }
        
        .menu-card-image {
            height: 220px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .menu-card:hover .menu-card-image {
            transform: scale(1.05);
        }
        
        .menu-card-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 4px 12px rgba(243, 146, 0, 0.3);
        }
        
        /* Zoom Effect */
        .zoom-container {
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
        
        .zoom-overlay-text {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px;
            text-align: center;
            font-size: 0.875rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .zoom-container:hover .zoom-overlay-text {
            opacity: 1;
        }

        /* Enhanced Price Tag */
        .price-tag {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 1.125rem;
            box-shadow: 0 4px 12px rgba(243, 146, 0, 0.3);
        }

        /* Category Tag */
        .category-tag {
            background: rgba(243, 146, 0, 0.1);
            color: #f39200;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(243, 146, 0, 0.2);
        }

        /* Back to Top Button */
        .back-to-top {
            transition: all 0.3s ease;
        }
        
        .back-to-top:hover {
            transform: translateY(-3px);
        }

        /* Menu Category Styles */
        .category-tabs-container {
            position: relative;
            overflow: hidden;
            padding: 0 50px;
        }

        .category-tabs {
            display: flex;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding: 1rem 0;
            transition: transform 0.3s ease;
            scroll-behavior: smooth;
        }
        
        .category-tabs::-webkit-scrollbar {
            display: none;
        }
        
        .category-tab {
            flex: 0 0 auto;
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            font-weight: 600;
            transition: all 0.3s ease;
            white-space: nowrap;
            margin: 0 0.5rem;
            cursor: pointer;
        }
        
        .category-tab.active {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(243, 146, 0, 0.3);
        }
        
        .category-tab:not(.active) {
            background-color: #e2e8f0;
            color: #64748b;
        }
        
        .category-tab:not(.active):hover {
            background-color: #f1f5f9;
            color: #334155;
        }

        /* Carousel Navigation Buttons */
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.3s ease;
            border: none;
            outline: none;
        }

        .carousel-btn:hover {
            background: #f39200;
            color: white;
            box-shadow: 0 6px 16px rgba(243, 146, 0, 0.3);
        }

        .carousel-btn.prev {
            left: 0;
        }

        .carousel-btn.next {
            right: 0;
        }

        @media (max-width: 768px) {
            .carousel-btn {
                display: none;
            }
            
            .category-tabs-container {
                padding: 0 15px;
            }
        }

        /* Enhanced Menu Item Details */
        .menu-item-details {
            position: relative;
            overflow: hidden;
        }

        .menu-item-details::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(243, 146, 0, 0.05) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .menu-card:hover .menu-item-details::before {
            opacity: 1;
        }

        /* Enhanced Item Details Modal */
        .item-details-modal {
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            background: white;
            position: relative;
        }

        .item-details-header {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 20px 20px 0 0;
        }

        .item-details-body {
            padding: 1.5rem;
        }

        .item-details-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .item-details-description {
            font-size: 1rem;
            line-height: 1.6;
            color: #64748b;
            margin-bottom: 1.5rem;
        }

        .item-details-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body class="bg-light-100 text-secondary-900">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/95 backdrop-blur-xl border-b border-secondary-300 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 gradient-primary rounded-full flex items-center justify-center shadow-lg shadow-primary-500/30">
                        <img src="img/senora.png" alt="Delicious Food" class="rounded-full shadow-2xl w-full h-auto">
                    </div>
                    <span class="text-2xl font-bold text-secondary-800 font-display">Señora's</span>
                    <span class="text-primary-500 text-sm font-semibold hidden sm:block">EST.2018</span>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="index.php" class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Home</a>
                    <a href="about.php" class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">About</a>
                    <a href="services.php" class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Services</a>
                    <a href="menu.php" class="nav-link text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg bg-primary-500/10">Menu</a>
                    <a href="booking.php" class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Reservation</a>
                    <a href="index.php#reservation" class="gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-2.5 rounded-full transition-all duration-300 shadow-lg shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105 font-semibold">
                        Book Table
                    </a>


                     <button onclick="openLoginModal()"
                        class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">
                        Admin Login
                    </button>
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-secondary-800 hover:text-primary-500 transition-colors" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white/95 backdrop-blur-xl border-t border-secondary-300">
            <div class="px-4 py-6 space-y-2">
                <a href="index.php" class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10" onclick="toggleMobileMenu()">Home</a>
                <a href="about.php" class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10" onclick="toggleMobileMenu()">About</a>
                <a href="services.php" class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10" onclick="toggleMobileMenu()">Services</a>
                <a href="menu.php" class="block text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg bg-primary-500/10" onclick="toggleMobileMenu()">Menu</a>
                <a href="booking.php" class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10" onclick="toggleMobileMenu()">Reservation</a>
                <a href="index.php#reservation" class="block gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-full text-center mt-4 transition-all duration-300 shadow-lg shadow-primary-500/30 font-semibold" onclick="toggleMobileMenu()">Book Table</a>
            
             <button onclick="openLoginModal()"
                        class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">
                        Admin Login
                    </button>
            
            
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-[70vh] flex items-center pt-20 relative overflow-hidden shape-bg">
        <!-- Floating shapes -->
        <div class="floating-shapes">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>

        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-24 -right-24 w-72 h-72 bg-gradient-to-br from-primary-200/30 to-primary-300/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-gradient-to-tr from-primary-100/40 to-primary-200/30 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="text-center fade-in">
                <div class="inline-flex items-center justify-center mb-6">
                    <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full shadow-lg shadow-primary-500/10 animate-pulse-soft">
                        Culinary Excellence
                    </span>
                    <div class="hidden md:block h-0.5 w-12 bg-gradient-to-r from-primary-500 to-transparent ml-4"></div>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 font-display">
                    Our <span class="text-gradient">Delicious Menu</span>
                </h1>
                <p class="text-secondary-700 text-lg max-w-2xl mx-auto">
                    Explore our wide selection of Filipino favorites and international dishes, all made with the finest ingredients and served with passion.
                </p>
                <div class="mt-8 flex flex-wrap gap-4 justify-center">
                    <a href="#menu-items" class="gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-8 py-4 rounded-2xl font-semibold transition-all duration-300 shadow-2xl shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105 inline-flex items-center">
                        Explore Menu
                        <i class="fas fa-arrow-down ml-3"></i>
                    </a>
                    <a href="index.php#reservation" class="bg-white text-primary-600 hover:bg-gray-100 px-8 py-4 rounded-2xl font-semibold transition-all duration-300 shadow-2xl shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105 inline-flex items-center">
                        Book Now
                        <i class="fas fa-calendar-check ml-3"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Categories -->
    <section class="py-8 bg-white/80 backdrop-blur-sm sticky top-20 z-40 shadow-lg">
        <div class="max-w-7xl mx-auto">
            <div class="category-tabs-container">
                <button class="carousel-btn prev" onclick="scrollCategories('prev')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="category-tabs" id="categoryTabs">
                    <button class="category-tab active" data-category="all">All Items</button>
                    <button class="category-tab" data-category="rice-meals">Rice Meals</button>
                    <button class="category-tab" data-category="fried-chicken">Pinoystyle Fried Chicken</button>
                    <button class="category-tab" data-category="burgers">Burgers & Sandwiches</button>
                    <button class="category-tab" data-category="boodle">Boodle Bilao</button>
                    <button class="category-tab" data-category="ala-carte">Ala Carte</button>
                    <button class="category-tab" data-category="pastil">Chicken Pastil</button>
                    <button class="category-tab" data-category="desserts">Desserts</button>
                    <button class="category-tab" data-category="drinks">Drinks</button>
                </div>
                <button class="carousel-btn next" onclick="scrollCategories('next')">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Menu Items -->
    <section id="menu-items" class="py-16 relative overflow-hidden shape-bg">
        <!-- Floating shapes -->
        <div class="floating-shapes">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <!-- All Items Grid -->
            <div id="all-items" class="menu-category active">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8" id="all-items-grid">
                    <?php
                    // Include database connection
                    include 'Senoras/db.php';
                    
                    // Function to map database categories to filter slugs
                    function getCategorySlug($category) {
                        $categoryMap = [
                            'rice meals' => 'rice-meals',
                            'special pinoystyle fried' => 'fried-chicken',
                            'burgers & sandwich' => 'burgers',
                            'family: boodle bilao' => 'boodle',
                            'special: ala carte' => 'ala-carte',
                            'chicken pastil ala senora' => 'pastil',
                            'frappuccino' => 'drinks',
                            'non-coffee' => 'drinks',
                            'iced coffee' => 'drinks',
                            'milkshake' => 'drinks',
                            'mocktail' => 'drinks',
                            'hot coffee' => 'drinks',
                            'tasty: pasta' => 'desserts',
                            'flavours' => 'desserts',
                            'special: fried rice' => 'rice-meals',
                            'appetizer' => 'ala-carte'
                        ];
                        
                        return $categoryMap[$category] ?? strtolower(str_replace(' ', '-', $category));
                    }
                    
                    // Function to render a menu item card
                    function renderMenuItem($item) {
                        $categorySlug = getCategorySlug($item['category']);
                        
                        // Fix image path - check if it's a full path or just filename
                        $imagePath = $item['photo'];
                        if (!empty($imagePath)) {
                            // If it's just a filename, prepend the path
                            if (strpos($imagePath, '/') === false && strpos($imagePath, '\\') === false) {
                                $imagePath = 'Senoras/uploads/' . $imagePath;
                            }
                        } else {
                            $imagePath = 'img/menu-placeholder.jpg';
                        }
                        
                        // Check if image exists, otherwise use placeholder
                        if (!file_exists($imagePath)) {
                            $imagePath = 'img/menu-placeholder.jpg';
                        }
                        
                        $price = number_format($item['price'], 2);
                        
                        // Generate a badge if the item is featured or popular
                        $badge = '';
                        if (isset($item['featured']) && $item['featured']) {
                            $badge = "<div class='menu-card-badge'><i class='fas fa-star mr-1'></i> Featured</div>";
                        } elseif (isset($item['popular']) && $item['popular']) {
                            $badge = "<div class='menu-card-badge'><i class='fas fa-fire mr-1'></i> Popular</div>";
                        }
                        
                        return "
                        <div class='menu-card card-hover' data-categories='{$categorySlug}' onclick='showItemDetails({$item['id']})'>
                            {$badge}
                            <div class='zoom-container'>
                                <img src='{$imagePath}' alt='{$item['name']}' class='menu-card-image' onerror=\"this.src='img/menu-placeholder.jpg'\">
                                <div class='zoom-overlay-text'>Click for Details</div>
                            </div>
                            <div class='p-6 menu-item-details'>
                                <div class='flex justify-between items-start mb-2'>
                                    <h3 class='text-xl font-bold text-secondary-900'>{$item['name']}</h3>
                                    <span class='price-tag'>₱{$price}</span>
                                </div>
                                <p class='text-secondary-700 mb-4 line-clamp-2'>{$item['description']}</p>
                                <div class='flex justify-between items-center'>
                                    <span class='category-tag'>{$item['category']}</span>
                                    <span class='text-primary-500 flex items-center'>
                                        <i class='fas fa-info-circle mr-1'></i> Details
                                    </span>
                                </div>
                            </div>
                        </div>";
                    }
                    
                    try {
                        // Fetch all active menu items
                        $stmt = $pdo->query("SELECT * FROM menu WHERE status = 'active' ORDER BY category, name");
                        $menuItems = $stmt->fetchAll();
                        
                        // Group items by category for filtering
                        $itemsByCategory = [];
                        
                        foreach ($menuItems as $item) {
                            $categorySlug = getCategorySlug($item['category']);
                            
                            if (!isset($itemsByCategory[$categorySlug])) {
                                $itemsByCategory[$categorySlug] = [];
                            }
                            
                            $itemsByCategory[$categorySlug][] = $item;
                        }
                        
                        // Display all items
                        foreach ($menuItems as $item) {
                            echo renderMenuItem($item);
                        }
                        
                    } catch (PDOException $e) {
                        echo "<div class='col-span-3 text-center text-red-500'>Error loading menu items: " . $e->getMessage() . "</div>";
                    }
                    ?>
                </div>
            </div>
            
            <!-- Individual Category Sections -->
            <?php
            // Create category sections
            if (isset($itemsByCategory)) {
                foreach ($itemsByCategory as $categorySlug => $items) {
                    if (!empty($items)) {
                        echo "<div id='{$categorySlug}' class='menu-category hidden'>";
                        echo "<h2 class='text-3xl font-bold mb-8 text-center text-secondary-900'>{$items[0]['category']}</h2>";
                        echo "<div class='grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8'>";
                        
                        foreach ($items as $item) {
                            echo renderMenuItem($item);
                        }
                        
                        echo "</div>";
                        echo "</div>";
                    }
                }
            }
            ?>
        </div>
    </section>

    <!-- Full Menu Gallery Section -->
    <section class="py-16 relative overflow-hidden shape-bg">
        <!-- Geometric pattern -->
        <div class="geometric-pattern"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="text-center mb-12 md:mb-16 fade-in">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Full Menu</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">Complete Menu Gallery</h2>
                <p class="text-secondary-700 max-w-2xl mx-auto">Browse our complete menu with all items and prices</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <!-- Menu Image 1 -->
                <div class="menu-card cursor-pointer mobile-menu-item rounded-xl overflow-hidden" onclick="openModal('img/menu1.jpg', 'Menu Page 1')">
                    <img src="img/menu1.jpg" alt="Menu Page 1" class="w-full h-40 md:h-64 object-cover" onerror="this.src='img/menu-placeholder.jpg'">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 hover:opacity-100 transition-all duration-500 flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>
                
                <!-- Menu Image 2 -->
                <div class="menu-card cursor-pointer mobile-menu-item rounded-xl overflow-hidden" onclick="openModal('img/menu2.jpg', 'Menu Page 2')">
                    <img src="img/menu2.jpg" alt="Menu Page 2" class="w-full h-40 md:h-64 object-cover" onerror="this.src='img/menu-placeholder.jpg'">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 hover:opacity-100 transition-all duration-500 flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>
                
                <!-- Menu Image 3 -->
                <div class="menu-card cursor-pointer mobile-menu-item rounded-xl overflow-hidden" onclick="openModal('img/menu3.jpg', 'Menu Page 3')">
                    <img src="img/menu3.jpg" alt="Menu Page 3" class="w-full h-40 md:h-64 object-cover" onerror="this.src='img/menu-placeholder.jpg'">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 hover:opacity-100 transition-all duration-500 flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>
                
                <!-- Menu Image 4 -->
                <div class="menu-card cursor-pointer mobile-menu-item rounded-xl overflow-hidden" onclick="openModal('img/menu4.jpg', 'Menu Page 4')">
                    <img src="img/menu4.jpg" alt="Menu Page 4" class="w-full h-40 md:h-64 object-cover" onerror="this.src='img/menu-placeholder.jpg'">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 hover:opacity-100 transition-all duration-500 flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="index.php#reservation" class="inline-flex items-center gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-8 py-4 rounded-full font-semibold transition-all duration-300 shadow-2xl shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105">
                    <i class="fas fa-calendar-check mr-2"></i>
                    Book A Table
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 gradient-primary relative overflow-hidden">
        <!-- Floating shapes -->
        <div class="floating-shapes">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Taste Our Delicious Menu?</h2>
            <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">
                Book a table today and experience the authentic flavors of Señora's Restaurant
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="index.php#reservation" class="bg-white text-primary-600 hover:bg-gray-100 px-8 py-4 rounded-full font-semibold transition-all duration-300 inline-flex items-center shadow-2xl hover:scale-105">
                    Book a Table
                    <i class="fas fa-calendar-check ml-2"></i>
                </a>
                <a href="tel:+639630117138" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-primary-600 px-8 py-4 rounded-full font-semibold transition-all duration-300 inline-flex items-center hover:scale-105">
                    Call Now
                    <i class="fas fa-phone ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-primary-200 py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 mb-8 md:mb-12">
                <div class="mobile-text-center md:text-left">
                    <div class="flex items-center space-x-3 mb-6 justify-center md:justify-start">
                        <div class="w-12 h-12 gradient-primary rounded-full flex items-center justify-center">
                            <i class="fas fa-utensils text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold text-gradient">Señora's</span>
                    </div>
                    <p class="text-secondary-700 mb-6">Bringing the warmth of home-cooked Filipino meals to every table since 2018.</p>
                    <div class="flex space-x-4 justify-center md:justify-start">
                        <a href="https://www.facebook.com/SenorasCafe" class="w-10 h-10 bg-primary-100 hover:bg-primary-500 rounded-full flex items-center justify-center transition-colors text-secondary-700 hover:text-white">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                       
                    </div>
                </div>
                
                <div class="mobile-text-center md:text-left">
                    <h3 class="text-xl font-bold mb-6 text-secondary-900">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="about.php" class="text-secondary-700 hover:text-primary-600 transition-colors">About Us</a></li>
                        <li><a href="services.php" class="text-secondary-700 hover:text-primary-600 transition-colors">Our Services</a></li>
                        <li><a href="menu.php" class="text-secondary-700 hover:text-primary-600 transition-colors">Our Menu</a></li>
                      
                    </ul>
                </div>
                
                <div class="mobile-text-center md:text-left">
                    <h3 class="text-xl font-bold mb-6 text-secondary-900">Contact Info</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start space-x-3 justify-center md:justify-start">
                            <i class="fas fa-map-marker-alt text-primary-600 mt-1"></i>
                            <span class="text-secondary-700">9338+PX9, Gapan, General Tinio, Nueva Ecija</span>
                        </li>
                        <li class="flex items-center space-x-3 justify-center md:justify-start">
                            <i class="fas fa-phone text-primary-600"></i>
                            <span class="text-secondary-700">+639630117138</span>
                        </li>
                        <li class="flex items-center space-x-3 justify-center md:justify-start">
                            <i class="fas fa-envelope text-primary-600"></i>
                            <span class="text-secondary-700">info@senoras.com</span>
                        </li>
                    </ul>
                </div>
                
                <div class="mobile-text-center md:text-left">
                    <h3 class="text-xl font-bold mb-6 text-secondary-900">Opening Hours</h3>
                    <ul class="space-y-3">
                        <li class="flex justify-between text-secondary-700">
                            <span>Monday - Saturday</span>
                            <span class="text-primary-600">10AM - 9PM</span>
                        </li>
                        <li class="flex justify-between text-secondary-700">
                            <span>Sunday</span>
                            <span class="text-primary-600">10AM - 10PM</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-primary-200 pt-8 text-center">
                <p class="text-secondary-700">© 2024 Señora's Restaurant. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Image Modal -->
    <div id="imageModal" class="modal" onclick="closeModal()">
        <div class="relative" onclick="event.stopPropagation()">
            <img src="" alt="Menu Image" class="modal-content" id="modalImage">
            <div class="absolute top-4 left-4 bg-black/70 text-white px-3 py-1 rounded-lg" id="modalTitle"></div>
            <button class="absolute top-4 md:top-8 right-4 md:right-8 text-white text-2xl md:text-4xl hover:text-primary-500 transition-colors" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <!-- Item Details Modal -->
    <div id="itemDetailsModal" class="modal" onclick="closeItemDetailsModal()">
        <div class="item-details-modal" onclick="event.stopPropagation()">
            <div class="item-details-header">
                <div class="flex justify-between items-center">
                    <h3 id="detailItemName" class="text-2xl font-bold text-white"></h3>
                    <button class="text-white hover:text-primary-200 text-xl" onclick="closeItemDetailsModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="item-details-body">
                <img id="detailItemImage" src="" alt="" class="item-details-image">
                <p id="detailItemDescription" class="item-details-description"></p>
            </div>
            <div class="item-details-footer">
                <div class="flex items-center space-x-4">
                    <span id="detailItemPrice" class="price-tag"></span>
                    <span id="detailItemCategory" class="category-tag"></span>
                </div>
                <button class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2 rounded-full transition-colors font-semibold" onclick="closeItemDetailsModal()">
                    Close
                </button>
            </div>
        </div>
    </div>




    <!-- Back to Top Button -->
    <button onclick="scrollToTop()" id="backToTop" class="fixed bottom-4 md:bottom-8 right-4 md:right-8 w-12 h-12 md:w-14 md:h-14 gradient-primary text-white rounded-full shadow-lg transition-all duration-300 opacity-0 pointer-events-none flex items-center justify-center z-50 back-to-top">
        <i class="fas fa-arrow-up text-lg md:text-xl"></i>
    </button>




    
                        <!-- Admin Login Modal -->
<div id="loginModal" class="modal" onclick="closeLoginModal()">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full modal-content border border-primary-200 shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 gradient-primary rounded-xl flex items-center justify-center">
                    <i class="fas fa-lock text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-secondary-900">Admin Login</h3>
            </div>
            <button class="text-secondary-700 hover:text-primary-600 transition-colors" onclick="closeLoginModal()">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form method="POST" action="Senoras/admin_login.php" class="space-y-6">
            <div class="space-y-4">
                <div>
                    <label for="username" class="block text-sm font-medium text-secondary-700 mb-2">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-primary-500"></i>
                        </div>
                        <input type="text" 
                               name="username" 
                               id="username" 
                               required
                               class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                               placeholder="Enter your username">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-secondary-700 mb-2">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-key text-primary-500"></i>
                        </div>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               required
                               class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                               placeholder="Enter your password">
                    </div>
                </div>
            </div>

            <div class="flex space-x-4">
                <button type="submit" 
                        class="flex-1 gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 hover:scale-105 flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Login
                </button>
                <button type="button" 
                        onclick="closeLoginModal()"
                        class="flex-1 border-2 border-primary-500 text-primary-500 hover:bg-primary-500 hover:text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 flex items-center justify-center">
                    <i class="fas fa-times mr-2"></i>
                    Close
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Error Login Modal -->
<div id="errorLoginModal" class="modal" onclick="closeErrorModal()">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full modal-content border border-accent-200 shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 gradient-danger rounded-xl flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-secondary-900 text-red-600">Login Error</h3>
            </div>
            <button class="text-secondary-700 hover:text-red-600 transition-colors" onclick="closeErrorModal()">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="text-center py-4">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-times text-red-600 text-2xl"></i>
            </div>
            <p class="text-secondary-700 text-lg mb-2">Invalid username or password</p>
            <p class="text-secondary-600">Please check your credentials and try again.</p>
        </div>
        
        <div class="flex justify-center mt-6">
            <button onclick="closeErrorModal()" 
                    class="gradient-danger hover:from-red-600 hover:to-red-700 text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg shadow-red-500/25 hover:shadow-red-500/40 hover:scale-105 flex items-center justify-center">
                <i class="fas fa-redo mr-2"></i>
                Try Again
            </button>
        </div>
    </div>
</div>





    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
        
        // Category Tabs Carousel
        let currentScrollPosition = 0;
        const scrollAmount = 200;
        const tabsContainer = document.getElementById('categoryTabs');
        
        function scrollCategories(direction) {
            const maxScroll = tabsContainer.scrollWidth - tabsContainer.clientWidth;
            
            if (direction === 'next') {
                currentScrollPosition += scrollAmount;
                if (currentScrollPosition > maxScroll) {
                    currentScrollPosition = 0; // Reset to start for endless loop
                }
            } else {
                currentScrollPosition -= scrollAmount;
                if (currentScrollPosition < 0) {
                    currentScrollPosition = maxScroll; // Go to end for endless loop
                }
            }
            
            tabsContainer.scrollTo({
                left: currentScrollPosition,
                behavior: 'smooth'
            });
        }
        
        // Category Tabs
        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs
                document.querySelectorAll('.category-tab').forEach(t => {
                    t.classList.remove('active');
                });
                
                // Add active class to clicked tab
                tab.classList.add('active');
                
                // Hide all menu categories
                document.querySelectorAll('.menu-category').forEach(category => {
                    category.classList.add('hidden');
                    category.classList.remove('active');
                });
                
                // Show selected category
                const categoryId = tab.getAttribute('data-category');
                if (categoryId === 'all') {
                    document.getElementById('all-items').classList.remove('hidden');
                    document.getElementById('all-items').classList.add('active');
                } else {
                    const categoryElement = document.getElementById(categoryId);
                    if (categoryElement) {
                        categoryElement.classList.remove('hidden');
                        categoryElement.classList.add('active');
                    } else {
                        // If category doesn't exist, show all items
                        document.getElementById('all-items').classList.remove('hidden');
                        document.getElementById('all-items').classList.add('active');
                        // Reset tab to 'all'
                        document.querySelectorAll('.category-tab').forEach(t => {
                            t.classList.remove('active');
                        });
                        document.querySelector('[data-category="all"]').classList.add('active');
                    }
                }
            });
        });
        
        // Image Modal Functions
        function openModal(imageSrc, title = '') {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            const modalTitle = document.getElementById('modalTitle');
            
            modal.classList.add('active');
            modalImg.src = imageSrc;
            modalTitle.textContent = title;
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal() {
            const modal = document.getElementById('imageModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        
        // Item Details Modal Functions
        function showItemDetails(itemId) {
            // Fetch item details from the database via AJAX
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'get_item_details.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    
                    if (response.success) {
                        const item = response.item;
                        
                        const modal = document.getElementById('itemDetailsModal');
                        document.getElementById('detailItemName').textContent = item.name;
                        document.getElementById('detailItemDescription').textContent = item.description;
                        
                        // Fix image path
                        let imagePath = item.photo;
                        if (imagePath && !imagePath.includes('/') && !imagePath.includes('\\')) {
                            imagePath = 'Senoras/uploads/' + imagePath;
                        }
                        if (!imagePath || !fileExists(imagePath)) {
                            imagePath = 'img/menu-placeholder.jpg';
                        }
                        
                        document.getElementById('detailItemImage').src = imagePath;
                        document.getElementById('detailItemPrice').textContent = '₱' + parseFloat(item.price).toFixed(2);
                        document.getElementById('detailItemCategory').textContent = item.category;
                        
                        modal.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    } else {
                        alert('Error loading item details: ' + response.message);
                    }
                }
            };
            xhr.send('item_id=' + itemId);
        }
        
        // Helper function to check if file exists (this is a client-side approximation)
        function fileExists(url) {
            // This is a simplified check - in a real implementation, you'd need server-side validation
            return url && !url.includes('undefined') && !url.includes('null');
        }
        
        function closeItemDetailsModal() {
            const modal = document.getElementById('itemDetailsModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        
        // Scroll to Top
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        // Show/Hide Back to Top Button
        window.addEventListener('scroll', () => {
            const backToTop = document.getElementById('backToTop');
            const navbar = document.getElementById('navbar');
            
            if (window.scrollY > 300) {
                backToTop.classList.remove('opacity-0', 'pointer-events-none');
                backToTop.classList.add('opacity-100');
            } else {
                backToTop.classList.add('opacity-0', 'pointer-events-none');
                backToTop.classList.remove('opacity-100');
            }
            
            // Navbar shadow on scroll
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                navbar.classList.add('shadow-2xl');
            } else {
                navbar.classList.remove('scrolled');
                navbar.classList.remove('shadow-2xl');
            }
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    // Close mobile menu if open
                    document.getElementById('mobileMenu').classList.add('hidden');
                }
            });
        });
        
        // Close modal on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
                closeItemDetailsModal();
            }
        });

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Menu page loaded successfully');
            
            // Add data-id attributes to menu cards for easier identification
            document.querySelectorAll('.menu-card').forEach((card, index) => {
                card.setAttribute('data-id', index + 1);
            });
        });



            





  // Login Modal Functions
function openLoginModal() {
    document.getElementById('loginModal').classList.add('active');
    document.body.style.overflow = 'hidden';
    // Clear form when opening
    document.getElementById('username').value = '';
    document.getElementById('password').value = '';
}

function closeLoginModal() {
    document.getElementById('loginModal').classList.remove('active');
    document.body.style.overflow = 'auto';
}

function closeErrorModal() {
    document.getElementById('errorLoginModal').classList.remove('active');
    document.body.style.overflow = 'auto';
    // Reopen login modal after closing error
    setTimeout(openLoginModal, 300);
}

// Check for login error on page load
document.addEventListener('DOMContentLoaded', function() {
    <?php 
    if (isset($_SESSION['login_error']) && $_SESSION['login_error'] === true): 
    ?>
        setTimeout(() => {
            document.getElementById('errorLoginModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }, 500);
        
        // Reset the session variable
        <?php 
        $_SESSION['login_error'] = false;
        unset($_SESSION['login_error']); 
        ?>
    <?php endif; ?>
});

// Close modals on Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeLoginModal();
        closeErrorModal();
    }
});

    </script>
</body>
</html>