<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'
import ImageUploader from '../../Components/ImageUploader.vue';

const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
    existingImages: {
        type: Array,
        default: () => [],
    },
    existingVideos: {
        type: Array,
        default: () => [],
    },
    maxImages: {
        type: Number,
        default: 10,
    },
    maxVideos: {
        type: Number,
        default: 3,
    },
    maxImageSizeMb: {
        type: Number,
        default: 5,
    },
    maxVideoSizeMb: {
        type: Number,
        default: 50,
    },
})

const emit = defineEmits(['saved'])

const imageInput = ref(null)
const videoInput = ref(null)
const imageErrors = ref([])
const videoErrors = ref([])
const imagePreviews = ref([])
const videoPreviews = ref([])
const mainImageIndex = ref(0)
const removedImageIds = ref([])
const removedVideoIds = ref([])

const form = useForm({
    images: [],
    videos: [],
    main_image_id: props.existingImages.find(image => image.is_primary)?.id ?? null,
    main_image_index: null,
    remove_image_ids: [],
    remove_video_ids: [],
})

const imageFiles = computed(() => Array.isArray(props.form.images) ? props.form.images : [])
const videoFiles = computed(() => Array.isArray(props.form.videos) ? props.form.videos : [])

const visibleExistingImages = computed(() =>
    props.existingImages.filter(image => !removedImageIds.value.includes(image.id))
)
const visibleExistingVideos = computed(() =>
    props.existingVideos.filter(video => !removedVideoIds.value.includes(video.id))
)
const totalImageCount = computed(() => visibleExistingImages.value.length + form.images.length)
const totalVideoCount = computed(() => visibleExistingVideos.value.length + form.videos.length)
const isSaving = computed(() => form.processing)

function formatBytes(bytes) {
    if (!Number.isFinite(bytes) || bytes < 0) return '0 B'
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(0)} KB`
    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`
}

function makePreview(file) {
    return {
        file,
        url: URL.createObjectURL(file),
        name: file.name,
        size: formatBytes(file.size),
    }
}

function revokePreview(preview) {
    if (preview?.url) URL.revokeObjectURL(preview.url)
}

function addImages(event) {
    imageErrors.value = []
    const selected = Array.from(event.target.files || [])
    const accepted = []

    for (const file of selected) {
        if (!['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
            imageErrors.value.push(`${file.name}: format harus JPG, PNG, WebP, atau GIF.`)
            continue
        }
        if (file.size > props.maxImageSizeMb * 1024 * 1024) {
            imageErrors.value.push(`${file.name}: ukuran maksimal ${props.maxImageSizeMb} MB.`)
            continue
        }
        if (totalImageCount.value + accepted.length >= props.maxImages) {
            imageErrors.value.push(`Maksimal ${props.maxImages} gambar.`)
            break
        }
        accepted.push(file)
    }

    form.images = [...form.images, ...accepted]
    imagePreviews.value = [...imagePreviews.value, ...accepted.map(makePreview)]

    if (imageInput.value) imageInput.value.value = ''
}

function addVideos(event) {
    videoErrors.value = []
    const selected = Array.from(event.target.files || [])
    const accepted = []

    for (const file of selected) {
        if (!['video/mp4', 'video/webm', 'video/quicktime'].includes(file.type)) {
            videoErrors.value.push(`${file.name}: format harus MP4, WebM, atau MOV.`)
            continue
        }
        if (file.size > props.maxVideoSizeMb * 1024 * 1024) {
            videoErrors.value.push(`${file.name}: ukuran maksimal ${props.maxVideoSizeMb} MB.`)
            continue
        }
        if (totalVideoCount.value + accepted.length >= props.maxVideos) {
            videoErrors.value.push(`Maksimal ${props.maxVideos} video.`)
            break
        }
        accepted.push(file)
    }

    form.videos = [...form.videos, ...accepted]
    videoPreviews.value = [...videoPreviews.value, ...accepted.map(makePreview)]

    if (videoInput.value) videoInput.value.value = ''
}

function removeNewImage(index) {
    revokePreview(imagePreviews.value[index])
    imagePreviews.value.splice(index, 1)
    form.images = form.images.filter((_, fileIndex) => fileIndex !== index)

    if (form.main_image_index === index) {
        form.main_image_index = null
        form.main_image_id = visibleExistingImages.value.find(image => image.is_primary)?.id ?? null
    } else if (form.main_image_index > index) {
        form.main_image_index -= 1
    }
}

function removeExistingImage(image) {
    if (image.id != null && !removedImageIds.value.includes(image.id)) {
        removedImageIds.value.push(image.id)
        form.remove_image_ids = [...removedImageIds.value]
    }

    if (form.main_image_id === image.id) {
        form.main_image_id = visibleExistingImages.value.find(item => item.id !== image.id)?.id ?? null
    }
}

function removeNewVideo(index) {
    revokePreview(videoPreviews.value[index])
    videoPreviews.value.splice(index, 1)
    form.videos = form.videos.filter((_, fileIndex) => fileIndex !== index)
}

function removeExistingVideo(video) {
    if (video.id != null && !removedVideoIds.value.includes(video.id)) {
        removedVideoIds.value.push(video.id)
        form.remove_video_ids = [...removedVideoIds.value]
    }
}

function moveImage(index, direction) {
    const target = index + direction
    if (target < 0 || target >= form.images.length) return

    const files = [...form.images]
    const previews = [...imagePreviews.value]
        ;[files[index], files[target]] = [files[target], files[index]]
        ;[previews[index], previews[target]] = [previews[target], previews[index]]

    form.images = files
    imagePreviews.value = previews

    if (form.main_image_index === index) form.main_image_index = target
    else if (form.main_image_index === target) form.main_image_index = index
}

function setExistingMainImage(image) {
    form.main_image_id = image.id
    form.main_image_index = null
}

function setNewMainImage(index) {
    form.main_image_id = null
    form.main_image_index = index
}

function submit() {
    form.remove_image_ids = [...removedImageIds.value]
    form.remove_video_ids = [...removedVideoIds.value]

    form.transform(data => ({
        ...data,
        _method: 'put',
    })).post(route('admin.products.media.update', props.product.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            imagePreviews.value.forEach(revokePreview)
            videoPreviews.value.forEach(revokePreview)
            imagePreviews.value = []
            videoPreviews.value = []
            removedImageIds.value = []
            removedVideoIds.value = []
            form.reset()
            emit('saved')
        },
    })
}

watch(
    () => props.existingImages,
    images => {
        if (!form.isDirty) {
            form.main_image_id = images.find(image => image.is_primary)?.id ?? null
        }
    },
    { deep: true }
)

onBeforeUnmount(() => {
    imagePreviews.value.forEach(revokePreview)
    videoPreviews.value.forEach(revokePreview)
})
</script>

<template>

    <pre>{{ props.form }}</pre>
    <form class="space-y-8" @submit.prevent="submit">
        <!-- Images -->
        <section class="space-y-4">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Foto Produk</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Unggah foto produk dan tentukan foto utama yang mewakili produk.
                    </p>
                </div>
                <span class="text-sm text-gray-500">{{ totalImageCount }} / {{ maxImages }} gambar</span>
            </div>

            <!-- <ImageUploader :max-files="8" :max-size-mb="5" v-model="form.images"
                v-model:primaryIndex="mainImageIndex" /> -->

            <div class="rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-6 text-center">
                <input ref="imageInput" type="file" accept="image/jpeg,image/png,image/webp,image/gif" multiple
                    class="hidden" @change="addImages" />
                <div
                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white text-gray-500 shadow-sm">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <circle cx="8.5" cy="8.5" r="1.5" />
                        <path d="m21 15-5-5L5 21" />
                    </svg>
                </div>
                <p class="mt-3 text-sm font-medium text-gray-800">Pilih atau tambahkan foto</p>
                <p class="mt-1 text-xs text-gray-500">JPG, PNG, WebP, GIF · Maksimal {{ maxImageSizeMb }} MB per file
                </p>
                <button type="button"
                    class="mt-4 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                    :disabled="totalImageCount >= maxImages || isSaving" @click="imageInput?.click()">
                    Pilih Foto
                </button>
            </div>

            <ul v-if="imageErrors.length" class="space-y-1 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                <li v-for="(error, index) in imageErrors" :key="index">{{ error }}</li>
            </ul>
            <p v-if="form.errors.images" class="text-sm text-red-600">{{ form.errors.images }}</p>

            <div v-if="totalImageCount || imagePreviews.length"
                class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                <article v-for="(image, index) in visibleExistingImages" :key="`existing-image-${image.id ?? index}`"
                    class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                    <div class="relative aspect-square bg-gray-100">
                        <img :src="image.url || image.image_url || image.image_path"
                            :alt="image.alt || image.name || `Foto produk ${index + 1}`"
                            class="h-full w-full object-cover" />
                        <span v-if="form.main_image_id === image.id"
                            class="absolute left-2 top-2 rounded-full bg-indigo-600 px-2 py-1 text-xs font-semibold text-white">Foto
                            utama</span>
                        <button type="button" :disabled="isSaving"
                            class="absolute right-2 top-2 rounded-full bg-black/70 p-1.5 text-white hover:bg-red-600"
                            :aria-label="`Hapus foto tersimpan ${index + 1}`" @click="removeExistingImage(image)">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="space-y-2 p-3">
                        <p class="truncate text-sm font-medium text-gray-800">{{ image.name || `Foto tersimpan ${index +
                            1}` }}</p>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs text-gray-500">Foto tersimpan</span>
                            <button type="button" class="text-xs font-medium text-indigo-600 hover:text-indigo-800"
                                :disabled="isSaving" @click="setExistingMainImage(image)">Jadikan utama</button>
                        </div>
                    </div>
                </article>

                <article v-for="(preview, index) in imagePreviews" :key="`${preview.name}-${index}`"
                    class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                    <div class="relative aspect-square bg-gray-100">
                        <img :src="preview.url" :alt="preview.name" class="h-full w-full object-cover" />
                        <span v-if="form.main_image_index === index"
                            class="absolute left-2 top-2 rounded-full bg-indigo-600 px-2 py-1 text-xs font-semibold text-white">Foto
                            utama</span>
                        <button type="button" :disabled="isSaving"
                            class="absolute right-2 top-2 rounded-full bg-black/70 p-1.5 text-white hover:bg-red-600"
                            :aria-label="`Hapus ${preview.name}`" @click="removeNewImage(index)">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="space-y-2 p-3">
                        <p class="truncate text-sm font-medium text-gray-800" :title="preview.name">{{ preview.name }}
                        </p>
                        <p class="text-xs text-gray-500">{{ preview.size }}</p>
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" class="text-xs font-medium text-indigo-600 hover:text-indigo-800"
                                :disabled="isSaving" @click="setNewMainImage(index)">Jadikan utama</button>
                            <div class="flex gap-1">
                                <button type="button"
                                    class="rounded border px-2 py-1 text-xs text-gray-600 disabled:opacity-30"
                                    :disabled="index === 0 || isSaving" aria-label="Geser foto ke kiri"
                                    @click="moveImage(index, -1)">←</button>
                                <button type="button"
                                    class="rounded border px-2 py-1 text-xs text-gray-600 disabled:opacity-30"
                                    :disabled="index === imagePreviews.length - 1 || isSaving"
                                    aria-label="Geser foto ke kanan" @click="moveImage(index, 1)">→</button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
            <p v-if="form.errors.main_image_id || form.errors.main_image_index" class="text-sm text-red-600">
                {{ form.errors.main_image_id || form.errors.main_image_index }}
            </p>
        </section>

        <div class="border-t border-gray-200"></div>

        <!-- Videos -->
        <section class="space-y-4">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Video Produk (Opsional)</h3>
                    <p class="mt-1 text-sm text-gray-500">Tambahkan video demonstrasi atau ulasan singkat produk.</p>
                </div>
                <span class="text-sm text-gray-500">{{ totalVideoCount }} / {{ maxVideos }} video</span>
            </div>

            <div class="rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-6 text-center">
                <input ref="videoInput" type="file" accept="video/mp4,video/webm,video/quicktime" multiple
                    class="hidden" @change="addVideos" />
                <div
                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white text-gray-500 shadow-sm">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <path d="m10 8 6 4-6 4V8Z" />
                    </svg>
                </div>
                <p class="mt-3 text-sm font-medium text-gray-800">Pilih video produk</p>
                <p class="mt-1 text-xs text-gray-500">MP4, WebM, MOV · Maksimal {{ maxVideoSizeMb }} MB per file</p>
                <button type="button"
                    class="mt-4 rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900 disabled:cursor-not-allowed disabled:opacity-50"
                    :disabled="totalVideoCount >= maxVideos || isSaving" @click="videoInput?.click()">
                    Pilih Video
                </button>
            </div>

            <ul v-if="videoErrors.length" class="space-y-1 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                <li v-for="(error, index) in videoErrors" :key="index">{{ error }}</li>
            </ul>
            <p v-if="form.errors.videos" class="text-sm text-red-600">{{ form.errors.videos }}</p>

            <div v-if="totalVideoCount" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article v-for="(video, index) in visibleExistingVideos" :key="`existing-video-${video.id ?? index}`"
                    class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                    <video v-if="video.url || video.video_url || video.video_path"
                        :src="video.url || video.video_url || video.video_path" controls preload="metadata"
                        class="aspect-video w-full bg-black"></video>
                    <div class="flex items-start justify-between gap-3 p-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-gray-800">{{ video.name || `Video tersimpan
                                ${index + 1}` }}</p>
                            <p class="mt-1 text-xs text-gray-500">Video tersimpan</p>
                        </div>
                        <button type="button" :disabled="isSaving"
                            class="shrink-0 rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                            @click="removeExistingVideo(video)">Hapus</button>
                    </div>
                </article>

                <article v-for="(preview, index) in videoPreviews" :key="`${preview.name}-${index}`"
                    class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                    <video :src="preview.url" controls preload="metadata" class="aspect-video w-full bg-black"></video>
                    <div class="flex items-start justify-between gap-3 p-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-gray-800" :title="preview.name">{{ preview.name
                            }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ preview.size }}</p>
                        </div>
                        <button type="button" :disabled="isSaving"
                            class="shrink-0 rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                            @click="removeNewVideo(index)">Hapus</button>
                    </div>
                </article>
            </div>
        </section>

        <div class="border-t border-gray-200 pt-5">
            <p class="mb-4 text-xs leading-relaxed text-gray-500">
                Validasi browser hanya membantu pengguna. Validasi tipe, ukuran, dan jumlah file tetap wajib dilakukan
                di Laravel.
            </p>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p v-if="form.hasErrors" class="text-sm text-red-600">
                    Periksa kembali file atau data media yang belum valid.
                </p>
                <span v-else class="text-sm text-gray-500">
                    Perubahan media belum disimpan sampai tombol ditekan.
                </span>
                <button type="submit" :disabled="isSaving"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60">
                    <svg v-if="isSaving" class="mr-2 h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                    </svg>
                    {{ isSaving ? 'Menyimpan...' : 'Simpan Media' }}
                </button>
            </div>
        </div>
    </form>
</template>
