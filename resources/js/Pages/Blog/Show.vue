<script setup>
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    post: {
        type: Object,
        required: true,
    },
    canComment: {
        type: Boolean,
        required: true,
    },
    canLike: {
        type: Boolean,
        required: true,
    },
    liked: {
        type: Boolean,
        required: true,
    },
});

const form = useForm({
    content: '',
    parent_id: null,
});

const submitComment = () => {
    form.post(route('comments.store', props.post.id), {
        onSuccess: () => form.reset('content', 'parent_id'),
    });
};
</script>

<template>
    <Head :title="post.meta_title || post.title" />

    <div class="min-h-screen bg-slate-100 py-8">
        <article class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">{{ post.category?.name ?? 'No category' }}</p>
            <h1 class="mt-2 text-3xl font-black text-slate-900">{{ post.title }}</h1>
            <p class="mt-3 text-slate-600">{{ post.excerpt }}</p>

            <div class="mt-5 flex flex-wrap gap-2">
                <span v-for="tag in post.tags" :key="tag.id" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">#{{ tag.name }}</span>
            </div>

            <div class="prose prose-slate mt-8 max-w-none whitespace-pre-line">{{ post.content }}</div>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <Link v-if="canLike" :href="route('likes.toggle', post.id)" method="post" as="button">
                    <PrimaryButton>{{ liked ? 'Unlike' : 'Like' }} ({{ post.likes.length }})</PrimaryButton>
                </Link>
                <span class="text-sm text-slate-500">Views: {{ post.view_count }}</span>
            </div>
        </article>

        <section class="mx-auto mt-6 max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-xl font-bold text-slate-900">Comments</h2>
            <form v-if="canComment" @submit.prevent="submitComment" class="mt-4 space-y-3">
                <textarea v-model="form.content" rows="4" class="w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Write your comment..." />
                <PrimaryButton :disabled="form.processing">Send Comment</PrimaryButton>
            </form>

            <div class="mt-6 space-y-4">
                <article v-for="comment in post.comments" :key="comment.id" class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-semibold text-slate-800">{{ comment.user?.name ?? 'Guest' }}</p>
                    <p class="mt-1 text-slate-700">{{ comment.content }}</p>
                    <div v-if="comment.replies?.length" class="mt-3 space-y-2 border-l border-slate-200 pl-4">
                        <div v-for="reply in comment.replies" :key="reply.id" class="rounded-lg bg-white p-3">
                            <p class="text-xs font-semibold text-slate-700">{{ reply.user?.name ?? 'Guest' }}</p>
                            <p class="text-sm text-slate-600">{{ reply.content }}</p>
                        </div>
                    </div>
                </article>
                <p v-if="post.comments.length === 0" class="text-sm text-slate-500">No comments yet.</p>
            </div>
        </section>
    </div>
</template>
