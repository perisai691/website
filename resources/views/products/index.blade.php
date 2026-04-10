<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - PT Perisai Assalam Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 antialiased">

    <nav class="bg-white shadow-sm py-6">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-3">
                <img src="{{ asset('assets/img/logo-perisai.png') }}" class="h-10 w-auto">
                <span class="font-black text-xl uppercase tracking-tighter">Perisai <span class="text-yellow-500">Assalam</span></span>
            </a>
            <a href="/" class="text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-black">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
            </a>
        </div>
    </nav>

    <section class="bg-black py-20">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter mb-4">Official <span class="text-yellow-400 italic">Catalog</span></h1>
            <p class="text-gray-400 max-w-2xl mx-auto text-sm md:text-base">Jelajahi berbagai produk premium hasil industri dan kemitraan strategis PT Perisai Assalam Indonesia.</p>
        </div>
    </section>

    <section class="py-20">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($products as $p)
            <div class="group bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full">
                <div class="aspect-square bg-gray-100 relative overflow-hidden">
                    <img src="{{ Storage::url($p->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $p->name }}">
                    @if($p->is_featured)
                    <div class="absolute top-5 left-5 bg-yellow-400 text-black text-[8px] font-black uppercase px-3 py-1 rounded-full shadow-lg">Featured</div>
                    @endif
                </div>

                <div class="p-8 text-center flex flex-col flex-grow">
                    <h3 class="font-black text-lg uppercase tracking-tighter text-gray-900 mb-2">{{ $p->name }}</h3>
                    
                    <div class="text-gray-500 text-xs mb-6 line-clamp-3 italic flex-grow">
                        {!! $p->description ?? 'Produk unggulan PT Perisai Assalam Indonesia' !!}
                    </div>
                    
                    <div class="space-y-3">
                        @if($p->shopee_url)
                        <a href="{{ $p->shopee_url }}" target="_blank" 
                           class="inline-flex items-center justify-center space-x-2 bg-[#EE4D2D] text-white text-[10px] font-black uppercase px-8 py-3 rounded-full hover:bg-black transition-all w-full shadow-md">
                            <i class="fas fa-shopping-bag"></i>
                            <span>Beli di Shopee</span>
                        </a>
                        @endif

                        <a href="https://wa.me/6282242043921?text=Halo, saya tertarik dengan produk: {{ $p->name }}" 
                           class="inline-block bg-gray-100 text-gray-800 text-[10px] font-black uppercase px-8 py-3 rounded-full hover:bg-yellow-400 hover:text-black transition-all w-full border border-gray-200">
                           Tanya Detail (WA)
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        @if($products->isEmpty())
            <div class="text-center py-20">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-box-open text-3xl text-gray-300"></i>
                </div>
                <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Katalog sedang diperbarui</p>
            </div>
        @endif
    </div>
</section>

    <footer class="py-12 border-t border-gray-200 text-center">
        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.5em]">&copy; 2026 PT Perisai Assalam Indonesia</p>
    </footer>

</body>
</html>