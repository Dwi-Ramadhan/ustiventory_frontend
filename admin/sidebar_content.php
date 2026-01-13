<div class="flex flex-grow flex-col gap-y-5 overflow-y-auto bg-white px-6 pb-4">
    <div class="flex h-16 items-center">
        <div class="flex items-center gap-2">
            <img class="h-8 py-1 rounded" src="/assets/logo-usti.png" alt="Logo USTI">
            <span class="text-xl font-bold text-blue-900">USTIventory</span>
        </div>
    </div>
    <nav class="flex flex-1 flex-col">
        <ul role="list" class="flex flex-1 flex-col gap-y-7">
            <li>
                <ul role="list" class="-mx-2 space-y-1">
                    <li>
                        <a href="/admin/barang/main.php" class="<?= $active_page == "barang" ? "bg-brand-active-bg text-brand-active-text group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold" : "text-gray-700 hover:text-brand-blue hover:bg-gray-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-medium transition-colors" ?>">
                            <svg class="h-6 w-6 shrink-0 <?= $active_page == "barang" ? "text-brand-active-text" : "text-gray-400 group-hover:text-brand-blue"?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
                            Daftar Barang
                        </a>
                    </li>
                    <li>
                        <a href="/admin/pengajuan/main.php" class="<?= $active_page == "pengajuan" ? "bg-brand-active-bg text-brand-active-text group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold" : "text-gray-700 hover:text-brand-blue hover:bg-gray-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-medium transition-colors" ?>">
                            <svg class="h-6 w-6 shrink-0 <?= $active_page == "pengajuan" ? "text-brand-active-text" : "text-gray-400 group-hover:text-brand-blue"?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                            Daftar Pengajuan
                        </a>
                    </li>
                    <li>
                        <a href="/admin/pinjaman/main.php" class="<?= $active_page == "pinjaman" ? "bg-brand-active-bg text-brand-active-text group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold" : "text-gray-700 hover:text-brand-blue hover:bg-gray-50 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-medium transition-colors" ?>">
                            <svg class="h-6 w-6 shrink-0 <?= $active_page == "pinjaman" ? "text-brand-active-text" : "text-gray-400 group-hover:text-brand-blue"?>" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0v-9a1.5 1.5 0 013 0v9zM15.75 7.5a1.5 1.5 0 013 0v9a1.5 1.5 0 01-3 0v-9zM12 18.75a1.5 1.5 0 01-3 0v-15a1.5 1.5 0 013 0v15z" /></svg>
                            Daftar Pinjaman
                        </a>
                    </li>
                </ul>
            </li>
            <li class="mt-auto">
                <a href="/admin/logout.php" class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm font-bold leading-6 text-red-700 hover:bg-gray-50 hover:text-brand-blue transition-colors">
                    <svg class="h-6 w-6 shrink-0 text-red-400 group-hover:text-brand-blue" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                    Logout
                </a>
            </li>
        </ul>
    </nav>
</div>