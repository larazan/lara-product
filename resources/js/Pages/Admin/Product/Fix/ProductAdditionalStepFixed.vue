<script setup>
import { computed, ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    product: { type: Object, required: true },
    maxFaqs: { type: Number, default: 20 },
    maxInstructions: { type: Number, default: 20 },
    maxNutritionItems: { type: Number, default: 50 },
    maxSafetyInstructions: { type: Number, default: 20 },
})

const emit = defineEmits(['saved'])
const activeTab = ref('affiliates')

const relation = (camel, snake) =>
    props.product?.[camel] ?? props.product?.[snake] ?? []

const normalizeItems = (items) =>
    Array.isArray(items) ? items.map(item => ({ ...item })) : []

const form = useForm({
    affiliates: normalizeItems(relation('affiliates', 'affiliates')),
    faqs: normalizeItems(relation('faqs', 'faqs')),
    instructions: normalizeItems(relation('usageInstructions', 'usage_instructions')),
    ingredient: normalizeItems(relation('ingredient', 'ingredient')),
    nutrition: normalizeItems(relation('nutrition', 'nutrition')),
    safety_instructions: normalizeItems(relation('safetyInstructions', 'safety_instructions')),
})

const originalIds = ref({})

function syncFromProduct() {
    const data = {
        affiliates: normalizeItems(relation('affiliates', 'affiliates')),
        faqs: normalizeItems(relation('faqs', 'faqs')),
        instructions: normalizeItems(relation('usageInstructions', 'usage_instructions')),
        ingredient: normalizeItems(relation('ingredient', 'ingredient')),
        nutrition: normalizeItems(relation('nutrition', 'nutrition')),
        safety_instructions: normalizeItems(relation('safetyInstructions', 'safety_instructions')),
    }

    Object.assign(form, data)
    originalIds.value = Object.fromEntries(
        Object.entries(data).map(([field, items]) => [
            field,
            items.map(item => item.id).filter(Boolean),
        ])
    )
    form.clearErrors()
}

watch(() => props.product, syncFromProduct, { deep: true })

const affiliates = computed(() => form.affiliates)
const faqs = computed(() => form.faqs)
const instructions = computed(() => form.instructions)
const ingredient = computed(() => form.ingredient)
const nutrition = computed(() => form.nutrition)
const safetyInstructions = computed(() => form.safety_instructions)

const tabs = computed(() => [
    { id: 'affiliates', label: 'Affiliate', count: affiliates.value.length },
    { id: 'faqs', label: 'Faqs', count: faqs.value.length },
    { id: 'instructions', label: 'Petunjuk', count: instructions.value.length },
    { id: 'ingredient', label: 'Komposisi', count: ingredient.value.length },
    { id: 'nutrition', label: 'Nutrisi', count: nutrition.value.length },
    { id: 'safety', label: 'Keselamatan', count: safetyInstructions.value.length },
])

function addItem(field, item) {
    if (form[field].length >= getLimit(field)) return
    form[field].push(item)
}

function getLimit(field) {
    return {
        faqs: props.maxFaqs,
        instructions: props.maxInstructions,
        nutrition: props.maxNutritionItems,
        safety_instructions: props.maxSafetyInstructions,
        affiliates: 50,
    }[field] ?? 50
}

function removeItem(field, index) {
    form[field].splice(index, 1)
}

function updateItem(field, index, key, value) {
    if (!form[field][index]) return
    form[field][index][key] = value
}

function addAffiliate() {
    addItem('affiliates', { name: '', url: '', price: '', currency: 'IDR', is_active: true, sort_order: affiliates.value.length })
}

function addFaq() {
    addItem('faqs', { question: '', answer: '', sort_order: faqs.value.length })
}

function addInstruction() {
    addItem('instructions', { title: '', content: '', sort_order: instructions.value.length })
}

function addNutrition() {
    addItem('nutrition', { name: '', value: '', unit: '', sort_order: nutrition.value.length })
}

function addSafetyInstruction() {
    addItem('safety_instructions', { title: '', content: '', sort_order: safetyInstructions.value.length })
}

function deletedIds(field) {
    const currentIds = form[field].map(item => item.id).filter(Boolean)
    return (originalIds.value[field] || []).filter(id => !currentIds.includes(id))
}

function submit() {
    form.transform(data => ({
        ...data,
        deleted_affiliate_ids: deletedIds('affiliates'),
        deleted_faq_ids: deletedIds('faqs'),
        deleted_instruction_ids: deletedIds('instructions'),
        deleted_nutrition_ids: deletedIds('nutrition'),
        deleted_safety_instruction_ids: deletedIds('safety_instructions'),
    })).put(route('admin.products.additional.update', props.product.id), {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    })
}
</script>

<template>
    <div class="space-y-8">

        <!-- Tabs Navigation -->
        <div class="space-y-4">
            <div class="overflow-hidden">
                <div class="flex min-w-max gap-2 pb-2 border-b border-gray-200" role="tablist"
                    aria-label="Informasi tambahan produk">
                    <button v-for="tab in tabs" :key="tab.id" type="button" role="tab" :id="`tab-${tab.id}`"
                        :aria-selected="activeTab === tab.id" :aria-controls="`panel-${tab.id}`"
                        @click="activeTab = tab.id" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full
                       text-xs font-medium transition-colors" :class="activeTab === tab.id
                        ? ' bg-black text-white'
                        : 'bg-gray-100 text-gray-500 hover:bg-gray-200 hover:text-gray-700'">
                        {{ tab.label }}

                        <span class="rounded-full px-1.5 py-0.5 text-xs" :class="activeTab === tab.id
                            ? 'bg-white text-gray-700'
                            : 'bg-white text-gray-600'">
                            {{ tab.count }}
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Affiliate links -->
        <section v-if="activeTab === 'affiliates'" id="panel-affiliates" role="tabpanel"
            aria-labelledby="tab-affiliates" class="space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Tautan Pembelian / Affiliate</h3>
                    <p class="mt-1 text-sm text-gray-500">Tambahkan toko atau tautan pembelian untuk produk ini.</p>
                </div>
                <button type="button"
                    class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    @click="addAffiliate">
                    + Tambah tautan
                </button>
            </div>

            <article v-for="(item, index) in affiliates" :key="`affiliate-${index}`"
                class="space-y-4 rounded-xl border border-gray-200 p-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-800">Tautan {{ index + 1 }}</h4>
                    <button type="button" class="text-sm font-medium text-red-600"
                        @click="removeItem('affiliates', index)">Hapus</button>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-gray-700">Nama toko / sumber</span>
                        <input :value="item.name" type="text" maxlength="150" placeholder="Contoh: Official Store"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                            @input="updateItem('affiliates', index, 'name', $event.target.value)" />
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-gray-700">URL pembelian</span>
                        <input :value="item.url" type="url" placeholder="https://..."
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                            @input="updateItem('affiliates', index, 'url', $event.target.value)" />
                    </label>
                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-gray-700">Harga (opsional)</span>
                        <input :value="item.price" type="number" min="0" step="any" placeholder="1299000"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                            @input="updateItem('affiliates', index, 'price', $event.target.value)" />
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="block">
                            <span class="mb-1 block text-sm font-medium text-gray-700">Mata uang</span>
                            <select :value="item.currency || 'IDR'"
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                                @change="updateItem('affiliates', index, 'currency', $event.target.value)">
                                <option value="IDR">IDR</option>
                                <option value="USD">USD</option>
                                <option value="EUR">EUR</option>
                                <option value="JPY">JPY</option>
                                <option value="SGD">SGD</option>
                                <option value="MYR">MYR</option>
                            </select>
                        </label>
                        <label class="flex items-center gap-2 self-end pb-2 text-sm text-gray-700">
                            <input :checked="item.is_active !== false" type="checkbox"
                                class="rounded border-gray-300 text-indigo-600"
                                @change="updateItem('affiliates', index, 'is_active', $event.target.checked)" />
                            Aktif
                        </label>
                    </div>
                </div>
            </article>
            <p v-if="!affiliates.length"
                class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500">
                Belum ada tautan pembelian. Bagian ini opsional.</p>
        </section>



        <!-- FAQs -->
        <section v-if="activeTab === 'faqs'" id="panel-faqs" role="tabpanel" aria-labelledby="tab-faqs"
            class="space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">FAQ Produk</h3>
                    <p class="mt-1 text-sm text-gray-500">Pertanyaan umum beserta jawabannya.</p>
                </div>
                <button type="button" :disabled="faqs.length >= maxFaqs"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium disabled:opacity-50"
                    @click="addFaq">+ Tambah FAQ</button>
            </div>
            <article v-for="(item, index) in faqs" :key="`faq-${index}`"
                class="space-y-3 rounded-xl border border-gray-200 p-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-800">Pertanyaan {{ index + 1 }}</h4><button type="button"
                        class="text-sm font-medium text-red-600" @click="removeItem('faqs', index)">Hapus</button>
                </div>
                <label class="block"><span class="mb-1 block text-sm font-medium text-gray-700">Pertanyaan</span><input
                        :value="item.question" type="text" maxlength="500" placeholder="Tulis pertanyaan..."
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="updateItem('faqs', index, 'question', $event.target.value)" /></label>
                <label class="block"><span class="mb-1 block text-sm font-medium text-gray-700">Jawaban</span><textarea
                        :value="item.answer" rows="3" placeholder="Tulis jawaban..."
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="updateItem('faqs', index, 'answer', $event.target.value)"></textarea></label>
            </article>
            <p v-if="!faqs.length"
                class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500">
                Belum ada FAQ.</p>
        </section>



        <!-- Usage instructions -->
        <section v-if="activeTab === 'instructions'" id="panel-instructions" role="tabpanel"
            aria-labelledby="tab-instructions" class="space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Petunjuk Penggunaan</h3>
                    <p class="mt-1 text-sm text-gray-500">Cara memakai, memasang, menyimpan, atau merawat produk.</p>
                </div>
                <button type="button" :disabled="instructions.length >= maxInstructions"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium disabled:opacity-50"
                    @click="addInstruction">+ Tambah petunjuk</button>
            </div>
            <article v-for="(item, index) in instructions" :key="`instruction-${index}`"
                class="space-y-3 rounded-xl border border-gray-200 p-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-800">Petunjuk {{ index + 1 }}</h4><button type="button"
                        class="text-sm font-medium text-red-600"
                        @click="removeItem('instructions', index)">Hapus</button>
                </div>
                <label class="block"><span class="mb-1 block text-sm font-medium text-gray-700">Judul</span><input
                        :value="item.title" type="text" maxlength="200" placeholder="Contoh: Cara penggunaan"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="updateItem('instructions', index, 'title', $event.target.value)" /></label>
                <label class="block"><span class="mb-1 block text-sm font-medium text-gray-700">Isi
                        petunjuk</span><textarea :value="item.content" rows="3"
                        placeholder="Jelaskan langkah atau petunjuk..."
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="updateItem('instructions', index, 'content', $event.target.value)"></textarea></label>
            </article>
            <p v-if="!instructions.length"
                class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500">
                Belum ada petunjuk penggunaan.</p>
        </section>



        <!-- Nutrition / ingredients -->
        <section v-if="activeTab === 'nutrition'" id="panel-nutrition" role="tabpanel" aria-labelledby="tab-nutrition"
            class="space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Informasi Nutrisi / Komposisi</h3>
                    <p class="mt-1 text-sm text-gray-500">Untuk makanan, minuman, suplemen, atau produk yang
                        mencantumkan komposisi.</p>
                </div>
                <button type="button" :disabled="nutrition.length >= maxNutritionItems"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium disabled:opacity-50"
                    @click="addNutrition">+ Tambah item</button>
            </div>
            <article v-for="(item, index) in nutrition" :key="`nutrition-${index}`"
                class="grid grid-cols-1 items-end gap-3 rounded-xl border border-gray-200 p-4 sm:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
                <label class="block"><span class="mb-1 block text-sm font-medium text-gray-700">Nama nutrisi /
                        komposisi</span><input :value="item.name" type="text" placeholder="Contoh: Protein"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="updateItem('nutrition', index, 'name', $event.target.value)" /></label>
                <label class="block"><span class="mb-1 block text-sm font-medium text-gray-700">Nilai</span><input
                        :value="item.value" type="text" placeholder="Contoh: 12"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="updateItem('nutrition', index, 'value', $event.target.value)" /></label>
                <label class="block"><span class="mb-1 block text-sm font-medium text-gray-700">Satuan</span><input
                        :value="item.unit" type="text" placeholder="g, mg, kcal..."
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="updateItem('nutrition', index, 'unit', $event.target.value)" /></label>
                <button type="button"
                    class="rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                    @click="removeItem('nutrition', index)">Hapus</button>
            </article>
            <p v-if="!nutrition.length"
                class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500">
                Belum ada informasi nutrisi atau komposisi.</p>
        </section>



        <!-- Safety instructions -->
        <section v-if="activeTab === 'safety'" id="panel-safety" role="tabpanel" aria-labelledby="tab-safety"
            class="space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Peringatan & Informasi Keselamatan</h3>
                    <p class="mt-1 text-sm text-gray-500">Catat peringatan, kontraindikasi, penyimpanan, atau tindakan
                        pencegahan.</p>
                </div>
                <button type="button" :disabled="safetyInstructions.length >= maxSafetyInstructions"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium disabled:opacity-50"
                    @click="addSafetyInstruction">+ Tambah peringatan</button>
            </div>
            <article v-for="(item, index) in safetyInstructions" :key="`safety-${index}`"
                class="space-y-3 rounded-xl border border-amber-200 bg-amber-50/50 p-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-800">Peringatan {{ index + 1 }}</h4><button type="button"
                        class="text-sm font-medium text-red-600"
                        @click="removeItem('safety_instructions', index)">Hapus</button>
                </div>
                <label class="block"><span class="mb-1 block text-sm font-medium text-gray-700">Judul
                        peringatan</span><input :value="item.title" type="text" maxlength="200"
                        placeholder="Contoh: Jauhkan dari jangkauan anak-anak"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="updateItem('safety_instructions', index, 'title', $event.target.value)" /></label>
                <label class="block"><span class="mb-1 block text-sm font-medium text-gray-700">Detail</span><textarea
                        :value="item.content" rows="3" placeholder="Jelaskan informasi keselamatan..."
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="updateItem('safety_instructions', index, 'content', $event.target.value)"></textarea></label>
            </article>
            <p v-if="!safetyInstructions.length"
                class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500">
                Belum ada peringatan keselamatan.</p>
        </section>

        <p class="text-xs leading-relaxed text-gray-500">
            Semua bagian pada tahap ini opsional. Pastikan nama field dan struktur data sesuai dengan validasi serta
            kolom tabel di backend Laravel.
        </p>

        <div class="flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <p v-if="form.hasErrors" class="text-sm text-red-600">
                    Terdapat data yang belum valid. Periksa kembali isian pada setiap tab.
                </p>
                <p v-else class="text-xs text-gray-500">
                    Simpan seluruh informasi tambahan produk sekaligus.
                </p>
                <p v-for="(message, key) in form.errors" :key="key" class="mt-1 text-xs text-red-600">
                    {{ message }}
                </p>
            </div>
            <button type="button" :disabled="form.processing"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                @click="submit">
                <svg v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"
                    aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                </svg>
                {{ form.processing ? 'Menyimpan...' : 'Simpan Informasi Tambahan' }}
            </button>
        </div>
    </div>
</template>
