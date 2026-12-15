<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    categoryAttributes: {
        type: Object,
        required: true,
    },
    categories: Array,
    attributes: Array,
    filters: Object,
});

const groups = ref([]);
const isSaving = ref(false);

watch(
    () => props.categoryAttributes?.data,
    (newGroups) => {
        groups.value = Array.isArray(newGroups)
            ? newGroups.map((g) => ({
                ...g,
                items: g.items.map((row) => ({ ...row })),
            }))
            : [];
    },
    { immediate: true, deep: true }
);

const getLocalizedText = (field) => {
    if (!field) return '-';
    if (typeof field === 'string') return field;
    return field.id ?? field.en ?? '-';
};

const swapOrder = (categoryId, currentSortOrder, direction) => {
    if (isSaving.value) return;

    const group = groups.value.find((g) => g.category_id === categoryId);
    if (!group) return;

    const currentPos = group.items.findIndex((row) => row.sort_order === currentSortOrder);
    if (currentPos === -1) return;

    const targetPos = direction === 'up' ? currentPos - 1 : currentPos + 1;
    if (targetPos < 0 || targetPos >= group.items.length) return;

    const currentItem = group.items[currentPos];
    const targetItem = group.items[targetPos];

    const oldSort = currentItem.sort_order;
    const newSort = targetItem.sort_order;

    currentItem.sort_order = newSort;
    targetItem.sort_order = oldSort;

    group.items.sort((a, b) => a.sort_order - b.sort_order);

    isSaving.value = true;

    router.patch(
        route('category-attributes.move'),
        {
            category_id: categoryId,
            item_id: currentItem.id,
            target_id: targetItem.id,
        },
        {
            preserveScroll: true,
            preserveState: true,
            onError: () => {
                groups.value = (props.categoryAttributes?.data ?? []).map((g) => ({
                    ...g,
                    items: g.items.map((row) => ({ ...row })),
                }));
            },
            onFinish: () => {
                isSaving.value = false;
            },
        }
    );
};

// alternative
const triggerMove = (categoryId, itemId, direction) => {
    if (isSaving.value) return;

    isSaving.value = true;

    router.patch(
        route('category-attributes.move'),
        {
            category_id: categoryId,
            item_id: itemId,
            direction,
        },
        {
            preserveScroll: true,
            onFinish: () => {
                isSaving.value = false;
            },
        }
    );
};

const moveUp = (categoryId, sortOrder) => {
    swapOrder(categoryId, sortOrder, 'up')
}
const moveDown = (categoryId, sortOrder) => {
    swapOrder(categoryId, sortOrder, 'down');
}
</script>

<template>
    <div class="overflow-x-auto border rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <tbody class="divide-y divide-gray-200 bg-white">
                <template v-for="group in groups" :key="group.category_id">
                    <tr class="bg-gray-100">
                        <td colspan="3" class="px-4 py-2.5 font-semibold text-gray-800">
                            {{ getLocalizedText(group.category?.name) }}
                            <span class="ml-2 text-xs font-normal text-gray-500">
                                (category_id: {{ group.category_id }})
                            </span>
                        </td>
                    </tr>

                    <tr v-for="(item, idx) in group.items" :key="item.id" class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ getLocalizedText(item.attribute?.name) }}
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            sort_order: {{ item.sort_order }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end space-x-3">
                                <span class="text-xs text-gray-500">
                                    {{ getLocalizedText(group.category?.name) }}
                                </span>

                                <div class="flex flex-col items-center space-y-1.5">
                                    <button type="button" @click="moveUp(item.category_id, item.sort_order)"
                                        :disabled="idx === 0 || isSaving"
                                        class="p-1.5 border rounded-full bg-gray-100 hover:bg-gray-200 disabled:opacity-40">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 18 18" fill="currentColor">
                                            <path d="M1 12h16L9 4z"></path>
                                        </svg>
                                    </button>

                                    <button type="button" @click="moveDown(item.category_id, item.sort_order)"
                                        :disabled="idx === group.items.length - 1 || isSaving"
                                        class="p-1.5 border rounded-full bg-gray-100 hover:bg-gray-200 disabled:opacity-40">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 18 18" fill="currentColor">
                                            <path d="M1 6h16l-8 8z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</template>