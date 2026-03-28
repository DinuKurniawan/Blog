<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-slate-950 px-4 py-10"
    >
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-28 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-indigo-500/30 blur-3xl" />
            <div class="absolute -bottom-20 right-0 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl" />
        </div>

        <div class="relative">
            <Link href="/">
                <ApplicationLogo class="scale-110" />
            </Link>
        </div>

        <div class="relative mt-8 w-full max-w-md overflow-hidden rounded-3xl border border-slate-700/80 bg-slate-900/90 px-7 py-7 text-slate-100 shadow-2xl shadow-indigo-900/30 backdrop-blur">
            <slot />
        </div>
    </div>
</template>
