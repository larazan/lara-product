<script setup>
import Modal from "@/Components/Modal.vue";
import { useForm, router } from "@inertiajs/vue3";

const props = defineProps({
    show: Boolean,
    order: {
        type: Object,
        required: true
    }
})

const form = useForm({});
const emit = defineEmits(["close"]);

function close() {
    emit("close");
}

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID').format(value)
}

// const approveOrder = (order) => {
//     form.post(route('admin.orders.approve', order.id), {
//         preserveScroll: true,
//         onSuccess: () => close(),
//     });
// };

const approveOrder = async (order) => {
    const result = await Swal.fire({
        title: "Aktifkan Subscription?",
        text: "Subscription pengguna akan langsung aktif.",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Ya, Aktifkan",
        cancelButtonText: "Batal",
        reverseButtons: true,
        customClass: {
            container: 'z-[9999]' // 👈 Paksa z-index tinggi
        }
    });

    if (!result.isConfirmed) return;

    form.post(route("admin.order.approve", order.id), {
        preserveScroll: true,
        onSuccess: () => {
            close();

            Swal.fire({
                title: "Berhasil",
                text: "Subscription berhasil diaktifkan.",
                icon: "success",
                timer: 2000,
                showConfirmButton: false,
            });
        },
    });
};

const rejectOrder = (order) => {
    form.post(route('admin.order.reject', order.id), {
        preserveScroll: true,
        onSuccess: () => close(),
    });
};
</script>

<template>
    <Modal :show="show" @close="close" maxWidth="xl">


        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 shadow-sm">

            <div class="flex items-start justify-between">
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">
                        Aktivasi Subscription
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Verifikasi pembayaran dan aktifkan subscription pengguna.
                    </p>
                </div>

                <!-- <span
                class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                Menunggu Verifikasi
            </span> -->
                <span class="px-3 py-1 rounded-full text-xs font-medium" :class="{
                    'bg-yellow-100 text-yellow-700': order.status === 'pending',
                    'bg-green-100 text-green-700': order.status === 'paid',
                    'bg-red-100 text-red-700': ['failed', 'expired'].includes(order.status),
                }">
                    {{ order.status }}
                </span>
            </div>

            <div class="mt-5 space-y-3">

                <div class="flex justify-between">
                    <span class="text-gray-500">Invoice</span>
                    <span class="font-medium">{{ order.invoice_number }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-gray-500">User</span>
                    <div class="flex flex-col text-gray-600">
                        <!-- <span class="text-sm font-medium">{{ order.user.first_name }} {{ order.user.last_name }}</span> -->
                        <span class="text-sm font-medium">
                            {{ [order.user.first_name, order.user.last_name].filter(Boolean).join(' ') }}
                        </span>
                        <span class="text-sm">@{{ order.user.username }}</span>
                    </div>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Plan</span>
                    <span class="font-medium">{{ order.plan.name }}</span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Nominal</span>
                    <span class="font-semibold text-green-600">
                        Rp {{ formatCurrency(order.amount) }}
                    </span>
                </div>

                <div v-if="order.proof_of_payment">
                    <p class="text-sm font-medium mb-2">
                        Bukti Pembayaran
                    </p>

                    <a :href="order.proof_of_payment" target="_blank" class="block">
                        <img :src="order.proof_of_payment" class="rounded-lg border max-h-60 object-cover w-full">
                    </a>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button @click="approveOrder(order)" :disabled="form.processing"
                    class="flex-1 px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
                    ✓ Aktifkan Subscription
                </button>

                <button @click="rejectOrder(order)"
                    class="flex-1 px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                    ✕ Tolak
                </button>
            </div>
        </div>
    </Modal>
</template>
