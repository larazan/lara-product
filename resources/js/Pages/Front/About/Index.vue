<script setup>
import FrontLayout from '@/Layouts/FrontLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            categories: 50,
            products: 12000,
            data_points: 250000,
            languages: 2,
        }),
    },
});

const formatNumber = (num) => {
    if (num >= 1000) {
        return (num / 1000).toFixed(num % 1000 === 0 ? 0 : 1) + 'K+';
    }
    return num + '+';
};

const principles = [
    {
        title: '100% Data-Driven',
        description:
            'Every score is calculated automatically from verified technical specifications, lab tests, and objective criteria—never guesswork.',
        icon: 'chart',
    },
    {
        title: 'Completely Unbiased',
        description:
            'Brands cannot pay to boost their rankings or alter comparison scores. Our algorithm treats every product on a level playing field.',
        icon: 'shield',
    },
    {
        title: 'Clear & Instant',
        description:
            'We translate complex spec sheets into simple, side-by-side visuals and clear winners so you can decide in seconds.',
        icon: 'bolt',
    },
    {
        title: 'Built for Everyone',
        description:
            'Whether you are comparing smartphones, cosmetics, or everyday essentials, we make smart purchasing accessible across languages.',
        icon: 'globe',
    },
];

const steps = [
    {
        step: '01',
        title: 'Collect & Verify Data',
        description:
            'We gather structured specifications from official manufacturers, trusted databases, and independent testing sources.',
    },
    {
        step: '02',
        title: 'Weighted Scoring Algorithm',
        description:
            'Each attribute is weighted by real-world importance within its category—so battery life matters differently on a phone than on a laptop.',
    },
    {
        step: '03',
        title: 'Side-by-Side Comparison',
        description:
            'Our engine highlights key advantages, trade-offs, and a final score out of 100 to give you an instant recommendation.',
    },
];

</script>

<template>
    <FrontLayout>

        <Head title="About us" />

        <div class="bg-white text-slate-900">
            <!-- Hero Section -->
            <section class="relative overflow-hidden border-b border-slate-100 bg-slate-50/60">
                <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
                    <div class="max-w-3xl">
                        <span
                            class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-indigo-700">
                            About Us
                        </span>
                        <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                            Compare everything.
                            <span class="text-indigo-600">Decide faster.</span>
                        </h1>
                        <p class="mt-6 text-lg leading-relaxed text-slate-600 sm:text-xl">
                            We are a global comparison platform built to turn overwhelming
                            product specs into clear, unbiased scores. Our mission is simple:
                            help you make smarter decisions backed by data, not marketing hype.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <Link :href="route('categories.index')"
                                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                Explore Categories
                            </Link>
                            <a href="#methodology"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                                How Scoring Works
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Stats Bar -->
            <section class="border-b border-slate-100 bg-white">
                <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
                        <div class="text-center md:text-left">
                            <div class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                                {{ stats.categories }}+
                            </div>
                            <div class="mt-1 text-sm font-medium text-slate-500">
                                Product Categories
                            </div>
                        </div>
                        <div class="text-center md:text-left">
                            <div class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                                {{ formatNumber(stats.products) }}
                            </div>
                            <div class="mt-1 text-sm font-medium text-slate-500">
                                Indexed Products
                            </div>
                        </div>
                        <div class="text-center md:text-left">
                            <div class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                                {{ formatNumber(stats.data_points) }}
                            </div>
                            <div class="mt-1 text-sm font-medium text-slate-500">
                                Data Points Analyzed
                            </div>
                        </div>
                        <div class="text-center md:text-left">
                            <div class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                                {{ stats.languages }}
                            </div>
                            <div class="mt-1 text-sm font-medium text-slate-500">
                                Supported Languages
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Principles Grid -->
            <section class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <h2 class="text-3xl font-bold tracking-tight text-slate-900">
                        Built on transparency and objectivity
                    </h2>
                    <p class="mt-3 text-base text-slate-600">
                        Most product reviews are subjective opinions. We built a structured
                        engine where facts speak for themselves.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div v-for="item in principles" :key="item.title"
                        class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-indigo-200 hover:shadow-sm">
                        <div
                            class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg v-if="item.icon === 'chart'" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                            <svg v-else-if="item.icon === 'shield'" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            <svg v-else-if="item.icon === 'bolt'" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                            <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ item.title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            {{ item.description }}
                        </p>
                    </div>
                </div>
            </section>

            <!-- Methodology / How Scoring Works -->
            <section id="methodology" class="border-y border-slate-100 bg-slate-50/70 py-20">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                        <div class="lg:col-span-5">
                            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                                Our Methodology
                            </span>
                            <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                                How our comparison score works
                            </h2>
                            <p class="mt-4 text-base leading-relaxed text-slate-600">
                                Every item is evaluated on a 0–100 scale using a transparent,
                                category-specific formula. When specs update or new products
                                launch, scores recalibrate automatically.
                            </p>
                            <!-- Mini Score Preview Card -->
                            <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between text-sm font-semibold">
                                    <span class="text-slate-700">Example Weighted Score</span>
                                    <span class="text-indigo-600">86 / 100</span>
                                </div>
                                <div class="mt-3 space-y-2.5 text-xs">
                                    <div>
                                        <div class="mb-1 flex justify-between text-slate-500">
                                            <span>Performance</span>
                                            <span>92%</span>
                                        </div>
                                        <div class="h-2 w-full rounded-full bg-slate-100">
                                            <div class="h-2 w-[92%] rounded-full bg-indigo-600"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="mb-1 flex justify-between text-slate-500">
                                            <span>Value for Money</span>
                                            <span>81%</span>
                                        </div>
                                        <div class="h-2 w-full rounded-full bg-slate-100">
                                            <div class="h-2 w-[81%] rounded-full bg-emerald-500"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6 lg:col-span-7">
                            <div v-for="item in steps" :key="item.step"
                                class="flex gap-5 rounded-2xl border border-slate-200 bg-white p-6">
                                <div class="shrink-0 text-2xl font-extrabold text-indigo-600">
                                    {{ item.step }}
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-slate-900">
                                        {{ item.title }}
                                    </h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                                        {{ item.description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-slate-900 px-6 py-14 text-center text-white sm:px-12">
                    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
                        Ready to find the better choice?
                    </h2>
                    <p class="mx-auto mt-3 max-w-xl text-sm text-slate-300 sm:text-base">
                        Browse thousands of side-by-side comparisons across categories, or
                        search directly for the products you are considering.
                    </p>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <Link :href="route('categories.index')"
                            class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                            Browse Categories
                        </Link>
                        <Link :href="route('faqs.index')"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Read FAQs
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    </FrontLayout>
</template>