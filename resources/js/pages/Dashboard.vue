<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});
</script>

<template>
    <Head title="Dashboard" />
    <div class="flex flex-1 flex-col gap-6 p-6">
        <div>
            <h1 class="text-2xl font-bold">Portfolio Dashboard</h1>
            <p class="mt-1 text-sm text-muted-foreground">Welcome back. Manage your public portfolio.</p>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <section class="rounded-xl border border-border bg-card p-6">
                <h2 class="text-lg font-semibold">Manage Projects</h2>
                <p class="mt-2 text-sm text-muted-foreground">Review and maintain the projects shown on your portfolio.</p>
                <Link href="/manage-projects" class="mt-5 inline-flex rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground">Manage Projects</Link>
            </section>
            <section class="rounded-xl border border-border bg-card p-6">
                <h2 class="text-lg font-semibold">Public Portfolio</h2>
                <p class="mt-2 text-sm text-muted-foreground">See the website as visitors see it.</p>
                <Link href="/" class="mt-5 inline-flex rounded-md border border-border px-4 py-2 text-sm font-medium">View Portfolio</Link>
            </section>
        </div>
    </div>
</template>
