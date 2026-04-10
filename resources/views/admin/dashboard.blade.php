@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-10">
    <div>
        <h2 class="text-3xl font-black uppercase tracking-tighter">Dashboard</h2>
        <p class="text-gray-500 text-sm">Selamat datang kembali, Admin Perisai Assalam.</p>
    </div>
    <div class="flex items-center space-x-4">
        <span class="text-xs font-bold uppercase tracking-widest text-gray-400">{{ date('d M Y') }}</span>
        <div class="w-10 h-10 bg-yellow-400 rounded-full flex items-center justify-center font-black">A</div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 hover:border-yellow-400 transition">
        <h6 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Total Unit</h6>
        <p class="text-4xl font-black">02</p>
    </div>
    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
        <h6 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Layanan</h6>
        <p class="text-4xl font-black">{{ count($services) ?? 0 }}</p>
    </div>
</div>
@endsection