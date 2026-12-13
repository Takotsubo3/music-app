<template>
    <article
        class="group flex flex-col overflow-hidden rounded-lg border bg-white shadow-sm transition hover:shadow-md"
        :class="{ 'border-blue-500 ring-1 ring-blue-500': isActive }"
    >
        <button
            type="button"
            class="relative block aspect-square w-full overflow-hidden bg-gray-100"
            :aria-label="isPlaying ? `Mettre en pause ${track.title}` : `Lire ${track.title}`"
            @click="$emit('play', track)"
        >
            <img
                :src="imageUrl"
                :alt="`Pochette de ${track.title}`"
                class="h-full w-full object-cover transition duration-200 group-hover:scale-105"
                loading="lazy"
                @error="imageFailed = true"
            >

            <span
                class="absolute inset-0 flex items-center justify-center bg-black/0 transition group-hover:bg-black/30"
                aria-hidden="true"
            >
                <span
                    class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 text-gray-900 opacity-0 shadow transition group-hover:opacity-100"
                    :class="{ 'opacity-100': isActive }"
                >
                    <svg v-if="isPlaying" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M6 5h4v14H6zM14 5h4v14h-4z" />
                    </svg>
                    <svg v-else class="ml-0.5 h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M8 5v14l11-7z" />
                    </svg>
                </span>
            </span>
        </button>

        <div class="flex flex-1 flex-col gap-1 p-4">
            <h3 class="truncate font-semibold" :title="track.title">
                {{ track.title }}
            </h3>
            <p class="truncate text-sm text-gray-600" :title="track.artist">
                {{ track.artist }}
            </p>

            <div v-if="$page.props.isAdmin" class="mt-auto flex flex-wrap gap-2 pt-3">
                <Link
                    :href="route('tracks.edit', { track: track })"
                    class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                >Modifier</Link>
                <button
                    type="button"
                    class="rounded-md border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-50"
                    @click="destroy"
                >Supprimer</button>
            </div>
        </div>
    </article>
</template>

<script>
    import { Link, router } from '@inertiajs/vue3';
    import { DEFAULT_TRACK_IMAGE, trackImageUrl } from '@/trackImage';

    export default {
        name: 'Track',
        components: {
            Link,
        },
        emits: ['play'],
        props: {
            track: {
                type: Object,
                required: true,
            },
            isActive: {
                type: Boolean,
                default: false,
            },
            isPlaying: {
                type: Boolean,
                default: false,
            },
        },
        data() {
            return {
                imageFailed: false,
            };
        },
        computed: {
            imageUrl() {
                return this.imageFailed
                    ? DEFAULT_TRACK_IMAGE
                    : trackImageUrl(this.track);
            },
        },
        methods: {
            destroy() {
                if (!window.confirm(`Supprimer « ${this.track.title} » ?`)) {
                    return;
                }

                router.delete(route('tracks.destroy', { track: this.track }), {
                    preserveScroll: true,
                });
            },
        },
    };
</script>
