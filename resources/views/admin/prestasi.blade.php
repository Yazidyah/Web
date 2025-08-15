<x-app-layout></x-app-layout>
<div class="p-4 sm:ml-64">
   <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
   <section>
        <div class="container mx-auto pt-5">
            <div class="my-4 bg-dasar2 text-white text-center py-8 Berita">
                <h2 class="font-bold text-xl">PRESTASI</h2>
                <p class="text-lg">Ambalan KH. Ahmad Dachlan dan Siti Aisiyah</p>
            </div>
            <div class="mx-auto overflow-auto container text-center pt-7" x-data="{tahun:true}">
                <button @click="tahun = !tahun" class="font-bold text-2xl pt-7 pb-7 hover:underline ">2023</button>
                 <div  x-show="tahun" >
            <div class="mx-auto w-full  grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar2 rounded-t-xl">
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">No</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Nama Kegiatan</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tempat</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tingkat</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tahun</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase col-span-2">Prestasi</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase">Juara</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase">Kategori</h1>
            </div>
            <div class="mx-auto w-full  grid grid-cols-7 py-3 px-1 grid-flow-col gap-2 items-center text-center bg-dasar">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base mt-2">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">SDN Curug 3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2023</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Juara Umum</h1>
            </div>
            <div class="mx-auto w-full  grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">SDN Curug 3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2023</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Juara Umum</h1>
            </div>
            <div class="mx-auto w-full  grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">SDN Curug 3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2023</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Dai</h1>
            </div>
            <div class="mx-auto w-full  grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">4</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">SDN Curug 3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2023</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Dai</h1>
            </div>
            <div class="mx-auto w-full  grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar rounded-b-xl">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">5</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">SDN Curug 3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2023</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Be Number One</h1>
            </div>
        </div>
        </div>
        <div class="mx-auto overflow-auto container text-center " x-data="{tahun2:true}">
            <button @click="tahun2 = !tahun2" class="font-bold text-2xl pt-7 pb-4 hover:underline">2022</button>
             <div  x-show="tahun2" >
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar2  rounded-t-xl">
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">No</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Nama Kegiatan</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tempat</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tingkat</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tahun</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase col-span-2">Prestasi</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase">Juara</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase">Kategori</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base mt-2">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Nasional</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Umum</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Juara Umum</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Nasional</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Pioneering Menara Pandang PA</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Nasional</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Vocal Group</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">4</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Nasional</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Harapan 1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Pioneering Menara Pandang PI</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">5</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">SDN Semeru 6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Desain Grafis</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">SDN Semeru 6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Be Number One</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">7</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">SDN Semeru 6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Desain Grafis</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">8</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">SDN Semeru 6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kaligrafi</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">9</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">SDN Semeru 6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Short Movie</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">10</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">SDN Semeru 6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Terfavorit</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Short Movie</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">11</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">SDN Semeru 6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Terfavorit</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Desain Grafis</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar  rounded-b-xl">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">12</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">SDN Semeru 6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Terbaik</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Administrasi</h1>
            </div>
            </div>
            </div>
            <div class="mx-auto overflow-auto container text-center " x-data="{tahun3:true}">
                <button @click="tahun3 = !tahun3" class="font-bold text-2xl pt-7 pb-4 hover:underline">2021</button>
                 <div  x-show="tahun3" >
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar2  rounded-t-xl">
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">No</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Nama Kegiatan</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tempat</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tingkat</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tahun</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase col-span-2">Prestasi</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase">Juara</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase">Kategori</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base mt-2">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Nasional</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Yel-yel</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Nasional</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Secret Code</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Nasional</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Favorite</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Scout Short Movie</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">4</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kata Seni dan Olahraga (KANIRA)</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kwartir Cabang Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Paduan Suara</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">5</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kwartir Ranting Bogor Barat</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Juara Umum</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kwartir Ranting Bogor Barat</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Vlog</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">7</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kwartir Ranting Bogor Barat</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Desain Grafis</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">8</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kwartir Ranting Bogor Barat</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2022</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kaligrafi Putra</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">9</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kwartir Ranting Bogor Barat</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kaligrafi Putri</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar  rounded-b-xl">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-xl font-base">10</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-xl font-base">Ramadhan Fest</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-xl font-base">Kwartir Ranting Bogor Barat</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-xl font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-xl font-base">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-xl font-base">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-xl font-base">Adzan</h1>
            </div>
            </div>
            </div>
            <div class="mx-auto overflow-auto container text-center" x-data="{tahun4:true}">
                <button @click="tahun4 = !tahun4" class="font-bold text-2xl pt-7 pb-4 hover:underline">2019</button>
                 <div  x-show="tahun4" >
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar2  rounded-t-xl">
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">No</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Nama Kegiatan</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tempat</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tingkat</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase row-span-2">Tahun</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase col-span-2">Prestasi</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase">Juara</h1>
                <h1 class=" text-white text-xs md:text-md lg:text-xl font-bold uppercase">Kategori</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base mt-2">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Se-Jawa Open</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2019</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Mini Pioneering Putra</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Se-Jawa Open</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2019</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Vocal Group</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Se-Jawa Open</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2019</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Rover Ranger Scout Adventure</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">4</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Se-Jawa Open</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">2019</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">3</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base ">Pangkalan Favorite</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">5</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Se-Jawa Open</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2019</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Harapan 1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Musabaqoh Syahril Quran</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">6</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Se-Jawa Open</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2019</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Harapan 2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Idola Penegak Nusantara</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">7</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Kompetisi Pramuka</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">MAN 2 Kota Bogor</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Se-Jawa Open</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2019</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Terbaik</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Administrasi</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar ">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">8</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Tunas 12</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Se-Jawa Barat & DKI Jakarta</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2019</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">1</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Scout Poetry Musicalization</h1>
            </div>
            <div class="mx-auto w-full grid grid-cols-7 py-3 grid-flow-col gap-2 items-center text-center bg-dasar  rounded-b-xl">
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">9</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Tunas 12</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Se-Jawa Barat & DKI Jakarta</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Ranting</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2021</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">2</h1>
                <h1 class=" text-dasar2 text-xs md:text-md lg:text-lg px-1 font-base">Scout Report</h1>
            </div>
        </div>
        </div>
        </div>
    </section>
      </div>
      

</div>
