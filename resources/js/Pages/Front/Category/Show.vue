<script setup lang="ts">
import { ref, watch } from 'vue';
import { Head, router, Link } from '@inertiajs/vue3';
import FrontLayout from '@/Layouts/FrontLayout.vue';
import DynamicCategoryFilters, { type FilterSchema } from '../Components/DynamicCategoryFilters.vue';

interface ProductItem {
    id: number;
    name: string;
    slug: string;
    url: string;
    year: number | null;
    brand: { id: number; name: string; slug: string } | null;
    thumbnail: string | null;
    score: number | null;
    rating: number;
    reviews_count: number;
    highlights: { label: string; value: string; unit: string | null }[];
}

export interface BreadcrumbItem {
    name: string;
    slug: string;
    url?: string;
}

const props = defineProps<{
    locale: string;
    category: {
        id: number;
        title: string;
        slug: string;
        description: string | null;
        breadcrumb: BreadcrumbItem[];
        subcategories: { id: number; title: string; slug: string; url: string }[];
    };
    filterSchema: FilterSchema;
    filters: {
        q: string;
        brands: number[];
        labels: number[];
        year_min: number | null;
        year_max: number | null;
        sort: string;
        attrs: Record<string, any>;
    };
    products: {
        data: ProductItem[];
        total: number;
        links: { url: string | null; label: string; active: boolean }[];
    };
}>();


const q = ref(props.filters.q ?? '');
const sort = ref(props.filters.sort ?? 'score');
const filterState = ref({
    brands: [...(props.filters.brands ?? [])],
    labels: [...(props.filters.labels ?? [])],
    year_min: props.filters.year_min ?? null,
    year_max: props.filters.year_max ?? null,
    attrs: JSON.parse(JSON.stringify(props.filters.attrs ?? {})),
});

let timer: ReturnType<typeof setTimeout> | null = null;

function applyFilters() {
    const payload: Record<string, any> = { sort: sort.value };
    if (q.value.trim()) payload.q = q.value.trim();
    if (filterState.value.brands.length) payload.brands = filterState.value.brands;
    if (filterState.value.labels.length) payload.labels = filterState.value.labels;
    if (filterState.value.year_min !== null) payload.year_min = filterState.value.year_min;
    if (filterState.value.year_max !== null) payload.year_max = filterState.value.year_max;
    if (Object.keys(filterState.value.attrs).length) payload.attrs = filterState.value.attrs;

    router.get(`/${props.locale}/${props.category.slug}`, payload, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

watch(
    [q, sort, filterState],
    () => {
        if (timer) clearTimeout(timer);
        timer = setTimeout(applyFilters, 220);
    },
    { deep: true }
);

function resetAll() {
    q.value = '';
    sort.value = 'score';
    filterState.value = { brands: [], labels: [], year_min: null, year_max: null, attrs: {} };
}
</script>

<template>
    <FrontLayout>

        <Head :title="`Best ${category.title} Comparison`" />

        <div class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
            <header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <!-- <pre>{{ props.category.breadcrumb }}</pre> -->
                <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 lg:px-8">
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                        <Link href="/" class="hover:text-teal-600 hover:underline">
                            Home
                        </Link>

                        <template v-for="(item, index) in category.breadcrumb" :key="item.slug">
                            <span class="text-slate-400">/</span>

                            <span v-if="index === category.breadcrumb.length - 1" class="font-medium text-slate-700"
                                aria-current="page">
                                {{ item.name }}
                            </span>

                            <Link v-else :href="item.url || `/${item.slug}`"
                                class="hover:text-teal-600 hover:underline">
                                {{ item.name }}
                            </Link>
                        </template>
                    </nav>
                    <div class="mt-2 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div>
                            <h1 class="text-3xl font-bold tracking-tight">{{ category.title }}</h1>
                            <p v-if="category.description"
                                class="mt-1.5 max-w-2xl text-sm text-slate-600 dark:text-slate-400">
                                {{ category.description }}
                            </p>
                        </div>
                        <div class="text-sm font-medium text-slate-600 dark:text-slate-300">
                            {{ products.total.toLocaleString() }} items
                        </div>
                    </div>

                    <div v-if="category.subcategories.length" class="mt-5 flex flex-wrap gap-2">
                        <a v-for="sub in category.subcategories" :key="sub.id" :href="sub.url"
                            class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium hover:border-indigo-500 hover:text-indigo-600 dark:border-slate-700 dark:bg-slate-800">
                            {{ sub.title }}
                        </a>
                    </div>
                </div>
            </header>

            <main class="mx-auto grid max-w-7xl grid-cols-12 gap-6 px-4 py-8 sm:px-6 lg:grid-cols-12 lg:px-8">
                <div class="col-span-5 lg:col-span-3">
                    <DynamicCategoryFilters v-model="filterState" :schema="filterSchema" @reset="resetAll" />
                </div>

                <section class="col-span-7 space-y-4 lg:col-span-9">
                    <div
                        class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800 dark:bg-slate-900">
                        <input v-model="q" type="search" :placeholder="`Search in ${category.title}...`"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm sm:max-w-sm dark:border-slate-700 dark:bg-slate-800" />
                        <select v-model="sort"
                            class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                            <option value="score">Highest Score</option>
                            <option value="newest">Newest</option>
                            <option value="rating">Top Rated</option>
                            <option value="name">Name (A–Z)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-1 xl:grid-cols-3">
                        <article v-for="item in products.data" :key="item.id"
                            class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <span class="text-xs font-medium text-indigo-600 dark:text-indigo-400">
                                        {{ item.brand?.name ?? 'Generic' }}
                                    </span>
                                    <span v-if="item.score !== null"
                                        class="rounded-lg bg-emerald-50 px-2 py-0.5 text-xs font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                                        {{ item.score }}
                                    </span>
                                </div>

                                <a :href="item.url" class="mt-2 block text-base font-semibold hover:text-indigo-600">
                                    {{ item.name }}
                                </a>

                                <dl class="mt-3 space-y-1 text-xs">
                                    <div v-for="h in item.highlights" :key="h.label"
                                        class="flex justify-between gap-2 border-t border-slate-100 pt-1 dark:border-slate-800">
                                        <dt class="text-slate-500">{{ h.label }}</dt>
                                        <dd class="font-medium">{{ h.value }} {{ h.unit ?? '' }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="mt-4 flex items-center justify-between pt-3 text-xs text-slate-500">
                                <span>{{ item.year ?? '-' }}</span>
                                <span>★ {{ item.rating }} ({{ item.reviews_count }})</span>
                            </div>
                        </article>
                    </div>
                </section>
            </main>
        </div>
    </FrontLayout>
</template>