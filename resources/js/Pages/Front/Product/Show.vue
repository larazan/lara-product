<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { CATEGORY_THEMES, DEFAULT_THEME } from '@/config/categoryThemes';
import FrontLayout from '@/Layouts/FrontLayout.vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    rootCategorySlug: {
        type: String,
        default: 'default',
    },
    breadcrumbs: {
        type: Array,
        default: () => [],
    },
});

const theme = computed(() => {
    return CATEGORY_THEMES[props.rootCategorySlug] ?? DEFAULT_THEME;
});

const isDarkHero = computed(() => theme.value.heroBg.includes('text-white'));

const hasModule = (moduleName) => theme.value.modules.includes(moduleName);
</script>

<template>

    <Head :title="`${product.name} — Specs, Score & Review`" />

    <FrontLayout>
        <div class="min-h-screen bg-white text-slate-900">
            <!-- Accent Top Bar -->
            <div :class="['h-1.5 w-full', theme.accentBar]"></div>

            <!-- Hero Section (Themed per Root Category) -->
            <section :class="['bg-gradient-to-b border-b border-slate-200', theme.heroBg]">
                <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
                    <!-- Breadcrumb -->
                    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium opacity-75">
                        <Link :href="route('home')" class="hover:underline">Home</Link>
                        <template v-for="crumb in breadcrumbs" :key="crumb.slug">
                            <span>/</span>
                            <Link :href="route('categories.show', { category: crumb.slug })" class="hover:underline">
                                {{ crumb.name }}
                            </Link>
                        </template>
                    </nav>

                    <div class="grid gap-8 md:grid-cols-12 md:items-center">
                        <!-- Product Image -->
                        <div class="md:col-span-4">
                            <div
                                class="flex aspect-square items-center justify-center rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                                <img :src="product.image" :alt="product.name"
                                    class="max-h-full w-auto object-contain" />
                            </div>
                        </div>

                        <!-- Product Meta & Score -->
                        <div class="md:col-span-8">
                            <span v-if="product.brand" :class="[
                                'inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold uppercase tracking-wider',
                                theme.badge,
                            ]">
                                {{ product.brand }}
                            </span>

                            <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                                {{ product.name }}
                            </h1>

                            <p v-if="product.summary" :class="[
                                'mt-3 max-w-2xl text-sm leading-relaxed sm:text-base',
                                isDarkHero ? 'text-slate-300' : 'text-slate-600',
                            ]">
                                {{ product.summary }}
                            </p>

                            <div class="mt-6 flex flex-wrap items-center gap-4">
                                <div
                                    class="rounded-2xl border border-slate-200/80 bg-white px-5 py-3 text-slate-900 shadow-sm">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                        Overall Score
                                    </div>
                                    <div class="text-2xl font-extrabold">
                                        {{ product.score }}<span
                                            class="text-sm font-semibold text-slate-400">/100</span>
                                    </div>
                                </div>

                                <Link v-if="hasModule('compare')" :href="route('compare.show', { slugs: product.slug })"
                                    class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                                    Compare with another product
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Dynamic Modules Section -->
            <main class="mx-auto max-w-6xl space-y-8 px-4 py-12 sm:px-6 lg:px-8">
                <!-- Module: Specs (Electronics, Automotive, Tools, Furniture, Default) -->
                <section v-if="hasModule('specs')" class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h2 class="text-xl font-bold tracking-tight text-slate-900">
                        Specifications
                    </h2>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div v-for="(value, label) in product.specs" :key="label"
                            class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 text-sm">
                            <span class="font-medium text-slate-500">{{ label }}</span>
                            <span class="font-semibold text-slate-900">{{ value }}</span>
                        </div>
                    </div>
                </section>

                <!-- Module: Nutrition (Grocery / Food & Beverage) -->
                <section v-if="hasModule('nutrition')"
                    class="rounded-2xl border border-amber-200 bg-amber-50/40 p-6 sm:p-8">
                    <h2 class="text-xl font-bold tracking-tight text-slate-900">
                        Nutrition Facts
                    </h2>
                    <div class="mt-4 divide-y divide-amber-200/70">
                        <div v-for="(value, label) in product.nutrition" :key="label"
                            class="flex justify-between py-2.5 text-sm">
                            <span class="text-slate-700">{{ label }}</span>
                            <span class="font-bold text-slate-900">{{ value }}</span>
                        </div>
                    </div>
                </section>

                <!-- Module: Ingredients (Food & Beauty) -->
                <section v-if="hasModule('ingredients')"
                    class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h2 class="text-xl font-bold tracking-tight text-slate-900">
                        Ingredients
                    </h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span v-for="item in product.ingredients" :key="item"
                            :class="['rounded-full border px-3 py-1 text-xs font-medium', theme.badge]">
                            {{ item }}
                        </span>
                    </div>
                </section>

                <!-- Module: Safety Notes (Food, Beauty, Automotive) -->
                <section v-if="hasModule('safety') && product.safety_notes?.length"
                    class="rounded-2xl border border-rose-200 bg-rose-50/50 p-6 sm:p-8">
                    <h2 class="text-xl font-bold tracking-tight text-rose-900">
                        Safety & Allergen Notes
                    </h2>
                    <ul class="mt-3 list-disc space-y-1.5 pl-5 text-sm text-rose-800">
                        <li v-for="note in product.safety_notes" :key="note">
                            {{ note }}
                        </li>
                    </ul>
                </section>
            </main>
        </div>
    </FrontLayout>
</template>