<x-app-layout></x-app-layout>
<div class="p-4 sm:ml-64">
   <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
      <div class="container mx-auto text-center pt-7">
                <h1 @click="tahun = !tahun" class="font-bold text-[32px] pt-7 pb-7 ">Pembina Khalansa</h1>
                {{$pembina->links()}}
<div x-show="tahun" class="container mx-auto flex justify-center items-center relative overflow-x-auto shadow-md sm:rounded-lg my-6">
    <table class=" w-3/4 text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 my-3">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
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
                    Aksi
                </th>
                
                
            </tr>
        </thead>
        <tbody>
            @foreach ($pembina as $profile)
            
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$profile->id}}
                </th>
                <td class="px-6 py-4 text-center">
                    {{$profile->fullname}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$profile->phone}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$profile->email}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$profile->gender}}
                </td>
                @if ($profile->fixingPbn)
                <td class="px-6 py-4 text-center">
                    {{$profile->fixingPbn->alasan}}
                </td>
                <td class="px-6 py-4 text-center flex gap-1 items-center">
                <a href="/admin/deletepembina/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Delete</a>
                <a href="/admin/admin-pembina/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-dasar font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Detail</a>
                </td>
                @endif
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<div class="container mx-auto text-center pt-7">
                <h1 @click="tahun = !tahun" class="font-bold text-[32px] pt-7 pb-7 ">Anggota Khalansa</h1>
                {{$data->links()}} 
<div x-show="tahun" class="w-full overflow-x-auto   mx-auto flex  items-center relative shadow-md sm:rounded-lg my-6">
 
    <table class="w-full max-w-full rtl:justify-left text-sm text-left text-gray-500 dark:text-gray-400 my-3">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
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
                <th scope="col" class="w-[30px] whitespace-nowrap text-center">
                    Alasan Masuk KHALANSA
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Tahun Masuk MAN 1
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Tingkatan Sekarang
                </th>
                <th scope="col" class="px-6 py-3 text-center">
                    Aksi
                </th>
                
                
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $profile)
            
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{$profile->id}}
                </th>
                <td class="px-6 py-4 text-center">
                    {{$profile->fullname}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$profile->phone}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$profile->email}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$profile->gender}}
                </td>
                @if ($profile->fixingProfile)
                <td class=" text-center">
                    {{$profile->fixingprofile->alasan}}
                </td>
                <td class="px-6 py-4 text-center">
                    {{$profile->fixingprofile->tahun_masuk}}
                </td>
                <td class="px-6 py-4 text-center">
                {{$profile->fixingProfile->Tingkatan}}
                </td>
                <td class="px-6 py-4 text-center flex gap-1 items-center">
                <a href="/admin/deleteanggota/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Delete</a>
                <a href="/admin/detailanggota/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Detail</a>
                <a href="/admin/tamuambalan/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Tamu Ambalan</a>
                <a href="/admin/calonpenegak/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Calon Penegak</a>
                <a href="/admin/penegakbantara/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Penegak Bantara</a>
                <a href="/admin/penegaklaksana/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Penegak Laksana</a>
                <a href="/admin/penegakgaruda/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Penegak Garuda</a>
                </td>
                @endif
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
 
   </div>
</div>

