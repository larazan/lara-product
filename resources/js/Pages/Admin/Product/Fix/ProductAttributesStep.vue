<script setup>
import { computed, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    product: { type: Object, required: true },
    attributes: { type: Array, default: () => [] },
})

const emit = defineEmits(['saved'])

/**
 * Bentuk data yang didukung:
 * product.attributes = { attribute_id: value }
 * atau product.attribute_values = [{ attribute_id, value }]
 */
function getInitialAttributeValues(product) {
    if (product?.attributes && !Array.isArray(product.attributes)) {
        return { ...product.attributes }
    }

    const values = {}
    for (const item of product?.attribute_values ?? product?.attributeValues ?? []) {
        const id = item.attribute_id ?? item.attribute?.id
        if (id != null) values[id] = item.value ?? ''
    }
    return values
}

const form = useForm({
    attributes: getInitialAttributeValues(props.product),
})

// Ketika parent melakukan reload setelah penyimpanan, sinkronkan nilai terbaru.
watch(
    () => props.product,
    (product) => {
        if (!form.isDirty) {
            form.attributes = getInitialAttributeValues(product)
        }
    },
    { deep: true }
)

const groups = computed(() => {
    const map = new Map()

    for (const attribute of props.attributes) {
        const group = attribute.group
        const key = group?.id ?? 'ungrouped'

        if (!map.has(key)) {
            map.set(key, {
                id: key,
                name: group?.name || 'Lainnya',
                attributes: [],
            })
        }
        map.get(key).attributes.push(attribute)
    }

    return [...map.values()]
})

const filteredGroups = computed(() => {
    const query = search.value.trim().toLowerCase()

    return groups.value.map(group => ({
        ...group,
        attributes: group.attributes.filter(attribute => {
            const matchesSearch = [attribute.name, attribute.label, attribute.description]
                .some(value => String(value || '').toLowerCase().includes(query))
            const matchesGroup = activeGroup.value === 'all'
                || String(group.id) === String(activeGroup.value)
            return matchesSearch && matchesGroup
        }),
    })).filter(group => group.attributes.length)
})

import { ref } from 'vue'
const search = ref('')
const activeGroup = ref('all')

function inputLabel(attribute) {
    return attribute.label || attribute.name || attribute.slug
}

function optionValue(option) {
    return typeof option === 'object' && option !== null ? option.value : option
}

function optionLabel(option) {
    if (typeof option !== 'object' || option === null) return option
    return option.label ?? option.name ?? option.value
}

function getValue(attribute) {
    return form.attributes[attribute.id] ?? (attribute.type === 'multiselect' ? [] : '')
}

function setValue(attribute, value) {
    if (attribute.type === 'boolean') {
        form.attributes[attribute.id] = value === '' ? '' : value === 'true'
    } else {
        form.attributes[attribute.id] = value
    }
}

function isFilled(attribute) {
    const value = getValue(attribute)
    return Array.isArray(value) ? value.length > 0 : value !== null && value !== undefined && value !== ''
}

const filledCount = computed(() => props.attributes.filter(isFilled).length)
const requiredCount = computed(() => props.attributes.filter(attribute => attribute.is_required).length)
const missingRequiredCount = computed(() => props.attributes.filter(attribute => attribute.is_required && !isFilled(attribute)).length)

function errorFor(attribute) {
    return form.errors[`attributes.${attribute.id}`]
}

function submit() {
    form.put(route('admin.products.attributes.update', props.product.id), {
        preserveScroll: true,
        onSuccess: () => {
            form.defaults({ attributes: { ...form.attributes } })
            emit('saved')
        },
    })
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-xl border p-4">
                <p class="text-sm text-gray-500">Total atribut</p>
                <p class="mt-1 text-2xl font-semibold">{{ attributes.length }}</p>
            </div>
            <div class="rounded-xl border p-4">
                <p class="text-sm text-gray-500">Atribut wajib</p>
                <p class="mt-1 text-2xl font-semibold">{{ requiredCount }}</p>
            </div>
            <div class="rounded-xl border p-4">
                <p class="text-sm text-gray-500">Terisi</p>
                <p class="mt-1 text-2xl font-semibold text-blue-600">{{ filledCount }}/{{ attributes.length }}</p>
            </div>
        </div>

        <div v-if="!attributes.length" class="rounded-xl border border-dashed p-10 text-center">
            <p class="font-medium">Belum ada atribut kategori.</p>
            <p class="mt-1 text-sm text-gray-500">Tambahkan konfigurasi CategoryAttribute terlebih dahulu.</p>
        </div>

        <template v-else>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input v-model="search" type="search" placeholder="Cari spesifikasi..."
                    class="flex-1 rounded-lg border px-3 py-2.5 text-sm" />
                <select v-model="activeGroup" class="rounded-lg border bg-white px-3 py-2.5 text-sm">
                    <option value="all">Semua grup</option>
                    <option v-for="group in groups" :key="group.id" :value="String(group.id)">{{ group.name }}</option>
                </select>
            </div>

            <section v-for="group in filteredGroups" :key="group.id" class="overflow-hidden rounded-xl border">
                <header class="border-b bg-gray-50 px-4 py-3">
                    <h3 class="font-semibold">{{ group.name }}</h3>
                    <p class="mt-1 text-xs text-gray-500">{{ group.attributes.length }} spesifikasi</p>
                </header>

                <div class="divide-y">
                    <div v-for="attribute in group.attributes" :key="attribute.id"
                        class="grid grid-cols-1 gap-3 px-4 py-4 md:grid-cols-2 md:items-center">
                        <div>
                            <label :for="`attribute-${attribute.id}`" class="text-sm font-medium text-gray-800">
                                {{ inputLabel(attribute) }}
                                <span v-if="attribute.is_required" class="text-red-500">*</span>
                            </label>
                            <p v-if="attribute.description" class="mt-1 text-xs text-gray-500">{{ attribute.description }}</p>
                        </div>

                        <div>
                            <select v-if="attribute.type === 'boolean'" :id="`attribute-${attribute.id}`"
                                :value="getValue(attribute) === true ? 'true' : getValue(attribute) === false ? 'false' : ''"
                                :required="attribute.is_required"
                                class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm"
                                @change="setValue(attribute, $event.target.value)">
                                <option value="">Pilih jawaban</option>
                                <option value="true">Ya</option>
                                <option value="false">Tidak</option>
                            </select>

                            <select v-else-if="attribute.type === 'select'" :id="`attribute-${attribute.id}`"
                                :value="getValue(attribute)" :required="attribute.is_required"
                                class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm"
                                @change="setValue(attribute, $event.target.value)">
                                <option value="">Pilih nilai</option>
                                <option v-for="(option, index) in attribute.options || []" :key="index" :value="optionValue(option)">
                                    {{ optionLabel(option) }}
                                </option>
                            </select>

                            <select v-else-if="attribute.type === 'multiselect'" :id="`attribute-${attribute.id}`"
                                multiple :value="getValue(attribute)" :required="attribute.is_required"
                                class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm"
                                @change="setValue(attribute, Array.from($event.target.selectedOptions).map(option => option.value))">
                                <option v-for="(option, index) in attribute.options || []" :key="index" :value="optionValue(option)">
                                    {{ optionLabel(option) }}
                                </option>
                            </select>

                            <textarea v-else-if="attribute.type === 'textarea'" :id="`attribute-${attribute.id}`"
                                :value="getValue(attribute)" :required="attribute.is_required" rows="3"
                                class="w-full rounded-lg border px-3 py-2.5 text-sm"
                                :placeholder="`Masukkan ${inputLabel(attribute).toLowerCase()}`"
                                @input="setValue(attribute, $event.target.value)" />

                            <div v-else class="flex items-center rounded-lg border">
                                <input :id="`attribute-${attribute.id}`"
                                    :type="['number', 'decimal', 'date', 'url'].includes(attribute.type) ? (attribute.type === 'decimal' ? 'number' : attribute.type) : 'text'"
                                    :value="getValue(attribute)" :required="attribute.is_required"
                                    :min="attribute.validation_rules?.min" :max="attribute.validation_rules?.max"
                                    :step="attribute.type === 'decimal' ? (attribute.validation_rules?.step ?? 'any') : attribute.type === 'number' ? (attribute.validation_rules?.step ?? 1) : undefined"
                                    :placeholder="`Masukkan ${inputLabel(attribute).toLowerCase()}`"
                                    class="min-w-0 flex-1 rounded-lg px-3 py-2.5 text-sm outline-none"
                                    @input="setValue(attribute, $event.target.value)" />
                                <span v-if="attribute.unit" class="px-3 text-sm text-gray-500">{{ attribute.unit }}</span>
                            </div>

                            <p v-if="errorFor(attribute)" class="mt-1 text-xs text-red-600">{{ errorFor(attribute) }}</p>
                        </div>
                    </div>
                </div>
            </section>
        </template>

        <div v-if="form.hasErrors && form.errors.attributes" class="rounded-lg bg-red-50 p-3 text-sm text-red-700">
            {{ form.errors.attributes }}
        </div>

        <div class="flex flex-col-reverse gap-3 border-t pt-5 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-500">
                <span v-if="missingRequiredCount" class="text-amber-600">{{ missingRequiredCount }} atribut wajib belum diisi.</span>
                <span v-else>Perubahan spesifikasi siap disimpan.</span>
            </p>
            <button type="submit" :disabled="form.processing || !attributes.length"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                <span v-if="form.processing">Menyimpan...</span>
                <span v-else>Simpan Spesifikasi</span>
            </button>
        </div>
    </form>
</template>
