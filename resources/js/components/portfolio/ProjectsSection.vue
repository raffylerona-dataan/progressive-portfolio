<script setup lang="ts">
import type { PortfolioProject } from '@/types/portfolio';

defineProps<{ projects: PortfolioProject[] }>();
</script>

<template>
    <section id="projects" class="projects">
        <h2>My Projects</h2>
        <div v-if="projects.length" class="projects-container">
            <article v-for="project in projects" :key="project.id" class="project-card">
                <img v-if="project.image_url" :src="project.image_url" :alt="project.title + ' screenshot'" class="project-image" />
                <div v-else class="project-image project-image-placeholder">{{ project.category }}</div>
                <div class="project-content">
                    <h3>{{ project.title }}</h3>
                    <p>{{ project.description }}</p>
                    <p class="project-tech">{{ project.technologies || project.category }}</p>
                    <a v-if="project.project_url" :href="project.project_url" target="_blank" rel="noopener noreferrer" class="project-link">View Project</a>
                </div>
            </article>
        </div>
        <p v-else>No projects to display yet.</p>
    </section>
</template>
