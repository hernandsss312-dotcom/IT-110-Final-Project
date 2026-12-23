<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Mail, MailOpen, Trash2 } from '@lucide/vue';
import { computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

interface Message {
    id: number;
    name: string;
    email: string;
    subject: string;
    message: string;
    read_at: string | null;
    created_at: string;
}

const props = defineProps<{
    messages: Message[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Messages',
        href: '/messages',
    },
];

const unreadCount = computed(
    () => props.messages.filter((msg) => !msg.read_at).length,
);

const formatDate = (dateString: string): string => {
    return new Date(dateString).toLocaleString(undefined, {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    });
};

const toggleRead = (id: number) => {
    router.patch(`/messages/${id}/read`, {}, { preserveScroll: true });
};

const deleteMessage = (id: number) => {
    if (!confirm('Delete this message permanently?')) {
        return;
    }

    router.delete(`/messages/${id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Messages" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Messages</h1>
                    <p class="text-sm text-muted-foreground">
                        Inquiries submitted through your portfolio contact form.
                    </p>
                </div>

                <span
                    class="rounded-full border border-neutral-200 bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300"
                >
                    {{ unreadCount }} unread · {{ messages.length }} total
                </span>
            </div>

            <div
                v-if="messages.length === 0"
                class="rounded-xl border border-dashed border-neutral-300 p-10 text-center text-sm text-muted-foreground dark:border-neutral-700"
            >
                No messages yet. Submissions from your homepage contact form
                will appear here.
            </div>

            <div v-else class="space-y-4">
                <article
                    v-for="msg in messages"
                    :key="msg.id"
                    :class="[
                        'rounded-xl border p-5 shadow-sm transition-colors',
                        msg.read_at
                            ? 'border-neutral-200 bg-white dark:border-neutral-800 dark:bg-neutral-950'
                            : 'border-neutral-400 bg-neutral-50 dark:border-neutral-600 dark:bg-neutral-900',
                    ]"
                >
                    <div
                        class="flex flex-wrap items-start justify-between gap-4"
                    >
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    v-if="!msg.read_at"
                                    class="rounded-full bg-neutral-900 px-2 py-0.5 text-[11px] font-semibold text-white dark:bg-neutral-100 dark:text-neutral-900"
                                >
                                    New
                                </span>
                                <h2 class="text-base font-semibold">
                                    {{ msg.subject }}
                                </h2>
                            </div>

                            <p class="text-xs text-muted-foreground">
                                From
                                <span class="font-medium text-foreground">{{
                                    msg.name
                                }}</span>
                                (
                                <a
                                    :href="`mailto:${msg.email}?subject=Re: ${encodeURIComponent(msg.subject)}`"
                                    class="underline underline-offset-2 hover:text-foreground"
                                >
                                    {{ msg.email }}
                                </a>
                                ) · {{ formatDate(msg.created_at) }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-md border border-neutral-300 px-3 py-1.5 text-xs font-medium hover:bg-neutral-100 dark:border-neutral-700 dark:hover:bg-neutral-800"
                                @click="toggleRead(msg.id)"
                            >
                                <MailOpen v-if="!msg.read_at" class="h-3.5 w-3.5" />
                                <Mail v-else class="h-3.5 w-3.5" />
                                {{ msg.read_at ? 'Mark Unread' : 'Mark Read' }}
                            </button>

                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 dark:border-red-900/60 dark:text-red-400 dark:hover:bg-red-950/50"
                                @click="deleteMessage(msg.id)"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                Delete
                            </button>
                        </div>
                    </div>

                    <p
                        class="mt-4 whitespace-pre-wrap border-t border-neutral-200 pt-3 text-sm text-neutral-700 dark:border-neutral-800 dark:text-neutral-300"
                    >
                        {{ msg.message }}
                    </p>
                </article>
            </div>
        </div>
    </AppLayout>
</template>