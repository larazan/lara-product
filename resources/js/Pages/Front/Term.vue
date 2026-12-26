<script setup>
import FrontLayout from '@/Layouts/FrontLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    lastUpdated: {
        type: String,
        default: 'December 26, 2026',
    },
    siteName: {
        type: String,
        default: 'Our Platform',
    },
    contactEmail: {
        type: String,
        default: 'support@yourdomain.com',
    },
});

const sections = [
    {
        id: 'acceptance',
        title: '1. Acceptance of Terms',
        paragraphs: [
            `By accessing or using ${props.siteName} (the "Platform"), you agree to be bound by these Terms of Use and our Privacy Policy. If you do not agree with any part of these terms, please discontinue use of the Platform.`,
            'We may update these terms from time to time to reflect changes in our services, legal requirements, or business practices. Continued use of the Platform after updates are published constitutes acceptance of the revised terms.',
        ],
    },
    {
        id: 'use-of-service',
        title: '2. Use of the Platform',
        paragraphs: [
            'The Platform provides objective, data-driven product comparisons, specifications, scores, and editorial articles for informational purposes only.',
            'You agree to use the Platform lawfully and not to:',
        ],
        bullets: [
            'Scrape, crawl, or extract data, scores, or specifications at scale without written permission.',
            'Attempt to interfere with, disrupt, or bypass security or rate-limiting mechanisms.',
            'Submit false, misleading, or abusive content in user interactions or accounts.',
            'Use the Platform content to build a competing automated comparison database without authorization.',
        ],
    },
    {
        id: 'data-accuracy',
        title: '3. Accuracy of Information & Scoring',
        paragraphs: [
            'We strive to keep all product specifications, prices, availability, and weighted comparison scores accurate and up to date. However, manufacturers may change product details without notice, and errors can occasionally occur.',
            'All scores and recommendations are generated for general informational purposes and do not constitute professional, medical, legal, or financial advice. Always verify critical specifications directly with the manufacturer or retailer before making a purchase.',
        ],
    },
    {
        id: 'affiliate-links',
        title: '4. External & Affiliate Links',
        paragraphs: [
            'Our Platform may contain links to third-party websites, retailers, or affiliate partners. When you click an affiliate link and make a purchase, we may earn a small commission at no additional cost to you.',
            'These commercial relationships do not influence our comparison algorithm, scoring methodology, or rankings. We are not responsible for the content, pricing, policies, or practices of any third-party websites.',
        ],
    },
    {
        id: 'intellectual-property',
        title: '5. Intellectual Property',
        paragraphs: [
            `All original design elements, scoring algorithms, text, graphics, and software underlying ${props.siteName} are owned by or licensed to us and protected by applicable intellectual property laws.`,
            'Product names, logos, trademarks, and brands displayed on the Platform remain the property of their respective owners and are used strictly for identification and comparative purposes.',
        ],
    },
    {
        id: 'accounts',
        title: '6. User Accounts',
        paragraphs: [
            'If you create an account to save comparisons, receive notifications, or interact with features, you are responsible for maintaining the confidentiality of your login credentials and all activity under your account.',
            'We reserve the right to suspend or terminate accounts that violate these Terms of Use or engage in suspicious or abusive behavior.',
        ],
    },
    {
        id: 'liability',
        title: '7. Limitation of Liability',
        paragraphs: [
            'The Platform is provided on an "as is" and "as available" basis without warranties of any kind, whether express or implied.',
            `To the fullest extent permitted by applicable law, ${props.siteName} shall not be liable for any indirect, incidental, or consequential damages arising from your use of, or inability to use, the Platform or reliance on its information.`,
        ],
    },
    {
        id: 'contact',
        title: '8. Contact Us',
        paragraphs: [
            `If you have any questions about these Terms of Use, data corrections, or licensing inquiries, please contact us at ${props.contactEmail}.`,
        ],
    },
];

</script>

<template>
    <FrontLayout>

        <Head title="Terms and conditions" />

        <div class="bg-white text-slate-900">
            <!-- Header -->
            <section class="border-b border-slate-100 bg-slate-50/60">
                <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                    <span
                        class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-indigo-700">
                        Legal
                    </span>
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                        Terms of Use
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        Please read these terms carefully before using {{ siteName }}. They
                        outline the rules, limitations, and responsibilities that apply to
                        everyone accessing our comparison platform.
                    </p>
                    <p class="mt-4 text-sm font-medium text-slate-500">
                        Last updated: {{ lastUpdated }}
                    </p>
                </div>
            </section>

            <!-- Content + Sticky Table of Contents -->
            <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
                <div class="grid gap-12 lg:grid-cols-12">
                    <!-- Sidebar Navigation -->
                    <aside class="lg:col-span-3">
                        <nav class="sticky top-24 space-y-1">
                            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-wider text-slate-400">
                                On this page
                            </p>
                            <a v-for="section in sections" :key="section.id" :href="`#${section.id}`"
                                class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-indigo-600">
                                {{ section.title }}
                            </a>

                            <div class="mt-6 border-t border-slate-100 pt-4">
                                <Link :href="route('policy.index')"
                                    class="block rounded-lg px-3 py-2 text-sm font-medium text-indigo-600 transition hover:bg-indigo-50">
                                    Privacy Policy &rarr;
                                </Link>
                            </div>
                        </nav>
                    </aside>

                    <!-- Main Legal Content -->
                    <div class="space-y-10 lg:col-span-9">
                        <article v-for="section in sections" :key="section.id" :id="section.id"
                            class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                            <h2 class="text-xl font-bold tracking-tight text-slate-900">
                                {{ section.title }}
                            </h2>
                            <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                                <p v-for="(paragraph, idx) in section.paragraphs" :key="idx">
                                    {{ paragraph }}
                                </p>
                                <ul v-if="section.bullets" class="list-disc space-y-2 pl-5 text-slate-600">
                                    <li v-for="(bullet, bIdx) in section.bullets" :key="bIdx">
                                        {{ bullet }}
                                    </li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </div>
            </section>
        </div>
    </FrontLayout>
</template>