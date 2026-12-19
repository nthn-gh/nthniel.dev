<script setup lang="ts">
// Skills are kept directly in Vue — edit this list to update the page.
const skillGroups = [
    {
        title: 'Frontend',
        skills: ['HTML', 'CSS', 'JavaScript', 'TypeScript', 'Vue', 'Tailwind CSS'],
    },
    {
        title: 'Backend',
        skills: ['PHP', 'Laravel', 'Node.js', 'SQLite', 'MySQL', 'REST APIs'],
    },
    {
        title: 'Tools',
        skills: ['Git & GitHub', 'Electron', 'VS Code', 'Figma', 'Lua (Roblox)'],
    },
];
</script>

<template>
    <section id="skills" class="section" aria-labelledby="skills-title">
        <h2 id="skills-title" class="section-title">Skills</h2>
        <div class="section-body skill-groups">
            <div
                v-for="group in skillGroups"
                :key="group.title"
                class="skill-group"
            >
                <h3>{{ group.title }}</h3>
                <ul class="skill-list">
                    <li v-for="skill in group.skills" :key="skill">
                        {{ skill }}
                    </li>
                </ul>
            </div>
        </div>
    </section>
</template>
