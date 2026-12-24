<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ProductFormTabs from './Components/ProductFormTabs.vue'

import BasicInfoStep from './Components/BasicInfoStep.vue'
import ProductAttributesStep from './Components/ProductAttributesStep.vue'
import ProductVariantsStep from './Components/ProductVariantsStep.vue'
import ProductMediaStep from './Components/ProductMediaStep.vue'
import ProductAdditionalStep from './Components/ProductAdditionalStep.vue'
import ProductAdditionalStepFixed from './Fix/ProductAdditionalStepFixed.vue'
import ProductIngredientsStep from './Components/ProductIngredientsStep.vue'
import ProductLabelsStep from './Components/ProductLabelsStep.vue'
import ProductNutritionStep from './Components/ProductNutritionStep.vue'
import ProductAttributesStepMod from './Components/ProductAttributesStepMod.vue'

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    categoryLabels: {
        type: Array,
        default: () => [],
    },
    stepProgress: {
        type: Object,
        default: () => ({}),
    },
    categories: Array,
    parentOption: Array,
    brands: Array,
    companies: Array,
    countries: Array,
    ingredients: Object,
    productIngredients: Object,
    attributes: Array,
    variantAttributes: Array,
    images: Array,
    videos: Array,
    nutrition: {
        type: Object,
        default: null,
    },
    locales: {
        type: Array,
        default: () => ['en', 'id'],
    },
})

const steps = [
    { key: 'basic_info', label: 'Informasi Dasar' },
    { key: 'attributes', label: 'Spesifikasi' },
    { key: 'variants', label: 'Varian Produk' },
    { key: 'media', label: 'Media' },
    { key: 'ingredients', label: 'Komposisi' },
    { key: 'nutritions', label: 'Nilai gizi' },
    { key: 'labels', label: 'Label' },
    { key: 'additional', label: 'Informasi Tambahan' },
]

const validStepKeys = new Set(steps.map(step => step.key))

function readHashStep() {
    if (typeof window === 'undefined') return 'basic_info'
    const rawHash = window.location.hash.replace(/^#/, '')
    return validStepKeys.has(rawHash) ? rawHash : 'basic_info'
}

function writeHashStep(key, mode = 'replace') {
    if (typeof window === 'undefined') return
    const targetUrl = `${window.location.pathname}${window.location.search}#${key}`
    if (window.location.href === targetUrl) return

    if (mode === 'push') {
        window.history.pushState(null, '', targetUrl)
    } else {
        window.history.replaceState(null, '', targetUrl)
    }
}

const currentStep = ref(readHashStep())

const completedCount = computed(() =>
    steps.filter(
        step => props.stepProgress?.[step.key] === 'completed'
    ).length
)

const progress = computed(() =>
    Math.round((completedCount.value / steps.length) * 100)
)

const currentTitle = computed(() =>
    steps.find(step => step.key === currentStep.value)?.label ?? ''
)

function changeStep(key) {
    if (!validStepKeys.has(key)) return
    currentStep.value = key
    writeHashStep(key, 'push')
}

function syncFromLocation() {
    const nextStep = readHashStep()
    if (currentStep.value !== nextStep) {
        currentStep.value = nextStep
    }
}

// Mapping prop yang di-reload per step agar hemat query,
// plus selalu sertakan product & stepProgress
const stepReloadProps = {
    basic_info: ['product', 'stepProgress', 'categories', 'parentOption', 'brands', 'companies', 'countries'],
    attributes: ['product', 'stepProgress', 'attributes'],
    variants: ['product', 'stepProgress', 'variantAttributes'],
    media: ['product', 'stepProgress', 'images', 'videos'],
    ingredients: ['product', 'stepProgress', 'ingredients', 'productIngredients'],
    nutritions: ['product', 'stepProgress', 'nutrition'],
    labels: ['product', 'stepProgress', 'categoryLabels'],
    additional: ['product', 'stepProgress'],
}

// Dipanggil ketika child berhasil menyimpan form
// function handleSaved() {
//     router.reload({
//         only: ['product', 'stepProgress', 'images'],
//         preserveScroll: true,
//     })
// }

function handleSaved(payload = {}) {
    const targetStep = payload?.step && validStepKeys.has(payload.step)
        ? payload.step
        : currentStep.value

    currentStep.value = targetStep
    writeHashStep(targetStep, 'replace')

    const onlyProps = stepReloadProps[targetStep] ?? [
        'product',
        'stepProgress',
        'images',
        'videos',
        'nutrition',
        'productIngredients',
        'categoryLabels',
    ]

    router.reload({
        only: onlyProps,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            // Pastikan hash tidak terhapus setelah response Inertia
            writeHashStep(targetStep, 'replace')
        },
    })
}

function publishProduct() {
    if (!confirm('Apakah Anda yakin ingin mempublikasikan produk ini?')) {
        return
    }

    router.post(
        route('admin.products.publish', props.product.id),
        {},
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                writeHashStep(currentStep.value, 'replace')
            },
        }
    )
}

watch(currentStep, (key) => {
    writeHashStep(key, 'replace')
})

onMounted(() => {
    writeHashStep(currentStep.value, 'replace')
    window.addEventListener('hashchange', syncFromLocation)
    window.addEventListener('popstate', syncFromLocation)
})

onBeforeUnmount(() => {
    window.removeEventListener('hashchange', syncFromLocation)
    window.removeEventListener('popstate', syncFromLocation)
})
</script>

<template>

    <Head :title="`Edit Produk - ${product.name ?? ''}`" />

    <AdminLayout>
        <div class="mx-auto max-w-screen-2xl space-y-6 p-4 md:p-6">
            <!-- <pre>{{ props.product }}</pre> -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Lengkapi Produk
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Setiap bagian dapat disimpan secara terpisah.
                    Anda tidak perlu menyelesaikan seluruh tab sekaligus.
                </p>
            </div>

            <!-- Progress keseluruhan -->
            <div class="rounded-xl border border-gray-200 bg-white p-5">
                <div class="mb-2 flex items-center justify-between">
                    <span class="font-semibold text-gray-800">
                        Kelengkapan Produk
                    </span>

                    <span class="font-semibold text-blue-600">
                        {{ progress }}%
                    </span>
                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full rounded-full bg-blue-600 transition-all duration-300"
                        :style="{ width: `${progress}%` }" />
                </div>

                <p class="mt-2 text-sm text-gray-500">
                    {{ completedCount }} dari {{ steps.length }} bagian selesai.
                </p>
            </div>

            <!-- Progress setiap tab -->
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <ProductFormTabs :steps="steps" :current-step="currentStep" :step-progress="stepProgress"
                    @change="changeStep" />
            </div>

            <!-- Tab content -->
            <div class="min-h-[400px] rounded-xl border border-gray-200 bg-white p-5 md:p-6">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-gray-900">
                        {{ currentTitle }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Simpan bagian ini kapan saja. Status kelengkapan
                        akan diperbarui setelah penyimpanan berhasil.
                    </p>
                </div>

                <BasicInfoStep v-if="currentStep === 'basic_info'" :product="product" :categories="categories"
                    :parent-option="parentOption" :brands="brands" :companies="companies" :countries="countries"
                    :locales="locales" @saved="handleSaved({ step: 'basic_info' })" />

                <ProductAttributesStepMod v-else-if="currentStep === 'attributes'" :product="product"
                    :attributes="attributes" @saved="handleSaved({ step: 'attributes' })" />

                <ProductVariantsStep v-else-if="currentStep === 'variants'" :product="product"
                    :attributes="variantAttributes" @saved="handleSaved({ step: 'variants' })" />

                <ProductMediaStep v-else-if="currentStep === 'media'" :product="product" :existing-images="images"
                    :existing-videos="videos" @saved="handleSaved({ step: 'media' })" />

                <ProductIngredientsStep v-else-if="currentStep === 'ingredients'" :product="product"
                    :ingredients="ingredients" :product-ingredients="productIngredients"
                    @saved="handleSaved({ step: 'ingredients' })" />

                <ProductNutritionStep v-else-if="currentStep === 'nutritions'" :product="product" :nutrition="nutrition"
                    @saved="handleSaved({ step: 'nutritions' })" />

                <ProductLabelsStep v-else-if="currentStep === 'labels'" :product="product"
                    :category-labels="categoryLabels" :locales="locales" @saved="handleSaved({ step: 'labels' })" />

                <ProductAdditionalStep v-else-if="currentStep === 'additional'" :product="product"
                    @saved="handleSaved({ step: 'additional' })" />
            </div>
            <!-- Publish -->
            <div class="flex justify-end">
                <button type="button" @click="publishProduct" class="rounded-lg bg-green-600 px-5 py-2.5
                text-sm font-semibold text-white hover:bg-green-700">
                    Publish Produk
                </button>
            </div>
        </div>
    </AdminLayout>
</template>
