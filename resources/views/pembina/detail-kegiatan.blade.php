<x-app-layout></x-app-layout>
<div class="container mx-auto bg-dasar outline outline-dasar2 rounded-lg my-4 p-4">
    <h1 class="font-bold text-center py-7 text-3xl text-dasar2">{{ $data->judulkeg }}</h1>
    <div class="rounded-xl overflow-hidden m-4 w-full md:w-1/2 mx-auto outline outline-white shadow-xl">
        <img class="w-full shadow-2xl object-cover rounded-xl" src="/kegiatan/{{ $data->images }}" alt>
    </div>
    <div class="px-4 md:px-6 py-4">
        <h4 class="mx-4 font-bold">Penulis : {{ $data->penulis }}</h4>
        <h4 class="mx-4 font-normal">Ambalan : {{ $data->ambalan }}</h4>
        <h4 class="mx-4 text font-light mt-2">Tanggal Kegiatan : {{ $data->tanggalkeg }}</h4>
        <h4 class="mx-4 text font-light mt-2 font-base">Rincian Kegiatan:</h4>
        <p class="mx-4 text font-light mb-4 flex text-justify">{{ $data->keterangan }}</p>
        <div class="flex justify-center">
            <a href="/pembina/kegiatan" class="text-center bg-dasar2 rounded-xl text-white p-2 font-semibold mt-8 hover:bg-slate-600 transition-all duration-200 ease-out">Kembali</a>
        </div>
    </div>
</div>
<x-footer-pbn></x-footer-pbn>

