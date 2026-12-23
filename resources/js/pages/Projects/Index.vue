<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { onBeforeUnmount, ref } from 'vue';

interface Project {
    id: number;
    title: string;
    description: string | null;
    category: string | null;
    project_url: string | null;
    image_path: string | null;
    created_at: string;
    updated_at: string;
}

defineProps<{
    projects: Project[];
}>();

const editingId = ref<number | null>(null);
const fileInput = ref<HTMLInputElement | null>(null);
const imagePreview = ref<string | null>(null);
const existingImageUrl = ref<string | null>(null);

const form = useForm({
    title: '',
    description: '',
    category: '',
    project_url: '',
    image: null as File | null,
    remove_image: false,
    _method: 'post' as 'post' | 'put',
});

const clearBlobPreview = () => {
    if (imagePreview.value && imagePreview.value.startsWith('blob:')) {
        URL.revokeObjectURL(imagePreview.value);
    }
};

const resetImageState = () => {
    clearBlobPreview();
    imagePreview.value = null;
    existingImageUrl.value = null;
    form.image = null;
    form.remove_image = false;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const handleImageChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0] ?? null;

    clearBlobPreview();
    form.clearErrors('image');
    form.image = file;

    if (file) {
        form.remove_image = false;
        imagePreview.value = URL.createObjectURL(file);
    } else {
        imagePreview.value = existingImageUrl.value;
    }
};

onBeforeUnmount(() => {
    clearBlobPreview();
});

const submit = () => {
    if (editingId.value !== null) {
        form._method = 'put';
        form.post(`/projects/${editingId.value}`, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => cancelEdit(),
        });
    } else {
        form._method = 'post';
        form.post('/projects', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                form.reset();
                resetImageState();
            },
        });
    }
};

const editProject = (project: Project) => {
    editingId.value = project.id;
    form.clearErrors();
    resetImageState();
    form.title = project.title;
    form.description = project.description ?? '';
    form.category = project.category ?? '';
    form.project_url = project.project_url ?? '';

    if (project.image_path) {
        const url = `/storage/${project.image_path}`;
        existingImageUrl.value = url;
        imagePreview.value = url;
    }
};

const cancelEdit = () => {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    resetImageState();
};

const deleteProject = (project: Project) => {
    if (!confirm(`Delete "${project.title}"?`)) {
        return;
    }

    router.delete(`/projects/${project.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === project.id) {
                cancelEdit();
            }
        },
    });
};
</script>

<template>
    <Head title="Manage Projects" />

    <div class="min-h-screen bg-neutral-50 px-4 py-10 text-neutral-900 dark:bg-neutral-950 dark:text-neutral-100">
        <div class="mx-auto max-w-4xl space-y-8">
            <header class="flex flex-wrap items-center justify-between gap-4 border-b border-neutral-200 pb-4 dark:border-neutral-800">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight">Manage Projects</h1>
                    <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                        Add, update, or remove entries displayed in your portfolio.
                    </p>
                </div>
                <Link
                    href="/dashboard"
                    class="rounded-md border border-neutral-300 bg-white px-3.5 py-2 text-sm font-medium text-neutral-700 hover:bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800"
                >
                    Back to Dashboard
                </Link>
            </header>

            <section class="rounded-lg border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-800 dark:bg-neutral-900">
                <h2 class="mb-4 text-lg font-medium">
                    {{ editingId !== null ? 'Edit Project' : 'Add New Project' }}
                </h2>

                <form class="space-y-4" @submit.prevent="submit">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="title" class="mb-1 block text-sm font-medium">Title *</label>
                            <input
                                id="title"
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Portfolio Website"
                                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-neutral-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950"
                            />
                            <p v-if="form.errors.title" class="mt-1 text-xs text-red-600 dark:text-red-400">
                                {{ form.errors.title }}
                            </p>
                        </div>

                        <div>
                            <label for="category" class="mb-1 block text-sm font-medium">Category</label>
                            <input
                                id="category"
                                v-model="form.category"
                                type="text"
                                placeholder="Web Development"
                                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-neutral-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950"
                            />
                            <p v-if="form.errors.category" class="mt-1 text-xs text-red-600 dark:text-red-400">
                                {{ form.errors.category }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="project_url" class="mb-1 block text-sm font-medium">Project URL</label>
                        <input
                            id="project_url"
                            v-model="form.project_url"
                            type="url"
                            placeholder="https://github.com/username/repo"
                            class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-neutral-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950"
                        />
                        <p v-if="form.errors.project_url" class="mt-1 text-xs text-red-600 dark:text-red-400">
                            {{ form.errors.project_url }}
                        </p>
                    </div>

                    <div>
                        <label for="description" class="mb-1 block text-sm font-medium">Description</label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="3"
                            placeholder="Briefly explain what you built and the tools used."
                            class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-neutral-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950"
                        />
                        <p v-if="form.errors.description" class="mt-1 text-xs text-red-600 dark:text-red-400">
                            {{ form.errors.description }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label for="project_image" class="block text-sm font-medium">
                            Thumbnail Image (JPG, PNG, or WebP, max 2 MB)
                        </label>
                        <input
                            id="project_image"
                            ref="fileInput"
                            type="file"
                            accept="image/png,image/jpeg,image/webp"
                            class="block w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-neutral-900 file:px-3 file:py-1 file:text-xs file:font-medium file:text-white dark:border-neutral-700 dark:bg-neutral-950 dark:file:bg-neutral-100 dark:file:text-neutral-900"
                            @change="handleImageChange"
                        />
                        <p v-if="form.errors.image" class="text-xs text-red-600 dark:text-red-400">
                            {{ form.errors.image }}
                        </p>

                        <div v-if="imagePreview && !form.remove_image" class="pt-1">
                            <img
                                :src="imagePreview"
                                alt="Selected thumbnail preview"
                                class="h-32 w-56 rounded-md border border-neutral-200 object-cover dark:border-neutral-800"
                            />
                        </div>

                        <label
                            v-if="editingId !== null && existingImageUrl && !form.image"
                            class="inline-flex items-center gap-2 text-xs text-neutral-600 dark:text-neutral-400"
                        >
                            <input
                                v-model="form.remove_image"
                                type="checkbox"
                                class="rounded border-neutral-300 dark:border-neutral-700"
                            />
                            Remove current thumbnail
                        </label>
                    </div>

                    <div class="flex items-center gap-3 pt-1">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-md bg-neutral-900 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-800 disabled:opacity-60 dark:bg-neutral-100 dark:text-neutral-900 dark:hover:bg-neutral-200"
                        >
                            {{ editingId !== null ? 'Update Project' : 'Save Project' }}
                        </button>
                        <button
                            v-if="editingId !== null"
                            type="button"
                            class="rounded-md border border-neutral-300 px-4 py-2 text-sm font-medium text-neutral-700 hover:bg-neutral-100 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800"
                            @click="cancelEdit"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </section>

            <section class="space-y-4">
                <h2 class="text-lg font-medium">Saved Projects ({{ projects.length }})</h2>

                <div
                    v-if="projects.length === 0"
                    class="rounded-lg border border-dashed border-neutral-300 bg-white p-8 text-center text-sm text-neutral-500 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400"
                >
                    No projects yet. Add your first project using the form above.
                </div>

                <div v-else class="space-y-3">
                    <article
                        v-for="project in projects"
                        :key="project.id"
                        class="flex flex-col justify-between gap-4 rounded-lg border border-neutral-200 bg-white p-5 shadow-sm sm:flex-row sm:items-start dark:border-neutral-800 dark:bg-neutral-900"
                    >
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                            <div class="h-20 w-32 shrink-0 overflow-hidden rounded-md border border-neutral-200 bg-neutral-100 dark:border-neutral-800 dark:bg-neutral-800">
                                <img
                                    v-if="project.image_path"
                                    :src="`/storage/${project.image_path}`"
                                    :alt="project.title"
                                    class="h-full w-full object-cover"
                                />
                                <div
                                    v-else
                                    class="flex h-full w-full items-center justify-center text-xs text-neutral-400 dark:text-neutral-500"
                                >
                                    No image
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-semibold">{{ project.title }}</h3>
                                    <span
                                        v-if="project.category"
                                        class="rounded-full bg-neutral-100 px-2.5 py-0.5 text-xs font-medium text-neutral-700 dark:bg-neutral-800 dark:text-neutral-300"
                                    >
                                        {{ project.category }}
                                    </span>
                                </div>
                                <p v-if="project.description" class="text-sm text-neutral-600 dark:text-neutral-400">
                                    {{ project.description }}
                                </p>
                                <a
                                    v-if="project.project_url"
                                    :href="project.project_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block text-sm font-medium text-blue-600 hover:underline dark:text-blue-400"
                                >
                                    {{ project.project_url }}
                                </a>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <button
                                type="button"
                                class="rounded-md border border-neutral-300 px-3 py-1.5 text-xs font-medium hover:bg-neutral-100 dark:border-neutral-700 dark:hover:bg-neutral-800"
                                @click="editProject(project)"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 dark:border-red-800 dark:text-red-400 dark:hover:bg-red-950/50"
                                @click="deleteProject(project)"
                            >
                                Delete
                            </button>
                        </div>
                    </article>
                </div>
            </section>
        </div>
    </div>
</template>