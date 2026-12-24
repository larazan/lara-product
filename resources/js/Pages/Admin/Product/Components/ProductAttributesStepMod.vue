<script setup>
import { computed, ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    attributes: {
        type: Array,
        default: () => [],
    },
})

const emit = defineEmits(['saved'])

const search = ref('')
const activeGroup = ref('all')

// Mendukung JSON translation: { en: 'Weight', id: 'Berat' }
function translate(value) {
    if (!value) return ''

    if (typeof value === 'string') return value

    const locale = document.documentElement.lang || 'id'

    return value[locale] ?? value.id ?? value.en ?? ''
}

// Konversi nilai boolean dari database.
function normalizeValue(attribute, value) {
    if (value === null || value === undefined) {
        return attribute.type === 'multiselect' ? [] : ''
    }

    if (attribute.type === 'boolean') {
        if (value === true || value === 1 || value === '1') {
            return true
        }

        if (value === false || value === 0 || value === '0') {
            return false
        }

        return ''
    }

    if (attribute.type === 'multiselect') {
        return Array.isArray(value) ? value : []
    }

    return value
}

// Mapping attribute_values menjadi attributes object.
function getInitialAttributeValues(product) {
    const values = {}

    for (const item of product?.attribute_values ?? []) {
        const attributeId = item.attribute_id

        if (attributeId == null) continue

        const attribute = props.attributes.find(
            attr => Number(attr.id) === Number(attributeId)
        )

        let value = item.value ?? ''

        // Konversi nilai boolean dari database.
        if (attribute?.type === 'boolean') {
            value = value === '1' || value === 1 || value === true
        }

        // Konversi JSON string untuk multiselect.
        if (attribute?.type === 'multiselect') {
            try {
                value = Array.isArray(value)
                    ? value
                    : JSON.parse(value || '[]')
            } catch {
                value = []
            }
        }

        values[attributeId] = value
    }

    return values
}

// Inisialisasi Inertia form.
const form = useForm({
    attributes: getInitialAttributeValues(props.product),
})

// Sinkronisasi ketika product diperbarui dari parent.
watch(
    () => props.product,
    (product) => {
        if (!form.isDirty) {
            form.defaults({
                attributes: getInitialAttributeValues(product),
            })

            form.reset()
        }
    },
    { deep: true }
)

// Label group.
const groups = computed(() => {
    const map = new Map()

    for (const attribute of props.attributes) {
        const group = attribute.group
        const key = group?.id ?? 'ungrouped'

        if (!map.has(key)) {
            map.set(key, {
                id: key,
                name: translate(group?.label ?? group?.name) || 'Lainnya',
                order: group?.order ?? 999,
                attributes: [],
            })
        }

        map.get(key).attributes.push(attribute)
    }

    return [...map.values()].sort(
        (a, b) => a.order - b.order
    )
})

// Filter atribut berdasarkan pencarian dan group.
const filteredGroups = computed(() => {
    const query = search.value.trim().toLowerCase()

    return groups.value.map(group => ({
        ...group,

        attributes: group.attributes.filter(attribute => {
            const matchesSearch = [
                translate(attribute.name),
                translate(attribute.label),
                translate(attribute.description),
                attribute.slug,
            ].some(value =>
                String(value || '').toLowerCase().includes(query)
            )

            const matchesGroup =
                activeGroup.value === 'all' ||
                String(group.id) === String(activeGroup.value)

            return matchesSearch && matchesGroup
        }),
    })).filter(group => group.attributes.length)
})

// Label atribut.
function inputLabel(attribute) {
    return translate(attribute.label) ||
        translate(attribute.name) ||
        attribute.slug
}

// Options.
function optionValue(option) {
    return typeof option === 'object' && option !== null
        ? option.value
        : option
}

function optionLabel(option) {
    if (typeof option !== 'object' || option === null) {
        return option
    }

    return translate(option.label ?? option.name) ||
        option.value
}

// Mendapatkan nilai dari useForm.
function getValue(attribute) {
    return form.attributes[attribute.id] ??
        (attribute.type === 'multiselect' ? [] : '')
}

// Mengubah nilai form.
function setValue(attribute, rawValue) {
    let value = rawValue

    if (attribute.type === 'boolean') {
        value = rawValue === ''
            ? ''
            : rawValue === 'true'
    }

    form.attributes[attribute.id] = value
}

// Mengecek atribut sudah diisi.
function isFilled(attribute) {
    const value = getValue(attribute)

    if (Array.isArray(value)) {
        return value.length > 0
    }

    return value !== '' && value !== null && value !== undefined
}

// Summary.
const filledCount = computed(() =>
    props.attributes.filter(isFilled).length
)

const requiredCount = computed(() =>
    props.attributes.filter(attribute => attribute.is_required).length
)

const missingRequiredCount = computed(() =>
    props.attributes.filter(attribute =>
        attribute.is_required && !isFilled(attribute)
    ).length
)

// Error validation.
function errorFor(attribute) {
    return form.errors[`attributes.${attribute.id}`]
}

// Submit.
function submit() {
    form.put(
        route('admin.products.attributes.update', props.product.id),
        {
            preserveScroll: true,

            onSuccess: () => {
                form.defaults({
                    attributes: { ...form.attributes },
                })

                form.reset()

                emit('saved')
            },
        }
    )
}
</script>


<template>
    <form class="space-y-5" @submit.prevent="submit">
        <!-- <pre>{{ props.product }}</pre> -->
        <!-- Summary -->
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

            <div class="rounded-xl border bg-white p-2 md:p-4">
                <p class="text-sm text-gray-500">
                    Total atribut2
                </p>
                <p class="mt-0 md:mt-1 text-lg md:text-2xl font-semibold">
                    {{ attributes.length }}
                </p>
            </div>

            <div class="rounded-xl border bg-white p-2 md:p-4">
                <p class="text-sm text-gray-500">
                    Atribut wajib
                </p>
                <p class="mt-0 md:mt-1 text-lg md:text-2xl font-semibold">
                    {{ requiredCount }}
                </p>
            </div>

            <div class="rounded-xl border bg-white p-2 md:p-4">
                <p class="text-sm text-gray-500">
                    Terisi
                </p>
                <p class="mt-0 md:mt-1 text-lg md:text-2xl font-semibold text-blue-600">
                    {{ filledCount }}/{{ attributes.length }}
                </p>
            </div>

            <div class="rounded-xl border bg-white p-2 md:p-4">
                <p class="text-sm text-gray-500">
                    Belum lengkap
                </p>
                <p class="mt-0 md:mt-1 text-lg md:text-2xl font-semibold"
                    :class="missingRequiredCount ? 'text-red-600' : 'text-green-600'">
                    {{ missingRequiredCount }}
                </p>
            </div>

        </div>

        <!-- Empty State -->
        <div v-if="!attributes.length" class="rounded-xl border border-dashed p-10 text-center">
            <p class="font-medium text-gray-700">Belum ada atribut kategori.</p>
            <p class="mt-1 text-sm text-gray-500">Tambahkan konfigurasi CategoryAttribute terlebih dahulu.</p>
        </div>

        <template v-else>

            <!-- Search and Filter -->
            <div class="flex flex-col gap-3 sm:flex-row">
                <input v-model="search" type="search" placeholder="Cari spesifikasi..."
                    class="flex-1 rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" />

                <select v-model="activeGroup" class="rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm">
                    <option value="all">Semua grup</option>
                    <option v-for="group in groups" :key="group.id" :value="String(group.id)">{{ group.name }}</option>
                </select>
            </div>

            <!-- Attribute Groups -->
            <section v-for="group in filteredGroups" :key="group.id"
                class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <header class="border-b bg-gray-50 px-4 py-3">
                    <h3 class="font-semibold text-gray-800">{{ group.name }}</h3>
                    <p class="mt-1 text-xs text-gray-500">{{ group.attributes.length }} spesifikasi</p>
                </header>

                <div class="divide-y divide-gray-100">

                    <div v-for="attribute in group.attributes" :key="attribute.id"
                        class="grid grid-cols-1 gap-1 px-4 py-2 md:grid-cols-2 md:items-center">

                        <!-- Attribute Information -->
                        <div>
                            <label :for="`attribute-${attribute.id}`" class="text-sm font-medium text-gray-800">
                                {{ inputLabel(attribute) }}
                                <span v-if="attribute.is_required" class="text-red-500">
                                    *
                                </span>
                            </label>

                            <p v-if="attribute.description" class="mt-0 text-xs text-gray-500">
                                {{ attribute.description }}
                            </p>
                        </div>

                        <!-- Attribute Input -->
                        <div>
                            <!-- Boolean -->

                            <select v-if="attribute.type === 'boolean'" :id="`attribute-${attribute.id}`" :value="getValue(attribute) === true
                                ? 'true'
                                : getValue(attribute) === false
                                    ? 'false'
                                    : ''
                                " :required="attribute.is_required"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm" @change="setValue(attribute, $event.target.value === ''
                                    ? ''
                                    : $event.target.value === 'true')">
                                <option value="">Pilih jawaban</option>
                                <option value="true">Ya</option>
                                <option value="false">Tidak</option>
                            </select>


                            <!-- Select -->
                            <select v-else-if="attribute.type === 'select'" :id="`attribute-${attribute.id}`"
                                :value="getValue(attribute)" :required="attribute.is_required"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm"
                                @change="setValue(attribute, $event.target.value)">
                                <option value="">Pilih nilai</option>
                                <option v-for="(option, index) in attribute.options || []" :key="index"
                                    :value="optionValue(option)">
                                    {{ optionLabel(option) }}
                                </option>
                            </select>

                            <!-- Multiselect -->
                            <select v-else-if="attribute.type === 'multiselect'" :id="`attribute-${attribute.id}`"
                                multiple :value="getValue(attribute)" :required="attribute.is_required"
                                class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm"
                                @change="setValue(attribute, Array.from($event.target.selectedOptions).map(option => option.value))">
                                <option v-for="(option, index) in attribute.options || []" :key="index"
                                    :value="optionValue(option)">
                                    {{ optionLabel(option) }}
                                </option>
                            </select>

                            <!-- Textarea -->
                            <textarea v-else-if="attribute.type === 'textarea'" :id="`attribute-${attribute.id}`"
                                :value="getValue(attribute)" :required="attribute.is_required"
                                :placeholder="`Masukkan ${inputLabel(attribute).toLowerCase()}`" rows="3"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none"
                                @input="setValue(attribute, $event.target.value)">
                            </textarea>

                            <!-- Other Input Types -->
                            <div v-else
                                class="flex items-center rounded-lg border border-gray-300 focus-within:border-blue-500">
                                <input :id="`attribute-${attribute.id}`" :type="['number', 'decimal', 'date', 'url'].includes(attribute.type)
                                    ? (attribute.type === 'decimal' ? 'number' : attribute.type)
                                    : 'text'" :value="getValue(attribute)" :required="attribute.is_required"
                                    :min="attribute.validation_rules?.min" :max="attribute.validation_rules?.max" :step="attribute.type === 'decimal'
                                        ? (attribute.validation_rules?.step ?? 'any')
                                        : attribute.type === 'number'
                                            ? (attribute.validation_rules?.step ?? 1)
                                            : undefined"
                                    :placeholder="`Masukkan ${inputLabel(attribute).toLowerCase()}`"
                                    class="min-w-0 flex-1 rounded-lg px-3 py-2.5 text-sm outline-none"
                                    @input="setValue(attribute, $event.target.value)" />

                                <span v-if="attribute.unit" class="px-3 text-sm text-gray-500">
                                    {{ attribute.unit }}
                                </span>
                            </div>

                            <!-- Validation Error -->
                            <p v-if="errorFor(attribute)" class="text-xs text-red-600">
                                {{ errorFor(attribute) }}
                            </p>
                            <!-- <p v-if="getError(attribute)" class="mt-0 text-xs text-red-600">{{ getError(attribute) }}
                            </p>
                            <p v-if="errorFor(attribute)" class="mt-1 text-xs text-red-600">{{ errorFor(attribute) }}
                            </p> -->
                        </div>
                    </div>
                </div>

            </section>

            <!-- No Search Results -->
            <div v-if="!filteredGroups.length"
                class="rounded-lg border border-dashed p-8 text-center text-sm text-gray-500">
                Tidak ditemukan atribut yang sesuai.
            </div>

        </template>

        <div v-if="form.hasErrors && form.errors.attributes" class="rounded-lg bg-red-50 p-3 text-sm text-red-700">
            {{ form.errors.attributes }}
        </div>

        <div class="flex flex-col-reverse gap-3 border-t pt-5 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-500">
                <span v-if="missingRequiredCount" class="text-amber-600">{{ missingRequiredCount }} atribut wajib belum
                    diisi.</span>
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
