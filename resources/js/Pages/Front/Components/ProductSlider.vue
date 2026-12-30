<script setup>
import { ref } from 'vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination } from 'swiper/modules';
import ProductCard from './ProductCard.vue';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

defineProps({
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
    products: {
        type: Array,
        default: () => [],
    },
    viewAllUrl: {
        type: String,
        default: '',
    },
});

const modules = [Navigation, Pagination];
const prevEl = ref(null);
const nextEl = ref(null);

const breakpoints = {
    320: { slidesPerView: 1.5, spaceBetween: 12 },
    640: { slidesPerView: 2.5, spaceBetween: 16 },
    768: { slidesPerView: 3, spaceBetween: 16 },
    1024: { slidesPerView: 4, spaceBetween: 20 },
    1280: { slidesPerView: 5, spaceBetween: 20 },
};
</script>

<template>
    <section v-if="products.length" class="py-8">
        <div class="mb-5 flex items-end justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900 md:text-2xl">{{ title }}</h2>
                <p v-if="subtitle" class="mt-0.5 text-sm text-slate-500">{{ subtitle }}</p>
            </div>
            <a v-if="viewAllUrl" :href="viewAllUrl"
                class="text-sm font-semibold text-teal-600 hover:text-teal-700 hover:underline">
                Lihat Semua →
            </a>
        </div>

        <div class="relative">
            <Swiper :modules="modules" :breakpoints="breakpoints" :navigation="{ prevEl, nextEl }"
                class="product-swiper !pb-2">
                <SwiperSlide v-for="product in products" :key="product.id" class="!h-auto">
                    <ProductCard :product="product" />
                </SwiperSlide>
            </Swiper>

            <button ref="prevEl" type="button" aria-label="Produk sebelumnya" class="slider-nav-btn -left-3 md:-left-4">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" />
                </svg>
            </button>

            <button ref="nextEl" type="button" aria-label="Produk berikutnya"
                class="slider-nav-btn -right-3 md:-right-4">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6" />
                </svg>
            </button>
        </div>
    </section>
</template>

<style scoped>
.slider-nav-btn {
    position: absolute;
    top: 50%;
    z-index: 10;
    display: flex;
    width: 38px;
    height: 38px;
    align-items: center;
    justify-content: center;
    border-radius: 9999px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #0f766e;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transform: translateY(-50%);
    transition: opacity 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
    cursor: pointer;
}

.slider-nav-btn:hover {
    background: #f0fdfa;
}

.slider-nav-btn.swiper-button-disabled {
    opacity: 0;
    pointer-events: none;
}
</style>