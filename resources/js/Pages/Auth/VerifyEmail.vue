<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <GuestLayout>

        <Head title="Email Verification" />

        <main class="px-2">
            <div class="mt-2 w-full overflow-hidden bg-white px-4 md:px-6 py-4 max-w-md">
                <div class="">
                    <div class="w-full p-0">

                        <p class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            Enter your email address and we'll send you a link to reset your passwordThanks for signing
                            up! Before getting started, could you verify your
                            email address by clicking on the link we just emailed to you? If you
                            didn't receive the email, we will gladly send you another.
                        </p>
                        <div v-if="verificationLinkSent" class="mb-4 text-sm font-medium text-green-600">
                            A new verification link has been sent to the email address you
                            provided during registration.
                        </div>
                        <form class="mt-4 mb-2 space-y-4" @submit.prevent="submit">
                            <div class="flex flex-col items-center space-y-2">
                                <button type="submit" :class="{ 'opacity-25': form.processing }"
                                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950 disabled:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 cursor-pointer touch-manipulation dark:focus-visible:ring-slate-300 dark:bg-slate-50 dark:hover:bg-slate-50/90 px-4 py-2 h-12 w-full rounded-lg bg-green-500 text-base font-semibold text-white shadow-lg shadow-green-500/25 transition-all hover:bg-green-600 hover:shadow-green-500/40 disabled:opacity-70 dark:text-slate-950 dark:shadow-none"
                                    :disabled="form.processing">
                                    Resend Verification Email
                                </button>
                                <Link :href="route('logout')" method="post" as="button"
                                    class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    Log Out</Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>


    </GuestLayout>
</template>
