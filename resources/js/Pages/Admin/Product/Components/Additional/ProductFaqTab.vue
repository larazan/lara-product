<script setup>
import Modal from '@/Components/Modal.vue';
import { ref, reactive, watch, computed } from 'vue';
import { router, Head, useForm, usePage } from '@inertiajs/vue3';
import ConfirmModal from '../../../Components/ConfirmModal.vue';
import draggable from 'vuedraggable';

const props = defineProps({
    productId: Number,
    modelValue: { type: Array, default: () => [] },
    maxItems: { type: Number, default: 20 },
    locales: {
        type: Array,
        default: () => ['en', 'id'],
    },
})

const page = usePage();
const emit = defineEmits(['update:modelValue'])

// Helper untuk label bahasa
const localeLabels = {
    en: { label: 'English', shortLabel: 'En' },
    id: { label: 'Indonesia', shortLabel: 'Id' },
    ar: { label: 'Arabic', shortLabel: 'Ar' },
};

// Daftar tab dinamis berdasarkan props.locales
const localeTabs = computed(() => {
    const activeLocales = props.locales?.length ? props.locales : ['en', 'id'];
    return activeLocales.map(loc => ({
        id: loc,
        label: localeLabels[loc]?.label || loc.toUpperCase(),
        shortLabel: localeLabels[loc]?.shortLabel || loc.toUpperCase(),
    }));
});

// Tab & Locale aktif yang disatukan
const activeTab = ref(page.props.locale || localeTabs.value[0]?.id || 'en');

// Fungsi untuk membuat objek nama kosong sesuai locales
const createEmptyItems = () => {
    const activeLocales = props.locales?.length ? props.locales : ['en', 'id'];
    return Object.fromEntries(
        activeLocales.map(locale => [locale, ''])
    );
};

const createEmptyLocales = () => {
    const activeLocales = props.locales?.length ? props.locales : ['en', 'id'];
    return Object.fromEntries(
        activeLocales.map(locale => [locale, ''])
    );
};

const faqs = ref(props.modelValue ?? props.modelValue ?? [])

const formFaq = useForm({
    product_id: null,
    question: createEmptyItems(),
    answer: createEmptyItems()
});

const resetForm = () => {
    formFaq.reset()
    formFaq.clearErrors()

    formFaq.question = createEmptyItems();
    formFaq.answer = createEmptyItems();
}

// Error handling dinamis berdasarkan tab bahasa yang sedang aktif
const currentQuestionError = computed(() => {
    return formFaq.errors[`question.${activeTab.value}`]
        || formFaq.errors.question
        || '';
});

const currentAnswerError = computed(() => {
    return formFaq.errors[`answer.${activeTab.value}`]
        || formFaq.errors.answer
        || '';
});

const idFaq = ref('');
const idDeleteFaq = ref('');

const showEditModal = ref(false);
const showCreateModal = ref(false);
const showDeleteModal = ref(false);

const closeModal = () => {
    if (showEditModal.value) showEditModal.value = false;
    if (showCreateModal.value) showCreateModal.value = false;
    if (showDeleteModal.value) showDeleteModal.value = false;

    activeTab.value = page.props.locale || localeTabs.value[0]?.id || 'en';
}

/// Helper universal untuk mem-parsing data translatable (name, label, dll)
const parseTranslations = (value) => {
    let parsed = {};
    if (value) {
        if (typeof value === 'string') {
            try {
                parsed = JSON.parse(value);
            } catch {
                // Gunakan id dari tab pertama sebagai fallback
                parsed = { [localeTabs.value[0]?.id || 'en']: value };
            }
        } else if (typeof value === 'object') {
            parsed = value;
        }
    }

    return {
        ...createEmptyItems(),
        ...parsed,
    };
};

// open edit modal
const openEditModal = (faq) => {
    showEditModal.value = true;
    idFaq.value = faq.id;

    // Gunakan parseTranslations untuk name field (mendukung JSON string / object)
    formFaq.question = parseTranslations(faq.question);
    formFaq.answer = parseTranslations(faq.answer);

    activeTab.value = page.props.locale || localeTabs.value[0]?.id || 'en';
}

// open delete modal
const openDeleteModal = (id) => {
    showDeleteModal.value = true;
    idDeleteFaq.value = id;
}

// delete method
const deleteFaq = () => {
    try {
        router.delete('/admin/faq/delete/' + idDeleteFaq.value, {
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

// update method
const updateFaq = () => {
    try {
        router.put('/admin/faq/update/' + idFaq.value, formFaq, {
            onSuccess: page => {
                Swal.fire({
                    toast: true,
                    icon: 'success',
                    position: 'top-end',
                    showConfirmButton: false,
                    title: page.props.flash.success
                })
                closeModal();
                resetForm();
            },
        });
    } catch (error) {
        console.log();
    }

}

// open add modal
const openAddModal = () => {
    resetForm();

    showCreateModal.value = true;
}

// add method
const addFaq = async () => {
    try {
        // await router.post('/admin/faq/create', formFaq, {
        formFaq.post('/admin/faq/create', {
            onSuccess: page => {
                Swal.fire({
                    toast: true,
                    icon: 'success',
                    position: 'top-end',
                    showConfirmButton: false,
                    title: page.props.flash.success
                })
                closeModal();
                resetForm();
            },
        });
    } catch (error) {
        console.log(error);
    }
}

const onDragEnd = async () => {
    try {
        await axios.post(route('faqs.updateOrder'), {
            order: faqs.value.map(f => f.id),
        })
        console.log('Order updated!')
    } catch (error) {
        console.error('Failed to update order', error)
    }
}

// 
function update(index, key, value) {
    const items = props.modelValue.map(item => ({ ...item }))
    if (!items[index]) return
    items[index][key] = value
    emit('update:modelValue', items)
}
function add() {
    if (props.modelValue.length >= props.maxItems) return
    emit('update:modelValue', [...props.modelValue, {
        question: '', answer: '', sort_order: props.modelValue.length,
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
            <!-- <pre>{{ props.modelValue }}</pre> -->
            <div>
                <h3 class="text-base font-semibold text-gray-900">FAQ Produk</h3>
                <p class="mt-1 text-sm text-gray-500">Pertanyaan umum beserta jawabannya.</p>
            </div>
            <button type="button" @click="openAddModal"
                class="inline-flex items-center justify-center w-1/2 px-3 py-2 text-sm font-medium text-center text-white rounded-lg bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 sm:w-auto dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                + Tambah FAQ
            </button>
        </header>

        <!--  -->
        <div class="flex flex-col">
            <div class="overflow-x-auto">
                <div class="inline-block min-w-full align-middle">
                    <div class="overflow-hidden shadow">
                        <table class="min-w-full divide-y divide-gray-200 table-fixed dark:divide-gray-600">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="p-4">
                                        <div class="flex items-center">
                                            <input id="checkbox-all" aria-describedby="checkbox-1" type="checkbox"
                                                class="w-4 h-4 border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-primary-300 dark:focus:ring-primary-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="checkbox-all" class="sr-only">checkbox</label>
                                        </div>
                                    </th>
                                    <th scope="col"
                                        class="p-4 text-xs font-medium text-left text-gray-500 uppercase dark:text-gray-400">
                                        Question
                                    </th>
                                    <th scope="col"
                                        class="p-4 text-xs font-medium text-left text-gray-500 uppercase dark:text-gray-400">
                                        Answer
                                    </th>

                                    <th scope="col"
                                        class="p-4 text-xs font-medium text-left text-gray-500 uppercase dark:text-gray-400">
                                        Status
                                    </th>
                                    <th scope="col"
                                        class="p-4 text-xs font-medium text-left text-gray-500 uppercase dark:text-gray-400">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <!-- keep your tbody classes -->
                            <!-- <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700"> -->
                            <!-- wrap your tr’s inside draggable -->
                            <draggable v-model="faqs" @start="drag = true" item-key="id" tag="tbody"
                                handle=".drag-handle" :animation="200" @end="onDragEnd"
                                class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                                <template #item="{ element }">
                                    <tr class="hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <td class="w-4 p-4 cursor-grab drag-handle">
                                            <div class="flex items-center space-x-1">
                                                <input id="checkbox-1" aria-describedby="checkbox-1" type="checkbox"
                                                    class="w-4 h-4 border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-primary-300 dark:focus:ring-primary-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600">
                                                <label for="checkbox-1" class="sr-only">checkbox</label>
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor"
                                                    class="size-5 text-gray-600">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M9 9V4.5M9 9H4.5M9 9 3.75 3.75M9 15v4.5M9 15H4.5M9 15l-5.25 5.25M15 9h4.5M15 9V4.5M15 9l5.25-5.25M15 15h4.5M15 15v4.5m0-4.5 5.25 5.25" />
                                                </svg>
                                            </div>
                                        </td>
                                        <td
                                            class="max-w-sm p-4 overflow-hidden text-sm font-medium text-gray-800 truncate xl:max-w-xs dark:text-gray-400">
                                            {{ element.question[$page.props.locale] }}</td>
                                        <td
                                            class="p-4 text-sm font-medium overflow-hidden truncate max-w-xs text-gray-800 whitespace-nowrap dark:text-white">
                                            {{ element.answer[$page.props.locale] }}</td>
                                        <td
                                            class="p-4 text-sm font-normal text-gray-900 whitespace-nowrap dark:text-white">
                                            <div class="flex items-center">
                                                <div class="h-2.5 w-2.5 rounded-full bg-green-400 mr-2"></div>
                                                Active
                                            </div>
                                        </td>
                                        <td class="p-4 space-x-2 whitespace-nowrap">
                                            <button @click="openEditModal(element)" type="button"
                                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white rounded-lg bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z">
                                                    </path>
                                                    <path fill-rule="evenodd"
                                                        d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                Edit
                                            </button>
                                            <button @click="openDeleteModal(element.id)" type="button"
                                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-900">
                                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd"
                                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                Delete
                                            </button>
                                        </td>
                                    </tr>

                                </template>
                            </draggable>

                            <!-- </tbody> -->


                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!--  -->
        <!-- <article v-for="(item, index) in modelValue" :key="item.id ?? `new-${index}`"
            class="space-y-3 rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <h4 class="text-sm font-semibold text-gray-800">Pertanyaan {{ index + 1 }}</h4>
                <button type="button" class="text-sm font-medium text-red-600" @click="remove(index)">Hapus</button>
            </div>
            <label class="block">
                <span class="mb-1 block text-sm font-medium text-gray-700">Pertanyaan</span>
                <input :value="item.question" type="text" maxlength="500" placeholder="Tulis pertanyaan..."
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                    @input="update(index, 'question', $event.target.value)" />
            </label>
            <label class="block">
                <span class="mb-1 block text-sm font-medium text-gray-700">Jawaban</span>
                <textarea :value="item.answer" rows="3" placeholder="Tulis jawaban..."
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm"
                    @input="update(index, 'answer', $event.target.value)"></textarea>
            </label>
        </article> -->
        <p v-if="!modelValue.length"
            class="rounded-xl border border-dashed border-gray-300 px-4 py-6 text-center text-sm text-gray-500">
            Belum ada FAQ.
        </p>
    </section>

    <!-- Edit Faq Modal -->
    <Modal :show="showEditModal" maxWidth="xl">
        <div class="">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <!-- Modal header -->
                <div class="flex items-start justify-between p-5 border-b rounded-t dark:border-gray-700">
                    <h3 class="text-xl font-semibold dark:text-white">
                        Edit faq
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
                <form @submit.prevent="updateFaq">
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-6 gap-6">

                            <!-- TABs -->
                            <div class="col-span-6 p-0 flex w-full">
                                <div class="flex gap-1 items-center overflow-x-auto scrollbar-hide" role="tablist"
                                    aria-label="locale tabs">
                                    <button v-for="tab in localeTabs" :key="tab.id" type="button" role="tab"
                                        :aria-selected="activeTab === tab.id" @click="activeTab = tab.id"
                                        class="flex flex-1 flex-col items-center justify-center gap-1 rounded-lg px-3 py-1 text-[10px] font-medium transition-all duration-200 sm:flex-row sm:gap-2 sm:text-sm"
                                        :class="activeTab === tab.id
                                            ? 'bg-gray-700 text-white shadow-md'
                                            : 'text-gray-600 hover:bg-indigo-200'">
                                        <span class="whitespace-nowrap tracking-tighter text-[12px]">{{ tab.label
                                        }}</span>
                                    </button>
                                </div>
                            </div>

                            <!-- FORM SECTIONS (Dinamis menggunakan localeTabs) -->
                            <div class="col-span-6 gap-4 w-full">
                                <section v-for="tab in localeTabs" :key="tab.id" v-show="activeTab === tab.id"
                                    class="grid grid-cols-6 gap-6">

                                    <!-- Question -->
                                    <div class="col-span-6 ">
                                        <label :for="`question-${tab.id}`"
                                            class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                            Question ({{ tab.label }})
                                        </label>

                                        <textarea :id="`question-${tab.id}`" v-model="formFaq.question[tab.id]" rows="4"
                                            :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': currentQuestionError }"
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            :placeholder="`Enter question in ${tab.label}`"></textarea>
                                        <p v-if="currentQuestionError"
                                            class="mt-1 text-sm text-red-600 dark:text-red-400">
                                            {{ currentQuestionError }}
                                        </p>
                                        <p v-else class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            Enter the question for this language.
                                        </p>
                                    </div>

                                    <!-- Answer -->
                                    <div class="col-span-6">
                                        <label :for="`answer-${tab.id}`"
                                            class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                            Answer ({{ tab.label }})
                                        </label>

                                        <textarea :id="`answer-${tab.id}`" v-model="formFaq.answer[tab.id]" rows="4"
                                            :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': currentAnswerError }"
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            :placeholder="`Enter answer in ${tab.label}`"></textarea>
                                        <p v-if="currentAnswerError"
                                            class="mt-1 text-sm text-red-600 dark:text-red-400">
                                            {{ currentAnswerError }}
                                        </p>
                                        <p v-else class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            Enter the answer for this language.
                                        </p>
                                    </div>

                                </section>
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


    <!-- Add Faq Modal -->
    <Modal :show="showCreateModal" maxWidth="xl">
        <div class="">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <!-- Modal header -->
                <div class="flex items-start justify-between p-5 border-b rounded-t dark:border-gray-700">
                    <h3 class="text-xl font-semibold dark:text-white">
                        Add new faq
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
                <form action="#" @submit.prevent="addFaq">
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-6 gap-6">
                            <!-- TABs -->
                            <div class="col-span-6 p-0 flex w-full">
                                <div class="flex gap-1 items-center overflow-x-auto scrollbar-hide" role="tablist"
                                    aria-label="locale tabs">
                                    <button v-for="tab in localeTabs" :key="tab.id" type="button" role="tab"
                                        :aria-selected="activeTab === tab.id" @click="activeTab = tab.id"
                                        class="flex flex-1 flex-col items-center justify-center gap-1 rounded-lg px-3 py-1 text-[10px] font-medium transition-all duration-200 sm:flex-row sm:gap-2 sm:text-sm"
                                        :class="activeTab === tab.id
                                            ? 'bg-gray-700 text-white shadow-md'
                                            : 'text-gray-600 hover:bg-indigo-200'">
                                        <span class="whitespace-nowrap tracking-tighter text-[12px]">{{ tab.label
                                        }}</span>
                                    </button>
                                </div>
                            </div>

                            <!-- FORM SECTIONS (Dinamis menggunakan localeTabs) -->
                            <div class="col-span-6 gap-4 w-full">
                                <section v-for="tab in localeTabs" :key="tab.id" v-show="activeTab === tab.id"
                                    class="grid grid-cols-6 gap-6">

                                    <!-- Question -->
                                    <div class="col-span-6">
                                        <label :for="`question-${tab.id}`"
                                            class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                            Question ({{ tab.label }})
                                        </label>

                                        <textarea :id="`question-${tab.id}`" v-model="formFaq.question[tab.id]" rows="4"
                                            :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': currentQuestionError }"
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            :placeholder="`Enter question in ${tab.label}`"></textarea>
                                        <p v-if="currentQuestionError"
                                            class="mt-1 text-sm text-red-600 dark:text-red-400">
                                            {{ currentQuestionError }}
                                        </p>
                                        <p v-else class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            Enter the question for this language.
                                        </p>
                                    </div>

                                    <!-- Answer -->
                                    <div class="col-span-6">
                                        <label :for="`answer-${tab.id}`"
                                            class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                            Answer ({{ tab.label }})
                                        </label>

                                        <textarea :id="`answer-${tab.id}`" v-model="formFaq.answer[tab.id]" rows="4"
                                            :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-500': currentAnswerError }"
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                            :placeholder="`Enter answer in ${tab.label}`"></textarea>
                                        <p v-if="currentAnswerError"
                                            class="mt-1 text-sm text-red-600 dark:text-red-400">
                                            {{ currentAnswerError }}
                                        </p>
                                        <p v-else class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            Enter the answer for this language.
                                        </p>
                                    </div>

                                </section>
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

    <!-- Delete Faq Modal -->
    <ConfirmModal :show="showDeleteModal" message="Are you sure you want to delete this faq?" @confirm="deleteFaq"
        @close="closeModal" />

</template>
