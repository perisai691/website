<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Perisai Assalam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Custom scrollbar biar sidebar makin cantik */
        aside::-webkit-scrollbar { width: 4px; }
        aside::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
    </style>
</head>
<body class="bg-gray-50 flex">
    
    <aside class="w-64 bg-black min-h-screen text-white p-6 hidden md:block sticky top-0 h-screen overflow-y-auto">
        <div class="flex items-center space-x-3 mb-10">
            <img src="{{ asset('assets/img/logo-perisai.png') }}" class="h-8 brightness-0 invert">
            <span class="font-bold text-sm uppercase tracking-tighter">Admin Panel</span>
        </div>
        
        <nav class="space-y-2">
            <a href="/admin" class="flex items-center space-x-3 p-3 {{ Request::is('admin') ? 'bg-yellow-400 text-black' : 'text-gray-400 hover:bg-yellow-400/10 hover:text-yellow-400' }} rounded-2xl font-bold text-[10px] uppercase transition">
                <i class="fas fa-th-large w-5 text-center"></i> <span>Dashboard</span>
            </a>

            <a href="/admin/articles" class="flex items-center space-x-3 p-3 {{ Request::is('admin/articles*') ? 'bg-yellow-400 text-black' : 'text-gray-400 hover:bg-yellow-400/10 hover:text-yellow-400' }} rounded-2xl font-bold text-[10px] uppercase transition">
                <i class="fas fa-newspaper w-5 text-center"></i> <span>Articles</span>
            </a>

            <a href="/admin/business-units" class="flex items-center space-x-3 p-3 {{ Request::is('admin/business-units*') ? 'bg-yellow-400 text-black' : 'text-gray-400 hover:bg-yellow-400/10 hover:text-yellow-400' }} rounded-2xl font-bold text-[10px] uppercase transition">
                <i class="fas fa-building w-5 text-center"></i> <span>Business Units</span>
            </a>

            <a href="/admin/galleries" class="flex items-center space-x-3 p-3 {{ Request::is('admin/galleries*') ? 'bg-yellow-400 text-black' : 'text-gray-400 hover:bg-yellow-400/10 hover:text-yellow-400' }} rounded-2xl font-bold text-[10px] uppercase transition">
                <i class="fas fa-images w-5 text-center"></i> <span>Galleries</span>
            </a>

            <a href="/admin/partners" class="flex items-center space-x-3 p-3 {{ Request::is('admin/partners*') ? 'bg-yellow-400 text-black' : 'text-gray-400 hover:bg-yellow-400/10 hover:text-yellow-400' }} rounded-2xl font-bold text-[10px] uppercase transition">
                <i class="fas fa-handshake w-5 text-center"></i> <span>Partners</span>
            </a>

            <a href="/admin/products" class="flex items-center space-x-3 p-3 {{ Request::is('admin/products*') ? 'bg-yellow-400 text-black' : 'text-gray-400 hover:bg-yellow-400/10 hover:text-yellow-400' }} rounded-2xl font-bold text-[10px] uppercase transition">
                <i class="fas fa-box-open w-5 text-center"></i> <span>Products</span>
            </a>

            <a href="/admin/services" class="flex items-center space-x-3 p-3 {{ Request::is('admin/services*') ? 'admin/services*' : (Request::is('admin/layanan*') ? 'bg-yellow-400 text-black' : 'text-gray-400 hover:bg-yellow-400/10 hover:text-yellow-400') }} rounded-2xl font-bold text-[10px] uppercase transition">
                <i class="fas fa-concierge-bell w-5 text-center"></i> <span>Services</span>
            </a>

            <a href="/admin/teams" class="flex items-center space-x-3 p-3 {{ Request::is('admin/teams*') ? 'bg-yellow-400 text-black' : 'text-gray-400 hover:bg-yellow-400/10 hover:text-yellow-400' }} rounded-2xl font-bold text-[10px] uppercase transition">
                <i class="fas fa-users w-5 text-center"></i> <span>Teams</span>
            </a>
        </nav>

        <div class="mt-10 pt-10 border-t border-gray-800">
            <form action="{{ route('filament.admin.auth.logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center space-x-3 p-3 w-full text-red-500 hover:bg-red-500/10 rounded-2xl font-bold text-[10px] uppercase transition text-left">
                    <i class="fas fa-sign-out-alt w-5 text-center"></i> <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-10 min-h-screen">
        @yield('content')
    </main>

</body>
</html>