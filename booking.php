<?php

session_start();

include 'Senoras/db.php'; 


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Table - Señora's Restaurant</title>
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

        /* Enhanced Form Styles - LARGER INPUTS */
        .form-input {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            color: #334155;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 18px;
            min-height: 70px;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #f39200;
            box-shadow: 0 0 0 4px rgba(243, 146, 0, 0.15);
            transform: scale(1.02);
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #475569;
            margin-bottom: 1rem;
            font-size: 1.125rem;
        }
        
        .form-select {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            color: #334155;
            transition: all 0.3s ease;
            width: 100%;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23f39200'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1.5rem center;
            background-size: 1.5em;
            font-size: 18px;
            min-height: 70px;
        }
        
        .form-select:focus {
            outline: none;
            border-color: #f39200;
            box-shadow: 0 0 0 4px rgba(243, 146, 0, 0.15);
            transform: scale(1.02);
        }
        
        .form-textarea {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            color: #334155;
            transition: all 0.3s ease;
            width: 100%;
            resize: vertical;
            min-height: 140px;
            font-size: 18px;
        }
        
        .form-textarea:focus {
            outline: none;
            border-color: #f39200;
            box-shadow: 0 0 0 4px rgba(243, 146, 0, 0.15);
            transform: scale(1.02);
        }

        /* Enhanced Buttons */
        .btn-primary {
            background: #f39200;
            color: white;
            padding: 1.25rem 2.5rem;
            border-radius: 9999px;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            font-size: 1.125rem;
            min-height: 70px;
        }
        
        .btn-primary:hover {
            background: #fb923c;
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 15px 30px rgba(243, 146, 0, 0.4);
        }
        
        .btn-secondary {
            background: transparent;
            color: #f39200;
            padding: 1.25rem 2.5rem;
            border-radius: 9999px;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #f39200;
            cursor: pointer;
            font-size: 1.125rem;
            min-height: 70px;
        }
        
        .btn-secondary:hover {
            background: #f39200;
            color: white;
            transform: translateY(-4px) scale(1.05);
        }

        /* Enhanced Form Grid */
        .form-grid {
            display: grid;
            gap: 2rem;
        }
        
        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* Enhanced Contact Input */
        .contact-input-container {
            display: flex;
            width: 100%;
        }
        
        .contact-prefix {
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            background: #e2e8f0;
            border: 2px solid #cbd5e1;
            border-right: none;
            border-radius: 16px 0 0 16px;
            color: #475569;
            font-weight: 600;
            font-size: 1.125rem;
        }
        
        .contact-input {
            border-radius: 0 16px 16px 0;
            flex: 1;
        }

        /* Enhanced Step Indicators */
        .booking-steps {
            display: flex;
            justify-content: center;
            margin-bottom: 3rem;
            padding: 0 1rem;
        }
        
        .step {
            display: flex;
            align-items: center;
            position: relative;
            flex: 1;
            justify-content: center;
            max-width: 250px;
        }
        
        .step-number {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            z-index: 2;
            background: #e2e8f0;
            color: #64748b;
            transition: all 0.3s ease;
            flex-shrink: 0;
            font-size: 1.5rem;
        }
        
        .step.active .step-number {
            background: #f39200;
            color: white;
            transform: scale(1.1);
        }
        
        .step.completed .step-number {
            background: #10b981;
            color: white;
            transform: scale(1.1);
        }
        
        .step-label {
            margin-left: 1rem;
            color: #64748b;
            font-weight: 600;
            transition: all 0.3s ease;
            white-space: nowrap;
            font-size: 1.125rem;
        }
        
        .step.active .step-label {
            color: #f39200;
        }
        
        .step.completed .step-label {
            color: #10b981;
        }
        
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 30px;
            left: 60px;
            right: 0;
            height: 3px;
            background: #e2e8f0;
            z-index: 1;
        }
        
        .step.active:not(:last-child)::after {
            background: #f39200;
        }
        
        .step.completed:not(:last-child)::after {
            background: #10b981;
        }

        /* Enhanced Step Content */
        .step-content {
            transition: all 0.3s ease;
        }
        
        .step-content.active {
            display: block;
        }
        
        .step-content.hidden {
            display: none;
        }

        /* Enhanced Confirmation Step */
        .confirmation-details {
            background: #f8fafc;
            border-radius: 24px;
            padding: 2.5rem;
            margin: 2rem 0;
            border: 2px solid #e2e8f0;
        }
        
        .confirmation-row {
            display: flex;
            justify-content: space-between;
            padding: 1.25rem 0;
            border-bottom: 2px solid #e2e8f0;
            font-size: 1.125rem;
        }
        
        .confirmation-row:last-child {
            border-bottom: none;
        }

        /* Enhanced Reservation Card */
        .reservation-card {
            background: white;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(243, 146, 0, 0.15);
            border: 2px solid rgba(243, 146, 0, 0.1);
            transition: all 0.4s ease;
        }
        
        .reservation-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 35px 70px rgba(243, 146, 0, 0.2);
        }

        /* Mobile-specific improvements */
        @media (max-width: 768px) {
            .form-input, .form-select, .form-textarea {
                padding: 1.5rem;
                font-size: 18px;
                min-height: 70px;
            }
            
            .form-label {
                font-size: 1.25rem;
                margin-bottom: 1.25rem;
            }
            
            .btn-primary, .btn-secondary {
                padding: 1.5rem 2rem;
                font-size: 1.25rem;
                width: 100%;
                min-height: 80px;
            }
            
            .step {
                max-width: 120px;
            }
            
            .step-number {
                width: 70px;
                height: 70px;
                font-size: 1.75rem;
            }
            
            .step:not(:last-child)::after {
                top: 35px;
                left: 70px;
                right: -10px;
            }
            
            .step-label {
                display: none;
            }
            
            .confirmation-details {
                padding: 2rem;
                margin: 2.5rem 0;
            }
            
            .confirmation-row {
                padding: 1.5rem 0;
                flex-direction: column;
                align-items: flex-start;
                font-size: 1.25rem;
            }
            
            .confirmation-row span:first-child {
                margin-bottom: 0.75rem;
                font-weight: 600;
            }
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
        .form-input + i,
        i + .form-input {
            pointer-events: none;
        }

        /* Smooth Transitions */
        .form-input,
        #submit-btn,
        input[type="checkbox"] {
            transition: all 0.2s ease-in-out;
        }

        /* Form Container Shadow */
        .lg\:col-span-3 > div {
            transition: box-shadow 0.3s ease;
        }

        .lg\:col-span-3 > div:hover {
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

        /* Enhanced Back to Top Button */
        .back-to-top {
            transition: all 0.3s ease;
        }
        
        .back-to-top:hover {
            transform: translateY(-5px) scale(1.1);
        }

        /* Mobile-specific improvements */
        @media (max-width: 768px) {
            .mobile-text-xl {
                font-size: 1.25rem;
            }

            .mobile-text-2xl {
                font-size: 1.5rem;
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

            .mobile-p-6 {
                padding: 1.5rem;
            }

            .mobile-py-8 {
                padding-top: 2rem;
                padding-bottom: 2rem;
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

            .mobile-space-y-8 > * + * {
                margin-top: 2rem;
            }

            .mobile-mb-2 {
                margin-bottom: 0.5rem;
            }

            .mobile-mb-4 {
                margin-bottom: 1rem;
            }

            .mobile-mb-6 {
                margin-bottom: 1.5rem;
            }

            .mobile-mb-8 {
                margin-bottom: 2rem;
            }

            .mobile-mt-2 {
                margin-top: 0.5rem;
            }

            .mobile-mt-4 {
                margin-top: 1rem;
            }

            .mobile-mt-6 {
                margin-top: 1.5rem;
            }

            .mobile-mt-8 {
                margin-top: 2rem;
            }

            .mobile-mt-12 {
                margin-top: 3rem;
            }

            .mobile-px-4 {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .mobile-order-1 {
                order: 1;
            }

            .mobile-order-2 {
                order: 2;
            }

            .mobile-mr-4 {
                margin-right: 1rem;
            }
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
                    <a href="menu.php" class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">Menu</a>
                    <a href="booking.php" class="nav-link text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg bg-primary-500/10">Reservation</a>
                    <a href="#reservationFormSection" class="gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-2.5 rounded-full transition-all duration-300 shadow-lg shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105 font-semibold">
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
                <a href="menu.php" class="block text-secondary-700 hover:text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg hover:bg-primary-500/10" onclick="toggleMobileMenu()">Menu</a>
                <a href="booking.php" class="block text-primary-500 transition-all duration-300 py-3 px-4 rounded-lg bg-primary-500/10" onclick="toggleMobileMenu()">Reservation</a>
                <a href="#reservationFormSection" class="block gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-full text-center mt-4 transition-all duration-300 shadow-lg shadow-primary-500/30 font-semibold" onclick="toggleMobileMenu()">Book Table</a>
           <button onclick="openLoginModal()"
                        class="nav-link text-secondary-700 hover:text-primary-500 transition-all duration-300 hover:scale-105 py-2 px-3 rounded-lg hover:bg-primary-500/10">
                        Admin Login
                    </button>
          
          
          
          
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-[70vh] flex items-center pt-20 relative overflow-hidden">
        <!-- Background gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-primary-50 via-white to-primary-100 opacity-60"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center fade-in">
                <div class="inline-flex items-center justify-center mb-6">
                    <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full shadow-lg shadow-primary-500/10 animate-pulse-soft">
                        Premium Reservation
                    </span>
                    <div class="hidden md:block h-0.5 w-12 bg-gradient-to-r from-primary-500 to-transparent ml-4"></div>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 font-display">
                    Reserve Your <span class="text-gradient">Perfect Table</span>
                </h1>
                <p class="text-secondary-700 text-lg max-w-2xl mx-auto">
                    Secure your spot for an unforgettable dining experience at Señora's Restaurant
                </p>
                <div class="mt-8 flex flex-wrap gap-4 justify-center">
                    <a href="#reservationFormSection" class="gradient-primary hover:from-primary-600 hover:to-primary-700 text-white px-8 py-4 rounded-2xl font-semibold transition-all duration-300 shadow-2xl shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105 inline-flex items-center">
                        Book Now
                        <i class="fas fa-arrow-down ml-3"></i>
                    </a>
                    <a href="menu.php" class="bg-white text-primary-600 hover:bg-gray-100 px-8 py-4 rounded-2xl font-semibold transition-all duration-300 shadow-2xl shadow-primary-500/30 hover:shadow-primary-500/50 hover:scale-105 inline-flex items-center">
                        View Menu
                        <i class="fas fa-utensils ml-3"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Reservation Section -->
    <section id="reservationFormSection" class="mobile-py-12 md:py-16 relative overflow-hidden">
        <!-- Background gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-primary-50 via-white to-primary-100 opacity-60"></div>
        
        <div class="max-w-7xl mx-auto mobile-px-4 sm:px-6 lg:px-8 relative z-10">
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
                        <div class="relative rounded-2xl overflow-hidden shadow-xl mb-6 h-96 md:h-[500px] bg-gray-200">
                            <div class="w-full h-full bg-cover bg-center bg-no-repeat" style="background-image: url('img/reservation.jpg')"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                <h3 class="text-xl font-bold mb-2">Perfect Ambiance</h3>
                                <p class="text-sm text-white/90">Experience fine dining in our elegant setting</p>
                            </div>
                        </div>
                        
                        <!-- Additional Info Cards -->
                        <div class="space-y-4">
                            <div class="glass backdrop-blur-sm rounded-xl p-4 border border-primary-200 text-center card-hover">
                                <div class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center mb-2 mx-auto">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <h4 class="font-semibold text-secondary-900 mb-1">Flexible Timing</h4>
                                <p class="text-secondary-700 text-sm">Open 10AM - 10PM Daily</p>
                            </div>
                            <div class="glass backdrop-blur-sm rounded-xl p-4 border border-primary-200 text-center card-hover">
                                <div class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center mb-2 mx-auto">
                                    <i class="fas fa-users text-white"></i>
                                </div>
                                <h4 class="font-semibold text-secondary-900 mb-1">Group Bookings</h4>
                                <p class="text-secondary-700 text-sm">Up to 20 people</p>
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
<!-- FAQ Section -->
<section class="mobile-py-12 md:py-16 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto mobile-px-4 sm:px-6 lg:px-8">
        <div class="text-center mobile-mb-8 md:mb-12 fade-in">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider bg-primary-100 px-4 py-2 rounded-full">Need Help?</span>
            <h2 class="mobile-text-2xl md:text-4xl lg:text-5xl font-bold mt-2 mobile-mb-4 font-display text-secondary-900">
                Frequently Asked <span class="text-gradient">Questions</span>
            </h2>
            <p class="text-secondary-700 max-w-2xl mx-auto text-lg">
                Find quick answers to common questions about reservations, dining, and more
            </p>
        </div>
        
        <div class="grid mobile-grid-1 md:grid-cols-2 mobile-gap-6 md:gap-8 max-w-4xl mx-auto">
            <!-- FAQ Items -->
            <div class="space-y-4">
                <?php
                // Include database connection
                include 'Senoras/db.php';
                
                try {
                    // Fetch ALL active FAQs from database (no limit)
                    $stmt = $pdo->query("SELECT * FROM faqs WHERE status = 'active' ORDER BY created_at DESC");
                    $faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (!empty($faqs)) {
                        // Display FAQs in two columns
                        $totalFaqs = count($faqs);
                        $leftColumnCount = ceil($totalFaqs / 2);
                        
                        // Left column items
                        for ($i = 0; $i < $leftColumnCount; $i++) {
                            $faq = $faqs[$i];
                            echo "
                            <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                                <h3 class='text-lg font-bold text-secondary-900 mb-2'>{$faq['question']}</h3>
                                <p class='text-secondary-700'>{$faq['answer']}</p>
                            </div>";
                        }
                    } else {
                        // No FAQs in database, show static content
                        echo "
                        <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                            <h3 class='text-lg font-bold text-secondary-900 mb-2'>How far in advance should I book?</h3>
                            <p class='text-secondary-700'>We recommend booking at least 24 hours in advance for weekday dinners and 48 hours for weekends.</p>
                        </div>
                        <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                            <h3 class='text-lg font-bold text-secondary-900 mb-2'>Can I book for large groups?</h3>
                            <p class='text-secondary-700'>Yes! We accommodate groups of up to 20 people. For larger parties, please contact us directly.</p>
                        </div>
                        <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                            <h3 class='text-lg font-bold text-secondary-900 mb-2'>What is your cancellation policy?</h3>
                            <p class='text-secondary-700'>You can cancel or modify your reservation up to 2 hours before your scheduled time without any charges.</p>
                        </div>";
                    }
                } catch (PDOException $e) {
                    // Fallback to static content if database fails
                    echo "
                    <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                        <h3 class='text-lg font-bold text-secondary-900 mb-2'>How far in advance should I book?</h3>
                        <p class='text-secondary-700'>We recommend booking at least 24 hours in advance for weekday dinners and 48 hours for weekends.</p>
                    </div>
                    <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                        <h3 class='text-lg font-bold text-secondary-900 mb-2'>Can I book for large groups?</h3>
                        <p class='text-secondary-700'>Yes! We accommodate groups of up to 20 people. For larger parties, please contact us directly.</p>
                    </div>
                    <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                        <h3 class='text-lg font-bold text-secondary-900 mb-2'>What is your cancellation policy?</h3>
                        <p class='text-secondary-700'>You can cancel or modify your reservation up to 2 hours before your scheduled time without any charges.</p>
                    </div>";
                }
                ?>
            </div>
            <div class="space-y-4">
                <?php
                if (isset($faqs) && !empty($faqs)) {
                    // Right column items
                    $totalFaqs = count($faqs);
                    $leftColumnCount = ceil($totalFaqs / 2);
                    
                    for ($i = $leftColumnCount; $i < $totalFaqs; $i++) {
                        $faq = $faqs[$i];
                        echo "
                        <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                            <h3 class='text-lg font-bold text-secondary-900 mb-2'>{$faq['question']}</h3>
                            <p class='text-secondary-700'>{$faq['answer']}</p>
                        </div>";
                    }
                    
                    // If we have an odd number of FAQs and need to balance columns
                    if ($totalFaqs % 2 != 0 && $totalFaqs > 0) {
                        // The last FAQ is already in the right column, no need to add anything
                    }
                } else {
                    // Fallback static content for right column
                    echo "
                    <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                        <h3 class='text-lg font-bold text-secondary-900 mb-2'>Is your restaurant family-friendly?</h3>
                        <p class='text-secondary-700'>Absolutely! We welcome families and offer special kids' menus and high chairs.</p>
                    </div>
                    <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                        <h3 class='text-lg font-bold text-secondary-900 mb-2'>Do you accommodate dietary restrictions?</h3>
                        <p class='text-secondary-700'>Yes, we're happy to accommodate dietary needs. Please mention any restrictions when booking.</p>
                    </div>
                    <div class='glass backdrop-blur-sm rounded-2xl p-6 border border-primary-200'>
                        <h3 class='text-lg font-bold text-secondary-900 mb-2'>Is parking available?</h3>
                        <p class='text-secondary-700'>We offer complimentary valet parking for all our guests.</p>
                    </div>";
                }
                ?>
            </div>
        </div>
        
        <!-- Contact Information -->
        <div class="text-center mobile-mt-12 md:mt-16">
            <div class="inline-flex mobile-flex-col md:flex-row mobile-gap-6 md:gap-12 bg-white/80 backdrop-blur-sm rounded-2xl mobile-p-6 md:p-8 border border-primary-200 shadow-xl shadow-primary-500/10">
                <div class="flex items-center justify-center text-secondary-700">
                    <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center mr-4 shadow-lg shadow-primary-500/25">
                        <i class="fas fa-phone text-white"></i>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-secondary-900">Call Us</p>
                        <p class="text-primary-600 font-medium">+639630117138</p>
                    </div>
                </div>
                
                <div class="flex items-center justify-center text-secondary-700">
                    <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center mr-4 shadow-lg shadow-primary-500/25">
                        <i class="fas fa-envelope text-white"></i>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-secondary-900">Email Us</p>
                        <p class="text-primary-600 font-medium">info@senoras.com</p>
                    </div>
                </div>
                
                <div class="flex items-center justify-center text-secondary-700">
                    <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center mr-4 shadow-lg shadow-primary-500/25">
                        <i class="fas fa-clock text-white"></i>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-secondary-900">Opening Hours</p>
                        <p class="text-primary-600 font-medium">10AM - 10PM Daily</p>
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
                        <li><a href="booking.php" class="text-secondary-700 hover:text-primary-600 transition-colors">Reservations</a></li>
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

    <!-- Back to Top Button -->
    <button onclick="scrollToTop()" id="backToTop" class="fixed bottom-4 md:bottom-8 right-4 md:right-8 w-12 h-12 md:w-14 md:h-14 gradient-primary text-white rounded-full shadow-lg transition-all duration-300 opacity-0 pointer-events-none flex items-center justify-center z-50 back-to-top">
        <i class="fas fa-arrow-up text-lg md:text-xl"></i>
    </button>









    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <script>
        // Initialize EmailJS
        emailjs.init("HwuV-Ax1IRwrdF-hJ");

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

        // Enhanced Reservation Form Functionality
        document.addEventListener("DOMContentLoaded", function () {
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
            
            // 2. Then send email via EmailJS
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

            // Reset UI state after delay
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

            // Helper function to create hidden fields
            function createHiddenField(name, value) {
                const field = document.createElement('input');
                field.type = 'hidden';
                field.name = name;
                field.value = value;
                form.appendChild(field);
                return field;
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
                switch(fieldName) {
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
</body>
</html>