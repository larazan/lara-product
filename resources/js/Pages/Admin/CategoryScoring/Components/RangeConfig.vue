<script setup>
import { computed } from 'vue'
const props = defineProps({
    modelValue: { type: Object, default: () => ({}) },
    higherIsBetter: { type: Boolean, default: true },
})
const emit = defineEmits(['update:modelValue'])
const config = computed({
    get: () => props.modelValue || {},
    set: value => emit('update:modelValue', value),
})
const set = (key, value) => emit('update:modelValue', { ...config.value, [key]: value })
</script>

<template>
    <div class="rounded-lg border border-gray-200 bg-white p-3">
        <p class="mb-3 text-sm font-semibold text-gray-800">Range configuration</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Minimum value</label>
                <input type="number" step="any" :value="config.min ?? 0"
                    @input="set('min', Number($event.target.value))"
                    class="w-full rounded-lg border-gray-300 text-sm" />
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Maximum value</label>
                <input type="number" step="any" :value="config.max ?? 100"
                    @input="set('max', Number($event.target.value))"
                    class="w-full rounded-lg border-gray-300 text-sm" />
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-gray-600">Unit (optional)</label>
                <input type="text" :value="config.unit ?? ''"
                    @input="set('unit', $event.target.value)"
                    placeholder="e.g. nits, mAh"
                    class="w-full rounded-lg border-gray-300 text-sm" />
            </div>
        </div>
        <p class="mt-2 text-xs text-gray-500">
            {{ higherIsBetter ? 'Nilai mendekati maksimum mendapat skor lebih tinggi.' : 'Nilai mendekati minimum mendapat skor lebih tinggi.' }}
        </p>
    </div>
</template>
