<script setup lang="ts">
// My profile details are kept here in Vue (no database needed)
const profile = {
    firstName: 'Nathaniel',
    lastName: 'Abarca',
    role: ['University Student', 'Full-Stack Developer'],
    photo: '/images/profile-cutout.png',
};

const links = [
    {
        label: 'TikTok',
        handle: '@nthndev10',
        url: 'https://www.tiktok.com/@nthndev10',
        icon: '/images/tiktok.svg',
        invert: true,
    },
    {
        label: 'Reddit',
        handle: 'NathanXSchmidt',
        url: 'https://www.reddit.com/user/NathanXSchmidt/',
        icon: '/images/reddit.svg',
        invert: false,
    },
];

const email = 'nthnabrca@gmail.com';
</script>

<template>
    <main id="main" class="main-grid">
        <section class="identity" aria-labelledby="name">
            <h1 id="name">
                <span>{{ profile.firstName }}</span>
                <span>{{ profile.lastName }}.</span>
            </h1>

            <div class="identity-bottom">
                <figure class="portrait">
                    <img
                        :src="profile.photo"
                        :alt="'Portrait of ' + profile.firstName + ' ' + profile.lastName"
                        width="1254"
                        height="1254"
                    />
                </figure>
                <p class="role">
                    {{ profile.role[0] }}<br />
                    {{ profile.role[1] }}
                </p>
            </div>
        </section>

        <nav class="link-panel" aria-label="Nathaniel's links">
            <div class="panel-top">
                <span>Links</span><span aria-hidden="true">↗</span>
            </div>
            <div class="link-list">
                <a
                    v-for="link in links"
                    :key="link.label"
                    class="link-card"
                    :href="link.url"
                    target="_blank"
                    rel="noopener noreferrer"
                    :aria-label="link.label + ' - ' + link.handle"
                >
                    <span class="link-main">
                        <img
                            class="link-logo"
                            :class="{ invert: link.invert }"
                            :src="link.icon"
                            alt=""
                            width="48"
                            height="48"
                        />
                        <span aria-hidden="true">-</span>
                        <span class="link-handle">{{ link.handle }}</span>
                    </span>
                    <span class="link-arrow" aria-hidden="true">↗</span>
                </a>

                <a
                    class="link-card link-card-email"
                    :href="'mailto:' + email"
                    :aria-label="'Email - ' + email"
                >
                    <span class="link-main">
                        <svg
                            class="link-logo"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <rect x="2" y="5" width="20" height="14" rx="2" />
                            <path d="m3 7 9 7 9-7" />
                        </svg>
                        <span aria-hidden="true">-</span>
                        <span class="link-handle">{{ email }}</span>
                    </span>
                    <span class="link-arrow" aria-hidden="true">↗</span>
                </a>
            </div>
        </nav>
    </main>
</template>
