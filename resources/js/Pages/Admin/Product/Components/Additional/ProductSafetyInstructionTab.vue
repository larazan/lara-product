<script setup>
import Modal from '@/Components/Modal.vue';
import { ref, reactive, watch, computed } from 'vue';
import { router, Head, useForm, usePage } from '@inertiajs/vue3';
import ConfirmModal from '../../../Components/ConfirmModal.vue';

const props = defineProps({
    productId: Number,
    modelValue: { type: Array, default: () => [] },
    maxItems: { type: Number, default: 20 },
})

const emit = defineEmits(['update:modelValue'])

const formInstruction = useForm({
    product_id: null,
    instruction_type: "",
    title: "",
    content: "",
    icon_code: "",
    step_order: "",
});

const types = ['direction', 'warning', 'precaution', 'storage', 'first_aid']

const resetForm = () => {
    formInstruction.reset()
    formInstruction.clearErrors()
}

const idInstruction = ref('');
const idDeleteInstruction = ref('');

const showEditModal = ref(false);
const showCreateModal = ref(false);
const showDeleteModal = ref(false);

const closeModal = () => {
    if (showEditModal.value) showEditModal.value = false;
    if (showCreateModal.value) showCreateModal.value = false;
    if (showDeleteModal.value) showDeleteModal.value = false;
}

// open edit modal
const openEditModal = (instruction) => {
    showEditModal.value = true;
    idInstruction.value = instruction.id;

    formInstruction.product_id = instruction.product_id;
    formInstruction.instruction_type = instruction.instruction_type;
    formInstruction.title = instruction.title;
    formInstruction.content = instruction.content;
    formInstruction.step_order = instruction.step_order;
    formInstruction.icon_code = instruction.icon_code;

}

// update method
const updateInstruction = () => {
    formInstruction
        .transform(data => ({
            ...data,
            _method: 'put', // 👈 ONLY here
        }))
        .post('/admin/instruction/update/' + idInstruction.value, {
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
const addInstruction = () => {
    formInstruction.post('/admin/instruction/create', {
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
    idDeleteInstruction.value = id;
}

// delete method
const deleteInstruction = () => {
    try {
        router.delete('/admin/instruction/delete/' + idDeleteInstruction.value, {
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
        title: '', content: '', sort_order: props.modelValue.length,
    }])
}
function remove(index) {
    emit('update:modelValue', props.modelValue.filter((_, i) => i !== index)
        .map((item, i) => ({ ...item, sort_order: i })))
}
</script>

<template>
    <section class="space-y-4">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Peringatan & Informasi Keselamatan</h3>
                <p class="mt-1 text-sm text-gray-500">Catat peringatan, kontraindikasi, penyimpanan, atau tindakan
                    pencegahan.</p>
            </div>
            <button type="button" @click="openAddModal"
                class="inline-flex items-center justify-center w-1/2 px-3 py-2 text-sm font-medium text-center text-white rounded-lg bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 sm:w-auto dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                + Tambah peringatan
            </button>
        </header>

        <article v-for="(item, index) in modelValue" :key="item.id ?? `new-${index}`"
            class="space-y-3 rounded-xl border border-amber-200 bg-amber-50/50 p-4">
            <div class="flex items-center justify-between">
                <h4 class="text-sm font-semibold text-gray-800">Peringatan {{ index + 1 }}</h4>
                <button type="button" class="text-sm font-medium text-red-600" @click="remove(index)">Hapus</button>
            </div>
            <label class="block">
                <span class="mb-1 block text-sm font-medium text-gray-700">Judul peringatan</span>
                <input :value="item.title" type="text" maxlength="200"
                    placeholder="Contoh: Jauhkan dari jangkauan anak-anak"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                    @input="update(index, 'title', $event.target.value)" />
            </label>
            <label class="block">
                <span class="mb-1 block text-sm font-medium text-gray-700">Detail</span>
                <textarea :value="item.content" rows="3" placeholder="Jelaskan informasi keselamatan..."
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                    @input="update(index, 'content', $event.target.value)"></textarea>
            </label>
        </article>
        <p v-if="!modelValue.length"
            class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500">
            Belum ada peringatan keselamatan.
        </p>
    </section>

    <!-- Edit Instruction Modal -->
    <Modal :show="showEditModal" maxWidth="xl">
        <div class="">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <!-- Modal header -->
                <div class="flex items-start justify-between p-5 border-b rounded-t dark:border-gray-700">
                    <h3 class="text-xl font-semibold dark:text-white">
                        Edit instruction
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
                <form @submit.prevent="updateInstruction">
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-3">
                                <label for="type" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Tipe petunjuk
                                </label>
                                <select id="type" v-model="formInstruction.instruction_type"
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option v-for="type in types" :key="type" :value="type">{{ type }}</option>
                                </select>
                            </div>
                            <div class="col-span-6">
                                <label for="content"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Isi Petunjuk
                                </label>
                                <textarea id="content" v-model="formInstruction.content" rows="3"
                                    placeholder="Jelaskan langkah atau petunjuk..."
                                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm"></textarea>
                            </div>
                            <div class="col-span-6 sm:col-span-3">
                                <label for="step_order"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Step number
                                </label>
                                <input type="number" min="0" step="any" placeholder="0"
                                    v-model="formInstruction.step_order" id="step_order"
                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required>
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


    <!-- Add Instruction Modal -->
    <Modal :show="showCreateModal" maxWidth="xl">
        <div class="">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <!-- Modal header -->
                <div class="flex items-start justify-between p-5 border-b rounded-t dark:border-gray-700">
                    <h3 class="text-xl font-semibold dark:text-white">
                        Add new instruction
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
                <form action="#" @submit.prevent="addInstruction">
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-6 gap-6">

                            <div class="col-span-6">
                                <label for="title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Judul
                                </label>
                                <input type="text" v-model="formInstruction.title" id="title" maxlength="200"
                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Cara penggunaan" required>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="type" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Tipe petunjuk
                                </label>
                                <select id="type" v-model="formInstruction.instruction_type"
                                    class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option v-for="type in types" :key="type" :value="type">{{ type }}</option>
                                </select>
                            </div>
                            <div class="col-span-6">
                                <label for="content"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Isi Petunjuk
                                </label>
                                <textarea id="content" v-model="formInstruction.content" rows="3"
                                    placeholder="Jelaskan langkah atau petunjuk..."
                                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm"></textarea>
                            </div>
                            <div class="col-span-6 sm:col-span-3">
                                <label for="step_order"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Step number
                                </label>
                                <input type="number" min="0" step="any" placeholder="0"
                                    v-model="formInstruction.step_order" id="step_order"
                                    class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    required>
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

    <!-- Delete Instruction Modal -->
    <ConfirmModal :show="showDeleteModal" message="Are you sure you want to delete this instruction?"
        @confirm="deleteInstruction" @close="closeModal" />

</template>
