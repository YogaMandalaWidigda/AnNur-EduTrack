<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'
import Notifikasi from '@/Components/Notifikasi.vue'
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

const dashboardRouteName = 'wali-murid.dashboard'
const profileRouteName = 'wali-murid.profil.edit'

const userRole = computed(() => {
    const roleData = page.props.auth?.roles
    return Array.isArray(roleData) && roleData.length > 0 ? roleData[0] : 'Wali Murid'
})

const isSidebarOpen = ref(false)

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value
}

const logout = () => {
    router.post(route('logout'))
}

const anakList = computed(() => page.props.auth?.anak || [])
const selectedAnakId = computed(() => page.props.auth?.selected_anak_id)
const hasMultipleChildren = computed(() => anakList.value.length > 1)
const selectedAnak = computed(() => anakList.value.find(a => String(a.id) === String(selectedAnakId.value)) || null)
const shouldChooseChild = computed(() => anakList.value.length > 0 && !selectedAnak.value)

const selectChild = (id) => {
    router.post(route('wali-murid.pilih-anak'), { anak_id: id }, {
        preserveScroll: true
    })
}

const resetSelection = () => {
    router.post(route('wali-murid.pilih-anak'), { anak_id: null })
}

const getAvatarBg = (id) => {
    const bgs = [
        'bg-gradient-to-tr from-blue-500 to-cyan-400 text-white',
        'bg-gradient-to-tr from-emerald-500 to-teal-400 text-white',
        'bg-gradient-to-tr from-purple-500 to-indigo-400 text-white',
        'bg-gradient-to-tr from-rose-500 to-pink-400 text-white',
        'bg-gradient-to-tr from-amber-500 to-orange-400 text-white',
    ];
    return bgs[id % bgs.length];
}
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
            
            <div class="mb-5">
                <Link
                    :href="route(dashboardRouteName)"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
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
                    :href="route('wali-murid.anak.index')"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('wali-murid.anak.*')
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('wali-murid.anak.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422M12 14l-6.16 3.422m12.32 0V18a2 2 0 01-2 2H7v-2a2 2 0 012-2h4"></path></svg>
                    Perkembangan Anak
                </Link>
                <Link
                    :href="route('wali-murid.raport.index')"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('wali-murid.raport.*')
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0" :class="route().current('wali-murid.raport.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    E-Raport
                </Link>

                <Link
                    :href="route('wali-murid.timeline.index')"
                    class="relative flex items-center px-4 py-3 text-sm font-semibold rounded-2xl transition-all duration-300 group w-full mb-1"
                    :class="route().current('wali-murid.timeline.*')
                        ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20'
                        : 'text-gray-500 hover:bg-emerald-50 hover:text-emerald-700'"
                >
                    <svg class="w-5 h-5 mr-3 shrink-0 transition-colors duration-300" :class="route().current('wali-murid.timeline.*') ? 'text-white' : 'text-gray-400 group-hover:text-emerald-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    Timeline
                </Link>
            </div>

        </nav>

        <div class="mt-auto p-4 flex-shrink-0 relative user-profile-dropdown">
            <button @click="showDropdown = !showDropdown" class="w-full flex items-center gap-3 p-2 hover:bg-gray-50 rounded-xl transition-colors text-left focus:outline-none">
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center overflow-hidden shrink-0 border border-gray-200">
                    <img v-if="$page.props.auth?.user?.profile_photo_url" :src="$page.props.auth?.user?.profile_photo_url" alt="Avatar" class="w-full h-full object-cover">
                    <UserCircleIcon v-else class="w-full h-full text-gray-400 bg-white" />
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

    <main class="flex-1 bg-white flex flex-col overflow-hidden h-full w-full">

        <header class="px-5 md:px-8 py-4 md:py-6 border-b border-gray-100 flex items-center justify-between bg-white shrink-0">
            <div class="flex items-center gap-4">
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

            <div class="flex items-center gap-3">
                <div v-if="selectedAnak && anakList.length > 1" class="flex items-center gap-2 bg-emerald-50 border border-emerald-100 px-3.5 py-1.5 rounded-full shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider">
                        {{ selectedAnak.nama_lengkap }}
                    </span>
                    <button @click="resetSelection" 
                        class="ml-1 text-emerald-600 hover:text-emerald-800 transition-colors p-0.5 rounded-full hover:bg-emerald-100/50 focus:outline-none"
                        title="Ganti Anak">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </button>
                </div>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto p-4 md:p-8 bg-[#F8FAFC]">
            <slot />
        </section>

    </main>

    <transition
        enter-active-class="transition-opacity duration-300 ease-out"
        leave-active-class="transition-opacity duration-200 ease-in"
    >
        <div v-if="shouldChooseChild" class="fixed inset-0 bg-slate-950/60 backdrop-blur-md z-[9999] flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl shadow-2xl max-w-4xl w-full p-8 md:p-12 transform scale-100 transition-all duration-300 relative border border-slate-100 overflow-hidden flex flex-col items-center">
                <div class="absolute -top-24 -left-24 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl"></div>

                <div class="text-center space-y-3 mb-10 relative z-10">
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Pilih Akun Anak</h2>
                    <p class="text-slate-500 text-sm max-w-md mx-auto">Sebelum masuk ke dashboard dan fitur lainnya, pilih dulu anak yang ingin dilihat datanya. Nanti bisa diganti kapan saja.</p>
                </div>

                <div :class="['flex flex-wrap justify-center gap-6 w-full max-w-3xl relative z-10']">
                    <button v-for="a in anakList" :key="a.id"
                        @click="selectChild(a.id)"
                        class="group bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col items-center text-center gap-4 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-500/10 hover:border-emerald-500 focus:outline-none w-full sm:w-64">
                        
                        <div :class="[
                            'w-20 h-20 rounded-2xl flex items-center justify-center font-black text-2xl shadow-inner transition-transform group-hover:scale-105',
                            getAvatarBg(a.id)
                        ]">
                            {{ a.nama_lengkap.charAt(0) }}
                        </div>
                        
                        <div class="space-y-1">
                            <h4 class="font-extrabold text-slate-700 text-sm group-hover:text-emerald-600 transition-colors line-clamp-1">
                                {{ a.nama_lengkap }}
                            </h4>
                            <span class="inline-block bg-slate-50 text-slate-400 group-hover:bg-emerald-50 group-hover:text-emerald-600 text-[9px] font-bold px-2.5 py-0.5 rounded-full border border-slate-200/60 group-hover:border-emerald-100 uppercase tracking-widest transition-all">
                                {{ a.kelas_nama }}
                            </span>
                        </div>
                    </button>
                </div>
                
                <!-- Quick logout in case they logged into the wrong account -->
                <button @click="logout" class="mt-8 text-xs font-bold text-slate-400 hover:text-red-500 transition-colors uppercase tracking-wider relative z-10">
                    Bukan wali murid? Keluar akun
                </button>
            </div>
        </div>
    </transition>

</div>
</template>

