<x-app-layout></x-app-layout>
<div class="p-4 sm:ml-64">
   <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
   
       <section>
       <div class="container mx-auto text-center pt-7">
               <div class="my-4 bg-dasar2 text-white text-center py-8 Berita">
                   <h2 class="font-bold text-xl">PRESTASI</h2>
                   <p class="text-lg">Ambalan KH. Ahmad Dachlan dan Siti Aisiyah</p>
               </div>
                    {{$data->links()}}

                   <h1  class="font-bold text-2xl pt-7 pb-7 hover:underline "></h1>
        
               <table class="mx-auto w-3/4 text-sm text-left rtl:text-right text-gray-500 my-3">
        <thead class="text-xs uppercase bg-dasar2 text-white ">
            <tr>
                <th scope="col" class="px-6 py-3 text-center">
                    No
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Nama
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Nomor Telepon
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Email
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Jenis Kelamin
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Alasan Bertahan di KHALANSA
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Tahun Masuk MAN 1
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Aksi
                </th>
                
                
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $prestasi)
            
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$prestasi->id}}
                </th>
                <td class="px-6 py-4 text-center">
                    {{$prestasi->kegiatan}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$prestasi->tempatkeg}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$prestasi->tingkat}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$prestasi->tahunkeg}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$prestasi->juara}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$prestasi->kategori}}
                </td>
                <td class="px-6 py-4 text-center ">
                <a href="/admin/admin-pembina/{{$prestasi->id}}" class="px-4 py-2 bg-dasar text-dasar2 font-medium rounded-lg hover:bg-dasar2 hover:text-dasar">Detail</a>
                </td>
                
                
            </tr>
            @endforeach
        </tbody>
    </table>
        </div>
    </section>
    </div>
</div>

               