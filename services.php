<?php

session_start();

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Señora's Restaurant</title>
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

        /* Enhanced Service Cards */
        .service-card {
            background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
            border-radius: 20px;
            padding: 2.5rem;
            border: 2px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            height: 100%;
            box-shadow: 0 8px 24px rgba(243, 146, 0, 0.06);
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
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

        .service-card:hover::before {
            opacity: 1;
        }
        
        .service-card:hover {
            border-color: #f39200;
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(243, 146, 0, 0.15);
        }
        
        .service-icon {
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

        .service-card:hover .service-icon {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            border-color: #f39200;
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 20px rgba(243, 146, 0, 0.3);
        }

        .service-card:hover .service-icon i {
            color: #ffffff !important;
            transform: scale(1.1);
        }
        
        .service-icon i {
            font-size: 1.75rem;
            color: #f39200;
            transition: all 0.4s ease;
        }

        /* Enhanced Process Steps */
        .process-step {
            position: relative;
            text-align: center;
        }
        
        .process-step-number {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            font-weight: bold;
            margin: 0 auto 1.5rem;
            position: relative;
            z-index: 2;
            box-shadow: 0 8px 20px rgba(243, 146, 0, 0.3);
            transition: all 0.3s ease;
        }

        .process-step:hover .process-step-number {
            transform: scale(1.1);
            box-shadow: 0 12px 25px rgba(243, 146, 0, 0.4);
        }
        
        .process-step::before {
            content: '';
            position: absolute;
            top: 35px;
            left: 50%;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #f39200, #fb923c);
            z-index: 1;
            opacity: 0.3;
        }
        
        .process-step:last-child::before {
            display: none;
        }
        
        @media (max-width: 768px) {
            .process-step::before {
                display: none;
            }
        }

        /* Enhanced Stats Counter */
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
            border-radius: 20px;
            padding: 2rem;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            box-shadow: 0 8px 24px rgba(243, 146, 0, 0.06);
            text-align: center;
        }

        .stat-card:hover {
            border-color: #f39200;
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(243, 146, 0, 0.15);
        }

        /* Feature Cards */
        .feature-card {
            background: linear-gradient(135deg, #ffffff 0%, #fefefe 100%);
            border-radius: 20px;
            padding: 2rem;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            text-align: center;
            box-shadow: 0 8px 24px rgba(243, 146, 0, 0.06);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(243, 146, 0, 0.05), transparent);
            transition: left 0.6s ease;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            border-color: #f39200;
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(243, 146, 0, 0.15);
        }

        /* Back to Top Button */
        .back-to-top {
            transition: all 0.3s ease;
        }
        
        .back-to-top:hover {
            transform: translateY(-3px);
        }

        /* Service Badge */
        .service-badge {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-block;
            margin-top: 1rem;
            box-shadow: 0 4px 12px rgba(243, 146, 0, 0.3);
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
                    <a href="services.php" class="nav-link text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg bg-primary-500/10">Services</a>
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
                <a href="about.php" class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10" onclick="toggleMobileMenu()">About</a>
                <a href="services.php" class="block text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg bg-primary-500/10" onclick="toggleMobileMenu()">Services</a>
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
                        Premium Services
                    </span>
                    <div class="hidden md:block h-0.5 w-12 bg-gradient-to-r from-primary-500 to-transparent ml-4"></div>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 font-display">
                    Exceptional <span class="text-gradient">Dining Experiences</span>
                </h1>
                <p class="text-secondary-700 text-lg max-w-2xl mx-auto">
                    Discover our comprehensive range of premium services designed to elevate every moment of your dining journey
                </p>
                <div class="mt-8 flex flex-wrap gap-4 justify-center">
                    <a href="#services" class="gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-8 py-4 rounded-2xl font-semibold transition-all duration-300 shadow-2xl shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105 inline-flex items-center">
                        Explore Services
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

    <!-- Main Services Section -->
    <section id="services" class="py-16 relative overflow-hidden shape-bg">
        <!-- Floating shapes -->
        <div class="floating-shapes">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="text-center mb-12 md:mb-16 fade-in">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">What We Offer</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">Our Premium Services</h2>
                <p class="text-secondary-700 max-w-2xl mx-auto text-lg">
                    Discover the wide range of services designed to make your dining experience exceptional
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                <!-- Online Menu Service -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Digital Menu Experience</h3>
                    <p class="text-secondary-700 mb-4">Browse our extensive menu online with detailed descriptions, prices, and mouth-watering images of every dish.</p>
                    <span class="service-badge">Available 24/7</span>
                </div>
                
                <!-- Table Reservation Service -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Table Reservation</h3>
                    <p class="text-secondary-700 mb-4">Secure your spot in advance with our easy online reservation system. Perfect for dates, family gatherings, and special occasions.</p>
                    <span class="service-badge">Instant Confirmation</span>
                </div>
                
                <!-- Event Hosting Service -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Event Hosting</h3>
                    <p class="text-secondary-700 mb-4">Host your special events at Señora's - from intimate gatherings to large celebrations with customized menus and dedicated service.</p>
                    <span class="service-badge">Custom Packages</span>
                </div>
                
                <!-- Delivery & Takeout Service -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Delivery & Takeout</h3>
                    <p class="text-secondary-700 mb-4">Enjoy Señora's flavors at home with our reliable delivery and convenient takeout services. Fresh, hot, and ready when you are.</p>
                    <span class="service-badge">Fast Delivery</span>
                </div>
                
                <!-- Catering Services -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Catering Services</h3>
                    <p class="text-secondary-700 mb-4">Bring the taste of Señora's to your venue with our professional catering services for corporate events, weddings, and parties.</p>
                    <span class="service-badge">Full Service</span>
                </div>
                
                <!-- Bar Services / Mixology -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-cocktail"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Bar Services / Mixology</h3>
                    <p class="text-secondary-700 mb-4">Experience our curated selection of beverages and expertly crafted cocktails by our skilled mixologists.</p>
                    <span class="service-badge">Expert Mixologists</span>
                </div>
                
                <!-- Party Tray Orders -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Party Tray Orders</h3>
                    <p class="text-secondary-700 mb-4">Perfect for gatherings and celebrations. Our party trays offer variety and quality that will impress your guests.</p>
                    <span class="service-badge">Feeds 10-20 People</span>
                </div>
                
                <!-- Birthday Celebration -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-birthday-cake"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Birthday Celebration</h3>
                    <p class="text-secondary-700 mb-4">Make your birthday extra special with our celebration packages including customized cakes, decorations, and special treats.</p>
                    <span class="service-badge">Special Packages</span>
                </div>
                
                <!-- Private Dining -->
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Private Dining</h3>
                    <p class="text-secondary-700 mb-4">Exclusive private dining experiences for intimate gatherings, business meetings, or special celebrations with personalized service.</p>
                    <span class="service-badge">Exclusive Experience</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Process Section -->
    <section class="py-16 relative overflow-hidden shape-bg">
        <!-- Geometric pattern -->
        <div class="geometric-pattern"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="text-center mb-12 md:mb-16 fade-in">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">How It Works</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">Our Service Process</h2>
                <p class="text-secondary-700 max-w-2xl mx-auto text-lg">
                    Simple steps to enjoy our premium services
                </p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-8 md:gap-12">
                <!-- Step 1 -->
                <div class="process-step">
                    <div class="process-step-number">1</div>
                    <div class="feature-card">
                        <h3 class="text-xl font-bold mb-3 text-secondary-900">Choose Your Service</h3>
                        <p class="text-secondary-700">Select from our wide range of services that best fits your needs and preferences.</p>
                    </div>
                </div>
                
                <!-- Step 2 -->
                <div class="process-step">
                    <div class="process-step-number">2</div>
                    <div class="feature-card">
                        <h3 class="text-xl font-bold mb-3 text-secondary-900">Customize & Book</h3>
                        <p class="text-secondary-700">Customize your experience and book through our easy online system or by phone.</p>
                    </div>
                </div>
                
                <!-- Step 3 -->
                <div class="process-step">
                    <div class="process-step-number">3</div>
                    <div class="feature-card">
                        <h3 class="text-xl font-bold mb-3 text-secondary-900">Enjoy the Experience</h3>
                        <p class="text-secondary-700">Sit back, relax, and enjoy our premium service delivered with passion and care.</p>
                    </div>
                </div>
                
                <!-- Step 4 -->
                <div class="process-step">
                    <div class="process-step-number">4</div>
                    <div class="feature-card">
                        <h3 class="text-xl font-bold mb-3 text-secondary-900">Share Your Feedback</h3>
                        <p class="text-secondary-700">Help us improve by sharing your experience and suggestions with our team.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Features Section -->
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
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Why Choose Us</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">Service Excellence</h2>
                <p class="text-secondary-700 max-w-2xl mx-auto text-lg">
                    What sets our services apart from the rest
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                <div class="feature-card">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary-500/25">
                        <i class="fas fa-clock text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">24/7 Availability</h3>
                    <p class="text-secondary-700">Our online services are available round the clock for your convenience.</p>
                </div>
                
                <div class="feature-card">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary-500/25">
                        <i class="fas fa-shield-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Quality Guarantee</h3>
                    <p class="text-secondary-700">We maintain the highest standards in all our services and offerings.</p>
                </div>
                
                <div class="feature-card">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary-500/25">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Expert Team</h3>
                    <p class="text-secondary-700">Our skilled professionals ensure exceptional service delivery every time.</p>
                </div>
                
                <div class="feature-card">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary-500/25">
                        <i class="fas fa-heart text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-secondary-900">Personalized Care</h3>
                    <p class="text-secondary-700">We tailor our services to meet your specific needs and preferences.</p>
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
                <div class="stat-card">
                    <div class="text-4xl md:text-5xl font-bold text-gradient mb-2" data-count="9">9</div>
                    <p class="text-secondary-700 text-sm md:text-base">Premium Services</p>
                </div>
                <div class="stat-card">
                    <div class="text-4xl md:text-5xl font-bold text-gradient mb-2" data-count="1000">1000+</div>
                    <p class="text-secondary-700 text-sm md:text-base">Happy Clients</p>
                </div>
                <div class="stat-card">
                    <div class="text-4xl md:text-5xl font-bold text-gradient mb-2" data-count="24">24/7</div>
                    <p class="text-secondary-700 text-sm md:text-base">Service Availability</p>
                </div>
                <div class="stat-card">
                    <div class="text-4xl md:text-5xl font-bold text-gradient mb-2" data-count="98">98%</div>
                    <p class="text-secondary-700 text-sm md:text-base">Satisfaction Rate</p>
                </div>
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
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Experience Our Services?</h2>
            <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">
                Book a table, place an order, or inquire about our catering services today!
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="index.php#reservation" class="bg-white text-primary-600 hover:bg-gray-100 px-8 py-4 rounded-full font-semibold transition-all duration-300 inline-flex items-center shadow-2xl hover:scale-105">
                    Book a Table
                    <i class="fas fa-calendar-check ml-2"></i>
                </a>
                <a href="menu.php" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-primary-600 px-8 py-4 rounded-full font-semibold transition-all duration-300 inline-flex items-center hover:scale-105">
                    View Menu
                    <i class="fas fa-utensils ml-2"></i>
                </a>
                <a href="tel:+639630117138" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-primary-600 px-8 py-4 rounded-full font-semibold transition-all duration-300 inline-flex items-center hover:scale-105">
                    Call Now
                    <i class="fas fa-phone ml-2"></i>
                </a>
            </div>
        </div>
    </section>



 <!-- Contact Form Section -->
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
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Get In Touch</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">Send Us a Message</h2>
            <p class="text-secondary-700 max-w-2xl mx-auto text-lg">
                Have questions, concerns, or special requests? We'd love to hear from you.
            </p>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 md:p-8">
                    <form id="contactForm" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-secondary-700 mb-2">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="from_name" id="from_name" required
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                                    placeholder="Enter your full name">
                                <div id="from_name-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    <span>Please enter your name</span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-secondary-700 mb-2">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="from_email" id="from_email" required
                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                                    placeholder="your@email.com">
                                <div id="from_email-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    <span>Please enter a valid email</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-secondary-700 mb-2">
                                Subject <span class="text-red-500">*</span>
                            </label>
                            <select name="subject" id="subject" required
                                class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900">
                                <option value="" disabled selected>Select a subject</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Service Question">Service Question</option>
                                <option value="Feedback">Feedback</option>
                                <option value="Complaint">Complaint</option>
                                <option value="Partnership">Partnership</option>
                                <option value="Other">Other</option>
                            </select>
                            <div id="subject-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <span>Please select a subject</span>
                            </div>
                        </div>

                        <div id="other_subject_container" class="hidden">
                            <label class="block text-sm font-medium text-secondary-700 mb-2">
                                Please specify subject
                            </label>
                            <input type="text" name="other_subject" id="other_subject"
                                class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                                placeholder="Enter your subject">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-secondary-700 mb-2">
                                Message <span class="text-red-500">*</span>
                            </label>
                            <textarea name="message" id="message" rows="6" required
                                class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400 resize-none"
                                placeholder="Tell us about your concerns, questions, or feedback..."></textarea>
                            <div id="message-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <span>Please enter your message</span>
                            </div>
                        </div>

                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <label class="flex items-start cursor-pointer">
                                <input type="checkbox" name="newsletter_signup" id="contact_newsletter" 
                                    class="mt-1 rounded text-primary-500 focus:ring-primary-500 focus:ring-offset-0" checked>
                                <span class="ml-3">
                                    <span class="block text-sm font-medium text-secondary-900">Subscribe to Newsletter</span>
                                    <span class="block text-xs text-secondary-600 mt-1">Receive updates about our services and promotions</span>
                                </span>
                            </label>
                        </div>

                        <!-- Form Status -->
                        <div id="contact-form-status" class="hidden rounded-lg p-4 text-center"></div>

                        <!-- Submit Button -->
                        <button type="submit" id="contact-submit-btn"
                            class="w-full bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white px-8 py-4 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center text-lg">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Message
                        </button>
                        
                        <!-- Loading State -->
                        <div id="contact-loading-state" class="hidden text-center py-4">
                            <div class="inline-flex items-center">
                                <div class="w-5 h-5 border-2 border-primary-500 border-t-transparent rounded-full animate-spin mr-3"></div>
                                <span class="text-secondary-700">Sending your message...</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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
                <p class="text-secondary-700">© 2024 Señora's Restaurant. All rights reserved. </p>
            </div>
        </div>
    </footer>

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







    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>




    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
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
        
        // Initialize counters when page loads
        document.addEventListener('DOMContentLoaded', animateCounters);







            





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


emailjs.init("HwuV-Ax1IRwrdF-hJ"); // Same Public Key as index.php

// Contact Form JavaScript - FIXED VERSION
document.addEventListener("DOMContentLoaded", function () {
    const contactForm = document.getElementById("contactForm");
    const contactSubmitBtn = document.getElementById("contact-submit-btn");
    const contactLoadingState = document.getElementById("contact-loading-state");
    const contactFormStatus = document.getElementById("contact-form-status");
    
    // Error elements
    const contactErrorElements = {
        from_name: document.getElementById("from_name-error"),
        from_email: document.getElementById("from_email-error"),
        subject: document.getElementById("subject-error"),
        message: document.getElementById("message-error")
    };

    // Show/hide other subject field
    const subjectSelect = document.getElementById("subject");
    const otherSubjectContainer = document.getElementById("other_subject_container");
    
    if (subjectSelect && otherSubjectContainer) {
        subjectSelect.addEventListener("change", function() {
            if (this.value === "Other") {
                otherSubjectContainer.classList.remove("hidden");
            } else {
                otherSubjectContainer.classList.add("hidden");
            }
        });
    }

    // Contact form validation
    function validateContactForm() {
        let isValid = true;
        
        Object.values(contactErrorElements).forEach(error => {
            if (error) error.classList.add('hidden');
        });
        
        const fromName = document.getElementById("from_name").value.trim();
        if (!fromName) {
            contactErrorElements.from_name.classList.remove('hidden');
            isValid = false;
        }
        
        const fromEmail = document.getElementById("from_email").value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!fromEmail) {
            contactErrorElements.from_email.classList.remove('hidden');
            isValid = false;
        } else if (!emailRegex.test(fromEmail)) {
            contactErrorElements.from_email.querySelector('span').textContent = "Please enter a valid email address";
            contactErrorElements.from_email.classList.remove('hidden');
            isValid = false;
        }
        
        const subject = document.getElementById("subject").value;
        if (!subject) {
            contactErrorElements.subject.classList.remove('hidden');
            isValid = false;
        }
        
        const message = document.getElementById("message").value.trim();
        if (!message) {
            contactErrorElements.message.classList.remove('hidden');
            isValid = false;
        } else if (message.length < 10) {
            contactErrorElements.message.querySelector('span').textContent = "Message should be at least 10 characters long";
            contactErrorElements.message.classList.remove('hidden');
            isValid = false;
        }
        
        return isValid;
    }

    // Contact form submission - FIXED VERSION
    if (contactForm) {
        contactForm.addEventListener("submit", function(e) {
            e.preventDefault();

            if (!validateContactForm()) return;

            contactSubmitBtn.classList.add('hidden');
            contactLoadingState.classList.remove('hidden');
            contactFormStatus.classList.add('hidden');

            // Prepare form data for EmailJS
            const templateParams = {
                from_name: document.getElementById("from_name").value.trim(),
                from_email: document.getElementById("from_email").value.trim(),
                subject: document.getElementById("subject").value,
                message: document.getElementById("message").value.trim(),
                newsletter_signup: document.getElementById("contact_newsletter").checked ? 'Yes' : 'No',
                timestamp: new Date().toLocaleString(),
                // Add reply_to field for better email handling
                reply_to: document.getElementById("from_email").value.trim()
            };

            // Handle "Other" subject
            if (templateParams.subject === "Other") {
                const otherSubject = document.getElementById("other_subject").value.trim();
                templateParams.subject = otherSubject || "General Inquiry from Services Page";
            }

            // Send email using the same service but different template
            emailjs.send("service_6mqgjf9", "template_0yht3l8", templateParams)
                .then(function(response) {
                    console.log("SUCCESS!", response.status, response.text);
                    
                    contactFormStatus.innerHTML = `
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <strong class="font-bold">Message Sent Successfully!</strong>
                            </div>
                            <p class="mt-1">Thank you for your message. We'll get back to you as soon as possible.</p>
                        </div>
                    `;
                    contactFormStatus.classList.remove('hidden');
                    
                    // Reset form
                    contactForm.reset();
                    otherSubjectContainer.classList.add('hidden');

                    // Reset UI state after delay
                    setTimeout(() => {
                        contactSubmitBtn.classList.remove('hidden');
                        contactLoadingState.classList.add('hidden');
                        contactFormStatus.classList.add('hidden');
                    }, 5000);

                }, function(error) {
                    console.log("FAILED...", error);
                    
                    let errorMessage = "Sorry, there was an error sending your message. Please try again.";
                    
                    if (error.text === "The recipients address is empty") {
                        errorMessage = "Email configuration error. Please contact us directly at info@senoras.com";
                    }
                    
                    contactFormStatus.innerHTML = `
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                <strong class="font-bold">Failed to Send Message</strong>
                            </div>
                            <p class="mt-1">${errorMessage}</p>
                        </div>
                    `;
                    contactFormStatus.classList.remove('hidden');
                    
                    // Reset UI state immediately on error
                    contactSubmitBtn.classList.remove('hidden');
                    contactLoadingState.classList.add('hidden');
                });
        });
    }

    // Real-time validation for better UX
    const contactInputs = contactForm.querySelectorAll('input, select, textarea');
    contactInputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateContactField(this);
        });

        // Clear error on focus
        input.addEventListener('focus', function() {
            const fieldName = this.name || this.id;
            if (contactErrorElements[fieldName]) {
                contactErrorElements[fieldName].classList.add('hidden');
            }
        });
    });

    function validateContactField(field) {
        const fieldName = field.name || field.id;
        const value = field.value.trim();

        // Skip validation for optional fields
        const optionalFields = ['other_subject'];
        if (optionalFields.includes(fieldName)) return;

        // Clear previous error
        if (contactErrorElements[fieldName]) {
            contactErrorElements[fieldName].classList.add('hidden');
        }

        // Field-specific validation
        switch (fieldName) {
            case 'from_name':
                if (!value) {
                    contactErrorElements.from_name.classList.remove('hidden');
                }
                break;

            case 'from_email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!value) {
                    contactErrorElements.from_email.classList.remove('hidden');
                } else if (!emailRegex.test(value)) {
                    contactErrorElements.from_email.querySelector('span').textContent = "Please enter a valid email address";
                    contactErrorElements.from_email.classList.remove('hidden');
                }
                break;

            case 'subject':
                if (!value) {
                    contactErrorElements.subject.classList.remove('hidden');
                }
                break;

            case 'message':
                if (!value) {
                    contactErrorElements.message.classList.remove('hidden');
                } else if (value.length < 10) {
                    contactErrorElements.message.querySelector('span').textContent = "Message should be at least 10 characters long";
                    contactErrorElements.message.classList.remove('hidden');
                }
                break;
        }
    }
});

    </script>
</body>
</html>