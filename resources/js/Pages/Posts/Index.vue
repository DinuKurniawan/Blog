<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    posts: {
        type: Object,
        required: true,
    },
});

const formatDate = (date) =>
    new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(new Date(date));
</script>

<template>
    <Head title="Posts" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex w-full items-center justify-between">
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Post Management</h2>
                <Link :href="route('posts.create')">
                    <PrimaryButton>Create Post</PrimaryButton>
                </Link>
            </div>
        </template>

        <section class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-600">Date</th>
                                <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider text-slate-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="post in posts.data" :key="post.id" class="hover:bg-slate-50/80">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ post.title }}</p>
                                    <p class="mt-1 max-w-lg truncate text-sm text-slate-500">{{ post.excerpt || 'Tanpa ringkasan.' }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ post.category?.name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="post.is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'">
                                        {{ post.is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ formatDate(post.created_at) }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-3">
                                        <Link :href="route('posts.preview', post.id)" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">Preview</Link>
                                        <Link :href="route('posts.edit', post.id)" class="text-sm font-semibold text-slate-700 hover:text-slate-900">Edit</Link>
                                        <Link :href="route('posts.destroy', post.id)" method="delete" as="button" class="text-sm font-semibold text-red-600 hover:text-red-800">Delete</Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-if="posts.data.length === 0" class="px-6 py-10 text-sm text-slate-500">Belum ada artikel.</p>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
