<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sim-L - Débriefing Pédagogique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-text {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900 selection:bg-indigo-500 selection:text-white">
    <!-- Blurry Background Shapes -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="absolute -top-[20%] -left-[20%] w-[70%] h-[70%] bg-indigo-200/30 rounded-full blur-3xl opacity-60 mix-blend-multiply animate-blob"></div>
        <div class="absolute top-[20%] -right-[20%] w-[70%] h-[70%] bg-purple-200/30 rounded-full blur-3xl opacity-60 mix-blend-multiply animate-blob animation-delay-2000"></div>
    </div>

    <div class="relative min-h-screen flex flex-col justify-between">
        <!-- Navbar -->
        <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center space-x-2">
                        <span class="text-3xl">📚</span>
                        <span class="text-2xl font-bold font-display text-gray-900">Sim-L</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-gray-700 hover:text-indigo-600 transition-colors">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full text-sm font-medium text-white bg-slate-900 hover:bg-slate-800 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">Se connecter</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="text-sm font-semibold text-gray-700 hover:text-indigo-600 transition-colors">S'inscrire</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="flex-grow flex items-center pt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="text-center max-w-4xl mx-auto">
                    <span class="inline-block py-1 px-3 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-600 text-xs font-semibold tracking-wide uppercase mb-6">
                        Nouveau Standard Pédagogique
                    </span>
                    <h1 class="text-5xl md:text-7xl font-bold font-display tracking-tight mb-8">
                        Le Débriefing <br>
                        <span class="gradient-text">Réinventé</span>
                    </h1>
                    <p class="mt-6 text-xl text-gray-600 leading-relaxed max-w-2xl mx-auto mb-10">
                        Sim-L transforme l'apprentissage par la pratique. 
                        Gérez vos briefs, suivez les compétences et simplifiez les retours pédagogiques.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 rounded-full text-base font-bold text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 transition-all shadow-lg hover:shadow-indigo-500/30 hover:-translate-y-1">
                            Commencer maintenant
                        </a>
                        <a href="#features" class="w-full sm:w-auto px-8 py-4 rounded-full text-base font-bold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm hover:shadow-md">
                            En savoir plus
                        </a>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="py-8 text-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} Sim-L. Une expérience d'apprentissage simplifiée.</p>
        </footer>
    </div>
</body>
</html>
