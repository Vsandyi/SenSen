<?php

session_start();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Señora's Restaurant</title>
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

        /* Enhanced Timeline Styles */
        .timeline {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background: linear-gradient(180deg, #f39200 0%, #fb923c 100%);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(243, 146, 0, 0.3);
        }
        
        .timeline-item {
            padding: 10px 40px;
            position: relative;
            width: 50%;
            box-sizing: border-box;
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            width: 30px;
            height: 30px;
            right: -15px;
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            border: 5px solid #ffffff;
            top: 15px;
            border-radius: 50%;
            z-index: 1;
            box-shadow: 0 4px 12px rgba(243, 146, 0, 0.4);
            transition: all 0.3s ease;
        }

        .timeline-item:hover::after {
            transform: scale(1.2);
            box-shadow: 0 6px 20px rgba(243, 146, 0, 0.6);
        }
        
        .left {
            left: 0;
        }
        
        .right {
            left: 50%;
        }
        
        .right::after {
            left: -15px;
        }
        
        .timeline-content {
            padding: 25px 30px;
            background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
            position: relative;
            border-radius: 16px;
            border: 2px solid #e2e8f0;
            box-shadow: 0 8px 24px rgba(243, 146, 0, 0.08);
            transition: all 0.3s ease;
        }

        .timeline-content:hover {
            border-color: #f39200;
            box-shadow: 0 12px 32px rgba(243, 146, 0, 0.15);
            transform: translateY(-3px);
        }

        .timeline-content::before {
            content: '';
            position: absolute;
            top: 20px;
            width: 0;
            height: 0;
            border-style: solid;
        }

        .left .timeline-content::before {
            right: -12px;
            border-width: 12px 0 12px 12px;
            border-color: transparent transparent transparent #e2e8f0;
        }

        .right .timeline-content::before {
            left: -12px;
            border-width: 12px 12px 12px 0;
            border-color: transparent #e2e8f0 transparent transparent;
        }
        
        @media screen and (max-width: 768px) {
            .timeline::after {
                left: 31px;
            }
            
            .timeline-item {
                width: 100%;
                padding-left: 70px;
                padding-right: 25px;
            }
            
            .timeline-item::after {
                left: 16px;
            }
            
            .right {
                left: 0%;
            }

            .timeline-content::before {
                display: none;
            }
        }

        /* Enhanced Values Grid */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .value-card {
            background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
            border-radius: 20px;
            padding: 2.5rem;
            border: 2px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            box-shadow: 0 8px 24px rgba(243, 146, 0, 0.06);
            position: relative;
            overflow: hidden;
        }

        .value-card::before {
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

        .value-card:hover::before {
            opacity: 1;
        }
        
        .value-card:hover {
            border-color: #f39200;
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(243, 146, 0, 0.15);
        }
        
        .value-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(243, 146, 0, 0.1) 0%, rgba(251, 146, 60, 0.05) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            transition: all 0.4s ease;
            border: 2px solid rgba(243, 146, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .value-card:hover .value-icon {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            border-color: #f39200;
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 20px rgba(243, 146, 0, 0.3);
        }

        .value-card:hover .value-icon i {
            color: #ffffff !important;
            transform: scale(1.1);
        }

        /* Enhanced menu item styles */
        .menu-item {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            border: 2px solid #fed7aa;
            transition: all 0.4s ease;
        }

        .menu-item img {
            transition: transform 0.6s ease;
            border-radius: 14px;
        }

        .menu-item:hover {
            border-color: #f39200;
            box-shadow: 0 12px 28px rgba(243, 146, 0, 0.2);
        }

        .menu-item:hover img {
            transform: scale(1.15);
            filter: brightness(110%);
        }

        .menu-item-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(243, 146, 0, 0.5) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            border-radius: 16px;
        }

        .menu-item:hover .menu-item-overlay {
            opacity: 1;
        }

        /* Enhanced Stats Counter */
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
            border-radius: 20px;
            padding: 2rem;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            box-shadow: 0 8px 24px rgba(243, 146, 0, 0.06);
        }

        .stat-card:hover {
            border-color: #f39200;
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(243, 146, 0, 0.15);
        }

        /* Parallax effect for images */
        .parallax-img {
            transition: transform 0.3s ease-out;
        }

        .parallax-img:hover {
            transform: scale(1.05);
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
                    <a href="about.php" class="nav-link text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg bg-primary-500/10">About</a>
                    <a href="services.php" class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Services</a>
                    <a href="menu.php" class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Menu</a>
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
                <a href="about.php" class="block text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg bg-primary-500/10" onclick="toggleMobileMenu()">About</a>
                <a href="services.php" class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10" onclick="toggleMobileMenu()">Services</a>
                <a href="menu.php" class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10" onclick="toggleMobileMenu()">Menu</a>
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
    <section class="min-h-[60vh] flex items-center pt-20 relative overflow-hidden shape-bg">
        <!-- Floating shapes -->
        <div class="floating-shapes">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="text-center fade-in">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 font-display">
                    Our <span class="text-gradient">Story</span>
                </h1>
                <p class="text-secondary-700 text-lg max-w-2xl mx-auto">
                    From a humble food cart to a beloved local restaurant - discover the journey behind Señora's Sizzling House
                </p>
            </div>
        </div>
    </section>

    <!-- About Content Section -->
    <section class="py-16 relative overflow-hidden shape-bg">
        <!-- Floating shapes -->
        <div class="floating-shapes">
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
            <div class="grid lg:grid-cols-2 gap-12 md:gap-16 items-center mobile-flex-col">
                <!-- Enhanced Image Gallery -->
                <div class="relative">
                    <!-- Main decorative element -->
                    <div class="absolute -top-6 -left-6 w-24 h-24 bg-gradient-to-br from-primary-400 to-primary-600 rounded-2xl -z-10 rotate-12 opacity-20"></div>
                    <div class="absolute -bottom-6 -right-6 w-20 h-20 bg-gradient-to-tr from-primary-300 to-primary-500 rounded-xl -z-10 -rotate-12 opacity-30"></div>
                    
                    <div class="grid grid-cols-2 gap-4 md:gap-6 relative">
                        <!-- Column 1 -->
                        <div class="space-y-4 md:space-y-6">
                            <div class="group relative overflow-hidden rounded-2xl border-2 border-primary-300 shadow-xl shadow-primary-500/10 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/20 hover:border-primary-400">
                                <img src="img/menu/senora.jpg" alt="Restaurant" class="w-full h-48 md:h-64 object-cover transition-transform duration-700 group-hover:scale-110 parallax-img" />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                                <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                    <p class="text-white font-semibold text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">Our Restaurant</p>
                                </div>
                            </div>
                            <div class="group relative overflow-hidden rounded-2xl border-2 border-primary-300 shadow-xl shadow-primary-500/10 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/20 hover:border-primary-400">
                                <img src="img/menu/senorasss.jpg" alt="Interior" class="w-full h-40 md:h-60 object-cover transition-transform duration-700 group-hover:scale-110 parallax-img" />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                                <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                    <p class="text-white font-semibold text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">Cozy Interior</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Column 2 -->
                        <div class="space-y-4 md:space-y-6 pt-8 md:pt-12">
                            <div class="group relative overflow-hidden rounded-2xl border-2 border-primary-300 shadow-xl shadow-primary-500/10 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/20 hover:border-primary-400">
                                <img src="img/menu/senorass.jpg" alt="Food" class="w-full h-40 md:h-60 object-cover transition-transform duration-700 group-hover:scale-110 parallax-img" />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                                <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                    <p class="text-white font-semibold text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">Signature Dishes</p>
                                </div>
                            </div>
                            <div class="group relative overflow-hidden rounded-2xl border-2 border-primary-300 shadow-xl shadow-primary-500/10 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/20 hover:border-primary-400">
                                <img src="img/menu/senorassss.jpg" alt="Dining" class="w-full h-48 md:h-72 object-cover transition-transform duration-700 group-hover:scale-110 parallax-img" />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                                <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                    <p class="text-white font-semibold text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">Memorable Dining</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mobile-text-center lg:text-left">
                    <!-- Badge with animation -->
                    <div class="inline-flex items-center justify-center lg:justify-start mb-6">
                        <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full shadow-lg shadow-primary-500/10 animate-pulse-soft">
                            About Us
                        </span>
                        <div class="hidden md:block h-0.5 w-12 bg-gradient-to-r from-primary-500 to-transparent ml-4"></div>
                    </div>
                    
                    <!-- Enhanced Heading -->
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-6 font-display text-secondary-900 leading-tight">
                        Welcome to <span class="text-gradient bg-gradient-to-r from-primary-500 to-primary-600">Señora's</span>
                    </h2>
                    
                    <!-- Enhanced Text Content -->
                    <div class="space-y-6 mb-8">
                        <p class="text-secondary-700 text-lg leading-relaxed bg-white/50 backdrop-blur-sm p-4 rounded-xl border-l-4 border-primary-400 shadow-sm">
                            Our journey began in June 2018 with a small food cart called "Sisig House at Iba Pa," inspired by years of hospitality experience and a dream to stay close to family. What started as a humble food venture has grown into a cozy, family-run restaurant dedicated to serving freshly cooked meals with a personal touch.
                        </p>
                        <p class="text-secondary-700 text-lg leading-relaxed bg-white/50 backdrop-blur-sm p-4 rounded-xl border-l-4 border-primary-400 shadow-sm">
                            At Señora's, we go beyond just food—we bring a Manila-style dining experience to the heart of Nueva Ecija. From pasta and pastries to bilao meals and signature drinks like frappes and cocktails, our menu is crafted to delight.
                        </p>
                    </div>

                    <!-- Enhanced Stats Section -->
                    <div class="grid grid-cols-2 gap-4 md:gap-6 mt-8 mb-8">
                        <div class="stat-card group relative overflow-hidden">
                            <div class="absolute -right-4 -top-4 w-16 h-16 bg-primary-200 rounded-full opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                            <div class="text-4xl md:text-5xl font-bold text-gradient mb-2 relative z-10">
                                2018
                            </div>
                            <p class="text-secondary-700 text-sm md:text-base font-medium relative z-10">Crafting Excellence</p>
                            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-primary-400 to-primary-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                        </div>
                        <div class="stat-card group relative overflow-hidden">
                            <div class="absolute -right-4 -top-4 w-16 h-16 bg-primary-200 rounded-full opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                            <div class="text-4xl md:text-5xl font-bold text-gradient mb-2 relative z-10">
                                50+
                            </div>
                            <p class="text-secondary-700 text-sm md:text-base font-medium relative z-10">Happy Customers Daily</p>
                            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-primary-400 to-primary-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                        </div>
                    </div>

                    <!-- Enhanced Mission & Vision -->
                    <div class="space-y-5 md:space-y-6 mb-8">
                        <div class="flex items-start space-x-4 md:space-x-5 group cursor-pointer">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center flex-shrink-0 border border-primary-400 shadow-lg shadow-primary-500/25 group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-bullseye text-white text-lg md:text-xl"></i>
                            </div>
                            <div class="mobile-text-left flex-1">
                                <h3 class="text-lg md:text-xl font-bold mb-3 text-secondary-900 group-hover:text-primary-600 transition-colors duration-300">
                                    Our Mission
                                </h3>
                                <p class="text-secondary-700 text-sm md:text-base leading-relaxed bg-white/60 backdrop-blur-sm p-3 rounded-lg border border-primary-100">
                                    To provide flavorful, freshly cooked meals and heartfelt service that brings people together—whether for a casual lunch, a family gathering, or a special celebration—while uplifting our local community through employment and learning opportunities.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 md:space-x-5 group cursor-pointer">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center flex-shrink-0 border border-primary-400 shadow-lg shadow-primary-500/25 group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-eye text-white text-lg md:text-xl"></i>
                            </div>
                            <div class="mobile-text-left flex-1">
                                <h3 class="text-lg md:text-xl font-bold mb-3 text-secondary-900 group-hover:text-primary-600 transition-colors duration-300">
                                    Our Vision
                                </h3>
                                <p class="text-secondary-700 text-sm md:text-base leading-relaxed bg-white/60 backdrop-blur-sm p-3 rounded-lg border border-primary-100">
                                    To become a beloved local dining destination in Nueva Ecija known for its warm atmosphere, consistent quality, and strong community connection—where every visit feels like coming home.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced CTA Button -->
                    <div class="relative">
                        <a
                            href="menu.php"
                            class="inline-flex items-center gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-8 py-4 md:px-10 md:py-5 rounded-2xl font-semibold transition-all duration-300 shadow-2xl shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105 mobile-w-full md:w-auto justify-center group overflow-hidden"
                        >
                            <span class="relative z-10 flex items-center">
                                Explore Menu
                                <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform duration-300"></i>
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 transform translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                        </a>
                        
                        <!-- Decorative elements around button -->
                        <div class="absolute -bottom-2 -right-2 w-6 h-6 border-r-2 border-b-2 border-primary-300 opacity-60"></div>
                        <div class="absolute -top-2 -left-2 w-6 h-6 border-l-2 border-t-2 border-primary-300 opacity-60"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Timeline -->
    <section class="py-16 relative overflow-hidden shape-bg">
        <!-- Geometric pattern -->
        <div class="geometric-pattern"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="text-center mb-12 md:mb-16 fade-in">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Our Journey</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">The Señora's Story</h2>
                <p class="text-secondary-700 max-w-2xl mx-auto text-lg">From humble beginnings to becoming a local favorite</p>
            </div>
            
            <div class="timeline">
                <!-- 2018 -->
                <div class="timeline-item left">
                    <div class="timeline-content card-hover">
                        <div class="flex flex-col md:flex-row items-start gap-4">
                            <img src="img/2018ngani.jpg" alt="2018 - The First Step" class="w-full md:w-48 h-40 object-cover rounded-lg parallax-img">
                            <div>
                                <h3 class="text-xl font-bold mb-2 text-secondary-900">2018 - The First Step</h3>
                                <p class="text-secondary-700 mb-4">We launched our humble food cart "Sisig House at Iba Pa", serving delicious, affordable rice meals inspired by our passion and hotel industry experience.</p>
                                <div class="flex items-center text-primary-600">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    <span>Barangay Rio Chico, Gapan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- 2020 -->
                <div class="timeline-item right">
                    <div class="timeline-content card-hover">
                        <div class="flex flex-col md:flex-row items-start gap-4">
                            <img src="img/2020ngani.jpg" alt="2020 - Restaurant Expansion" class="w-full md:w-48 h-40 object-cover rounded-lg parallax-img">
                            <div>
                                <h3 class="text-xl font-bold mb-2 text-secondary-900">2020 - Restaurant Expansion</h3>
                                <p class="text-secondary-700 mb-4">In 2020, we opened our family-owned restaurant, offering a warm space with fresh local ingredients and opportunities for OJT students to learn and grow.</p>
                                <div class="flex items-center text-primary-600">
                                    <i class="fas fa-home mr-2"></i>
                                    <span>Expanded to full restaurant</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Present -->
                <div class="timeline-item left">
                    <div class="timeline-content card-hover">
                        <div class="flex flex-col md:flex-row items-start gap-4">
                            <img src="img/2k18.jpg" alt="Present - Going Digital" class="w-full md:w-48 h-40 object-cover rounded-lg parallax-img">
                            <div>
                                <h3 class="text-xl font-bold mb-2 text-secondary-900">Present - Going Digital</h3>
                                <p class="text-secondary-700 mb-4">Today, we've gone digital — expanding through Facebook and using tools to enhance operations and deliver a seamless experience.</p>
                                <div class="flex items-center text-primary-600">
                                    <i class="fas fa-laptop-code mr-2"></i>
                                    <span>Digital transformation</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="py-16 relative overflow-hidden shape-bg">
        <!-- Floating shapes -->
        <div class="floating-shapes">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="text-center mb-12 md:mb-16 fade-in">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Our Values</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">What We Believe In</h2>
                <p class="text-secondary-700 max-w-2xl mx-auto text-lg">
                    At Señora's, we believe in serving more than just food – we serve community, connection, and unforgettable experiences.
                </p>
            </div>
            
            <div class="values-grid">
                <!-- Innovation -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Innovation</h3>
                    <p class="text-secondary-700">We continuously evolve our menu and service to bring new and exciting experiences to our customers while honoring traditional Filipino flavors.</p>
                </div>
                
                <!-- Quality -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-award text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Quality</h3>
                    <p class="text-secondary-700">Every dish is prepared with the freshest ingredients and meticulous attention to detail, ensuring consistent excellence in every bite.</p>
                </div>
                
                <!-- Community -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-hands-helping text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Community</h3>
                    <p class="text-secondary-700">We support local students through on-the-job training and source ingredients locally whenever possible to strengthen our community.</p>
                </div>
                
                <!-- Hospitality -->
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Hospitality</h3>
                    <p class="text-secondary-700">Our team goes above and beyond to make every guest feel welcomed and cherished, creating a home away from home.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 relative overflow-hidden shape-bg">
        <!-- Geometric pattern -->
        <div class="geometric-pattern"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
                <div class="text-center stat-card">
                    <div class="text-4xl md:text-5xl font-bold text-gradient mb-2" data-count="6">6</div>
                    <p class="text-secondary-700 text-sm md:text-base">Years of Service</p>
                </div>
                <div class="text-center stat-card">
                    <div class="text-4xl md:text-5xl font-bold text-gradient mb-2" data-count="50">50+</div>
                    <p class="text-secondary-700 text-sm md:text-base">Happy Customers Daily</p>
                </div>
                <div class="text-center stat-card">
                    <div class="text-4xl md:text-5xl font-bold text-gradient mb-2" data-count="100">100+</div>
                    <p class="text-secondary-700 text-sm md:text-base">Menu Items</p>
                </div>
                <div class="text-center stat-card">
                    <div class="text-4xl md:text-5xl font-bold text-gradient mb-2" data-count="20">20+</div>
                    <p class="text-secondary-700 text-sm md:text-base">Trained Students</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-16 relative overflow-hidden shape-bg">
        <!-- Floating shapes -->
        <div class="floating-shapes">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="text-center mb-12 md:mb-16 fade-in">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Gallery</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">Our Delicious Moments</h2>
                <p class="text-secondary-700 max-w-2xl mx-auto text-lg">A visual feast of our culinary creations</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4">
                <div class="menu-item cursor-pointer rounded-xl overflow-hidden" onclick="openModal('img/sarap1.jpg')">
                    <img src="img/sarap1.jpg" alt="Gallery 1" class="w-full h-32 md:h-64 object-cover">
                    <div class="menu-item-overlay flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>

                <div class="menu-item cursor-pointer rounded-xl overflow-hidden" onclick="openModal('img/sarap2.jpg')">
                    <img src="img/sarap2.jpg" alt="Gallery 2" class="w-full h-32 md:h-64 object-cover">
                    <div class="menu-item-overlay flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>

                <div class="menu-item cursor-pointer rounded-xl overflow-hidden" onclick="openModal('img/sarap8.jpg')">
                    <img src="img/sarap8.jpg" alt="Gallery 3" class="w-full h-32 md:h-64 object-cover">
                    <div class="menu-item-overlay flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>

                <div class="menu-item cursor-pointer rounded-xl overflow-hidden" onclick="openModal('img/sarap7.jpg')">
                    <img src="img/sarap7.jpg" alt="Gallery 4" class="w-full h-32 md:h-64 object-cover">
                    <div class="menu-item-overlay flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>

                <div class="menu-item cursor-pointer rounded-xl overflow-hidden" onclick="openModal('img/sarap3.jpg')">
                    <img src="img/sarap3.jpg" alt="Gallery 5" class="w-full h-32 md:h-64 object-cover">
                    <div class="menu-item-overlay flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>

                <div class="menu-item cursor-pointer rounded-xl overflow-hidden" onclick="openModal('img/sarap4.jpg')">
                    <img src="img/sarap4.jpg" alt="Gallery 6" class="w-full h-32 md:h-64 object-cover">
                    <div class="menu-item-overlay flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>

                <div class="menu-item cursor-pointer rounded-xl overflow-hidden" onclick="openModal('img/sarap5.jpg')">
                    <img src="img/sarap5.jpg" alt="Gallery 7" class="w-full h-32 md:h-64 object-cover">
                    <div class="menu-item-overlay flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>

                <div class="menu-item cursor-pointer rounded-xl overflow-hidden" onclick="openModal('img/sarap6.jpg')">
                    <img src="img/sarap6.jpg" alt="Gallery 8" class="w-full h-32 md:h-64 object-cover">
                    <div class="menu-item-overlay flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-xl md:text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 gradient-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Experience the Señora's Difference</h2>
            <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">
                Join us for a meal and discover why we've become a beloved part of the Nueva Ecija community.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="menu.php" class="bg-white text-primary-600 hover:bg-gray-100 px-8 py-4 rounded-full font-semibold transition-all duration-300 inline-flex items-center shadow-lg hover:scale-105">
                    View Our Menu
                    <i class="fas fa-utensils ml-2"></i>
                </a>
                <a href="index.php#reservation" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-primary-600 px-8 py-4 rounded-full font-semibold transition-all duration-300 inline-flex items-center hover:scale-105">
                    Book a Table
                    <i class="fas fa-calendar-check ml-2"></i>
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
                        <li><a href="menu.php" class="text-secondary-700 hover:text-primary-600 transition-colors">Our Menu</a></li>
                        <li><a href="index.php#reservation" class="text-secondary-700 hover:text-primary-600 transition-colors">Reservations</a></li>
          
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
        <img src="" alt="Gallery Image" class="modal-content" id="modalImage">
        <button class="absolute top-4 md:top-8 right-4 md:right-8 text-white text-2xl md:text-4xl hover:text-primary-500 transition-colors" onclick="closeModal()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Back to Top Button -->
    <button onclick="scrollToTop()" id="backToTop" class="fixed bottom-4 md:bottom-8 right-4 md:right-8 w-12 h-12 md:w-14 md:h-14 gradient-primary text-white rounded-full shadow-lg transition-all duration-300 opacity-0 pointer-events-none flex items-center justify-center z-50">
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

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
        
        // Image Modal Functions
        function openModal(imageSrc) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            modal.classList.add('active');
            modalImg.src = imageSrc;
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal() {
            const modal = document.getElementById('imageModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        
        // Scroll to Top
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        // Enhanced navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            const backToTop = document.getElementById('backToTop');
            
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                navbar.classList.add('shadow-2xl');
            } else {
                navbar.classList.remove('scrolled');
                navbar.classList.remove('shadow-2xl');
            }
            
            if (window.scrollY > 300) {
                backToTop.classList.remove('opacity-0', 'pointer-events-none');
                backToTop.classList.add('opacity-100');
            } else {
                backToTop.classList.add('opacity-0', 'pointer-events-none');
                backToTop.classList.remove('opacity-100');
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
            }
        });
        
        // Counter Animation
        function animateCounters() {
            const counters = document.querySelectorAll('[data-count]');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-count'));
                const duration = 2000; // 2 seconds
                const step = target / (duration / 16); // 60fps
                let current = 0;
                
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current);
                    }
                }, 16);
            });
        }
        
        // Parallax effect for images
        document.addEventListener('mousemove', (e) => {
            const parallaxElements = document.querySelectorAll('.parallax-img');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            parallaxElements.forEach(element => {
                const speed = 0.02;
                const x = (mouseX - 0.5) * speed * 100;
                const y = (mouseY - 0.5) * speed * 100;
                element.style.transform = `scale(1.05) translate(${x}px, ${y}px)`;
            });
        });
        
        // Initialize counters when page loads
        document.addEventListener('DOMContentLoaded', animateCounters);
    </script>
</body>
</html>