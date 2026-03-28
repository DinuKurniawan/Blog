<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';

const props = defineProps({
    posts: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
    tags: {
        type: Array,
        required: true,
    },
    popularPosts: {
        type: Array,
        required: true,
    },
});

const form = reactive({
    q: props.filters.q ?? '',
    category: props.filters.category ?? '',
    tag: props.filters.tag ?? '',
    sort: props.filters.sort ?? 'latest',
});

const applyFilters = () => {
    router.get(route('blog.index'), form, { preserveState: true, replace: true });
};
</script>

<template>
    <Head title="Blog" />

    <div class="min-h-screen bg-slate-100 py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-4 lg:px-8">
            <aside class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:sticky lg:top-6 lg:col-span-1 lg:self-start">
                <h2 class="text-lg font-bold text-slate-900">Filter</h2>
                <input v-model="form.q" @input="applyFilters" type="text" placeholder="Search title/content..." class="w-full rounded-md border-slate-300" />
                <select v-model="form.category" @change="applyFilters" class="w-full rounded-md border-slate-300">
                    <option value="">All categories</option>
                    <option v-for="category in categories" :key="category.id" :value="category.slug">{{ category.name }}</option>
                </select>
                <select v-model="form.tag" @change="applyFilters" class="w-full rounded-md border-slate-300">
                    <option value="">All tags</option>
                    <option v-for="tag in tags" :key="tag.id" :value="tag.slug">{{ tag.name }}</option>
                </select>
                <select v-model="form.sort" @change="applyFilters" class="w-full rounded-md border-slate-300">
                    <option value="latest">Latest</option>
                    <option value="popular">Popular</option>
                </select>

                <div class="border-t border-slate-200 pt-3">
                    <h3 class="text-sm font-bold uppercase tracking-[0.18em] text-slate-600">Popular</h3>
                    <div class="mt-2 space-y-2">
                        <Link v-for="post in popularPosts" :key="post.id" :href="route('blog.show', post.slug)" class="block rounded-md bg-slate-50 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            {{ post.title }}
                        </Link>
                    </div>
                </div>
            </aside>

            <section class="space-y-4 lg:col-span-3">
                <div class="rounded-2xl border border-slate-200 bg-white px-6 py-4 shadow-sm">
                    <h1 class="text-2xl font-black tracking-tight text-slate-900">Latest Articles</h1>
                    <p class="text-sm text-slate-500">Cari artikel berdasarkan judul, konten, kategori, tag, dan popularitas.</p>
                </div>

                <article v-for="post in posts.data" :key="post.id" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">{{ post.category?.name ?? 'No category' }}</p>
                    <h2 class="mt-2 text-2xl font-black text-slate-900">
                        <Link :href="route('blog.show', post.slug)" class="hover:text-indigo-700">{{ post.title }}</Link>
                    </h2>
                    <p class="mt-3 text-slate-600">{{ post.excerpt || 'Tanpa ringkasan.' }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span v-for="tag in post.tags" :key="tag.id" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">#{{ tag.name }}</span>
                    </div>
                    <div class="mt-4 text-xs text-slate-500">
                        {{ post.user?.name }} · views {{ post.view_count }} · likes {{ post.likes_count }} · comments {{ post.comments_count }}
                    </div>
                </article>

                <p v-if="posts.data.length === 0" class="rounded-xl border border-slate-200 bg-white px-5 py-8 text-sm text-slate-500">No article found.</p>
            </section>
        </div>
    </div>
</template>
