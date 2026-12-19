<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ContactSection from '@/components/portfolio/ContactSection.vue';
import PortfolioFooter from '@/components/portfolio/PortfolioFooter.vue';
import PortfolioHeader from '@/components/portfolio/PortfolioHeader.vue';
import ProfileSection from '@/components/portfolio/ProfileSection.vue';
import ProjectsSection from '@/components/portfolio/ProjectsSection.vue';
import SkillsSection from '@/components/portfolio/SkillsSection.vue';
import type { Project } from '@/types';
import '../../css/portfolio.css';

// "projects" comes from PortfolioController@index (latest saved projects)
defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <Head title="Nathaniel Abarca">
        <meta
            name="description"
            content="Nathaniel Abarca — university student and full-stack developer."
        />
    </Head>

    <!-- "dark" makes FormKit's dark: classes apply on this always-dark page -->
    <div class="portfolio dark">
        <a class="skip-link" href="#main">Skip to content</a>
        <div class="page-frame">
            <div class="frame">
                <PortfolioHeader />
                <ProfileSection />
                <SkillsSection />
                <ProjectsSection :projects="projects" />
                <ContactSection />
                <PortfolioFooter />
            </div>
        </div>
    </div>
</template>
