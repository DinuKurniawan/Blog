<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const menuOpen = ref(false);
</script>

<template>
    <div class="min-h-screen bg-slate-100">
        <div class="flex min-h-screen">
            <aside class="hidden w-72 shrink-0 border-r border-slate-200/80 bg-white/90 backdrop-blur lg:flex lg:flex-col">
                <div class="border-b border-slate-200 px-6 py-5">
                    <Link :href="route('dashboard')">
                        <ApplicationLogo class="scale-90" />
                    </Link>
                </div>

                <nav class="flex-1 space-y-1 px-4 py-4">
                    <Link :href="route('dashboard')" class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100/90" :class="{ 'bg-gradient-to-r from-indigo-500 to-cyan-500 text-white shadow-md shadow-indigo-500/30': route().current('dashboard') }">Dashboard</Link>
                    <Link :href="route('posts.index')" class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100/90" :class="{ 'bg-gradient-to-r from-indigo-500 to-cyan-500 text-white shadow-md shadow-indigo-500/30': route().current('posts.*') }">Posts</Link>
                    <Link :href="route('blog.index')" class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100/90" :class="{ 'bg-gradient-to-r from-indigo-500 to-cyan-500 text-white shadow-md shadow-indigo-500/30': route().current('blog.*') }">Blog</Link>
                    <Link v-if="$page.props.auth.user?.role === 'admin'" :href="route('categories.index')" class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100/90" :class="{ 'bg-gradient-to-r from-indigo-500 to-cyan-500 text-white shadow-md shadow-indigo-500/30': route().current('categories.*') }">Categories</Link>
                    <Link v-if="$page.props.auth.user?.role === 'admin'" :href="route('tags.index')" class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100/90" :class="{ 'bg-gradient-to-r from-indigo-500 to-cyan-500 text-white shadow-md shadow-indigo-500/30': route().current('tags.*') }">Tags</Link>
                    <Link v-if="$page.props.auth.user?.role === 'admin'" :href="route('admin.users.index')" class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100/90" :class="{ 'bg-gradient-to-r from-indigo-500 to-cyan-500 text-white shadow-md shadow-indigo-500/30': route().current('admin.users.*') }">Users</Link>
                    <Link :href="route('profile.edit')" class="block rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100/90" :class="{ 'bg-gradient-to-r from-indigo-500 to-cyan-500 text-white shadow-md shadow-indigo-500/30': route().current('profile.*') }">Profile</Link>
                </nav>

                <div class="border-t border-slate-200 px-4 py-4">
                    <p class="text-sm font-semibold text-slate-800">{{ $page.props.auth.user.name }}</p>
                    <p class="mb-3 text-xs text-slate-500">{{ $page.props.auth.user.email }}</p>
                    <Link :href="route('logout')" method="post" as="button" class="w-full rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                        Log Out
                    </Link>
                </div>
            </aside>

            <div class="flex-1">
                <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur lg:hidden">
                    <div class="flex items-center justify-between px-4 py-3 sm:px-6">
                        <Link :href="route('dashboard')">
                            <ApplicationLogo class="scale-75" />
                        </Link>
                        <button @click="menuOpen = !menuOpen" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm">
                            Menu
                        </button>
                    </div>
                    <div v-if="menuOpen" class="space-y-1 border-t border-slate-200 px-3 py-3">
                        <Link :href="route('dashboard')" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Dashboard</Link>
                        <Link :href="route('posts.index')" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Posts</Link>
                        <Link :href="route('blog.index')" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Blog</Link>
                        <Link v-if="$page.props.auth.user?.role === 'admin'" :href="route('categories.index')" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Categories</Link>
                        <Link v-if="$page.props.auth.user?.role === 'admin'" :href="route('tags.index')" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Tags</Link>
                        <Link v-if="$page.props.auth.user?.role === 'admin'" :href="route('admin.users.index')" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Users</Link>
                        <Link :href="route('profile.edit')" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Profile</Link>
                        <Link :href="route('logout')" method="post" as="button" class="mt-2 block w-full rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700">Log Out</Link>
                    </div>
                </header>

                <header v-if="$slots.header" class="border-b border-slate-200/90 bg-white/80 backdrop-blur">
                    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-5 sm:px-6 lg:px-8">
                        <slot name="header" />
                    </div>
                </header>

                <main class="pb-10">
                    <div v-if="$page.props.flash?.success" class="mx-auto mt-4 max-w-7xl rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ $page.props.flash.success }}
                    </div>
                    <div v-if="$page.props.flash?.error" class="mx-auto mt-4 max-w-7xl rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ $page.props.flash.error }}
                    </div>
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>
