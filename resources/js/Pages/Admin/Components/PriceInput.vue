<script setup>
import { computed, ref, watch } from 'vue';

const props = defineProps({
    modelValue: {
        type: [Number, String, null],
        default: null,
    },
    currency: {
        type: String,
        default: 'Rp',
    },
    locale: {
        type: String,
        default: 'id-ID',
    },
    allowDecimals: {
        type: Boolean,
        default: false,
    },
    maxDecimals: {
        type: Number,
        default: 2,
    },
    min: {
        type: Number,
        default: 0,
    },
    max: {
        type: Number,
        default: null,
    },
    placeholder: {
        type: String,
        default: '0',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    readonly: {
        type: Boolean,
        default: false,
    },
    error: {
        type: String,
        default: '',
    },
    id: {
        type: String,
        default: null,
    },
});

const emit = defineEmits(['update:modelValue', 'blur', 'focus']);

const inputRef = ref(null);
const displayValue = ref('');
const isFocused = ref(false);

const decimalSep = computed(() => (props.locale.startsWith('id') || props.locale.startsWith('de') ? ',' : '.'));
const thousandsSep = computed(() => (decimalSep.value === ',' ? '.' : ','));

function formatNumber(rawValue) {
    if (rawValue === null || rawValue === undefined || rawValue === '') {
        return '';
    }

    const str = String(rawValue).replace(',', '.');
    const numeric = Number(str);
    if (Number.isNaN(numeric)) {
        return '';
    }

    const parts = str.split('.');
    const intPart = parts[0].replace(/\D/g, '') || '0';
    const formattedInt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSep.value);

    if (!props.allowDecimals || parts.length === 1) {
        return formattedInt;
    }

    const decPart = parts[1].replace(/\D/g, '').slice(0, props.maxDecimals);
    return `${formattedInt}${decimalSep.value}${decPart}`;
}

function parseToNumeric(formatted) {
    if (!formatted) {
        return null;
    }

    let clean = formatted.replace(new RegExp(`\\${thousandsSep.value}`, 'g'), '');
    if (decimalSep.value !== '.') {
        clean = clean.replace(new RegExp(`\\${decimalSep.value}`, 'g'), '.');
    }

    clean = clean.replace(/[^0-9.]/g, '');
    if (!clean || clean === '.') {
        return null;
    }

    let num = props.allowDecimals ? Number(clean) : parseInt(clean, 10);
    if (Number.isNaN(num)) {
        return null;
    }

    if (props.min !== null && num < props.min) {
        num = props.min;
    }
    if (props.max !== null && num > props.max) {
        num = props.max;
    }

    return num;
}

function syncFromModel(val) {
    if (val === null || val === undefined || val === '') {
        displayValue.value = '';
        return;
    }
    displayValue.value = formatNumber(val);
}

watch(
    () => props.modelValue,
    (newVal) => {
        if (!isFocused.value) {
            syncFromModel(newVal);
        }
    },
    { immediate: true }
);

function handleInput(event) {
    let raw = event.target.value;

    // Izinkan hanya angka dan pemisah desimal jika diaktifkan
    if (props.allowDecimals) {
        const allowedRegex = new RegExp(`[^0-9${decimalSep.value === ',' ? ',.' : '.'}]`, 'g');
        raw = raw.replace(allowedRegex, '');
        if (decimalSep.value === ',') {
            raw = raw.replace(/\./g, ',');
        }
        const firstSepIndex = raw.indexOf(decimalSep.value);
        if (firstSepIndex !== -1) {
            const before = raw.slice(0, firstSepIndex + 1);
            const after = raw
                .slice(firstSepIndex + 1)
                .replace(new RegExp(`\\${decimalSep.value}`, 'g'), '')
                .slice(0, props.maxDecimals);
            raw = before + after;
        }
    } else {
        raw = raw.replace(/\D/g, '');
    }

    if (raw === '') {
        displayValue.value = '';
        emit('update:modelValue', null);
        return;
    }

    if (props.allowDecimals) {
        const [intPart, decPart] = raw.split(decimalSep.value);
        const formattedInt = (intPart || '0').replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSep.value);
        displayValue.value =
            decPart !== undefined ? `${formattedInt}${decimalSep.value}${decPart}` : formattedInt;
    } else {
        displayValue.value = raw.replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSep.value);
    }

    const numeric = parseToNumeric(displayValue.value);
    emit('update:modelValue', numeric);
}

function handleFocus(event) {
    isFocused.value = true;
    emit('focus', event);
}

function handleBlur(event) {
    isFocused.value = false;
    const numeric = parseToNumeric(displayValue.value);
    emit('update:modelValue', numeric);
    syncFromModel(numeric);
    emit('blur', event);
}

defineExpose({
    focus: () => inputRef.value?.focus(),
});
</script>

<template>
    <div class="w-full">
        <div class="flex items-center overflow-hidden rounded-lg border bg-white transition focus-within:ring-2" :class="[
            error
                ? 'border-red-500 focus-within:border-red-500 focus-within:ring-red-500/20'
                : 'border-slate-300 focus-within:border-slate-900 focus-within:ring-slate-900/15',
            disabled ? 'cursor-not-allowed bg-slate-100 opacity-70' : '',
        ]">
            <span v-if="currency"
                class="select-none border-r border-slate-200 bg-slate-50 px-3 py-2 text-sm font-medium text-slate-600">
                {{ currency }}
            </span>

            <input :id="id" ref="inputRef" type="text" inputmode="numeric" autocomplete="off" :value="displayValue"
                :placeholder="placeholder" :disabled="disabled" :readonly="readonly"
                class="w-full bg-transparent px-3 py-2 text-right font-mono text-sm text-slate-900 tabular-nums placeholder:text-slate-400 focus:outline-none"
                @input="handleInput" @focus="handleFocus" @blur="handleBlur" />
        </div>

        <p v-if="error" class="mt-1 text-xs text-red-600">
            {{ error }}
        </p>
    </div>
</template>

<!-- <PriceInput
    v-model="form.price"
    currency="Rp"
    :error="form.errors.price"
    placeholder="22.999.000"
/> -->