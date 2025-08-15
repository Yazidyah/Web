<div class="flex flex-row justify-center lg:justify-between px-4 sm:px-40 items-center mx-auto bg-dasar">
    <div onclick="goToStep(0)" class="step-indicator w-16 h-16 sm:w-24 sm:h-24 rounded-xl flex flex-col items-center justify-center {{ request()->is('showStep(currentStep)') ? 'bg-dasar2 text-white' : '' }}">
        <a href="javascript:void(0)" class="bg-white rounded-full items-center justify-center flex w-8 h-8 sm:w-12 sm:h-12">
            <h1 class="font-bold text-black text-center text-sm sm:text-3xl">1</h1>
        </a>
        <a href="javascript:void(0)" class="text-[8px] md:text-[13px]"><h1 class="font-semibold flex text-center">Daftar Akun</h1></a>
    </div>
    <div onclick="goToStep(1)" class="step-indicator w-16 h-16 sm:w-24 sm:h-24 rounded-xl flex flex-col items-center justify-center {{ request()->is('showStep(currentStep)') ? 'bg-dasar2 text-white' : '' }}">
        <a href="javascript:void(0)" class="bg-white rounded-full items-center justify-center flex w-8 h-8 sm:w-12 sm:h-12">
            <h1 class="font-bold text-black text-center text-sm sm:text-3xl">2</h1>
        </a>
        <a href="javascript:void(0)" class="text-[8px] md:text-[13px]"><h1 class="font-semibold flex text-center">Data Diri</h1></a>
    </div>
    <div onclick="goToStep(2)" class="step-indicator w-16 h-16 sm:w-24 sm:h-24 rounded-xl flex flex-col items-center justify-center {{ request()->is('showStep(currentStep)') ? 'bg-dasar2 text-white' : '' }}">
        <a href="javascript:void(0)" class="bg-white rounded-full items-center justify-center flex w-8 h-8 sm:w-12 sm:h-12">
            <h1 class="font-bold text-black text-center text-sm sm:text-3xl">3</h1>
        </a>
        <a href="javascript:void(0)" class="text-[8px] md:text-[13px]"><h1 class="font-semibold flex text-center">Data Orang Tua</h1></a>
    </div>
    <div onclick="goToStep(3)" class="step-indicator w-16 h-16 sm:w-24 sm:h-24 rounded-xl flex flex-col items-center justify-center {{ request()->is('showStep(currentStep)') ? 'bg-dasar2 text-white' : '' }}">
        <a href="javascript:void(0)" class="bg-white rounded-full items-center justify-center flex w-8 h-8 sm:w-12 sm:h-12">
            <h1 class="font-bold text-black text-center text-sm sm:text-3xl">4</h1>
        </a>
        <a href="javascript:void(0)" class="text-[8px] md:text-[13px]"><h1 class="font-semibold flex text-center">Kepramukaan</h1></a>
    </div>
    <div onclick="goToStep(4)" class="step-indicator w-16 h-16 sm:w-24 sm:h-24 rounded-xl flex flex-col items-center justify-center {{ request()->is('showStep(currentStep)') ? 'bg-dasar2 text-white' : '' }}">
        <a href="javascript:void(0)" class="bg-white rounded-full items-center justify-center flex w-8 h-8 sm:w-12 sm:h-12">
            <h1 class="font-bold text-black text-center text-sm sm:text-3xl">5</h1>
        </a>
        <a href="javascript:void(0)" class="text-[8px] md:text-[13px]"><h1 class="font-semibold flex text-center">Verifikasi</h1></a>
    </div>
</div>