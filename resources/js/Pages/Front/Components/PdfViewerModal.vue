<script setup>
import { watch, onMounted, onUnmounted } from 'vue';
import PdfViewer from '@/Components/PdfViewer.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    src: {
        type: String,
        default: '',
    },
    title: {
        type: String,
        default: 'Buku Petunjuk Produk',
    },
});

const emit = defineEmits(['close']);

const close = () => {
    emit('close');
};

const handleKeydown = (e) => {
    if (e.key === 'Escape' && props.show) {
        close();
    }
};

// Kunci scroll body saat modal terbuka
watch(
    () => props.show,
    (isOpen) => {
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }
);

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <Teleport to="body">
        <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0"
            enter-to-class="opacity-100" leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100" leave-to-class="opacity-0">
            <div v-if="show"
                class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 p-3 backdrop-blur-sm sm:p-6"
                @click.self="close">
                <div
                    class="relative flex max-h-[92vh] w-full max-w-5xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
                    <!-- Header Modal -->
                    <div class="flex items-center justify-between border-b border-slate-200 bg-white px-5 py-3">
                        <h2 class="truncate pr-4 text-sm font-bold text-slate-900 sm:text-base">
                            {{ title }}
                        </h2>
                        <button type="button" @click="close"
                            class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
                            aria-label="Tutup">
                            ✕
                        </button>
                    </div>

                    <!-- Isi PDF Reader -->
                    <div class="flex-1 overflow-y-auto bg-slate-100">
                        <PdfViewer v-if="src" :src="src" :title="title" />
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>


<!-- const selectedManual = ref(null);

const openManual = (manual) => {
    selectedManual.value = manual;
};

const closeManual = () => {
    selectedManual.value = null;
};

<PdfViewerModal
    :show="Boolean(selectedManual)"
    :src="selectedManual?.file_url ?? ''"
    :title="selectedManual?.title ?? 'Buku Petunjuk'"
    @close="closeManual"
/> -->