<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { CATEGORY_THEMES, DEFAULT_THEME } from '@/config/categoryThemes';
import FrontLayout from '@/Layouts/FrontLayout.vue';
import PdfViewerModal from '../Components/PdfViewerModal.vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    relatedProducts: {
        type: Array,
        default: () => [],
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

const isDarkHero = computed(() => theme.value.heroBg?.includes('text-white'));
const hasModule = (moduleName) => theme.value.modules?.includes(moduleName);

// --- Gallery State ---
const activeImageIndex = ref(0);
const productImages = computed(() => {
    if (props.product.images?.length) return props.product.images;
    if (props.product.image) return [{ id: 0, url: props.product.image }];
    return [{ id: 0, url: '/images/placeholder-product.webp' }];
});
const currentImage = computed(() => productImages.value[activeImageIndex.value]?.url);

// --- Overall Score & SVG Ring ---
const overallScore = computed(() => {
    const raw =
        typeof props.product.score === 'object'
            ? props.product.score?.overall_score
            : props.product.score;
    return raw !== null && raw !== undefined ? Number(raw) : null;
});

const scoreCircumference = 2 * Math.PI * 36; // r = 36
const scoreStrokeDashoffset = computed(() => {
    if (overallScore.value === null) return scoreCircumference;
    const clamped = Math.min(100, Math.max(0, overallScore.value));
    return scoreCircumference - (clamped / 100) * scoreCircumference;
});

const getScoreColor = (val) => {
    const num = Number(val);
    if (num >= 80) return { text: 'text-emerald-600', bar: 'bg-emerald-500', stroke: '#10b981' };
    if (num >= 60) return { text: 'text-teal-600', bar: 'bg-teal-500', stroke: '#14b8a6' };
    if (num >= 40) return { text: 'text-amber-500', bar: 'bg-amber-500', stroke: '#f59e0b' };
    return { text: 'text-rose-600', bar: 'bg-rose-500', stroke: '#f43f5e' };
};

// --- Key Highlights (ambil 4-6 spec utama untuk ringkasan hero ala Versus) ---
const keyHighlights = computed(() => {
    if (!Array.isArray(props.product.specifications)) return [];
    const flat = [];
    for (const group of props.product.specifications) {
        for (const item of group.items ?? []) {
            if (item.formatted_value && item.formatted_value !== '-') {
                flat.push(item);
            }
            if (flat.length >= 6) return flat;
        }
    }
    return flat;
});

// --- Best Price Helper ---
const lowestAffiliate = computed(() => {
    if (!props.product.affiliates?.length) return null;
    return [...props.product.affiliates].sort((a, b) => a.price - b.price)[0];
});

const formatCurrency = (amount, currency = 'IDR') => {
    if (amount === null || amount === undefined) return '-';
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: currency || 'IDR',
        maximumFractionDigits: 0,
    }).format(amount);
};

// --- Quick Compare Input ---
const compareSlugInput = ref('');
const startQuickCompare = () => {
    const target = compareSlugInput.value.trim();
    if (!target) {
        router.visit(route('compare.show', { slugs: props.product.slug }));
        return;
    }
    router.visit(route('compare.show', { slugs: `${props.product.slug}-vs-${target}` }));
};

// --- PDF Manual Modal ---
const selectedManual = ref(null);
const openManual = (manual) => (selectedManual.value = manual);
const closeManual = () => (selectedManual.value = null);

// --- FAQ Accordion ---
const openFaqId = ref(null);
const toggleFaq = (id) => {
    openFaqId.value = openFaqId.value === id ? null : id;
};

// --- Quick Navigation Sections ---
const navSections = computed(() => {
    const sections = [{ id: 'overview', label: 'Overview' }];
    if (props.product.attribute_scores?.length) sections.push({ id: 'scores', label: 'Scores' });
    if (hasModule('specs') && props.product.specifications?.length) sections.push({ id: 'specs', label: 'Specs' });
    if (hasModule('nutrition') && props.product.nutrition) sections.push({ id: 'nutrition', label: 'Nutrition' });
    if (hasModule('ingredients') && props.product.ingredients?.length) sections.push({ id: 'ingredients', label: 'Ingredients' });
    if (props.product.labels?.length) sections.push({ id: 'labels', label: 'Labels' });
    if (props.product.affiliates?.length) sections.push({ id: 'prices', label: 'Prices' });
    if (props.product.active_manuals?.length) sections.push({ id: 'manuals', label: 'Manuals' });
    if (props.product.faqs?.length) sections.push({ id: 'faq', label: 'FAQ' });
    sections.push({ id: 'reviews', label: `Reviews (${props.product.reviews_count ?? 0})` });
    return sections;
});
</script>

<template>

    <Head>
        <title>{{ product.meta_title || `${product.name} — Specs, Score & Review` }}</title>
        <meta v-if="product.meta_description" name="description" :content="product.meta_description" />
    </Head>

    <FrontLayout>
        <div class="min-h-screen bg-slate-50 text-slate-900">
            <!-- Accent Top Bar -->
            <div :class="['h-1.5 w-full', theme.accentBar]"></div>

            <!-- Sticky Versus Quick-Jump Header -->
            <div class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2.5 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <img :src="currentImage" :alt="product.name"
                            class="h-8 w-8 shrink-0 rounded-md border border-slate-200 object-contain p-0.5" />
                        <span class="truncate text-sm font-bold text-slate-900">
                            {{ product.name }}
                        </span>
                        <span v-if="overallScore !== null"
                            class="hidden rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-extrabold text-indigo-700 sm:inline-block">
                            {{ overallScore }} pts
                        </span>
                    </div>

                    <!-- Anchor Links -->
                    <nav class="hidden items-center gap-1 overflow-x-auto md:flex">
                        <a v-for="sec in navSections" :key="sec.id" :href="`#${sec.id}`"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                            {{ sec.label }}
                        </a>
                    </nav>

                    <Link v-if="hasModule('compare')" :href="route('compare.show', { slugs: product.slug })"
                        class="shrink-0 rounded-lg bg-indigo-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-indigo-700">
                        + Compare
                    </Link>
                </div>
            </div>

            <!-- Hero Section (Versus 3-Column Overview) -->
            <section id="overview" :class="['border-b border-slate-200 bg-gradient-to-b', theme.heroBg]">
                <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
                    <!-- Breadcrumb -->
                    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium opacity-80">
                        <Link :href="route('home')" class="hover:underline">Home</Link>
                        <template v-for="crumb in breadcrumbs" :key="crumb.slug">
                            <span>/</span>
                            <Link :href="route('categories.show', { category: crumb.slug })" class="hover:underline">
                                {{ crumb.name }}
                            </Link>
                        </template>
                        <span>/</span>
                        <span class="font-semibold">{{ product.name }}</span>
                    </nav>

                    <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                        <!-- Kolom 1: Product Gallery (4 cols) -->
                        <div class="lg:col-span-4">
                            <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                                <div class="flex aspect-square items-center justify-center">
                                    <img :src="currentImage" :alt="product.name"
                                        class="max-h-full w-auto object-contain transition duration-300" />
                                </div>

                                <!-- Thumbnails -->
                                <div v-if="productImages.length > 1"
                                    class="mt-4 flex items-center justify-center gap-2 overflow-x-auto pt-2">
                                    <button v-for="(img, idx) in productImages" :key="img.id ?? idx" type="button"
                                        @click="activeImageIndex = idx" :class="[
                                            'h-14 w-14 shrink-0 overflow-hidden rounded-xl border bg-white p-1 transition',
                                            activeImageIndex === idx
                                                ? 'border-indigo-600 ring-2 ring-indigo-600/20'
                                                : 'border-slate-200 opacity-70 hover:opacity-100',
                                        ]">
                                        <img :src="img.url" :alt="`${product.name} ${idx + 1}`"
                                            class="h-full w-full object-contain" />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom 2: Title, Meta, Key Specs & Compare Bar (5 cols) -->
                        <div class="lg:col-span-5">
                            <div class="flex flex-wrap items-center gap-2">
                                <Link v-if="product.brand" :href="`/brand/${product.brand.slug ?? ''}`" :class="[
                                    'inline-flex items-center rounded-full border px-3 py-0.5 text-xs font-bold uppercase tracking-wider',
                                    theme.badge,
                                ]">
                                    {{ product.brand.name ?? product.brand }}
                                </Link>
                                <span v-if="product.model_number"
                                    class="rounded-full bg-slate-200/70 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                    Model: {{ product.model_number }}
                                </span>
                                <span v-if="product.year"
                                    class="rounded-full bg-slate-200/70 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                    {{ product.year }}
                                </span>
                            </div>

                            <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                                {{ product.name }}
                            </h1>

                            <!-- Rating Bar -->
                            <div class="mt-2.5 flex items-center gap-3 text-sm">
                                <div class="flex items-center gap-1 font-bold text-amber-500">
                                    <span>★</span>
                                    <span>{{ product.average_rating ?? '0.0' }}</span>
                                </div>
                                <a href="#reviews" class="text-xs font-medium underline opacity-80 hover:opacity-100">
                                    {{ product.reviews_count ?? 0 }} user reviews
                                </a>
                                <span v-if="product.country?.name" class="text-xs opacity-70">
                                    • {{ product.country.name }}
                                </span>
                            </div>

                            <p v-if="product.description || product.summary" :class="[
                                'mt-3 text-sm leading-relaxed',
                                isDarkHero ? 'text-slate-300' : 'text-slate-600',
                            ]">
                                {{ product.description || product.summary }}
                            </p>

                            <!-- Key Highlights Grid (Versus Style) -->
                            <div v-if="keyHighlights.length" class="mt-5 grid grid-cols-2 gap-2.5 sm:grid-cols-3">
                                <div v-for="spec in keyHighlights" :key="spec.id"
                                    class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2.5 text-slate-900 shadow-sm">
                                    <div class="truncate text-[11px] font-medium text-slate-500">
                                        {{ spec.label }}
                                    </div>
                                    <div class="mt-0.5 truncate text-xs font-bold text-slate-900">
                                        {{ spec.formatted_value }}
                                    </div>
                                </div>
                            </div>

                            <!-- Versus Quick Compare Box -->
                            <div v-if="hasModule('compare')"
                                class="mt-6 rounded-2xl border border-slate-200/90 bg-white p-3.5 text-slate-900 shadow-sm">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    Compare {{ product.name }} vs...
                                </label>
                                <form @submit.prevent="startQuickCompare" class="mt-2 flex gap-2">
                                    <input v-model="compareSlugInput" type="text"
                                        placeholder="Enter product slug or click Compare..."
                                        class="w-full rounded-xl border-slate-200 text-xs focus:border-indigo-500 focus:ring-indigo-500" />
                                    <button type="submit"
                                        class="shrink-0 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-indigo-700">
                                        VS
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Kolom 3: Versus Score Card & Best Deal (3 cols) -->
                        <div class="space-y-4 lg:col-span-3">
                            <!-- Circular Score Ring Card -->
                            <div v-if="overallScore !== null"
                                class="rounded-2xl border border-slate-200/80 bg-white p-5 text-slate-900 shadow-sm">
                                <div class="flex items-center gap-4">
                                    <div class="relative flex h-20 w-20 shrink-0 items-center justify-center">
                                        <svg class="h-20 w-20 -rotate-90 transform" viewBox="0 0 84 84">
                                            <circle cx="42" cy="42" r="36" stroke="#e2e8f0" stroke-width="7"
                                                fill="transparent" />
                                            <circle cx="42" cy="42" r="36" :stroke="getScoreColor(overallScore).stroke"
                                                stroke-width="7" stroke-linecap="round" fill="transparent"
                                                :stroke-dasharray="scoreCircumference"
                                                :stroke-dashoffset="scoreStrokeDashoffset" />
                                        </svg>
                                        <span class="absolute text-xl font-black text-slate-900">
                                            {{ Math.round(overallScore) }}
                                        </span>
                                    </div>

                                    <div>
                                        <div class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                            Overall Score
                                        </div>
                                        <div class="mt-0.5 text-sm font-extrabold text-slate-900">
                                            {{ overallScore }} / 100 pts
                                        </div>
                                        <p class="mt-1 text-[11px] leading-snug text-slate-500">
                                            Calculated from weighted category benchmarks.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Best Price / Affiliate Box -->
                            <div v-if="lowestAffiliate || product.default_variant?.price"
                                class="rounded-2xl border border-slate-200/80 bg-white p-5 text-slate-900 shadow-sm">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    {{ lowestAffiliate ? 'Best Available Price' : 'Reference Price' }}
                                </div>
                                <div class="mt-1 text-2xl font-extrabold text-slate-900">
                                    {{
                                        lowestAffiliate
                                            ? formatCurrency(lowestAffiliate.price, lowestAffiliate.currency)
                                            : formatCurrency(product.default_variant?.price)
                                    }}
                                </div>
                                <p v-if="lowestAffiliate" class="mt-0.5 text-xs text-slate-500">
                                    at <span
                                        class="font-semibold text-slate-700">{{ lowestAffiliate.store_name || lowestAffiliate.merchant }}</span>
                                </p>
                                <a v-if="lowestAffiliate?.url" :href="lowestAffiliate.url" target="_blank"
                                    rel="nofollow sponsored noopener"
                                    class="mt-4 flex w-full items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-emerald-700">
                                    Check Deal →
                                </a>
                            </div>

                            <!-- Quick PDF Manual Trigger Card -->
                            <div v-if="product.active_manuals?.length"
                                class="rounded-2xl border border-slate-200/80 bg-white p-4 text-slate-900 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">User Manual</div>
                                        <div class="text-[11px] text-slate-500">
                                            {{ product.active_manuals.length }} PDF document(s)
                                        </div>
                                    </div>
                                    <button type="button" @click="openManual(product.active_manuals[0])"
                                        class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                                        Read PDF
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Main Content Container -->
            <main class="mx-auto max-w-7xl space-y-10 px-4 py-10 sm:px-6 lg:px-8">
                <!-- 1. Category Score Breakdown (Versus Feature Bars) -->
                <section v-if="product.attribute_scores?.length" id="scores"
                    class="scroll-mt-20 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                        Performance & Category Breakdown
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Detailed scoring across key evaluation criteria
                    </p>

                    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div v-for="item in product.attribute_scores" :key="item.id"
                            class="rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-bold text-slate-800">
                                    {{ item.attribute?.label || item.attribute?.name || 'Criteria' }}
                                </span>
                                <span :class="['font-extrabold', getScoreColor(item.final_score).text]">
                                    {{ Number(item.final_score).toFixed(0) }}/100
                                </span>
                            </div>
                            <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                                <div :class="['h-full rounded-full transition-all duration-500', getScoreColor(item.final_score).bar]"
                                    :style="{ width: `${Math.min(100, Math.max(0, Number(item.final_score)))}%` }">
                                </div>
                            </div>
                            <p v-if="item.notes" class="mt-2 text-xs text-slate-500">
                                {{ item.notes }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 2. Grouped Specifications (Versus Spec Sheet) -->
                <section v-if="hasModule('specs') && product.specifications?.length" id="specs"
                    class="scroll-mt-20 space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                            Full Specifications
                        </h2>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div v-for="group in product.specifications" :key="group.group"
                            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div class="border-b border-slate-100 bg-slate-50 px-5 py-3.5">
                                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-800">
                                    {{ group.group }}
                                </h3>
                            </div>
                            <div class="divide-y divide-slate-100 px-5">
                                <div v-for="spec in group.items" :key="spec.id"
                                    class="flex items-center justify-between gap-4 py-3 text-sm">
                                    <span class="font-medium text-slate-500">{{ spec.label }}</span>
                                    <span class="text-right font-semibold text-slate-900">
                                        <template v-if="spec.type === 'boolean'">
                                            <span
                                                v-if="spec.value === '1' || spec.value === 'true' || spec.value === true"
                                                class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                                ✓ Yes
                                            </span>
                                            <span v-else
                                                class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-500">
                                                ✕ No
                                            </span>
                                        </template>
                                        <template v-else>
                                            {{ spec.formatted_value }}
                                        </template>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 3. Module: Nutrition (Grocery / Food & Beverage) -->
                <section v-if="hasModule('nutrition') && product.nutrition" id="nutrition"
                    class="scroll-mt-20 rounded-2xl border border-amber-200 bg-amber-50/40 p-6 sm:p-8">
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                        Nutrition Facts
                    </h2>
                    <div class="mt-4 divide-y divide-amber-200/70">
                        <div v-for="(value, label) in product.nutrition" :key="label"
                            class="flex justify-between py-2.5 text-sm">
                            <span class="capitalize text-slate-700">{{ String(label).replace(/_/g, ' ') }}</span>
                            <span class="font-bold text-slate-900">{{ value }}</span>
                        </div>
                    </div>
                </section>

                <!-- 4. Module: Ingredients (Food & Beauty) -->
                <section v-if="hasModule('ingredients') && product.ingredients?.length" id="ingredients"
                    class="scroll-mt-20 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                        Ingredients
                    </h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span v-for="item in product.ingredients" :key="item.id ?? item"
                            :class="['rounded-full border px-3 py-1 text-xs font-medium', theme.badge]">
                            {{ item.name ?? item }}
                            <span v-if="item.pivot?.percentage" class="opacity-75">
                                ({{ item.pivot.percentage }}%)
                            </span>
                        </span>
                    </div>
                </section>

                <!-- 5. Module: Safety Notes -->
                <section
                    v-if="hasModule('safety') && (product.safety_instructions?.length || product.safety_notes?.length)"
                    class="rounded-2xl border border-rose-200 bg-rose-50/50 p-6 sm:p-8">
                    <h2 class="text-xl font-extrabold tracking-tight text-rose-900">
                        Safety & Allergen Notes
                    </h2>
                    <ul class="mt-3 list-disc space-y-1.5 pl-5 text-sm text-rose-800">
                        <li v-for="(note, idx) in product.safety_instructions ?? product.safety_notes"
                            :key="note.id ?? idx">
                            {{ note.instruction ?? note.description ?? note }}
                        </li>
                    </ul>
                </section>

                <!-- 6. Labels & Certifications -->
                <section v-if="product.labels?.length" id="labels"
                    class="scroll-mt-20 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                        Certifications & Labels
                    </h2>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div v-for="label in product.labels" :key="label.id"
                            class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4">
                            <div
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-sm font-bold text-indigo-700">
                                ✓
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-slate-900">{{ label.name }}</span>
                                    <span v-if="label.is_verified"
                                        class="rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800">
                                        Verified
                                    </span>
                                </div>
                                <p v-if="label.description" class="mt-1 text-xs text-slate-600">
                                    {{ label.description }}
                                </p>
                                <p v-if="label.value" class="mt-1 text-xs font-semibold text-slate-700">
                                    Value: {{ label.value }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 7. Price Comparison Table (Affiliates) -->
                <section v-if="product.affiliates?.length" id="prices"
                    class="scroll-mt-20 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                        Where to Buy & Price Comparison
                    </h2>
                    <div class="mt-5 divide-y divide-slate-100">
                        <div v-for="aff in product.affiliates" :key="aff.id"
                            class="flex flex-wrap items-center justify-between gap-4 py-4">
                            <div>
                                <div class="text-sm font-bold text-slate-900">
                                    {{ aff.store_name || aff.merchant }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    Merchant: {{ aff.merchant }}
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <div class="text-base font-extrabold text-slate-900">
                                        {{ formatCurrency(aff.price, aff.currency) }}
                                    </div>
                                </div>
                                <a :href="aff.url" target="_blank" rel="nofollow sponsored noopener"
                                    class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-indigo-700">
                                    Go to Store
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 8. Product Manuals / PDF Guides -->
                <section v-if="product.active_manuals?.length" id="manuals"
                    class="scroll-mt-20 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                        User Manuals & Documentation
                    </h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <div v-for="manual in product.active_manuals" :key="manual.id"
                            class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="min-w-0 pr-3">
                                <p class="truncate text-sm font-bold text-slate-800">{{ manual.title }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    <span class="uppercase">{{ manual.language }}</span>
                                    <span v-if="manual.version"> • {{ manual.version }}</span>
                                    <span v-if="manual.formatted_size"> • {{ manual.formatted_size }}</span>
                                </p>
                            </div>
                            <button type="button" @click="openManual(manual)"
                                class="shrink-0 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-800">
                                Read PDF
                            </button>
                        </div>
                    </div>
                </section>

                <!-- 9. Frequently Asked Questions (FAQ) -->
                <section v-if="product.faqs?.length" id="faq"
                    class="scroll-mt-20 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                        Frequently Asked Questions
                    </h2>
                    <div class="mt-4 divide-y divide-slate-200">
                        <div v-for="faq in product.faqs" :key="faq.id" class="py-3.5">
                            <button type="button" @click="toggleFaq(faq.id)"
                                class="flex w-full items-center justify-between text-left text-sm font-bold text-slate-900">
                                <span>{{ faq.question }}</span>
                                <span class="ml-4 text-slate-400">
                                    {{ openFaqId === faq.id ? '−' : '+' }}
                                </span>
                            </button>
                            <p v-if="openFaqId === faq.id" class="mt-2 text-sm leading-relaxed text-slate-600">
                                {{ faq.answer }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 10. User Reviews -->
                <section id="reviews"
                    class="scroll-mt-20 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                                User Reviews
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Average rating {{ product.average_rating ?? '0.0' }} / 5 from
                                {{ product.reviews_count ?? 0 }} reviews
                            </p>
                        </div>
                    </div>

                    <div v-if="product.reviews?.length" class="mt-6 space-y-4">
                        <div v-for="review in product.reviews" :key="review.id"
                            class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-amber-500">
                                    ★ {{ review.rating }}/5
                                </span>
                                <span v-if="review.created_at" class="text-[11px] text-slate-400">
                                    {{ new Date(review.created_at).toLocaleDateString() }}
                                </span>
                            </div>
                            <p v-if="review.title" class="mt-1 text-sm font-bold text-slate-900">
                                {{ review.title }}
                            </p>
                            <p v-if="review.comment || review.body" class="mt-1 text-sm text-slate-600">
                                {{ review.comment || review.body }}
                            </p>
                        </div>
                    </div>
                    <p v-else class="mt-4 text-sm text-slate-500">
                        No reviews yet for {{ product.name }}.
                    </p>
                </section>
            </main>
        </div>

        <!-- Modal PDF Viewer -->
        <PdfViewerModal :show="Boolean(selectedManual)" :src="selectedManual?.file_url ?? ''"
            :title="selectedManual?.title ?? 'User Manual'" @close="closeManual" />
    </FrontLayout>
</template>