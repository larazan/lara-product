<script setup>
import Modal from "@/Components/Modal.vue";
import { useForm } from "@inertiajs/vue3";


const props = defineProps({
    show: Boolean,
    subscription: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(["close"]);

const form = useForm({
    reason: "",
});

function close() {
    form.reset();
    emit("close");
}

const formatDate = (dateString) => {
    if (!dateString) return "-";
    return new Date(dateString).toLocaleDateString("id-ID", {
        day: "numeric",
        month: "short",
        year: "numeric",
    });
};

const handleCancelSubscription = async () => {
    const result = await Swal.fire({
        title: "Hentikan Subscription?",
        text: "Pengguna akan kehilangan akses berlangganan setelah dihentikan.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, Hentikan",
        cancelButtonText: "Batal",
        confirmButtonColor: "#dc2626", // Merah
        reverseButtons: true,
        target: "#cancel-sub-modal", // Mencegah modal tertutup/tertindih
    });

    if (!result.isConfirmed) return;

    form.post(route("admin.subscriptions.cancel", props.subscription.id), {
        preserveScroll: true,
        onSuccess: () => {
            close();
            Swal.fire({
                title: "Berhasil!",
                text: "Subscription telah dihentikan.",
                icon: "success",
                timer: 2000,
                showConfirmButton: false,
            });
        },
    });
};
</script>

<template>
    <Modal :show="show" @close="close" maxWidth="md">
        <div id="cancel-sub-modal"
            class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-5 shadow-sm">

            <!-- Header -->
            <div class="flex items-start justify-between border-b border-gray-100 dark:border-gray-700 pb-3">
                <div>
                    <h3 class="font-semibold text-lg text-gray-900 dark:text-white">
                        Hentikan Subscription
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Tindakan ini akan merubah status langganan menjadi nonaktif.
                    </p>
                </div>
                <button @click="close" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    ✕
                </button>
            </div>

            <!-- Detail Subscription -->
            <div class="mt-4 space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Pengguna</span>
                    <span class="font-medium text-gray-800 dark:text-gray-200">
                        {{ subscription.user?.first_name }} {{ subscription.user?.last_name }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Paket</span>
                    <span class="font-medium text-gray-800 dark:text-gray-200">
                        {{ subscription.plan?.name }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Periode Aktif</span>
                    <span class="font-medium text-gray-800 dark:text-gray-200">
                        {{ formatDate(subscription.start_date) }} - {{ formatDate(subscription.end_date) }}
                    </span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Status Saat Ini</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize" :class="{
                        'bg-green-100 text-green-700': subscription.status === 'active',
                        'bg-red-100 text-red-700': subscription.status === 'canceled',
                        'bg-gray-100 text-gray-700': subscription.status === 'expired',
                    }">
                        {{ subscription.status }}
                    </span>
                </div>
            </div>

            <!-- Input Alasan (Opsional) -->
            <div class="mt-4">
                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Alasan Pembatalan (Opsional)
                </label>
                <textarea v-model="form.reason" rows="2"
                    placeholder="Contoh: Permintaan pengguna / Pelanggaran ketentuan"
                    class="w-full text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-red-500 focus:border-red-500"></textarea>
            </div>

            <!-- Footer Action Buttons -->
            <div class="mt-6 flex gap-3">
                <button type="button" @click="close"
                    class="flex-1 px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm font-medium">
                    Batal
                </button>

                <button type="button" @click="handleCancelSubscription"
                    :disabled="form.processing || subscription.status === 'canceled'"
                    class="flex-1 px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ form.processing ? 'Memproses...' : 'Hentikan Paket' }}
                </button>
            </div>

        </div>
    </Modal>
</template>