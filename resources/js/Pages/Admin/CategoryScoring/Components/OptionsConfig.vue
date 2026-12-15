<script setup>
import { computed } from 'vue'
const props = defineProps({
    modelValue: { type: Object, default: () => ({ options: [] }) },
})
const emit = defineEmits(['update:modelValue'])
const options = computed(() => props.modelValue?.options ?? [])
const update = (items) => emit('update:modelValue', { ...props.modelValue, options: items })
const add = () => update([...options.value, { value: '', score: 0 }])
const patch = (index, key, value) => update(options.value.map((item, i) =>
    i === index ? { ...item, [key]: key === 'score' ? Number(value) : value } : item
))
const remove = (index) => update(options.value.filter((_, i) => i !== index))
</script>

<template>
    <div class="rounded-lg border border-gray-200 bg-white p-3">
        <div class="mb-3 flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-gray-800">Options configuration</p>
                <p class="text-xs text-gray-500">Cocok untuk atribut select seperti material, jenis, atau fitur.</p>
            </div>
            <button type="button" @click="add" class="rounded-md border border-indigo-200 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-50">
                Add option
            </button>
        </div>

        <div v-if="options.length" class="space-y-2">
            <div v-for="(item, index) in options" :key="index" class="grid grid-cols-12 items-end gap-2">
                <div class="col-span-6">
                    <label class="mb-1 block text-xs text-gray-500">Stored value</label>
                    <input type="text" :value="item.value"
                        @input="patch(index, 'value', $event.target.value)"
                        placeholder="e.g. titanium"
                        class="w-full rounded-lg border-gray-300 text-sm" />
                </div>
                <div class="col-span-4">
                    <label class="mb-1 block text-xs text-gray-500">Score</label>
                    <input type="number" min="0" max="100" step="0.01" :value="item.score"
                        @input="patch(index, 'score', $event.target.value)"
                        class="w-full rounded-lg border-gray-300 text-sm" />
                </div>
                <div class="col-span-2">
                    <button type="button" @click="remove(index)" class="w-full rounded-lg border border-red-200 px-2 py-2 text-sm text-red-600 hover:bg-red-50" aria-label="Remove option">
                        ×
                    </button>
                </div>
            </div>
        </div>
        <p v-else class="rounded-md bg-gray-50 p-3 text-sm text-gray-500">Belum ada pilihan penilaian.</p>
    </div>
</template>
