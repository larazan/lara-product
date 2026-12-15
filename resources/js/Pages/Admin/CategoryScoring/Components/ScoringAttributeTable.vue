<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import ScoringConfigForm from './ScoringConfigForm.vue'

const props = defineProps({
    rows: { type: Array, default: () => [] },
    sourceAttributes: { type: Array, default: () => [] },
})
const emit = defineEmits(['update:rows'])
const page = usePage()
const locale = computed(() => page.props.locale || 'en')

const translate = (value) => {
    if (!value) return ''
    if (typeof value === 'string') return value
    return value[locale.value] || value.en || value.id || Object.values(value)[0] || ''
}

const sourceById = computed(() => new Map(props.sourceAttributes.map(item => [item.id, item])))
const updateRow = (index, patch) => {
    const next = props.rows.map((row, i) => i === index ? { ...row, ...patch } : row)
    emit('update:rows', next)
}
const groups = computed(() => {
    const result = new Map()
    props.rows.forEach((row, index) => {
        const source = sourceById.value.get(row.id)
        const group = source?.attribute?.group
        const key = group?.id ?? 'ungrouped'
        if (!result.has(key)) {
            result.set(key, { id: key, name: translate(group?.name) || 'Other', items: [] })
        }
        result.get(key).items.push({ row, index, source })
    })
    return [...result.values()]
})
</script>

<template>
    <div class="space-y-6">
        <section v-for="group in groups" :key="group.id" class="overflow-hidden rounded-lg border border-gray-200">
            <div class="border-b border-gray-200 bg-gray-50 px-4 py-3">
                <h3 class="text-sm font-semibold text-gray-800">{{ group.name }}</h3>
            </div>

            <div class="divide-y divide-gray-100">
                <div v-for="item in group.items" :key="item.row.id" class="p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <p class="font-medium text-gray-900">
                                {{ translate(item.source?.attribute?.name) || `Attribute #${item.row.id}` }}
                            </p>
                            <p v-if="item.source?.attribute?.label" class="mt-1 text-sm text-gray-500">
                                {{ translate(item.source.attribute.label) }}
                            </p>
                            <p class="mt-1 text-xs text-gray-400">
                                {{ item.source?.attribute?.slug || '' }}
                                <span v-if="item.source?.attribute?.unit"> · {{ item.source.attribute.unit }}</span>
                            </p>
                        </div>

                        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-gray-700">
                            <input
                                type="checkbox"
                                :checked="item.row.is_scoring"
                                @change="updateRow(item.index, { is_scoring: $event.target.checked })"
                                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            />
                            Include in scoring
                        </label>
                    </div>

                    <div v-if="item.row.is_scoring" class="mt-4 rounded-lg bg-gray-50 p-3 sm:p-4">
                        <ScoringConfigForm
                            :model-value="item.row"
                            @update:model-value="updateRow(item.index, $event)"
                        />
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
