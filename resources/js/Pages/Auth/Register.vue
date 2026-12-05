<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import axios from 'axios';

const showPassword = ref(false)
const showConfPassword = ref(false)

const togglePassword = () => {
    showPassword.value = !showPassword.value
}

const toggleConfPassword = () => {
    showConfPassword.value = !showConfPassword.value
}

const form = useForm({
    name: '',
    // username: '',
    email: '',
    password: '',
    password_confirmation: '',
});

// Real-time username validation
const usernameStatus = ref(null); // "valid" | "invalid" | null
const usernameMessage = ref('');

let debounceTimer = null;

watch(() => form.username, (newVal) => {
    usernameStatus.value = null;
    usernameMessage.value = '';

    if (!newVal || newVal.length < 3) return;

    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(async () => {
        try {
            const res = await axios.get(route('validate.username'), {
                params: { username: newVal }
            });

            if (res.data.valid) {
                usernameStatus.value = "valid";
                usernameMessage.value = res.data.message;
            } else {
                usernameStatus.value = "invalid";
                usernameMessage.value = res.data.message;
            }
        } catch (error) {
            usernameStatus.value = "invalid";
            usernameMessage.value = "Invalid username format.";
        }
    }, 500); // debounce 0.5s
});

const submit = () => {
    form.post(route('register.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>

        <Head title="Register" />

        <main class="px-2">
            <div class="mt-6 w-full overflow-hidden bg-white px-4 md:px-6 py-4 max-w-md">
                <form @submit.prevent="submit">
                    <!-- <h5 class="text-xl font-semibold text-heading mb-6">Create an account</h5> -->
                    <div class=" gap-2">
                        <label class="text-sm font-semibold text-gray-700">Name</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </div>
                            <input id="name" autocomplete="name" placeholder="Name" v-model="form.name" required
                                class="focus:outline-hidden block h-10 w-full rounded border border-gray-300 bg-gray-100 focus:bg-white px-4 pl-11 text-base text-slate-900 placeholder:text-slate-400 placeholder:text-xs transition-all focus:border-green-500 focus:ring-1 focus:ring-green-500 sm:text-sm md:text-base dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                                type="text">
                        </div>
                        <InputError class="mt-2" :message="form.errors.name" />

                    </div>

                    <div class="mt-4 gap-2">
                        <label class="text-sm font-semibold text-gray-700">Email</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                            </div>
                            <input id="email" autocomplete="email" placeholder="Email" v-model="form.email" required
                                class="focus:outline-hidden block h-10 w-full rounded border border-gray-300 bg-gray-100 focus:bg-white px-4 pl-11 text-base text-slate-900 placeholder:text-slate-400 placeholder:text-xs transition-all focus:border-green-500 focus:ring-1 focus:ring-green-500 sm:text-sm md:text-base dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                                type="email">
                        </div>
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div class="mt-4 gap-2">
                        <label class="text-sm font-semibold text-gray-700">Password</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                </svg>
                            </div>
                            <input id="password" autocomplete="new-password" placeholder="Password"
                                v-model="form.password" required
                                class="focus:outline-hidden block h-10 w-full rounded border border-gray-300 bg-gray-100 focus:bg-white px-4 pl-11 text-base text-slate-900 placeholder:text-slate-400 placeholder:text-xs transition-all focus:border-green-500 focus:ring-1 focus:ring-green-500 sm:text-sm md:text-base dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500 pr-12"
                                :type="showPassword ? 'text' : 'password'">
                            <button type="button" @click="togglePassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 transition-colors hover:text-slate-600 dark:hover:text-slate-300"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'">
                                <!-- Eye -->
                                <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                                    <path
                                        d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                                <!-- Eye Off -->
                                <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <div class="mt-4 gap-2">
                        <label class="text-sm font-semibold text-gray-700">Password confirmation</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                </svg>
                            </div>
                            <input id="password_confirmation" autocomplete="new-password"
                                placeholder="Password confirmation" v-model="form.password_confirmation" required
                                class="focus:outline-hidden block h-10 w-full rounded border border-gray-300 bg-gray-100 focus:bg-white px-4 pl-11 text-base text-slate-900 placeholder:text-slate-400 placeholder:text-xs transition-all focus:border-green-500 focus:ring-1 focus:ring-green-500 sm:text-sm md:text-base dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500 pr-12"
                                :type="showConfPassword ? 'text' : 'password'">
                            <button type="button" @click="toggleConfPassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 transition-colors hover:text-slate-600 dark:hover:text-slate-300"
                                :aria-label="showConfPassword ? 'Hide password' : 'Show password'">
                                <!-- Eye -->
                                <svg v-if="!showConfPassword" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                                    <path
                                        d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                                <!-- Eye Off -->
                                <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        <InputError class="mt-2" :message="form.errors.password_confirmation" />
                    </div>
                    <button type="submit" :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing || usernameStatus === 'invalid'"
                        class="my-4 inline-flex items-center justify-center gap-2 whitespace-nowrap focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950 disabled:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 cursor-pointer touch-manipulation dark:focus-visible:ring-slate-300 dark:bg-slate-50 dark:hover:bg-slate-50/90 px-4 py-2 h-12 w-full rounded-lg bg-green-500 text-base font-semibold text-white shadow-lg shadow-green-500/25 transition-all hover:bg-green-600 hover:shadow-green-500/40 disabled:opacity-70 dark:text-slate-950 dark:shadow-none">
                        Create Account
                    </button>
                    <div class="mt-0 flex items-center justify-center">

                        <div class="text-sm font-semibold text-gray-500">Already registered?
                            <Link :href="route('login')" class="text-green-500 hover:text-green-600">
                                Login</Link>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </GuestLayout>
</template>
