<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import dayjs from 'dayjs'

const props = defineProps({
    sideCategories: {
        type: Array,
        default: () => [],
    },
})

const page = usePage()
const selectedLocale = ref(page.props.locale);
const user = computed(() => page.props.auth.user);
const isPremium = computed(() => page.props.is_premium);
const subscription = computed(() => page.props.subscription);
const openDropdown = ref(false)

const toggleSidebar = () => {
    const sidebar = document.getElementById('sidebar')
    const sidebarBackdrop = document.getElementById('sidebarBackdrop')
    sidebar.classList.add('hidden')
    sidebarBackdrop.classList.add('hidden')
}

const toggleDropdown = () => {
    openDropdown.value = !openDropdown.value
}

const isActive = (href) => page.url.startsWith(href)
const history = ref([])
const search = ref('')

const currentCategory = computed(() =>
    history.value[history.value.length - 1] ?? null
)

const currentCategories = computed(() =>
    currentCategory.value?.children ?? props.sideCategories
)

const breadcrumbs = computed(() => history.value)

const getName = (category) => {
    if (typeof category.name === 'string') {
        return category.name
    }

    const locale = selectedLocale.value

    return category.name?.[locale]
        || category.name?.en
        || category.name?.id
        || ''
}

const filteredCategories = computed(() => {
    const keyword = search.value.trim().toLowerCase()

    if (!keyword) return currentCategories.value

    return currentCategories.value.filter(category =>
        getName(category).toLowerCase().includes(keyword)
    )
})

const openCategory = (category) => {
    if (category.children?.length) {
        history.value.push(category)
        search.value = ''
        return
    }

    selectCategory(category)
}

const selectCategory = (category) => {
    emit('close')

    router.get(route('products.category', category.slug))
}

const viewCurrentCategory = () => {
    if (currentCategory.value) {
        selectCategory(currentCategory.value)
    }
}

const goBack = () => {
    history.value.pop()
    search.value = ''
}

const goToLevel = (index) => {
    history.value = history.value.slice(0, index + 1)
    search.value = ''
}

const close = () => {
    emit('close')
}

const reset = () => {
    history.value = []
    search.value = ''
}

const handleEscape = (event) => {
    if (event.key === 'Escape' && props.open) {
        close()
    }
}


// countdown hari
const remainingDays = ref(0)

const calculateDays = () => {
    if (!subscription.value?.end_date) return

    const now = dayjs()
    const end = dayjs(subscription.value.end_date)

    remainingDays.value = end.diff(now, 'day')
}



onMounted(() => {
    calculateDays()

    // update tiap 1 jam (optional)
    setInterval(calculateDays, 1000 * 60 * 60)
    document.addEventListener('keydown', handleEscape)
})


onUnmounted(() => {
    document.removeEventListener('keydown', handleEscape)
    document.body.style.overflow = ''
})

// keep synced with backend
watch(
    () => page.props.locale,
    val => selectedLocale.value = val
)
</script>

<template>
    <aside id="sidebar"
        class="fixed top-0 left-0 z-40 flex lg:hidden flex-col flex-shrink-0 hidden w-72 h-full pt-0 font-normal duration-300 lg:flex transition-width"
        aria-label="Sidebar">
        <div
            class="relative flex flex-col flex-1 min-h-0 pt-0 bg-slate-950 border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700">
            <div class="flex flex-col flex-1 pt-0 pb-1 overflow-y-auto">
                <div class="flex justify-between py-4 px-3">
                    <Link :href="route('home')" class="flex items-center ml-2 md:mr-24">
                        <img src="/frontend/images/versus.svg" class="h-5 mr-3" alt="" />
                    </Link>
                    <button @click="toggleSidebar" id="toggleSidebar" aria-expanded="true" aria-controls="sidebar"
                        class="p-1 text-indigo-500 rounded-full cursor-pointer lg:hidden hover:text-indigo-700 bg-gray-100 hover:bg-gray-200 focus:bg-gray-100 dark:focus:bg-gray-700 focus:ring-2 focus:ring-gray-100 dark:focus:ring-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">

                        <svg id="toggleSidebarMobileClose" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>

                </div>

                <!-- Navigation -->
                <div class="flex-1 overflow-y-auto bg-white">
                    <!-- <pre>{{ selectedLocale }}</pre> -->
                    <!-- Breadcrumb -->
                    <div class="flex2 hidden flex-wrap items-center gap-1
                                        border-b border-gray-100 px-0 py-0
                                        text-xs dark:border-gray-800">

                        <template v-for="(item, index) in breadcrumbs" :key="item.id">
                            <span class="text-gray-400">/</span>

                            <button @click="goToLevel(index)" class="hover:text-blue-600" :class="{
                                'font-semibold text-blue-600':
                                    index === history.length - 1
                            }">
                                {{ getName(item) }}
                            </button>
                        </template>
                    </div>

                    <!-- Back -->
                    <button v-if="currentCategory" @click="goBack" class="flex w-full items-center gap-3
                                       border-b border-gray-100 px-5 py-3
                                       text-sm font-semibold
                                       hover:bg-gray-200
                                       dark:border-gray-800
                                       dark:hover:bg-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        Back
                    </button>

                    <!-- Current category -->
                    <div v-if="currentCategory && !search" class="border-b border-gray-100 px-4 py-3
                                       dark:border-gray-800">
                        <button @click="viewCurrentCategory" class="text-sm font-semibold
                                           text-gray-900 hover:text-blue-600
                                           dark:text-white">
                            See all in
                            {{ getName(currentCategory) }}
                            →
                        </button>
                    </div>

                    <!-- Categories -->
                    <div class="py-2">
                        <button v-for="category in filteredCategories" :key="category.id"
                            @click="openCategory(category)" class="flex w-full items-center
                                           justify-between gap-3 px-3 py-3
                                           text-left transition
                                           hover:bg-gray-200
                                           dark:hover:bg-gray-800">
                            <span class="flex min-w-0 items-center
                                                 gap-1">
                                <span v-if="category.icon_svg" class="flex h-6 w-6 shrink-0
                                                   items-center justify-center
                                                   text-gray-500" v-html="category.icon_svg" />

                                <span v-else class="h-6 w-6 shrink-0" />

                                <Link :href="route('categories.show', category.slug)" class="truncate text-sm
                                                   text-gray-700
                                                   dark:text-gray-200">
                                    {{ getName(category) }}
                                </Link>
                            </span>

                            <svg v-if="category.children?.length" class="h-4 w-4 shrink-0
                                               text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>

                        <div v-if="!filteredCategories.length" class="px-5 py-10 text-center
                                           text-sm text-gray-500">
                            No categories found.
                        </div>
                    </div>
                </div>


            </div>

        </div>
    </aside>
    <div class="fixed inset-0 z-30 hidden bg-gray-800/30 dark:bg-gray-900/90" id="sidebarBackdrop"></div>
</template>

<style scoped>
.sidebar-overlay-enter-active,
.sidebar-overlay-leave-active {
    transition: opacity 0.2s ease;
}

.sidebar-overlay-enter-from,
.sidebar-overlay-leave-to {
    opacity: 0;
}

.sidebar-slide-enter-active,
.sidebar-slide-leave-active {
    transition: transform 0.25s ease;
}

.sidebar-slide-enter-from,
.sidebar-slide-leave-to {
    transform: translateX(-100%);
}
</style>
