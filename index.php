<?php

session_start();

include 'config.php';

// Add database connection for menu items
include 'Senoras/db.php'; // Adjust path as needed

try {
    // Fixed query - removed 'featured' column reference and ordering
    $stmt = $pdo->query("SELECT * FROM menu WHERE status = 'active' ORDER BY id DESC LIMIT 6");
    $featuredItems = $stmt->fetchAll();
} catch (PDOException $e) {
    $featuredItems = [];
    error_log("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Señora's Restaurant</title>
    <link rel="icon" type="image/png" href="img/senora.png" />

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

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
                            500: '#f39200', // Main primary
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
                            900: '#0f172a', // Main secondary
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
                        },
                           danger: {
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
                            '0%': {
                                opacity: '0'
                            },
                            '100%': {
                                opacity: '1'
                            }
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
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            }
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

        .menu-item {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            border: 2px solid #fed7aa;
        }

        .menu-item img {
            transition: transform 0.6s ease;
            border-radius: 14px;
        }

        .menu-item:hover img {
            transform: scale(1.1);
            filter: brightness(105%);
        }

        .menu-item-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(243, 146, 0, 0.4) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            border-radius: 16px;
        }

        .menu-item:hover .menu-item-overlay {
            opacity: 1;
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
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

        .parallax {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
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

        .gradient-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }

        .gradient-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
        }

        .gradient-info {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
        }

        .gradient-danger {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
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

            .mobile-space-y-4>*+* {
                margin-top: 1rem;
            }

            .mobile-space-y-6>*+* {
                margin-top: 1.5rem;
            }
        }

        /* Leaflet Map Styles */
        .leaflet-container {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }

        .leaflet-popup-content-wrapper {
            background: #f8fafc;
            color: #334155;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(243, 146, 0, 0.15);
            border: 1px solid #cbd5e1;
        }

        .leaflet-popup-tip {
            background: #f8fafc;
        }

        .leaflet-control-layers {
            background: #f8fafc !important;
            color: #334155 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
        }

        .leaflet-control-layers-toggle {
            background-color: #cbd5e1 !important;
        }

        .leaflet-control-zoom a {
            background-color: #cbd5e1 !important;
            color: #334155 !important;
            border: 1px solid #f39200 !important;
        }

        .leaflet-control-zoom a:hover {
            background-color: #f39200 !important;
            color: white !important;
        }

        .relative.z-10 img {
            background: transparent !important;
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

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(243, 146, 0, 0.15);
        }

        .text-gradient {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
            width: 120px;
            height: 120px;
            top: 15%;
            left: 8%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            width: 80px;
            height: 80px;
            top: 25%;
            right: 12%;
            animation-delay: 3s;
        }

        .floating-shape:nth-child(3) {
            width: 100px;
            height: 100px;
            bottom: 20%;
            left: 12%;
            animation-delay: 6s;
        }

        .floating-shape:nth-child(4) {
            width: 60px;
            height: 60px;
            bottom: 30%;
            right: 8%;
            animation-delay: 9s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            33% {
                transform: translateY(-20px) rotate(120deg);
            }

            66% {
                transform: translateY(10px) rotate(240deg);
            }
        }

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

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .section-content {
            position: relative;
            z-index: 10;
        }

        /* Mobile optimizations */
        @media (max-width: 768px) {
            .mobile-flex-col {
                flex-direction: column;
            }

            .mobile-text-center {
                text-align: center;
            }

            .mobile-text-left {
                text-align: left;
            }

            .mobile-w-full {
                width: 100%;
            }
        }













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

        .price-tag {
            background: linear-gradient(135deg, #f39200 0%, #fb923c 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .category-tag {
            background: rgba(243, 146, 0, 0.1);
            color: #f39200;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(243, 146, 0, 0.2);
        }





        /* Enhanced Carousel Styles */
        .carousel-container {
            position: relative;
        }

        .carousel-track {
            display: flex;
            touch-action: pan-y;
        }

        .carousel-slide {
            flex: 0 0 100%;
        }

        .carousel-dot.active {
            background-color: #f39200;
            width: 1rem;
        }

        /* Gallery Panel Styles */
        #galleryPanel {
            box-shadow: -10px 0 50px rgba(0, 0, 0, 0.3);
        }

        .gallery-thumbnail.active {
            border-color: #f39200;
            transform: scale(1.02);
        }

        /* Smooth transitions */
        .carousel-track {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Custom scrollbar for sidebar */
        #galleryThumbnails::-webkit-scrollbar {
            width: 6px;
        }

        #galleryThumbnails::-webkit-scrollbar-track {
            background: #1e293b;
        }

        #galleryThumbnails::-webkit-scrollbar-thumb {
            background: #f39200;
            border-radius: 3px;
        }

        #galleryThumbnails::-webkit-scrollbar-thumb:hover {
            background: #fb923c;
        }





        /* ===================================
   RESERVATION SECTION STYLES
   =================================== */

        /* Form Input Styling */
        .form-input {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        .form-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(var(--primary-500-rgb, 234, 88, 12), 0.1);
        }

        /* Select Dropdown Arrow */
        select.form-input {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        /* Date Input Styling */
        input[type="date"].form-input {
            position: relative;
            padding-right: 2.5rem;
        }

        input[type="date"].form-input::-webkit-calendar-picker-indicator {
            position: absolute;
            right: 0.5rem;
            cursor: pointer;
            opacity: 0.7;
        }

        input[type="date"].form-input::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }

        /* Checkbox Styling */
        input[type="checkbox"] {
            width: 1.125rem;
            height: 1.125rem;
            cursor: pointer;
            flex-shrink: 0;
        }

        /* Form Section Animations */
        .form-section {
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Step Number Styling */
        .form-section .w-8.h-8 {
            min-width: 2rem;
            flex-shrink: 0;
        }

        /* Error Message Styling */
        [id$="-error"] {
            font-size: 0.75rem;
            line-height: 1.25rem;
        }

        /* Loading Spinner */
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin {
            animation: spin 1s linear infinite;
        }

        /* Button Hover Effect */
        #submit-btn {
            position: relative;
            overflow: hidden;
        }

        #submit-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        #submit-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        /* Success/Error Status Messages */
        #form-status.success {
            background-color: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
        }

        #form-status.error {
            background-color: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        /* Sticky Sidebar on Desktop */
        @media (min-width: 1024px) {
            .sticky {
                position: sticky;
                top: 6rem;
            }
        }

        /* Mobile Optimizations */
        @media (max-width: 768px) {
            .form-section h3 {
                font-size: 1.125rem;
            }

            .form-section .w-8.h-8 {
                width: 1.75rem;
                height: 1.75rem;
                font-size: 0.875rem;
            }

            select.form-input {
                background-size: 1.25em 1.25em;
                padding-right: 2rem;
            }
        }

        /* Focus Visible for Accessibility */
        .form-input:focus-visible {
            outline: 2px solid var(--primary-500, #ea580c);
            outline-offset: 2px;
        }

        /* Disabled State */
        .form-input:disabled {
            background-color: #f3f4f6;
            cursor: not-allowed;
            opacity: 0.6;
        }

        /* Placeholder Styling */
        .form-input::placeholder {
            color: #9ca3af;
            opacity: 1;
        }

        /* Input with Icon Spacing */
        .form-input+i,
        i+.form-input {
            pointer-events: none;
        }

        /* Smooth Transitions */
        .form-input,
        #submit-btn,
        input[type="checkbox"] {
            transition: all 0.2s ease-in-out;
        }

        /* Form Container Shadow */
        .lg\:col-span-3>div {
            transition: box-shadow 0.3s ease;
        }

        .lg\:col-span-3>div:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Info Cards Hover Effect */
        .lg\:col-span-2 .bg-white {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .lg\:col-span-2 .bg-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        /* reCAPTCHA Container */
        .g-recaptcha {
            display: inline-block;
            transform: scale(0.95);
            transform-origin: center;
        }

        @media (max-width: 640px) {
            .g-recaptcha {
                transform: scale(0.85);
            }
        }

        /* Custom Scrollbar for Textarea */
        textarea.form-input::-webkit-scrollbar {
            width: 8px;
        }

        textarea.form-input::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        textarea.form-input::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        textarea.form-input::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .gradient-danger {
    background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
}
    </style>
</head>

<body class="bg-light-100 text-secondary-900">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/95 backdrop-blur-xl border-b border-secondary-300 transition-all duration-300"
        id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-12 h-12 gradient-primary rounded-full flex items-center justify-center shadow-lg shadow-primary-500/30">
                        <img src="img/senora.png" alt="Delicious Food" class="rounded-full shadow-2xl w-full h-auto">
                    </div>
                    <span class="text-2xl font-bold text-secondary-800 font-display">Señora's</span>
                    <span class="text-primary-500 text-sm font-semibold hidden sm:block">EST.2018</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#home"
                        class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Home</a>
                    <a href="about.php"
                        class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">About</a>
                    <a href="services.php"
                        class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Services</a>
                    <a href="menu.php"
                        class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Menu</a>
                    <a href="booking.php"
                        class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Reservation</a>
                    <a href="#reservation"
                        class="gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-2.5 rounded-full transition-all duration-300 shadow-lg shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105 font-semibold">
                        Book Table
                    </a>

                    <button onclick="openLoginModal()"
                        class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">
                        Admin Login
                    </button>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-secondary-800 hover:text-primary-500 transition-colors"
                    onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white/95 backdrop-blur-xl border-t border-secondary-300">
            <div class="px-4 py-6 space-y-2">
                <a href="#home"
                    class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10"
                    onclick="toggleMobileMenu()">Home</a>
                <a href="about.php"
                    class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10"
                    onclick="toggleMobileMenu()">About</a>
                <a href="services.php"
                    class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10"
                    onclick="toggleMobileMenu()">Services</a>
                <a href="menu.php"
                    class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10"
                    onclick="toggleMobileMenu()">Menu</a>
                <a href="booking.php"
                    class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10"
                    onclick="toggleMobileMenu()">Reservation</a>
                <a href="#reservation"
                    class="block gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-full text-center mt-4 transition-all duration-300 shadow-lg shadow-primary-500/30 font-semibold"
                    onclick="toggleMobileMenu()">Book Table</a>

                            <button onclick="openLoginModal(); toggleMobileMenu()" 
                        class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10 w-full text-left">
                    Admin Login
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center pt-20 relative overflow-hidden shape-bg">
        <!-- Floating shapes -->
        <div class="floating-shapes">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="fade-in mobile-text-center md:text-left">
                    <h1 class="text-4xl md:text-5xl lg:text-7xl font-bold leading-tight mb-6 text-secondary-900">
                        The Best<br />
                        <span class="text-gradient">Delicious Food</span><br />
                        Made From Us
                    </h1>
                    <p class="text-secondary-700 text-lg mb-8 max-w-xl mx-auto md:mx-0">
                        Founded in the heart of Barangay Rio Chico, Señora's Restaurant blends hotel-level culinary
                        expertise with a warm, community-centered spirit.
                    </p>
                    <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                        <a href="booking.php"
                            class="gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-4 md:px-8 md:py-4 rounded-full font-semibold transition-all duration-300 glow inline-flex items-center mobile-w-full md:w-auto justify-center">
                            Book A Table
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                        <a href="menu.php"
                            class="border-2 border-primary-500 text-primary-500 hover:bg-primary-500 hover:text-white px-6 py-4 md:px-8 md:py-4 rounded-full font-semibold transition-all duration-300 inline-flex items-center mobile-w-full md:w-auto justify-center">
                            View Menu
                        </a>
                    </div>
                    <div class="flex items-center gap-6 mt-8 justify-center md:justify-start">
                        <a href="https://www.facebook.com/SenorasCafe" target="_blank"
                            class="text-secondary-700 hover:text-primary-500 transition-colors">
                            <i class="fab fa-facebook-f text-2xl"></i>
                        </a>
                        <a href="https://maps.app.goo.gl/FX5oVy3sKgb6vJ6V8" target="_blank"
                            class="text-secondary-700 hover:text-primary-500 transition-colors">
                            <i class="fas fa-map-marker-alt text-2xl"></i>
                        </a>
                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=info@senoras.com" target="_blank"
                            class="text-secondary-700 hover:text-primary-500 transition-colors">
                            <i class="fab fa-google text-2xl"></i>
                        </a>
                    </div>
                </div>

                <!-- comment the   gradient-primary shadow-2xl shadow-primary-500/30 for the removing of circle hehe-->
                <div class="relative mt-8 md:mt-0">
                    <div class="relative z-10">
                        <div class="relative rounded-full p-3 gradient-primary shadow-2xl shadow-primary-500/30">
                            <div class="rounded-full overflow-hidden">
                                <img src="img/senora.png" alt="Delicious Food" class="w-150 h-150 md:w-150 md:h-150" />
                            </div>
                        </div>
                    </div>
                    <div
                        class="absolute -bottom-6 -left-6 w-48 h-48 bg-gradient-to-br from-primary-400/50 to-primary-500/50 rounded-full blur-2xl">
                    </div>
                    <div
                        class="absolute -top-6 -right-6 w-48 h-48 bg-gradient-to-br from-primary-400/50 to-primary-500/50 rounded-full blur-2xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- About Section -->
<section id="about" class="py-16 md:py-24 relative overflow-hidden shape-bg">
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
        <!-- Section Header -->
        <div class="text-center mb-12 md:mb-16 fade-in">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Our Story</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">Welcome to <span class="text-gradient">Señora's</span></h2>
            <p class="text-secondary-700 max-w-2xl mx-auto text-lg">From humble beginnings to becoming a community favorite</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 md:gap-16 items-center mobile-flex-col">
            <!-- Enhanced Interactive Image Gallery -->
            <div class="relative">
                <!-- Main decorative elements -->
                <div class="absolute -top-6 -left-6 w-24 h-24 bg-gradient-to-br from-primary-400 to-primary-600 rounded-2xl -z-10 rotate-12 opacity-20"></div>
                <div class="absolute -bottom-6 -right-6 w-20 h-20 bg-gradient-to-tr from-primary-300 to-primary-500 rounded-xl -z-10 -rotate-12 opacity-30"></div>

                <div class="grid grid-cols-2 gap-4 md:gap-6 relative">
                    <!-- Column 1 -->
                    <div class="space-y-4 md:space-y-6">
                        <div class="group relative overflow-hidden rounded-2xl border-2 border-primary-300 shadow-xl shadow-primary-500/10 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/20 hover:border-primary-400 cursor-pointer" onclick="openModal('img/menu/senora.jpg')">
                            <!-- Adjusted height to h-64 (16rem) for better proportions -->
                            <img src="img/menu/senora.jpg" alt="Restaurant" class="w-full h-64 md:h-72 object-cover transition-transform duration-700 group-hover:scale-110" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <p class="text-white font-semibold text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">Our Restaurant</p>
                            </div>
                            <div class="absolute top-4 right-4 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 transform scale-75 group-hover:scale-100">
                                <i class="fas fa-search-plus text-primary-600"></i>
                            </div>
                        </div>

                        <div class="group relative overflow-hidden rounded-2xl border-2 border-primary-300 shadow-xl shadow-primary-500/10 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/20 hover:border-primary-400 cursor-pointer" onclick="openModal('img/menu/senorasss.jpg')">
                            <!-- Adjusted height to h-56 (14rem) for variety -->
                            <img src="img/menu/senorasss.jpg" alt="Interior" class="w-full h-56 md:h-64 object-cover transition-transform duration-700 group-hover:scale-110" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <p class="text-white font-semibold text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">Cozy Interior</p>
                            </div>
                            <div class="absolute top-4 right-4 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 transform scale-75 group-hover:scale-100">
                                <i class="fas fa-search-plus text-primary-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2 -->
                    <div class="space-y-4 md:space-y-6 pt-8 md:pt-12">
                        <div class="group relative overflow-hidden rounded-2xl border-2 border-primary-300 shadow-xl shadow-primary-500/10 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/20 hover:border-primary-400 cursor-pointer" onclick="openModal('img/menu/senorass.jpg')">
                            <!-- Adjusted height to h-56 (14rem) for consistency -->
                            <img src="img/menu/senorass.jpg" alt="Food" class="w-full h-56 md:h-64 object-cover transition-transform duration-700 group-hover:scale-110" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <p class="text-white font-semibold text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">Catering Services</p>
                            </div>
                            <div class="absolute top-4 right-4 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 transform scale-75 group-hover:scale-100">
                                <i class="fas fa-search-plus text-primary-600"></i>
                            </div>
                        </div>
                        <div class="group relative overflow-hidden rounded-2xl border-2 border-primary-300 shadow-xl shadow-primary-500/10 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/20 hover:border-primary-400 cursor-pointer" onclick="openModal('img/menu/senorassss.jpg')">
                            <!-- Adjusted height to h-64 (16rem) for balance -->
                            <img src="img/menu/senorassss.jpg" alt="Dining" class="w-full h-64 md:h-72 object-cover transition-transform duration-700 group-hover:scale-110" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <p class="text-white font-semibold text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-200">Memorable Dining</p>
                            </div>
                            <div class="absolute top-4 right-4 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 transform scale-75 group-hover:scale-100">
                                <i class="fas fa-search-plus text-primary-600"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="mobile-text-center lg:text-left">
                <!-- Enhanced Text Content -->
                <div class="space-y-6 mb-8">
                    <div class="glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200 shadow-lg shadow-primary-500/10 card-hover">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-history text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-secondary-900 mb-3">Our Humble Beginning</h3>
                                <p class="text-secondary-700 leading-relaxed">
                                    Our journey began in June 2018 with a small food cart called "Sisig House at Iba Pa," inspired by years of hospitality experience and a dream to stay close to family. What started as a humble food venture has grown into a cozy, family-run restaurant dedicated to serving freshly cooked meals with a personal touch.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200 shadow-lg shadow-primary-500/10 card-hover">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-utensils text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-secondary-900 mb-3">Manila-Style Dining Experience</h3>
                                <p class="text-secondary-700 leading-relaxed">
                                    At Señora's, we go beyond just food—we bring a Manila-style dining experience to the heart of Nueva Ecija. From pasta and pastries to bilao meals and signature drinks like frappes and cocktails, our menu is crafted to delight.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Stats Section -->
                <div class="grid grid-cols-2 gap-4 md:gap-6 mb-8">
                    <div class="glass backdrop-blur-sm rounded-2xl p-5 md:p-6 border border-primary-200 shadow-lg shadow-primary-500/10 card-hover group relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 w-16 h-16 bg-primary-200 rounded-full opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="text-4xl md:text-5xl font-bold text-gradient mb-2 relative z-10">2018</div>
                        <p class="text-secondary-700 text-sm md:text-base font-medium relative z-10">Crafting Excellence</p>
                        <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-primary-400 to-primary-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                    </div>

                    <div class="glass backdrop-blur-sm rounded-2xl p-5 md:p-6 border border-primary-200 shadow-lg shadow-primary-500/10 card-hover group relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 w-16 h-16 bg-primary-200 rounded-full opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="text-4xl md:text-5xl font-bold text-gradient mb-2 relative z-10">50+</div>
                        <p class="text-secondary-700 text-sm md:text-base font-medium relative z-10">Happy Customers Daily</p>
                        <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-primary-400 to-primary-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                    </div>
                </div>

                <!-- Enhanced Mission & Vision with Toggle -->
                <div class="mb-8">
                    <div class="flex justify-center md:justify-start mb-6">
                        <div class="inline-flex glass backdrop-blur-sm rounded-full p-1 border border-primary-300">
                            <button id="mission-btn" class="px-4 py-2 rounded-full font-semibold transition-all duration-300 gradient-primary text-white">Our Mission</button>
                            <button id="vision-btn" class="px-4 py-2 rounded-full font-semibold transition-all duration-300 text-secondary-600 hover:text-primary-600">Our Vision</button>
                        </div>
                    </div>

                    <div id="mission-content" class="glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200 shadow-lg shadow-primary-500/10 fade-in">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-bullseye text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-secondary-900 mb-3">Our Mission</h3>
                                <p class="text-secondary-700 leading-relaxed">
                                    To promote Filipino culture by serving traditional and modern Filipino dishes made with the finest ingredients, creating memorable dining experiences for every guest.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div id="vision-content" class="glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200 shadow-lg shadow-primary-500/10 fade-in hidden">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-eye text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-secondary-900 mb-3">Our Vision</h3>
                                <p class="text-secondary-700 leading-relaxed">
                                    To be the most beloved Filipino dining destination, bringing the authentic warmth of home-cooked Filipino meals to every table across generations.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                    <a href="booking.php" class="gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-full font-semibold transition-all duration-300 shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 hover:scale-105 inline-flex items-center">
                        Book A Table
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="menu.php" class="border-2 border-primary-500 text-primary-500 hover:bg-primary-500 hover:text-white px-6 py-3 rounded-full font-semibold transition-all duration-300 inline-flex items-center">
                        View Menu
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>



    <!-- Services Section -->
    <section id="services" class="py-16 md:py-24 relative overflow-hidden shape-bg">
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
                <span
                    class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Our
                    Services</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">What We
                    Offer</h2>
                <p class="text-secondary-700 max-w-2xl mx-auto text-lg">Experience excellence in every aspect of our
                    service, crafted with passion and precision</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                <!-- Service Card 1 -->
                <div
                    class="group glass rounded-3xl p-6 md:p-8 card-hover border border-primary-200 relative overflow-hidden">
                    <div
                        class="absolute -top-10 -right-10 w-20 h-20 bg-primary-100 rounded-full blur-xl group-hover:bg-primary-200 transition-all duration-500">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 gradient-primary rounded-2xl flex items-center justify-center mb-4 md:mb-6 shadow-lg shadow-primary-500/25 group-hover:shadow-primary-500/40 transition-all duration-300">
                            <i class="fas fa-user-tie text-2xl md:text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold mb-3 md:mb-4 text-secondary-900">Passionate Chef</h3>
                        <p class="text-secondary-700 text-sm md:text-base leading-relaxed">Backed by professional hotel
                            experience, our chef-led kitchen crafts every meal with precision and passion.</p>
                    </div>
                </div>

                <!-- Service Card 2 -->
                <div
                    class="group glass rounded-3xl p-6 md:p-8 card-hover border border-primary-200 relative overflow-hidden">
                    <div
                        class="absolute -top-10 -right-10 w-20 h-20 bg-primary-100 rounded-full blur-xl group-hover:bg-primary-200 transition-all duration-500">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 gradient-primary rounded-2xl flex items-center justify-center mb-4 md:mb-6 shadow-lg shadow-primary-500/25 group-hover:shadow-primary-500/40 transition-all duration-300">
                            <i class="fas fa-utensils text-2xl md:text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold mb-3 md:mb-4 text-secondary-900">Quality Food</h3>
                        <p class="text-secondary-700 text-sm md:text-base leading-relaxed">Every dish is cooked fresh
                            upon order, using locally sourced ingredients for comforting flavors.</p>
                    </div>
                </div>

                <!-- Service Card 3 -->
                <div
                    class="group glass rounded-3xl p-6 md:p-8 card-hover border border-primary-200 relative overflow-hidden">
                    <div
                        class="absolute -top-10 -right-10 w-20 h-20 bg-primary-100 rounded-full blur-xl group-hover:bg-primary-200 transition-all duration-500">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 gradient-primary rounded-2xl flex items-center justify-center mb-4 md:mb-6 shadow-lg shadow-primary-500/25 group-hover:shadow-primary-500/40 transition-all duration-300">
                            <i class="fas fa-shopping-cart text-2xl md:text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold mb-3 md:mb-4 text-secondary-900">Online Order</h3>
                        <p class="text-secondary-700 text-sm md:text-base leading-relaxed">Seamlessly place your orders
                            through our self-service kiosk for fast and accurate service.</p>
                    </div>
                </div>

                <!-- Service Card 4 -->
                <div
                    class="group glass rounded-3xl p-6 md:p-8 card-hover border border-primary-200 relative overflow-hidden">
                    <div
                        class="absolute -top-10 -right-10 w-20 h-20 bg-primary-100 rounded-full blur-xl group-hover:bg-primary-200 transition-all duration-500">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 gradient-primary rounded-2xl flex items-center justify-center mb-4 md:mb-6 shadow-lg shadow-primary-500/25 group-hover:shadow-primary-500/40 transition-all duration-300">
                            <i class="fas fa-headset text-2xl md:text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold mb-3 md:mb-4 text-secondary-900">24/7 Service</h3>
                        <p class="text-secondary-700 text-sm md:text-base leading-relaxed">We're here for you whenever
                            hunger strikes, offering support and service from morning to night.</p>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="text-center mt-12 md:mt-16 fade-in">
                <p class="text-secondary-700 mb-6">Ready to experience our premium services?</p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="booking.php"
                        class="gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 md:px-8 md:py-4 rounded-full font-semibold transition-all duration-300 shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 hover:scale-105 inline-flex items-center">
                        Book A Table
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="menu.php"
                        class="border-2 border-primary-500 text-primary-500 hover:bg-primary-500 hover:text-white px-6 py-3 md:px-8 md:py-4 rounded-full font-semibold transition-all duration-300 inline-flex items-center">
                        View Menu
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="py-16 md:py-24 relative overflow-hidden shape-bg">
        <!-- Geometric pattern -->
        <div class="geometric-pattern"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 section-content">
            <div class="text-center mb-12 md:mb-16 fade-in">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Food Menu</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">Most Popular Items</h2>
                <p class="text-secondary-700 max-w-2xl mx-auto text-lg">Discover our chef's special selections crafted with love</p>
            </div>

            <!-- Tab Navigation -->
            <div class="flex justify-center mb-8 md:mb-12">
                <div class="inline-flex glass backdrop-blur-sm rounded-full p-1 border border-primary-300">
                    <button id="tab-featured" onclick="switchTab('featured')" class="px-4 py-2 rounded-full font-semibold transition-all duration-300 gradient-primary text-white">Featured</button>
                    <button id="tab-breakfast" onclick="switchTab('breakfast')" class="px-4 py-2 rounded-full font-semibold transition-all duration-300 text-secondary-600 hover:text-primary-600">Breakfast</button>
                    <button id="tab-lunch" onclick="switchTab('lunch')" class="px-4 py-2 rounded-full font-semibold transition-all duration-300 text-secondary-600 hover:text-primary-600">Lunch</button>
                    <button id="tab-dinner" onclick="switchTab('dinner')" class="px-4 py-2 rounded-full font-semibold transition-all duration-300 text-secondary-600 hover:text-primary-600">Dinner</button>
                </div>
            </div>

            <!-- Featured Menu Items -->
            <div id="menu-featured" class="menu-content">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php
                    // Get best-selling items from orders data
                    try {
                        $bestSellerQuery = "
                        SELECT m.*, COUNT(oi.item_id) as order_count 
                        FROM order_items oi 
                        JOIN menu m ON oi.item_name = m.name 
                        WHERE m.status = 'active' 
                        GROUP BY m.id 
                        ORDER BY order_count DESC 
                        LIMIT 6
                    ";
                        $stmt = $pdo->query($bestSellerQuery);
                        $featuredItems = $stmt->fetchAll();

                        // If no best sellers found, fallback to recent items
                        if (empty($featuredItems)) {
                            $stmt = $pdo->query("SELECT * FROM menu WHERE status = 'active' ORDER BY id DESC LIMIT 6");
                            $featuredItems = $stmt->fetchAll();
                        }
                    } catch (PDOException $e) {
                        $featuredItems = [];
                        error_log("Database error: " . $e->getMessage());
                    }

                    if (empty($featuredItems)) {
                        echo '<div class="col-span-3 text-center text-secondary-700 py-8">No menu items available at the moment.</div>';
                    } else {
                        foreach ($featuredItems as $item) {
                            $imagePath = $item['photo'];
                            if (!empty($imagePath)) {
                                if (strpos($imagePath, '/') === false && strpos($imagePath, '\\') === false) {
                                    $imagePath = 'Senoras/uploads/' . $imagePath;
                                }
                            } else {
                                $imagePath = 'img/menu-placeholder.jpg';
                            }

                            if (!file_exists($imagePath)) {
                                $imagePath = 'img/menu-placeholder.jpg';
                            }

                            $price = number_format($item['price'], 2);
                            $description = !empty($item['description']) ? $item['description'] : 'Delicious dish from Señora\'s kitchen';
                    ?>
                            <div class="glass backdrop-blur-sm rounded-2xl p-6 card-hover border border-primary-200 relative overflow-hidden">
                                <div class="zoom-container mb-4" onclick="openModal('<?php echo $imagePath; ?>')">
                                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"
                                        class="w-full h-48 object-cover rounded-xl border border-primary-300 cursor-pointer transition-transform duration-300 hover:scale-105"
                                        onerror="this.src='img/menu-placeholder.jpg'">
                                    <div class="zoom-overlay-text">Click to Zoom</div>
                                </div>
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-bold text-secondary-900"><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <span class="price-tag text-sm">₱<?php echo $price; ?></span>
                                </div>
                                <p class="text-secondary-700 text-sm mb-3 leading-relaxed line-clamp-2"><?php echo htmlspecialchars($description); ?></p>
                                <div class="flex justify-between items-center">
                                    <span class="category-tag"><?php echo htmlspecialchars($item['category']); ?></span>
                                    <button class="text-primary-500 hover:text-primary-400 transition-colors text-sm"
                                        onclick="showItemDetails('<?php echo htmlspecialchars($item['name']); ?>', '<?php echo htmlspecialchars($description); ?>', '<?php echo $imagePath; ?>', '<?php echo $price; ?>')">
                                        <i class="fas fa-info-circle mr-1"></i> Details
                                    </button>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>

            <!-- Breakfast Menu Items -->
            <div id="menu-breakfast" class="menu-content hidden">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php
                    // Get breakfast items (silog meals, pastil, etc.)
                    try {
                        $breakfastQuery = "
                        SELECT * FROM menu 
                        WHERE status = 'active' 
                        AND (category LIKE '%silog%' OR category LIKE '%pastil%' OR category LIKE '%fried rice%' OR name LIKE '%silog%')
                        ORDER BY category, name
                        LIMIT 6
                    ";
                        $stmt = $pdo->query($breakfastQuery);
                        $breakfastItems = $stmt->fetchAll();
                    } catch (PDOException $e) {
                        $breakfastItems = [];
                        error_log("Database error: " . $e->getMessage());
                    }

                    if (empty($breakfastItems)) {
                        echo '<div class="col-span-3 text-center text-secondary-700 py-8">No breakfast items available at the moment.</div>';
                    } else {
                        foreach ($breakfastItems as $item) {
                            $imagePath = $item['photo'];
                            if (!empty($imagePath)) {
                                if (strpos($imagePath, '/') === false && strpos($imagePath, '\\') === false) {
                                    $imagePath = 'Senoras/uploads/' . $imagePath;
                                }
                            } else {
                                $imagePath = 'img/menu-placeholder.jpg';
                            }

                            if (!file_exists($imagePath)) {
                                $imagePath = 'img/menu-placeholder.jpg';
                            }

                            $price = number_format($item['price'], 2);
                            $description = !empty($item['description']) ? $item['description'] : 'Delicious breakfast from Señora\'s kitchen';
                    ?>
                            <div class="glass backdrop-blur-sm rounded-2xl p-6 card-hover border border-primary-200 relative overflow-hidden">
                                <div class="zoom-container mb-4" onclick="openModal('<?php echo $imagePath; ?>')">
                                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"
                                        class="w-full h-48 object-cover rounded-xl border border-primary-300 cursor-pointer transition-transform duration-300 hover:scale-105"
                                        onerror="this.src='img/menu-placeholder.jpg'">
                                    <div class="zoom-overlay-text">Click to Zoom</div>
                                </div>
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-bold text-secondary-900"><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <span class="price-tag text-sm">₱<?php echo $price; ?></span>
                                </div>
                                <p class="text-secondary-700 text-sm mb-3 leading-relaxed line-clamp-2"><?php echo htmlspecialchars($description); ?></p>
                                <div class="flex justify-between items-center">
                                    <span class="category-tag"><?php echo htmlspecialchars($item['category']); ?></span>
                                    <button class="text-primary-500 hover:text-primary-400 transition-colors text-sm"
                                        onclick="showItemDetails('<?php echo htmlspecialchars($item['name']); ?>', '<?php echo htmlspecialchars($description); ?>', '<?php echo $imagePath; ?>', '<?php echo $price; ?>')">
                                        <i class="fas fa-info-circle mr-1"></i> Details
                                    </button>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>

            <!-- Lunch Menu Items -->
            <div id="menu-lunch" class="menu-content hidden">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php
                    // Get lunch items (rice meals, sandwiches, pasta)
                    try {
                        $lunchQuery = "
                        SELECT * FROM menu 
                        WHERE status = 'active' 
                        AND (category LIKE '%rice meals%' OR category LIKE '%sandwich%' OR category LIKE '%pasta%' OR category LIKE '%burger%')
                        ORDER BY category, name
                        LIMIT 6
                    ";
                        $stmt = $pdo->query($lunchQuery);
                        $lunchItems = $stmt->fetchAll();
                    } catch (PDOException $e) {
                        $lunchItems = [];
                        error_log("Database error: " . $e->getMessage());
                    }

                    if (empty($lunchItems)) {
                        echo '<div class="col-span-3 text-center text-secondary-700 py-8">No lunch items available at the moment.</div>';
                    } else {
                        foreach ($lunchItems as $item) {
                            $imagePath = $item['photo'];
                            if (!empty($imagePath)) {
                                if (strpos($imagePath, '/') === false && strpos($imagePath, '\\') === false) {
                                    $imagePath = 'Senoras/uploads/' . $imagePath;
                                }
                            } else {
                                $imagePath = 'img/menu-placeholder.jpg';
                            }

                            if (!file_exists($imagePath)) {
                                $imagePath = 'img/menu-placeholder.jpg';
                            }

                            $price = number_format($item['price'], 2);
                            $description = !empty($item['description']) ? $item['description'] : 'Delicious lunch from Señora\'s kitchen';
                    ?>
                            <div class="glass backdrop-blur-sm rounded-2xl p-6 card-hover border border-primary-200 relative overflow-hidden">
                                <div class="zoom-container mb-4" onclick="openModal('<?php echo $imagePath; ?>')">
                                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"
                                        class="w-full h-48 object-cover rounded-xl border border-primary-300 cursor-pointer transition-transform duration-300 hover:scale-105"
                                        onerror="this.src='img/menu-placeholder.jpg'">
                                    <div class="zoom-overlay-text">Click to Zoom</div>
                                </div>
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-bold text-secondary-900"><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <span class="price-tag text-sm">₱<?php echo $price; ?></span>
                                </div>
                                <p class="text-secondary-700 text-sm mb-3 leading-relaxed line-clamp-2"><?php echo htmlspecialchars($description); ?></p>
                                <div class="flex justify-between items-center">
                                    <span class="category-tag"><?php echo htmlspecialchars($item['category']); ?></span>
                                    <button class="text-primary-500 hover:text-primary-400 transition-colors text-sm"
                                        onclick="showItemDetails('<?php echo htmlspecialchars($item['name']); ?>', '<?php echo htmlspecialchars($description); ?>', '<?php echo $imagePath; ?>', '<?php echo $price; ?>')">
                                        <i class="fas fa-info-circle mr-1"></i> Details
                                    </button>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>

            <!-- Dinner Menu Items -->
            <div id="menu-dinner" class="menu-content hidden">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php
                    // Get dinner items (ala carte, boodle, family meals)
                    try {
                        $dinnerQuery = "
                        SELECT * FROM menu 
                        WHERE status = 'active' 
                        AND (category LIKE '%ala carte%' OR category LIKE '%boodle%' OR category LIKE '%family%' OR category LIKE '%special%')
                        ORDER BY category, name
                        LIMIT 6
                    ";
                        $stmt = $pdo->query($dinnerQuery);
                        $dinnerItems = $stmt->fetchAll();
                    } catch (PDOException $e) {
                        $dinnerItems = [];
                        error_log("Database error: " . $e->getMessage());
                    }

                    if (empty($dinnerItems)) {
                        echo '<div class="col-span-3 text-center text-secondary-700 py-8">No dinner items available at the moment.</div>';
                    } else {
                        foreach ($dinnerItems as $item) {
                            $imagePath = $item['photo'];
                            if (!empty($imagePath)) {
                                if (strpos($imagePath, '/') === false && strpos($imagePath, '\\') === false) {
                                    $imagePath = 'Senoras/uploads/' . $imagePath;
                                }
                            } else {
                                $imagePath = 'img/menu-placeholder.jpg';
                            }

                            if (!file_exists($imagePath)) {
                                $imagePath = 'img/menu-placeholder.jpg';
                            }

                            $price = number_format($item['price'], 2);
                            $description = !empty($item['description']) ? $item['description'] : 'Delicious dinner from Señora\'s kitchen';
                    ?>
                            <div class="glass backdrop-blur-sm rounded-2xl p-6 card-hover border border-primary-200 relative overflow-hidden">
                                <div class="zoom-container mb-4" onclick="openModal('<?php echo $imagePath; ?>')">
                                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"
                                        class="w-full h-48 object-cover rounded-xl border border-primary-300 cursor-pointer transition-transform duration-300 hover:scale-105"
                                        onerror="this.src='img/menu-placeholder.jpg'">
                                    <div class="zoom-overlay-text">Click to Zoom</div>
                                </div>
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-bold text-secondary-900"><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <span class="price-tag text-sm">₱<?php echo $price; ?></span>
                                </div>
                                <p class="text-secondary-700 text-sm mb-3 leading-relaxed line-clamp-2"><?php echo htmlspecialchars($description); ?></p>
                                <div class="flex justify-between items-center">
                                    <span class="category-tag"><?php echo htmlspecialchars($item['category']); ?></span>
                                    <button class="text-primary-500 hover:text-primary-400 transition-colors text-sm"
                                        onclick="showItemDetails('<?php echo htmlspecialchars($item['name']); ?>', '<?php echo htmlspecialchars($description); ?>', '<?php echo $imagePath; ?>', '<?php echo $price; ?>')">
                                        <i class="fas fa-info-circle mr-1"></i> Details
                                    </button>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>

            <div class="text-center mt-8 md:mt-12">
                <a href="menu.php" class="inline-flex items-center gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-4 md:px-8 md:py-4 rounded-full font-semibold transition-all duration-300 shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 hover:scale-105 mobile-w-full md:w-auto justify-center">
                    View Full Menu
                    <i class="fas fa-utensils ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Item Details Modal -->
    <div id="itemDetailsModal" class="modal" onclick="closeItemDetailsModal()">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full modal-content border border-primary-200 shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex justify-between items-start mb-4">
                <h3 id="detailItemName" class="text-2xl font-bold text-secondary-900"></h3>
                <button class="text-secondary-700 hover:text-primary-600" onclick="closeItemDetailsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <img id="detailItemImage" src="" alt="" class="w-full h-48 object-cover rounded-lg mb-4 border border-primary-300">
            <p id="detailItemDescription" class="text-secondary-700 mb-4"></p>
            <div class="flex justify-between items-center">
                <span id="detailItemPrice" class="price-tag"></span>
                <button class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-full transition-colors" onclick="closeItemDetailsModal()">
                    Close
                </button>
            </div>
        </div>
    </div>


    <!-- Item Details Modal -->
    <div id="itemDetailsModal" class="modal" onclick="closeItemDetailsModal()">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full modal-content border border-primary-200 shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex justify-between items-start mb-4">
                <h3 id="detailItemName" class="text-2xl font-bold text-secondary-900"></h3>
                <button class="text-secondary-700 hover:text-primary-600" onclick="closeItemDetailsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <img id="detailItemImage" src="" alt="" class="w-full h-48 object-cover rounded-lg mb-4 border border-primary-300">
            <p id="detailItemDescription" class="text-secondary-700 mb-4"></p>
            <div class="flex justify-between items-center">
                <span id="detailItemPrice" class="price-tag"></span>
                <button class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-full transition-colors" onclick="closeItemDetailsModal()">
                    Close
                </button>
            </div>
        </div>
    </div>


    <!-- Enhanced Gallery Section -->
    <section id="gallery" class="py-16 md:py-24 relative overflow-hidden shape-bg">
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

            <!-- Modern Carousel Container -->
            <div class="relative">
                <!-- Carousel Navigation -->
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center space-x-2">
                        <span class="text-secondary-700 text-sm">Featured Memories</span>
                        <div class="flex space-x-1">
                            <?php
                            $totalImages = 8; // Total number of images
                            $imagesPerPage = 4;
                            $totalPages = ceil($totalImages / $imagesPerPage);
                            for ($i = 0; $i < $totalPages; $i++): ?>
                                <button class="carousel-dot w-2 h-2 rounded-full bg-primary-300 transition-all duration-300 <?php echo $i === 0 ? 'bg-primary-500 w-4' : ''; ?>"
                                    data-index="<?php echo $i; ?>"></button>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <!-- Navigation Arrows -->
                    <div class="flex space-x-2">
                        <button class="carousel-prev w-10 h-10 rounded-full bg-white border border-primary-300 text-primary-600 hover:bg-primary-500 hover:text-white transition-all duration-300 flex items-center justify-center shadow-lg">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="carousel-next w-10 h-10 rounded-full bg-white border border-primary-300 text-primary-600 hover:bg-primary-500 hover:text-white transition-all duration-300 flex items-center justify-center shadow-lg">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Carousel Track -->
                <div class="carousel-container overflow-hidden rounded-2xl">
                    <div class="carousel-track flex transition-transform duration-500 ease-in-out" id="carouselTrack">
                        <?php
                        $galleryImages = [
                            ['src' => 'img/sarap1.jpg', 'alt' => 'Delicious Dish 1', 'category' => 'Main Course'],
                            ['src' => 'img/sarap2.jpg', 'alt' => 'Delicious Dish 2', 'category' => 'Appetizer'],
                            ['src' => 'img/sarap3.jpg', 'alt' => 'Delicious Dish 3', 'category' => 'Dessert'],
                            ['src' => 'img/sarap4.jpg', 'alt' => 'Delicious Dish 4', 'category' => 'Beverage'],
                            ['src' => 'img/sarap5.jpg', 'alt' => 'Delicious Dish 5', 'category' => 'Main Course'],
                            ['src' => 'img/sarap6.jpg', 'alt' => 'Delicious Dish 6', 'category' => 'Appetizer'],
                            ['src' => 'img/sarap7.jpg', 'alt' => 'Delicious Dish 7', 'category' => 'Dessert'],
                            ['src' => 'img/sarap8.jpg', 'alt' => 'Delicious Dish 8', 'category' => 'Beverage']
                        ];

                        $imagesPerPage = 4;
                        $totalImages = count($galleryImages);

                        for ($i = 0; $i < $totalImages; $i += $imagesPerPage): ?>
                            <div class="carousel-slide w-full flex-shrink-0">
                                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                                    <?php for ($j = $i; $j < min($i + $imagesPerPage, $totalImages); $j++):
                                        $image = $galleryImages[$j]; ?>
                                        <div class="group relative overflow-hidden rounded-2xl border-2 border-primary-300 shadow-lg shadow-primary-500/10 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/20 hover:border-primary-400">
                                            <div class="aspect-square overflow-hidden">
                                                <img src="<?php echo $image['src']; ?>"
                                                    alt="<?php echo $image['alt']; ?>"
                                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 cursor-pointer"
                                                    onclick="openGalleryModal(<?php echo $j; ?>)">
                                            </div>
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-4">
                                                <span class="text-white text-xs font-semibold bg-primary-500 px-2 py-1 rounded-full self-start mb-2"><?php echo $image['category']; ?></span>
                                                <p class="text-white font-semibold text-sm"><?php echo $image['alt']; ?></p>
                                            </div>
                                            <div class="absolute top-3 right-3 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 transform scale-75 group-hover:scale-100">
                                                <i class="fas fa-expand text-primary-600 text-xs"></i>
                                            </div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Explore More Button -->
                <div class="text-center mt-8">
                    <button onclick="openGalleryPanel()"
                        class="inline-flex items-center gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-8 py-4 rounded-full font-semibold transition-all duration-300 shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 hover:scale-105">
                        <i class="fas fa-images mr-2"></i>
                        Explore More Memories
                    </button>
                </div>
            </div>
        </div>
    </section>


    <!-- Full Screen Gallery Panel -->
    <div id="galleryPanel" class="fixed inset-0 z-[9999] bg-white transform translate-x-full transition-transform duration-500 ease-in-out">
        <div class="h-full flex">
            <!-- Sidebar - Image List -->
            <div class="w-80 bg-secondary-900 border-r border-secondary-700 overflow-y-auto">
                <div class="p-6 border-b border-secondary-700">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-white">All Memories</h3>
                        <button onclick="closeGalleryPanel()" class="text-secondary-400 hover:text-white transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <!-- Search and Filter -->
                    <div class="space-y-3">
                        <input type="text" id="gallerySearch" placeholder="Search memories..."
                            class="w-full bg-secondary-800 border border-secondary-600 rounded-lg px-4 py-2 text-white placeholder-secondary-400 focus:outline-none focus:border-primary-500 transition-colors">

                        <select id="galleryFilter" class="w-full bg-secondary-800 border border-secondary-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary-500 transition-colors">
                            <option value="all">All Categories</option>
                            <option value="Main Course">Main Course</option>
                            <option value="Appetizer">Appetizer</option>
                            <option value="Dessert">Dessert</option>
                            <option value="Beverage">Beverage</option>
                        </select>
                    </div>
                </div>

                <!-- Image Thumbnails List -->
                <div class="p-4 space-y-3" id="galleryThumbnails">
                    <?php foreach ($galleryImages as $index => $image): ?>
                        <div class="gallery-thumbnail group relative rounded-lg overflow-hidden border-2 border-transparent hover:border-primary-500 transition-all duration-300 cursor-pointer"
                            data-category="<?php echo $image['category']; ?>"
                            onclick="showGalleryImage(<?php echo $index; ?>)">
                            <img src="<?php echo $image['src']; ?>"
                                alt="<?php echo $image['alt']; ?>"
                                class="w-full h-20 object-cover transition-transform duration-300 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <i class="fas fa-eye text-white"></i>
                            </div>
                            <div class="absolute bottom-1 left-1 right-1">
                                <p class="text-white text-xs font-medium truncate"><?php echo $image['alt']; ?></p>
                                <span class="text-primary-300 text-xs"><?php echo $image['category']; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Main Content - Large Image View -->
            <div class="flex-1 bg-secondary-800 flex flex-col">
                <!-- Header -->
                <div class="border-b border-secondary-700 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 id="galleryImageTitle" class="text-2xl font-bold text-white">Image Title</h2>
                            <p id="galleryImageCategory" class="text-primary-400">Category</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <!-- Navigation Controls -->
                            <button onclick="prevGalleryImage()" class="w-12 h-12 rounded-full bg-secondary-700 hover:bg-primary-500 text-white transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button onclick="nextGalleryImage()" class="w-12 h-12 rounded-full bg-secondary-700 hover:bg-primary-500 text-white transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                            <button onclick="closeGalleryPanel()" class="w-12 h-12 rounded-full bg-secondary-700 hover:bg-red-500 text-white transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Image Display -->
                <div class="flex-1 flex items-center justify-center p-8">
                    <div class="max-w-4xl max-h-full">
                        <img id="galleryMainImage" src="" alt="" class="w-full h-auto max-h-[70vh] object-contain rounded-2xl shadow-2xl">
                    </div>
                </div>

                <!-- Image Counter -->
                <div class="border-t border-secondary-700 p-6">
                    <div class="flex items-center justify-between text-secondary-400">
                        <span id="galleryImageCounter">1 of <?php echo count($galleryImages); ?></span>
                        <div class="flex space-x-2">
                            <button onclick="downloadImage()" class="flex items-center space-x-2 px-4 py-2 bg-secondary-700 hover:bg-primary-500 rounded-lg transition-all duration-300 text-white">
                                <i class="fas fa-download"></i>
                                <span>Download</span>
                            </button>
                            <button onclick="shareImage()" class="flex items-center space-x-2 px-4 py-2 bg-secondary-700 hover:bg-primary-500 rounded-lg transition-all duration-300 text-white">
                                <i class="fas fa-share"></i>
                                <span>Share</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Modal for Quick View -->
    <div id="galleryModal" class="modal" onclick="closeGalleryModal()">
        <div class="bg-white rounded-2xl p-6 max-w-4xl w-full modal-content border border-primary-200 shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h3 id="modalImageTitle" class="text-2xl font-bold text-secondary-900"></h3>
                    <p id="modalImageCategory" class="text-primary-600"></p>
                </div>
                <button class="text-secondary-700 hover:text-primary-600 transition-colors" onclick="closeGalleryModal()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <img id="modalImage" src="" alt="" class="w-full h-96 object-cover rounded-xl mb-4 border border-primary-300">
            <div class="flex justify-between items-center">
                <div class="flex space-x-2">
                    <button onclick="prevModalImage()" class="w-10 h-10 rounded-full bg-primary-500 hover:bg-primary-600 text-white transition-all duration-300 flex items-center justify-center">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button onclick="nextModalImage()" class="w-10 h-10 rounded-full bg-primary-500 hover:bg-primary-600 text-white transition-all duration-300 flex items-center justify-center">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                <button onclick="openGalleryPanelFromModal()" class="flex items-center space-x-2 bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-full transition-colors">
                    <i class="fas fa-expand"></i>
                    <span>View All</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Enhanced Reservation Section -->
    <section id="reservation" class="py-16 md:py-24 relative overflow-hidden">
        <!-- Background gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-primary-50 via-white to-primary-100 opacity-60"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-12 md:mb-16">
                <span class="inline-block text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full mb-4">Reserve Your Table</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 font-display text-secondary-900">
                    Book Your Experience
                </h2>
                <p class="text-secondary-600 text-lg max-w-2xl mx-auto">
                    Secure your spot for an unforgettable dining experience
                </p>
            </div>

            <div class="grid lg:grid-cols-5 gap-8 items-start">
                <!-- Left Side - Visual Card -->
                <div class="lg:col-span-2 order-2 lg:order-1">
                    <div class="sticky top-24">
                        <div class="relative rounded-2xl overflow-hidden shadow-xl mb-6 h-96 md:h-[1470px] bg-gray-200">
                            <div class="w-full h-full bg-cover bg-center bg-no-repeat" style="background-image: url('img/reservation.jpg')"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                <h3 class="text-xl font-bold mb-2">Perfect Ambiance</h3>
                                <p class="text-sm text-white/90">Experience fine dining in our elegant setting</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Side - Reservation Form -->
                <div class="lg:col-span-3 order-1 lg:order-2">
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                        <!-- Form Container -->
                        <div class="p-6 md:p-8">
                            <form id="reservationForm" class="space-y-8">

                                <!-- Step 1: Personal Information -->
                                <div class="form-section">
                                    <div class="flex items-center mb-6">
                                        <div class="w-8 h-8 bg-primary-500 text-white rounded-full flex items-center justify-center font-semibold text-sm mr-3">1</div>
                                        <h3 class="text-xl font-bold text-secondary-900">Your Information</h3>
                                    </div>

                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                Full Name <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text" name="full_name" id="full_name" required
                                                class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                                                placeholder="Enter your full name">
                                            <div id="full_name-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                                <i class="fas fa-exclamation-circle mr-1"></i>
                                                <span>Please enter your full name</span>
                                            </div>
                                        </div>

                                        <div class="grid md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                    Email Address <span class="text-red-500">*</span>
                                                </label>
                                                <input type="email" name="email" id="email" required
                                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                                                    placeholder="your@email.com">
                                                <div id="email-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                                    <span>Please enter a valid email</span>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                    Phone Number <span class="text-red-500">*</span>
                                                </label>
                                                <div class="flex">
                                                    <span class="inline-flex items-center px-3 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg text-secondary-600 text-sm font-medium">+63</span>
                                                    <input type="tel" name="contact" id="contact" pattern="[0-9]{10}" maxlength="10" required
                                                        class="form-input flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                                                        placeholder="9XX XXX XXXX">
                                                </div>
                                                <div id="contact-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                                    <span>Enter 10-digit phone number</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Add Alternate Contact Field -->
                                        <div>
                                            <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                Alternate Phone Number (Optional)
                                            </label>
                                            <div class="flex">
                                                <span class="inline-flex items-center px-3 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg text-secondary-600 text-sm font-medium">+63</span>
                                                <input type="tel" name="alternate_contact" id="alternate_contact" pattern="[0-9]{10}" maxlength="10"
                                                    class="form-input flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                                                    placeholder="9XX XXX XXXX (optional)">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Divider -->
                                <div class="border-t border-gray-200"></div>

                                <!-- Step 2: Reservation Details -->
                                <div class="form-section">
                                    <div class="flex items-center mb-6">
                                        <div class="w-8 h-8 bg-primary-500 text-white rounded-full flex items-center justify-center font-semibold text-sm mr-3">2</div>
                                        <h3 class="text-xl font-bold text-secondary-900">Reservation Details</h3>
                                    </div>

                                    <div class="space-y-4">
                                        <div class="grid md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                    Date <span class="text-red-500">*</span>
                                                </label>
                                                <input type="date" name="reservation_date" id="reservation_date" required
                                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900"
                                                    min="<?php echo date('Y-m-d'); ?>">
                                                <div id="reservation_date-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                                    <span>Please select a valid date</span>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                    Time <span class="text-red-500">*</span>
                                                </label>
                                                <select name="reservation_time" id="reservation_time" required
                                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900">
                                                    <option value="" disabled selected>Select time</option>
                                                    <option value="10:00">10:00 AM</option>
                                                    <option value="10:30">10:30 AM</option>
                                                    <option value="11:00">11:00 AM</option>
                                                    <option value="11:30">11:30 AM</option>
                                                    <option value="12:00">12:00 PM</option>
                                                    <option value="12:30">12:30 PM</option>
                                                    <option value="13:00">1:00 PM</option>
                                                    <option value="13:30">1:30 PM</option>
                                                    <option value="14:00">2:00 PM</option>
                                                    <option value="14:30">2:30 PM</option>
                                                    <option value="15:00">3:00 PM</option>
                                                    <option value="15:30">3:30 PM</option>
                                                    <option value="16:00">4:00 PM</option>
                                                    <option value="16:30">4:30 PM</option>
                                                    <option value="17:00">5:00 PM</option>
                                                    <option value="17:30">5:30 PM</option>
                                                    <option value="18:00">6:00 PM</option>
                                                    <option value="18:30">6:30 PM</option>
                                                    <option value="19:00">7:00 PM</option>
                                                    <option value="19:30">7:30 PM</option>
                                                    <option value="20:00">8:00 PM</option>
                                                    <option value="20:30">8:30 PM</option>
                                                    <option value="21:00">9:00 PM</option>
                                                </select>
                                                <div id="reservation_time-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                                    <span>Please select a time</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="grid md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                    Number of Guests <span class="text-red-500">*</span>
                                                </label>
                                                <select name="number_of_guests" id="number_of_guests" required
                                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900">
                                                    <option value="" disabled selected>Select guests</option>
                                                    <option value="1">1 Person</option>
                                                    <option value="2">2 People</option>
                                                    <option value="3">3 People</option>
                                                    <option value="4">4 People</option>
                                                    <option value="5">5 People</option>
                                                    <option value="6">6 People</option>
                                                    <option value="7">7 People</option>
                                                    <option value="8">8 People</option>
                                                    <option value="9">9 People</option>
                                                    <option value="10">10 People</option>
                                                    <option value="11">11 People</option>
                                                    <option value="12">12 People</option>
                                                    <option value="13">13+ People</option>
                                                </select>
                                                <div id="number_of_guests-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                                    <span>Please select number of guests</span>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                    Occasion <span class="text-red-500">*</span>
                                                </label>
                                                <select name="occasion_type" id="occasion_type" required
                                                    class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900">
                                                    <option value="" disabled selected>Select occasion</option>
                                                    <option value="casual_dining">Casual Dining</option>
                                                    <option value="business_meeting">Business Meeting</option>
                                                    <option value="birthday">Birthday</option>
                                                    <option value="anniversary">Anniversary</option>
                                                    <option value="date_night">Date Night</option>
                                                    <option value="family_gathering">Family Gathering</option>
                                                    <option value="graduation">Graduation</option>
                                                    <option value="proposal">Special Proposal</option>
                                                    <option value="other">Other</option>
                                                </select>
                                                <div id="occasion_type-error" class="text-red-500 text-xs mt-1.5 hidden flex items-center">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                                    <span>Please select an occasion</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Add Other Occasion Field -->
                                        <div id="other_occasion_container" class="hidden">
                                            <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                Please specify occasion
                                            </label>
                                            <input type="text" name="other_occasion" id="other_occasion"
                                                class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400"
                                                placeholder="Enter your occasion">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                Table Preference
                                            </label>
                                            <select name="table_preference" id="table_preference"
                                                class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900">
                                                <option value="">No Preference</option>
                                                <option value="window">Window Table</option>
                                                <option value="private">Private Booth</option>
                                                <option value="outdoor">Outdoor Seating</option>
                                                <option value="center">Center of Restaurant</option>
                                                <option value="quiet">Quiet Corner</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Divider -->
                                <div class="border-t border-gray-200"></div>

                                <!-- Step 3: Special Requests -->
                                <div class="form-section">
                                    <div class="flex items-center mb-6">
                                        <div class="w-8 h-8 bg-primary-500 text-white rounded-full flex items-center justify-center font-semibold text-sm mr-3">3</div>
                                        <h3 class="text-xl font-bold text-secondary-900">Special Requests (Optional)</h3>
                                    </div>

                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-secondary-700 mb-2">
                                                Dietary Requirements or Allergies
                                            </label>
                                            <textarea name="special_requests" id="special_requests" rows="3"
                                                class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all bg-white text-secondary-900 placeholder-gray-400 resize-none"
                                                placeholder="Let us know about any dietary restrictions, allergies, or special preferences..."></textarea>
                                        </div>

                                        <div class="bg-primary-50 border border-primary-200 rounded-lg p-4">
                                            <label class="flex items-start cursor-pointer">
                                                <input type="checkbox" name="special_arrangements" id="special_arrangements"
                                                    class="mt-1 rounded text-primary-500 focus:ring-primary-500 focus:ring-offset-0">
                                                <span class="ml-3">
                                                    <span class="block text-sm font-medium text-secondary-900">Request Special Arrangements</span>
                                                    <span class="block text-xs text-secondary-600 mt-1">Cake, flowers, decorations, or other special touches for your celebration</span>
                                                </span>
                                            </label>
                                        </div>

                                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                            <label class="flex items-start cursor-pointer">
                                                <input type="checkbox" name="newsletter_signup" id="newsletter_signup"
                                                    class="mt-1 rounded text-primary-500 focus:ring-primary-500 focus:ring-offset-0" checked>
                                                <span class="ml-3">
                                                    <span class="block text-sm font-medium text-secondary-900">Subscribe to Newsletter</span>
                                                    <span class="block text-xs text-secondary-600 mt-1">Receive exclusive offers and updates</span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- reCAPTCHA -->
                                <div class="flex justify-center pt-2">
                                    <div class="g-recaptcha" data-sitekey="6Lc35hwrAAAAADHF46rmV-nxysisD1gRIqcNTn_X"></div>
                                </div>
                                <div id="captcha-error" class="text-red-500 text-xs text-center hidden flex items-center justify-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    <span>Please complete the CAPTCHA verification</span>
                                </div>

                                <!-- Form Status -->
                                <div id="form-status" class="hidden rounded-lg p-4 text-center"></div>

                                <!-- Submit Button -->
                                <button type="submit" id="submit-btn"
                                    class="w-full bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white px-8 py-4 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center text-lg">
                                    <i class="fas fa-calendar-check mr-2"></i>
                                    Confirm Reservation
                                </button>

                                <!-- Loading State -->
                                <div id="loading-state" class="hidden text-center py-4">
                                    <div class="inline-flex items-center">
                                        <div class="w-5 h-5 border-2 border-primary-500 border-t-transparent rounded-full animate-spin mr-3"></div>
                                        <span class="text-secondary-700">Processing your reservation...</span>
                                    </div>
                                </div>

                                <!-- Privacy Notice -->
                                <p class="text-xs text-center text-secondary-500 leading-relaxed">
                                    By submitting this form, you agree to our
                                    <a href="#" class="text-primary-500 hover:text-primary-600 underline">Privacy Policy</a> and
                                    <a href="#" class="text-primary-500 hover:text-primary-600 underline">Terms of Service</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Enhanced Maps Section -->
    <section id="maps" class="py-16 md:py-24 relative overflow-hidden shape-bg">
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
            <!-- Section Header -->
            <div class="text-center mb-12 md:mb-16 fade-in">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Our Location</span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-4 font-display text-secondary-900">Find Us <span class="text-gradient">Easily</span></h2>
                <p class="text-secondary-700 max-w-2xl mx-auto text-lg">Visit us at our convenient location in Barangay Rio Chico</p>
            </div>

            <div class="grid lg:grid-cols-5 gap-8 items-start">
                <!-- Left Side - Interactive Info Cards -->
                <div class="lg:col-span-2 order-2 lg:order-1">
                    <div class="sticky top-24">
                        <!-- Enhanced Location Info Cards -->
                        <div class="space-y-6 mb-8">
                            <div class="group glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200 shadow-lg shadow-primary-500/10 card-hover relative overflow-hidden">
                                <div class="absolute -right-4 -top-4 w-16 h-16 bg-primary-200 rounded-full opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-map-marker-alt text-white text-lg"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-secondary-900 mb-2">Address</h3>
                                        <p class="text-secondary-700 leading-relaxed">9338+PX9, Gapan, General Tinio, Nueva Ecija</p>
                                        <button onclick="copyToClipboard('9338+PX9, Gapan, General Tinio, Nueva Ecija')" class="text-primary-500 hover:text-primary-400 transition-colors text-sm mt-2 inline-flex items-center">
                                            <i class="fas fa-copy mr-1"></i> Copy Address
                                        </button>
                                    </div>
                                </div>
                                <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-primary-400 to-primary-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                            </div>

                            <div class="group glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200 shadow-lg shadow-primary-500/10 card-hover relative overflow-hidden">
                                <div class="absolute -right-4 -top-4 w-16 h-16 bg-primary-200 rounded-full opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-clock text-white text-lg"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-secondary-900 mb-2">Opening Hours</h3>
                                        <div class="space-y-2">
                                            <div class="flex justify-between text-secondary-700">
                                                <span>Monday - Saturday</span>
                                                <span class="text-primary-600 font-semibold">10AM - 9PM</span>
                                            </div>
                                            <div class="flex justify-between text-secondary-700">
                                                <span>Sunday</span>
                                                <span class="text-primary-600 font-semibold">10AM - 10PM</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-primary-400 to-primary-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                            </div>

                            <div class="group glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200 shadow-lg shadow-primary-500/10 card-hover relative overflow-hidden">
                                <div class="absolute -right-4 -top-4 w-16 h-16 bg-primary-200 rounded-full opacity-20 group-hover:scale-150 transition-transform duration-500"></div>
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-phone text-white text-lg"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-secondary-900 mb-2">Contact</h3>
                                        <p class="text-secondary-700 leading-relaxed">+639630117138<br>info@senoras.com</p>
                                        <div class="flex space-x-2 mt-2">
                                            <a href="tel:+639630117138" class="text-primary-500 hover:text-primary-400 transition-colors text-sm inline-flex items-center">
                                                <i class="fas fa-phone mr-1"></i> Call
                                            </a>
                                            <a href="mailto:info@senoras.com" class="text-primary-500 hover:text-primary-400 transition-colors text-sm inline-flex items-center ml-3">
                                                <i class="fas fa-envelope mr-1"></i> Email
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-primary-400 to-primary-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                            </div>
                        </div>

                        <!-- Enhanced Action Buttons -->
                        <div class="space-y-4">
                            <button id="track-btn" class="w-full gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 hover:scale-105 inline-flex items-center justify-center">
                                <i class="fas fa-location-arrow mr-2"></i>
                                Track My Location
                            </button>

                            <button onclick="window.open('https://maps.app.goo.gl/FX5oVy3sKgb6vJ6V8', '_blank')" class="w-full border-2 border-primary-500 text-primary-500 hover:bg-primary-500 hover:text-white px-6 py-4 rounded-xl font-semibold transition-all duration-300 inline-flex items-center justify-center">
                                <i class="fas fa-route mr-2"></i>
                                Get Directions
                            </button>

                            <div class="grid grid-cols-2 gap-4">
                                <a href="tel:+639630117138" class="glass backdrop-blur-sm hover:bg-primary-100 text-secondary-900 px-4 py-3 rounded-xl font-semibold transition-all duration-300 border border-primary-300 inline-flex items-center justify-center">
                                    <i class="fas fa-phone mr-2"></i>
                                    Call Now
                                </a>
                                <button onclick="shareLocation()" class="glass backdrop-blur-sm hover:bg-primary-100 text-secondary-900 px-4 py-3 rounded-xl font-semibold transition-all duration-300 border border-primary-300 inline-flex items-center justify-center">
                                    <i class="fas fa-share-alt mr-2"></i>
                                    Share
                                </button>
                            </div>
                        </div>

                        <!-- Distance & Travel Info -->
                        <div id="distance-info" class="glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200 shadow-lg shadow-primary-500/10 mt-6 hidden">
                            <h3 class="text-lg font-bold text-secondary-900 mb-3">Travel Information</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-secondary-700">Distance:</span>
                                    <span id="distance-value" class="text-primary-600 font-semibold">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-secondary-700">Travel Time:</span>
                                    <span id="travel-time" class="text-primary-600 font-semibold">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-secondary-700">Best Route:</span>
                                    <span id="best-route" class="text-primary-600 font-semibold">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Enhanced Map Container -->
                <div class="lg:col-span-3 order-1 lg:order-2">
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                        <!-- Map Header with Controls -->
                        <div class="border-b border-gray-200 p-4">
                            <div class="flex justify-between items-center">
                                <h3 class="text-xl font-bold text-secondary-900">Interactive Map</h3>
                                <div class="flex space-x-2">
                                  
                                </div>
                            </div>
                        </div>

                        <!-- Enhanced Map Container -->
                        <div class="relative">
                            <div id="map" class="w-full h-96 md:h-[660px] rounded-b-2xl overflow-hidden relative z-10">
                            </div>

                            <!-- Map Overlay Elements -->
                            <div class="absolute bottom-4 right-4 z-20">
                                <div class="glass backdrop-blur-sm rounded-xl p-3 border border-primary-300 shadow-lg">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <div class="w-3 h-3 bg-primary-500 rounded-full"></div>
                                        <span class="text-secondary-900 text-sm font-medium">Your Location</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-3 h-3 bg-accent-500 rounded-full"></div>
                                        <span class="text-secondary-900 text-sm font-medium">Señora's Restaurant</span>
                                    </div>
                                </div>
                            </div>

                          

                            <!-- Loading Indicator -->
                            <div id="map-loading" class="absolute inset-0 bg-white/80 backdrop-blur-sm flex items-center justify-center z-30 hidden">
                                <div class="text-center">
                                    <div class="w-12 h-12 border-4 border-primary-500 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                                    <p class="text-secondary-700">Loading map...</p>
                                </div>
                            </div>
                        </div>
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
                        <div
                            class="w-12 h-12 gradient-primary rounded-full flex items-center justify-center shadow-lg shadow-primary-500/30">
                            <img src="img/senora.png" alt="Delicious Food" class="rounded-full shadow-2xl w-full h-auto">
                        </div>
                        <span class="text-2xl font-bold text-gradient">Señora's</span>
                    </div>
                    <p class="text-secondary-700 mb-6">Bringing the warmth of home-cooked Filipino meals to every table
                        since 2018.</p>
                    <div class="flex space-x-4 justify-center md:justify-start">
                        <a href="https://www.facebook.com/SenorasCafe"
                            class="w-10 h-10 bg-primary-100 hover:bg-primary-500 rounded-full flex items-center justify-center transition-colors text-secondary-700 hover:text-white">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        
                    </div>
                </div>

                <div class="mobile-text-center md:text-left">
                    <h3 class="text-xl font-bold mb-6 text-secondary-900">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="#about" class="text-secondary-700 hover:text-primary-600 transition-colors">About
                                Us</a></li>
                        <li><a href="menu.php" class="text-secondary-700 hover:text-primary-600 transition-colors">Our
                                Menu</a></li>
                        <li><a href="booking.php"
                                class="text-secondary-700 hover:text-primary-600 transition-colors">Reservations</a>
                        </li>
                       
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
                <p class="text-secondary-700">© 2025 Señora's Restaurant. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Image Modal -->
    <div id="imageModal" class="modal" onclick="closeModal()">
        <img src="" alt="Gallery Image" class="modal-content" id="modalImage">
        <button
            class="absolute top-4 md:top-8 right-4 md:right-8 text-white text-2xl md:text-4xl hover:text-primary-500 transition-colors"
            onclick="closeModal()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Back to Top Button -->
    <button onclick="scrollToTop()" id="backToTop"
        class="fixed bottom-4 md:bottom-8 right-4 md:right-8 w-12 h-12 md:w-14 md:h-14 gradient-primary text-white rounded-full shadow-lg transition-all duration-300 opacity-0 pointer-events-none flex items-center justify-center z-50">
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        const restoLat = 15.3542473;
        const restoLng = 121.0675856;

        // Tile Layers
        const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles © Esri — Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye',
            maxZoom: 19
        });

        const street = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        });

        const hybrid = L.layerGroup([
            satellite,
            L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Labels © Esri',
                maxZoom: 19
            })
        ]);

        const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
            attribution: 'Map data: &copy; OpenStreetMap contributors, SRTM | Map style: &copy; OpenTopoMap',
            maxZoom: 17
        });

        const dark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors & CartoDB',
            maxZoom: 19
        });

        const light = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors & CartoDB',
            maxZoom: 19
        });

        // Initialize Map
        const map = L.map('map', {
            center: [restoLat, restoLng],
            zoom: 15,
            layers: [street]
        });

        // Add Layer Control
        const baseMaps = {
            "Street": street,
            "Satellite": satellite,
            "Topographic": topo,
            "Hybrid": hybrid,
            "Dark": dark,
            "Light": light
        };
        L.control.layers(baseMaps).addTo(map);

        // Restaurant Marker
        const restaurantIcon = L.icon({
            iconUrl: 'img/pinresto.png',
            iconSize: [30, 30],
            iconAnchor: [15, 30],
            popupAnchor: [0, -30]
        });

        const restaurantMarker = L.marker([restoLat, restoLng], {
                icon: restaurantIcon
            }).addTo(map)
            .bindPopup("<strong>Señora's Sizzling House</strong><br><img src='img/2020ngani.jpg' width='150' height='100' alt='Restaurant Image'><br>Open 10 AM - 10 PM")
            .openPopup();

        // FIXED Location Tracking - Proper Permission Request
        document.getElementById('track-btn').addEventListener('click', function() {
            // Show initial confirmation
            Swal.fire({
                title: 'Find Your Location?',
                text: 'We need to access your location to show directions to Señora\'s Restaurant. The browser will ask for your permission.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Continue',
                cancelButtonText: 'Cancel',
                background: '#1f2937',
                color: 'white',
                confirmButtonColor: '#f39200'
            }).then((result) => {
                if (result.isConfirmed) {
                    trackUserLocation();
                }
            });
        });

        function trackUserLocation() {
            // Check if geolocation is supported
            if (!navigator.geolocation) {
                Swal.fire({
                    title: 'Not Supported',
                    text: 'Geolocation is not supported by your browser.',
                    icon: 'error',
                    confirmButtonColor: '#f39200'
                });
                return;
            }

            // Show loading state
            const trackBtn = document.getElementById('track-btn');
            const originalText = trackBtn.innerHTML;
            trackBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Requesting Location...';
            trackBtn.disabled = true;

            // Request location with proper options
            const geoOptions = {
                enableHighAccuracy: true, // More accurate location
                timeout: 15000, // 15 seconds timeout
                maximumAge: 60000 // Cache location for 1 minute
            };

            // This will trigger the browser's permission dialog
            navigator.geolocation.getCurrentPosition(
                // Success callback - user allowed location access
                async function(position) {
                        // Restore button
                        trackBtn.innerHTML = originalText;
                        trackBtn.disabled = false;

                        const userLat = position.coords.latitude;
                        const userLng = position.coords.longitude;

                        // Show success message
                        Swal.fire({
                            title: 'Location Found!',
                            text: 'Successfully retrieved your location. Calculating route...',
                            icon: 'success',
                            confirmButtonColor: '#f39200',
                            background: '#1f2937',
                            color: 'white',
                            timer: 2000
                        });

                        // Process the location
                        processUserLocation(userLat, userLng);
                    },
                    // Error callback - user denied or error occurred
                    function(error) {
                        // Restore button
                        trackBtn.innerHTML = originalText;
                        trackBtn.disabled = false;

                        let errorMessage = '';
                        let sweetAlertIcon = 'error';

                        switch (error.code) {
                            case error.PERMISSION_DENIED:
                                errorMessage = 'Location access was denied. Please allow location permissions in your browser to use this feature.';
                                sweetAlertIcon = 'warning';
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMessage = 'Your location is unavailable. Please check your device location settings.';
                                break;
                            case error.TIMEOUT:
                                errorMessage = 'Location request timed out. Please try again.';
                                break;
                            default:
                                errorMessage = 'An unknown error occurred while getting your location.';
                        }

                        Swal.fire({
                            title: 'Location Access Failed',
                            text: errorMessage,
                            icon: sweetAlertIcon,
                            confirmButtonColor: '#f39200',
                            background: '#1f2937',
                            color: 'white'
                        });

                        document.getElementById("distance-info").innerHTML =
                            `<span class='text-danger'>${errorMessage}</span>`;
                    },
                    geoOptions
            );
        }

        async function processUserLocation(userLat, userLng) {
            // Clear previous user markers and routes
            map.eachLayer((layer) => {
                if (layer instanceof L.Marker && layer !== restaurantMarker) {
                    map.removeLayer(layer);
                }
                if (layer instanceof L.GeoJSON) {
                    map.removeLayer(layer);
                }
            });

            // Add user marker
            const userIcon = L.icon({
                iconUrl: 'img/yourehere.png',
                iconSize: [25, 25],
                iconAnchor: [12, 25],
                popupAnchor: [0, -25]
            });

            const userMarker = L.marker([userLat, userLng], {
                    icon: userIcon
                }).addTo(map)
                .bindPopup("<strong>Your Current Location</strong>")
                .openPopup();

            // Calculate route
            try {
                const apiKey = '5b3ce3597851110001cf62483f53f7d03fdc4630afd6fa72e20fc7d5';
                const response = await axios.post(
                    'https://api.openrouteservice.org/v2/directions/driving-car/geojson', {
                        coordinates: [
                            [userLng, userLat],
                            [restoLng, restoLat]
                        ]
                    }, {
                        headers: {
                            'Authorization': apiKey,
                            'Content-Type': 'application/json'
                        }
                    }
                );

                // Add route to map
                const route = L.geoJSON(response.data, {
                    style: {
                        color: '#f39200',
                        weight: 5,
                        opacity: 0.8
                    }
                }).addTo(map);

                // Fit map to show both locations
                const group = new L.featureGroup([restaurantMarker, userMarker, route]);
                map.fitBounds(group.getBounds().pad(0.1));

                // Display distance info
                const distance = response.data.features[0].properties.summary.distance / 1000;
                const duration = Math.round(response.data.features[0].properties.summary.duration / 60);

                document.getElementById("distance-info").innerHTML =
                    `<span class="text-primary font-semibold">📍 Distance: ${distance.toFixed(2)} km</span><br>
             <span class="text-muted">⏱️ Travel time: ${duration} minutes</span>`;

            } catch (error) {
                console.error('Routing error:', error);
                document.getElementById("distance-info").innerHTML =
                    "<span class='text-danger'>Could not calculate route. Showing your location only.</span>";

                // Still show user location even if routing fails
                const group = new L.featureGroup([restaurantMarker, userMarker]);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }

        // Enhanced Reservation Form Functionality
        document.addEventListener("DOMContentLoaded", function() {
            // Initialize EmailJS with your public key
            emailjs.init("HwuV-Ax1IRwrdF-hJ");

            const form = document.getElementById("reservationForm");
            const submitBtn = document.getElementById("submit-btn");
            const loadingState = document.getElementById("loading-state");
            const formStatus = document.getElementById("form-status");

            // Error elements
            const errorElements = {
                full_name: document.getElementById("full_name-error"),
                email: document.getElementById("email-error"),
                contact: document.getElementById("contact-error"),
                reservation_date: document.getElementById("reservation_date-error"),
                reservation_time: document.getElementById("reservation_time-error"),
                number_of_guests: document.getElementById("number_of_guests-error"),
                occasion_type: document.getElementById("occasion_type-error"),
                captcha: document.getElementById("captcha-error")
            };

            // Show/hide other occasion field based on selection
            const occasionTypeSelect = document.getElementById("occasion_type");
            const otherOccasionContainer = document.getElementById("other_occasion_container");

            if (occasionTypeSelect && otherOccasionContainer) {
                occasionTypeSelect.addEventListener("change", function() {
                    if (this.value === "other") {
                        otherOccasionContainer.classList.remove("hidden");
                    } else {
                        otherOccasionContainer.classList.add("hidden");
                    }
                });
            }

            // Form validation function
            function validateForm() {
                let isValid = true;

                // Reset all error messages
                Object.values(errorElements).forEach(error => {
                    if (error) error.classList.add('hidden');
                });

                // Full Name validation
                const fullName = document.getElementById("full_name").value.trim();
                if (!fullName) {
                    errorElements.full_name.textContent = "Please enter your full name";
                    errorElements.full_name.classList.remove('hidden');
                    isValid = false;
                }

                // Email validation
                const email = document.getElementById("email").value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!email) {
                    errorElements.email.textContent = "Please enter your email address";
                    errorElements.email.classList.remove('hidden');
                    isValid = false;
                } else if (!emailRegex.test(email)) {
                    errorElements.email.textContent = "Please enter a valid email address";
                    errorElements.email.classList.remove('hidden');
                    isValid = false;
                }

                // Contact validation
                const contact = document.getElementById("contact").value.trim();
                const contactRegex = /^[0-9]{10}$/;
                if (!contact) {
                    errorElements.contact.textContent = "Please enter your contact number";
                    errorElements.contact.classList.remove('hidden');
                    isValid = false;
                } else if (!contactRegex.test(contact)) {
                    errorElements.contact.textContent = "Please enter a valid 10-digit phone number";
                    errorElements.contact.classList.remove('hidden');
                    isValid = false;
                }

                // Reservation Date validation
                const reservationDate = document.getElementById("reservation_date").value;
                if (!reservationDate) {
                    errorElements.reservation_date.textContent = "Please select a reservation date";
                    errorElements.reservation_date.classList.remove('hidden');
                    isValid = false;
                } else {
                    const selectedDate = new Date(reservationDate);
                    const now = new Date();
                    now.setHours(0, 0, 0, 0); // Reset time to compare dates only
                    if (selectedDate < now) {
                        errorElements.reservation_date.textContent = "Please select a future date";
                        errorElements.reservation_date.classList.remove('hidden');
                        isValid = false;
                    }
                }

                // Reservation Time validation
                const reservationTime = document.getElementById("reservation_time").value;
                if (!reservationTime) {
                    errorElements.reservation_time.textContent = "Please select a reservation time";
                    errorElements.reservation_time.classList.remove('hidden');
                    isValid = false;
                }

                // Number of Guests validation
                const numberOfGuests = document.getElementById("number_of_guests").value;
                if (!numberOfGuests) {
                    errorElements.number_of_guests.textContent = "Please select number of guests";
                    errorElements.number_of_guests.classList.remove('hidden');
                    isValid = false;
                }

                // Occasion Type validation
                const occasionType = document.getElementById("occasion_type").value;
                if (!occasionType) {
                    errorElements.occasion_type.textContent = "Please select an occasion type";
                    errorElements.occasion_type.classList.remove('hidden');
                    isValid = false;
                }

                // CAPTCHA validation
                const recaptchaResponse = grecaptcha.getResponse();
                if (!recaptchaResponse) {
                    errorElements.captcha.classList.remove('hidden');
                    isValid = false;
                }

                return isValid;
            }

           // Replace the form submission handler in your index.php
if (form) {
    form.addEventListener("submit", function(e) {
        e.preventDefault();

        // Validate form
        if (!validateForm()) {
            return;
        }

        // Show loading state
        submitBtn.classList.add('hidden');
        loadingState.classList.remove('hidden');
        formStatus.classList.add('hidden');

        // Format contact numbers for hidden fields
        const rawContact = document.getElementById("contact").value.trim();
        document.getElementById("full_contact").value = "+63" + rawContact;

        const alternateContact = document.getElementById("alternate_contact").value.trim();
        if (alternateContact) {
            document.getElementById("full_alternate_contact").value = "+63" + alternateContact;
        }

        // Create FormData for database
        const formData = new FormData(this);

        // 1. First save to database
        fetch('process_reservation.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(dbResult => {
            if (!dbResult.success) {
                console.warn('Database save warning:', dbResult.message);
            }
            
            // 2. Then send email via EmailJS (your existing code)
            return emailjs.sendForm("service_6mqgjf9", "template_ln5two5", this);
        })
        .then(function(emailResponse) {
            console.log("SUCCESS!", emailResponse.status, emailResponse.text);

            // Show success message
            formStatus.innerHTML = `
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <strong class="font-bold">Reservation Confirmed!</strong>
                    </div>
                    <p class="mt-1">Your table has been successfully reserved. We'll send a confirmation email shortly.</p>
                </div>
            `;
            formStatus.classList.remove('hidden');

            // Reset form
            form.reset();
            grecaptcha.reset();
            otherOccasionContainer.classList.add('hidden');

            // Reset UI state
            setTimeout(() => {
                submitBtn.classList.remove('hidden');
                loadingState.classList.add('hidden');
                formStatus.classList.add('hidden');
            }, 8000);

        })
        .catch(function(error) {
            console.log("FAILED...", error);

            // Show error message
            formStatus.innerHTML = `
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                        <strong class="font-bold">Reservation Submitted!</strong>
                    </div>
                    <p class="mt-1">Your reservation was saved but there was an issue with email confirmation. We'll contact you directly.</p>
                </div>
            `;
            formStatus.classList.remove('hidden');

            // Still reset the form but show different message
            form.reset();
            grecaptcha.reset();
            otherOccasionContainer.classList.add('hidden');

            // Reset UI state
            submitBtn.classList.remove('hidden');
            loadingState.classList.add('hidden');
        });
    });
}

            // Real-time validation for better UX
            const inputs = form.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });

                // Clear error on focus
                input.addEventListener('focus', function() {
                    const fieldName = this.name || this.id;
                    if (errorElements[fieldName]) {
                        errorElements[fieldName].classList.add('hidden');
                    }
                });
            });

            function validateField(field) {
                const fieldName = field.name || field.id;
                const value = field.value.trim();

                // Skip validation for optional fields
                const optionalFields = ['alternate_contact', 'other_occasion', 'special_requests', 'celebration_details', 'referral_source'];
                if (optionalFields.includes(fieldName)) return;

                // Clear previous error
                if (errorElements[fieldName]) {
                    errorElements[fieldName].classList.add('hidden');
                }

                // Field-specific validation
                switch (fieldName) {
                    case 'full_name':
                        if (!value) {
                            errorElements.full_name.textContent = "Please enter your full name";
                            errorElements.full_name.classList.remove('hidden');
                        }
                        break;

                    case 'email':
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!value) {
                            errorElements.email.textContent = "Please enter your email address";
                            errorElements.email.classList.remove('hidden');
                        } else if (!emailRegex.test(value)) {
                            errorElements.email.textContent = "Please enter a valid email address";
                            errorElements.email.classList.remove('hidden');
                        }
                        break;

                    case 'contact':
                        const contactRegex = /^[0-9]{10}$/;
                        if (!value) {
                            errorElements.contact.textContent = "Please enter your contact number";
                            errorElements.contact.classList.remove('hidden');
                        } else if (!contactRegex.test(value)) {
                            errorElements.contact.textContent = "Please enter a valid 10-digit phone number";
                            errorElements.contact.classList.remove('hidden');
                        }
                        break;

                    case 'reservation_date':
                        if (!value) {
                            errorElements.reservation_date.textContent = "Please select a reservation date";
                            errorElements.reservation_date.classList.remove('hidden');
                        } else {
                            const selectedDate = new Date(value);
                            const now = new Date();
                            now.setHours(0, 0, 0, 0); // Reset time to compare dates only
                            if (selectedDate < now) {
                                errorElements.reservation_date.textContent = "Please select a future date";
                                errorElements.reservation_date.classList.remove('hidden');
                            }
                        }
                        break;

                    case 'reservation_time':
                        if (!value) {
                            errorElements.reservation_time.textContent = "Please select a reservation time";
                            errorElements.reservation_time.classList.remove('hidden');
                        }
                        break;

                    case 'number_of_guests':
                        if (!value) {
                            errorElements.number_of_guests.textContent = "Please select number of guests";
                            errorElements.number_of_guests.classList.remove('hidden');
                        }
                        break;

                    case 'occasion_type':
                        if (!value) {
                            errorElements.occasion_type.textContent = "Please select an occasion type";
                            errorElements.occasion_type.classList.remove('hidden');
                        }
                        break;
                }
            }

            // Add hidden fields for full contact numbers
            const hiddenContactField = document.createElement('input');
            hiddenContactField.type = 'hidden';
            hiddenContactField.id = 'full_contact';
            hiddenContactField.name = 'full_contact';
            form.appendChild(hiddenContactField);

            const hiddenAlternateContactField = document.createElement('input');
            hiddenAlternateContactField.type = 'hidden';
            hiddenAlternateContactField.id = 'full_alternate_contact';
            hiddenAlternateContactField.name = 'full_alternate_contact';
            form.appendChild(hiddenAlternateContactField);

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('reservation_date').setAttribute('min', today);
        });

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        function switchTab(tab) {
            // Hide all menu contents
            document.querySelectorAll('.menu-content').forEach(content => {
                content.classList.add('hidden');
            });

            // Remove active class from all tabs
            document.querySelectorAll('[id^="tab-"]').forEach(button => {
                button.classList.remove('gradient-primary', 'text-white');
                button.classList.add('text-secondary-600');
            });

            // Show selected menu content
            document.getElementById('menu-' + tab).classList.remove('hidden');

            // Add active class to selected tab
            const activeTab = document.getElementById('tab-' + tab);
            activeTab.classList.add('gradient-primary', 'text-white');
            activeTab.classList.remove('text-secondary-600');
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
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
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
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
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



        // Mission/Vision toggle functionality
        document.getElementById('mission-btn').addEventListener('click', function() {
            document.getElementById('mission-content').classList.remove('hidden');
            document.getElementById('vision-content').classList.add('hidden');
            document.getElementById('mission-btn').classList.add('gradient-primary', 'text-white');
            document.getElementById('mission-btn').classList.remove('text-secondary-600');
            document.getElementById('vision-btn').classList.remove('gradient-primary', 'text-white');
            document.getElementById('vision-btn').classList.add('text-secondary-600');
        });

        document.getElementById('vision-btn').addEventListener('click', function() {
            document.getElementById('vision-content').classList.remove('hidden');
            document.getElementById('mission-content').classList.add('hidden');
            document.getElementById('vision-btn').classList.add('gradient-primary', 'text-white');
            document.getElementById('vision-btn').classList.remove('text-secondary-600');
            document.getElementById('mission-btn').classList.remove('gradient-primary', 'text-white');
            document.getElementById('mission-btn').classList.add('text-secondary-600');
        });


        function showItemDetails(name, description, image, price) {
            document.getElementById('detailItemName').textContent = name;
            document.getElementById('detailItemDescription').textContent = description;
            document.getElementById('detailItemImage').src = image;
            document.getElementById('detailItemPrice').textContent = '₱' + price;
            document.getElementById('itemDetailsModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeItemDetailsModal() {
            document.getElementById('itemDetailsModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }







        // Gallery Data
        const galleryImages = <?php echo json_encode($galleryImages); ?>;
        let currentCarouselIndex = 0;
        let currentGalleryIndex = 0;
        const imagesPerPage = 4;
        const totalSlides = Math.ceil(galleryImages.length / imagesPerPage);

        // Carousel Functionality
        function initCarousel() {
            const track = document.getElementById('carouselTrack');
            const dots = document.querySelectorAll('.carousel-dot');
            const prevBtn = document.querySelector('.carousel-prev');
            const nextBtn = document.querySelector('.carousel-next');

            function updateCarousel() {
                track.style.transform = `translateX(-${currentCarouselIndex * 100}%)`;

                // Update dots
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentCarouselIndex);
                    dot.classList.toggle('bg-primary-500', index === currentCarouselIndex);
                    dot.classList.toggle('w-4', index === currentCarouselIndex);
                    dot.classList.toggle('bg-primary-300', index !== currentCarouselIndex);
                    dot.classList.toggle('w-2', index !== currentCarouselIndex);
                });
            }

            prevBtn.addEventListener('click', () => {
                currentCarouselIndex = (currentCarouselIndex - 1 + totalSlides) % totalSlides;
                updateCarousel();
            });

            nextBtn.addEventListener('click', () => {
                currentCarouselIndex = (currentCarouselIndex + 1) % totalSlides;
                updateCarousel();
            });

            // Dot navigation
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentCarouselIndex = index;
                    updateCarousel();
                });
            });

            // Touch/swipe support
            let startX = 0;
            track.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
            });

            track.addEventListener('touchend', (e) => {
                const endX = e.changedTouches[0].clientX;
                const diff = startX - endX;

                if (Math.abs(diff) > 50) {
                    if (diff > 0) {
                        currentCarouselIndex = (currentCarouselIndex + 1) % totalSlides;
                    } else {
                        currentCarouselIndex = (currentCarouselIndex - 1 + totalSlides) % totalSlides;
                    }
                    updateCarousel();
                }
            });
        }

        // Gallery Panel Functions
        function openGalleryPanel() {
            document.getElementById('galleryPanel').classList.remove('translate-x-full');
            document.body.style.overflow = 'hidden';
            showGalleryImage(0);
        }

        function closeGalleryPanel() {
            document.getElementById('galleryPanel').classList.add('translate-x-full');
            document.body.style.overflow = 'auto';
        }

        function showGalleryImage(index) {
            currentGalleryIndex = index;
            const image = galleryImages[index];

            document.getElementById('galleryMainImage').src = image.src;
            document.getElementById('galleryImageTitle').textContent = image.alt;
            document.getElementById('galleryImageCategory').textContent = image.category;
            document.getElementById('galleryImageCounter').textContent = `${index + 1} of ${galleryImages.length}`;

            // Update active thumbnail
            document.querySelectorAll('.gallery-thumbnail').forEach((thumb, i) => {
                thumb.classList.toggle('active', i === index);
            });
        }

        function prevGalleryImage() {
            currentGalleryIndex = (currentGalleryIndex - 1 + galleryImages.length) % galleryImages.length;
            showGalleryImage(currentGalleryIndex);
        }

        function nextGalleryImage() {
            currentGalleryIndex = (currentGalleryIndex + 1) % galleryImages.length;
            showGalleryImage(currentGalleryIndex);
        }

        // Modal Functions
        function openGalleryModal(index) {
            currentGalleryIndex = index;
            const image = galleryImages[index];

            document.getElementById('modalImage').src = image.src;
            document.getElementById('modalImageTitle').textContent = image.alt;
            document.getElementById('modalImageCategory').textContent = image.category;
            document.getElementById('galleryModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeGalleryModal() {
            document.getElementById('galleryModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function prevModalImage() {
            currentGalleryIndex = (currentGalleryIndex - 1 + galleryImages.length) % galleryImages.length;
            openGalleryModal(currentGalleryIndex);
        }

        function nextModalImage() {
            currentGalleryIndex = (currentGalleryIndex + 1) % galleryImages.length;
            openGalleryModal(currentGalleryIndex);
        }

        function openGalleryPanelFromModal() {
            closeGalleryModal();
            setTimeout(openGalleryPanel, 300);
        }

        // Search and Filter
        function initGalleryFilters() {
            const searchInput = document.getElementById('gallerySearch');
            const filterSelect = document.getElementById('galleryFilter');

            function filterThumbnails() {
                const searchTerm = searchInput.value.toLowerCase();
                const filterValue = filterSelect.value;

                document.querySelectorAll('.gallery-thumbnail').forEach(thumb => {
                    const alt = thumb.querySelector('p').textContent.toLowerCase();
                    const category = thumb.dataset.category;
                    const matchesSearch = alt.includes(searchTerm);
                    const matchesFilter = filterValue === 'all' || category === filterValue;

                    thumb.style.display = matchesSearch && matchesFilter ? 'block' : 'none';
                });
            }

            searchInput.addEventListener('input', filterThumbnails);
            filterSelect.addEventListener('change', filterThumbnails);
        }

        // Utility Functions
        function downloadImage() {
            const imageSrc = galleryImages[currentGalleryIndex].src;
            const link = document.createElement('a');
            link.href = imageSrc;
            link.download = `senoras-gallery-${currentGalleryIndex + 1}.jpg`;
            link.click();
        }

        function shareImage() {
            if (navigator.share) {
                navigator.share({
                    title: galleryImages[currentGalleryIndex].alt,
                    text: 'Check out this delicious dish from Señora\'s Restaurant!',
                    url: window.location.href,
                });
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(window.location.href).then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Link Copied!',
                        text: 'Gallery link copied to clipboard',
                        confirmButtonColor: '#f39200'
                    });
                });
            }
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initCarousel();
            initGalleryFilters();

            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (document.getElementById('galleryPanel').classList.contains('translate-x-full')) return;

                if (e.key === 'ArrowLeft') prevGalleryImage();
                if (e.key === 'ArrowRight') nextGalleryImage();
                if (e.key === 'Escape') closeGalleryPanel();
            });
        });

        // Function to add new images dynamically
        function addGalleryImage(src, alt, category = 'Uncategorized') {
            const newImage = {
                src,
                alt,
                category
            };
            galleryImages.push(newImage);

            // You would need to update the UI here
            // This is a simplified version - in practice, you'd want to re-render the carousel and thumbnails
            console.log('New image added:', newImage);

            // Example: Refresh the gallery (you might want to implement this differently)
            // refreshGallery();
        }







        // Enhanced Maps Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const restoLat = 15.3542473;
            const restoLng = 121.0675856;

            // Tile Layers
            const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Tiles © Esri — Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye',
                maxZoom: 19
            });

            const street = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            });

            const hybrid = L.layerGroup([
                satellite,
                L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                    attribution: 'Labels © Esri',
                    maxZoom: 19
                })
            ]);

            const topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                attribution: 'Map data: &copy; OpenStreetMap contributors, SRTM | Map style: &copy; OpenTopoMap',
                maxZoom: 17
            });

            const dark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; OpenStreetMap contributors & CartoDB',
                maxZoom: 19
            });

            const light = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; OpenStreetMap contributors & CartoDB',
                maxZoom: 19
            });

            // Check if map container exists and is not already initialized
            const mapContainer = document.getElementById('map');
            if (!mapContainer) {
                console.error('Map container not found');
                return;
            }

            // Check if map is already initialized
            if (mapContainer._leaflet_id) {
                console.log('Map already initialized, skipping re-initialization');
                return;
            }

            // Initialize Map
            const map = L.map('map', {
                center: [restoLat, restoLng],
                zoom: 15,
                zoomControl: false, // We'll add custom controls
                layers: [street]
            });

            // Show loading indicator
            document.getElementById('map-loading').classList.remove('hidden');

            // Wait for map to load
            map.whenReady(function() {
                document.getElementById('map-loading').classList.add('hidden');
            });

            // Add Layer Control
            const baseMaps = {
                "Street": street,
                "Satellite": satellite,
                "Topographic": topo,
                "Hybrid": hybrid,
                "Dark": dark,
                "Light": light
            };
            L.control.layers(baseMaps).addTo(map);

            // Restaurant Marker
            const restaurantIcon = L.divIcon({
                html: `<div class="relative">
                  <div class="w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center border-2 border-primary-500">
                      <i class="fas fa-utensils text-primary-600"></i>
                  </div>
                  <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-3 h-3 bg-white rotate-45 border-r border-b border-primary-500"></div>
               </div>`,
                className: 'custom-restaurant-marker',
                iconSize: [40, 40],
                iconAnchor: [20, 40],
                popupAnchor: [0, -40]
            });

            const restaurantMarker = L.marker([restoLat, restoLng], {
                    icon: restaurantIcon
                }).addTo(map)
                .bindPopup(`
            <div class="p-2 max-w-xs">
                <div class="flex items-center space-x-2 mb-2">
                    <div class="w-8 h-8 gradient-primary rounded-full flex items-center justify-center">
                        <i class="fas fa-utensils text-white text-sm"></i>
                    </div>
                    <h4 class="font-bold text-secondary-900">Señora's Restaurant</h4>
                </div>
                <p class="text-secondary-700 text-sm mb-2">9338+PX9, Gapan, General Tinio, Nueva Ecija</p>
                <div class="flex space-x-2">
                    <button onclick="window.open('https://maps.app.goo.gl/FX5oVy3sKgb6vJ6V8', '_blank')" class="flex-1 bg-primary-500 hover:bg-primary-600 text-white text-xs py-1 px-2 rounded transition-colors">
                        Directions
                    </button>
                    <button onclick="copyToClipboard('9338+PX9, Gapan, General Tinio, Nueva Ecija')" class="flex-1 border border-primary-500 text-primary-500 hover:bg-primary-500 hover:text-white text-xs py-1 px-2 rounded transition-colors">
                        Copy Address
                    </button>
                </div>
            </div>
        `).openPopup();

            // Custom zoom controls - FIXED
            document.getElementById('zoom-in').addEventListener('click', function() {
                map.zoomIn();
            });

            document.getElementById('zoom-out').addEventListener('click', function() {
                map.zoomOut();
            });

            document.getElementById('reset-view').addEventListener('click', function() {
                map.setView([restoLat, restoLng], 15);
            });

            // Map type toggles
            document.getElementById('map-street').addEventListener('click', function() {
                map.removeLayer(satellite);
                map.addLayer(street);
                updateMapButtonStates('street');
            });

            document.getElementById('map-satellite').addEventListener('click', function() {
                map.removeLayer(street);
                map.addLayer(satellite);
                updateMapButtonStates('satellite');
            });

            function updateMapButtonStates(activeType) {
                const buttons = ['map-street', 'map-satellite'];
                buttons.forEach(buttonId => {
                    const button = document.getElementById(buttonId);
                    if (buttonId === `map-${activeType}`) {
                        button.classList.add('gradient-primary', 'text-white');
                        button.classList.remove('text-secondary-600');
                    } else {
                        button.classList.remove('gradient-primary', 'text-white');
                        button.classList.add('text-secondary-600');
                    }
                });
            }

            // Enhanced user location tracking
            document.getElementById('track-btn').addEventListener('click', function() {
                trackUserLocation();
            });

            // FIXED Location Tracking Function
            function trackUserLocation() {
                // Show initial confirmation
                Swal.fire({
                    title: 'Find Your Location?',
                    text: 'We need to access your location to show directions to Señora\'s Restaurant. The browser will ask for your permission.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Continue',
                    cancelButtonText: 'Cancel',
                    background: '#1f2937',
                    color: 'white',
                    confirmButtonColor: '#f39200'
                }).then((result) => {
                    if (result.isConfirmed) {
                        startLocationTracking();
                    }
                });
            }

            function startLocationTracking() {
                // Check if geolocation is supported
                if (!navigator.geolocation) {
                    Swal.fire({
                        title: 'Not Supported',
                        text: 'Geolocation is not supported by your browser.',
                        icon: 'error',
                        confirmButtonColor: '#f39200'
                    });
                    return;
                }

                // Show loading state
                const trackBtn = document.getElementById('track-btn');
                const originalText = trackBtn.innerHTML;
                trackBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Requesting Location...';
                trackBtn.disabled = true;

                // Request location with proper options
                const geoOptions = {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 60000
                };

                navigator.geolocation.getCurrentPosition(
                    // Success callback
                    async function(position) {
                            // Restore button
                            trackBtn.innerHTML = originalText;
                            trackBtn.disabled = false;

                            const userLat = position.coords.latitude;
                            const userLng = position.coords.longitude;

                            // Show success message
                            Swal.fire({
                                title: 'Location Found!',
                                text: 'Successfully retrieved your location. Calculating route...',
                                icon: 'success',
                                confirmButtonColor: '#f39200',
                                background: '#1f2937',
                                color: 'white',
                                timer: 2000
                            });

                            // Process the location
                            processUserLocation(userLat, userLng);
                        },
                        // Error callback
                        function(error) {
                            // Restore button
                            trackBtn.innerHTML = originalText;
                            trackBtn.disabled = false;

                            let errorMessage = '';
                            let sweetAlertIcon = 'error';

                            switch (error.code) {
                                case error.PERMISSION_DENIED:
                                    errorMessage = 'Location access was denied. Please allow location permissions in your browser to use this feature.';
                                    sweetAlertIcon = 'warning';
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    errorMessage = 'Your location is unavailable. Please check your device location settings.';
                                    break;
                                case error.TIMEOUT:
                                    errorMessage = 'Location request timed out. Please try again.';
                                    break;
                                default:
                                    errorMessage = 'An unknown error occurred while getting your location.';
                            }

                            Swal.fire({
                                title: 'Location Access Failed',
                                text: errorMessage,
                                icon: sweetAlertIcon,
                                confirmButtonColor: '#f39200',
                                background: '#1f2937',
                                color: 'white'
                            });
                        },
                        geoOptions
                );
            }

            async function processUserLocation(userLat, userLng) {
                // Clear previous user markers and routes
                map.eachLayer((layer) => {
                    if (layer instanceof L.Marker && layer !== restaurantMarker) {
                        map.removeLayer(layer);
                    }
                    if (layer instanceof L.GeoJSON) {
                        map.removeLayer(layer);
                    }
                });

                // Add user marker
                const userIcon = L.divIcon({
                    html: `<div class="relative">
                      <div class="w-8 h-8 bg-blue-500 rounded-full shadow-lg flex items-center justify-center border-2 border-white">
                          <i class="fas fa-user text-white text-xs"></i>
                      </div>
                      <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-2 h-2 bg-blue-500 rotate-45"></div>
                   </div>`,
                    className: 'custom-user-marker',
                    iconSize: [32, 32],
                    iconAnchor: [16, 32],
                    popupAnchor: [0, -32]
                });

                const userMarker = L.marker([userLat, userLng], {
                        icon: userIcon
                    }).addTo(map)
                    .bindPopup("<strong>Your Current Location</strong>")
                    .openPopup();

                // Calculate route
                try {
                    const apiKey = '5b3ce3597851110001cf62483f53f7d03fdc4630afd6fa72e20fc7d5';
                    const response = await axios.post(
                        'https://api.openrouteservice.org/v2/directions/driving-car/geojson', {
                            coordinates: [
                                [userLng, userLat],
                                [restoLng, restoLat]
                            ]
                        }, {
                            headers: {
                                'Authorization': apiKey,
                                'Content-Type': 'application/json'
                            }
                        }
                    );

                    // Add route to map
                    const route = L.geoJSON(response.data, {
                        style: {
                            color: '#f39200',
                            weight: 5,
                            opacity: 0.8
                        }
                    }).addTo(map);

                    // Fit map to show both locations
                    const group = new L.featureGroup([restaurantMarker, userMarker, route]);
                    map.fitBounds(group.getBounds().pad(0.1));

                    // Display distance info
                    const distance = response.data.features[0].properties.summary.distance / 1000;
                    const duration = Math.round(response.data.features[0].properties.summary.duration / 60);

                    document.getElementById("distance-info").innerHTML = `
                <span class="text-primary font-semibold">📍 Distance: ${distance.toFixed(2)} km</span><br>
                <span class="text-muted">⏱️ Travel time: ${duration} minutes</span>
            `;
                    document.getElementById("distance-info").classList.remove('hidden');

                } catch (error) {
                    console.error('Routing error:', error);
                    document.getElementById("distance-info").innerHTML = `
                <span class='text-red-500'>Could not calculate route. Showing your location only.</span>
            `;
                    document.getElementById("distance-info").classList.remove('hidden');

                    // Still show user location even if routing fails
                    const group = new L.featureGroup([restaurantMarker, userMarker]);
                    map.fitBounds(group.getBounds().pad(0.1));
                }
            }
        });

        // Global utility functions
        function copyToClipboard(text) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Copied!',
                        text: 'Address copied to clipboard',
                        confirmButtonColor: '#f39200',
                        timer: 1500
                    });
                }).catch(() => {
                    // Fallback for older browsers
                    fallbackCopyToClipboard(text);
                });
            } else {
                // Fallback for older browsers
                fallbackCopyToClipboard(text);
            }
        }

        function fallbackCopyToClipboard(text) {
            const textArea = document.createElement("textarea");
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'Address copied to clipboard',
                    confirmButtonColor: '#f39200',
                    timer: 1500
                });
            } catch (err) {
                console.error('Fallback: Oops, unable to copy', err);
            }
            document.body.removeChild(textArea);
        }

        function shareLocation() {
            if (navigator.share) {
                navigator.share({
                    title: 'Señora\'s Restaurant',
                    text: 'Check out Señora\'s Restaurant at this location!',
                    url: 'https://maps.app.goo.gl/FX5oVy3sKgb6vJ6V8',
                });
            } else {
                copyToClipboard('https://maps.app.goo.gl/FX5oVy3sKgb6vJ6V8');
            }
        }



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