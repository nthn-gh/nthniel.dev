<script setup lang="ts">
import { clearErrors, setErrors } from '@formkit/vue';
import { Head, router } from '@inertiajs/vue3';
import { ExternalLink, Pencil, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import type { Project } from '@/types';

// Breadcrumb at the top of the page
defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manage Projects', href: '/projects' }],
    },
});

// The projects list comes from ProjectController@index
defineProps<{
    projects: Project[];
}>();

// The values inside the form
const form = ref({
    title: '',
    description: '',
    category: '',
    project_url: '',
});

// null = we are adding a new project, a number = we are editing that project
const editingId = ref<number | null>(null);

// true while the form is being sent (stops double clicks)
const saving = ref(false);

const categories = ['Web App', 'Desktop App', 'Mobile App', 'Game', 'Other'];

// Runs when the form is submitted
function saveProject() {
    saving.value = true;

    if (editingId.value === null) {
        // ADD: send the form to ProjectController@store
        router.post('/projects', form.value, {
            preserveScroll: true,
            onSuccess: () => clearForm(),
            onError: (errors) => setErrors('project-form', [], errors),
            onFinish: () => (saving.value = false),
        });
    } else {
        // EDIT: send the form to ProjectController@update
        router.put('/projects/' + editingId.value, form.value, {
            preserveScroll: true,
            onSuccess: () => clearForm(),
            onError: (errors) => setErrors('project-form', [], errors),
            onFinish: () => (saving.value = false),
        });
    }
}

// Put the project's details into the form so we can edit them
function editProject(project: Project) {
    editingId.value = project.id;
    form.value = {
        title: project.title,
        description: project.description ?? '',
        category: project.category ?? '',
        project_url: project.project_url ?? '',
    };
    window.scrollTo(0, 0);
}

// Empty the form and go back to "Add" mode
function clearForm() {
    editingId.value = null;
    form.value = {
        title: '',
        description: '',
        category: '',
        project_url: '',
    };
    clearErrors('project-form');
}

// Delete a project (asks first)
function deleteProject(project: Project) {
    if (confirm('Delete "' + project.title + '"?')) {
        // If we were editing this project, empty the form too
        if (editingId.value === project.id) {
            clearForm();
        }

        router.delete('/projects/' + project.id, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <Heading
            title="Manage Projects"
            description="Add, edit, and delete the projects shown on your public portfolio."
        />

        <div class="grid items-start gap-6 lg:grid-cols-[380px_minmax(0,1fr)]">
            <!-- Add / Edit form -->
            <Card class="lg:sticky lg:top-4">
                <CardHeader>
                    <CardTitle>
                        {{ editingId === null ? 'Add Project' : 'Edit Project' }}
                    </CardTitle>
                    <CardDescription>
                        {{
                            editingId === null
                                ? 'Fill in the details, then save.'
                                : 'Change the details, then save your changes.'
                        }}
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <FormKit
                        id="project-form"
                        v-model="form"
                        type="form"
                        :actions="false"
                        @submit="saveProject"
                    >
                        <FormKit
                            type="text"
                            name="title"
                            label="Title"
                            placeholder="e.g. PrintShop POS Pro"
                            validation="required|length:0,120"
                        />
                        <FormKit
                            type="textarea"
                            name="description"
                            label="Description"
                            placeholder="What does it do?"
                            validation="length:0,1000"
                        />
                        <FormKit
                            type="select"
                            name="category"
                            label="Category"
                            placeholder="Choose a category"
                            :options="categories"
                        />
                        <FormKit
                            type="url"
                            name="project_url"
                            label="Project link"
                            placeholder="https://"
                            validation="url"
                            help="Optional. GitHub repo or live site."
                        />

                        <div class="flex flex-wrap items-center gap-2">
                            <FormKit
                                type="submit"
                                :disabled="saving"
                                :label="
                                    editingId === null
                                        ? 'Add project'
                                        : 'Save changes'
                                "
                            />
                            <Button
                                v-if="editingId !== null"
                                type="button"
                                variant="outline"
                                @click="clearForm"
                            >
                                Cancel
                            </Button>
                        </div>
                    </FormKit>
                </CardContent>
            </Card>

            <!-- Saved projects -->
            <Card>
                <CardHeader>
                    <CardTitle>Saved projects ({{ projects.length }})</CardTitle>
                    <CardDescription>Newest first — the same order as the portfolio.</CardDescription>
                </CardHeader>
                <CardContent>
                    <p
                        v-if="projects.length === 0"
                        class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                    >
                        No projects yet. Add your first one with the form.
                    </p>

                    <ul v-else class="divide-y">
                        <li
                            v-for="project in projects"
                            :key="project.id"
                            class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-start sm:justify-between"
                            :class="{ 'rounded-md bg-muted/60 px-3': editingId === project.id }"
                        >
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-medium break-words">{{ project.title }}</h3>
                                    <Badge v-if="project.category" variant="secondary">
                                        {{ project.category }}
                                    </Badge>
                                </div>
                                <p
                                    v-if="project.description"
                                    class="mt-1 text-sm break-words text-muted-foreground"
                                >
                                    {{ project.description }}
                                </p>
                                <a
                                    v-if="project.project_url"
                                    :href="project.project_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-1 inline-flex items-center gap-1 text-sm break-all underline underline-offset-4"
                                >
                                    {{ project.project_url }}
                                    <ExternalLink class="size-3.5 shrink-0" />
                                </a>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <Button
                                    size="sm"
                                    variant="outline"
                                    @click="editProject(project)"
                                >
                                    <Pencil /> Edit
                                </Button>
                                <Button
                                    size="sm"
                                    variant="destructive"
                                    @click="deleteProject(project)"
                                >
                                    <Trash2 /> Delete
                                </Button>
                            </div>
                        </li>
                    </ul>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
