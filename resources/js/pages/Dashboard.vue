<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    ExternalLink,
    FolderKanban,
    Mail,
    MailOpen,
} from '@lucide/vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

interface DashboardStats {
    projects: number;
    messages: number;
    unread_messages: number;
}

interface RecentMessage {
    id: number;
    name: string;
    email: string;
    subject: string;
    read_at: string | null;
    created_at: string;
}

defineProps<{
    stats: DashboardStats;
    recentMessages: RecentMessage[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

const formatDate = (dateString: string): string => {
    return new Date(dateString).toLocaleString(undefined, {
        month: 'short',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
                    <p class="text-sm text-muted-foreground">
                        Live overview of your portfolio projects and contact
                        inquiries.
                    </p>
                </div>

                <a
                    href="/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 rounded-md border border-neutral-300 bg-white px-3.5 py-2 text-sm font-medium text-neutral-900 hover:bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 dark:hover:bg-neutral-800"
                >
                    View Live Portfolio
                    <ExternalLink class="h-4 w-4" />
                </a>
            </div>

            <!-- Live MySQL Stat Cards -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <Link
                    href="/projects"
                    class="group rounded-xl border border-neutral-200 bg-white p-5 shadow-sm transition-colors hover:border-neutral-400 dark:border-neutral-800 dark:bg-neutral-950 dark:hover:border-neutral-600"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-muted-foreground">
                            Total Projects
                        </span>
                        <FolderKanban class="h-4 w-4 text-muted-foreground" />
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight">
                        {{ stats.projects }}
                    </p>
                    <p
                        class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-muted-foreground group-hover:text-foreground"
                    >
                        Manage projects
                        <ArrowRight class="h-3.5 w-3.5" />
                    </p>
                </Link>

                <Link
                    href="/messages"
                    class="group rounded-xl border border-neutral-200 bg-white p-5 shadow-sm transition-colors hover:border-neutral-400 dark:border-neutral-800 dark:bg-neutral-950 dark:hover:border-neutral-600"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-muted-foreground">
                            Total Messages
                        </span>
                        <Mail class="h-4 w-4 text-muted-foreground" />
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight">
                        {{ stats.messages }}
                    </p>
                    <p
                        class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-muted-foreground group-hover:text-foreground"
                    >
                        Open inbox
                        <ArrowRight class="h-3.5 w-3.5" />
                    </p>
                </Link>

                <Link
                    href="/messages"
                    :class="[
                        'group rounded-xl border p-5 shadow-sm transition-colors sm:col-span-2 lg:col-span-1',
                        stats.unread_messages > 0
                            ? 'border-neutral-400 bg-neutral-50 hover:border-neutral-600 dark:border-neutral-600 dark:bg-neutral-900 dark:hover:border-neutral-400'
                            : 'border-neutral-200 bg-white hover:border-neutral-400 dark:border-neutral-800 dark:bg-neutral-950 dark:hover:border-neutral-600',
                    ]"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-muted-foreground">
                            Unread Messages
                        </span>
                        <MailOpen
                            v-if="stats.unread_messages === 0"
                            class="h-4 w-4 text-muted-foreground"
                        />
                        <Mail v-else class="h-4 w-4 text-foreground" />
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight">
                        {{ stats.unread_messages }}
                    </p>
                    <p
                        class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-muted-foreground group-hover:text-foreground"
                    >
                        {{
                            stats.unread_messages > 0
                                ? 'Review new inquiries'
                                : 'All caught up'
                        }}
                        <ArrowRight class="h-3.5 w-3.5" />
                    </p>
                </Link>
            </div>

            <!-- Quick Actions -->
            <section
                class="flex flex-wrap items-center gap-3 rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-950"
            >
                <span class="mr-2 text-sm font-semibold">Quick Actions:</span>
                <Link
                    href="/projects"
                    class="rounded-md bg-neutral-900 px-4 py-2 text-xs font-medium text-white hover:bg-neutral-800 dark:bg-neutral-100 dark:text-neutral-900 dark:hover:bg-neutral-200"
                >
                    Add or Edit Projects
                </Link>
                <Link
                    href="/messages"
                    class="rounded-md border border-neutral-300 px-4 py-2 text-xs font-medium hover:bg-neutral-100 dark:border-neutral-700 dark:hover:bg-neutral-800"
                >
                    Check Messages Inbox
                </Link>
            </section>

            <!-- Recent Inquiries Preview -->
            <section
                class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-950"
            >
                <div
                    class="flex items-center justify-between border-b border-neutral-200 px-5 py-4 dark:border-neutral-800"
                >
                    <h2 class="text-base font-semibold">Recent Inquiries</h2>
                    <Link
                        href="/messages"
                        class="text-xs font-medium underline underline-offset-4 hover:text-muted-foreground"
                    >
                        View all
                    </Link>
                </div>

                <div
                    v-if="recentMessages.length === 0"
                    class="p-8 text-center text-sm text-muted-foreground"
                >
                    No messages yet. Contact form submissions will appear here.
                </div>

                <ul
                    v-else
                    class="divide-y divide-neutral-200 dark:divide-neutral-800"
                >
                    <li
                        v-for="msg in recentMessages"
                        :key="msg.id"
                        class="flex flex-wrap items-center justify-between gap-3 px-5 py-4"
                    >
                        <div class="min-w-0 space-y-0.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    v-if="!msg.read_at"
                                    class="rounded-full bg-neutral-900 px-2 py-0.5 text-[10px] font-semibold text-white dark:bg-neutral-100 dark:text-neutral-900"
                                >
                                    New
                                </span>
                                <p class="truncate text-sm font-medium">
                                    {{ msg.subject }}
                                </p>
                            </div>
                            <p class="truncate text-xs text-muted-foreground">
                                {{ msg.name }} · {{ msg.email }}
                            </p>
                        </div>

                        <span class="shrink-0 text-xs text-muted-foreground">
                            {{ formatDate(msg.created_at) }}
                        </span>
                    </li>
                </ul>
            </section>
        </div>
    </AppLayout>
</template>