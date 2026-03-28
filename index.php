<?php
session_start();

// Database configuration
require_once 'config/database.php';

// Check if user is logged in and redirect appropriately
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: user/dashboard.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Path Expert System - Nigerian Defence Academy</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-gray-100">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center space-x-4">
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">NDA Career Expert</h1>
                        <p class="text-sm text-gray-600">Faculty of Computer Science</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-700 hover:text-primary font-medium transition duration-200">Features</a>
                    <a href="#careers" class="text-gray-700 hover:text-primary font-medium transition duration-200">Career Areas</a>
                    <div class="flex items-center space-x-3">
                        <a href="auth/login.php" class="text-primary hover:text-secondary font-semibold transition duration-200">Login</a>
                        <a href="auth/register.php" class="btn-primary shadow-lg hover:shadow-xl">Get Started</a>
                    </div>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button class="p-2 rounded-lg hover:bg-gray-100 transition duration-200">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-primary via-secondary to-dark min-h-screen flex items-center overflow-hidden">
        <!-- Enhanced Background Pattern -->
        <div class="absolute inset-0 bg-black bg-opacity-20"></div>
        <div class="absolute top-0 left-0 w-full h-full">
            <!-- Animated floating elements -->
            <div class="absolute top-20 left-10 w-32 h-32 bg-white bg-opacity-10 rounded-full animate-pulse"></div>
            <div class="absolute top-40 right-20 w-24 h-24 bg-yellow bg-opacity-20 rounded-full animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-20 left-1/4 w-16 h-16 bg-white bg-opacity-15 rounded-full animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/3 right-1/3 w-20 h-20 bg-warning bg-opacity-10 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
            <!-- Grid pattern overlay -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="1"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left Content -->
                <div class="text-white">
                    <div class="flex items-center space-x-4 mb-8 animate-fade-in">
                        <div>
                            <h3 class="text-2xl font-bold">Nigerian Defence Academy</h3>
                            <p class="text-white text-opacity-90 text-lg">Faculty of Computer Science</p>
                        </div>
                    </div>
                    
                    <h1 class="text-6xl lg:text-7xl font-extrabold mb-8 leading-tight animate-slide-up">
                        Discover Your
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow to-warning animate-pulse">Perfect</span>
                        Career Path
                    </h1>
                    
                    <p class="text-xl text-white text-opacity-95 mb-10 leading-relaxed animate-slide-up" style="animation-delay: 0.2s;">
                        Our intelligent rule-based expert system helps postgraduate Computer Science students 
                        find personalized career recommendations based on their academic background, interests, and aspirations.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-6 mb-12 animate-slide-up" style="animation-delay: 0.4s;">
                        <a href="auth/register.php" class="group btn-secondary text-center text-lg px-10 py-4 shadow-2xl hover:shadow-yellow/20 transition-all duration-300">
                            <span class="inline-flex items-center">
                                Start Your Journey
                                <svg class="ml-3 w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </span>
                        </a>
                        <a href="#features" class="group border-2 border-white text-white hover:bg-white hover:text-primary px-10 py-4 rounded-xl text-lg font-semibold transition-all duration-300 text-center shadow-lg">
                            <span class="inline-flex items-center">
                                Learn More
                                <svg class="ml-2 w-5 h-5 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                </svg>
                            </span>
                        </a>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-8 animate-slide-up" style="animation-delay: 0.6s;">
                        <div class="text-center group">
                            <div class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow to-warning mb-1 group-hover:scale-110 transition-transform">10+</div>
                            <div class="text-white text-opacity-90 font-medium">Career Paths</div>
                        </div>
                        <div class="text-center group">
                            <div class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow to-warning mb-1 group-hover:scale-110 transition-transform">95%</div>
                            <div class="text-white text-opacity-90 font-medium">Accuracy</div>
                        </div>
                        <div class="text-center group">
                            <div class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow to-warning mb-1 group-hover:scale-110 transition-transform">24/7</div>
                            <div class="text-white text-opacity-90 font-medium">Available</div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Content - Career Path Network Illustration -->
                <div class="hidden lg:block animate-slide-up" style="animation-delay: 0.8s;">
                    <div class="relative">
                        <!-- Career Path Network SVG -->
                        <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-3xl p-8 shadow-2xl border border-white border-opacity-20">
                            <div class="bg-white rounded-2xl p-8 shadow-2xl">
                                <div class="text-center mb-6">
                                    <h4 class="font-bold text-gray-800 text-xl mb-2">Career Path Network</h4>
                                    <p class="text-gray-600">Your journey to success</p>
                                </div>
                                
                                <!-- SVG Career Network -->
                                <svg viewBox="0 0 400 300" class="w-full h-64" xmlns="http://www.w3.org/2000/svg">
                                    <!-- Background grid -->
                                    <defs>
                                        <pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse">
                                            <path d="M 20 0 L 0 0 0 20" fill="none" stroke="#f3f4f6" stroke-width="1"/>
                                        </pattern>
                                        
                                        <!-- Gradient definitions -->
                                        <linearGradient id="primaryGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#02923D"/>
                                            <stop offset="100%" style="stop-color:#039343"/>
                                        </linearGradient>
                                        <linearGradient id="warningGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#F9F50C"/>
                                            <stop offset="100%" style="stop-color:#fbbf24"/>
                                        </linearGradient>
                                        <linearGradient id="dangerGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#D9241A"/>
                                            <stop offset="100%" style="stop-color:#dc2626"/>
                                        </linearGradient>
                                    </defs>
                                    
                                    <!-- Grid background -->
                                    <rect width="100%" height="100%" fill="url(#grid)" opacity="0.3"/>
                                    
                                    <!-- Connection lines (animated) -->
                                    <g class="animate-pulse" style="animation-duration: 3s;">
                                        <line x1="200" y1="50" x2="120" y2="120" stroke="url(#primaryGrad)" stroke-width="2" opacity="0.6"/>
                                        <line x1="200" y1="50" x2="280" y2="120" stroke="url(#warningGrad)" stroke-width="2" opacity="0.6"/>
                                        <line x1="200" y1="50" x2="200" y2="150" stroke="url(#dangerGrad)" stroke-width="2" opacity="0.6"/>
                                        <line x1="120" y1="120" x2="80" y2="200" stroke="url(#primaryGrad)" stroke-width="2" opacity="0.6"/>
                                        <line x1="120" y1="120" x2="160" y2="200" stroke="url(#primaryGrad)" stroke-width="2" opacity="0.6"/>
                                        <line x1="280" y1="120" x2="240" y2="200" stroke="url(#warningGrad)" stroke-width="2" opacity="0.6"/>
                                        <line x1="280" y1="120" x2="320" y2="200" stroke="url(#warningGrad)" stroke-width="2" opacity="0.6"/>
                                        <line x1="200" y1="150" x2="160" y2="220" stroke="url(#dangerGrad)" stroke-width="2" opacity="0.6"/>
                                        <line x1="200" y1="150" x2="240" y2="220" stroke="url(#dangerGrad)" stroke-width="2" opacity="0.6"/>
                                    </g>
                                    
                                    <!-- Central node (You) -->
                                    <circle cx="200" cy="50" r="20" fill="url(#primaryGrad)" class="animate-pulse">
                                        <animate attributeName="r" values="18;22;18" dur="2s" repeatCount="indefinite"/>
                                    </circle>
                                    <text x="200" y="56" text-anchor="middle" fill="white" font-size="12" font-weight="bold">YOU</text>
                                    
                                    <!-- Career area nodes -->
                                    <!-- AI/ML -->
                                    <circle cx="120" cy="120" r="16" fill="url(#primaryGrad)" class="hover:animate-pulse">
                                        <animate attributeName="opacity" values="0.8;1;0.8" dur="3s" repeatCount="indefinite"/>
                                    </circle>
                                    <text x="120" y="125" text-anchor="middle" fill="white" font-size="10" font-weight="bold">AI</text>
                                    
                                    <!-- Web Dev -->
                                    <circle cx="280" cy="120" r="16" fill="url(#warningGrad)" class="hover:animate-pulse">
                                        <animate attributeName="opacity" values="0.8;1;0.8" dur="3s" repeatCount="indefinite" begin="1s"/>
                                    </circle>
                                    <text x="280" y="125" text-anchor="middle" fill="black" font-size="9" font-weight="bold">WEB</text>
                                    
                                    <!-- Security -->
                                    <circle cx="200" cy="150" r="16" fill="url(#dangerGrad)" class="hover:animate-pulse">
                                        <animate attributeName="opacity" values="0.8;1;0.8" dur="3s" repeatCount="indefinite" begin="2s"/>
                                    </circle>
                                    <text x="200" y="155" text-anchor="middle" fill="white" font-size="9" font-weight="bold">SEC</text>
                                    
                                    <!-- Career endpoints -->
                                    <circle cx="80" cy="200" r="12" fill="#3b82f6" opacity="0.9"/>
                                    <text x="80" y="204" text-anchor="middle" fill="white" font-size="8">ML</text>
                                    
                                    <circle cx="160" cy="200" r="12" fill="#3b82f6" opacity="0.9"/>
                                    <text x="160" y="204" text-anchor="middle" fill="white" font-size="8">DS</text>
                                    
                                    <circle cx="240" cy="200" r="12" fill="#8b5cf6" opacity="0.9"/>
                                    <text x="240" y="204" text-anchor="middle" fill="white" font-size="8">UI</text>
                                    
                                    <circle cx="320" cy="200" r="12" fill="#10b981" opacity="0.9"/>
                                    <text x="320" y="204" text-anchor="middle" fill="white" font-size="8">PM</text>
                                    
                                    <circle cx="160" cy="220" r="12" fill="#f59e0b" opacity="0.9"/>
                                    <text x="160" y="224" text-anchor="middle" fill="white" font-size="8">DA</text>
                                    
                                    <circle cx="240" cy="220" r="12" fill="#ef4444" opacity="0.9"/>
                                    <text x="240" y="224" text-anchor="middle" fill="white" font-size="8">CY</text>
                                    
                                    <!-- Flow particles -->
                                    <g class="animate-ping" style="animation-duration: 4s;">
                                        <circle cx="160" cy="85" r="2" fill="white" opacity="0.8"/>
                                        <circle cx="240" cy="85" r="2" fill="white" opacity="0.6"/>
                                        <circle cx="200" cy="100" r="2" fill="white" opacity="0.7"/>
                                    </g>
                                </svg>
                                
                                <div class="mt-4 text-center">
                                    <div class="inline-flex items-center space-x-2 text-gray-600">
                                        <div class="w-2 h-2 bg-primary rounded-full animate-pulse"></div>
                                        <span class="text-sm font-medium">Mapping your career journey...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Floating elements around the card -->
                        <div class="absolute -top-4 -right-4 w-8 h-8 bg-yellow rounded-full opacity-80 animate-bounce"></div>
                        <div class="absolute -bottom-4 -left-4 w-6 h-6 bg-warning rounded-full opacity-60 animate-bounce" style="animation-delay: 1s;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-20">
                <div class="inline-flex items-center space-x-2 bg-primary text-white px-4 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    <span>Smart Technology</span>
                </div>
                <h2 class="text-5xl font-extrabold text-gray-800 mb-6">How It Works</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Our expert system uses advanced algorithms and rule-based logic to analyze your profile and provide tailored career recommendations
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-12 mb-20">
                <div class="text-center group animate-fade-in">
                    <div class="w-24 h-24 bg-gradient-to-br from-primary to-secondary rounded-3xl mx-auto mb-8 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg group-hover:shadow-primary">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 group-hover:text-primary transition-colors">Create Your Profile</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        Input your academic background, interests, skills, and career aspirations to build a comprehensive profile for analysis.
                    </p>
                    <div class="mt-6">
                        <span class="inline-flex items-center text-primary font-semibold">
                            <span class="w-2 h-2 bg-primary rounded-full mr-2"></span>
                            5 minutes setup
                        </span>
                    </div>
                </div>

                <div class="text-center group animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="w-24 h-24 bg-gradient-to-br from-warning to-yellow-600 rounded-3xl mx-auto mb-8 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg group-hover:shadow-warning">
                        <svg class="w-12 h-12 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 group-hover:text-warning transition-colors">Rule-Based Expert Analysis</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        Our rule-based expert system analyzes your profile against hundreds of career paths and industry requirements using advanced algorithms.
                    </p>
                    <div class="mt-6">
                        <span class="inline-flex items-center text-warning font-semibold">
                            <span class="w-2 h-2 bg-warning rounded-full mr-2"></span>
                            Real-time processing
                        </span>
                    </div>
                </div>

                <div class="text-center group animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="w-24 h-24 bg-gradient-to-br from-danger to-red-600 rounded-3xl mx-auto mb-8 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg group-hover:shadow-danger">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 group-hover:text-danger transition-colors">Get Recommendations</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        Receive personalized career recommendations with detailed explanations, requirements, salary insights, and actionable next steps.
                    </p>
                    <div class="mt-6">
                        <span class="inline-flex items-center text-danger font-semibold">
                            <span class="w-2 h-2 bg-danger rounded-full mr-2"></span>
                            Instant results
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Process Flow Visualization -->
            <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl p-12 shadow-lg border border-gray-100">
                <h3 class="text-3xl font-bold text-center text-gray-800 mb-12">Your Journey to Career Success</h3>
                <div class="flex flex-col md:flex-row items-center justify-between space-y-8 md:space-y-0">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center text-white font-bold text-xl mb-4">1</div>
                        <h4 class="font-semibold text-gray-800 mb-2">Profile Creation</h4>
                        <p class="text-gray-600 text-sm">Complete assessment</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-12 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-warning rounded-full flex items-center justify-center text-black font-bold text-xl mb-4">2</div>
                        <h4 class="font-semibold text-gray-800 mb-2">System Analysis</h4>
                        <p class="text-gray-600 text-sm">Expert system processing</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-12 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-danger rounded-full flex items-center justify-center text-white font-bold text-xl mb-4">3</div>
                        <h4 class="font-semibold text-gray-800 mb-2">Career Matching</h4>
                        <p class="text-gray-600 text-sm">Personalized recommendations</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-12 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-xl mb-4">4</div>
                        <h4 class="font-semibold text-gray-800 mb-2">Action Plan</h4>
                        <p class="text-gray-600 text-sm">Next steps & guidance</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Career Areas Section -->
    <section id="careers" class="py-24 bg-gradient-to-br from-gray-50 to-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-20">
                <div class="inline-flex items-center space-x-2 bg-primary text-white px-4 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span>Expert Curated</span>
                </div>
                <h2 class="text-5xl font-extrabold text-gray-800 mb-6">Career Areas We Cover</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Explore diverse career opportunities in the rapidly evolving field of Computer Science with personalized guidance
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- AI/ML -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:border-primary hover:border-opacity-30 hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary to-secondary rounded-3xl mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg">
                        <span class="text-white font-bold text-xl">AI</span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-center mb-3 text-lg group-hover:text-primary transition-colors">Artificial Intelligence</h4>
                    <p class="text-gray-600 text-center mb-4">Machine Learning, Deep Learning, NLP, Computer Vision</p>
                    <div class="text-center">
                        <span class="text-white text-sm font-semibold bg-primary px-3 py-1 rounded-full shadow-md">4 Careers</span>
                    </div>
                </div>
                
                <!-- Web Development -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:border-warning hover:border-opacity-30 hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-warning to-yellow-600 rounded-3xl mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg">
                        <span class="text-black font-bold text-xl">WEB</span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-center mb-3 text-lg group-hover:text-warning transition-colors">Web Development</h4>
                    <p class="text-gray-600 text-center mb-4">Frontend, Backend, Full-Stack Development</p>
                    <div class="text-center">
                        <span class="text-black text-sm font-semibold bg-warning px-3 py-1 rounded-full shadow-md">Full-Stack</span>
                    </div>
                </div>
                
                <!-- Mobile Development -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:border-emerald-500 hover:border-opacity-30 hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-3xl mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg">
                        <span class="text-emerald-900 font-bold text-xl">MOB</span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-center mb-3 text-lg group-hover:text-emerald-600 transition-colors">Mobile Development</h4>
                    <p class="text-gray-600 text-center mb-4">iOS, Android, Cross-Platform Apps</p>
                    <div class="text-center">
                        <span class="text-emerald-900 text-sm font-semibold bg-emerald-100 px-3 py-1 rounded-full shadow-md border border-emerald-200">7 Careers</span>
                    </div>
                </div>
                
                <!-- Cybersecurity -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:border-danger hover:border-opacity-30 hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-danger to-red-600 rounded-3xl mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg">
                        <span class="text-white font-bold text-xl">SEC</span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-center mb-3 text-lg group-hover:text-danger transition-colors">Cybersecurity</h4>
                    <p class="text-gray-600 text-center mb-4">Network Security, Ethical Hacking, Forensics</p>
                    <div class="text-center">
                        <span class="text-white text-sm font-semibold bg-danger px-3 py-1 rounded-full shadow-md">Security Expert</span>
                    </div>
                </div>
                
                <!-- Data Analytics -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:border-dark hover:border-opacity-30 hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-dark to-gray-700 rounded-3xl mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg">
                        <span class="text-white font-bold text-xl">DA</span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-center mb-3 text-lg group-hover:text-dark transition-colors">Data Analytics</h4>
                    <p class="text-gray-600 text-center mb-4">Big Data, Business Intelligence, Analytics</p>
                    <div class="text-center">
                        <span class="text-white text-sm font-semibold bg-dark px-3 py-1 rounded-full shadow-md">Data Scientist</span>
                    </div>
                </div>
                
                <!-- Software Engineering -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:border-blue-500 hover:border-opacity-30 hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg">
                        <span class="text-white font-bold text-xl">SWE</span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-center mb-3 text-lg group-hover:text-blue-600 transition-colors">Software Engineering</h4>
                    <p class="text-gray-600 text-center mb-4">Backend Development, DevOps, System Architecture</p>
                    <div class="text-center">
                        <span class="text-white text-sm font-semibold bg-blue-600 px-3 py-1 rounded-full shadow-md">2 Careers</span>
                    </div>
                </div>
                
                <!-- UI/UX Design -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:border-purple-500 hover:border-opacity-30 hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-3xl mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg">
                        <span class="text-white font-bold text-xl">UI</span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-center mb-3 text-lg group-hover:text-purple-600 transition-colors">UI/UX Design</h4>
                    <p class="text-gray-600 text-center mb-4">Product Design, User Research, Prototyping</p>
                    <div class="text-center">
                        <span class="text-white text-sm font-semibold bg-purple-600 px-3 py-1 rounded-full shadow-md">2 Careers</span>
                    </div>
                </div>
                
                <!-- Product Management -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:border-green-500 hover:border-opacity-30 hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-3xl mx-auto mb-6 flex items-center justify-center group-hover:scale-110 transition-all duration-300 shadow-lg">
                        <span class="text-white font-bold text-xl">PM</span>
                    </div>
                    <h4 class="font-bold text-gray-800 text-center mb-3 text-lg group-hover:text-green-600 transition-colors">Product Management</h4>
                    <p class="text-gray-600 text-center mb-4">Strategy & Leadership, Agile Methodologies</p>
                    <div class="text-center">
                        <span class="text-white text-sm font-semibold bg-green-600 px-3 py-1 rounded-full shadow-md">2 Careers</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-secondary">
        <div class="container mx-auto px-4 text-center">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-4xl font-bold text-white mb-6">Ready to Discover Your Future?</h2>
                <p class="text-xl text-white text-opacity-90 mb-8">
                    Join hundreds of Computer Science students who have found their perfect career path with our expert system
                </p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="auth/register.php" class="btn-secondary">
                        Start Free Analysis
                    </a>
                    <a href="auth/login.php" class="border-2 border-white text-white hover:bg-white hover:text-primary px-8 py-3 rounded-lg text-lg font-semibold transition duration-300">
                        Already have an account?
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div>
                            <h3 class="font-bold text-lg">NDA Career Expert</h3>
                            <p class="text-gray-400 text-sm">Faculty of Computer Science</p>
                        </div>
                    </div>
                    <p class="text-gray-400 leading-relaxed">
                        Empowering the next generation of Computer Science professionals with intelligent career guidance.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="auth/register.php" class="text-gray-400 hover:text-white transition duration-200">Get Started</a></li>
                        <li><a href="auth/login.php" class="text-gray-400 hover:text-white transition duration-200">Login</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-white transition duration-200">How It Works</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4">Contact</h4>
                    <div class="space-y-2 text-gray-400">
                        <p>Nigerian Defence Academy</p>
                        <p>Faculty of Computer Science</p>
                        <p>Kaduna, Nigeria</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-gray-400">&copy; 2025 Nigerian Defence Academy - Faculty of Computer Science. All rights reserved.</p>
                <p class="text-gray-500 text-sm mt-2">Career Path Expert System v1.0</p>
            </div>
        </div>
    </footer>

    <!-- Smooth Scroll Script -->
    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
