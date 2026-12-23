<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Project {
    id: number;
    title: string;
    category: string | null;
    description: string | null;
    project_url: string | null;
    image_path: string | null;
}

withDefaults(
    defineProps<{
        projects?: Project[];
    }>(),
    {
        projects: () => [],
    },
);

const page = usePage();
const isAuthenticated = computed(() =>
    Boolean((page.props as { auth?: { user?: unknown } }).auth?.user),
);

const profileImageFailed = ref(false);

const skills = [
    {
        title: 'Web Page Design',
        description: 'Creating simple and organized layouts for websites.',
    },
    {
        title: 'UI Design',
        description: 'Designing user-friendly interfaces and visual layouts.',
    },
    {
        title: 'C Programming',
        description: 'Writing basic programs and solving problems using C.',
    },
    {
        title: 'Database Design',
        description: 'Organizing data and creating structured database systems.',
    },
    {
        title: 'System Analysis',
        description:
            'Understanding system requirements and identifying possible solutions.',
    },
    {
        title: 'Content Editing',
        description:
            'Improving written content for clarity, organization, and presentation.',
    },
];

const educationItems = [
    {
        year: '2022 - Present',
        title: 'Caraga State University',
        details: 'Information Systems Student',
    },
    {
        year: '2026',
        title: 'Web Development',
        details: 'Created personal portfolio websites using HTML and CSS.',
    },
    {
        year: '2026',
        title: 'UI/UX Design',
        details: 'Designed interface concepts using Figma.',
    },
];

const safeUrl = (url: string | null): string | null => {
    if (!url) {
        return null;
    }

    const trimmed = url.trim();
    return /^https?:\/\//i.test(trimmed) ? trimmed : null;
};

const contactForm = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});
const contactSubmitted = ref(false);

const handleContactSubmit = () => {
    contactSubmitted.value = false;

    contactForm.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            contactForm.reset();
            contactSubmitted.value = true;
        },
    });
};
</script>

<template>
    <Head title="Kharl Bryan H. Gaborno | Portfolio" />

    <div
        class="min-h-screen scroll-smooth bg-neutral-50 text-neutral-900 dark:bg-neutral-950 dark:text-neutral-100"
    >
        <!-- Navigation -->
        <header
            class="sticky top-0 z-20 border-b border-neutral-200 bg-white/90 backdrop-blur dark:border-neutral-800 dark:bg-neutral-950/90"
        >
            <nav
                class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6"
            >
                <a
                    href="#home"
                    class="text-base font-semibold tracking-tight text-neutral-900 dark:text-white"
                >
                    Kharl Bryan
                </a>

                <div
                    class="flex flex-wrap items-center gap-4 text-sm font-medium text-neutral-600 sm:gap-6 dark:text-neutral-300"
                >
                    <a
                        href="#home"
                        class="hover:text-neutral-900 dark:hover:text-white"
                        >Home</a
                    >
                    <a
                        href="#about"
                        class="hover:text-neutral-900 dark:hover:text-white"
                        >About</a
                    >
                    <a
                        href="#skills"
                        class="hover:text-neutral-900 dark:hover:text-white"
                        >Skills</a
                    >
                    <a
                        href="#projects"
                        class="hover:text-neutral-900 dark:hover:text-white"
                        >Projects</a
                    >
                    <a
                        href="#education"
                        class="hover:text-neutral-900 dark:hover:text-white"
                        >Experience</a
                    >
                    <a
                        href="#contact"
                        class="hover:text-neutral-900 dark:hover:text-white"
                        >Contact</a
                    >

                    <Link
                        :href="isAuthenticated ? '/dashboard' : '/login'"
                        class="rounded-md border border-neutral-300 px-3 py-1.5 text-xs font-semibold text-neutral-900 hover:bg-neutral-100 dark:border-neutral-700 dark:text-neutral-100 dark:hover:bg-neutral-800"
                    >
                        {{ isAuthenticated ? 'Dashboard' : 'Admin' }}
                    </Link>
                </div>
            </nav>
        </header>

        <main class="mx-auto max-w-5xl space-y-20 px-4 py-14 sm:px-6">
            <!-- Hero / Home -->
            <section
                id="home"
                class="flex scroll-mt-24 flex-col items-center gap-6 text-center"
            >
                <div
                    class="h-36 w-36 overflow-hidden rounded-full border-4 border-white shadow-md dark:border-neutral-800"
                >
                    <img
                        v-if="!profileImageFailed"
                        src="/images/profile.jfif"
                        alt="Kharl Bryan H. Gaborno"
                        class="h-full w-full object-cover"
                        @error="profileImageFailed = true"
                    />
                    <div
                        v-else
                        class="flex h-full w-full items-center justify-center bg-neutral-900 text-3xl font-bold text-white dark:bg-neutral-100 dark:text-neutral-900"
                    >
                        KG
                    </div>
                </div>

                <div class="max-w-2xl space-y-3">
                    <h1
                        class="text-3xl font-bold tracking-tight sm:text-5xl dark:text-white"
                    >
                        Kharl Bryan H. Gaborno
                    </h1>
                    <p
                        class="text-base text-neutral-600 sm:text-lg dark:text-neutral-300"
                    >
                        Hello! I am a student learning about technology and web
                        development.
                    </p>
                    <p class="text-sm text-neutral-600 sm:text-base dark:text-neutral-400">
                        My goal is to become a skilled IT professional and
                        create useful and meaningful digital solutions.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-3">
                    <a
                        href="#projects"
                        class="rounded-md bg-neutral-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-neutral-800 dark:bg-neutral-100 dark:text-neutral-900 dark:hover:bg-neutral-200"
                    >
                        View Projects
                    </a>
                    <a
                        href="#about"
                        class="rounded-md border border-neutral-300 bg-white px-5 py-2.5 text-sm font-medium text-neutral-900 hover:bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 dark:hover:bg-neutral-800"
                    >
                        Learn More
                    </a>
                </div>
            </section>

            <!-- About -->
            <section id="about" class="scroll-mt-24 space-y-6">
                <div class="space-y-2">
                    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
                        About Me
                    </h2>
                    <p class="text-neutral-600 dark:text-neutral-300">
                        I am a student who is learning about Information Systems
                        and web development.
                    </p>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div
                        class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"
                    >
                        <h3 class="mb-2 text-base font-semibold">
                            Hobbies and Interests
                        </h3>
                        <p class="text-sm text-neutral-600 dark:text-neutral-300">
                            My hobbies and interests include playing video
                            games, watching movies and anime, and reading
                            novels.
                        </p>
                    </div>

                    <div
                        class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"
                    >
                        <h3 class="mb-2 text-base font-semibold">My Goals</h3>
                        <p class="text-sm text-neutral-600 dark:text-neutral-300">
                            My goal is to improve my programming skills and
                            become a successful IT professional.
                        </p>
                    </div>

                    <div
                        class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"
                    >
                        <h3 class="mb-2 text-base font-semibold">
                            Academic Background
                        </h3>
                        <p class="text-sm text-neutral-600 dark:text-neutral-300">
                            I am currently a 4th-year Information Systems
                            student at Caraga State University - Main Campus.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Skills -->
            <section id="skills" class="scroll-mt-24 space-y-6">
                <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
                    My Skills
                </h2>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="skill in skills"
                        :key="skill.title"
                        class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"
                    >
                        <h3 class="mb-1.5 text-base font-semibold">
                            {{ skill.title }}
                        </h3>
                        <p class="text-sm text-neutral-600 dark:text-neutral-300">
                            {{ skill.description }}
                        </p>
                    </div>
                </div>
            </section>

            <!-- Dynamic Projects from MySQL -->
            <section id="projects" class="scroll-mt-24 space-y-6">
                <div class="flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <h2
                            class="text-2xl font-bold tracking-tight sm:text-3xl"
                        >
                            My Projects
                        </h2>
                        <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                            Projects loaded directly from the portfolio
                            database.
                        </p>
                    </div>

                    <Link
                        v-if="isAuthenticated"
                        href="/projects"
                        class="text-sm font-medium underline underline-offset-4 hover:text-neutral-600 dark:hover:text-neutral-300"
                    >
                        Manage Projects
                    </Link>
                </div>

                <div
                    v-if="projects.length === 0"
                    class="rounded-xl border border-dashed border-neutral-300 bg-white p-8 text-center text-sm text-neutral-600 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400"
                >
                    No projects have been added yet. Log in and add entries in
                    <strong>/projects</strong> to display them here.
                </div>

                <div v-else class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="project in projects"
                        :key="project.id"
                        class="flex h-full flex-col overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900"
                    >
                        <div
                            class="aspect-video w-full overflow-hidden border-b border-neutral-200 bg-neutral-100 dark:border-neutral-800 dark:bg-neutral-800"
                        >
                            <img
                                v-if="project.image_path"
                                :src="`/storage/${project.image_path}`"
                                :alt="project.title"
                                class="h-full w-full object-cover transition-transform duration-300 hover:scale-105"
                            />
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center px-4 text-center text-xs font-medium text-neutral-500 dark:text-neutral-400"
                            >
                                {{ project.category || 'Project Preview' }}
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div class="space-y-3">
                                <span
                                    v-if="project.category"
                                    class="inline-block rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700 dark:bg-neutral-800 dark:text-neutral-200"
                                >
                                    {{ project.category }}
                                </span>

                                <h3 class="text-lg font-semibold">
                                    {{ project.title }}
                                </h3>

                                <p
                                    v-if="project.description"
                                    class="text-sm text-neutral-600 dark:text-neutral-300"
                                >
                                    {{ project.description }}
                                </p>
                            </div>

                            <div v-if="safeUrl(project.project_url)" class="mt-5">
                                <a
                                    :href="safeUrl(project.project_url)!"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block rounded-md bg-neutral-900 px-4 py-2 text-xs font-medium text-white hover:bg-neutral-800 dark:bg-neutral-100 dark:text-neutral-900 dark:hover:bg-neutral-200"
                                >
                                    View Project
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Education & Experience -->
            <section id="education" class="scroll-mt-24 space-y-6">
                <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
                    Education and Experience
                </h2>

                <div
                    class="overflow-x-auto rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-800 dark:bg-neutral-900"
                >
                    <table class="w-full text-left text-sm">
                        <thead
                            class="border-b border-neutral-200 bg-neutral-100 text-neutral-700 dark:border-neutral-800 dark:bg-neutral-800 dark:text-neutral-200"
                        >
                            <tr>
                                <th class="px-5 py-3 font-semibold">Year</th>
                                <th class="px-5 py-3 font-semibold">
                                    Education / Experience
                                </th>
                                <th class="px-5 py-3 font-semibold">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                            <tr
                                v-for="item in educationItems"
                                :key="`${item.year}-${item.title}`"
                            >
                                <td class="whitespace-nowrap px-5 py-4 font-medium">
                                    {{ item.year }}
                                </td>
                                <td class="px-5 py-4 font-medium">
                                    {{ item.title }}
                                </td>
                                <td class="px-5 py-4 text-neutral-600 dark:text-neutral-300">
                                    {{ item.details }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Contact -->
            <section id="contact" class="scroll-mt-24 space-y-6">
                <div class="space-y-1">
                    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">
                        Contact Me
                    </h2>
                    <p class="text-sm text-neutral-600 dark:text-neutral-400">
                        Have a question or want to connect? Send a message
                        below.
                    </p>
                </div>

                <form
                    class="max-w-2xl space-y-4 rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-800 dark:bg-neutral-900"
                    @submit.prevent="handleContactSubmit"
                >
                    <div
                        v-if="contactSubmitted"
                        class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200"
                    >
                        Thank you for reaching out! Your message has been sent.
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label
                                for="name"
                                class="mb-1 block text-sm font-medium"
                                >Name</label
                            >
                            <input
                                id="name"
                                v-model="contactForm.name"
                                type="text"
                                placeholder="Enter your name"
                                required
                                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-neutral-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950"
                            />
                            <p
                                v-if="contactForm.errors.name"
                                class="mt-1 text-xs text-red-600 dark:text-red-400"
                            >
                                {{ contactForm.errors.name }}
                            </p>
                        </div>

                        <div>
                            <label
                                for="email"
                                class="mb-1 block text-sm font-medium"
                                >Email</label
                            >
                            <input
                                id="email"
                                v-model="contactForm.email"
                                type="email"
                                placeholder="Enter your email"
                                required
                                class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-neutral-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950"
                            />
                            <p
                                v-if="contactForm.errors.email"
                                class="mt-1 text-xs text-red-600 dark:text-red-400"
                            >
                                {{ contactForm.errors.email }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label
                            for="subject"
                            class="mb-1 block text-sm font-medium"
                            >Subject</label
                        >
                        <input
                            id="subject"
                            v-model="contactForm.subject"
                            type="text"
                            placeholder="Enter the subject"
                            required
                            class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-neutral-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950"
                        />
                        <p
                            v-if="contactForm.errors.subject"
                            class="mt-1 text-xs text-red-600 dark:text-red-400"
                        >
                            {{ contactForm.errors.subject }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="message"
                            class="mb-1 block text-sm font-medium"
                            >Message</label
                        >
                        <textarea
                            id="message"
                            v-model="contactForm.message"
                            rows="4"
                            placeholder="Enter your message"
                            required
                            class="w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-neutral-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950"
                        />
                        <p
                            v-if="contactForm.errors.message"
                            class="mt-1 text-xs text-red-600 dark:text-red-400"
                        >
                            {{ contactForm.errors.message }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="contactForm.processing"
                        class="rounded-md bg-neutral-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-neutral-800 disabled:opacity-50 dark:bg-neutral-100 dark:text-neutral-900 dark:hover:bg-neutral-200"
                    >
                        {{ contactForm.processing ? 'Sending...' : 'Send' }}
                    </button>
                </form>
            </section>
       </main>

        <footer
            class="border-t border-neutral-200 py-8 text-center text-sm text-neutral-500 dark:border-neutral-800 dark:text-neutral-400"
        >
            &copy; 2026 Kharl Bryan Gaborno. All rights reserved.
        </footer>
    </div>
</template>