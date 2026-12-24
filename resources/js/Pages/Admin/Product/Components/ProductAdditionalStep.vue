<script setup>
import { computed, ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

import ProductAffiliateTab from './Additional/ProductAffiliateTab.vue'
import ProductFaqTab from './Additional/ProductFaqTab.vue'
import ProductInstructionTab from './Additional/ProductInstructionTab.vue'
import ProductSafetyInstructionTab from './Additional/ProductSafetyInstructionTab.vue'

const props = defineProps({
    product: { type: Object, required: true },
    maxAffiliates: { type: Number, default: 50 },
    maxFaqs: { type: Number, default: 20 },
    maxInstructions: { type: Number, default: 20 },
    maxSafetyInstructions: { type: Number, default: 20 },
})
const emit = defineEmits(['saved'])

const activeTab = ref('affiliates')

const toArray = value => Array.isArray(value) ? value.map(item => ({ ...item })) : []
const form = useForm({
    affiliates: toArray(props.product.affiliates),
    faqs: toArray(props.product.faqs),
    instructions: toArray(props.product.usageInstructions ?? props.product.usage_instructions),
    safety_instructions: toArray(props.product.safetyInstructions ?? props.product.safety_instructions),
})

const initialIds = ref({})
function rememberInitialIds() {
    initialIds.value = {
        affiliates: form.affiliates.map(item => item.id).filter(Boolean),
        faqs: form.faqs.map(item => item.id).filter(Boolean),
        instructions: form.instructions.map(item => item.id).filter(Boolean),
        safety_instructions: form.safety_instructions.map(item => item.id).filter(Boolean),
    }
}
rememberInitialIds()

// Sinkronisasi hanya ketika record produk berubah, bukan setiap perubahan nested field.
watch(() => props.product.id, () => {
    form.defaults({
        affiliates: toArray(props.product.affiliates),
        faqs: toArray(props.product.faqs),
        instructions: toArray(props.product.usageInstructions ?? props.product.usage_instructions),
        safety_instructions: toArray(props.product.safetyInstructions ?? props.product.safety_instructions),
    })
    form.reset()
    rememberInitialIds()
    form.clearErrors()
})

const tabs = computed(() => [
    { id: 'affiliates', label: 'Affiliate', count: form.affiliates.length },
    { id: 'faqs', label: 'FAQ', count: form.faqs.length },
    { id: 'instructions', label: 'Petunjuk', count: form.instructions.length },
    { id: 'safety', label: 'Keselamatan', count: form.safety_instructions.length },
])

function deletedIds(field) {
    const current = form[field].map(item => item.id).filter(Boolean)
    return (initialIds.value[field] ?? []).filter(id => !current.includes(id))
}

function submit() {
    form.transform(data => ({
        ...data,
        deleted_affiliate_ids: deletedIds('affiliates'),
        deleted_faq_ids: deletedIds('faqs'),
        deleted_instruction_ids: deletedIds('instructions'),
        deleted_safety_instruction_ids: deletedIds('safety_instructions'),
    })).put(route('admin.products.additional.update', props.product.id), {
        preserveScroll: true,
        onSuccess: (page) => {
            Swal.fire({
                toast: true,
                icon: 'success',
                position: 'top-end',
                showConfirmButton: false,
                title: page.props.flash.success
            })
            rememberInitialIds()
            emit('saved')
        },
    })
}
</script>

<template>
    <div class="space-y-6">
        <div class="overflow-x-auto">
            <div class="flex min-w-max gap-2 border-b border-gray-200 pb-2" role="tablist"
                aria-label="Informasi tambahan produk">
                <button v-for="tab in tabs" :key="tab.id" type="button" role="tab" :id="`tab-${tab.id}`"
                    :aria-selected="activeTab === tab.id" :aria-controls="`panel-${tab.id}`" @click="activeTab = tab.id"
                    class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-xs font-medium transition-colors"
                    :class="activeTab === tab.id ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                    {{ tab.label }}
                    <span class="rounded-full px-1.5 py-0.5 text-xs"
                        :class="activeTab === tab.id ? 'bg-white text-gray-800' : 'bg-white text-gray-600'">
                        {{ tab.count }}
                    </span>
                </button>
            </div>
        </div>

        <div v-show="activeTab === 'affiliates'" id="panel-affiliates" role="tabpanel" aria-labelledby="tab-affiliates">
            <ProductAffiliateTab v-model="form.affiliates" :product-id="props.product.id" :max-items="maxAffiliates" />
        </div>
        <div v-show="activeTab === 'faqs'" id="panel-faqs" role="tabpanel" aria-labelledby="tab-faqs">
            <ProductFaqTab v-model="form.faqs" :product-id="props.product.id" :max-items="maxFaqs" />
        </div>
        <div v-show="activeTab === 'instructions'" id="panel-instructions" role="tabpanel"
            aria-labelledby="tab-instructions">
            <ProductInstructionTab v-model="form.instructions" :product-id="props.product.id"
                :max-items="maxInstructions" />
        </div>
        <div v-show="activeTab === 'safety'" id="panel-safety" role="tabpanel" aria-labelledby="tab-safety">
            <ProductSafetyInstructionTab v-model="form.safety_instructions" :product-id="props.product.id"
                :max-items="maxSafetyInstructions" />
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <p v-if="form.hasErrors" class="text-sm text-red-600">
                    Terdapat data yang belum valid. Periksa kembali isian pada setiap tab.
                </p>
                <p v-else class="text-xs text-gray-500">Semua bagian opsional. Simpan seluruh informasi tambahan
                    sekaligus.</p>
                <p v-for="(message, key) in form.errors" :key="key" class="mt-1 text-xs text-red-600">{{ message }}</p>
            </div>
            <button type="button" :disabled="form.processing" @click="submit"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60">
                <svg v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"
                    aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                </svg>
                {{ form.processing ? 'Menyimpan...' : 'Simpan Informasi Tambahan' }}
            </button>
        </div>
    </div>
</template>
