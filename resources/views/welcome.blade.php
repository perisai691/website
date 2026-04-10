<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Perisai Assalam Indonesia - Official Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .hero-bg {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ asset('assets/img/hero-banner.jpeg') }}');
            background-size: cover; background-position: center;
        }
        .misi-outline {
            position: absolute; inset: -8px; border: 2px dashed #FFD700;
            border-radius: 50%; animation: rotate 15s linear infinite;
        }
        @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .misi-main-circle {
            position: relative; width: 100%; height: 100%; background: #FFD700;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            z-index: 10; box-shadow: 0 10px 25px rgba(255, 215, 0, 0.4);
        }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .animate-marquee { display: flex; animation: marquee 40s linear infinite; }
        
        /* Grid Galeri Estetik (Bento Style) */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            grid-auto-rows: 200px;
            grid-auto-flow: dense;
            gap: 15px;
        }
        .gallery-item:nth-child(3n) { grid-column: span 2; grid-row: span 2; }
        .gallery-item:nth-child(5n) { grid-row: span 2; }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased" x-data="{ atTop: true }" @scroll.window="atTop = (window.pageYOffset > 50 ? false : true)">

    <header class="fixed top-0 left-0 w-full z-[100] transition-all duration-500" :class="atTop ? 'bg-transparent py-6' : 'bg-white/90 backdrop-blur-md shadow-lg py-4'">
        <div class="container mx-auto px-6 lg:px-16 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('assets/img/logo-perisai.png') }}" class="h-10 w-auto transition-all">
                <div class="flex flex-col leading-none">
                    <span class="font-black text-xl tracking-tighter uppercase" :class="atTop ? 'text-white' : 'text-black'">Perisai <span class="text-yellow-500">Assalam</span></span>
                    <span class="text-[7px] font-bold tracking-[0.3em] uppercase transition-all" :class="atTop ? 'text-white/50' : 'text-gray-400'">Indonesia</span>
                </div>
            </div>
            <nav class="hidden md:flex items-center space-x-8 text-[10px] font-bold uppercase tracking-widest" :class="atTop ? 'text-white/70' : 'text-gray-500'">
                <a href="#" class="transition hover:text-yellow-400" :class="atTop ? 'text-white border-b-2 border-yellow-400' : 'text-black border-b-2 border-yellow-400'">Home</a>
                <a href="#about" class="hover:text-yellow-500 transition">About</a>
                <a href="#units" class="hover:text-yellow-500 transition">Units</a>
                <a href="#services" class="hover:text-yellow-500 transition">Services</a>
                <a href="/katalog-produk" class="hover:text-yellow-500 transition">Products</a>
                <a href="#team" class="hover:text-yellow-500 transition">Team</a>
            </nav>
            <a href="https://wa.me/6282242043921" class="bg-yellow-400 text-black px-6 py-3 rounded-full text-[10px] font-black shadow-xl hover:bg-black hover:text-yellow-400 transition-all flex items-center space-x-2">
                <i class="fab fa-whatsapp text-lg"></i>
                <span class="hidden sm:inline uppercase">Hubungi Kami</span>
            </a>
        </div>
    </header>

    <section class="hero-bg h-screen flex items-center justify-center px-6 relative">
        <div class="text-center max-w-5xl pt-20 relative z-10">
            <h2 class="text-5xl md:text-8xl font-black text-white mb-6 uppercase tracking-tighter leading-[0.85]">PT. PERISAI <br> <span class="text-yellow-400 italic">ASSALAM</span> INDONESIA</h2>
            <p class="text-white/80 text-sm md:text-base font-bold mb-12 tracking-[0.5em] uppercase">Strategic Resource & Industry Group</p>
            <a href="#about" class="bg-white text-black px-12 py-5 rounded-2xl font-black uppercase text-xs tracking-widest shadow-2xl hover:bg-yellow-400 transition inline-block">Explore More</a>
        </div>
    </section>

    <section id="about" class="py-32 bg-white">
        <div class="container mx-auto px-6 lg:px-16 grid md:grid-cols-2 gap-20 items-center">
            <div class="relative group">
                <div class="absolute -inset-4 bg-yellow-400 rounded-[4rem] rotate-3 opacity-20 transition group-hover:rotate-0"></div>
                <img src="{{ asset('assets/img/samping.png') }}" class="rounded-[3.5rem] shadow-2xl relative z-10 w-full object-cover">
            </div>
            <div>
                <h6 class="text-yellow-500 font-black text-xs uppercase tracking-[0.3em] mb-4">Who We Are</h6>
                <h3 class="text-4xl font-black mb-8 uppercase tracking-tighter leading-tight text-gray-900">Membangun Masa Depan Melalui Sinergi Industri</h3>
                <p class="text-gray-500 leading-relaxed mb-8 text-lg"><strong>PT. Perisai Assalam Indonesia</strong> adalah grup usaha terintegrasi yang bergerak di bidang penyediaan tenaga kerja, kehutanan, industri hasil pertanian, dan koperasi produktif.</p>
                <div class="h-1 w-20 bg-yellow-400"></div>
            </div>
        </div>
    </section>

    <section class="py-32 bg-gray-50 border-y border-gray-100 overflow-hidden">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="max-w-3xl mx-auto text-center mb-24">
                <h4 class="text-xs font-black mb-4 uppercase tracking-[0.5em] text-gray-400">Our Vision</h4>
                <p class="text-2xl md:text-3xl text-gray-900 italic font-light leading-relaxed">"Menjadi kelompok usaha terintegrasi yang mandiri, profesional, dan berkelanjutan berbasis nilai pemberdayaan masyarakat."</p>
            </div>
            <div class="flex flex-wrap justify-center gap-12 md:gap-16">
                @php
                    $misi = [
                        ['icon' => 'fa-users', 'title' => 'Pemberdayaan', 'desc' => 'Meningkatkan kemandirian ekonomi masyarakat lokal.'],
                        ['icon' => 'fa-leaf', 'title' => 'Lestari', 'desc' => 'Menjaga kelestarian alam dalam setiap produksi.'],
                        ['icon' => 'fa-briefcase', 'title' => 'Profesional', 'desc' => 'Mengedepankan etika kerja standar internasional.'],
                        ['icon' => 'fa-chart-line', 'title' => 'Produktif', 'desc' => 'Terus berinovasi untuk efisiensi produksi.'],
                        ['icon' => 'fa-handshake', 'title' => 'Kemitraan', 'desc' => 'Kolaborasi strategis dengan instansi ternama.']
                    ];
                @endphp
                @foreach($misi as $item)
                <div class="w-40 text-center group" x-data="{ hover: false }" @mouseenter="hover = true" @mouseleave="hover = false">
                    <div class="relative w-[100px] h-[100px] mx-auto mb-6">
                        <div class="misi-outline group-hover:border-solid transition-all duration-500"></div>
                        <div class="misi-main-circle group-hover:bg-black transition-all">
                            <i class="fas {{ $item['icon'] }} text-2xl text-black group-hover:text-yellow-400"></i>
                        </div>
                    </div>
                    <h5 class="font-black text-xs uppercase tracking-widest text-gray-900 mb-2">{{ $item['title'] }}</h5>
                    <div x-show="hover" x-transition class="text-[10px] text-gray-500 leading-tight px-2 h-10">{{ $item['desc'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

   <section id="units" class="py-32 bg-white">
    <div class="container mx-auto px-6 lg:px-16 text-center">
        <h3 class="text-4xl font-black uppercase mb-20 tracking-tighter">Unit Bisnis Kami</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            @foreach($units as $unit)
            <div class="p-12 bg-gray-900 text-white rounded-[3rem] text-left relative overflow-hidden group">
                <div class="relative z-10">
                    <h4 class="text-3xl font-black uppercase mb-4">{{ $unit->name }}</h4>
                    
                    <div class="text-white/60 text-sm mb-8 leading-relaxed">
                        {!! $unit->description !!}
                    </div>
                </div>
                
                @if($unit->image)
                    <img src="{{ Storage::url($unit->image) }}" class="absolute right-0 bottom-0 h-40 opacity-20 group-hover:opacity-40 transition object-contain">
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

    <section id="services" class="py-32 bg-gray-50 border-y border-gray-100">
        <div class="container mx-auto px-6 lg:px-16">
            <h3 class="text-4xl font-black uppercase tracking-tighter mb-20">Layanan Strategis</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach($services as $s)
                <div class="p-8 bg-white rounded-[2.5rem] shadow-sm hover:shadow-xl transition-all group border border-transparent hover:border-yellow-400">
                    <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-yellow-400 transition-colors">
                        <i class="fas {{ $s->icon ?? 'fa-concierge-bell' }} text-2xl text-gray-400 group-hover:text-black"></i>
                    </div>
                    <h4 class="font-black text-sm uppercase mb-3">{{ $s->title }}</h4>
                    <p class="text-gray-500 text-xs leading-relaxed">{{ $s->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="toko" class="py-32 bg-white overflow-hidden">
    <h3 class="text-4xl font-black uppercase text-center mb-16">Premium Products</h3>
    <div class="flex overflow-hidden py-10">
        <div class="animate-marquee whitespace-nowrap">
            {{-- Hapus .concat($featuredProducts) agar tidak double --}}
            @foreach($featuredProducts as $p)
            <div class="mx-6 w-72 bg-white rounded-[3rem] shadow-xl border border-gray-100 overflow-hidden hover:border-yellow-400 transition-all inline-block whitespace-normal align-top">
                <div class="aspect-[3/4] bg-gray-50">
                    <img src="{{ Storage::url($p->image) }}" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/400x600?text=Produk'">
                </div>
                <div class="p-8 text-center">
                    <h6 class="font-black text-sm uppercase mb-2">{{ $p->name }}</h6>
                    <span class="text-yellow-600 font-bold text-[10px] tracking-widest uppercase italic">Official Product</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

    <section id="team" class="py-32 bg-gray-50">
        <div class="container mx-auto px-6 lg:px-16 text-center">
            <h3 class="text-4xl font-black uppercase mb-20 tracking-tighter">Professional Team</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                @foreach($teams as $t)
                <div class="group">
                    <div class="relative overflow-hidden rounded-[3.5rem] aspect-[3/4] mb-6 shadow-2xl bg-gray-200">
                        <img src="{{ Storage::url($t->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-1000">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 p-8 flex items-end justify-center">
                            <div class="flex space-x-4">
                                @if($t->instagram_url)
                                    <a href="{{ $t->instagram_url }}" target="_blank" class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center text-black hover:bg-white transition shadow-lg"><i class="fab fa-instagram"></i></a>
                                @endif
                                @if($t->linkedin_url)
                                    <a href="{{ $t->linkedin_url }}" target="_blank" class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center text-black hover:bg-white transition shadow-lg"><i class="fab fa-linkedin-in"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <h4 class="font-black text-xl uppercase tracking-tighter text-gray-900">{{ $t->name }}</h4>
                    <p class="text-yellow-600 font-bold text-[11px] uppercase tracking-[0.2em] mt-1">{{ $t->position }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="gallery" class="py-32 bg-white">
        <div class="container mx-auto px-6 lg:px-16">
            <h3 class="text-4xl font-black uppercase text-center mb-16">Galeri Kegiatan</h3>
            <div class="gallery-grid">
                @foreach($galleries as $g)
                <div class="gallery-item overflow-hidden rounded-[2rem] shadow-lg group relative">
                    <img src="{{ Storage::url($g->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-500 flex items-end p-6">
                        <p class="text-white text-[10px] font-black uppercase tracking-widest">{{ $g->title }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    </section>

    <section id="articles" class="py-32 bg-white">
    <div class="container mx-auto px-6 lg:px-16">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div class="max-w-xl">
                <h6 class="text-yellow-500 font-black text-xs uppercase tracking-[0.5em] mb-4">Journal & News</h6>
                <h3 class="text-4xl font-black uppercase tracking-tighter leading-none text-gray-900">
                    Latest <span class="text-yellow-500 italic">Insights</span>
                </h3>
            </div>
            <div class="h-px flex-grow bg-gray-100 mb-4 hidden md:block mx-10"></div>
            <a href="#" class="text-[10px] font-black uppercase tracking-widest border-b-2 border-yellow-400 pb-2 hover:text-yellow-500 transition">View All Posts</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach($articles as $article)
            <article class="group cursor-pointer">
                <div class="relative overflow-hidden rounded-[2.5rem] aspect-video mb-6 shadow-sm">
                    <img src="{{ Storage::url($article->thumbnail) }}" 
     class="w-full h-full object-cover group-hover:scale-105 transition duration-700" 
     alt="{{ $article->title }}">
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur px-4 py-2 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm">
                            {{ $article->category->name ?? 'Update' }}
                        </span>
                    </div>
                </div>
                <div class="px-2">
                    <span class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">
                        {{ $article->created_at->format('M d, Y') }}
                    </span>
                    <h4 class="text-xl font-black uppercase tracking-tighter mt-3 mb-4 group-hover:text-yellow-600 transition">
                        {{ $article->title }}
                    </h4>
                    <p class="text-gray-500 text-sm leading-relaxed line-clamp-2 mb-6">
                        {{ Str::limit(strip_tags($article->content), 100) }}
                    </p>
                    <div class="flex items-center space-x-2 text-black group-hover:translate-x-3 transition-transform duration-500">
                        <span class="text-[10px] font-black uppercase tracking-widest">Read Story</span>
                        <i class="fas fa-arrow-right text-xs text-yellow-500"></i>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>


    <section class="py-24 bg-gray-50 border-t border-gray-100">
    <div class="container mx-auto px-6 text-center">
        <h6 class="text-[9px] font-black uppercase tracking-[0.5em] text-gray-400 mb-12">Our Strategic Partners</h6>
        
        <div class="flex flex-wrap justify-center items-center gap-12 md:gap-20 opacity-40 grayscale hover:grayscale-0 transition-all duration-700">
            @foreach($partners as $partner)
                <div class="h-10 w-auto group">
                    <img src="{{ Storage::url($partner->logo) }}" 
                         alt="{{ $partner->name }}" 
                         class="h-full w-auto object-contain filter transition duration-500"
                         title="{{ $partner->name }}">
                </div>
            @endforeach
        </div>
    </div>
</section>
    

    <footer class="bg-black text-white pt-32 pb-12 relative overflow-hidden">
    <div class="absolute top-0 right-0 opacity-10 pointer-events-none uppercase italic font-black text-[15vw] leading-none -mr-10 -mt-10">PERISAI</div>
    <div class="container mx-auto px-6 lg:px-16 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-20 mb-20">
            <div>
                <img src="{{ asset('assets/img/logo-perisai.png') }}" class="h-12 mb-8">
                <p class="text-gray-500 text-sm leading-relaxed mb-8">Membangun ekosistem industri yang berintegritas dan memberdayakan masyarakat di seluruh pelosok Indonesia.</p>
                
                <div class="flex items-center space-x-5">
                    <a href="https://instagram.com/username_kamu" target="_blank" class="w-10 h-10 rounded-full border border-gray-800 flex items-center justify-center text-gray-500 hover:text-white hover:border-yellow-400 hover:bg-yellow-400/10 transition-all duration-500">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                    <a href="https://youtube.com/@username_kamu" target="_blank" class="w-10 h-10 rounded-full border border-gray-800 flex items-center justify-center text-gray-500 hover:text-white hover:border-yellow-400 hover:bg-yellow-400/10 transition-all duration-500">
                        <i class="fab fa-youtube text-lg"></i>
                    </a>
                    <a href="https://tiktok.com/@username_kamu" target="_blank" class="w-10 h-10 rounded-full border border-gray-800 flex items-center justify-center text-gray-500 hover:text-white hover:border-yellow-400 hover:bg-yellow-400/10 transition-all duration-500">
                        <i class="fab fa-tiktok text-lg"></i>
                    </a>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-10">
                <div>
                    <h5 class="text-yellow-400 font-black text-[10px] uppercase tracking-widest mb-6">Navigation</h5>
                    <ul class="text-gray-500 text-[11px] font-bold space-y-4 uppercase tracking-widest">
                        <li><a href="#" class="hover:text-white transition">Home</a></li>
                        <li><a href="#about" class="hover:text-white transition">About</a></li>
                        <li><a href="#units" class="hover:text-white transition">Units</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-yellow-400 font-black text-[10px] uppercase tracking-widest mb-6">Support</h5>
                    <ul class="text-gray-500 text-[11px] font-bold space-y-4 uppercase tracking-widest">
                        <li><a href="#" class="hover:text-white transition">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition">Privacy</a></li>
                    </ul>
                </div>
            </div>

            <div class="bg-gray-900/50 p-8 rounded-[2.5rem] border border-gray-800">
                <h5 class="text-white font-black text-xs uppercase mb-4">PT. PERISAI ASSALAM INDONESIA</h5>
                <p class="text-gray-400 text-xs leading-relaxed italic mb-6">Kemirombo, Wonosobo. Menghadirkan kualitas industri tingkat dunia.</p>
                <a href="mailto:info@perisaiassalam.id" class="text-yellow-400 text-[10px] font-black uppercase border-b border-yellow-400 pb-1">Say Hello</a>
            </div>
        </div>

        <div class="pt-12 border-t border-gray-900 text-center flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-[9px] text-gray-700 uppercase tracking-[0.5em] font-bold italic">Copyright &copy; 2026 PT. PERISAI ASSALAM INDONESIA</p>
            <div class="flex items-center space-x-2 text-gray-800 text-[8px] font-black uppercase tracking-widest">
                <span>Designed with Excellence</span>
                <i class="fas fa-shield-alt text-yellow-900"></i>
            </div>
        </div>
    </div>
</footer>
</body>
</html>