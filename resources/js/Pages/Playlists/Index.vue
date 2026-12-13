<template>
    <MusicLayout>
        <template #title>
            Mes playlists
        </template>

        <template #action>
            <Link
                :href="route('playlists.create')"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                Créer une playlist
            </Link>
        </template>

        <template #content>
            <div v-if="playlists.length" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="playlist in playlists"
                    :key="playlist.uuid"
                    class="flex flex-col rounded-lg border bg-white p-5 shadow-sm"
                >
                    <h2 class="truncate font-semibold" :title="playlist.title">
                        {{ playlist.title }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ tracksLabel(playlist.tracks_count) }}
                    </p>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <Link
                            :href="route('playlists.edit', { playlist: playlist })"
                            class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                        >Modifier</Link>
                        <button
                            type="button"
                            class="rounded-md border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-50"
                            @click="destroy(playlist)"
                        >Supprimer</button>
                    </div>
                </article>
            </div>

            <div v-else class="rounded-lg border border-dashed border-gray-300 bg-white p-10 text-center">
                <p class="font-medium">Aucune playlist pour le moment</p>
                <p class="mt-1 text-sm text-gray-500">
                    Créez votre première playlist à partir de la bibliothèque.
                </p>
                <Link
                    :href="route('playlists.create')"
                    class="mt-4 inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
                >Créer une playlist</Link>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import { Link, router } from '@inertiajs/vue3';
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Index',
        components: {
            MusicLayout,
            Link,
        },
        props: {
            playlists: Array,
        },
        methods: {
            tracksLabel(count) {
                return `${count} musique${count > 1 ? 's' : ''}`;
            },
            destroy(playlist) {
                if (!window.confirm(`Supprimer « ${playlist.title} » ?`)) {
                    return;
                }

                router.delete(route('playlists.destroy', { playlist: playlist }), {
                    preserveScroll: true,
                });
            },
        },
    };
</script>
