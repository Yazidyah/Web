<button {{ $attributes->merge(['type' => 'submit', 'class' => ' flex items-center justify-center border border-transparent font-semibold text-dasar uppercase tracking-widest focus:bg-white active:bg-dasar focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 hover:bg-dasar text-dasar px-16 py-2  hover:text-dasar2 bg-dasar2 outline-2 outline-dasar rounded-lg ']) }}>
    {{ $slot }}
</button>
