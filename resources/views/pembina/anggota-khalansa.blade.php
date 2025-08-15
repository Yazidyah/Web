<x-app-layout></x-app-layout>


<div class="container mx-auto text-center pt-7">
                <h1 class="font-bold text-[32px] pt-7 pb-7 ">Anggota Khalansa</h1>
                 <form action="{{url('cari_anggota')}}" method="get">
                    @csrf 
                    <input type="search" class="mx-2 rounded-xl bg-dasar placeholder:font-medium w-[60dvh]" name="search" placeholder="Cari Anggota">
                    <button type="submit" class="my-1 py-3 px-6 bg-dasar2 rounded-xl text-white font-medium hover:bg-dasar hover:text-dasar2 pointer-events-auto" value="search">submit</button>
                 </form>
                 <div class="container mx-auto flex justify-center items-center relative overflow-x-auto shadow-md sm:rounded-lg my-6">
    <div class="w-full overflow-auto">
    {{$data->links()}}
        <table class="w-full min-w-full text-sm text-left text-gray-500 dark:text-gray-400 my-3">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center">No</th>
                    <th scope="col" class="px-6 py-3 text-center">Nama</th>
                    <th scope="col" class="px-6 py-3 text-center">Foto</th>
                    <th scope="col" class="px-6 py-3 text-center">Nomor Telepon</th>
                    <th scope="col" class="px-6 py-3 text-center">Jenis Kelamin</th>
                    <th scope="col" class="px-6 py-3 text-center">Kelas</th>
                    <th scope="col" class="px-6 py-3 text-center">Tahun Masuk MAN 1</th>
                    <th scope="col" class="px-6 py-3 text-center">Status</th>
                    <th scope="col" class="px-6 py-3 text-center">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $profile)
                <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                    <th scope="row" class="px-6 py-4 text-center font-medium text-gray-900 whitespace-nowrap dark:text-white">{{$profile->id}}</th>
                    <td class="px-6 py-4 text-center">{{$profile->fullname}}</td>
                    <td class="text-center w-[20dvh] px-2 py-2">
                        <img class="w-full shadow-2xl object-fill overflow-hidden items-center rounded-md" src="/anggota/{{ $profile->images }}">
                    </td>
                    <td class="px-6 py-4 text-center">{{$profile->phone}}</td>
                    <td class="px-6 py-4 text-center">{{$profile->gender}}</td>
                    @if ($profile->fixingProfile)
                    <td class="px-6 py-4 text-center">{{$profile->fixingProfile->kelas}}</td>
                    <td class="px-6 py-4 text-center">{{$profile->fixingProfile->tahun_masuk}}</td>
                    <td class="px-6 py-4 text-center">{{$profile->fixingProfile->Tingkatan}}</td>
                    @endif
                    
                    
                    <td class="px-6 py-4 text-center flex gap-1 items-center">
                        <a href="/pembina/anggota-khalansa/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Detail</a>
                        <a href="/pembina/tamuambalan/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Tamu Ambalan</a>
                <a href="/pembina/calonpenegak/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Calon Penegak</a>
                <a href="/pembina/penegakbantara/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Penegak Bantara</a>
                <a href="/pembina/penegaklaksana/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Penegak Laksana</a>
                <a href="/pembina/penegakgaruda/{{$profile->id}}" class="px-4 py-2 bg-dasar2 text-white font-medium rounded-lg hover:bg-dasar hover:text-dasar2">Penegak Garuda</a>
                </td>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div>
    
</div>
</div>
