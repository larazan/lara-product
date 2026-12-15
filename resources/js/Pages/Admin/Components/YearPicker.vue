<script setup>
import { ref, watch } from 'vue'
import { VueDatePicker } from '@vuepic/vue-datepicker'
import '@vuepic/vue-datepicker/dist/main.css'

const props = defineProps({
    modelValue: {
        type: [Number, String, null],
        default: null,
    },
    placeholder: {
        type: String,
        default: 'Pilih tahun',
    },
    minYear: {
        type: Number,
        default: 1900,
    },
    maxYear: {
        type: Number,
        default: () => new Date().getFullYear(),
    },
})

const emit = defineEmits(['update:modelValue'])

function normalizeYear(value) {
    if (value === null || value === undefined || value === '') {
        return null
    }
    const parsed = Number(value)
    return Number.isNaN(parsed) ? null : parsed
}

const year = ref(normalizeYear(props.modelValue))

watch(
    () => props.modelValue,
    (value) => {
        year.value = normalizeYear(value)
    }
)

function updateYear(value) {
    const selectedYear = normalizeYear(value)
    year.value = selectedYear
    emit('update:modelValue', selectedYear)
}
</script>

<template>
    <VueDatePicker v-model="year" year-picker :min-year="minYear" :max-year="maxYear" :placeholder="placeholder"
        :clearable="true" :enable-time-picker="false" auto-apply @update:model-value="updateYear" />
</template>

<!-- <YearPicker
        v-model="form.year"
        :min-year="1990"
        :max-year="2030"
    /> -->