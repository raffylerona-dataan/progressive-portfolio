<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PortfolioHeader from '@/components/portfolio/PortfolioHeader.vue';
import HeroSection from '@/components/portfolio/HeroSection.vue';
import AboutSection from '@/components/portfolio/AboutSection.vue';
import SkillsSection from '@/components/portfolio/SkillsSection.vue';
import ProjectsSection from '@/components/portfolio/ProjectsSection.vue';
import ExperienceSection from '@/components/portfolio/ExperienceSection.vue';
import ContactSection from '@/components/portfolio/ContactSection.vue';
import PortfolioFooter from '@/components/portfolio/PortfolioFooter.vue';
import type { PortfolioProject } from '@/types/portfolio';
import '../../css/portfolio.css';

defineProps<{ projects: PortfolioProject[] }>();
</script>

<template>
    <Head title="Raffy Lerona | Portfolio" />
    <div class="portfolio">
        <PortfolioHeader />
        <main>
            <HeroSection />
            <AboutSection />
            <SkillsSection />
            <ProjectsSection :projects="projects" />
            <ExperienceSection />
            <ContactSection />
        </main>
        <PortfolioFooter />
    </div>
</template>
