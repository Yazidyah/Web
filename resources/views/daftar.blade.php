<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/flickity.css" rel="stylesheet" media="screen">
    @vite('resources/css/app.css')
    <title>KHALANSA</title>
</head>
<body>
<x-logo-horizontal></x-logo-horizontal>
    <x-alur-agt></x-alur-agt>

        <div class="flex md:flex-row flex-col mt-10 pt-20 items-center mx-auto gap-12 justify-center">
            <a href="/daftar" class="hover:bg-dasar2 text-dasar2 hover:text-dasar px-12 py-2 bg-dasar border-2 border-dasar  rounded-lg">
                <h2 class=" text-center font-semibold">Pembina</h2>
            </a>
            <a href="/daftarakun-agt" class="hover:bg-dasar2 text-dasar2 hover:text-dasar px-12 py-2 bg-dasar border-2 border-dasar rounded-lg">
                <h2 class=" text-center font-semibold">Anggota</h2>
            </a>
        </div>
<x-javascript></x-javascript>
</body>
</html>
   