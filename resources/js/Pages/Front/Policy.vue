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
        default: 'privacy@yourdomain.com',
    },
});

const sections = [
    {
        id: 'overview',
        title: '1. Overview',
        paragraphs: [
            `${props.siteName} respects your privacy and is committed to protecting the personal data you share with us. This Privacy Policy explains what information we collect, how we use it, and the choices you have regarding your data.`,
            'By accessing or using our comparison platform, you acknowledge that you have read and understood the practices described in this policy.',
        ],
    },
    {
        id: 'information-collected',
        title: '2. Information We Collect',
        paragraphs: [
            'Depending on how you interact with the Platform, we may collect the following categories of information:',
        ],
        bullets: [
            'Account information: name, email address, and encrypted password if you register an account.',
            'Usage & interaction data: pages viewed, products compared, saved likes, language preference (e.g., English or Indonesian), and search queries.',
            'Device & technical data: IP address, browser type, operating system, referring URLs, and approximate location derived from your IP.',
            'Cookies & similar technologies: small files stored in your browser to keep you signed in, remember preferences, and analyze site performance.',
        ],
    },
    {
        id: 'how-we-use',
        title: '3. How We Use Information',
        paragraphs: [
            'We use the collected information to operate, improve, and secure the Platform, including to:',
        ],
        bullets: [
            'Deliver accurate product comparisons, search suggestions, and personalized features such as saved items and notifications.',
            'Maintain and remember your preferred language and display settings.',
            'Monitor traffic, diagnose technical errors, and improve our scoring interface and content quality.',
            'Detect, prevent, and respond to fraudulent, abusive, or unauthorized activity.',
            'Comply with applicable legal and regulatory obligations.',
        ],
    },
    {
        id: 'cookies-analytics',
        title: '4. Cookies & Third-Party Analytics',
        paragraphs: [
            'We use essential cookies to ensure core features (such as authentication and CSRF protection) function properly. We may also use analytics cookies to understand aggregate traffic patterns and popular comparisons.',
            'You can control or disable cookies through your browser settings. Please note that disabling essential cookies may affect certain features of the Platform.',
        ],
    },
    {
        id: 'third-parties',
        title: '5. Affiliate Links & Third-Party Services',
        paragraphs: [
            'Our Platform may include links to external retailers, affiliate partners, and advertisers. Clicking those links takes you to third-party sites that operate under their own privacy policies.',
            'We do not sell your personal information to third parties. Data shared with trusted infrastructure or hosting providers is limited to what is reasonably necessary to run the Platform.',
        ],
    },
    {
        id: 'data-retention',
        title: '6. Data Retention & Security',
        paragraphs: [
            'We retain personal data only for as long as necessary to provide our services, fulfill the purposes described in this policy, or satisfy legal requirements.',
            'We implement reasonable technical and organizational safeguards to protect your data from unauthorized access, loss, or misuse. However, no method of electronic transmission or storage can be guaranteed completely secure.',
        ],
    },
    {
        id: 'your-rights',
        title: '7. Your Privacy Rights',
        paragraphs: [
            'Depending on your location and applicable law, you may have the right to:',
        ],
        bullets: [
            'Access the personal data we hold about you.',
            'Request correction of inaccurate or incomplete information.',
            'Request deletion of your account and associated personal data.',
            'Withdraw consent for optional cookies or marketing communications at any time.',
        ],
    },
    {
        id: 'contact',
        title: '8. Contact Us',
        paragraphs: [
            `If you have questions, requests, or concerns regarding this Privacy Policy or your personal data, please reach out to us at ${props.contactEmail}.`,
        ],
    },
];
</script>

<template>
    <FrontLayout>

        <Head title="Privacy Policy" />

        <div class="bg-white text-slate-900">
            <!-- Header -->
            <section class="border-b border-slate-100 bg-slate-50/60">
                <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                    <span
                        class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-indigo-700">
                        Legal
                    </span>
                    <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                        Privacy Policy
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        This policy explains how {{ siteName }} collects, uses, and protects
                        your information when you browse comparisons, create an account, or
                        interact with our services.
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
                                <Link :href="route('terms.index')"
                                    class="block rounded-lg px-3 py-2 text-sm font-medium text-indigo-600 transition hover:bg-indigo-50">
                                    Terms of Use &rarr;
                                </Link>
                            </div>
                        </nav>
                    </aside>

                    <!-- Main Privacy Content -->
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