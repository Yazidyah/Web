<x-app-layout></x-app-layout>
<div class="p-4 sm:ml-64">
   <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">

<div class="container mx-auto mt-10 p-4 bg-white shadow-md rounded-lg max-w-4xl">
    <div class="flex flex-col items-center space-y-4">
        <img class="w-[20dvh] rounded-xl" src="/anggota/{{ $profile->images }}" alt="Profile Image">
        <h1 class="font-bold text-center text-3xl">{{ $profile->fullname }}</h1>
        <h1 class="font-bold text-center text-xl">{{ $profile->email }} | {{ $profile->phone }} | {{$profile->dom}}</h1>
    </div>
    
    <div class="mt-6">
        <h1 class="font-bold text-lg">Jenis Kelamin :</h1>
        <h1 class="ml-4">{{ $profile->gender }}</h1>
    </div>

    <div class="mt-4">
        <h1 class="font-bold text-lg">Riwayat Pendidikan :</h1>
        <ul class="ml-4 list-disc list-inside">
            @if($profile->namesch1)
                <li>{{ $profile->namesch1 }} | {{ $profile->domsch1 }} | {{ $profile->thsch1 }}</li>
            @endif
            @if($profile->namesch2)
                <li>{{ $profile->namesch2 }} | {{ $profile->domsch2 }} | {{ $profile->thsch2 }}</li>
            @endif
            @if($profile->nameschfo1)
                <li>{{ $profile->nameschfo1 }} | {{ $profile->domschfo1 }} | {{ $profile->thschfo1 }}</li>
            @endif
            @if($profile->nameschfo2)
                <li>{{ $profile->nameschfo2 }} | {{ $profile->domschfo2 }} | {{ $profile->thschfo2 }}</li>
            @endif
        </ul>
    </div>

    <div class="mt-4">
        <h1 class="font-bold text-lg">Alamat Lengkap :</h1>
        <h1 class="ml-4">{{ $profile->address }}</h1>
    </div>

    <div class="mt-4">
        <h1 class="font-bold text-lg">Nama Orang Tua</h1>
        <h1 class="ml-4">Ayah : {{ $profile->namef }}</h1>
        <h1 class="ml-4">Ibu : {{ $profile->namem }}</h1>
    </div>
    
    <div class="mt-4">
        <h1 class="font-bold text-lg">Kepramukaan</h1>
        <h1 class="ml-4">Siaga : {{ $profile->scoutProfile->siaga_cb1 }} | {{ $profile->scoutProfile->siaga_cb2 }} | {{ $profile->scoutProfile->siaga_cb3 }} | {{ $profile->scoutProfile->siaga_cb4 }}</h1>
        <h1 class="ml-4">Penggalang : {{ $profile->scoutProfile->penggalang_RM }} | {{ $profile->scoutProfile->penggalang_cb2 }} | {{ $profile->scoutProfile->penggalang_cb3 }} | {{ $profile->scoutProfile->penggalang_cb4 }}</h1>
    </div>

    <div class="mt-4">
        <h1 class="font-bold text-lg">Alasan Masuk Khalansa :</h1>
        <p class="ml-4 mb-2">{{ $profile->fixingProfile->alasan }}</p>
    </div>

    <div class="flex justify-center mt-8">
        <a href="/admin/anggota-khalansa" class="text-center bg-dasar2 rounded-xl text-white px-4 py-2 font-semibold hover:bg-slate-600 transition-all duration-200 ease-out">Kembali</a>
    </div>
</div>
</div>
</div>
        