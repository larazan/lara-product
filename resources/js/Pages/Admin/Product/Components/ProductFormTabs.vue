<script setup>
const props = defineProps({
    steps: {
        type: Array,
        default: () => [],
    },
    currentStep: {
        type: String,
        default: 'basic_info',
    },
    stepProgress: {
        type: Object,
        default: () => ({}),
    },
})

const emit = defineEmits(['change'])

function statusOf(key) {
    return props.stepProgress?.[key] ?? 'pending'
}

function statusText(key) {
    return {
        completed: 'Selesai',
        incomplete: 'Belum lengkap',
        pending: 'Belum diisi',
    }[statusOf(key)]
}

function statusClass(key) {
    return {
        completed: 'bg-green-100 text-green-700',
        incomplete: 'bg-amber-100 text-amber-700',
        pending: 'bg-gray-100 text-gray-500',
    }[statusOf(key)]
}
</script>

<template>
    <div class="flex flex-wrap gap-3">
        <button v-for="(step, index) in steps" :key="step.key" type="button" @click="emit('change', step.key)" class="flex min-w-[180px] flex-1 items-center gap-3 rounded-lg
                border p-3 text-left transition" :class="currentStep === step.key
                    ? 'border-blue-500 bg-blue-50'
                    : 'border-gray-200 hover:bg-gray-50'">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center
                    rounded-full text-sm font-semibold" :class="{
                        'bg-green-100 text-green-700': statusOf(step.key) === 'completed',
                        'bg-amber-100 text-amber-700': statusOf(step.key) === 'incomplete',
                        'bg-gray-100 text-gray-500': statusOf(step.key) === 'pending',
                    }">
                <span v-if="statusOf(step.key) === 'completed'">✓</span>
                <span v-else>{{ index + 1 }}</span>
            </div>

            <div class="min-w-0">
                <p class="text-sm font-medium text-gray-800">
                    {{ step.label }}
                </p>

                <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-xs" :class="statusClass(step.key)">
                    {{ statusText(step.key) }}
                </span>
            </div>
        </button>
    </div>
</template>
