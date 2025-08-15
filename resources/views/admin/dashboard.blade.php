<x-app-layout></x-app-layout>

<div class="p-4 sm:ml-64">
   <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
      <div class="my-4 bg-dasar2 rounded-lg text-white text-center py-8 leading-tight Berita">
                      <h2 class="font-bold text-[32px] ">Welcome to Admin Dashboard</h2>
                      <p>Ambalan KH. Ahmad Dachlan dan Siti Aisiyah</p>
                  </div>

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



      
   </div>
</div>
