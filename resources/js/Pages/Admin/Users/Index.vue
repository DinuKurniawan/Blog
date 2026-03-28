<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    users: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Manage Users" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Manage Users</h2>
        </template>

        <section class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Role</th>
                                <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider text-slate-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="user in users.data" :key="user.id" class="hover:bg-slate-50/80">
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ user.name }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ user.email }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="user.role === 'admin' ? 'bg-indigo-100 text-indigo-800' : 'bg-slate-100 text-slate-700'">
                                        {{ user.role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-3">
                                        <button class="rounded-lg border border-slate-300 px-3 py-1 text-sm font-semibold text-slate-700 hover:bg-slate-100" @click="$inertia.put(route('admin.users.update', user.id), { role: user.role === 'admin' ? 'user' : 'admin' })">
                                            Make {{ user.role === 'admin' ? 'User' : 'Admin' }}
                                        </button>
                                        <button class="rounded-lg px-3 py-1 text-sm font-semibold text-red-600 hover:bg-red-50" @click="$inertia.delete(route('admin.users.destroy', user.id))">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
