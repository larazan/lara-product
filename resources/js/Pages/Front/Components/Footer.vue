<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    brandName: {
        type: String,
        default: 'Versus',
    },
    brandAccent: {
        type: String,
        default: 'Specs',
    },
    sections: {
        type: Array,
        default: () => [
            {
                title: 'Explore',
                links: [
                    { label: 'Reviews', href: '/reviews' },
                    { label: 'Compare', href: '/compare' },
                    { label: 'Rankings', href: '/rankings' },
                    // { label: 'Categories', href: '/categories' },
                    { label: 'Latest News', href: '/news' },
                ],
            },
            {
                title: 'Tools',
                links: [
                    { label: 'Spec Finder', href: '/finder' },
                    { label: 'Head-to-Head', href: '/vs' },
                    { label: 'Scoring Guide', href: '/methodology' },
                    { label: 'Submit Product', href: '/submit' },
                    { label: 'API / Feeds', href: '/feeds' },
                ],
            },
            {
                title: 'Company',
                links: [
                    { label: 'About', href: '/about' },
                    { label: 'Contact', href: '/contact' },
                    { label: 'Advertise', href: '/advertise' },
                    { label: 'FAQ', href: '/faqs' },
                ],
            },
            {
                title: 'Legal',
                links: [
                    { label: 'Terms of Use', href: '/terms' },
                    { label: 'Privacy Policy', href: '/privacy' },
                    { label: 'Cookie Policy', href: '/cookies' },
                    { label: 'Affiliate Disclosure', href: '/disclosure' },
                ],
            },
        ],
    },
    popularBrands: {
        type: Array,
        default: () => [
            { label: 'Apple', href: '/brands/apple' },
            { label: 'Samsung', href: '/brands/samsung' },
            { label: 'Xiaomi', href: '/brands/xiaomi' },
            { label: 'Google', href: '/brands/google' },
            { label: 'OPPO', href: '/brands/oppo' },
            { label: 'vivo', href: '/brands/vivo' },
            { label: 'ASUS', href: '/brands/asus' },
            { label: 'Sony', href: '/brands/sony' },
        ],
    },
    socials: {
        type: Array,
        default: () => [
            { name: 'X', href: 'https://x.com', label: 'X / Twitter' },
            { name: 'YouTube', href: 'https://youtube.com', label: 'YouTube' },
            { name: 'Instagram', href: 'https://instagram.com', label: 'Instagram' },
        ],
    },
});

const settings = usePage().props.settings

const currentYear = new Date().getFullYear();

// Struktur kolom navigasi (bisa disesuaikan dengan route/halaman aplikasi Anda)
const footerSections = [
    {
        title: 'Explore',
        links: [
            { label: 'Phones & Devices', href: '/products/smartphones' },
            { label: 'Compare Products', href: '/compare' },
            { label: 'Reviews', href: '/reviews' },
            { label: 'News & Rumors', href: '/news' },
            { label: 'Best Picks', href: '/best' },
        ],
    },
    {
        title: 'Popular Comparisons',
        links: [
            { label: 'Specs Finder', href: '/finder' },
            { label: 'Top Ranked', href: '/rankings' },
            { label: 'Size Compare', href: '/size-compare' },
            { label: 'Battery Life Tests', href: '/tests/battery' },
            { label: 'Camera Shootouts', href: '/tests/camera' },
        ],
    },
    {
        title: 'Company',
        links: [
            { label: 'About Us', href: '/' },
            { label: 'Scoring Methodology', href: '/' },
            { label: 'Contact & Tips', href: '/' },
            { label: 'Advertise', href: '/' },
            { label: 'FAQ', href: '/faq' },
        ],
    },
    {
        title: 'Legal',
        links: [
            { label: 'Terms of Use', href: '/terms' },
            { label: 'Privacy Policy', href: '/privacy' },
            { label: 'Cookie Policy', href: '/cookies' },
            { label: 'Affiliate Disclosure', href: '/disclosure' },
            { label: 'DMCA / Ethics', href: '/ethics' },
        ],
    },
];

// Tautan cepat / merek populer di bar horizontal seperti di PhoneArena
const popularTags = [
    { label: 'Apple', href: '/brands/apple' },
    { label: 'Samsung', href: '/brands/samsung' },
    { label: 'Xiaomi', href: '/brands/xiaomi' },
    { label: 'Google', href: '/brands/google' },
    { label: 'OPPO', href: '/brands/oppo' },
    { label: 'vivo', href: '/brands/vivo' },
    { label: 'OnePlus', href: '/brands/oneplus' },
    { label: 'ASUS', href: '/brands/asus' },
];

</script>

<template>

    <footer class="mt-12 border-t border-slate-800 bg-slate-950 text-slate-300">
        <div class="mx-auto max-w-7xl px-4 pt-10 pb-8 sm:px-6 lg:px-8">
            <!-- Top bar: Brand + Socials -->
            <div
                class="flex flex-col gap-6 border-b border-slate-800 pb-8 md:flex-row md:items-center md:justify-between">
                <div class="max-w-md">
                    <Link href="/"
                        class="inline-flex items-center gap-1 text-2xl font-extrabold tracking-tight text-white">
                        <span>{{ brandName }}</span>
                        <span class="text-sky-400">{{ brandAccent }}</span>
                    </Link>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        {{
                            locale === 'en'
                                ? 'Structured reviews, weighted comparisons, and practical buying guides.'
                                : 'Ulasan terstruktur, komparasi berbobot, dan panduan beli yang praktis.'
                        }}
                    </p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a v-for="item in socials" :key="item.name" :href="item.href" target="_blank"
                        rel="noopener noreferrer" :aria-label="item.label"
                        class="inline-flex h-9 items-center rounded-full border border-slate-800 bg-slate-900 px-3.5 text-xs font-medium text-slate-300 transition hover:border-slate-600 hover:text-white">
                        {{ item.name }}
                    </a>
                </div>
            </div>

            <!-- Navigation columns -->
            <div class="grid grid-cols-2 gap-8 border-b border-slate-800 py-8 md:grid-cols-4">
                <div v-for="section in sections" :key="section.title">
                    <h3 class="mb-3.5 text-xs font-semibold tracking-wider text-slate-200 uppercase">
                        {{ section.title }}
                    </h3>
                    <ul class="space-y-2.5">
                        <li v-for="link in section.links" :key="link.href">
                            <Link :href="link.href" class="text-sm text-slate-400 transition-colors hover:text-sky-400">
                                {{ link.label }}
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Popular brands strip -->
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-b border-slate-800 py-5">
                <span class="text-xs font-semibold tracking-wider text-slate-500 uppercase">
                    {{ locale === 'en' ? 'Popular:' : 'Populer:' }}
                </span>
                <Link v-for="brand in popularBrands" :key="brand.href" :href="brand.href"
                    class="text-xs text-slate-400 transition-colors hover:text-white">
                    {{ brand.label }}
                </Link>
            </div>

            <!-- Bottom copyright & disclaimer -->
            <div class="flex flex-col gap-3 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ currentYear }} {{ brandName }}. All rights reserved.</p>
                <p>{{ disclaimerText }}</p>
            </div>
        </div>
    </footer>

    <!-- <footer class="hidden p-4 my-0 md:my-3 mx-4 bg-white md:flex md:items-center md:justify-between dark:bg-gray-800">
        <ul class="flex flex-wrap items-center justify-center mb-4 space-y-1 md:mb-0">
            <li>
                <Link :href="route('about.index')"
                    class="mr-4 text-sm font-normal text-gray-500 hover:underline md:mr-6 dark:text-gray-400">About
                </Link>
            </li>
            <li>
                <Link :href="route('terms.index')"
                    class="mr-4 text-sm font-normal text-gray-500 hover:underline md:mr-6 dark:text-gray-400">Terms and
                    conditions</Link>
            </li>
            <li>
                <Link :href="route('policy.index')"
                    class="mr-4 text-sm font-normal text-gray-500 hover:underline md:mr-6 dark:text-gray-400">Privacy
                    Policy</Link>
            </li>
            <li>
                <Link :href="route('faqs.index')"
                    class="mr-4 text-sm font-normal text-gray-500 hover:underline md:mr-6 dark:text-gray-400">Help
                </Link>
            </li>
            <li>
                <Link :href="route('contact.index')"
                    class="text-sm font-normal text-gray-500 hover:underline dark:text-gray-400">Contact</Link>
            </li>
        </ul>
        <div class="flex space-x-6 justify-center">
            <a v-if="settings.facebook" :href="settings.facebook" target="_blank"
                class="text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                        clip-rule="evenodd"></path>
                </svg>
            </a>
            <a v-if="settings.instagram" :href="settings.instagram" target="_blank"
                class="text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                        clip-rule="evenodd"></path>
                </svg>
            </a>
            <a v-if="settings.twitter" :href="settings.twitter" target="_blank"
                class="text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path
                        d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84">
                    </path>
                </svg>
            </a>

        </div>
    </footer> -->
</template>
