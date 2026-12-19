<script setup lang="ts">
import type { Project } from '@/types';

// Projects come from the database (managed in the dashboard).
defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <section id="projects" class="section" aria-labelledby="projects-title">
        <h2 id="projects-title" class="section-title">Projects</h2>
        <div class="section-body">
            <ol v-if="projects.length" class="project-list">
                <li
                    v-for="project in projects"
                    :key="project.id"
                    class="project-item"
                >
                    <div>
                        <h3 class="project-title">{{ project.title }}</h3>
                        <span v-if="project.category" class="project-category">
                            {{ project.category }}
                        </span>
                        <p
                            v-if="project.description"
                            class="project-description"
                        >
                            {{ project.description }}
                        </p>
                        <a
                            v-if="project.project_url"
                            class="project-link"
                            :href="project.project_url"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            View project ↗
                        </a>
                    </div>
                </li>
            </ol>
            <p v-else class="empty">No projects yet — check back soon.</p>
        </div>
    </section>
</template>
