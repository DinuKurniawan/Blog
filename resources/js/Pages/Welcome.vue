<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    recentPosts: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Home" />

    <div class="relative min-h-screen overflow-hidden bg-slate-950 text-slate-100">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-indigo-500/30 blur-3xl" />
            <div class="absolute bottom-0 right-0 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl" />
        </div>

        <div class="relative mx-auto flex min-h-screen max-w-6xl flex-col px-6 py-10">
            <header class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-black tracking-tight">Blog</p>
                    <p class="text-xs uppercase tracking-[0.22em] text-slate-300">Modern Publishing Platform</p>
                </div>

                <nav class="flex items-center gap-3">
                    <Link :href="route('blog.index')" class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/20">
                        Explore Blog
                    </Link>
                    <template v-if="canLogin">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-200"
                        >
                            Dashboard
                        </Link>
                        <template v-else>
                            <Link :href="route('login')" class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/20">
                                Log in
                            </Link>
                            <Link v-if="canRegister" :href="route('register')" class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-200">
                                Register
                            </Link>
                        </template>
                    </template>
                </nav>
            </header>

            <main class="my-auto py-12">
                <section>
                    <p class="inline-flex rounded-full border border-cyan-300/30 bg-cyan-300/10 px-4 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-cyan-200">
                        Full-featured CMS
                    </p>
                    <h1 class="mt-5 text-4xl font-black leading-tight sm:text-5xl">
                        Bangun, kelola, dan publish konten profesional dengan cepat.
                    </h1>
                    <p class="mt-5 text-slate-300">
                        Fitur utama sudah lengkap: role admin/penulis, manajemen artikel, kategori/tag, komentar, like, view counter, scheduling, SEO basic, search/filter, dan dashboard admin.
                    </p>
                </section>
            </main>

            <section class="pb-10">
                <div class="mb-5 flex items-end justify-between">
                    <div>
                        <h2 class="text-2xl font-bold">Artikel Terbaru</h2>
                        <p class="text-sm text-slate-300">Konten yang sudah dipublish di blog utama.</p>
                    </div>
                    <Link :href="route('blog.index')" class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/20">
                        Lihat semua
                    </Link>
                </div>

                <div v-if="recentPosts.length" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article v-for="post in recentPosts" :key="post.id" class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-xs text-slate-300">
                            {{ post.category?.name ?? 'Uncategorized' }} · {{ new Date(post.published_at).toLocaleDateString('id-ID') }}
                        </p>
                        <h3 class="mt-2 line-clamp-2 text-lg font-bold text-white">{{ post.title }}</h3>
                        <p class="mt-2 line-clamp-3 text-sm text-slate-200">{{ post.excerpt || 'Klik untuk membaca artikel lengkap.' }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-xs text-slate-300">By {{ post.user?.name ?? 'Author' }}</span>
                            <Link :href="route('blog.show', post.slug)" class="text-sm font-semibold text-cyan-200 hover:text-cyan-100">
                                Baca →
                            </Link>
                        </div>
                    </article>
                </div>

                <div v-else class="rounded-2xl border border-white/10 bg-white/10 p-6 text-sm text-slate-300 backdrop-blur">
                    Belum ada artikel yang dipublish.
                </div>
            </section>
        </div>
    </div>
</template>
