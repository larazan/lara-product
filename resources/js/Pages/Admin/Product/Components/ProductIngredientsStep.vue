<script setup>
import { computed, ref, watch } from 'vue'
import { router, useForm } from '@inertiajs/vue3'

const emit = defineEmits(['saved'])

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    ingredients: {
        type: Array,
        default: () => [],
    },
    productIngredients: {
        type: Array,
        default: () => [],
    },
})

const editingId = ref(null)

const form = useForm({
    ingredient_id: '',
    is_active_ingredient: false,
    percentage: '',
})

const isEditing = computed(() => editingId.value !== null)

const availableIngredients = computed(() => {
    const usedIds = props.productIngredients
        .filter((item) => item.id !== editingId.value)
        .map((item) => Number(item.ingredient_id))

    return props.ingredients.filter(
        (ingredient) => !usedIds.includes(Number(ingredient.id))
    )
})

const resetForm = () => {
    editingId.value = null
    form.reset()
    form.clearErrors()
    form.is_active_ingredient = false
}

const submit = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            resetForm()
            emit('saved')
        },
    }

    if (isEditing.value) {
        form.put(
            route('admin.products.ingredients.update', {
                product: props.product.id,
                productIngredient: editingId.value,
            }),
            options
        )
    } else {
        form.post(
            route('admin.products.ingredients.store', props.product.id),
            options
        )
    }
}

const editIngredient = (item) => {
    editingId.value = item.id
    form.clearErrors()
    form.ingredient_id = String(item.ingredient_id)
    form.is_active_ingredient = Boolean(item.is_active_ingredient)
    form.percentage = item.percentage ?? ''
}

const deleteIngredient = (item) => {
    if (!confirm(`Hapus ${item.ingredient?.name ?? 'ingredient'} dari produk ini?`)) {
        return
    }

    router.delete(
        route('admin.products.ingredients.destroy', {
            product: props.product.id,
            productIngredient: item.id,
        }),
        {
            preserveScroll: true,
            onSuccess: () => {
                if (editingId.value === item.id) resetForm()
                emit('saved')
            },
        }
    )
}

const ingredientName = (item) => {
    return item.ingredient?.name ?? item.ingredient_name ?? 'Ingredient tidak ditemukan'
}

watch(
    () => props.productIngredients,
    (items) => {
        if (editingId.value && !items.some((item) => item.id === editingId.value)) {
            resetForm()
        }
    }
)
</script>

<template>
    <div class="space-y-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Product Ingredients</h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola bahan atau komposisi yang terkandung dalam produk.
            </p>
        </div>

        <!-- Form tambah / edit -->
        <form
            @submit.prevent="submit"
            class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5"
        >
            <div class="mb-4 flex items-center justify-between gap-3">
                <h3 class="font-medium text-gray-900">
                    {{ isEditing ? 'Edit Ingredient' : 'Tambah Ingredient' }}
                </h3>

                <button
                    v-if="isEditing"
                    type="button"
                    @click="resetForm"
                    class="text-sm text-gray-500 hover:text-gray-800"
                >
                    Batal edit
                </button>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Ingredient <span class="text-red-500">*</span>
                    </label>

                    <select
                        v-model="form.ingredient_id"
                        :disabled="isEditing"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:bg-gray-100"
                    >
                        <option value="">Pilih ingredient</option>
                        <option
                            v-for="ingredient in availableIngredients"
                            :key="ingredient.id"
                            :value="String(ingredient.id)"
                        >
                            {{ ingredient.name }}
                            <template v-if="ingredient.inci_name">
                                — {{ ingredient.inci_name }}
                            </template>
                        </option>
                    </select>

                    <p v-if="form.errors.ingredient_id" class="mt-1 text-sm text-red-600">
                        {{ form.errors.ingredient_id }}
                    </p>
                    <p
                        v-if="!isEditing && availableIngredients.length === 0"
                        class="mt-1 text-xs text-gray-500"
                    >
                        Semua ingredient yang tersedia sudah ditambahkan ke produk ini.
                    </p>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Persentase (%)
                    </label>
                    <input
                        v-model="form.percentage"
                        type="number"
                        min="0"
                        max="100"
                        step="0.01"
                        placeholder="Contoh: 2.50"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <p v-if="form.errors.percentage" class="mt-1 text-sm text-red-600">
                        {{ form.errors.percentage }}
                    </p>
                </div>

                <div class="flex items-center">
                    <label class="inline-flex cursor-pointer items-center gap-2">
                        <input
                            v-model="form.is_active_ingredient"
                            type="checkbox"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        />
                        <span class="text-sm font-medium text-gray-700">
                            Active ingredient
                        </span>
                    </label>
                </div>
            </div>

            <p v-if="form.errors.is_active_ingredient" class="mt-2 text-sm text-red-600">
                {{ form.errors.is_active_ingredient }}
            </p>

            <div class="mt-5 flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing || (!isEditing && availableIngredients.length === 0)"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{ form.processing ? 'Menyimpan...' : (isEditing ? 'Simpan Perubahan' : 'Tambah Ingredient') }}
                </button>
            </div>
        </form>

        <!-- Daftar ingredient produk -->
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-4 py-3 sm:px-5">
                <h3 class="font-medium text-gray-900">
                    Daftar Ingredient
                    <span class="ml-1 text-sm font-normal text-gray-500">
                        ({{ productIngredients.length }})
                    </span>
                </h3>
            </div>

            <div v-if="productIngredients.length" class="divide-y divide-gray-100">
                <div
                    v-for="item in productIngredients"
                    :key="item.id"
                    class="flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5"
                >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-medium text-gray-900">
                                {{ ingredientName(item) }}
                            </p>

                            <span
                                v-if="item.is_active_ingredient"
                                class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700"
                            >
                                Active ingredient
                            </span>
                        </div>

                        <p
                            v-if="item.ingredient?.inci_name"
                            class="mt-0.5 text-sm text-gray-500"
                        >
                            INCI: {{ item.ingredient.inci_name }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            Persentase:
                            <span class="font-medium text-gray-700">
                                {{ item.percentage !== null && item.percentage !== undefined
                                    ? `${item.percentage}%`
                                    : 'Tidak ditentukan' }}
                            </span>
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-3">
                        <button
                            type="button"
                            @click="editIngredient(item)"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
                        >
                            Edit
                        </button>
                        <button
                            type="button"
                            @click="deleteIngredient(item)"
                            class="text-sm font-medium text-red-600 hover:text-red-800"
                        >
                            Hapus
                        </button>
                    </div>
                </div>
            </div>

            <div v-else class="px-4 py-10 text-center sm:px-5">
                <p class="text-sm font-medium text-gray-700">Belum ada ingredient.</p>
                <p class="mt-1 text-sm text-gray-500">
                    Tambahkan ingredient menggunakan formulir di atas.
                </p>
            </div>
        </div>
    </div>
</template>
