<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <header class="topbar">
        <span class="brand" aria-label="nthniel">n.</span>
        <nav class="topbar-links" aria-label="Sections">
            <a class="hide-sm" href="#skills">Skills</a>
            <a class="hide-sm" href="#projects">Projects</a>
            <a href="#contact">Contact</a>
            <!-- Signed in? Go to the dashboard. Otherwise, sign in. -->
            <Link
                v-if="$page.props.auth.user"
                class="owner-link"
                href="/dashboard"
            >
                Dashboard
            </Link>
            <Link v-else class="owner-link" href="/login">Log in</Link>
        </nav>
    </header>
</template>
