

<x-register>
  
<div class="container pt-10 mx-auto px-12 lg:px-32">
    <form method="post" action="{{ route('register') }}" id="multiStepForm" enctype="multipart/form-data">
    @csrf
    <!-- Step 1 - Daftar Akun-->
<div class="step">
        <!-- Name -->
        <div class ="py-2 items-center justify-center">
            <x-reg-input-label for="name" :value="__('Username')" />
            <x-reg-input-text id="name" class="block mt-1 w-full" type="text" name="name" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-reg-input-label for="email" :value="__('Email')" />
            <x-reg-input-text id="email" class="block mt-1 w-full" type="email" name="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-reg-input-label for="password" :value="__('Password')" />
            <x-reg-input-text id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-reg-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-reg-input-text id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
    </div>
    <!-- Step 2 - Data Diri-->
<div class="step hidden">
    <div class="flex w-3/4 items-center justify-center border-2 border-dasar2 rounded-lg py-2 gap-2 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                  </svg>
                <h1 class=" block text-xs lg:text-base items-center text-center justify-center font-semibold">Peringatan : Isi Data Diri Anda yang Sebenar-benarnya.</h1>
            </div>
        <h1 class="font-semibold py-2 ">Informasi Pribadi</h1>
    <div class="md:flex gap-3 w-full">
        <div class="md:grid flex flex-col grid-cols-4 grid-rows-5 gap-4 py-2 w-full">
                    <!-- Nama Lengkap -->
                    <div class="items-center justify-center col-span-4">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="fullname" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="fullname" required autofocus autocomplete="fullname" placeholder="Nama Lengkap" />
                                <x-input-error :messages="$errors->get('fullname')" class="mt-2" />
                            </div>
                    </div>

                    <!-- Alamat Email -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                 <x-reg-input-text id="email" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="email" name="email" required autofocus autocomplete="email" placeholder="Alamat Email" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="phone" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="tel" name="phone" required autofocus autocomplete="phone" placeholder="Nomor Telepon" />
                                <x-input-error :messages="$errors->get('Nomor Telepon')" class="mt-2" />
                            </div>
                    </div>
                    
                    <!-- Golongan Darah -->
                <div class="items-center justify-center col-span-2">
                        <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                            <x-reg-input-text id="goldar" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="goldar" required autofocus autocomplete="goldar" placeholder="Golongan Darah" />
                            <x-input-error :messages="$errors->get('Golongan Darah')" class="mt-2" />
                        </div>
                </div>
                
                <!-- Tinggi Badan -->
                <div class="items-center justify-center">
                        <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                            <x-reg-input-text id="tb" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="number" name="tb" required autofocus autocomplete="tb" placeholder="Tinggi Badan" />
                            <x-input-error :messages="$errors->get('Tinggi Badan')" class="mt-2" />
                        </div>
                </div>
                
                <!-- Berat Badan -->
                <div class="items-center justify-center">
                        <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                            <x-reg-input-text id="bb" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="number" name="bb" required autofocus autocomplete="bb" placeholder="Berat Badan" />
                            <x-input-error :messages="$errors->get('Berat Badan')" class="mt-2" />
                        </div>
                </div>
                
                <!-- Alamat Rumah -->
                <div class="items-center justify-center row-span-2 col-span-2">
                        <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                            <x-reg-input-text id="address" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="address" required autofocus autocomplete="address" placeholder="Alamat Rumah" />
                            <x-input-error :messages="$errors->get('Alamat')" class="mt-2" />
                        </div>
                </div>
                
                <!-- Kode Pos -->
            <div class="items-center justify-center col-span-2">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="kodpos" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="number" name="kodpos" required autofocus autocomplete="kodpos" placeholder="Kode Pos" />
                        <x-input-error :messages="$errors->get('Kode Pos')" class="mt-2" />
                    </div>
            </div>
            
            <!-- Kota/Kab -->
            <div class="items-center justify-center col-span-2">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="dom" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="dom" required autofocus autocomplete="dom" placeholder="Kota/Kab" />
                        <x-input-error :messages="$errors->get('Kota/Kab')" class="mt-2" />
                    </div>
            </div>
        </div>

        <div class="md:grid flex flex-col grid-cols-4 grid-rows-5 gap-4 py-2 w-full">
        <div class="items-center justify-center col-span-2">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="agama" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="agama" required autofocus autocomplete="agama" placeholder="Agama" />
                        <x-input-error :messages="$errors->get('Agama')" class="mt-2" />
                    </div>
        </div>
        
        <div class="items-center justify-center flex gap-2 col-span-2">
                    <p>Jenis Kelamin:</p>
                    <div class="items-center justify-center gap-2 flex">
                        <label class="text-xs"><input type="radio" name="gender" value="Laki-laki" required> Laki - laki</label>
                        <label class="text-xs"><input type="radio" name="gender" value="Perempuan" > Perempuan</label>
                    </div>
        </div>

        <div class="items-center justify-center col-span-4 row-span-3">
    <div class="flex items-center justify-center w-full h-full">
        <label id="dropzone-label" for="images" class="flex flex-col items-center justify-center w-full h-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50  dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
            <div id="dropzone-content" class="flex flex-col items-center justify-center py-5 ">
                <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                </svg>
                <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
            </div>
            <input id="images" name="images" type="file" class="hidden" onchange="handleFileUpload(event)" />
        </label>
    </div>
</div>

<script>
function handleFileUpload(event) {
    const file = event.target.files[0];
    if (file) {
        const dropzoneContent = document.getElementById('dropzone-content');
        dropzoneContent.innerHTML = `
            <svg class="w-8 h-8 mb-4 text-green-500 dark:text-green-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13h10m-5 0V5m0 0L7 7m3-2 3 2"/>
            </svg>
            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">File uploaded</span></p>
            <p class="text-xs text-gray-500 dark:text-gray-400">${file.name}</p>
        `;
        // Anda bisa menambahkan kelas untuk perubahan gaya jika diperlukan
        document.getElementById('dropzone-label').classList.add('uploaded');
    }
}
</script>
            <div class="items-center justify-center col-span-2">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="tlahir" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tlahir" required autofocus autocomplete="tlahir" placeholder="Tempat Lahir" />
                        <x-input-error :messages="$errors->get('Tempat lahir')" class="mt-2" />
                    </div>
            </div>
            <div class="items-center justify-center col-span-2">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="tglahir" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="date" name="tglahir" required autofocus autocomplete="tglahir" placeholder="Tanggal Lahir" />
                        <x-input-error :messages="$errors->get('Tanggal lahir')" class="mt-2" />
                    </div>
            </div>
        </div>

    </div>
    <div class="flex gap-3 justify-between">
    <div class="flex items-center justify-center flex-col">
    <h1 class="font-semibold py-2 ">Pendidikan Formal</h1>
    <div class="md:flex gap-3 w-full">
    <div class="md:grid flex flex-col grid-cols-3 gap-4 py-2 w-full">
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="namesch1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="namesch1" required autofocus autocomplete="namesch1" placeholder="Nama Sekolah" />
                        <x-input-error :messages="$errors->get('Nama Sekolah')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="domsch1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domsch1" required autofocus autocomplete="domsch1" placeholder="Kota/Kab" />
                        <x-input-error :messages="$errors->get('Kota/Kab')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="thsch1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="thsch1" required autofocus autocomplete="thsch1" placeholder="Tahun Lulus" />
                        <x-input-error :messages="$errors->get('Tahun Lulus')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="namesch2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="namesch2" required autofocus autocomplete="namesch2" placeholder="Nama Sekolah" />
                        <x-input-error :messages="$errors->get('Nama Sekolah')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="domsch2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domsch2" required autofocus autocomplete="domsch2" placeholder="Kota/Kab" />
                        <x-input-error :messages="$errors->get('Kota/Kab')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="thsch2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="thsch2" required autofocus autocomplete="thsch2" placeholder="Tahun Lulus" />
                        <x-input-error :messages="$errors->get('Tahun Lulus')" class="mt-2" />
                    </div>
                    </div>


            </div>
    </div>
    </div>
   
    <div class="flex items-center justify-center flex-col">
    <h1 class="font-semibold py-2 ">Pendidikan Non-Formal</h1>
    <div class="md:flex gap-3 w-full">
    <div class="md:grid flex flex-col grid-cols-3 gap-4 py-2 w-full">
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="nameschf1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="nameschf1" required autofocus autocomplete="nameschf1" placeholder="Nama Sekolah" />
                        <x-input-error :messages="$errors->get('Nama Sekolah')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="domschfo1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domschfo1" required autofocus autocomplete="domschfo1" placeholder="Kota/Kab" />
                        <x-input-error :messages="$errors->get('Kota/Kab')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="email" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="thschfo1" required autofocus autocomplete="thschfo1" placeholder="Tahun Lulus" />
                        <x-input-error :messages="$errors->get('Tahun Lulus')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="nameschfo2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="nameschfo2" required autofocus autocomplete="nameschfo2" placeholder="Nama Sekolah" />
                        <x-input-error :messages="$errors->get('Nama Sekolah')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="email" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domschfo2" required autofocus autocomplete="domschfo2" placeholder="Kota/Kab" />
                        <x-input-error :messages="$errors->get('Kota/Kab')" class="mt-2" />
                    </div>
                    </div>
                    <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="thschfo2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="thschfo2" required autofocus autocomplete="thschfo2" placeholder="Tahun Lulus" />
                        <x-input-error :messages="$errors->get('Tahun Lulus')" class="mt-2" />
                    </div>
                    </div>

                    </div>
    </div>
    </div>
    </div>
</div>
    <!-- Step 3 - Data Orang Tua-->
<div class="step hidden">
        <div  class="flex w-3/4 items-center justify-center border-2 border-dasar2 rounded-lg py-2 gap-2 mx-auto">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                  </svg>
                <h1 class=" block text-xs lg:text-base items-center text-center justify-center font-semibold">Peringatan : Isi Data yang Sebenar-benarnya.</h1>
        </div>
        <h1 class="font-semibold py-2 ">Informasi Orang Tua (Ayah)</h1>
        <div class="md:flex gap-3 w-full">
            <div class="md:grid flex flex-col grid-cols-4 grid-rows-5 gap-4 py-2 w-full">
                    <!-- Nama Lengkap -->
                    <div class="items-center justify-center col-span-4">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="namef" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="namef"  autofocus autocomplete="namef" placeholder="Nama Lengkap" />
                                <x-input-error :messages="$errors->get('Nama Lengkap')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Alamat Email -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="emailf" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="email" name="emailf"  autofocus autocomplete="emailf" placeholder="Alamat Email" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Golongan Darah -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="goldarf" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="goldarf"  autofocus autocomplete="goldarf" placeholder="Golongan Darah" />
                                <x-input-error :messages="$errors->get('goldarf')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Alamat Rumah -->
                    <div class="items-center justify-center row-span-3 col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="addressf" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="addressf"  autofocus autocomplete="addressf" placeholder="Alamat Rumah" />
                                <x-input-error :messages="$errors->get('addressf')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Nomor Telepon -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="phonef" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="tel" name="phonef"  autofocus autocomplete="phonef" placeholder="Nomor Telepon" />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Kode Pos -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="kodposf" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="number" name="kodposf"  autofocus autocomplete="kodposf" placeholder="Kode Pos" />
                                <x-input-error :messages="$errors->get('Kode Pos')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Kota/Kab -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="domf" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domf"  autofocus autocomplete="domf" placeholder="Kota/Kab" />
                                <x-input-error :messages="$errors->get('Kota/Kab')" class="mt-2" />
                            </div>
                    </div>
            </div>
            <div class="md:grid flex flex-col grid-cols-5 row-span-5 gap-4 py-2 w-full">
                    <!-- Agama -->
                    <div class="items-center justify-center col-span-5">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="agamaf" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="agamaf"  autofocus autocomplete="agamaf" placeholder="Agama" />
                                <x-input-error :messages="$errors->get('Agama')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Tempat Lahir -->
                    <div class="items-center justify-center col-span-3">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="tlahirf" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tlahirf"  autofocus autocomplete="tlahirf" placeholder="Tempat Lahir" />
                                <x-input-error :messages="$errors->get('Tempat Lahir')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Tanggal Lahir -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="tglahirf" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="date" name="tglahirf"  autofocus autocomplete="tglahirf" placeholder="Tanggal Lahir" />
                                <x-input-error :messages="$errors->get('Tanggal Lahir')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center col-span-5">
                        <h1 class="font-semibold py-2 ">Pendidikan Formal</h1>
                    </div>
                    <!-- Nama Institusi -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="nameschf1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="nameschf1"  autofocus autocomplete="nameschf1" placeholder="Nama Institusi" />
                                <x-input-error :messages="$errors->get('nameschf1')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Kota/Kab -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="domschf1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domschf1"  autofocus autocomplete="domschf1" placeholder="Kota/Kab" />
                                <x-input-error :messages="$errors->get('domschf1')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Tahun -->
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="thschf1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="thschf1"  autofocus autocomplete="thschf1" placeholder="Tahun" />
                                <x-input-error :messages="$errors->get('thscfh1')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Nama Institusi -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="schf2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="nameschf2"  autofocus autocomplete="schf2" placeholder="Nama Institusi" />
                                <x-input-error :messages="$errors->get('schf2')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Kota/Kab -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="domschf2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domschf2"  autofocus autocomplete="domschf2" placeholder="Kota/Kab" />
                                <x-input-error :messages="$errors->get('domschf2')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Tahun -->
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="thschf2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="thschf2"  autofocus autocomplete="thschf2" placeholder="Tahun" />
                                <x-input-error :messages="$errors->get('thschf2')" class="mt-2" />
                            </div>
                    </div>
            </div>
        </div>
        <h1 class="font-semibold py-2 ">Informasi Orang Tua (Ibu)</h1>
        <div class="md:flex gap-3 w-full">
            <div class="md:grid flex flex-col grid-cols-4 grid-rows-5 gap-4 py-2 w-full">
                    <!-- Nama Lengkap -->
                    <div class="items-center justify-center col-span-4">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="namem" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="namem"  autofocus autocomplete="namem" placeholder="Nama Lengkap" />
                                <x-input-error :messages="$errors->get('Nama Lengkap')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Alamat Email -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="emailm" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="email" name="emailm"  autofocus autocomplete="emailm" placeholder="Alamat Email" />
                                <x-input-error :messages="$errors->get('emailm')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Golongan Darah -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="goldarm" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="goldarm"  autofocus autocomplete="goldarm" placeholder="Golongan Darah" />
                                <x-input-error :messages="$errors->get('goldarm')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Alamat Rumah -->
                    <div class="items-center justify-center row-span-3 col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="addressm" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="addressm"  autofocus autocomplete="addressm" placeholder="Alamat Rumah" />
                                <x-input-error :messages="$errors->get('addressm')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Nomor Telepon -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="phonem" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="phonem"  autofocus autocomplete="phonem" placeholder="Nomor Telepon" />
                                <x-input-error :messages="$errors->get('phonem')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Kode Pos -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="kodposm" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="kodposm"  autofocus autocomplete="kodposm" placeholder="Kode Pos" />
                                <x-input-error :messages="$errors->get('kodposm')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Kota/Kab -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="domm" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domm"  autofocus autocomplete="domm" placeholder="Kota/Kab" />
                                <x-input-error :messages="$errors->get('domm')" class="mt-2" />
                            </div>
                    </div>
            </div>
            <div class="md:grid flex flex-col grid-cols-5 row-span-5 gap-4 py-2 w-full">
                    <!-- Agama -->
                    <div class="items-center justify-center col-span-5">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="agamam" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="agamam"  autofocus autocomplete="agamam" placeholder="Agama" />
                                <x-input-error :messages="$errors->get('Agama')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Tempat Lahir -->
                    <div class="items-center justify-center col-span-3">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="tlahirm" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tlahirm"  autofocus autocomplete="tlahirm" placeholder="Tempat Lahir" />
                                <x-input-error :messages="$errors->get('tlahirm')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Tanggal Lahir -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="tglahirm" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="date" name="tglahirm"  autofocus autocomplete="tglahirm" placeholder="Tanggal Lahir" />
                                <x-input-error :messages="$errors->get('tglahirm')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center col-span-5">
                        <h1 class="font-semibold py-2 ">Pendidikan Formal</h1>
                    </div>
                    <!-- Nama Institusi -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="nameschm1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="nameschm1"  autofocus autocomplete="nameschm1" placeholder="Nama Institusi" />
                                <x-input-error :messages="$errors->get('nameschm1')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Kota/Kab -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="domschm1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domschm1"  autofocus autocomplete="domschm1" placeholder="Kota/Kab" />
                                <x-input-error :messages="$errors->get('domschm1')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Tahun -->
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="thschm1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="thschm1"  autofocus autocomplete="thschm1" placeholder="Tahun" />
                                <x-input-error :messages="$errors->get('thschm1')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Nama Institusi -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="nameschm2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="nameschm2"  autofocus autocomplete="nameschm2" placeholder="Nama Institusi" />
                                <x-input-error :messages="$errors->get('nameschm2')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Kota/Kab -->
                    <div class="items-center justify-center col-span-2">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="domschm2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="domschm2"  autofocus autocomplete="domschm2" placeholder="Kota/Kab" />
                                <x-input-error :messages="$errors->get('domschm2')" class="mt-2" />
                            </div>
                    </div>
                    <!-- Tahun -->
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                                <x-reg-input-text id="thschm2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="thschm2"  autofocus autocomplete="thschm2" placeholder="Tahun" />
                                <x-input-error :messages="$errors->get('thschm2')" class="mt-2" />
                            </div>
                    </div>
                </div>
        </div>
    </div>
    <!-- Step 4 - Kepramukaan-->
    <div class="step hidden">
    <h1 class="font-semibold py-2 ">Kepramukaan</h1>
    <div class="lg:flex gap-6 w-full">
                <div class="md:grid flex flex-col grid-cols-5 gap-4 py-2 w-full">
                    <div class="items-center justify-center">
                        <h1 class="flex items-center justify-start font-semibold">Siaga</h1>
                    </div>
                
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" name="siaga_cb1" id="siaga-cb1" class="mx-2 border-blue w-4 h-4 border bg-green-600 rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar2" value="Mula"></input>
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Mula</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" name="siaga_cb2" id="siaga-cb2" class="mx-2 border-blue w-4 h-4 border bg-green-600 rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar2" value="Bantu"></input>
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Bantu</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" name="siaga_cb3" id="siaga-cb3" class="mx-2 border-blue w-4 h-4 border bg-green-600 rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar2" value="Tata"></input>
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Tata</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" name="siaga_cb4" id="siaga-cb4" class="mx-2 border-blue w-4 h-4 border bg-green-600 rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar2" value="Garuda"></input>
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Garuda</h1>
                    </div>

            <div class="items-center justify-center">    
                <h1 class="h-full flex items-center justify-start font-medium text-sm">Tahun Lulus</h1>
            </div>
            
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tahunM" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tahunM" required autofocus autocomplete="tahunM" placeholder="Mula" />
                                <x-input-error :messages="$errors->get('TahunM')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tahunB" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tahunB" required autofocus autocomplete="tahunB" placeholder="Bantu" />
                                <x-input-error :messages="$errors->get('TahunB')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tahunT" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tahunT" required autofocus autocomplete="tahunT" placeholder="Tata" />
                                <x-input-error :messages="$errors->get('TahunT')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tahunG" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tahunG" required autofocus autocomplete="tahunG" placeholder="Garuda" />
                                <x-input-error :messages="$errors->get('TahunG')" class="mt-2" />
                            </div>
                    </div>

                    <div class="items-center justify-center">
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Jumlah Poin SKU</h1>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="jumlahM" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="jumlahM" required autofocus autocomplete="jumlahM" placeholder="Mula" />
                                <x-input-error :messages="$errors->get('JumlahM')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="jumlahB" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="jumlahB" required autofocus autocomplete="jumlahB" placeholder="Bantu" />
                                <x-input-error :messages="$errors->get('JumlahB')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="jumlahT" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="jumlahT" required autofocus autocomplete="jumlahT" placeholder="Tata" />
                                <x-input-error :messages="$errors->get('JumlahT')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="jumlahG" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="jumlahG" required autofocus autocomplete="jumlahG" placeholder="Garuda" />
                                <x-input-error :messages="$errors->get('JumlahG')" class="mt-2" />
                            </div>
                    </div>

                    <div class="items-center justify-center">
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Jumlah TKK</h1>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tkkm" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tkkM" required autofocus autocomplete="tkkm" placeholder="Mula" />
                                <x-input-error :messages="$errors->get('TKKM')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tkkb" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tkkB" required autofocus autocomplete="tkkb" placeholder="Bantu" />
                                <x-input-error :messages="$errors->get('TKKB')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tkkt" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tkkT" required autofocus autocomplete="tkkt" placeholder="Tata" />
                                <x-input-error :messages="$errors->get('TKKT')" class="mt-2" />
                            </div>
                    </div>
                    

                    <div class="items-center justify-center flex col-span-5">
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Kegiatan</h1>
                    </div>

                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="keg1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="keg1" required autofocus autocomplete="keg1" placeholder="Kegiatan Siaga" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="keg2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="keg2" required autofocus autocomplete="keg2" placeholder="Kegiatan Siaga" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="keg3" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="keg3" required autofocus autocomplete="keg3" placeholder="Kegiatan Siaga" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="keg4" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="keg4" required autofocus autocomplete="keg4" placeholder="Kegiatan Siaga" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="keg5" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="keg5" required autofocus autocomplete="keg5" placeholder="Kegiatan Siaga" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>
                </div>

                <div class="lg:flex gap-3 w-full">
                <div class="md:grid flex flex-col grid-cols-5 gap-4 py-2 w-full">
                <div class="items-center justify-center">
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Penggalang</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" id="penggalang_cb1" name="penggalang_cb1" class="mx-2 border-blue w-4 h-4 border bg-red-600 rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar2" value="Ramu"></input>
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Ramu</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" id="penggalang_cb2" name="penggalang_cb2" class="mx-2 border-blue w-4 h-4 border bg-red-600 rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar2" value="Rakit"></input>
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Rakit</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" id="penggalang_cb3" name="penggalang_cb3" class="mx-2 border-blue w-4 h-4 border bg-red-600 rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar2" value="Terap"></input>
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Terap</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" id="penggalang_cb4" name="penggalang_cb4" class="mx-2 border-blue w-4 h-4 border bg-red-600 rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar2" value="Garuda"></input>
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Garuda</h1>
                    </div>
                    <div class="items-center justify-center">    
                <h1 class="h-full flex items-center justify-start font-medium text-sm">Tahun Lulus</h1>
            </div>
            
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tahunRM" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tahunRM" required autofocus autocomplete="tahunRM" placeholder="Ramu" />
                                <x-input-error :messages="$errors->get('TahunRM')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tahunRK" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tahunRK" required autofocus autocomplete="tahunRK" placeholder="Rakit" />
                                <x-input-error :messages="$errors->get('TahunRK')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tahunTR" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tahunTR" required autofocus autocomplete="tahunTR" placeholder="Terap" />
                                <x-input-error :messages="$errors->get('TahunTR')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tahunpG" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tahunpG" required autofocus autocomplete="tahunpG" placeholder="Garuda" />
                                <x-input-error :messages="$errors->get('TahunpG')" class="mt-2" />
                            </div>
                    </div>

                    <div class="items-center justify-center">
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Jumlah Poin SKU</h1>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="jumlahRM" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="jumlahRM" required autofocus autocomplete="jumlahRM" placeholder="Ramu" />
                                <x-input-error :messages="$errors->get('JumlahRM')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="jumlahRK" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="jumlahRK" required autofocus autocomplete="jumlahRK" placeholder="Rakit" />
                                <x-input-error :messages="$errors->get('JumlahRK')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="jumlahTR" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="jumlahTR" required autofocus autocomplete="jumlahTR" placeholder="Terap" />
                                <x-input-error :messages="$errors->get('JumlahTR')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="jumlahG" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="jumlahG" required autofocus autocomplete="jumlahG" placeholder="Garuda" />
                                <x-input-error :messages="$errors->get('JumlahG')" class="mt-2" />
                            </div>
                    </div>

                    <div class="items-center justify-center">
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Jumlah TKK</h1>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tkkrm" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tkkrm" required autofocus autocomplete="tkkrm" placeholder="Ramu" />
                                <x-input-error :messages="$errors->get('TKKRM')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tkkrk" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tkkrk" required autofocus autocomplete="tkkrk" placeholder="Rakit" />
                                <x-input-error :messages="$errors->get('TKKRK')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="tkktr" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tkktr" required autofocus autocomplete="tkktr" placeholder="Terap" />
                                <x-input-error :messages="$errors->get('TKKTR')" class="mt-2" />
                            </div>
                    </div>

                    <div class="items-center justify-center flex col-span-5">
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Kegiatan</h1>
                    </div>

                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="kegp1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="kegp1" required autofocus autocomplete="kegp1" placeholder="Kegiatan Penggalang" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="kegp2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="kegp2" required autofocus autocomplete="kegp2" placeholder="Kegiatan Penggalang" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="kegp3" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="kegp3" required autofocus autocomplete="kegp3" placeholder="Kegiatan Penggalang" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="kegp4" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="kegp4" required autofocus autocomplete="kegp4" placeholder="Kegiatan Penggalang" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>
                    <div class="items-center justify-center">
                            <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2">
                                <x-reg-input-text id="kegp4" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="kegp4" required autofocus autocomplete="kegp4" placeholder="Kegiatan Penggalang" />
                                <x-input-error :messages="$errors->get('Kegiatan')" class="mt-2" />
                            </div>
                    </div>

                </div>


                </div>
    </div>
</div>
    
    <!-- Step 5 - Verifikasi-->
    <div class="step hidden">
    <div class="flex w-3/4 items-center justify-center border-2 border-dasar2 rounded-lg py-2 gap-2 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                  </svg>
                <h1 class=" block text-xs lg:text-base items-center text-center justify-center font-semibold">Peringatan : Isi Data Diri Anda yang Sebenar-benarnya.</h1>
            </div>
            <h1 class="font-semibold py-2 ">Alasan Masuk Khalansa</h1>
    <!-- Name -->
    <div class="md:flex w-full">
                    <div class="w-full h-full items-center justify-center">
                        <div class="w-full h-40 flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                            <textarea type="text" name="alasan" id="alasan" autocomplete="alasan" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full h-full" placeholder=""></textarea>
                        </div>
                    </div>
                </div>
                <h1 class="font-semibold py-2 ">Tahun Masuk MAN 1</h1>
                <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="tahun_masuk" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="tahun_masuk"  autofocus autocomplete="tahun_masuk" placeholder="Misal : 2020" />
                        <x-input-error :messages="$errors->get('Tahun Masuk')" class="mt-2" />
                    </div>
                    </div>
                    <h1 class="font-semibold py-2 ">Kelas</h1>
                <div class="items-center justify-center">
                    <div class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                        <x-reg-input-text id="kelas" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="text" name="kelas" autofocus autocomplete="kelas" placeholder="Misal : X-9" />
                        <x-input-error :messages="$errors->get('Tahun Masuk')" class="mt-2" />
                    </div>
                </div>
                    <h1 class="font-semibold py-2 ">Status</h1>
                <div class="items-center justify-center">
                    <select id="cars" name="tingkatan" class ="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
  
                        <option value="Tamu Ambalan">Tamu Ambalan</option>
                        <option value="Calon Penegak">Calon Penegak</option>
                        <option value="Penegak Bantara">Penegak Bantara</option>
                        <option value="Penegak Laksana">Penegak Laksana</option>
                        <option value="Penegak Garuda">Penegak Garuda</option>
  
                        <x-input-error :messages="$errors->get('Tahun Masuk')" class="mt-2" />
                        </select>
                </div>

    
</div>

<div class="navigation-buttons justify-between flex items-center py-10 sm:py-6 px-2 sm:px-4">
    <button class="px-3 py-1 sm:px-6 sm:py-2 flex items-center justify-center hover:bg-dasar rounded-xl text-dasar font-medium bg-kopi hover:text-kopi" type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
    <button class="px-3 py-1 sm:px-6 sm:py-2 flex items-center justify-center hover:bg-dasar rounded-xl text-dasar font-medium bg-kopi hover:text-kopi" type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
</div>
        </div>
    </form>
</div>
</x-register>


