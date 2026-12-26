<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import FrontLayout from '@/Layouts/FrontLayout.vue';
import CategorySubtree, { type CategoryNode } from '../Components/CategorySubtree.vue';

interface Props {
    categories: CategoryNode[];
    filters: {
        q?: string;
    };
    stats: {
        root_count: number;
        total_products: number;
    };
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters.q ?? '');
const onlyWithProducts = ref(false);
const expandedIds = ref<Record<number, boolean>>({});

let searchTimeout: ReturnType<typeof setTimeout> | null = null;

watch(searchQuery, (value) => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(
            '/categories',
            value.trim() ? { q: value.trim() } : {},
            { preserveState: true, replace: true, only: ['categories', 'filters'] }
        );
    }, 250);
});

const displayedCategories = computed(() => {
    if (!onlyWithProducts.value) return props.categories;

    return props.categories.filter(
        (cat) => cat.products_count > 0 || cat.children.some((c) => c.products_count > 0)
    );
});

function toggleExpand(id: number) {
    expandedIds.value[id] = !expandedIds.value[id];
}

function sanitizeSvg(svg: string | null): string | null {
    if (!svg) return null;
    // Pembersihan dasar untuk mencegah <script> atau event handler inline
    return svg
        .replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, '')
        .replace(/\son\w+="[^"]*"/gi, '');
}
</script>

<template>

    <FrontLayout>

        <Head title="Categories" />

        <div class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
            <!-- Header ala direktori Versus -->
            <header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p
                                class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">
                                Directory
                            </p>
                            <h1 class="mt-1 text-3xl font-bold tracking-tight sm:text-4xl">
                                Categories
                            </h1>
                            <p class="mt-2 max-w-2xl text-sm text-slate-600 dark:text-slate-400">
                                Jelajahi kategori utama dan sub-kategori untuk membandingkan produk, atribut, serta
                                spesifikasi.
                            </p>
                        </div>

                        <div class="flex gap-6 text-sm">
                            <div>
                                <div class="text-2xl font-bold">{{ stats.root_count }}</div>
                                <div class="text-slate-500 dark:text-slate-400">Main categories</div>
                            </div>
                            <div class="border-l border-slate-200 pl-6 dark:border-slate-800">
                                <div class="text-2xl font-bold">{{ stats.total_products.toLocaleString() }}</div>
                                <div class="text-slate-500 dark:text-slate-400">Products</div>
                            </div>
                        </div>
                    </div>

                    <!-- Search & Filter Bar -->
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="relative w-full sm:max-w-md">
                            <input v-model="searchQuery" type="search" placeholder="Cari kategori atau sub-kategori..."
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:focus:bg-slate-900" />
                        </div>

                        <label
                            class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                            <input v-model="onlyWithProducts" type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                            <span>Hanya yang memiliki produk</span>
                        </label>
                    </div>
                </div>
            </header>

            <!-- Grid Kategori -->
            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <div v-if="displayedCategories.length === 0"
                    class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-slate-700 dark:bg-slate-900">
                    <p class="text-base font-medium">Kategori tidak ditemukan</p>
                    <p class="mt-1 text-sm text-slate-500">Coba kata kunci lain atau reset filter.</p>
                    <button type="button"
                        class="mt-4 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500"
                        @click="searchQuery = ''; onlyWithProducts = false;">
                        Reset pencarian
                    </button>
                </div>

                <div v-else class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <article v-for="category in displayedCategories" :key="category.id"
                        class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:border-indigo-300 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-indigo-700">
                        <div>
                            <!-- Card Header -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950/70 dark:text-indigo-400">
                                        <span v-if="sanitizeSvg(category.icon_svg)"
                                            class="h-6 w-6 [&>svg]:h-6 [&>svg]:w-6"
                                            v-html="sanitizeSvg(category.icon_svg)" />
                                        <span v-else class="text-base font-bold">
                                            {{ category.title.slice(0, 1).toUpperCase() }}
                                        </span>
                                    </div>

                                    <div>
                                        <a :href="category.url"
                                            class="text-lg font-semibold leading-snug hover:text-indigo-600 dark:hover:text-indigo-400">
                                            {{ category.title }}
                                        </a>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ category.products_count.toLocaleString() }} produk
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <p v-if="category.description"
                                class="mt-3 line-clamp-2 text-sm text-slate-600 dark:text-slate-400">
                                {{ category.description }}
                            </p>

                            <!-- Sub-categories -->
                            <div v-if="category.children.length" class="mt-4">
                                <CategorySubtree
                                    :nodes="expandedIds[category.id] ? category.children : category.children.slice(0, 6)" />
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div
                            class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
                            <button v-if="category.children.length > 6" type="button"
                                class="font-medium text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400"
                                @click="toggleExpand(category.id)">
                                {{ expandedIds[category.id] ? 'Sembunyikan' : `+${category.children.length - 6}
                                sub-kategori` }}
                            </button>
                            <span v-else class="text-slate-400">
                                {{ category.children.length }} sub-kategori
                            </span>

                            <a :href="category.url"
                                class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">
                                Lihat semua →
                            </a>
                        </div>
                    </article>
                </div>
            </main>
        </div>
    </FrontLayout>
</template>