<script setup>
import { computed, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    product: { type: Object, required: true },
    nutrition: { type: Object, default: null },
})
const emit = defineEmits(['saved'])

const currentNutrition = computed(() =>
    props.nutrition ?? props.product?.nutrition ?? null
)

const form = useForm({
    serving_size: '',
    calories: '',
    total_fat: '',
    saturated_fat: '',
    carbohydrates: '',
    sugars: '',
    proteins: '',
    sodium: '',
    additional_nutrients: [],
})

function hydrateForm() {
    const item = currentNutrition.value ?? {}

    form.defaults({
        serving_size: item.serving_size ?? '',
        calories: item.calories ?? '',
        total_fat: item.total_fat ?? '',
        saturated_fat: item.saturated_fat ?? '',
        carbohydrates: item.carbohydrates ?? '',
        sugars: item.sugars ?? '',
        proteins: item.proteins ?? '',
        sodium: item.sodium ?? '',
        additional_nutrients: Array.isArray(item.additional_nutrients)
            ? item.additional_nutrients.map(row => ({
                name: row.name ?? '',
                value: row.value ?? '',
                unit: row.unit ?? '',
            }))
            : [],
    })
    form.reset()
    form.clearErrors()
}

watch(currentNutrition, hydrateForm, { immediate: true, deep: true })

const hasNutrition = computed(() => Boolean(currentNutrition.value?.id))

const fields = [
    { key: 'calories', label: 'Kalori', unit: 'kcal' },
    { key: 'total_fat', label: 'Lemak total', unit: 'g' },
    { key: 'saturated_fat', label: 'Lemak jenuh', unit: 'g' },
    { key: 'carbohydrates', label: 'Karbohidrat', unit: 'g' },
    { key: 'sugars', label: 'Gula', unit: 'g' },
    { key: 'proteins', label: 'Protein', unit: 'g' },
    { key: 'sodium', label: 'Sodium', unit: 'mg' },
]

function addNutrient() {
    form.additional_nutrients.push({ name: '', value: '', unit: '' })
}

function removeNutrient(index) {
    form.additional_nutrients.splice(index, 1)
}

function submit() {
    const url = hasNutrition.value
        ? route('admin.products.nutritions.update', [
            props.product.id,
            currentNutrition.value.id,
        ])
        : route('admin.products.nutritions.store', props.product.id)

    const options = {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    }

    hasNutrition.value ? form.put(url, options) : form.post(url, options)
}

function destroy() {
    if (!hasNutrition.value) return
    if (!confirm('Hapus seluruh informasi nutrisi produk ini?')) return

    form.delete(route('admin.products.nutritions.destroy', [
        props.product.id,
        currentNutrition.value.id,
    ]), {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    })
}
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div>
            <h3 class="text-base font-semibold text-gray-900">Informasi Nutrisi</h3>
            <p class="mt-1 text-sm text-gray-500">
                Masukkan nilai nutrisi berdasarkan takaran saji produk.
            </p>
        </div>

        <label class="block rounded-xl border border-gray-200 p-4">
            <span class="mb-1 block text-sm font-medium text-gray-700">Takaran saji</span>
            <input
                v-model="form.serving_size"
                type="text"
                maxlength="100"
                placeholder="Contoh: 30 g, 1 sachet, 250 ml"
                class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
            />
            <span v-if="form.errors.serving_size" class="mt-1 block text-xs text-red-600">
                {{ form.errors.serving_size }}
            </span>
        </label>

        <section class="space-y-4">
            <h4 class="text-sm font-semibold text-gray-900">Nilai nutrisi utama</h4>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <label v-for="field in fields" :key="field.key" class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">
                        {{ field.label }} <span class="font-normal text-gray-400">({{ field.unit }})</span>
                    </span>
                    <input
                        v-model="form[field.key]"
                        type="number"
                        min="0"
                        step="0.01"
                        placeholder="0"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                    />
                    <span v-if="form.errors[field.key]" class="mt-1 block text-xs text-red-600">
                        {{ form.errors[field.key] }}
                    </span>
                </label>
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h4 class="text-sm font-semibold text-gray-900">Nutrisi tambahan</h4>
                    <p class="mt-1 text-xs text-gray-500">
                        Contoh: serat, kolesterol, vitamin, kalsium, zat besi.
                    </p>
                </div>
                <button
                    type="button"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium hover:bg-gray-50"
                    @click="addNutrient"
                >
                    + Tambah nutrisi
                </button>
            </div>

            <div
                v-for="(item, index) in form.additional_nutrients"
                :key="index"
                class="grid grid-cols-1 items-end gap-3 rounded-xl border border-gray-200 p-4 sm:grid-cols-[2fr_1fr_1fr_auto]"
            >
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Nama nutrisi</span>
                    <input
                        v-model="item.name"
                        type="text"
                        maxlength="150"
                        placeholder="Contoh: Serat"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                    />
                    <span
                        v-if="form.errors[`additional_nutrients.${index}.name`]"
                        class="mt-1 block text-xs text-red-600"
                    >
                        {{ form.errors[`additional_nutrients.${index}.name`] }}
                    </span>
                </label>

                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Nilai</span>
                    <input
                        v-model="item.value"
                        type="text"
                        maxlength="100"
                        placeholder="Contoh: 3"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                    />
                </label>

                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Satuan</span>
                    <input
                        v-model="item.unit"
                        type="text"
                        maxlength="50"
                        placeholder="g, mg, %"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                    />
                </label>

                <button
                    type="button"
                    class="rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                    @click="removeNutrient(index)"
                >
                    Hapus
                </button>
            </div>

            <p
                v-if="!form.additional_nutrients.length"
                class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500"
            >
                Belum ada nutrisi tambahan.
            </p>
        </section>

        <div class="flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
            <button
                v-if="hasNutrition"
                type="button"
                :disabled="form.processing"
                class="rounded-lg border border-red-200 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 disabled:opacity-50"
                @click="destroy"
            >
                Hapus nutrisi
            </button>
            <span v-else class="text-xs text-gray-500">
                Informasi nutrisi bersifat opsional.
            </span>

            <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
            >
                {{ form.processing ? 'Menyimpan...' : 'Simpan Nutrisi' }}
            </button>
        </div>
    </form>
</template>
