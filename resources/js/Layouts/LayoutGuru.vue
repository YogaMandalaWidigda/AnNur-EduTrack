<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'
import Notifikasi from '@/Components/Notifikasi.vue'

const page = usePage()

const showDropdown = ref(false)

const closeDropdown = (e) => {
    if (!e.target.closest('.user-profile-dropdown')) {
        showDropdown.value = false
    }
}

onMounted(() => {
    document.addEventListener('click', closeDropdown)
})

onUnmounted(() => {
    document.removeEventListener('click', closeDropdown)
})

const dashboardRouteName = 'guru.dashboard'
const profileRouteName = 'guru.profil.edit'

const userRole = computed(() => {
    const roleData = page.props.auth?.roles
    return Array.isArray(roleData) && roleData.length > 0 ? roleData[0] : 'Guru Pengajar'
})

const isSidebarOpen = ref(false)

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value
}

// Tutup sidebar saat navigasi di mobile
router.on('navigate', () => {
    isSidebarOpen.value = false
})

const logout = () => {
    router.post(route('logout'))
}
</script>

<template>
<div class="h-screen bg-white flex overflow-hidden font-sans relative">
    <Notifikasi />

    <!-- Overlay Sidebar Mobile -->
    <div 
        v-if="isSidebarOpen" 
        @click="isSidebarOpen = false"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 md:hidden transition-opacity duration-300"
    ></div>

    <aside 
        class="fixed md:relative inset-y-0 left-0 z-50 w-[17rem] bg-white border-r border-gray-100 flex flex-col flex-shrink-0 shadow-xl md:shadow-none transform transition-transform duration-300 ease-in-out h-full overflow-hidden"
        :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
    >

        <div class="p-6 pt-8 pb-6">
            <Link :href="route(dashboardRouteName)" class="flex items-center gap-3">
               <img src="/images/logo_tk.png" alt="Logo TK AN NUR" class="w-10 h-10 object-contain drop-shadow-sm">
               <div class="flex flex-col">
                   <h1 class="font-extrabold text-gray-800 text-[0.95rem] leading-tight flex items-center gap-1">
                        TK Islam <span class="text-amber-500">An Nur</span>
                   </h1>
                   <p class="text-[0.55rem] text-gray-400 font-medium tracking-wide mt-0.5 leading-tight">
                        Sistem Informasi Penilaian Anak Usia Dini
                   </p>
               </div>
            </Link>
        </div>

        <nav class="flex-1 flex flex-col py-2 overflow-y-auto w-full px-3">
            
                <Link
                    :href="route(dashboardRouteName)"
                    class="mb-2 relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current(dashboardRouteName)
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current(dashboardRouteName) ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                    </svg>
                    Beranda
                </Link>

                <Link
                    :href="route('guru.kelas.index')"
                    class="mb-2 relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('guru.kelas.*')
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('guru.kelas.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Kelas Saya
                </Link>

                <Link
                    :href="route('guru.presensi.index')"
                    class="mb-2 relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('guru.presensi.index')
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('guru.presensi.index') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    Presensi Siswa
                </Link>

                <Link
                    :href="route('guru.penilaian.index')"
                    class="mb-2 relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('guru.penilaian.*')
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('guru.penilaian.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Input Penilaian
                </Link>

                <Link
                    :href="route('guru.raport.index')"
                    class="mb-2 relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('guru.raport.*')
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('guru.raport.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Raport Siswa
                </Link>

                <Link
                    :href="route('guru.presensi.rekap')"
                    class="mb-2 relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('guru.presensi.rekap')
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('guru.presensi.rekap') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Rekap Kehadiran
                </Link>

                <Link
                    :href="route('guru.timeline.index')"
                    class="mb-2 relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('guru.timeline.*')
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('guru.timeline.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    Timeline
                </Link>

        </nav>

        <div class="mt-auto p-4 flex-shrink-0 relative user-profile-dropdown">
            <button @click="showDropdown = !showDropdown" class="w-full flex items-center gap-3 p-2 hover:bg-gray-50 rounded-xl transition-colors text-left focus:outline-none">
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center overflow-hidden shrink-0 border border-gray-200">
                    <img :src="$page.props.auth?.user?.profile_photo_url" alt="Avatar" class="w-full h-full object-cover">
                </div>
                <div class="flex flex-col overflow-hidden flex-1">
                    <span class="font-bold text-sm text-gray-800 truncate">{{ $page.props.auth?.user?.name || 'Memuat...' }}</span>
                    <span class="text-xs text-gray-500 truncate capitalize font-bold">{{ userRole }}</span>
                </div>
                <svg :class="{'rotate-180': showDropdown}" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                </svg>
            </button>

            <transition
                enter-active-class="transition ease-out duration-200"
                enter-from-class="transform opacity-0 scale-95 translate-y-2"
                enter-to-class="transform opacity-100 scale-100 translate-y-0"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100 translate-y-0"
                leave-to-class="transform opacity-0 scale-95 translate-y-2"
            >
                <div v-show="showDropdown" class="absolute bottom-[calc(100%-1rem)] left-4 right-4 mb-2 bg-white rounded-xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.1)] border border-gray-100 overflow-hidden z-50 max-h-64 overflow-y-auto">
                    <div class="py-1">
                        <Link :href="route(profileRouteName)" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profil Saya
                        </Link>
                        <hr class="border-gray-100 my-1">
                        <button @click="logout" class="w-full flex items-center px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors text-left font-medium">
                            <svg class="w-4 h-4 mr-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Keluar
                        </button>
                    </div>
                </div>
            </transition>
        </div>
    </aside>

    <!-- PANEL UTAMA -->
    <main class="flex-1 bg-white flex flex-col overflow-hidden h-full w-full">

        <header class="px-5 md:px-8 py-4 md:py-6 border-b border-gray-100 flex items-center justify-between bg-white shrink-0">
            <div class="flex items-center gap-4">
                <!-- Hamburger Button -->
                <button 
                    @click="toggleSidebar"
                    class="p-2 -ml-2 text-gray-600 hover:bg-gray-100 rounded-xl md:hidden transition-colors"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path v-if="!isSidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <h1 class="text-lg md:text-xl font-extrabold text-gray-800 line-clamp-1">
                    <slot name="title">Halaman Utama</slot>
                </h1>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-4 md:p-8 bg-[#F8FAFC]">
            <slot />
        </section>

    </main>

</div>
</template>


