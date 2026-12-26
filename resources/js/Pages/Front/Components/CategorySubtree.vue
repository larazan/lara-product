<script setup lang="ts">
export interface CategoryNode {
    id: number;
    title: string;
    slug: string;
    url: string;
    description: string | null;
    icon_svg: string | null;
    products_count: number;
    children: CategoryNode[];
}

defineProps<{
    nodes: CategoryNode[];
    depth?: number;
}>();
</script>

<template>
    <ul
        :class="(depth ?? 0) === 0 ? 'flex flex-wrap gap-2' : 'mt-1.5 space-y-1 border-l border-slate-200 pl-3 dark:border-slate-700'">
        <li v-for="node in nodes" :key="node.id" :class="(depth ?? 0) === 0 ? '' : 'text-sm'">
            <a :href="node.url"
                class="group inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 transition hover:border-indigo-500 hover:bg-indigo-50 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-200 dark:hover:border-indigo-400 dark:hover:text-indigo-300">
                <span>{{ node.title }}</span>
                <span v-if="node.products_count > 0"
                    class="rounded-full bg-white px-1.5 py-0.2 text-[10px] text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                    {{ node.products_count }}
                </span>
            </a>

            <CategorySubtree v-if="node.children?.length" :nodes="node.children" :depth="(depth ?? 0) + 1" />
        </li>
    </ul>
</template>