<script setup>
import { computed, reactive } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const props = defineProps({
    product: { type: Object, required: true },
})
const page = usePage()
const locale = computed(() => page.props.locale || 'en')

const translate = (value) => {
    if (!value) return ''
    if (typeof value === 'string') return value
    return value[locale.value] || value.en || value.id || Object.values(value)[0] || ''
}

const productTitle = computed(() =>
    translate(props.product.name) || translate(props.product.title) || props.product.slug || `Product #${props.product.id}`
)

const categoryAttributes = computed(() =>
    (props.product.category?.category_attributes ?? props.product.category?.categoryAttributes ?? [])
        .filter(item => item.is_scoring)
)

const savedScores = computed(() => props.product.attribute_scores ?? props.product.attributeScores ?? [])
const scoreFor = (categoryAttributeId) =>
    savedScores.value.find(item => Number(item.category_attribute_id) === Number(categoryAttributeId))

const rows = computed(() => categoryAttributes.value.map(categoryAttribute => {
    const saved = scoreFor(categoryAttribute.id)
    return {
        categoryAttribute,
        saved,
        attribute: categoryAttribute.attribute,
    }
}))

const overall = computed(() => props.product.score?.overall_score)
const groupScores = computed(() => props.product.score?.group_scores ?? {})
const manualForms = reactive({})

const formFor = (row) => {
    const id = row.saved?.id ?? row.categoryAttribute.id
    if (!manualForms[id]) {
        manualForms[id] = {
            manual_score: row.saved?.manual_score ?? row.saved?.final_score ?? '',
            is_manual: Boolean(row.saved?.is_manual),
            notes: row.saved?.notes ?? '',
        }
    }
    return manualForms[id]
}

const saveManual = (row) => {
    if (!row.saved?.id) return
    const form = formFor(row)
    router.put(
        route('admin.products.scoring.attribute.update', [props.product.id, row.saved.id]),
        form,
        { preserveScroll: true }
    )
}

const recalculate = () => {
    router.post(route('admin.products.scoring.recalculate', props.product.id), {}, {
        preserveScroll: true,
    })
}
</script>

<template>

    <Head :title="`Product Scoring — ${productTitle}`" />

    <AdminLayout>
        <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="mb-2 text-sm text-gray-500">
                        <Link :href="route('admin.products.index')" class="hover:text-indigo-600">Products</Link>
                        <span class="mx-2">/</span>
                        <span>Scoring</span>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900">Product Scoring</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ productTitle }}</p>
                </div>
                <button type="button" @click="recalculate"
                    class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    Recalculate scores
                </button>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Overall score</p>
                    <p class="mt-2 text-3xl font-bold text-indigo-600">
                        {{ overall !== null && overall !== undefined ? Number(overall).toFixed(2) : '—' }}
                        <span class="text-sm font-medium text-gray-400">/ 100</span>
                    </p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Scored attributes</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">
                        {{ product.score?.scored_attributes ?? 0 }}
                        <span class="text-sm font-medium text-gray-400">/ {{ product.score?.total_attributes ??
                            rows.length }}</span>
                    </p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Last calculated</p>
                    <p class="mt-3 text-sm font-semibold text-gray-900">
                        <!-- {{ product.score?.calculated_at ? new Date(product.score.calculated_at).toLocaleString() : 'Not
                        calculated yet' }} -->
                    </p>
                </div>
            </div>

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-semibold text-gray-900">Group scores</h2>
                <div v-if="Object.keys(groupScores).length"
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div v-for="(group, key) in groupScores" :key="key" class="rounded-lg bg-gray-50 p-3">
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <span class="text-sm font-medium capitalize text-gray-700">{{ group.name || key }}</span>
                            <span class="text-sm font-bold text-gray-900">{{ Number(group.score ?? group).toFixed(2)
                                }}</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-gray-200">
                            <div class="h-full rounded-full bg-indigo-600"
                                :style="{ width: `${Math.min(100, Math.max(0, Number(group.score ?? group)))}%` }">
                            </div>
                        </div>
                    </div>
                </div>
                <p v-else class="text-sm text-gray-500">Belum ada ringkasan skor grup. Jalankan perhitungan ulang.</p>
            </section>

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h2 class="font-semibold text-gray-900">Attribute score breakdown</h2>
                    <p class="mt-1 text-sm text-gray-500">Skor otomatis dapat di-override secara manual oleh admin.</p>
                </div>

                <div v-if="rows.length" class="divide-y divide-gray-100">
                    <div v-for="row in rows" :key="row.categoryAttribute.id" class="p-5">
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="font-medium text-gray-900 capitalize">{{ translate(row.attribute?.name) ||
                                    'Attribute' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ translate(row.attribute?.group?.name) || 'Other' }}
                                    <span v-if="row.attribute?.unit"> · {{ row.attribute.unit }}</span>
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-bold text-gray-900">
                                    {{ row.saved?.final_score !== null && row.saved?.final_score !== undefined ?
                                        Number(row.saved.final_score).toFixed(2) : '—' }}
                                </p>
                                <span class="text-xs text-gray-500">{{ row.saved?.is_manual ? 'Manual override' :
                                    'Automatic' }}</span>
                            </div>
                        </div>

                        <div v-if="row.saved" class="grid grid-cols-1 gap-3 md:grid-cols-12">
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-xs font-medium text-gray-600">Manual score</label>
                                <input v-model="formFor(row).manual_score" type="number" min="0" max="100" step="0.01"
                                    class="w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-xs font-medium text-gray-600">Calculated</label>
                                <div class="rounded-lg bg-gray-50 px-3 py-2 text-sm text-gray-700">
                                    {{ row.saved.calculated_score ?? '—' }}
                                </div>
                            </div>
                            <div class="md:col-span-5">
                                <label class="mb-1 block text-xs font-medium text-gray-600">Admin notes</label>
                                <input v-model="formFor(row).notes" type="text"
                                    placeholder="Reason for manual adjustment"
                                    class="w-full rounded-lg border-gray-300 text-sm" />
                            </div>
                            <div class="flex items-end gap-3 md:col-span-3">
                                <label class="inline-flex items-center gap-2 pb-2 text-sm text-gray-700">
                                    <input v-model="formFor(row).is_manual" type="checkbox"
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                                    Override
                                </label>
                                <button type="button" @click="saveManual(row)"
                                    class="mb-0.5 rounded-lg border border-indigo-200 px-3 py-2 text-xs font-semibold text-indigo-700 hover:bg-indigo-50">
                                    Save
                                </button>
                            </div>
                        </div>
                        <p v-else class="text-xs text-amber-700">
                            Skor belum tersedia. Jalankan Recalculate scores terlebih dahulu.
                        </p>
                    </div>
                </div>

                <div v-else class="p-8 text-center text-sm text-gray-500">
                    Tidak ada atribut scoring aktif pada kategori produk ini.
                </div>
            </section>
        </div>
    </AdminLayout>
</template>
