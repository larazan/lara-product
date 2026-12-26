<script setup>
import Modal from '@/Components/Modal.vue';
import { ref, reactive, watch, computed } from 'vue';
import { router, Head, useForm, usePage } from '@inertiajs/vue3';
import ConfirmModal from '../../../Components/ConfirmModal.vue';
import PriceInput from '@/Pages/Admin/Components/PriceInput.vue';

const props = defineProps({
    productId: Number,
    modelValue: { type: Array, default: () => [] },
    maxItems: { type: Number, default: 50 },
})

const emit = defineEmits(['update:modelValue'])

const formAffiliate = useForm({
    product_id: null,
    merchant: "",
    store_name: "",
    url: "",
    price: "",
    currency: "",
    is_active: true,
});

const resetForm = () => {
    formAffiliate.reset()
    formAffiliate.clearErrors()
}

const idAffiliate = ref('');
const idDeleteAffiliate = ref('');

const showEditModal = ref(false);
const showCreateModal = ref(false);
const showDeleteModal = ref(false);

const closeModal = () => {
    if (showEditModal.value) showEditModal.value = false;
    if (showCreateModal.value) showCreateModal.value = false;
    if (showDeleteModal.value) showDeleteModal.value = false;
}

// open edit modal
const openEditModal = (affiliate) => {
    showEditModal.value = true;
    idAffiliate.value = affiliate.id;

    formAffiliate.product_id = affiliate.product_id;
    formAffiliate.merchant = affiliate.merchant;
    formAffiliate.store_name = affiliate.store_name;
    formAffiliate.url = affiliate.url;
    formAffiliate.price = affiliate.price;
    formAffiliate.currency = affiliate.currency;
    formAffiliate.is_active = affiliate.is_active ?? true;
}

// update method
const updateAffiliate = () => {
    formAffiliate
        .transform(data => ({
            ...data,
            _method: 'put', // 👈 ONLY here
        }))
        .post('/admin/affiliate/update/' + idAffiliate.value, {
            forceFormData: true,
            onSuccess: (page) => {
                Swal.fire({
                    toast: true,
                    icon: 'success',
                    position: 'top-end',
                    showConfirmButton: false,
                    position: 'top-end',
                    title: page.props.flash.success,
                })
                closeModal()
                resetForm()
            },
        })
}

// open add modal
const openAddModal = () => {
    resetForm();

    showCreateModal.value = true;
}

// add method
const addAffiliate = () => {
    formAffiliate.post('/admin/affiliate/create', {
        forceFormData: true,
        onSuccess: (page) => {
            Swal.fire({
                toast: true,
                icon: 'success',
                position: 'top-end',
                showConfirmButton: false,
                title: page.props.flash.success
            })
            closeModal()
            resetForm()
        },
    })
}


// open delete modal
const openDeleteModal = (id) => {
    showDeleteModal.value = true;
    idDeleteAffiliate.value = id;
}

// delete method
const deleteAffiliate = () => {
    try {
        router.delete('/admin/affiliate/delete/' + idDeleteAffiliate.value, {
            onSuccess: page => {
                Swal.fire({
                    toast: true,
                    icon: 'success',
                    position: 'top-end',
                    showConfirmButton: false,
                    title: page.props.flash.success
                })
                closeModal();
            },
        });
    } catch (error) {
        console.log(error);

    }
}



function update(index, key, value) {
    const items = props.modelValue.map(item => ({ ...item }))
    if (!items[index]) return
    items[index][key] = value
    emit('update:modelValue', items)
}

function add() {
    if (props.modelValue.length >= props.maxItems) return
    emit('update:modelValue', [...props.modelValue, {
        name: '', url: '', price: '', currency: 'IDR',
        is_active: true, sort_order: props.modelValue.length,
    }])
}

function remove(index) {
    emit('update:modelValue', props.modelValue.filter((_, i) => i !== index)
        .map((item, i) => ({ ...item, sort_order: i })))
}

</script>

<template>
    <section class="space-y-4">
        <pre>{{ props.modelValue }}</pre>
        <header class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Tautan Pembelian / Affiliate</h3>
                <p class="mt-1 text-sm text-gray-500">Tambahkan toko atau tautan pembelian untuk produk ini.</p>
            </div>
            <button type="button" @click="openAddModal"
                class="inline-flex items-center justify-center w-1/2 px-3 py-2 text-sm font-medium text-center text-white rounded-lg bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 sm:w-auto dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                + Tambah tautan
            </button>
        </header>

        <article v-for="(item, index) in modelValue" :key="item.id ?? `new-${index}`"
            class="space-y-4 rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <h4 class="text-sm font-semibold text-gray-800">Tautan {{ index + 1 }}</h4>
                <button type="button" class="text-sm font-medium text-red-600" @click="remove(index)">Hapus</button>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Nama toko / sumber</span>
                    <input :value="item.store_name" maxlength="150" type="text" placeholder="Contoh: Official Store"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="update(index, 'name', $event.target.value)" />
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">URL pembelian</span>
                    <input :value="item.url" type="url" placeholder="https://..."
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="update(index, 'url', $event.target.value)" />
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Harga (opsional)</span>
                    <input :value="item.price" type="number" min="0" step="any" placeholder="1299000"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                        @input="update(index, 'price', $event.target.value)" />

                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="block">
                        <span class="mb-1 block text-sm font-medium text-gray-700">Mata uang</span>
                        <select :value="item.currency || 'IDR'"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                            @change="update(index, 'currency', $event.target.value)">
                            <option v-for="currency in ['IDR', 'USD', 'EUR', 'JPY', 'SGD', 'MYR']" :key="currency"
                                :value="currency">{{ currency }}</option>
                        </select>
                    </label>
                    <label class="flex items-center gap-2 self-end pb-2 text-sm text-gray-700">
                        <input :checked="item.is_active !== false" type="checkbox"
                            class="rounded border-gray-300 text-indigo-600"
                            @change="update(index, 'is_active', $event.target.checked)" />
                        Aktif
                    </label>
                </div>
            </div>
        </article>
        <p v-if="!modelValue.length"
            class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500">
            Belum ada tautan pembelian. Bagian ini opsional.
        </p>
    </section>

    <!-- Edit Affiliate Modal -->
    <Modal :show="showEditModal" maxWidth="xl">
        <div class="">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <!-- Modal header -->
                <div class="flex items-start justify-between p-5 border-b rounded-t dark:border-gray-700">
                    <h3 class="text-xl font-semibold dark:text-white">
                        Edit affiliate
                    </h3>
                    <button @click="closeModal()" type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white">
                        <svg class="w-5 h-5" fill="currentColor" view-box="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
                <!-- Modal body -->
                <form @submit.prevent="updateAffiliate">
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-3">
                                <label for="merchant"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Nama Toko
                                </label>
                                <input type="text" v-model="formAffiliate.store_name" id="merchant"
                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="" required>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="url" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Url Pembelian
                                </label>
                                <input type="text" v-model="formAffiliate.url" id="url"
                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="" required>
                            </div>
                            <div class="col-span-6 sm:col-span-3">
                                <label for="price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Harga
                                </label>
                                <input type="number" min="0" step="any" placeholder="1299000"
                                    v-model="formAffiliate.price" id="price"
                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="currency"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Mata Uang
                                </label>
                                <select id="currency" v-model="formAffiliate.currency"
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option v-for="currency in ['IDR', 'USD', 'EUR', 'JPY', 'SGD', 'MYR']"
                                        :key="currency" :value="currency">{{ currency }}</option>
                                </select>
                            </div>
                            <div class="col-span-6 sm:col-span-3">
                                <label class="flex items-center gap-2 self-end pb-2 text-sm text-gray-700">
                                    <input v-model="formAffiliate.is_active"
                                        :checked="formAffiliate.is_active !== false" type="checkbox"
                                        class="rounded border-gray-300 text-indigo-600" />
                                    Aktif
                                </label>
                            </div>

                        </div>
                    </div>
                    <!-- Modal footer -->
                    <div class="flex gap-2 items-center p-6 border-t border-gray-200 rounded-b dark:border-gray-700">
                        <button
                            class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                            type="submit">Update</button>
                        <button @click="closeModal"
                            class=" justify-center text-gray-500 items-center bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
                            type="button">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </Modal>


    <!-- Add Affiliate Modal -->
    <Modal :show="showCreateModal" maxWidth="xl">
        <div class="">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <!-- Modal header -->
                <div class="flex items-start justify-between p-5 border-b rounded-t dark:border-gray-700">
                    <h3 class="text-xl font-semibold dark:text-white">
                        Add new affiliate
                    </h3>
                    <button @click="closeModal" type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white">
                        <svg class="w-5 h-5" fill="currentColor" view-box="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
                <!-- Modal body -->
                <form action="#" @submit.prevent="addAffiliate">
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-6 gap-6">

                            <div class="col-span-6 sm:col-span-3">
                                <label for="merchant"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Nama Toko
                                </label>
                                <input type="text" v-model="formAffiliate.merchant" id="merchant"
                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="" required>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="url" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Url Pembelian
                                </label>
                                <input type="text" v-model="formAffiliate.url" id="url"
                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="" required>
                            </div>
                            <div class="col-span-6 sm:col-span-3">
                                <label for="price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Harga
                                </label>
                                <input type="number" min="0" step="any" placeholder="1299000"
                                    v-model="formAffiliate.price" id="price"
                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required>
                                <PriceInput v-model="formAffiliate.price" currency="Rp"
                                    :error="formAffiliate.errors.price" placeholder="22.999.000" />
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="currency"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Mata Uang
                                </label>
                                <select id="currency" v-model="formAffiliate.currency"
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option v-for="currency in ['IDR', 'USD', 'EUR', 'JPY', 'SGD', 'MYR']"
                                        :key="currency" :value="currency">{{ currency }}</option>
                                </select>
                            </div>
                            <div class="col-span-6 sm:col-span-3">
                                <label class="flex items-center gap-2 self-end pb-2 text-sm text-gray-700">
                                    <input v-model="formAffiliate.is_active"
                                        :checked="formAffiliate.is_active !== false" type="checkbox"
                                        class="rounded border-gray-300 text-indigo-600" />
                                    Aktif
                                </label>
                            </div>

                        </div>
                    </div>
                    <!-- Modal footer -->
                    <div class="flex gap-2 items-center p-6 border-t border-gray-200 rounded-b dark:border-gray-700">
                        <button
                            class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                            type="submit">Submit</button>
                        <button @click="closeModal"
                            class=" justify-center text-gray-500 items-center bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
                            type="button">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </Modal>

    <!-- Delete Affiliate Modal -->
    <ConfirmModal :show="showDeleteModal" message="Are you sure you want to delete this affiliate link?"
        @confirm="deleteAffiliate" @close="closeModal" />


</template>
