<script setup>
import { computed } from 'vue'
import RangeConfig from './RangeConfig.vue'
import ThresholdConfig from './ThresholdConfig.vue'
import OptionsConfig from './OptionsConfig.vue'
import ManualConfig from './ManualConfig.vue'

const props = defineProps({
    modelValue: { type: Object, required: true },
})
const emit = defineEmits(['update:modelValue'])

const methods = [
    { value: 'range', label: 'Range' },
    { value: 'threshold', label: 'Threshold' },
    { value: 'options', label: 'Options' },
    { value: 'manual', label: 'Manual' },
    { value: 'boolean', label: 'Boolean' },
    { value: 'benchmark', label: 'Benchmark (custom config)' },
]

const config = computed({
    get: () => props.modelValue.scoring_config ?? {},
    set: value => emit('update:modelValue', { ...props.modelValue, scoring_config: value }),
})

const update = (key, value) => emit('update:modelValue', { ...props.modelValue, [key]: value })
const configComponent = computed(() => ({
    range: RangeConfig,
    threshold: ThresholdConfig,
    options: OptionsConfig,
    manual: ManualConfig,
}[props.modelValue.scoring_method] || ManualConfig))
</script>

<template>
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-2">
            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-500">Weight</label>
            <input
                type="number" min="0.01" max="100" step="0.01"
                :value="modelValue.weight"
                @input="update('weight', Number($event.target.value))"
                class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            />
        </div>

        <div class="lg:col-span-3">
            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-gray-500">Scoring method</label>
            <select
                :value="modelValue.scoring_method"
                @change="update('scoring_method', $event.target.value)"
                class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option v-for="method in methods" :key="method.value" :value="method.value">
                    {{ method.label }}
                </option>
            </select>
        </div>

        <div class="flex items-end lg:col-span-3">
            <label class="inline-flex items-center gap-2 pb-2 text-sm text-gray-700">
                <input
                    type="checkbox"
                    :checked="modelValue.higher_is_better"
                    @change="update('higher_is_better', $event.target.checked)"
                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                />
                Higher value is better
            </label>
        </div>

        <div class="lg:col-span-12">
            <component
                :is="configComponent"
                v-model="config"
                :higher-is-better="modelValue.higher_is_better"
            />
            <p v-if="modelValue.scoring_method === 'benchmark'" class="mt-2 text-xs text-amber-700">
                Metode benchmark memerlukan evaluator khusus di backend. Konfigurasi ini belum dihitung oleh service range/threshold/options.
            </p>
        </div>
    </div>
</template>
