<script setup>
import { ref, watch } from 'vue'
import { VueDatePicker } from '@vuepic/vue-datepicker'
import '@vuepic/vue-datepicker/dist/main.css'

const props = defineProps({
    // Menyimpan indeks bulan (0 = Januari ... 11 = Desember) atau null
    modelValue: {
        type: [Number, String, Object, Date, null],
        default: null,
    },
    placeholder: {
        type: String,
        default: 'Pilih bulan',
    },
    year: {
        type: Number,
        default: () => new Date().getFullYear(),
    },
})

const emit = defineEmits(['update:modelValue'])

function normalizeMonth(value) {
    if (value === null || value === undefined || value === '') {
        return null
    }

    if (typeof value === 'object') {
        if (value instanceof Date && !Number.isNaN(value.getTime())) {
            return value.getMonth()
        }
        if (typeof value.month === 'number') {
            return value.month
        }
    }

    const parsed = Number(value)
    if (Number.isNaN(parsed) || parsed < 0 || parsed > 11) {
        return null
    }

    return parsed
}

function toPickerModel(monthIndex) {
    if (monthIndex === null || monthIndex === undefined) {
        return null
    }
    return {
        month: monthIndex,
        year: props.year,
    }
}

const selectedMonthIndex = ref(normalizeMonth(props.modelValue))
const pickerValue = ref(toPickerModel(selectedMonthIndex.value))

watch(
    () => props.modelValue,
    (value) => {
        const normalized = normalizeMonth(value)
        selectedMonthIndex.value = normalized
        pickerValue.value = toPickerModel(normalized)
    }
)

watch(
    () => props.year,
    (newYear) => {
        if (selectedMonthIndex.value !== null) {
            pickerValue.value = {
                month: selectedMonthIndex.value,
                year: newYear,
            }
        }
    }
)

function handleUpdate(value) {
    const normalized = normalizeMonth(value)
    selectedMonthIndex.value = normalized
    pickerValue.value = toPickerModel(normalized)
    emit('update:modelValue', normalized)
}
</script>

<template>
    <VueDatePicker v-model="pickerValue" month-picker :placeholder="placeholder" :clearable="true"
        :enable-time-picker="false" auto-apply @update:model-value="handleUpdate" />
</template>

<!-- Contoh penggunaan:
<MonthPicker
    v-model="form.month"
    placeholder="Pilih bulan"
/>
-->