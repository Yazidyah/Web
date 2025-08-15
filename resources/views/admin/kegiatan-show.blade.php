<x-app-layout></x-app-layout>
<div class="p-4 sm:ml-64">
   <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
      <div class="container mx-auto text-center pt-7">
                <h1 @click="tahun = !tahun" class="font-bold text-[32px] pt-7 pb-7 ">Kegiatan Khalansa</h1>
                 {{$data->links()}} 
<div x-show="tahun" class="container mx-auto flex justify-center items-center relative overflow-x-auto shadow-md sm:rounded-lg my-6">
    <table class="block items-centerfull justify-center w- text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 my-3">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-4 text-center">
                    No
                </th>
                <th scope="col" class="w-[30px] whitespace-nowrap text-center">
                    Nama Kegiatan
                </th>
                <th scope="col" class="px-6 py-4 text-center">
                    Penulis
                </th>
                <th scope="col" class="px-6 py-4 text-center">
                    Ambalan
                </th>
                <th scope="col" class="px-6 py-4 text-center">
                    Tanggal
                </th>
                <th scope="col" class=" text-center w-[20dvh]">
                    Foto
                </th>
                <th scope="col" class="px-6 py-4 text-center">
                    Keterangan
                </th>
                <th scope="col" class="px-6 py-4 text-center">
                    Action
                </th>
                
                
                
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $profile)
            
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$loop->iteration}}
                </th>
                <td class="text-center w-[30px] whitespace-nowrap">
                    {{$profile->judulkeg}}
                </td>
                <td class="text-center px-6 py-4">
                    {{$profile->penulis}}
                </td>
                <td class="text-center w-[30px] whitespace-nowrap">
                    {{$profile->ambalan}}
                </td>
                <td class="text-center w-[30px] whitespace-nowrap">
                    {{$profile->tanggalkeg}}
                </td>
                <td class="text-center w-[20dvh] px-2 py-2">
                <img class="w-full shadow-2xl object-fill overflow-hidden items-center" src="/kegiatan/{{ $profile->images }}" alt>
                </td>
                <td class="px-6 py-4 ">
                    {{$profile->keterangan}}
                </td>
                <td class="px-6 py-4 flex gap-1">
                <a href="/admin/delete/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-dasar font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Delete</a>
                </td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

