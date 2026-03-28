<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    post: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head :title="`Preview - ${post.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-slate-800">Preview Post</h2>
        </template>

        <div class="py-10">
            <article class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">{{ post.category?.name ?? 'No category' }}</p>
                <h1 class="mt-2 text-3xl font-black text-slate-900">{{ post.title }}</h1>
                <p class="mt-3 text-slate-600">{{ post.excerpt }}</p>
                <div class="prose prose-slate mt-6 max-w-none whitespace-pre-line">
                    {{ post.content }}
                </div>
            </article>
        </div>
    </AuthenticatedLayout>
</template>
