<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const thumbnailUrl = computed(() => {
    const img = props.product.images?.[0]?.image;
    if (!img) return '/images/placeholder-product.webp';
    return img.startsWith('http') ? img : `/storage/${img}`;
});

const averageRating = computed(() => {
    const val = props.product.reviews_avg_rating ?? props.product.average_rating ?? 0;
    return Number(val).toFixed(1);
});

const overallScore = computed(() => {
    return props.product.score?.overall_score ?? props.product.score?.score ?? null;
});

const formatPrice = (value) => {
    if (!value) return null;
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
};
</script>

<template>
    <Link :href="`/product/${product.slug}`"
        class="group flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-teal-500 hover:shadow-lg">
        <!-- Image & Badges -->
        <div
            class="relative mb-3 flex aspect-square w-full items-center justify-center overflow-hidden rounded-xl bg-slate-50 p-4">
            <img :src="thumbnailUrl" :alt="product.name" loading="lazy"
                class="h-full w-full object-contain transition duration-300 group-hover:scale-105" />

            <!-- Score Badge -->
            <span v-if="overallScore"
                class="absolute left-2 top-2 rounded-lg bg-teal-600 px-2 py-0.5 text-xs font-bold text-white shadow-sm">
                {{ overallScore }}/100
            </span>

            <!-- Featured Badge -->
            <span v-if="product.is_featured"
                class="absolute right-2 top-2 rounded-lg bg-amber-400 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-slate-900">
                Unggulan
            </span>
        </div>

        <!-- Brand & Category -->
        <div class="mb-1 flex items-center justify-between text-[11px] font-medium text-slate-500">
            <span class="truncate uppercase tracking-wider text-teal-700">
                {{ product.brand?.name ?? 'Brand' }}
            </span>
            <span v-if="product.year">{{ product.year }}</span>
        </div>

        <!-- Product Name -->
        <h3 class="mb-2 line-clamp-2 text-sm font-semibold text-slate-800 group-hover:text-teal-700">
            {{ product.name }}
        </h3>

        <!-- Rating -->
        <div class="mb-3 flex items-center gap-1.5 text-xs text-slate-600">
            <span
                class="inline-flex items-center gap-0.5 rounded bg-emerald-50 px-1.5 py-0.5 font-semibold text-emerald-700">
                ★ {{ averageRating }}
            </span>
            <span class="text-slate-400">
                ({{ product.reviews_count ?? 0 }})
            </span>
        </div>

        <!-- Price / Footer -->
        <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-3">
            <div>
                <p v-if="product.default_variant?.price" class="text-sm font-bold text-slate-900">
                    {{ formatPrice(product.default_variant.price) }}
                </p>
                <p v-else class="text-xs font-medium text-slate-400">
                    Lihat Spesifikasi
                </p>
            </div>
            <span
                class="rounded-lg bg-teal-50 px-2.5 py-1 text-xs font-semibold text-teal-700 transition group-hover:bg-teal-600 group-hover:text-white">
                Detail
            </span>
        </div>
    </Link>
</template>