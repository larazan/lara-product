<script setup>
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

        <Swiper :modules="modules" :breakpoints="breakpoints" navigation class="product-swiper !pb-2">
            <SwiperSlide v-for="product in products" :key="product.id" class="!h-auto">
                <ProductCard :product="product" />
            </SwiperSlide>
        </Swiper>
    </section>
</template>

<style scoped>
:deep(.swiper-button-next),
:deep(.swiper-button-prev) {
    width: 38px;
    height: 38px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 9999px;
    color: #0f766e;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

:deep(.swiper-button-next::after),
:deep(.swiper-button-prev::after) {
    font-size: 14px;
    font-weight: 800;
}

:deep(.swiper-button-disabled) {
    opacity: 0;
    pointer-events: none;
}
</style>