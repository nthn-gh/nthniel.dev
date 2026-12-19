<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ExternalLink, FolderKanban, Inbox, Mail } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import type { Project } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: '/dashboard' }],
    },
});

// These come from DashboardController@index.
// stats is null when the user is not the portfolio owner.
defineProps<{
    stats: { projects: number; messages: number; unread: number } | null;
    latestProjects?: Project[];
}>();
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <Heading
            :title="'Hi, ' + $page.props.auth.user.name + '!'"
            :description="
                stats
                    ? 'Here is a quick look at your portfolio.'
                    : 'You are signed in, but only the portfolio owner can manage projects.'
            "
        />

        <template v-if="stats">
            <div class="grid gap-4 sm:grid-cols-3">
                <Card>
                    <CardHeader>
                        <CardDescription class="flex items-center gap-2">
                            <FolderKanban class="size-4" /> Projects
                        </CardDescription>
                        <CardTitle class="text-3xl">{{ stats.projects }}</CardTitle>
                    </CardHeader>
                </Card>
                <Card>
                    <CardHeader>
                        <CardDescription class="flex items-center gap-2">
                            <Inbox class="size-4" /> Messages
                        </CardDescription>
                        <CardTitle class="text-3xl">{{ stats.messages }}</CardTitle>
                    </CardHeader>
                </Card>
                <Card>
                    <CardHeader>
                        <CardDescription class="flex items-center gap-2">
                            <Mail class="size-4" /> Unread
                        </CardDescription>
                        <CardTitle class="text-3xl">{{ stats.unread }}</CardTitle>
                    </CardHeader>
                </Card>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Latest projects</CardTitle>
                    <CardDescription>The newest items on your public portfolio.</CardDescription>
                </CardHeader>
                <CardContent class="flex flex-col gap-4">
                    <ul v-if="latestProjects?.length" class="divide-y">
                        <li
                            v-for="project in latestProjects"
                            :key="project.id"
                            class="py-3 first:pt-0"
                        >
                            <p class="font-medium">{{ project.title }}</p>
                            <p class="text-sm text-muted-foreground">
                                {{ project.category ?? 'No category' }}
                            </p>
                        </li>
                    </ul>
                    <p v-else class="text-sm text-muted-foreground">No projects yet.</p>

                    <div class="flex flex-wrap gap-2">
                        <Button as-child>
                            <Link href="/projects">Manage Projects</Link>
                        </Button>
                        <Button variant="outline" as-child>
                            <a href="/" target="_blank">
                                View portfolio <ExternalLink />
                            </a>
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </template>

        <Card v-else>
            <CardContent>
                <Button variant="outline" as-child>
                    <a href="/">Back to the portfolio</a>
                </Button>
            </CardContent>
        </Card>
    </div>
</template>
