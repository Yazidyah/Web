<x-app-layout></x-app-layout>
<div class="p-4 sm:ml-64">
   <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
   <h1 @click="tahun = !tahun" class="font-bold text-[32px] pt-7 pb-7 ">Data Carousel</h1>

<div x-show="tahun" class="container mx-auto flex justify-center items-center relative overflow-x-auto shadow-md sm:rounded-lg my-6">
    <table class=" w-3/4 text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 my-3">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3 text-center">
                    No
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Judul Carousel
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Foto/Banner
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                Action
                </th>
                
                
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $images)
            
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                <th scope="row" class="px-6 py-4 text-center font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$images->id}}
                </th>
                <td class="px-6 py-4 text-center">
                    {{$images->judulcarousel}}
                </td>
                <td class="text-center w-[20dvh] px-2 py-2">
                    <img class="w-full shadow-2xl object-fill overflow-hidden items-center rounded-md" src="/carousel/{{$images->images}}">
                </td>
                <td class="px-6 py-4 text-center ">
                <a href="/admin/deletecarousel/{{$images->id}}" class="px-4 py-2 bg-dasar2 text-dasar font-medium rounded-lg hover:bg-red-600 hover:font-bold">Delete</a>
                </td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
