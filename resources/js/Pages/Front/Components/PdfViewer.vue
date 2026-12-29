<script setup>
import { ref, computed } from 'vue';
import VuePdfEmbed from 'vue-pdf-embed';

const props = defineProps({
    src: {
        type: String,
        required: true,
    },
    title: {
        type: String,
        default: 'Petunjuk Pemakaian Produk',
    },
});

const page = ref(1);
const pageCount = ref(0);
const scale = ref(1); // Untuk zoom
const isLoading = ref(true);
const hasError = ref(false);

const handleDocumentLoad = (pdf) => {
    pageCount.value = pdf.numPages;
    isLoading.value = false;
    hasError.value = false;
};

const handleDocumentError = () => {
    isLoading.value = false;
    hasError.value = true;
};

const prevPage = () => {
    if (page.value > 1) page.value--;
};

const nextPage = () => {
    if (page.value < pageCount.value) page.value++;
};

const zoomIn = () => {
    if (scale.value < 2) scale.value = Number((scale.value + 0.25).toFixed(2));
};

const zoomOut = () => {
    if (scale.value > 0.5) scale.value = Number((scale.value - 0.25).toFixed(2));
};

// Lebar dinamis sederhana berdasarkan zoom
const containerWidthStyle = computed(() => ({
    width: `${scale.value * 100}%`,
}));
</script>

<template>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <!-- Toolbar -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-50 px-4 py-3">
            <h3 class="truncate text-sm font-bold text-slate-800">
                {{ title }}
            </h3>

            <!-- Navigasi Halaman & Zoom -->
            <div v-if="!hasError && pageCount > 0" class="flex items-center gap-2 text-xs">
                <div class="flex items-center gap-1 rounded-lg border border-slate-200 bg-white p-1">
                    <button type="button" @click="prevPage" :disabled="page <= 1"
                        class="rounded px-2 py-1 font-semibold text-slate-700 hover:bg-slate-100 disabled:opacity-40">
                        ‹
                    </button>
                    <span class="min-w-[60px] text-center font-medium text-slate-600">
                        {{ page }} / {{ pageCount }}
                    </span>
                    <button type="button" @click="nextPage" :disabled="page >= pageCount"
                        class="rounded px-2 py-1 font-semibold text-slate-700 hover:bg-slate-100 disabled:opacity-40">
                        ›
                    </button>
                </div>

                <div class="hidden items-center gap-1 rounded-lg border border-slate-200 bg-white p-1 sm:flex">
                    <button type="button" @click="zoomOut"
                        class="rounded px-2 py-1 font-bold text-slate-700 hover:bg-slate-100">
                        −
                    </button>
                    <span class="min-w-[44px] text-center font-medium text-slate-600">
                        {{ Math.round(scale * 100) }}%
                    </span>
                    <button type="button" @click="zoomIn"
                        class="rounded px-2 py-1 font-bold text-slate-700 hover:bg-slate-100">
                        +
                    </button>
                </div>
            </div>

            <!-- Tombol Download -->
            <a :href="src" download target="_blank" rel="noopener"
                class="rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-teal-700">
                Unduh PDF
            </a>
        </div>

        <!-- Area Viewer -->
        <div class="relative max-h-[75vh] overflow-auto bg-slate-100 p-4">
            <!-- Loading State -->
            <div v-if="isLoading" class="flex h-64 items-center justify-center text-sm text-slate-500">
                Memuat dokumen petunjuk pemakaian...
            </div>

            <!-- Error Fallback -->
            <div v-else-if="hasError" class="flex h-64 flex-col items-center justify-center gap-2 text-center">
                <p class="text-sm font-medium text-slate-700">
                    Dokumen tidak dapat ditampilkan langsung di browser ini.
                </p>
                <a :href="src" target="_blank"
                    class="rounded-lg bg-teal-600 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-700">
                    Buka / Unduh PDF
                </a>
            </div>

            <!-- PDF Canvas -->
            <div class="mx-auto transition-all duration-150" :style="containerWidthStyle">
                <VuePdfEmbed v-show="!isLoading && !hasError" :source="src" :page="page" @loaded="handleDocumentLoad"
                    @loading-failed="handleDocumentError" @rendering-failed="handleDocumentError" class="shadow-md" />
            </div>
        </div>
    </div>
</template>

<!-- <PdfViewer
    :src="product.manual_pdf_url"
    :title="`Buku Panduan - ${product.name}`"
/> -->