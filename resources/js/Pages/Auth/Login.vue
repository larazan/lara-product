<script setup>
import { ref, onMounted } from 'vue'
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const captchaSrc = ref(null)
const showPassword = ref(false)
const question = ref('')

const togglePassword = () => {
    showPassword.value = !showPassword.value
}


defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
    // captcha: '',
});

const loadCaptcha = async () => {
    const res = await axios.get(route('login.captcha'))
    question.value = res.data.question
    form.captcha = ''
}

onMounted(() => {
    loadCaptcha()
})

const refreshCaptcha = () => {
    loadCaptcha()
}

const submit = () => {
    form.post(route('login'), {
        // onError: () => refreshCaptcha(),
        onFinish: () => form.reset('password'),
    });
};

const loginWithGoogle = () => {
    // window.location.href = route('auth.google')
}
</script>

<template>
    <GuestLayout>

        <Head title="Log in" />


        <main class="px-2">
            <div class="mt-0 w-full overflow-hidden bg-white px-4 md:px-6 py-6 max-w-md">
                <div class="">
                    <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
                        {{ status }}
                    </div>
                    <form @submit.prevent="submit">
                        <div class="mb-4 gap-2">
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
                                    class="focus:outline-hidden block h-10 w-full rounded border border-gray-300 bg-gray-100 focus:bg-white px-4 pl-11 text-base text-slate-900 placeholder:text-slate-400 placeholder:text-xs transition-all focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm md:text-base dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                                    type="email">
                            </div>
                            <InputError class="mt-2" :message="form.errors.email" />
                        </div>
                        <div class="gap-2">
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
                                    class="focus:outline-hidden block h-10 w-full rounded border border-gray-300 bg-gray-100 focus:bg-white px-4 pl-11 text-base text-slate-900 placeholder:text-slate-400 placeholder:text-xs transition-all focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm md:text-base dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500 pr-12"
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
                        <div class="flex items-start mt-4">
                            <div class="flex items-center">
                                <label class="flex items-center">
                                    <Checkbox name="remember" v-model:checked="form.remember" />
                                    <span class="ms-2 text-sm text-gray-600">Remember me</span>
                                </label>
                            </div>
                            <Link v-if="canResetPassword" :href="route('password.request')"
                                class="ms-auto text-sm font-semibold text-green-500 hover:text-green-600">
                                Forgot Password?</Link>
                        </div>
                        <!-- Captcha -->
                        <div class="flex2 hidden items-center space-x-2 space-y-2">
                            <div class="flex gap-2 items-center">
                                <span class="font-semibold">{{ question }}</span>

                                <button type="button" @click="loadCaptcha"
                                    class="flex px-1 rounded-full bg-gray-100 border shadow">
                                    ↻
                                </button>
                            </div>

                            <input v-model="form.captcha" type="number" placeholder="Jawaban"
                                class="mr-2 focus:outline-hidden block h-10 w-20  border border-gray-300 bg-white focus:bg-white px-4 text-base text-slate-900 placeholder:text-slate-400 transition-all focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 sm:text-sm md:text-base dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500">

                            <div v-if="form.errors.captcha" class="text-red-500 text-sm">
                                {{ form.errors.captcha }}
                            </div>
                        </div>
                        <!--  -->
                        <button type="submit" :class="{ 'opacity-25': form.processing }" :disabled="form.processing"
                            class="my-4 inline-flex items-center justify-center gap-2 whitespace-nowrap focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950 disabled:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 cursor-pointer touch-manipulation dark:focus-visible:ring-slate-300 dark:bg-slate-50 dark:hover:bg-slate-50/90 px-4 py-2 h-12 w-full rounded-lg bg-green-500 text-base font-semibold text-white shadow-lg shadow-green-500/25 transition-all hover:bg-green-600 hover:shadow-green-500/40 disabled:opacity-70 dark:text-slate-950 dark:shadow-none">
                            Login</button>

                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-white text-gray-500">
                                    Or continue with
                                </span>
                            </div>
                        </div>

                        <button type="button" @click="loginWithGoogle"
                            class="bg-white border py-2 mb-4 w-full rounded-xl mt-5 flex justify-center items-center text-sm hover:scale-105 duration-300 hover:bg-[#60a8bc4f] font-medium shadow-md">
                            <svg class="mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="25px">
                                <path fill="#FFC107"
                                    d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z">
                                </path>
                                <path fill="#FF3D00"
                                    d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z">
                                </path>
                                <path fill="#4CAF50"
                                    d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z">
                                </path>
                                <path fill="#1976D2"
                                    d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z">
                                </path>
                            </svg>

                            Login with Google
                        </button>

                        <div class="mt-0 flex items-center justify-center">
                            <div class="text-sm font-semibold text-gray-500">Not registered?
                                <Link :href="route('register')" class="text-green-500 hover:text-green-600">Create
                                    account</Link>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </GuestLayout>
</template>
