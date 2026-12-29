<script setup lang="ts">
import { FormKit } from '@formkit/vue';
import type { PortfolioProject } from '@/types/portfolio';

type ProjectFields = Omit<PortfolioProject, 'id'>;

const props = withDefaults(defineProps<{
    initialValues?: Partial<ProjectFields>;
    errors?: Record<string, string>;
    processing?: boolean;
    submitLabel?: string;
}>(), {
    initialValues: () => ({}),
    errors: () => ({}),
    processing: false,
    submitLabel: 'Save Project',
});

const emit = defineEmits<{
    submit: [data: ProjectFields];
    cancel: [];
}>();

const fieldClasses = {
    outer: 'mb-4',
    label: 'mb-1 block text-sm font-medium',
    input: 'block w-full rounded-md border border-input bg-background px-3 py-2 text-sm text-foreground outline-none focus:ring-2 focus:ring-ring',
    help: 'mt-1 text-xs text-muted-foreground',
    message: 'mt-1 list-none text-sm text-red-600 dark:text-red-400',
};

function submit(values: Record<string, unknown>) {
    emit('submit', {
        title: String(values.title ?? ''),
        description: String(values.description ?? ''),
        category: String(values.category ?? ''),
        technologies: String(values.technologies ?? ''),
        project_url: String(values.project_url ?? ''),
        image_url: String(values.image_url ?? ''),
    });
}
</script>

<template>
    <FormKit
        type="form"
        :value="props.initialValues"
        :actions="false"
        :input-errors="props.errors"
        :disabled="props.processing"
        novalidate
        @submit="submit"
    >
        <FormKit name="title" type="text" label="Project title *" placeholder="Enter a project title" :classes="fieldClasses" />
        <FormKit name="description" type="textarea" label="Description *" :rows="4" :classes="fieldClasses" />
        <div class="grid gap-x-4 sm:grid-cols-2">
            <FormKit name="category" type="text" label="Category *" placeholder="Data Analytics" :classes="fieldClasses" />
            <FormKit name="technologies" type="text" label="Technologies" placeholder="Python | SQL" :classes="fieldClasses" />
        </div>
        <FormKit name="project_url" type="text" label="Project link" placeholder="https://github.com/..." :classes="fieldClasses" />
        <FormKit name="image_url" type="text" label="Image URL" placeholder="/images/projects/example.png" help="Optional. A public image URL or local /images/ path." :classes="fieldClasses" />

        <div class="flex flex-wrap gap-3">
            <button type="submit" :disabled="props.processing" class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground disabled:opacity-50">
                {{ props.processing ? 'Saving...' : props.submitLabel }}
            </button>
            <button type="button" :disabled="props.processing" class="rounded-md border border-border px-4 py-2 text-sm disabled:opacity-50" @click="emit('cancel')">Cancel</button>
        </div>
    </FormKit>
</template>
