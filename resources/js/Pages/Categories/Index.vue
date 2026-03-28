<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    categories: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: '',
    slug: '',
});

const submit = () => form.post(route('categories.store'));
</script>

<template>
    <Head title="Categories" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Categories</h2>
        </template>

        <section class="mx-auto mt-6 grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <form @submit.prevent="submit" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900">Create Category</h3>
                <p class="text-sm text-slate-500">Kelola taxonomy kategori artikel.</p>
                <TextInput v-model="form.name" class="block w-full" placeholder="Name" />
                <TextInput v-model="form.slug" class="block w-full" placeholder="Slug (optional)" />
                <PrimaryButton :disabled="form.processing">Save Category</PrimaryButton>
            </form>

            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h3 class="text-lg font-bold text-slate-900">Category List</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    <article v-for="category in categories.data" :key="category.id" class="flex items-center justify-between px-5 py-4">
                        <div>
                            <p class="font-semibold text-slate-900">{{ category.name }}</p>
                            <p class="text-sm text-slate-500">{{ category.slug }}</p>
                        </div>
                        <button class="rounded-lg px-3 py-1 text-sm font-semibold text-red-600 hover:bg-red-50" @click="$inertia.delete(route('categories.destroy', category.id))">Delete</button>
                    </article>
                    <p v-if="categories.data.length === 0" class="px-5 py-8 text-sm text-slate-500">Belum ada kategori.</p>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
