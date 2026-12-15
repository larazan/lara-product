<script setup>
import { computed } from 'vue'
const props = defineProps({
    modelValue: { type: Object, default: () => ({ thresholds: [] }) },
    higherIsBetter: { type: Boolean, default: true },
})
const emit = defineEmits(['update:modelValue'])
const thresholds = computed(() => props.modelValue?.thresholds ?? [])
const update = (items) => emit('update:modelValue', { ...props.modelValue, thresholds: items })
const add = () => update([...thresholds.value, { value: 0, score: 0 }])
const patch = (index, key, value) => update(thresholds.value.map((item, i) =>
    i === index ? { ...item, [key]: Number(value) } : item
))
const remove = (index) => update(thresholds.value.filter((_, i) => i !== index))
</script>

<template>
    <div class="rounded-lg border border-gray-200 bg-white p-3">
        <div class="mb-3 flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-gray-800">Threshold configuration</p>
                <p class="text-xs text-gray-500">
                    Setiap batas menentukan skor minimum yang diperoleh ketika batas tersebut tercapai.
                </p>
            </div>
            <button type="button" @click="add" class="rounded-md border border-indigo-200 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-50">
                Add threshold
            </button>
        </div>

        <div v-if="thresholds.length" class="space-y-2">
            <div v-for="(item, index) in thresholds" :key="index" class="grid grid-cols-12 items-end gap-2">
                <div class="col-span-5 sm:col-span-5">
                    <label class="mb-1 block text-xs text-gray-500">Value {{ index + 1 }}</label>
                    <input type="number" step="any" :value="item.value"
                        @input="patch(index, 'value', $event.target.value)"
                        class="w-full rounded-lg border-gray-300 text-sm" />
                </div>
                <div class="col-span-5 sm:col-span-5">
                    <label class="mb-1 block text-xs text-gray-500">Score (0–100)</label>
                    <input type="number" min="0" max="100" step="0.01" :value="item.score"
                        @input="patch(index, 'score', $event.target.value)"
                        class="w-full rounded-lg border-gray-300 text-sm" />
                </div>
                <div class="col-span-2">
                    <button type="button" @click="remove(index)" class="w-full rounded-lg border border-red-200 px-2 py-2 text-sm text-red-600 hover:bg-red-50" aria-label="Remove threshold">
                        ×
                    </button>
                </div>
            </div>
        </div>
        <p v-else class="rounded-md bg-gray-50 p-3 text-sm text-gray-500">Belum ada threshold. Tambahkan minimal satu baris.</p>
    </div>
</template>
