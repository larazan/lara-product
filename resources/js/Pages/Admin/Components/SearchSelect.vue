<script setup>
import { ref, computed, onMounted, onBeforeUnmount, nextTick, watch } from "vue";

const props = defineProps({
    items: {
        type: Array,
        default: () => [],
    },
    modelValue: {
        type: [String, Number, Object, null],
        default: "",
    },
    name: {
        type: String,
        default: "",
    },
    valueKey: {
        type: String,
        default: "id",
    },
    labelKey: {
        type: String,
        default: "name",
    },
    locale: {
        type: String,
        default: "id",
    },
    placeholder: {
        type: String,
        default: "Semua kategori",
    },
    searchPlaceholder: {
        type: String,
        default: "Cari...",
    },
    emptyValue: {
        type: [String, Number, null],
        default: "",
    },
    displayFormatter: {
        type: Function,
        default: null,
    },
    buttonClass: {
        type: String,
        default: "rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-64",
    },
});

const emit = defineEmits(["update:modelValue", "change"]);

const dropdownOpen = ref(false);
const dropdownRef = ref(null);
const search = ref("");
const searchInput = ref(null);
const highlightedIndex = ref(-1);

const selectedValue = computed({
    get: () => props.modelValue,
    set: (value) => {
        emit("update:modelValue", value);
        emit("change", value);
    },
});

// Helper teks (mendukung fungsi custom seperti categoryName atau multilingual object)
const getDisplayText = (item) => {
    if (!item) return "";
    if (props.displayFormatter) {
        return props.displayFormatter(item);
    }

    const target = typeof item === "object" ? item[props.labelKey] : item;
    if (target && typeof target === "object") {
        return target[props.locale] || target.en || Object.values(target)[0] || "";
    }
    return target || "";
};

const selectedItem = computed(() => {
    if (
        selectedValue.value === null ||
        selectedValue.value === undefined ||
        selectedValue.value === props.emptyValue
    ) {
        return null;
    }
    return props.items.find(
        (item) => (typeof item === "object" ? item[props.valueKey] : item) == selectedValue.value
    );
});

const filteredItems = computed(() => {
    if (!search.value) return props.items;
    const query = search.value.toLowerCase();

    return props.items.filter((item) => {
        // Cek juga hasil dari displayFormatter jika ada
        if (props.displayFormatter && String(props.displayFormatter(item)).toLowerCase().includes(query)) {
            return true;
        }

        if (typeof item === "object" && item !== null) {
            return Object.values(item).some((val) => {
                if (typeof val === "object" && val !== null) {
                    return Object.values(val).some((subVal) =>
                        String(subVal).toLowerCase().includes(query)
                    );
                }
                return String(val).toLowerCase().includes(query);
            });
        }
        return String(item).toLowerCase().includes(query);
    });
});

watch(filteredItems, () => {
    highlightedIndex.value = -1;
});

const selectItem = (value) => {
    selectedValue.value = value;
    dropdownOpen.value = false;
    search.value = "";
    highlightedIndex.value = -1;
};

const toggleDropdown = async () => {
    dropdownOpen.value = !dropdownOpen.value;
    if (dropdownOpen.value) {
        await nextTick();
        searchInput.value?.focus();
    } else {
        search.value = "";
        highlightedIndex.value = -1;
    }
};

const handleKeyDown = (event) => {
    if (!dropdownOpen.value) {
        if (event.key === "Enter" || event.key === "ArrowDown" || event.key === " ") {
            event.preventDefault();
            toggleDropdown();
        }
        return;
    }

    const totalOptions = filteredItems.value.length + 1;

    switch (event.key) {
        case "ArrowDown":
            event.preventDefault();
            highlightedIndex.value = (highlightedIndex.value + 1) % totalOptions;
            break;
        case "ArrowUp":
            event.preventDefault();
            highlightedIndex.value = (highlightedIndex.value - 1 + totalOptions) % totalOptions;
            break;
        case "Enter":
            event.preventDefault();
            if (highlightedIndex.value === 0) {
                selectItem(props.emptyValue);
            } else if (highlightedIndex.value > 0) {
                const item = filteredItems.value[highlightedIndex.value - 1];
                const val = typeof item === "object" ? item[props.valueKey] : item;
                selectItem(val);
            }
            break;
        case "Escape":
            event.preventDefault();
            dropdownOpen.value = false;
            search.value = "";
            highlightedIndex.value = -1;
            break;
    }
};

const handleClickOutside = (event) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        dropdownOpen.value = false;
        search.value = "";
        highlightedIndex.value = -1;
    }
};

onMounted(() => {
    document.addEventListener("click", handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener("click", handleClickOutside);
});
</script>

<template>
    <div ref="dropdownRef" class="relative w-full sm:w-auto inline-block">
        <!-- Hidden input agar atribut name="category_id" tetap terkirim saat form di-submit -->
        <input v-if="name" type="hidden" :name="name" :value="selectedValue ?? ''" />

        <button type="button" @click="toggleDropdown" @keydown="handleKeyDown" :class="[
            'w-full flex items-center justify-between bg-white border px-3 py-2 shadow-sm focus:outline-none focus:ring-1 transition-colors',
            buttonClass
        ]">
            <span class="truncate text-gray-700">
                <slot name="selection" :item="selectedItem">
                    {{ selectedItem ? getDisplayText(selectedItem) : placeholder }}
                </slot>
            </span>

            <svg class="w-4 h-4 ml-2 shrink-0 text-gray-500 transition-transform duration-200"
                :class="{ 'rotate-180': dropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <div v-if="dropdownOpen"
            class="absolute z-50 mt-1 w-full min-w-[16rem] bg-white border border-gray-200 rounded-lg shadow-lg">
            <div class="p-2 border-b border-gray-100">
                <input ref="searchInput" v-model="search" @keydown="handleKeyDown" type="text"
                    :placeholder="searchPlaceholder"
                    class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" />
            </div>

            <ul class="max-h-64 overflow-y-auto py-1">
                <!-- Opsi Default / Semua Kategori -->
                <li @click="selectItem(emptyValue)" @mouseenter="highlightedIndex = 0"
                    class="px-4 py-2 cursor-pointer text-gray-500 text-sm transition-colors" :class="{
                        'bg-indigo-50 text-indigo-700 font-medium': selectedValue === emptyValue,
                        'bg-gray-100': highlightedIndex === 0 && selectedValue !== emptyValue
                    }">
                    {{ placeholder }}
                </li>

                <!-- Daftar Item -->
                <li v-for="(item, index) in filteredItems" :key="typeof item === 'object' ? item[valueKey] : item"
                    @click="selectItem(typeof item === 'object' ? item[valueKey] : item)"
                    @mouseenter="highlightedIndex = index + 1"
                    class="px-4 py-2 cursor-pointer text-sm transition-colors" :class="{
                        'bg-indigo-50 text-indigo-700 font-medium': selectedValue == (typeof item === 'object' ? item[valueKey] : item),
                        'bg-gray-100': highlightedIndex === index + 1 && selectedValue != (typeof item === 'object' ? item[valueKey] : item)
                    }">
                    <slot name="item" :item="item">
                        <div class="text-gray-800">
                            {{ getDisplayText(item) }}
                        </div>
                    </slot>
                </li>

                <li v-if="filteredItems.length === 0" class="px-4 py-3 text-center text-gray-400 text-sm">
                    Kategori tidak ditemukan
                </li>
            </ul>
        </div>
    </div>
</template>


<!-- <SearchSelect
    v-model="currentCategory"
    name="category_id"
    :items="categories"
    value-key="id"
    :display-formatter="categoryName"
    placeholder="Semua kategori"
    search-placeholder="Cari kategori..."
    empty-value=""
    button-class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-64"
/> -->