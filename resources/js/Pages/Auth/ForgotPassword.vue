<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>

        <Head title="Forgot Password" />

        <main class="px-2">
            <div class="mt-2 w-full overflow-hidden bg-white px-4 md:px-6 py-4 max-w-md">
                <div class="">
                    <div class="w-full p-0">
                        <h2 class="mb-3 text-2xl text-center font-bold text-gray-900 dark:text-white">
                            Forgot Password
                        </h2>
                        <p class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            Enter your email address and we'll send you a link to reset your password
                        </p>
                        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
                            {{ status }}
                        </div>
                        <form class="mt-4 mb-2 space-y-4" @submit.prevent="submit">
                            <div>

                                <div class="relative">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                    </div>
                                    <input id="email" autocomplete="email" placeholder="Email" v-model="form.email"
                                        required
                                        class="focus:outline-hidden block h-10 w-full rounded border border-gray-300 bg-gray-100 focus:bg-white px-4 pl-11 text-base text-slate-900 placeholder:text-slate-400 placeholder:text-xs transition-all focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm md:text-base dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                                        type="email">
                                </div>
                                <InputError class="mt-2" :message="form.errors.email" />
                            </div>
                            <div class="flex items-center">
                                <button type="submit" :class="{ 'opacity-25': form.processing }"
                                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950 disabled:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 cursor-pointer touch-manipulation dark:focus-visible:ring-slate-300 dark:bg-slate-50 dark:hover:bg-slate-50/90 px-4 py-2 h-12 w-full rounded-lg bg-green-500 text-base font-semibold text-white shadow-lg shadow-green-500/25 transition-all hover:bg-green-600 hover:shadow-green-500/40 disabled:opacity-70 dark:text-slate-950 dark:shadow-none"
                                    :disabled="form.processing">
                                    Send Reset Link
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </GuestLayout>
</template>
