<script setup>
import { Head, useForm } from '@inertiajs/vue3'

import AdminLayout from '@/Layouts/AdminLayout.vue'
import BasicInfoStep from './Components/BasicInfoStep.vue'

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
    parentOption: {
        type: Array,
        default: () => [],
    },
    brands: {
        type: Array,
        default: () => [],
    },
    companies: {
        type: Array,
        default: () => [],
    },
    countries: {
        type: Array,
        default: () => [],
    },
    locales: {
        type: Array,
        default: () => ['en', 'id'],
    },
})

const form = useForm({
    name: '',
    slug: '',
    category_id: null,
    brand_id: null,
    company_id: null,
    country_id: null,
    description: '',
    year: null,
    model_number: null,
    meta_title: '',
    meta_description: '',
    metadata: '',
    is_featured: null,
    is_active: null,
})

function createDraft() {
    form.post(route('admin.products.store'), {
        preserveScroll: true,
    })
}
</script>

<template>

    <Head title="Tambah Produk" />

    <AdminLayout>
        <div class="mx-auto max-w-screen-2xl space-y-6 p-4 md:p-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Tambah Produk
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Buat draft produk terlebih dahulu. Setelah itu,
                    Anda dapat mengisi setiap bagian dan menyimpannya
                    secara terpisah.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 md:p-6">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Informasi Dasar
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Isi nama dan kategori produk untuk membuat draft.
                    </p>
                </div>


                <BasicInfoStep :form="form" :categories="categories" :parent-option="parentOption" :brands="brands"
                    :companies="companies" :countries="countries" :locales="locales" />


            </div>
        </div>
    </AdminLayout>
</template>
