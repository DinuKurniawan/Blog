<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: {
        type: Object,
        required: true,
    },
    recentPosts: {
        type: Array,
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
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-bold leading-tight text-slate-900">Dashboard</h2>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                    <article class="rounded-2xl border border-slate-200 bg-white/90 p-5 shadow-sm backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Total Posts</p>
                        <p class="mt-3 text-3xl font-black text-slate-900">{{ stats.totalPosts }}</p>
                    </article>
                    <article class="rounded-2xl border border-emerald-100 bg-emerald-50/90 p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">Published</p>
                        <p class="mt-3 text-3xl font-black text-emerald-900">{{ stats.publishedPosts }}</p>
                    </article>
                    <article class="rounded-2xl border border-amber-100 bg-amber-50/90 p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700">Draft</p>
                        <p class="mt-3 text-3xl font-black text-amber-900">{{ stats.draftPosts }}</p>
                    </article>
                    <article class="rounded-2xl border border-indigo-100 bg-indigo-50/90 p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-700">Total Users</p>
                        <p class="mt-3 text-3xl font-black text-indigo-900">{{ stats.totalUsers }}</p>
                    </article>
                    <article class="rounded-2xl border border-violet-100 bg-violet-50/90 p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-violet-700">Comments</p>
                        <p class="mt-3 text-3xl font-black text-violet-900">{{ stats.totalComments }}</p>
                    </article>
                </section>

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white/90 shadow-sm backdrop-blur">
                    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Artikel Terbaru</h3>
                            <p class="text-sm text-slate-600">Ringkasan posting terbaru dari sistem.</p>
                        </div>
                        <Link :href="route('posts.index')" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">Kelola Artikel</Link>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <article v-for="post in recentPosts" :key="post.id" class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <h4 class="truncate text-base font-semibold text-slate-900">{{ post.title }}</h4>
                                <p class="mt-1 line-clamp-1 text-sm text-slate-600">{{ post.excerpt || 'Tanpa ringkasan.' }}</p>
                                <p class="mt-2 text-xs text-slate-500">
                                    by {{ post.user?.name ?? 'Unknown' }} · {{ formatDate(post.created_at) }}
                                </p>
                            </div>
                            <span class="inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-semibold" :class="post.is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'">
                                {{ post.is_published ? 'Published' : 'Draft' }}
                            </span>
                        </article>

                        <p v-if="recentPosts.length === 0" class="px-6 py-8 text-sm text-slate-500">Belum ada artikel.</p>
                    </div>
                </section>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
