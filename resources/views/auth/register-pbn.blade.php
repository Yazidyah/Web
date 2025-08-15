

<x-register-pbn>
  
<div class="container pt-10 mx-auto px-12 lg:px-32">
    <form method="post" action="{{ route('register-pbn') }}" id="multiStepForm" enctype="multipart/form-data">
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
                                 <x-reg-input-text id="email" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" type="email" name="email" required autofocus autocomplete="email" placeholder="Alamat Email" alt=""/>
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
    <!-- Step 3 - Data Kepramukaan -->
<div class="step hidden">
<div class="container py-10 mx-auto px-4 md:px-26">
            <div class="flex w-3/4 items-center justify-center border-2 border-dasar2 rounded-lg py-2 gap-2 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                  </svg>
                <h1 class=" block text-xs lg:text-base items-center text-center justify-center font-semibold">Peringatan : Isi Data Anda yang Sebenar-benarnya.</h1>
            </div>
            <form>
            <div class="md:flex gap-6 w-full">
                <div class="md:grid flex flex-col grid-cols-5 gap-4 py-4 w-full">
                    <div class="items-center justify-center">
                        <h1 class="flex items-center justify-start font-semibold">Kursus Pembina</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" value="KMD" name="pbn1" id="pbn1" class="mx-2 border-blue w-4 h-4 border bg-dasar rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar22"></input>
                        <h1 class="h-full flex items-center font-medium text-sm">KMD</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" value="KML" name="pbn2" id="pbn2" class="mx-2 border-blue w-4 h-4 border bg-dasar rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar22"></input>
                        <h1 class="h-full flex items-center font-medium text-sm">KML</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" value="KPD" name="pbn3" id="pbn3" class="mx-2 border-blue w-4 h-4 border bg-dasar rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar22"></input>
                        <h1 class="h-full flex items-center font-medium text-sm">KPD</h1>
                    </div>
                    <div class="items-center justify-start flex flex-row">
                        <input type="checkbox" value="KPL" name="pbn4" id="pbn4" class="mx-2 border-blue w-4 h-4 border bg-dasar rounded-full flex hover:bg-dasar2 active:bg-dasar2 focus:outline-none focus:ring focus:ring-dasar22"></input>

                        <h1 class="h-full flex items-center font-medium text-sm">KPL</h1>
                    </div>
    
                    <div class="items-center justify-center">    
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Tahun Lulus</h1>
                    </div>
                    <div class="items-center justify-center">
                        <div class=" w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="tahunkmd" id="tahunkmd" autocomplete="bday-year" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="KMD">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="tahunkml" id="tahunkml" autocomplete="bday-year" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="KML">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="tahunkpd" id="tahunkpd" autocomplete="bday-year" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="KPD">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="tahunkpl" id="tahunkpl" autocomplete="bday-year" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="KPL">
                        </div>
                    </div>
                    
                    <div class="items-center justify-center flex col-span-5">
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Kegiatan</h1>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="keg1" id="keg1" autocomplete="keg1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Kegiatan">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="keg2" id="keg2" autocomplete="keg2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Kegiatan">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="keg3" id="keg3" autocomplete="keg3" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Kegiatan">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="keg4" id="keg4" autocomplete="keg4" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Kegiatan">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="keg5" id="keg5" autocomplete="keg5" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Kegiatan">
                        </div>
                    </div>
                    <div class="items-center justify-center flex col-span-5">
                        <h1 class="h-full flex items-center justify-start font-medium text-sm">Tanda Pengharagaan</h1>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="tp1" id="tp1" autocomplete="tp1" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Tanda Penghargaan">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="tp2" id="tp2" autocomplete="tp2" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Tanda Penghargaan">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="tp3" id="tp3" autocomplete="tp3" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Tanda Penghargaan">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="tp4" id="tp4" autocomplete="tp4" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Tanda Penghargaan">
                        </div>
                    </div>
                    <div class="items-center justify-center">
                        <div class="w-full h-full flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar22 ">
                            <input type="text" name="tp5" id="tp5" autocomplete="tp5" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full" placeholder="Tanda Penghargaan">
                        </div>
                    </div>
                </div>
            </div>  
            </form>
    </div>
</div>
    <!-- Step 4 Verifikasi -->
     <div class="step hidden">
    <div class="flex w-3/4 items-center justify-center border-2 border-dasar2 rounded-lg py-2 gap-2 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                  </svg>
                <h1 class=" block text-xs lg:text-base items-center text-center justify-center font-semibold">Peringatan : Isi Data Diri Anda yang Sebenar-benarnya.</h1>
            </div>
            <h1 class="font-semibold py-2 ">Alasan Bertahan di Khalansa</h1>
    <!-- Name -->
    <div class="md:flex w-full">
                    <div class="w-full h-full items-center justify-center">
                        <div class="w-full h-40 flex rounded-md shadow-sm ring-1 ring-inset ring-dasar2 focus-within:ring-2 focus-within:ring-inset focus-within:ring-dasar2 ">
                            <textarea type="text" name="alasan" id="alasan" autocomplete="alasan" class="block flex-1 border-0 bg-transparent py-1.5 px-3 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6 w-full h-full" placeholder=""></textarea>
                        </div>
                    </div>
                </div>

    
</div>

<div class="navigation-buttons justify-between flex items-center py-10 sm:py-6 px-2 sm:px-4">
    <button class="px-3 py-1 sm:px-6 sm:py-2 flex items-center justify-center hover:bg-dasar rounded-xl text-dasar font-medium bg-kopi hover:text-kopi" type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
    <button class="px-3 py-1 sm:px-6 sm:py-2 flex items-center justify-center hover:bg-dasar rounded-xl text-dasar font-medium bg-kopi hover:text-kopi" type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
</div>
        </div>
    </form>
</div>
</x-register-pbn>


