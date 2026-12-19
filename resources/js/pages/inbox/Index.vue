<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Check, Mail } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import type { Message } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Inbox', href: '/inbox' }],
    },
});

// The messages come from MessageController@index
defineProps<{
    messages: Message[];
}>();

// Send a PATCH request to MessageController@markAsRead
function markAsRead(message: Message) {
    router.patch('/inbox/' + message.id + '/read', {}, { preserveScroll: true });
}

// Show the date in a readable way
function formatDate(value: string) {
    return new Date(value).toLocaleString();
}
</script>

<template>
    <Head title="Inbox" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <Heading
            title="Inbox"
            description="Messages from your portfolio contact form."
        />

        <p
            v-if="messages.length === 0"
            class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
        >
            No messages yet.
        </p>

        <div v-else class="flex flex-col gap-3">
            <Card
                v-for="message in messages"
                :key="message.id"
                :class="{ 'border-primary/40': message.read_at === null }"
            >
                <CardContent class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-medium break-words">{{ message.name }}</span>
                                <Badge v-if="message.read_at === null">New</Badge>
                                <Badge v-else variant="secondary">Read</Badge>
                            </div>
                            <a
                                :href="'mailto:' + message.email"
                                class="text-sm break-all text-muted-foreground underline underline-offset-4"
                            >
                                {{ message.email }}
                            </a>
                        </div>
                        <span class="text-xs text-muted-foreground">
                            {{ formatDate(message.created_at) }}
                        </span>
                    </div>

                    <p class="text-sm break-words whitespace-pre-line">{{ message.message }}</p>

                    <div class="flex flex-wrap gap-2">
                        <Button
                            v-if="message.read_at === null"
                            size="sm"
                            @click="markAsRead(message)"
                        >
                            <Check /> Mark as read
                        </Button>
                        <Button size="sm" variant="outline" as-child>
                            <a :href="'mailto:' + message.email"><Mail /> Reply</a>
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
