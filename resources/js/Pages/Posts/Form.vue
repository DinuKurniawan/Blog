<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    post: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        required: true,
    },
    tags: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    title: props.post?.title ?? '',
    slug: props.post?.slug ?? '',
    category_id: props.post?.category_id ?? '',
    excerpt: props.post?.excerpt ?? '',
    content: props.post?.content ?? '',
    status: props.post?.is_published ? 'published' : props.post?.scheduled_at ? 'scheduled' : 'draft',
    scheduled_at: props.post?.scheduled_at ? props.post.scheduled_at.slice(0, 16) : '',
    meta_title: props.post?.meta_title ?? '',
    meta_description: props.post?.meta_description ?? '',
    tag_ids: props.post?.tag_ids ?? [],
    thumbnail: null,
});

const submit = () => {
    if (props.post) {
        form.put(route('posts.update', props.post.id), {
            forceFormData: true,
        });
        return;
    }

    form.post(route('posts.store'), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head :title="post ? 'Edit Post' : 'Create Post'" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                {{ post ? 'Edit Post' : 'Create Post' }}
            </h2>
        </template>

        <section class="mx-auto mt-6 max-w-5xl px-4 sm:px-6 lg:px-8">
            <form @submit.prevent="submit" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <InputLabel for="title" value="Title" />
                        <TextInput id="title" v-model="form.title" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="form.errors.title" />
                    </div>

                    <div>
                        <InputLabel for="slug" value="Slug" />
                        <TextInput id="slug" v-model="form.slug" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="form.errors.slug" />
                    </div>

                    <div>
                        <InputLabel for="category_id" value="Category" />
                        <select id="category_id" v-model="form.category_id" class="mt-1 w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">No category</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.category_id" />
                    </div>

                    <div class="md:col-span-2">
                        <InputLabel for="excerpt" value="Excerpt" />
                        <textarea id="excerpt" v-model="form.excerpt" rows="3" class="mt-1 w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        <InputError class="mt-2" :message="form.errors.excerpt" />
                    </div>

                    <div class="md:col-span-2">
                        <InputLabel for="content" value="Content" />
                        <textarea id="content" v-model="form.content" rows="12" class="mt-1 w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        <InputError class="mt-2" :message="form.errors.content" />
                    </div>

                    <div>
                        <InputLabel for="status" value="Status" />
                        <select id="status" v-model="form.status" class="mt-1 w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="draft">Draft</option>
                            <option value="published">Publish now</option>
                            <option value="scheduled">Schedule</option>
                        </select>
                    </div>

                    <div>
                        <InputLabel for="scheduled_at" value="Scheduled At" />
                        <TextInput id="scheduled_at" type="datetime-local" v-model="form.scheduled_at" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="form.errors.scheduled_at" />
                    </div>

                    <div class="md:col-span-2">
                        <InputLabel for="thumbnail" value="Thumbnail (jpg/png)" />
                        <input id="thumbnail" type="file" accept=".jpg,.jpeg,.png" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700" @input="form.thumbnail = $event.target.files[0]" />
                        <InputError class="mt-2" :message="form.errors.thumbnail" />
                    </div>

                    <div>
                        <InputLabel for="meta_title" value="Meta Title" />
                        <TextInput id="meta_title" v-model="form.meta_title" class="mt-1 block w-full" />
                    </div>

                    <div>
                        <InputLabel for="meta_description" value="Meta Description" />
                        <TextInput id="meta_description" v-model="form.meta_description" class="mt-1 block w-full" />
                    </div>

                    <div class="md:col-span-2">
                        <InputLabel value="Tags" />
                        <div class="mt-2 flex flex-wrap gap-2">
                            <label v-for="tag in tags" :key="tag.id" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-sm text-slate-700">
                                <input type="checkbox" :value="tag.id" v-model="form.tag_ids" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                                <span>{{ tag.name }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <PrimaryButton :disabled="form.processing">{{ post ? 'Update Post' : 'Create Post' }}</PrimaryButton>
                </div>
            </form>
        </section>
    </AuthenticatedLayout>
</template>
