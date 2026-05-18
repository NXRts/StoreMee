<!DOCTYPE html>
<html lang="id" class="h-full bg-neutral-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - StoreMee</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: '#EEEEEE',
                        primary: '#6FCF97',
                        secondary: '#2FA084',
                        accent: '#1F6F5F',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .sidebar-link-active {
            background-color: #1F6F5F;
            color: white;
        }
        .animate-fade-in {
            animation: fadeIn 0.4s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="h-full font-sans antialiased text-gray-800 flex flex-col md:flex-row bg-[#F7F9FA]">

    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-white border-r border-gray-200 flex-shrink-0 flex flex-col">
        <div class="h-16 flex items-center px-6 border-b border-gray-200 justify-between md:justify-start gap-2 bg-accent text-white">
            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <span class="font-bold text-xl tracking-tight">StoreMee Admin</span>
        </div>
        
        <nav class="flex-grow p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl hover:bg-neutral-100 hover:text-accent transition-all duration-300 {{ Request::routeIs('admin.dashboard') ? 'sidebar-link-active' : 'text-gray-600' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl hover:bg-neutral-100 hover:text-accent transition-all duration-300 {{ Request::routeIs('admin.categories.*') ? 'sidebar-link-active' : 'text-gray-600' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                Kategori
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl hover:bg-neutral-100 hover:text-accent transition-all duration-300 {{ Request::routeIs('admin.products.*') ? 'sidebar-link-active' : 'text-gray-600' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Produk
            </a>
            <hr class="my-4 border-gray-200">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl text-gray-600 hover:bg-neutral-100 hover:text-accent transition-all duration-300">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                Buka Toko
            </a>
            <form action="{{ route('admin.logout') }}" method="POST" class="block w-full">
                @csrf
                <button type="submit" class="flex items-center w-full px-4 py-3 text-sm font-medium rounded-xl text-red-600 hover:bg-red-50 transition-all duration-300">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-grow flex flex-col min-h-screen overflow-x-hidden">
        <!-- Top Nav -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shadow-sm">
            <h2 class="text-xl font-semibold text-gray-800">@yield('page_title', 'Dashboard')</h2>
            <div class="flex items-center gap-3">
                <div class="bg-primary text-white font-bold h-10 w-10 rounded-full flex items-center justify-center shadow-md">
                    {{ substr(session('admin_user.name', 'A'), 0, 1) }}
                </div>
                <span class="font-medium text-gray-700 hidden sm:inline">{{ session('admin_user.name') }}</span>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-grow p-8 max-w-7xl w-full mx-auto animate-fade-in">
            @yield('content')
        </main>
    </div>

    <!-- Toast Notifications -->
    @if(session('success') || session('error') || $errors->any())
    <div class="fixed bottom-6 right-6 z-50 flex flex-col gap-3 max-w-md w-full">
        @if(session('success'))
        <div id="toast-success" class="flex items-center p-4 text-gray-800 bg-white rounded-2xl shadow-xl border-l-4 border-primary transition-all duration-500 animate-fade-in">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-white bg-primary rounded-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
            </div>
            <div class="ml-3 text-sm font-medium">{{ session('success') }}</div>
            <button type="button" onclick="this.parentElement.remove()" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 inline-flex h-8 w-8"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg></button>
        </div>
        @endif

        @if(session('error'))
        <div id="toast-error" class="flex items-center p-4 text-gray-800 bg-white rounded-2xl shadow-xl border-l-4 border-red-500 transition-all duration-500 animate-fade-in">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-white bg-red-500 rounded-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
            </div>
            <div class="ml-3 text-sm font-medium">{{ session('error') }}</div>
            <button type="button" onclick="this.parentElement.remove()" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 inline-flex h-8 w-8"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg></button>
        </div>
        @endif
    </div>
    <script>
        setTimeout(() => {
            const success = document.getElementById('toast-success');
            if (success) success.remove();
            const error = document.getElementById('toast-error');
            if (error) error.remove();
        }, 5000);
    </script>
    @endif

    @yield('scripts')
</body>
</html>
