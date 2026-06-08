<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'
import Notifikasi from '@/Components/Notifikasi.vue'
import { ChartPieIcon, UserGroupIcon, BuildingLibraryIcon, AcademicCapIcon, CalendarIcon, ArchiveBoxIcon, RectangleStackIcon, UserIcon, ArrowRightOnRectangleIcon, ChevronUpIcon, DocumentTextIcon } from '@heroicons/vue/24/outline'
import { UserCircleIcon } from '@heroicons/vue/24/solid'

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

const dashboardRouteName = 'admin.dashboard'
const profileRouteName = 'admin.profil.edit'

const userRole = computed(() => {
    const roleData = page.props.auth?.roles
    return Array.isArray(roleData) && roleData.length > 0 ? roleData[0] : 'Administrator'
})

const isSidebarOpen = ref(false)

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value
}

router.on('navigate', () => {
    isSidebarOpen.value = false
})

const logout = () => {
    router.post(route('logout'))
}

const isAkademikOpen = ref(route().current('admin.tahun-ajaran.*') || route().current('admin.tujuan-pembelajaran.redirect'))
</script>

<template>
<div class="h-screen bg-white flex overflow-hidden font-sans relative">
    <Notifikasi />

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
                   <h1 class="font-extrabold text-green-800 text-[0.95rem] leading-tight flex items-center gap-1">
                        AN NUR EDUTRACT
                   </h1>
                   <p class="text-[0.55rem] text-gray-400 font-medium tracking-wide mt-0.5 leading-tight">
                        PENILAIAN & MONITORING SISWA
                   </p>
               </div>
            </Link>
        </div>

        <nav class="flex-1 flex flex-col py-2 overflow-y-auto w-full px-3">
                <Link
                    :href="route(dashboardRouteName)"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-300 group w-full mb-1"
                    :class="route().current(dashboardRouteName)
                        ? 'bg-emerald-500 text-white'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'">
                    <ChartPieIcon class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current(dashboardRouteName) ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" />
                    Beranda
                </Link>

                <Link
                    :href="route('admin.pengguna.index')"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('admin.pengguna.*')
                        ? 'bg-emerald-500 text-white '
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'">
                    <UserGroupIcon class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('admin.pengguna.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" />
                    Manajemen Pengguna
                </Link>
                <Link
                    :href="route('admin.kelas.index')"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('admin.kelas.*')
                        ? 'bg-emerald-500 text-white'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'">
                    <BuildingLibraryIcon class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('admin.kelas.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" />
                    Manajemen Kelas
                </Link>

                <Link
                    :href="route('admin.siswa.index')"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('admin.siswa.*')
                        ? 'bg-emerald-500 text-white'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'">
                    <AcademicCapIcon class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('admin.siswa.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" />
                    Manajemen Siswa
                </Link>
                <Link
                    :href="route('admin.tahun-ajaran.index')"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('admin.tahun-ajaran.index')
                        ? 'bg-emerald-500 text-white'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'" >
                    <CalendarIcon class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('admin.tahun-ajaran.index') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" />
                    Tahun Ajaran
                </Link>
                <Link
                    :href="route('admin.arsip.index')"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('admin.arsip.*')
                        ? 'bg-emerald-500 text-white'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'">
                    <ArchiveBoxIcon class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('admin.arsip.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" />
                    Arsip Data
                </Link>
                <Link
                    :href="route('admin.timeline.index')"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('admin.timeline.*')
                        ? 'bg-emerald-500 text-white'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'">
                    <RectangleStackIcon class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('admin.timeline.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" />
                    Timeline
                </Link>


        </nav>

        <div class="mt-auto p-4 flex-shrink-0 relative user-profile-dropdown">
            <button @click="showDropdown = !showDropdown" class="w-full flex items-center gap-3 p-2 hover:bg-gray-50 rounded-xl transition-colors text-left focus:outline-none">
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center overflow-hidden shrink-0 border border-gray-200">
                    <img v-if="$page.props.auth?.user?.profile_photo_url" :src="$page.props.auth?.user?.profile_photo_url" alt="Avatar" class="w-full h-full object-cover">
                    <UserCircleIcon v-else class="w-full h-full text-gray-400 bg-white" />
                </div>
                <div class="flex flex-col overflow-hidden flex-1">
                    <span class="font-bold text-sm text-gray-800 truncate">{{ $page.props.auth?.user?.name || 'Memuat...' }}</span>
                    <span class="text-xs text-gray-500 truncate capitalize">{{ userRole }}</span>
                </div>
                <ChevronUpIcon :class="{'rotate-180': showDropdown}" class="w-4 h-4 text-gray-400 transition-transform duration-200" />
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
                            <UserIcon class="w-4 h-4 mr-3 text-gray-400" />
                            Profil Saya
                        </Link>
                        <hr class="border-gray-100 my-1">
                        <button @click="logout" class="w-full flex items-center px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors text-left font-medium">
                            <ArrowRightOnRectangleIcon class="w-4 h-4 mr-3 text-red-500" />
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
                    <slot name="title">Beranda Admin</slot>
                </h1>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-4 md:p-8 bg-[#F8FAFC]">
            <slot />
        </section>

    </main>

</div>
</template>

