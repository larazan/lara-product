<script setup>
import { usePage, Link } from "@inertiajs/vue3";
import { computed, ref, onMounted, onUnmounted } from "vue";
import { initFlowbite } from 'flowbite';
import SearchModalMod from "./SearchModalMod.vue";
import LocaleSelector from "./LocaleSelector.vue";
// import NotificationModal from "@/Pages/User/Components/NotificationModal.vue";
import dayjs from 'dayjs'

const page = usePage();
const user = computed(() => page.props.auth.user);
const isPremium = computed(() => page.props.is_premium);
const subscription = computed(() => page.props.subscription);

const show = ref(false);
const isOpen = ref(false);
const dropdownRef = ref(null);

// initialize components based on data attribute selectors
onMounted(() => {
    initFlowbite();
})

const searchRef = ref(null)

function openSearch() {
    searchRef.value.openModal()
}

// countdown hari
const remainingDays = ref(0)

const calculateDays = () => {
    if (!subscription.value?.end_date) return

    const now = dayjs()
    const end = dayjs(subscription.value.end_date)

    remainingDays.value = end.diff(now, 'day')
}

// Tutup dropdown otomatis jika klik di luar area menu
const closeOnClickOutside = (e) => {
    if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
        isOpen.value = false;
    }
};

onMounted(() => document.addEventListener('click', closeOnClickOutside));
onUnmounted(() => document.removeEventListener('click', closeOnClickOutside));

onMounted(() => {
    calculateDays()

    // update tiap 1 jam (optional)
    setInterval(calculateDays, 1000 * 60 * 60)
})
</script>

<template>
    <nav class="fixed z-30 w-full bg-black border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
        <div class="px-3 py-2 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start">
                    <button id="toggleSidebarMobile" aria-expanded="true" aria-controls="sidebar"
                        class="p-1 text-white rounded-2xl cursor-pointer lg:hidden  focus:bg-gray-100 focus:text-black dark:focus:bg-gray-700 focus:ring-2 focus:ring-gray-100 dark:focus:ring-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                        <svg id="toggleSidebarMobileHamburger" class="w-5 h-5" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M1 1h15M1 7h15M1 13h15"></path>
                        </svg>

                    </button>
                    <Link :href="route('home')" class="flex items-center ml-2 md:mr-24">
                        <img src="/frontend/images/versus.svg" class="h-5 md:h-5 mr-3" alt="Versus" />

                    </Link>

                </div>
                <div class="w-6/12">

                    <div class="relative mt-0 lg:w-96">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="currentColor"
                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input @click="searchRef.openModal()" readonly
                            class="bg-gray-50 border border-gray-300 text-gray-700 text-sm placeholder:text-xs md:text-base rounded-md placeholder:text-gray-400 placeholder:font-semibold focus:ring-black focus:border-black block w-full pl-10 md:pl-12 p-2 md:p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Search">
                    </div>

                </div>
                <div class="flex items-center">

                    <button id="theme-toggle" data-tooltip-target="tooltip-toggle" type="button"
                        class="hidden text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm p-2.5">
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                        </svg>
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                                fill-rule="evenodd" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    <div id="tooltip-toggle" role="tooltip"
                        class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-sm opacity-0 tooltip">
                        Toggle dark mode
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                    <!-- <NotificationModal v-if="user" :notifications="page.props.auth.unreadNotifications" /> -->
                    <LocaleSelector />

                    <!-- Profile -->
                    <div v-if="user" ref="dropdownRef" class="relative ms-3 md:ml-3">
                        <!-- Trigger Button -->
                        <button type="button" @click="isOpen = !isOpen"
                            class="flex items-center text-sm bg-gray-800 rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 transition-transform active:scale-95"
                            :aria-expanded="isOpen">
                            <span class="sr-only">Open user menu</span>
                            <img v-if="user.image" :src="`/storage/${user.image}`" :alt="user.name"
                                class="w-9 h-9 rounded-full object-cover border border-gray-200 dark:border-gray-700" />
                            <img v-else
                                :src="`https://ui-avatars.com/api/?name=${user.username}&background=random&color=fff`"
                                :alt="user.name" class="w-9 h-9 rounded-full object-cover" />
                        </button>

                        <!-- Dropdown Menu -->
                        <Transition enter-active-class="transition ease-out duration-150"
                            enter-from-class="opacity-0 scale-95 -translate-y-1"
                            enter-to-class="opacity-100 scale-100 translate-y-0"
                            leave-active-class="transition ease-in duration-100"
                            leave-from-class="opacity-100 scale-100 translate-y-0"
                            leave-to-class="opacity-0 scale-95 -translate-y-1">
                            <div v-show="isOpen"
                                class="absolute right-0 z-50 mt-2 w-44 origin-top-right rounded-xl bg-white shadow-lg ring-1 ring-black/5 divide-y divide-gray-100 focus:outline-none dark:bg-gray-800 dark:ring-white/10 dark:divide-gray-700"
                                role="menu">
                                <!-- Header Info User -->
                                <div class="px-4 py-3">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white capitalize truncate">
                                        {{ user.name }}
                                    </p>
                                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 truncate mt-0.5">
                                        @{{ user.username }}
                                    </p>

                                    <!-- Status Plan Badge -->
                                    <div class="mt-2.5 flex items-center justify-between">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium"
                                            :class="isPremium
                                                ? 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400'
                                                : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'">
                                            {{ isPremium ? '★ Premium' : 'Free Plan' }}
                                        </span>

                                        <span v-if="isPremium"
                                            class="text-[11px] font-medium text-orange-600 dark:text-orange-400">
                                            {{ remainingDays }} days left
                                        </span>
                                    </div>
                                </div>

                                <!-- Menu Items -->
                                <div class="py-1.5" role="none">
                                    <Link v-if="user.role === 'admin'" :href="route('admin.dashboard')"
                                        class="flex items-center gap-2.5 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-200 dark:hover:bg-gray-700/60 transition-colors"
                                        role="menuitem">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.8" stroke="currentColor" class="size-4 text-gray-400">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                        </svg>
                                        <span>Dashboard</span>
                                    </Link>

                                    <!-- Contoh menu Profile jika ingin diaktifkan kembali -->
                                    <!-- <Link 
                        :href="route('profile', user.username)"
                        class="flex items-center gap-2.5 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-200 dark:hover:bg-gray-700/60 transition-colors"
                        role="menuitem"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4 text-gray-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <span>Profile</span>
                    </Link> -->
                                </div>

                                <!-- Logout Section -->
                                <div class="py-1.5" role="none">
                                    <Link :href="route('logout')" method="post" as="button"
                                        class="w-full flex items-center gap-2.5 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10 transition-colors cursor-pointer"
                                        role="menuitem">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.8" stroke="currentColor" class="size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                        </svg>
                                        <span>Sign out</span>
                                    </Link>
                                </div>
                            </div>
                        </Transition>
                    </div>

                    <!-- Profile -->
                    <div v-if="user" class="hidden relative  ms-3 md:ml-3">
                        <div>
                            <button type="button"
                                class="flex text-sm bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600">
                                <span class="sr-only">Open user menu</span>
                                <div class="w-9 h-9 ">
                                    <img v-if="user.image" :src="`/storage/${user.image}`"
                                        class="w-9 h-9 rounded-full" />
                                    <img v-else
                                        :src="`https://ui-avatars.com/api/?name=${user.username}&background=random&color=fff`"
                                        class="w-9 h-9 rounded-full" />
                                </div>
                            </button>
                        </div>
                        <!-- Dropdown menu -->
                        <Transition enter-active-class="transition ease-out duration-200"
                            enter-from-class="opacity-0 scale-95" enter-to-class="opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75" leave-from-class="opacity-100 scale-100"
                            leave-to-class="opacity-0 scale-95">
                            <div
                                class="absolute top-1 right-1 z-50  hidden my-4 text-base list-none bg-white min-w-40 divide-y divide-gray-100 rounded-2 shadow-md dark:bg-gray-700 dark:divide-gray-600">
                                <div class="px-3 py-1.5 md:px-3 md:py-2" role="none">
                                    <p class="text-base text-gray-900 dark:text-white capitalize font-medium truncate"
                                        role="none">
                                        <span>{{ user.name }}</span>
                                    </p>
                                    <p class="text-[13px] font-medium text-gray-500 truncate dark:text-gray-300"
                                        role="none">
                                        @{{ user.username }}
                                    </p>
                                    <div class="pt-1 flex items-center justify-between">
                                        <div class="text-xs text-gray-500">
                                            {{ isPremium ? 'Premium' : 'Free' }}
                                        </div>
                                        <div v-if="isPremium">
                                            <span
                                                class="bg-white text-orange-500 px-2 py-1 border rounded text-xs font-medium">
                                                {{ remainingDays }} days
                                            </span>
                                        </div>
                                        <!-- <Link v-else :href="route('subscription.plans')"
                                        class="flex items-center px-2 py-.5 rounded-2xl bg-green-500 hover:bg-green-600 border text-white font-medium tracking-wide text-[10px]">
                                        Upgrade</Link> -->
                                    </div>
                                </div>
                                <ul class="py-1" role="none">
                                    <li v-if="user && user.role === 'admin'">
                                        <Link :href="route('admin.dashboard')"
                                            class="block2 flex space-x-1 items-center px-4 py-2 text-sm md:text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                            role="menuitem">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" class="size-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                            </svg>
                                            <span>Dashboard</span>
                                        </Link>
                                    </li>
                                    <!-- <li>
                                    <Link :href="route('profile', user.username)"
                                        class="block2 flex space-x-1 items-center px-4 py-2 text-sm md:text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                        role="menuitem">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        <span>Profile</span>
                                    </Link>
                                </li>
                                <li>
                                    <Link :href="route('setting.edit')"
                                        class="block2 flex space-x-1 items-center px-4 py-2 text-sm md:text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                        role="menuitem">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        <span>Settings</span>
                                    </Link>
                                </li> -->
                                    <li>
                                        <a href="#"
                                            class="hidden px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                            role="menuitem">Earnings</a>
                                    </li>
                                    <li>
                                        <Link :href="route('logout')" method="post" as="button"
                                            class="w-full text-left block cursor-pointer px-4 py-2 text-sm font-bold border-t text-red-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                            role="menuitem">
                                            Sign out
                                        </Link>
                                    </li>
                                </ul>
                            </div>
                        </Transition>
                    </div>

                    <!-- login -->
                    <Link v-else :href="route('login')"
                        class="inline-flex items-center text-black bg-white hover:bg-gray-100 border border-gray-300 shadow-sm focus:ring-2 focus:ring-black font-semibold rounded-lg md:rounded-full text-xs px-3 py-1.5 md:px-5 md:py-1.5 text-center ml-1 md:ml-3">
                        <span class="">Login</span>
                    </Link>

                </div>
            </div>
        </div>
    </nav>

    <SearchModalMod ref="searchRef" />
</template>
