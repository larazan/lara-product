<script setup>
import { computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const props = defineProps({
    rate: Object,
    placements: Array,
    categories: Array,
})

const isEdit = computed(() => !!props.rate)

const formatDate = (value) => {
    if (!value) return ''

    const date = new Date(value)

    const localDate = new Date(
        date.getTime() - date.getTimezoneOffset() * 60000
    )

    return localDate.toISOString().slice(0, 16)
}

const form = useForm({
    placement_id: props.rate?.placement_id ?? '',
    category_id: props.rate?.category_id ?? '',
    tokens_per_1000_impressions:
        props.rate?.tokens_per_1000_impressions ?? 1,
    starts_at: formatDate(props.rate?.starts_at),
    ends_at: formatDate(props.rate?.ends_at),
    is_active: props.rate?.is_active ?? true,
})

const submit = () => {
    if (isEdit.value) {
        form.put(route('admin.ad-placement-rates.update', props.rate.id))
    } else {
        form.post(route('admin.ad-placement-rates.store'))
    }
}
</script>

<template>

    <Head :title="isEdit ? 'Edit Ad Placement Rate' : 'Create Ad Placement Rate'" />

    <AdminLayout>
        <div class="max-w-3xl mx-auto space-y-6">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">
                    {{ isEdit ? 'Edit Tarif Iklan' : 'Tambah Tarif Iklan' }}
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Atur biaya token untuk setiap 1.000 impresi iklan.
                </p>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">

                <!-- Placement -->
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Ad Placement <span class="text-red-500">*</span>
                    </label>

                    <select v-model="form.placement_id" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Pilih placement</option>

                        <option v-for="placement in placements" :key="placement.id" :value="placement.id">
                            {{ placement.name }} ({{ placement.code }})
                        </option>
                    </select>

                    <p v-if="form.errors.placement_id" class="text-sm text-red-500 mt-1">
                        {{ form.errors.placement_id }}
                    </p>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Kategori Produk
                    </label>

                    <select v-model="form.category_id" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">
                            Semua kategori (Global Rate)
                        </option>

                        <option v-for="category in categories" :key="category.id" :value="category.id">
                            {{ category.name?.en ?? category.slug }}
                        </option>
                    </select>

                    <p class="text-xs text-gray-500 mt-1">
                        Kosongkan jika tarif berlaku untuk semua kategori.
                    </p>

                    <p v-if="form.errors.category_id" class="text-sm text-red-500 mt-1">
                        {{ form.errors.category_id }}
                    </p>
                </div>

                <!-- Rate -->
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Token per 1.000 Impresi
                        <span class="text-red-500">*</span>
                    </label>

                    <input v-model="form.tokens_per_1000_impressions" type="number" min="0.0001" step="0.0001"
                        class="w-full rounded-lg border-gray-300 text-sm" placeholder="Contoh: 2" />

                    <p class="text-xs text-gray-500 mt-1">
                        Contoh: 2 berarti 2 token untuk setiap 1.000 impresi valid.
                    </p>

                    <p v-if="form.errors.tokens_per_1000_impressions" class="text-sm text-red-500 mt-1">
                        {{ form.errors.tokens_per_1000_impressions }}
                    </p>
                </div>

                <!-- Period -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Mulai Berlaku
                        </label>

                        <input v-model="form.starts_at" type="datetime-local"
                            class="w-full rounded-lg border-gray-300 text-sm" />

                        <p v-if="form.errors.starts_at" class="text-sm text-red-500 mt-1">
                            {{ form.errors.starts_at }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Berakhir
                        </label>

                        <input v-model="form.ends_at" type="datetime-local"
                            class="w-full rounded-lg border-gray-300 text-sm" />

                        <p v-if="form.errors.ends_at" class="text-sm text-red-500 mt-1">
                            {{ form.errors.ends_at }}
                        </p>
                    </div>
                </div>

                <p class="text-xs text-gray-500">
                    Kosongkan tanggal mulai atau berakhir jika tidak ada batas waktu.
                </p>

                <!-- Status -->
                <div class="flex items-center gap-3">
                    <input id="is_active" v-model="form.is_active" type="checkbox"
                        class="rounded border-gray-300 text-indigo-600" />

                    <label for="is_active" class="text-sm font-medium">
                        Aktifkan tarif
                    </label>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <Link :href="route('admin.ad-placement-rates.index')" class="px-4 py-2 rounded-lg border text-sm">
                        Batal
                    </Link>

                    <button type="submit" :disabled="form.processing"
                        class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700 disabled:opacity-50">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
