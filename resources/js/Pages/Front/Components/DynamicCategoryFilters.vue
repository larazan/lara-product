<script setup lang="ts">
import { computed } from 'vue';

export interface AttributeFilterDef {
    id: number;
    name: string;
    label: string;
    group: string;
    unit: string | null;
    is_scoring: boolean;
    type: 'select' | 'range' | 'boolean';
    options: { value: string; count: number }[];
    min: number | null;
    max: number | null;
}

export interface FilterSchema {
    brands: { id: number; name: string; slug: string }[];
    year: { min: number | null; max: number | null };
    labels: { id: number; name: string }[];
    attributes: AttributeFilterDef[];
}

const props = defineProps<{
    schema: FilterSchema;
    modelValue: {
        brands: number[];
        labels: number[];
        year_min: number | null;
        year_max: number | null;
        attrs: Record<string, any>;
    };
}>();

const emit = defineEmits<{
    'update:modelValue': [value: Props['modelValue']];
    reset: [];
}>();

type Props = {
    schema: FilterSchema;
    modelValue: {
        brands: number[];
        labels: number[];
        year_min: number | null;
        year_max: number | null;
        attrs: Record<string, any>;
    };
};

const groupedAttributes = computed(() => {
    const map = new Map<string, AttributeFilterDef[]>();
    for (const attr of props.schema.attributes) {
        const list = map.get(attr.group) ?? [];
        list.push(attr);
        map.set(attr.group, list);
    }
    return Array.from(map.entries());
});

function toggleId(list: number[], id: number): number[] {
    return list.includes(id) ? list.filter((x) => x !== id) : [...list, id];
}

function updateBrands(id: number) {
    emit('update:modelValue', {
        ...props.modelValue,
        brands: toggleId(props.modelValue.brands, id),
    });
}

function updateLabels(id: number) {
    emit('update:modelValue', {
        ...props.modelValue,
        labels: toggleId(props.modelValue.labels, id),
    });
}

function setAttrRange(name: string, bound: 'min' | 'max', raw: string) {
    const current = { ...(props.modelValue.attrs[name] ?? {}) };
    current[bound] = raw === '' ? null : Number(raw);
    emit('update:modelValue', {
        ...props.modelValue,
        attrs: { ...props.modelValue.attrs, [name]: current },
    });
}

function toggleAttrSelect(name: string, value: string) {
    const current: string[] = Array.isArray(props.modelValue.attrs[name])
        ? [...props.modelValue.attrs[name]]
        : [];
    const next = current.includes(value) ? current.filter((v) => v !== value) : [...current, value];
    emit('update:modelValue', {
        ...props.modelValue,
        attrs: { ...props.modelValue.attrs, [name]: next },
    });
}

function toggleAttrBoolean(name: string) {
    const current = Boolean(props.modelValue.attrs[name]);
    emit('update:modelValue', {
        ...props.modelValue,
        attrs: { ...props.modelValue.attrs, [name]: current ? null : '1' },
    });
}
</script>

<template>
    <aside class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Filters</h2>
            <button type="button" class="text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                @click="$emit('reset')">
                Reset all
            </button>
        </div>

        <!-- Brand (dinamis per kategori) -->
        <div v-if="schema.brands.length" class="border-t border-slate-100 pt-4 dark:border-slate-800">
            <h3 class="text-sm font-semibold">Brand</h3>
            <div class="mt-2.5 max-h-48 space-y-1.5 overflow-y-auto pr-1">
                <label v-for="brand in schema.brands" :key="brand.id"
                    class="flex cursor-pointer items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                    <input type="checkbox" :checked="modelValue.brands.includes(brand.id)"
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600" @change="updateBrands(brand.id)" />
                    <span>{{ brand.name }}</span>
                </label>
            </div>
        </div>

        <!-- Release Year -->
        <div v-if="schema.year.min || schema.year.max" class="border-t border-slate-100 pt-4 dark:border-slate-800">
            <h3 class="text-sm font-semibold">Release Year</h3>
            <div class="mt-2.5 grid grid-cols-2 gap-2">
                <input type="number" :placeholder="String(schema.year.min ?? 'Min')" :value="modelValue.year_min ?? ''"
                    class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm dark:border-slate-700 dark:bg-slate-800"
                    @change="emit('update:modelValue', { ...modelValue, year_min: ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : null })" />
                <input type="number" :placeholder="String(schema.year.max ?? 'Max')" :value="modelValue.year_max ?? ''"
                    class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm dark:border-slate-700 dark:bg-slate-800"
                    @change="emit('update:modelValue', { ...modelValue, year_max: ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : null })" />
            </div>
        </div>

        <!-- Labels (pivot category_labels) -->
        <div v-if="schema.labels.length" class="border-t border-slate-100 pt-4 dark:border-slate-800">
            <h3 class="text-sm font-semibold">Features & Labels</h3>
            <div class="mt-2.5 flex flex-wrap gap-1.5">
                <button v-for="label in schema.labels" :key="label.id" type="button"
                    class="rounded-full border px-2.5 py-1 text-xs font-medium transition"
                    :class="modelValue.labels.includes(label.id)
                        ? 'border-indigo-600 bg-indigo-600 text-white'
                        : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-indigo-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300'" @click="updateLabels(label.id)">
                    {{ label.name }}
                </button>
            </div>
        </div>

        <!-- Atribut dinamis per group (Display, Battery, Camera, dll.) -->
        <div v-for="[groupName, attrs] in groupedAttributes" :key="groupName"
            class="border-t border-slate-100 pt-4 dark:border-slate-800">
            <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">
                {{ groupName }}
            </h3>

            <div class="mt-3 space-y-4">
                <div v-for="attr in attrs" :key="attr.id">
                    <div class="flex items-center justify-between text-sm font-medium">
                        <span>{{ attr.label }}</span>
                        <span v-if="attr.unit" class="text-xs text-slate-400">{{ attr.unit }}</span>
                    </div>

                    <!-- Range -->
                    <div v-if="attr.type === 'range'" class="mt-1.5 grid grid-cols-2 gap-2">
                        <input type="number" step="any" :placeholder="attr.min !== null ? `Min ${attr.min}` : 'Min'"
                            :value="modelValue.attrs[attr.name]?.min ?? ''"
                            class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800"
                            @change="setAttrRange(attr.name, 'min', ($event.target as HTMLInputElement).value)" />
                        <input type="number" step="any" :placeholder="attr.max !== null ? `Max ${attr.max}` : 'Max'"
                            :value="modelValue.attrs[attr.name]?.max ?? ''"
                            class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800"
                            @change="setAttrRange(attr.name, 'max', ($event.target as HTMLInputElement).value)" />
                    </div>

                    <!-- Boolean -->
                    <label v-else-if="attr.type === 'boolean'"
                        class="mt-1.5 flex cursor-pointer items-center gap-2 text-xs">
                        <input type="checkbox" :checked="Boolean(modelValue.attrs[attr.name])"
                            class="h-4 w-4 rounded border-slate-300 text-indigo-600"
                            @change="toggleAttrBoolean(attr.name)" />
                        <span>Supported / Yes</span>
                    </label>

                    <!-- Select / Multi -->
                    <div v-else class="mt-1.5 space-y-1">
                        <label v-for="opt in attr.options" :key="opt.value"
                            class="flex cursor-pointer items-center justify-between text-xs text-slate-700 dark:text-slate-300">
                            <span class="flex items-center gap-2">
                                <input type="checkbox"
                                    :checked="(modelValue.attrs[attr.name] ?? []).includes(opt.value)"
                                    class="h-3.5 w-3.5 rounded border-slate-300 text-indigo-600"
                                    @change="toggleAttrSelect(attr.name, opt.value)" />
                                <span>{{ opt.value }}</span>
                            </span>
                            <span class="text-slate-400">{{ opt.count }}</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</template>