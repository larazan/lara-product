<script setup>
import { ref, watch, onBeforeUnmount } from 'vue';

const props = defineProps({
    // Array file baru (File objects) yang akan dikirim ke backend
    modelValue: {
        type: Array,
        default: () => [],
    },
    // Indeks foto utama (relatif terhadap gabungan existing + new)
    primaryIndex: {
        type: Number,
        default: 0,
    },
    // Opsional: Array URL/objek foto lama untuk mode Edit [{ id, url }]
    existingImages: {
        type: Array,
        default: () => [],
    },
    maxFiles: {
        type: Number,
        default: 8,
    },
    maxSizeMb: {
        type: Number,
        default: 5,
    },
});

const emit = defineEmits([
    'update:modelValue',
    'update:primaryIndex',
    'remove-existing',
]);

const fileInput = ref(null);
const isDragging = ref(false);
const errorMessage = ref('');

// Menyimpan daftar preview gabungan: { type: 'existing' | 'new', id?, file?, url }
const previews = ref([]);

const syncPreviews = () => {
    // Simpan mapping URL lama agar tidak regenerate terus-menerus
    const newItems = props.modelValue.map((file) => {
        const found = previews.value.find((p) => p.type === 'new' && p.file === file);
        return {
            type: 'new',
            file,
            url: found ? found.url : URL.createObjectURL(file),
        };
    });

    const existingItems = props.existingImages.map((img) => ({
        type: 'existing',
        id: img.id,
        url: img.url,
    }));

    previews.value = [...existingItems, ...newItems];

    // Pastikan primaryIndex tetap valid
    if (previews.value.length > 0 && props.primaryIndex >= previews.value.length) {
        emit('update:primaryIndex', 0);
    }
};

watch(() => [props.modelValue, props.existingImages], syncPreviews, {
    immediate: true,
    deep: true,
});

const openFilePicker = () => {
    if (previews.value.length >= props.maxFiles) {
        errorMessage.value = `Maksimal ${props.maxFiles} foto.`;
        return;
    }
    fileInput.value?.click();
};

const validateAndAddFiles = (fileList) => {
    errorMessage.value = '';
    const files = Array.from(fileList);
    const remainingSlots = props.maxFiles - previews.value.length;

    if (remainingSlots <= 0) {
        errorMessage.value = `Batas maksimal ${props.maxFiles} foto telah tercapai.`;
        return;
    }

    const validFiles = [];
    for (const file of files) {
        if (!file.type.startsWith('image/')) {
            errorMessage.value = `File "${file.name}" bukan gambar yang valid.`;
            continue;
        }
        if (file.size > props.maxSizeMb * 1024 * 1024) {
            errorMessage.value = `Ukuran "${file.name}" melebihi ${props.maxSizeMb}MB.`;
            continue;
        }
        if (validFiles.length >= remainingSlots) {
            errorMessage.value = `Hanya dapat menambahkan maksimal ${props.maxFiles} foto.`;
            break;
        }
        validFiles.push(file);
    }

    if (validFiles.length > 0) {
        emit('update:modelValue', [...props.modelValue, ...validFiles]);
    }
};

const handleFileChange = (event) => {
    validateAndAddFiles(event.target.files);
    event.target.value = ''; // Reset agar file yang sama bisa dipilih ulang
};

const handleDrop = (event) => {
    isDragging.value = false;
    if (event.dataTransfer?.files?.length) {
        validateAndAddFiles(event.dataTransfer.files);
    }
};

const setPrimary = (index) => {
    emit('update:primaryIndex', index);
};

const removeImage = (index) => {
    const item = previews.value[index];

    if (item.type === 'existing') {
        emit('remove-existing', item.id);
    } else {
        URL.revokeObjectURL(item.url);
        const updatedFiles = props.modelValue.filter((f) => f !== item.file);
        emit('update:modelValue', updatedFiles);
    }

    // Sesuaikan primaryIndex jika yang dihapus adalah primary atau sebelumnya
    if (index === props.primaryIndex) {
        emit('update:primaryIndex', 0);
    } else if (index < props.primaryIndex) {
        emit('update:primaryIndex', props.primaryIndex - 1);
    }
};

// Bersihkan object URL saat komponen di-unmount
onBeforeUnmount(() => {
    previews.value.forEach((item) => {
        if (item.type === 'new') {
            URL.revokeObjectURL(item.url);
        }
    });
});
</script>

<template>
    <div class="w-full">
        <div class="flex items-center justify-between mb-2">
            <label class="block text-sm font-semibold text-gray-800">
                Foto Produk ({{ previews.length }}/{{ maxFiles }})
            </label>
            <span class="text-xs text-gray-500">
                Klik foto untuk menjadikannya foto utama
            </span>
        </div>

        <!-- Hidden Input -->
        <input ref="fileInput" type="file" accept="image/jpeg,image/png,image/webp,image/jpg" multiple class="hidden"
            @change="handleFileChange" />

        <!-- Grid ala OLX -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false" @drop.prevent="handleDrop">
            <!-- List Preview Gambar yang Sudah Dipilih -->
            <div v-for="(item, index) in previews" :key="item.type === 'existing' ? `existing-${item.id}` : item.url"
                class="relative aspect-square rounded-lg overflow-hidden border-2 group cursor-pointer transition-all bg-gray-50"
                :class="index === primaryIndex
                    ? 'border-blue-600 ring-2 ring-blue-100'
                    : 'border-gray-200 hover:border-gray-400'
                    " @click="setPrimary(index)">
                <img :src="item.url" alt="Preview" class="w-full h-full object-cover" />

                <!-- Badge Foto Utama -->
                <div v-if="index === primaryIndex"
                    class="absolute bottom-0 inset-x-0 bg-blue-600/90 text-white text-[11px] font-semibold text-center py-1 tracking-wide">
                    FOTO UTAMA
                </div>
                <div v-else
                    class="absolute bottom-0 inset-x-0 bg-black/60 text-white text-[11px] text-center py-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    Jadikan Utama
                </div>

                <!-- Tombol Hapus -->
                <button type="button" title="Hapus foto"
                    class="absolute top-1.5 right-1.5 w-7 h-7 rounded-full bg-black/60 hover:bg-red-600 text-white flex items-center justify-center transition-colors shadow"
                    @click.stop="removeImage(index)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Slot Upload Aktif (Tombol +) -->
            <button v-if="previews.length < maxFiles" type="button" @click="openFilePicker"
                class="aspect-square rounded-lg border-2 border-dashed flex flex-col items-center justify-center gap-1.5 transition-colors"
                :class="isDragging
                    ? 'border-blue-500 bg-blue-50 text-blue-600'
                    : 'border-gray-300 hover:border-gray-500 bg-white text-gray-600 hover:text-gray-800'
                    ">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="text-xs font-medium">
                    {{ previews.length === 0 ? 'Foto Utama' : 'Tambah Foto' }}
                </span>
            </button>

            <!-- Slot Kosong Placeholder agar grid tetap rapi seperti OLX -->
            <div v-for="n in Math.max(0, maxFiles - previews.length - 1)" :key="`empty-${n}`" @click="openFilePicker"
                class="aspect-square rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center text-gray-300 cursor-pointer hover:bg-gray-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4" />
                </svg>
            </div>
        </div>

        <!-- Pesan Error Validasi Client -->
        <p v-if="errorMessage" class="mt-2 text-xs text-red-600 font-medium">
            {{ errorMessage }}
        </p>
    </div>
</template>

<!-- <ImageUploader 
    :max-files="8" 
    :max-size-mb="5" 
    v-model="form.images" 
    v-model:primaryIndex="form.primary_index"
/> -->