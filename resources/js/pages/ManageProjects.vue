<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import ProjectForm from '@/components/portfolio/ProjectForm.vue';
import type { PortfolioProject } from '@/types/portfolio';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Manage Projects', href: '/manage-projects' },
        ],
    },
});

defineProps<{ projects: PortfolioProject[] }>();

type ProjectFields = Omit<PortfolioProject, 'id'>;

const addingProject = ref(false);
const editingProject = ref<PortfolioProject | null>(null);
const errors = ref<Record<string, string>>({});
const processing = ref(false);
const notice = ref('');

function openAddForm() {
    addingProject.value = true;
    editingProject.value = null;
    errors.value = {};
    notice.value = '';
}

function saveAdd(data: ProjectFields) {
    if (processing.value) return;

    router.post('/manage-projects', { ...data }, {
        preserveScroll: true,
        onStart: () => {
            processing.value = true;
            errors.value = {};
        },
        onError: (validationErrors) => {
            errors.value = validationErrors;
        },
        onSuccess: () => {
            closeForm();
            notice.value = 'Project added successfully.';
        },
        onFinish: () => {
            processing.value = false;
        },
    });
}

function editProject(project: PortfolioProject) {
    addingProject.value = false;
    editingProject.value = { ...project };
    errors.value = {};
    notice.value = '';
}

function closeForm() {
    addingProject.value = false;
    editingProject.value = null;
    errors.value = {};
}

function saveEdit(data: ProjectFields) {
    if (!editingProject.value || processing.value) return;

    router.put(`/manage-projects/${editingProject.value.id}`, { ...data }, {
        preserveScroll: true,
        onStart: () => {
            processing.value = true;
            errors.value = {};
        },
        onError: (validationErrors) => {
            errors.value = validationErrors;
        },
        onSuccess: () => {
            closeForm();
            notice.value = 'Project updated successfully.';
        },
        onFinish: () => {
            processing.value = false;
        },
    });
}

function deleteProject(project: PortfolioProject) {
    if (
        processing.value ||
        !window.confirm(`Delete "${project.title}" from your portfolio?`)
    ) return;

    router.delete(`/manage-projects/${project.id}`, {
        preserveScroll: true,
        onStart: () => {
            processing.value = true;
        },
        onSuccess: () => {
            closeForm();
            notice.value = 'Project deleted successfully.';
        },
        onFinish: () => {
            processing.value = false;
        },
    });
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex flex-1 flex-col gap-5 p-4 sm:p-6">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">
                    Manage Projects
                </h1>

                <p class="mt-1 text-sm text-muted-foreground">
                    Manage the projects displayed on your public portfolio.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <Link
                    href="/"
                    class="rounded-md border border-border px-4 py-2 text-sm font-medium"
                >
                    View Portfolio
                </Link>

                <button
                    type="button"
                    :disabled="processing"
                    class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground"
                    @click="openAddForm"
                >
                    Add Project
                </button>
            </div>
        </div>

        <p
            v-if="notice"
            role="status"
            class="rounded-md border border-green-500/30 bg-green-500/10 p-3 text-sm text-green-800 dark:text-green-300"
        >
            {{ notice }}
        </p>

        <!-- Add Project -->

        <section
            v-if="addingProject"
            class="rounded-xl border border-border bg-card p-5"
        >
            <h2 class="mb-4 text-lg font-semibold">
                Add Project
            </h2>

            <ProjectForm
                :errors="errors"
                :processing="processing"
                submit-label="Add Project"
                @submit="saveAdd"
                @cancel="closeForm"
            />
        </section>

        <!-- Edit Project -->

        <section
            v-else-if="editingProject"
            class="rounded-xl border border-border bg-card p-5"
        >
            <h2 class="mb-4 text-lg font-semibold">
                Edit Project
            </h2>

            <ProjectForm
                :key="editingProject.id"
                :initial-values="editingProject"
                :errors="errors"
                :processing="processing"
                submit-label="Save Changes"
                @submit="saveEdit"
                @cancel="closeForm"
            />
        </section>

        <!-- Existing Projects -->

        <section class="overflow-hidden rounded-xl border border-border bg-card">

            <div class="flex items-center justify-between border-b border-border p-4">
                <h2 class="font-semibold">
                    Your projects
                </h2>

                <span class="text-sm text-muted-foreground">
                    {{ projects.length }} projects
                </span>
            </div>

            <p
                v-if="!projects.length"
                class="p-6 text-center text-sm text-muted-foreground"
            >
                No projects yet.
            </p>

            <div v-else class="divide-y divide-border">

                <article
                    v-for="project in projects"
                    :key="project.id"
                    class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="min-w-0">

                        <h3 class="break-words font-semibold">
                            {{ project.title }}
                        </h3>

                        <p class="mt-1 text-sm text-muted-foreground">
                            {{ project.category }}
                        </p>

                        <p class="mt-2 break-words text-sm">
                            {{ project.description }}
                        </p>

                        <p
                            v-if="project.technologies"
                            class="mt-2 text-xs text-muted-foreground"
                        >
                            {{ project.technologies }}
                        </p>

                    </div>

                    <div class="flex shrink-0 flex-wrap gap-2">

                        <button
                            type="button"
                            :disabled="processing"
                            class="rounded-md border border-border px-3 py-2 text-sm font-medium disabled:opacity-50"
                            @click="editProject(project)"
                        >
                            Edit
                        </button>

                        <button
                            type="button"
                            :disabled="processing"
                            class="rounded-md border border-red-500/30 px-3 py-2 text-sm font-medium text-red-600 disabled:opacity-50 dark:text-red-400"
                            @click="deleteProject(project)"
                        >
                            Delete
                        </button>

                    </div>
                </article>

            </div>
        </section>
    </div>
</template>