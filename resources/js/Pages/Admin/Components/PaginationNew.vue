<script setup>
import { router } from '@inertiajs/vue3'
import { computed } from 'vue';

const props = defineProps({
    pagination: {
        type: Object,
        required: true,
    },
    limit: { type: Number, default: 5 },
})

// 🧮 Compute visible pages with ellipses
const pagesWithEllipsis = computed(() => {
    const total = props.pagination.meta.last_page
    const current = props.pagination.meta.current_page
    const half = Math.floor(props.limit / 2)

    let start = Math.max(1, current - half)
    let end = Math.min(total, start + props.limit - 1)

    if (end - start + 1 < props.limit) {
        start = Math.max(1, end - props.limit + 1)
    }

    const pages = []
    for (let i = start; i <= end; i++) pages.push(i)

    // Add ellipsis before and after if needed
    if (start > 1) {
        if (start > 2) pages.unshift('...')
        pages.unshift(1)
    }
    if (end < total) {
        if (end < total - 1) pages.push('...')
        pages.push(total)
    }

    return pages
})

const navigate = (url) => {
    if (!url) return

    router.visit(url, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}


// 🔁 Handle page change with Inertia
const changePage = (page) => {
    if (page < 1 || page > props.pagination.meta.last_page || page === props.pagination.meta.current_page) return

    router.get(
        props.pagination.meta.path,
        { page },
        { preserveState: true, preserveScroll: true }
    )
}
</script>

<template>
    <div v-if="pagination?.meta && pagination.meta.last_page > 1"
        class="sticky bottom-0 right-0 items-center w-full p-4 bg-white border-t border-gray-200 sm:flex sm:justify-between dark:bg-gray-800 dark:border-gray-700">
        <!-- Pagination Information -->
        <div class="flex items-center mb-4 sm:mb-0">
            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">Showing <span
                    class="font-semibold text-gray-900 dark:text-white">{{ pagination.meta.from ?? 0 }}-{{
                        pagination.meta.to ?? 0 }}</span> of <span class="font-semibold text-gray-900 dark:text-white">{{
                        pagination.meta.total }}</span></span>
        </div>

        <nav aria-label="Page navigation example">
            <ul class="flex items-center -space-x-px h-8 text-sm">
                <li>
                    <button @click="changePage(1)" :disabled="pagination.meta.current_page === 1"
                        class="page-button rounded-l-lg">
                        «
                    </button>
                </li>
                <li>
                    <button @click="changePage(pagination.meta.current_page - 1)"
                        :disabled="pagination.meta.current_page === 1" class="page-button">
                        ‹
                    </button>
                </li>

                <template v-for="(page, index) in pagesWithEllipsis" :key="index">
                    <span v-if="page === '...'" class="px-3 py-1 text-gray-400 select-none">...</span>

                    <li v-else>
                        <button @click="changePage(page)"
                            :class="{ '!bg-white !text-teal-500 hover:text-white hover:cursor-text hover:bg-primary-400': pagination.meta.current_page === page }"
                            class="page-button">
                            {{ page }}
                        </button>
                    </li>

                </template>


                <li>
                    <button @click="changePage(pagination.meta.current_page + 1)"
                        :disabled="pagination.meta.current_page === pagination.meta.last_page" class="page-button">
                        ›
                    </button>
                </li>
                <li>
                    <button @click="changePage(pagination.meta.last_page)"
                        :disabled="pagination.meta.current_page === pagination.meta.last_page"
                        class="page-button rounded-r-lg">
                        »
                    </button>
                </li>
            </ul>
        </nav>

        <!-- Pagination Links -->
        <!-- <div class="flex items-center gap-1">
            <template v-for="(link, index) in pagination.links" :key="index">
                <button type="button" @click="navigate(link.url)" :disabled="!link.url || link.active" :class="[
                    'min-w-9 h-9 px-3 rounded-lg text-sm font-medium border transition-colors',
                    link.active
                        ? 'bg-indigo-600 text-white border-indigo-600 cursor-default'
                        : link.url
                            ? 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700'
                            : 'bg-gray-50 dark:bg-gray-900 text-gray-400 dark:text-gray-600 border-gray-200 dark:border-gray-800 cursor-not-allowed',
                ]" v-html="link.label" />
            </template>
        </div> -->
    </div>
</template>

<style scoped>
.page-button {
    @apply flex h-8 items-center justify-center border border-teal-300 bg-teal-500 px-3 leading-tight text-white hover:bg-teal-400 hover:text-white disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700;
}
</style>
