<x-app-layout></x-app-layout>
<section>
        <div class=" mx-auto items-center mt-10 justify-center" data-flickity>
            @foreach ($data as $image)
            <div class="w-3/4 mx-10"><img class="mx-auto w-full h-full shadow-2xl object-fill overflow-hidden items-center rounded-xl" src="/carousel/{{$image->images}}"></div>
            @endforeach
        </div>
        <div class="text-center font-bold mt-20"><h1 class="font-poppins text-3xl">MOTTO KAMI</h1></div>
        <div class="mx-auto items-center mt-10 justify-center w-3/4" data-flickity>
            <h1 class=" shadow-xl carousel-cell font-bold mx-20 flex justify-center items-center text-center text-base lg:text-2xl text-white bg-dasar2">SATYAKU KU DARMAKAN DARMAKU KU BAKTIKAN</h1>
            <h1 class=" shadow-xl carousel-cell font-bold mx-20 flex justify-center items-center text-center text-base lg:text-2xl text-white bg-dasar2 ">GALANG SATYA DHARMA BAWA BAKTI HING BUMI PERTIWI</h1>
            <h1 class=" shadow-xl carousel-cell font-bold mx-20 flex justify-center items-center text-center text-base lg:text-2xl text-white bg-dasar2 ">WE ARE SCOUT BUT WE ARE MOSLEM</h1>
            <h1 class=" shadow-xl carousel-cell font-bold mx-20 flex justify-center items-center text-center text-base lg:text-2xl text-white bg-dasar2 ">ABDIKU ABADI</h1>
        </div>
    </section>
<x-logo-ambalan></x-logo-ambalan>
<x-donate></x-donate>
<x-footer-pbn></x-footer-pbn>
