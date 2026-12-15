<script setup>
import { computed } from 'vue'
const props = defineProps({
    modelValue: { type: Object, default: () => ({ min: 0, max: 100 }) },
})
const emit = defineEmits(['update:modelValue'])
const config = computed(() => props.modelValue || {})
const set = (key, value) => emit('update:modelValue', { ...config.value, [key]: Number(value) })
</script>

<template>
    <div class="rounded-lg border border-amber-200 bg-amber-50 p-3">
        <p class="text-sm font-semibold text-amber-900">Manual scoring</p>
        <p class="mt-1 text-xs text-amber-800">
            Skor atribut ditentukan oleh admin pada halaman Product Scoring. Rentang skor yang diizinkan:
        </p>
        <div class="mt-3 grid grid-cols-2 gap-3">
            <div>
                <label class="mb-1 block text-xs font-medium text-amber-900">Minimum score</label>
                <input type="number" min="0" max="100" :value="config.min ?? 0"
                    @input="set('min', $event.target.value)"
                    class="w-full rounded-lg border-amber-300 bg-white text-sm" />
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-amber-900">Maximum score</label>
                <input type="number" min="0" max="100" :value="config.max ?? 100"
                    @input="set('max', $event.target.value)"
                    class="w-full rounded-lg border-amber-300 bg-white text-sm" />
            </div>
        </div>
    </div>
</template>
