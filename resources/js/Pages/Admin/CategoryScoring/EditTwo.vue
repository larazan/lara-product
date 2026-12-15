<script setup>
import { computed } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import ScoringAttributeTable from './Components/ScoringAttributeTable.vue'

const props = defineProps({
    category: { type: Object, required: true },
    attributes: { type: Array, default: () => [] },
})

const page = usePage()
const locale = computed(() => page.props.locale || 'en')

const translate = (value) => {
    if (!value) return ''
    if (typeof value === 'string') return value
    return value[locale.value] || value.en || value.id || Object.values(value)[0] || ''
}

const form = useForm({
    attributes: props.attributes.map((item) => ({
        id: item.id,
        is_scoring: Boolean(item.is_scoring),
        weight: Number(item.score?.weight ?? 1),
        higher_is_better: item.score?.higher_is_better ?? true,
        scoring_method: item.score?.scoring_method ?? 'range',
        scoring_config: item.score?.scoring_config ?? {},
    })),
})

const categoryName = computed(() => translate(props.category.name))

const submit = () => {
    form.put(route('admin.categories.scoring.update', props.category.id), {
        preserveScroll: true,
    })
}
</script>

<template>

    <Head :title="`Scoring — ${categoryName}`" />

    <AdminLayout>
        <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="mb-2 text-sm text-gray-500">
                        <Link :href="route('admin.categories.index')" class="hover:text-indigo-600">
                            Categories
                        </Link>
                        <span class="mx-2">/</span>
                        <span>Scoring</span>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900">Category Scoring</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Atur atribut, bobot, dan metode penilaian untuk {{ categoryName }}.
                    </p>
                </div>

                <button type="button" :disabled="form.processing" @click="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50">
                    {{ form.processing ? 'Saving...' : 'Save configuration' }}
                </button>
            </div>

            <div v-if="form.errors.attributes" class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
                {{ form.errors.attributes }}
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-gray-900">Scoring attributes</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Aktifkan hanya atribut yang relevan untuk menghitung skor produk.
                        </p>
                    </div>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                        {{form.attributes.filter(item => item.is_scoring).length}} enabled
                    </span>
                </div>

                <ScoringAttributeTable v-model:rows="form.attributes" :source-attributes="attributes" />

                <div v-if="!attributes.length"
                    class="rounded-lg border border-dashed border-gray-300 p-8 text-center text-sm text-gray-500">
                    Belum ada atribut yang terhubung dengan kategori ini.
                </div>
            </div>

            <div class="flex justify-end">
                <button type="button" :disabled="form.processing" @click="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                    {{ form.processing ? 'Saving...' : 'Save scoring configuration' }}
                </button>
            </div>
        </div>
    </AdminLayout>
</template>
