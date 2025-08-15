@php
    $userRole = Auth::user()->role;
    $redirectUrl = 'detail-kegiatan';

switch ($userRole){
    //Admin
    case 1:
    $redirectUrl = 'admin.detail-kegiatan';
    break;
    //Pembina
    case 2:
    $redirectUrl = 'pembina.detail-kegiatan';
    break;

    default:
    $redirectUrl = 'anggota.detail-kegiatan';
    break;

}
@endphp

<x-app-layout></x-app-layout>
<div class="p-4 sm:ml-64">
   <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
          <section>
              <div class="container mx-auto pt-5">
                  <div class="my-4 bg-dasar2 rounded-lg text-white text-center py-8 leading-tight Berita">
                      <h2 class="font-bold text-[32px] ">Berita Kegiatan</h2>
                      <p>Ambalan KH. Ahmad Dachlan dan Siti Aisiyah</p>
                  </div>
                  
                  <div class="mt-8 bg-slate-200 grid grid-cols-12 p-4 gap-1">
                      @foreach ($data as $kegiatan)
                          <div class="relative my-2 mx-auto col-span-12 md:col-span-6 lg:col-span-4 bg-white h-[500px] sm:h-[540px] rounded-lg">
                              <div class="m-4 rounded-xl overflow-auto">
                                  <img class="w-full h-full object-cover rounded-xl" src="/kegiatan/{{ $kegiatan->images }}" alt="{{ $kegiatan->judulkeg }}">
                              </div>
                              <h2 class="m-4 font-bold mt-8">{{ $kegiatan->judulkeg }}</h2>
                              
                              
                                      <h4 class="mx-4 font-bold">Penulis : {{ $kegiatan->penulis }}</h4>
          
          
                              <h4 class="mx-4 font-normal">Ambalan : {{ $kegiatan->ambalan }}</h4>
                              <h4 class="mx-4 font-light mb-4">Tanggal Kegiatan : {{ $kegiatan->tanggalkeg }}</h4>
                              <a href="/admin/kegiatan/{{ $kegiatan->slug }}" class="absolute bottom-3 right-3 text-center bg-dasar2 rounded-xl text-white p-2 font-semibold mt-4 hover:bg-slate-600 focus-scale-95 transition-all duration-200 ease-out">Selengkapnya</a>
                          </div>
                      @endforeach
                  </div>
              </div>
          </section>
      
   </div>
</div>

