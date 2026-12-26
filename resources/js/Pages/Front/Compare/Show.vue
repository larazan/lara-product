<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import FrontLayout from '@/Layouts/FrontLayout.vue';

interface CompareProduct {
    id: number;
    name: string;
    slug: string;
    url: string;
    year: number | null;
    brand: string | null;
    thumbnail: string | null;
    score: number | null;
    rating: number;
    reviews_count: number;
}

interface SpecCell {
    product_id: number;
    raw: string | null;
    numeric: number | null;
    display: string;
}

interface SpecRow {
    attribute_id: number;
    label: string;
    type: string;
    unit: string | null;
    is_different: boolean;
    winner_product_id: number | null;
    values: SpecCell[];
}

interface SpecGroup {
    id: number;
    label: string;
    icon: string | null;
    rows: SpecRow[];
}

const props = defineProps<{
    locale: string;
    category: {
        id: number;
        title: string;
        slug: string;
        url: string;
    };
    products: CompareProduct[];
    specGroups: SpecGroup[];
    flash?: { error?: string | null };
}>();

const MAX_SLOTS = 4;
const onlyDifferences = ref(false);

const addQuery = ref('');
const searchResults = ref<{ id: number; name: string; slug: string; brand: string | null; thumbnail: string | null }[]>([]);
const isSearching = ref(false);
let searchTimer: ReturnType<typeof setTimeout> | null = null;

watch(addQuery, (val) => {
    if (searchTimer) clearTimeout(searchTimer);
    if (!val.trim()) {
        searchResults.value = [];
        return;
    }

    searchTimer = setTimeout(async () => {
        isSearching.value = true;
        try {
            const params = new URLSearchParams({
                category_id: String(props.category.id),
                q: val.trim(),
            });
            props.products.forEach((p) => params.append('exclude[]', String(p.id)));

            const res = await fetch(`/${props.locale}/compare-search?${params.toString()}`);
            if (res.ok) {
                searchResults.value = await res.json();
            }
        } finally {
            isSearching.value = false;
        }
    }, 220);
});

const visibleGroups = computed(() => {
    if (!onlyDifferences.value) return props.specGroups;

    return props.specGroups
        .map((group) => ({
            ...group,
            rows: group.rows.filter((row) => row.is_different),
        }))
        .filter((group) => group.rows.length > 0);
});

function navigateWithSlugs(slugs: string[]) {
    if (!slugs.length) {
        router.get(props.category.url);
        return;
    }
    router.get(`/${props.locale}/compare/${slugs.join('-vs-')}`);
}

function addProduct(slug: string) {
    if (props.products.length >= MAX_SLOTS) return;
    addQuery.value = '';
    searchResults.value = [];
    navigateWithSlugs([...props.products.map((p) => p.slug), slug]);
}

function removeProduct(id: number) {
    const remaining = props.products.filter((p) => p.id !== id).map((p) => p.slug);
    navigateWithSlugs(remaining);
}

const pageTitle = computed(() =>
    props.products.map((p) => p.name).join(' vs ') + ` - ${props.category.title} Comparison`
);
</script>

<template>
    <FrontLayout>

        <Head :title="pageTitle" />

        <div class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
            <!-- Top Header -->
            <header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <a :href="category.url"
                                class="text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400">
                                ← Back to {{ category.title }}
                            </a>
                            <h1 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">
                                {{products.map((p) => p.name).join(' vs ')}}
                            </h1>
                        </div>

                        <label
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm font-medium dark:border-slate-700 dark:bg-slate-800">
                            <input v-model="onlyDifferences" type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 text-indigo-600" />
                            <span>Highlight differences only</span>
                        </label>
                    </div>

                    <div v-if="flash?.error"
                        class="mt-4 rounded-xl border border-amber-300 bg-amber-50 px-4 py-2.5 text-sm text-amber-800 dark:border-amber-700 dark:bg-amber-950/60 dark:text-amber-200">
                        {{ flash.error }}
                    </div>
                </div>
            </header>

            <!-- Tabel Perbandingan ala GSMArena -->
            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div
                    class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <table class="w-full min-w-[760px] border-collapse text-sm">
                        <!-- Sticky Product Header -->
                        <thead class="sticky top-0 z-20 bg-white/95 backdrop-blur dark:bg-slate-900/95">
                            <tr class="border-b border-slate-200 dark:border-slate-800">
                                <th
                                    class="w-48 p-4 text-left align-top text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Specification
                                </th>

                                <th v-for="product in products" :key="product.id"
                                    class="w-60 border-l border-slate-100 p-4 text-left align-top dark:border-slate-800">
                                    <div class="flex items-start justify-between gap-2">
                                        <span
                                            class="text-[11px] font-semibold uppercase text-indigo-600 dark:text-indigo-400">
                                            {{ product.brand ?? category.title }}
                                        </span>
                                        <button v-if="products.length > 1" type="button"
                                            class="rounded px-1.5 py-0.5 text-xs text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800"
                                            title="Remove" @click="removeProduct(product.id)">
                                            ✕
                                        </button>
                                    </div>

                                    <div class="mt-2 flex items-center gap-3">
                                        <img v-if="product.thumbnail" :src="product.thumbnail" :alt="product.name"
                                            class="h-14 w-14 rounded-lg border border-slate-100 object-contain p-1 dark:border-slate-800" />
                                        <div>
                                            <a :href="product.url" class="font-bold leading-snug hover:text-indigo-600">
                                                {{ product.name }}
                                            </a>
                                            <div
                                                class="mt-1 flex items-center gap-2 text-xs font-normal text-slate-500">
                                                <span v-if="product.score !== null"
                                                    class="rounded bg-emerald-50 px-1.5 py-0.5 font-semibold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                                                    {{ product.score }}
                                                </span>
                                                <span>★ {{ product.rating }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </th>

                                <!-- Slot Tambah Produk Se-Kategori -->
                                <th v-if="products.length < MAX_SLOTS"
                                    class="w-60 border-l border-slate-100 p-4 text-left align-top font-normal dark:border-slate-800">
                                    <p class="text-xs font-semibold text-slate-500">Compare with ({{ category.title }})
                                    </p>
                                    <div class="relative mt-2">
                                        <input v-model="addQuery" type="search" placeholder="Type model name..."
                                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs outline-none focus:border-indigo-500 dark:border-slate-700 dark:bg-slate-800" />

                                        <ul v-if="searchResults.length > 0"
                                            class="absolute left-0 right-0 top-full z-30 mt-1 max-h-56 overflow-y-auto rounded-lg border border-slate-200 bg-white shadow-lg dark:border-slate-700 dark:bg-slate-900">
                                            <li v-for="item in searchResults" :key="item.id">
                                                <button type="button"
                                                    class="flex w-full items-center gap-2 px-3 py-2 text-left text-xs hover:bg-indigo-50 dark:hover:bg-slate-800"
                                                    @click="addProduct(item.slug)">
                                                    <img v-if="item.thumbnail" :src="item.thumbnail" :alt="item.name"
                                                        class="h-6 w-6 rounded object-contain" />
                                                    <div>
                                                        <div class="font-semibold">{{ item.name }}</div>
                                                        <div class="text-[10px] text-slate-500">{{ item.brand }}</div>
                                                    </div>
                                                </button>
                                            </li>
                                        </ul>
                                        <p v-else-if="isSearching" class="mt-1 text-[11px] text-slate-400">Searching...
                                        </p>
                                    </div>
                                </th>
                            </tr>
                        </thead>

                        <!-- Body Spesifikasi per Group -->
                        <tbody>
                            <template v-for="group in visibleGroups" :key="group.id">
                                <tr class="bg-slate-100/80 dark:bg-slate-800/70">
                                    <th :colspan="products.length + 1 + (products.length < MAX_SLOTS ? 1 : 0)"
                                        class="px-4 py-2.5 text-left text-xs font-bold uppercase tracking-wider text-indigo-700 dark:text-indigo-300">
                                        <span v-if="group.icon" class="mr-1.5">{{ group.icon }}</span>
                                        {{ group.label }}
                                    </th>
                                </tr>

                                <tr v-for="row in group.rows" :key="row.attribute_id"
                                    class="border-t border-slate-100 dark:border-slate-800"
                                    :class="row.is_different ? 'bg-amber-50/40 dark:bg-amber-950/10' : ''">
                                    <td class="px-4 py-3 font-medium text-slate-600 dark:text-slate-300">
                                        {{ row.label }}
                                    </td>

                                    <td v-for="cell in row.values" :key="`${row.attribute_id}-${cell.product_id}`"
                                        class="border-l border-slate-100 px-4 py-3 dark:border-slate-800" :class="row.winner_product_id === cell.product_id
                                            ? 'font-bold text-emerald-700 dark:text-emerald-400'
                                            : ''">
                                        {{ cell.display }}
                                    </td>

                                    <td v-if="products.length < MAX_SLOTS"
                                        class="border-l border-slate-100 px-4 py-3 text-slate-300 dark:border-slate-800 dark:text-slate-700">
                                        —
                                    </td>
                                </tr>
                            </template>

                            <tr v-if="visibleGroups.length === 0">
                                <td :colspan="products.length + 2"
                                    class="px-4 py-12 text-center text-sm text-slate-500">
                                    Tidak ada perbedaan spesifikasi untuk filter ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </FrontLayout>
</template>