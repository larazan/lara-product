<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
    locale: {
        type: String,
        default: 'en',
    },
    open: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits(['close'])

const history = ref([])
const search = ref('')

const currentCategory = computed(() =>
    history.value[history.value.length - 1] ?? null
)

const currentCategories = computed(() =>
    currentCategory.value?.children ?? props.categories
)

const breadcrumbs = computed(() => history.value)

const getName = (category) => {
    if (typeof category.name === 'string') {
        return category.name
    }

    return category.name?.[props.locale]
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

watch(() => props.open, (value) => {
    if (!value) reset()
})

watch(() => props.open, (value) => {
    document.body.style.overflow = value ? 'hidden' : ''
})

onMounted(() => {
    document.addEventListener('keydown', handleEscape)
})

onUnmounted(() => {
    document.removeEventListener('keydown', handleEscape)
    document.body.style.overflow = ''
})
</script>

<template>
    <Teleport to="body">
        <Transition name="sidebar-overlay">
            <div v-if="open" class="fixed inset-0 z-[100]" @click.self="close">
                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/60" @click="close" />

                <!-- Sidebar -->
                <Transition name="sidebar-slide">
                    <aside class="absolute inset-y-0 left-0 flex w-[320px]
                               max-w-[85vw] flex-col bg-white shadow-2xl
                               dark:bg-gray-900 sm:w-[365px]" @click.stop>
                        <!-- Header -->
                        <div class="flex items-center justify-between
                                   bg-slate-800 px-5 py-4 text-white">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center
                                           justify-center rounded-full
                                           bg-white/10">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 7h18M3 12h18M3 17h18" stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="font-semibold">
                                        Browse Categories
                                    </h2>
                                    <p class="text-xs text-gray-300">
                                        Explore all products
                                    </p>
                                </div>
                            </div>

                            <button @click="close" class="rounded-md p-2 hover:bg-white/10" aria-label="Close sidebar">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="m6 6 12 12M18 6 6 18" stroke-width="2" stroke-linecap="round" />
                                </svg>
                            </button>
                        </div>

                        <!-- Search -->
                        <div class="border-b border-gray-200 p-4
                                    dark:border-gray-700">
                            <div class="relative">
                                <input v-model="search" type="search" placeholder="Search categories..." class="w-full rounded-lg border
                                           border-gray-300 bg-gray-50
                                           py-2.5 pl-10 pr-3 text-sm
                                           outline-none focus:border-blue-500
                                           focus:ring-1 focus:ring-blue-500
                                           dark:border-gray-700
                                           dark:bg-gray-800
                                           dark:text-white" />

                                <svg class="absolute left-3 top-3 h-4 w-4
                                           text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7" stroke-width="2" />
                                    <path d="m16 16 4 4" stroke-width="2" />
                                </svg>
                            </div>
                        </div>

                        <!-- Navigation -->
                        <div class="flex-1 overflow-y-auto">

                            <!-- Breadcrumb -->
                            <div class="flex flex-wrap items-center gap-1
                                        border-b border-gray-100 px-5 py-3
                                        text-xs dark:border-gray-800">

                                <button @click="reset" class="hover:text-blue-600" :class="{
                                    'font-semibold text-blue-600':
                                        history.length === 0
                                }">
                                    All Categories
                                </button>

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
                                       border-b border-gray-100 px-5 py-4
                                       text-sm font-semibold
                                       hover:bg-gray-50
                                       dark:border-gray-800
                                       dark:hover:bg-gray-800">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>

                                Back
                            </button>

                            <!-- Current category -->
                            <div v-if="currentCategory && !search" class="border-b border-gray-100 p-4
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
                                           justify-between gap-3 px-5 py-3
                                           text-left transition
                                           hover:bg-gray-50
                                           dark:hover:bg-gray-800">
                                    <span class="flex min-w-0 items-center
                                                 gap-3">
                                        <span v-if="category.icon_svg" class="flex h-6 w-6 shrink-0
                                                   items-center justify-center
                                                   text-gray-500" v-html="category.icon_svg" />

                                        <span v-else class="h-6 w-6 shrink-0" />

                                        <span class="truncate text-sm
                                                   text-gray-700
                                                   dark:text-gray-200">
                                            {{ getName(category) }}
                                        </span>
                                    </span>

                                    <svg v-if="category.children?.length" class="h-4 w-4 shrink-0
                                               text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                        <!-- Footer -->
                        <div class="border-t border-gray-200 p-4
                                   dark:border-gray-700">
                            <button @click="close" class="w-full rounded-lg bg-gray-100
                                       px-4 py-2.5 text-sm font-medium
                                       text-gray-700 hover:bg-gray-200
                                       dark:bg-gray-800 dark:text-gray-200">
                                Close Menu
                            </button>
                        </div>
                    </aside>
                </Transition>
            </div>
        </Transition>
    </Teleport>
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
