import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";

export function usePermission() {
    const page = usePage();

    const roles = computed(() => page.props.auth?.user?.roles ?? []);
    const permissions = computed(
        () => page.props.auth?.user?.permissions ?? [],
    );
    const isSuperAdmin = computed(() => roles.value.includes("superadmin"));

    const hasRole = (role) => {
        if (!role) return true;
        if (isSuperAdmin.value) return true;
        const allowed = Array.isArray(role) ? role : [role];
        return allowed.some((r) => roles.value.includes(r));
    };

    const can = (permission) => {
        if (!permission) return true;
        if (isSuperAdmin.value) return true;
        const required = Array.isArray(permission) ? permission : [permission];
        return required.some((p) => permissions.value.includes(p));
    };

    return {
        roles,
        permissions,
        isSuperAdmin,
        hasRole,
        can,
    };
}

// import { usePermission } from '@/Composables/usePermission'

// const { can } = usePermission()

// <button
//     v-if="can('edit ad placement rates')"
//     @click="openEditModal(rate)"
//     type="button"
//     class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white rounded-lg bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
// >
