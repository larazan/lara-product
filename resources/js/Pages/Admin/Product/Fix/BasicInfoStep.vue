<script setup>
import { computed, ref, watch } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import Modal from '@/Components/Modal.vue'
import SearchDropdownSelect from '../../Components/SearchDropdownSelect.vue'
import ImageUploadMod from '../../Components/ImageUploadMod.vue'
import MyEditor from '../../Components/MyEditor.vue'

const props = defineProps({
    product: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
    parentOption: { type: Array, default: () => [] },
    brands: { type: Array, default: () => [] },
    companies: { type: Array, default: () => [] },
    countries: { type: Array, default: () => [] },
    locales: { type: Array, default: () => ['en', 'id'] },
})

const emit = defineEmits(['saved'])
const page = usePage()

const activeLocales = computed(() =>
    props.locales?.length ? props.locales : ['en', 'id']
)

const localeLabels = {
    en: 'English',
    id: 'Indonesia',
    ar: 'Arabic',
}

const localeTabs = computed(() => activeLocales.value.map(locale => ({
    id: locale,
    label: localeLabels[locale] || locale.toUpperCase(),
})))

const activeTab = ref(page.props.locale || activeLocales.value[0] || 'en')
const currentLocale = computed(() => activeTab.value)

function localizedValues(value) {
    if (value && typeof value === 'object' && !Array.isArray(value)) {
        return Object.fromEntries(activeLocales.value.map(locale => [
            locale,
            value[locale] ?? '',
        ]))
    }

    return Object.fromEntries(activeLocales.value.map((locale, index) => [
        locale,
        index === 0 ? (value ?? '') : '',
    ]))
}

// Form dimiliki komponen ini dan diinisialisasi dari product yang dikirim EditTwo.
const form = useForm({
    name: localizedValues(props.product.name),
    slug: props.product.slug ?? '',
    category_id: props.product.category_id ?? null,
    brand_id: props.product.brand_id ?? null,
    company_id: props.product.company_id ?? null,
    country_id: props.product.country_id ?? null,
    model_number: props.product.model_number ?? '',
    description: props.product.description ?? '',
    year: props.product.year ?? null,
    meta_title: props.product.meta_title ?? '',
    meta_description: props.product.meta_description ?? '',
    metadata: props.product.metadata ?? null,
    is_featured: Boolean(props.product.is_featured),
    is_active: props.product.is_active ?? true,
})

function localizedName(value) {
    if (!value) return ''

    if (typeof value === 'string') {
        try {
            const parsed = JSON.parse(value)
            if (parsed && typeof parsed === 'object') {
                return parsed[currentLocale.value] ?? Object.values(parsed)[0] ?? ''
            }
        } catch {
            return value
        }
        return value
    }

    if (typeof value === 'object') {
        return value[currentLocale.value] ?? Object.values(value)[0] ?? ''
    }

    return String(value)
}

function optionName(item) {
    return localizedName(item?.name)
}

function makeSlug(value) {
    return String(value ?? '')
        .normalize('NFKD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '')
}

const slugManuallyEdited = ref(Boolean(props.product.slug))

watch(
    () => form.name[currentLocale.value],
    name => {
        if (!slugManuallyEdited.value) form.slug = makeSlug(name)
    }
)

function editSlug() {
    slugManuallyEdited.value = true
}

function resetSlug() {
    slugManuallyEdited.value = false
    form.slug = makeSlug(form.name[currentLocale.value])
}

const categoryOptions = computed(() => {
    const result = []
    const walk = (items, prefix = '') => {
        for (const item of items || []) {
            const name = optionName(item)
            result.push({ id: item.id, label: `${prefix}${name}` })
            if (Array.isArray(item.children) && item.children.length) {
                walk(item.children, `${prefix}${name} / `)
            }
        }
    }
    walk(props.categories)
    return result
})

// Create category modal
const showCreateModal = ref(false)
const createEmptyNames = () => Object.fromEntries(
    activeLocales.value.map(locale => [locale, ''])
)

const formCategory = useForm({
    name: createEmptyNames(),
    parent_id: null,
    image: null,
    old_image_url: null,
})

const currentNameError = computed(() =>
    formCategory.errors[`name.${activeTab.value}`] || formCategory.errors.name || ''
)

function resetCategoryForm() {
    formCategory.reset()
    formCategory.clearErrors()
    formCategory.name = createEmptyNames()
    formCategory.parent_id = null
    formCategory.image = null
    formCategory.old_image_url = null
}

function closeModal() {
    showCreateModal.value = false
    activeTab.value = page.props.locale || activeLocales.value[0] || 'en'
}

function openAddModal() {
    resetCategoryForm()
    showCreateModal.value = true
}

function addCategory() {
    formCategory.post('/admin/product/store-category', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: response => {
            const message = response.props.flash?.success
            if (message && window.Swal) {
                window.Swal.fire({ toast: true, icon: 'success', position: 'top-end',
                    showConfirmButton: false, title: message })
            }
            closeModal()
            resetCategoryForm()
        },
    })
}

// Create brand modal
const showCreateBrandModal = ref(false)
const formBrand = useForm({
    company_id: null,
    name: '',
    description: '',
    website: '',
    image: null,
    old_image_url: null,
})

function resetBrandForm() {
    formBrand.reset()
    formBrand.clearErrors()
}

function closeBrandModal() {
    showCreateBrandModal.value = false
}

function openAddBrandModal() {
    resetBrandForm()
    showCreateBrandModal.value = true
}

function addBrand() {
    formBrand.post('/admin/product/store-brand', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: response => {
            const message = response.props.flash?.success
            if (message && window.Swal) {
                window.Swal.fire({ toast: true, icon: 'success', position: 'top-end',
                    showConfirmButton: false, title: message })
            }
            closeBrandModal()
            resetBrandForm()
        },
    })
}

function addProduct() {
    form.post(route('admin.products.basic-info.store', props.product.id), {
        forceFormData: true,
        preserveScroll: true,
        preserveState: true,
        onSuccess: response => {
            const message = response.props.flash?.success
            if (message && window.Swal) {
                window.Swal.fire({ toast: true, icon: 'success', position: 'top-end',
                    showConfirmButton: false, title: message })
            }
            emit('saved')
        },
    })
}
</script>

<template>
    <div class="space-y-6">
        <form @submit.prevent="addProduct">
            <div class="grid grid-cols-6 gap-5">
                <!-- Product name and slug -->
                <section class="col-span-6 space-y-4">
                    <div>
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-3">
                            <label for="product-name" class="block text-sm font-medium text-gray-700">
                                Nama Produk <span class="text-red-500">*</span>
                            </label>
                            <div class="flex gap-1 rounded-lg bg-gray-100 p-1">
                                <button v-for="tab in localeTabs" :key="tab.id" type="button"
                                    @click="activeTab = tab.id"
                                    class="rounded-md px-3 py-1 text-xs font-medium"
                                    :class="activeTab === tab.id ? 'bg-white text-blue-700 shadow-sm' : 'text-gray-600'">
                                    {{ tab.label }}
                                </button>
                            </div>
                        </div>

                        <input id="product-name" v-model="form.name[activeTab]" type="text" required maxlength="255"
                            :placeholder="`Nama produk (${activeTab.toUpperCase()})`"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />

                        <p v-if="form.errors[`name.${activeTab}`] || form.errors.name" class="mt-1 text-sm text-red-600">
                            {{ form.errors[`name.${activeTab}`] || form.errors.name }}
                        </p>
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-3">
                            <label for="product-slug" class="block text-sm font-medium text-gray-700">
                                Slug URL <span class="text-red-500">*</span>
                            </label>
                            <button type="button" class="text-xs font-medium text-blue-600 hover:text-blue-800" @click="resetSlug">
                                Buat otomatis
                            </button>
                        </div>
                        <div class="flex items-center rounded-lg border border-gray-300 focus-within:border-blue-500">
                            <span class="whitespace-nowrap border-r border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-500">/product/</span>
                            <input id="product-slug" v-model="form.slug" type="text" required maxlength="255"
                                placeholder="xiaomi-14" class="min-w-0 flex-1 rounded-r-lg px-3 py-2.5 text-sm outline-none"
                                @input="editSlug" />
                        </div>
                        <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</p>
                    </div>
                </section>

                <!-- Category -->
                <section class="col-span-6 sm:col-span-3">
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="product-category" class="block text-sm font-medium text-gray-700">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <button type="button" @click="openAddModal"
                            class="rounded bg-indigo-600 px-2 py-1 text-sm font-semibold text-white hover:bg-indigo-700">+</button>
                    </div>
                    <SearchDropdownSelect v-model="form.category_id" :items="categories" value-key="id"
                        label-key="name" :locale="currentLocale" placeholder="Pilih kategori..."
                        search-placeholder="Cari kategori..." />
                    <p v-if="form.errors.category_id" class="mt-1 text-sm text-red-600">{{ form.errors.category_id }}</p>
                    <p class="mt-1 text-xs text-gray-500">Pilih kategori paling spesifik agar atribut produk dapat dimuat secara dinamis pada tahap berikutnya.</p>
                </section>

                <!-- Brand -->
                <section class="col-span-6 sm:col-span-3">
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="product-brand" class="block text-sm font-medium text-gray-700">
                            Brand <span class="text-red-500">*</span>
                        </label>
                        <button type="button" @click="openAddBrandModal"
                            class="rounded bg-indigo-600 px-2 py-1 text-sm font-semibold text-white hover:bg-indigo-700">+</button>
                    </div>
                    <SearchDropdownSelect v-model="form.brand_id" :items="brands" value-key="id"
                        label-key="name" :locale="currentLocale" placeholder="Pilih brand..."
                        search-placeholder="Cari brand..." />
                    <p v-if="form.errors.brand_id" class="mt-1 text-sm text-red-600">{{ form.errors.brand_id }}</p>
                </section>

                <!-- Company -->
                <div class="col-span-6 sm:col-span-3">
                    <label for="product-company" class="mb-1.5 block text-sm font-medium text-gray-700">Perusahaan</label>
                    <SearchDropdownSelect v-model="form.company_id" :items="companies" value-key="id"
                        label-key="name" :locale="currentLocale" placeholder="Pilih perusahaan..."
                        search-placeholder="Cari perusahaan..." />
                    <p v-if="form.errors.company_id" class="mt-1 text-sm text-red-600">{{ form.errors.company_id }}</p>
                </div>

                <!-- Country -->
                <div class="col-span-6 sm:col-span-3">
                    <label for="product-country" class="mb-1.5 block text-sm font-medium text-gray-700">Negara Asal</label>
                    <SearchDropdownSelect v-model="form.country_id" :items="countries" value-key="id"
                        label-key="name" :locale="currentLocale" placeholder="Pilih negara..."
                        search-placeholder="Cari negara..." />
                    <p v-if="form.errors.country_id" class="mt-1 text-sm text-red-600">{{ form.errors.country_id }}</p>
                </div>

                <!-- Release year -->
                <section class="col-span-6 sm:col-span-3">
                    <label for="product-year" class="mb-1.5 block text-sm font-medium text-gray-700">Tahun Rilis</label>
                    <input id="product-year" v-model.number="form.year" type="number" min="1900"
                        :max="new Date().getFullYear() + 2" placeholder="Contoh: 2026"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                    <p v-if="form.errors.year" class="mt-1 text-sm text-red-600">{{ form.errors.year }}</p>
                </section>

                <!-- Model number -->
                <section class="col-span-6 sm:col-span-3">
                    <label for="model-number" class="mb-1.5 block text-sm font-medium text-gray-700">Model Number</label>
                    <input id="model-number" v-model="form.model_number" type="text" maxlength="255"
                        placeholder="Contoh: M2102K1G"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                    <p v-if="form.errors.model_number" class="mt-1 text-sm text-red-600">{{ form.errors.model_number }}</p>
                </section>

                <!-- Description -->
                <section class="col-span-6">
                    <label for="product-description" class="mb-1.5 block text-sm font-medium text-gray-700">Deskripsi Produk</label>
                    <textarea id="product-description" v-model="form.description" rows="5"
                        placeholder="Jelaskan informasi umum produk..."
                        class="w-full resize-y rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" />
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                </section>

                <!-- Settings -->
                <section class="col-span-6 space-y-4">
                    <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Settings</h4>
                    <label class="flex items-start gap-3">
                        <input v-model="form.is_featured" type="checkbox" class="mt-1 rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                        <span>
                            <span class="block text-sm font-medium text-gray-900">Featured</span>
                            <span class="text-sm text-gray-500">Tampilkan produk sebagai produk unggulan.</span>
                        </span>
                    </label>
                    <label class="flex items-start gap-3">
                        <input v-model="form.is_active" type="checkbox" class="mt-1 rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                        <span>
                            <span class="block text-sm font-medium text-gray-900">Active</span>
                            <span class="text-sm text-gray-500">Izinkan produk ditampilkan di website.</span>
                        </span>
                    </label>
                </section>

                <div class="col-span-6 flex justify-end border-t pt-5">
                    <button type="submit" :disabled="form.processing"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-50">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Informasi Dasar' }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Add Category Modal -->
    <Modal :show="showCreateModal" maxWidth="xl">
        <div class="relative rounded-lg bg-white shadow dark:bg-gray-800">
            <div class="flex items-start justify-between rounded-t border-b p-5 dark:border-gray-700">
                <h3 class="text-xl font-semibold dark:text-white">Add new category</h3>
                <button type="button" @click="closeModal" class="rounded p-1.5 text-gray-400 hover:bg-gray-200 hover:text-gray-900">✕</button>
            </div>

            <form @submit.prevent="addCategory">
                <div class="space-y-6 p-6">
                    <div class="flex w-full gap-1 overflow-x-auto" role="tablist" aria-label="Locale tabs">
                        <button v-for="tab in localeTabs" :key="tab.id" type="button" role="tab"
                            :aria-selected="activeTab === tab.id" @click="activeTab = tab.id"
                            class="rounded-lg px-3 py-2 text-sm font-medium"
                            :class="activeTab === tab.id ? 'bg-gray-700 text-white' : 'text-gray-600 hover:bg-gray-100'">
                            {{ tab.label }}
                        </button>
                    </div>

                    <div v-for="tab in localeTabs" :key="tab.id" v-show="activeTab === tab.id">
                        <label :for="`category-name-${tab.id}`" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                            Name ({{ tab.label }})
                        </label>
                        <input :id="`category-name-${tab.id}`" v-model="formCategory.name[tab.id]" type="text" required
                            :placeholder="`Enter category name in ${tab.label}`"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900" />
                        <p v-if="currentNameError" class="mt-1 text-sm text-red-600">{{ currentNameError }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-900">Parent Category</label>
                            <SearchDropdownSelect v-model="formCategory.parent_id" :items="parentOption"
                                value-key="id" label-key="name" :locale="activeTab"
                                placeholder="Pilih parent kategori..." search-placeholder="Cari parent kategori..." />
                            <p v-if="formCategory.errors.parent_id" class="mt-1 text-sm text-red-600">{{ formCategory.errors.parent_id }}</p>
                        </div>
                        <div>
                            <ImageUploadMod v-model="formCategory.image" label="Image"
                                :error="formCategory.errors.image" :preview-url="formCategory.old_image_url" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 rounded-b border-t border-gray-200 p-6">
                    <button type="submit" :disabled="formCategory.processing"
                        class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-medium text-white disabled:opacity-50">
                        {{ formCategory.processing ? 'Submitting...' : 'Submit' }}
                    </button>
                    <button type="button" @click="closeModal" class="rounded-lg border px-5 py-2.5 text-sm font-medium text-gray-600">Cancel</button>
                </div>
            </form>
        </div>
    </Modal>

    <!-- Add Brand Modal -->
    <Modal :show="showCreateBrandModal" maxWidth="xl">
        <div class="relative rounded-lg bg-white shadow dark:bg-gray-800">
            <div class="flex items-start justify-between rounded-t border-b p-5 dark:border-gray-700">
                <h3 class="text-xl font-semibold dark:text-white">Add new brand</h3>
                <button type="button" @click="closeBrandModal" class="rounded p-1.5 text-gray-400 hover:bg-gray-200 hover:text-gray-900">✕</button>
            </div>

            <form @submit.prevent="addBrand">
                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">
                    <div>
                        <label for="brand-name" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Name</label>
                        <input id="brand-name" v-model="formBrand.name" type="text" required
                            class="block w-full rounded-lg border border-gray-300 p-2.5 text-sm" />
                        <p v-if="formBrand.errors.name" class="mt-1 text-sm text-red-600">{{ formBrand.errors.name }}</p>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Perusahaan</label>
                        <SearchDropdownSelect v-model="formBrand.company_id" :items="companies" value-key="id"
                            label-key="name" :locale="currentLocale" placeholder="Pilih perusahaan..."
                            search-placeholder="Cari perusahaan..." />
                        <p v-if="formBrand.errors.company_id" class="mt-1 text-sm text-red-600">{{ formBrand.errors.company_id }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="brand-website" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Website</label>
                        <input id="brand-website" v-model="formBrand.website" type="text"
                            class="block w-full rounded-lg border border-gray-300 p-2.5 text-sm" />
                        <p v-if="formBrand.errors.website" class="mt-1 text-sm text-red-600">{{ formBrand.errors.website }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Description</label>
                        <MyEditor v-model="formBrand.description" />
                        <p v-if="formBrand.errors.description" class="mt-1 text-sm text-red-600">{{ formBrand.errors.description }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <ImageUploadMod v-model="formBrand.image" label="Image"
                            :error="formBrand.errors.image" :preview-url="formBrand.old_image_url" />
                    </div>
                </div>

                <div class="flex items-center gap-2 rounded-b border-t border-gray-200 p-6">
                    <button type="submit" :disabled="formBrand.processing"
                        class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-medium text-white disabled:opacity-50">
                        {{ formBrand.processing ? 'Submitting...' : 'Submit' }}
                    </button>
                    <button type="button" @click="closeBrandModal" class="rounded-lg border px-5 py-2.5 text-sm font-medium text-gray-600">Cancel</button>
                </div>
            </form>
        </div>
    </Modal>
</template>
