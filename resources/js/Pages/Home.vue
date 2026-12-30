<script setup>
import { ref, watch } from "vue";
import { Head, Link, usePage } from "@inertiajs/vue3";
import FrontLayout from '@/Layouts/FrontLayout.vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Autoplay, Pagination } from 'swiper/modules';
import ProductSlider from "./Front/Components/ProductSlider.vue";

import 'swiper/css';
import 'swiper/css/pagination';

defineProps({
    featuredProducts: { type: Array, default: () => [] },
    latestProducts: { type: Array, default: () => [] },
    topRatedProducts: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
    brands: { type: Array, default: () => [] },
});

const page = usePage()
const selectedLocale = ref(page.props.locale);

const getCatName = (category) => {
    if (typeof category.name === 'string') {
        return category.name
    }

    const locale = selectedLocale.value

    return category.name?.[locale]
        || category.name?.en
        || category.name?.id
        || ''
}

const heroBanners = [
    {
        title: 'Bandingkan Spesifikasi & Skor Produk Lebih Cepat',
        subtitle: 'Data lengkap mulai dari fitur, komposisi, rating pengguna, hingga harga terbaru.',
        cta: 'Jelajahi Produk',
        href: '/products',
        bg: 'from-teal-700 to-emerald-600',
    },
    {
        title: 'Temukan Produk Terbaik di Kelasnya',
        subtitle: 'Cek perbandingan side-by-side dengan sistem skor objektif berbasis atribut.',
        cta: 'Lihat Produk Unggulan',
        href: '/products?featured=1',
        bg: 'from-slate-900 to-teal-900',
    },
];

const features = [
    { title: 'Skor Objektif', desc: 'Dihitung otomatis dari bobot tiap atribut kategori.' },
    { title: 'Data Terverifikasi', desc: 'Dilengkapi label, registrasi, dan spesifikasi resmi.' },
    { title: 'Ulasan Pengguna', desc: 'Rating dan review jujur dari komunitas.' },
    { title: 'Perbandingan Mudah', desc: 'Bandingkan banyak produk dalam satu layar.' },
];

const params = route().params;

watch(
    () => page.props.locale,
    val => selectedLocale.value = val
)
</script>

<template>
    <FrontLayout>

        <Head title="Home" />

        <div class="min-h-screen bg-slate-50 text-slate-800">
            <!-- Hero Banner Slider -->
            <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                <Swiper :modules="[Autoplay, Pagination]" :autoplay="{ delay: 4500, disableOnInteraction: false }"
                    :pagination="{ clickable: true }" loop class="overflow-hidden rounded-3xl shadow-md">
                    <SwiperSlide v-for="(banner, idx) in heroBanners" :key="idx">
                        <div class="flex min-h-[260px] flex-col justify-center bg-gradient-to-r px-8 py-12 text-white md:min-h-[320px] md:px-14"
                            :class="banner.bg">
                            <div class="max-w-2xl">
                                <h1 class="text-2xl font-extrabold leading-tight md:text-4xl">
                                    {{ banner.title }}
                                </h1>
                                <p class="mt-3 text-sm text-white/90 md:text-base">
                                    {{ banner.subtitle }}
                                </p>
                                <Link :href="banner.href"
                                    class="mt-6 inline-flex items-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-teal-800 shadow transition hover:bg-teal-50">
                                    {{ banner.cta }}
                                </Link>
                            </div>
                        </div>
                    </SwiperSlide>
                </Swiper>
            </section>

            <!-- Quick Categories (Cashify Style) -->
            <section v-if="categories.length" class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 lg:px-8">
                <h2 class="mb-4 text-lg font-bold text-slate-900">Jelajahi Kategori</h2>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-6">
                    <Link v-for="cat in categories" :key="cat.id" :href="`/category/${cat.slug}`"
                        class="flex flex-col items-center justify-center rounded-2xl border border-slate-200 bg-white p-4 text-center transition hover:border-teal-500 hover:shadow-md">
                        <div
                            class="mb-2 flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-lg font-bold text-teal-700">
                            {{ getCatName(cat).charAt(0).toUpperCase() }}
                        </div>
                        <span class="line-clamp-1 text-xs font-semibold text-slate-700">
                            {{ getCatName(cat) }}
                        </span>
                    </Link>
                </div>
            </section>

            <!-- Product Sliders -->
            <div class="mx-auto max-w-7xl divide-y divide-slate-200 px-4 sm:px-6 lg:px-8">
                <ProductSlider title="Produk Unggulan" subtitle="Pilihan terbaik dan paling banyak dicari"
                    :products="featuredProducts" view-all-url="/products?featured=1" />

                <ProductSlider title="Rilis Terbaru" subtitle="Produk yang baru saja ditambahkan ke database"
                    :products="latestProducts" view-all-url="/products?sort=latest" />

                <ProductSlider title="Rating Tertinggi" subtitle="Berdasarkan ulasan dan penilaian pengguna"
                    :products="topRatedProducts" view-all-url="/products?sort=top_rated" />
            </div>

            <!-- Popular Brands -->
            <section v-if="brands.length" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <h2 class="mb-4 text-lg font-bold text-slate-900">Brand Populer</h2>
                <div class="grid grid-cols-3 gap-3 sm:grid-cols-4 md:grid-cols-6">
                    <Link v-for="brand in brands" :key="brand.id" :href="`/brand/${brand.slug}`"
                        class="flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-teal-500 hover:text-teal-700">
                        {{ brand.name }}
                    </Link>
                </div>
            </section>

            <!-- Why Us (Cashify Trust Section) -->
            <section class="border-t border-slate-200 bg-white py-12">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div v-for="(item, idx) in features" :key="idx" class="rounded-2xl bg-slate-50 p-5">
                            <h3 class="text-sm font-bold text-teal-700">{{ item.title }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ item.desc }}</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

    </FrontLayout>
</template>
