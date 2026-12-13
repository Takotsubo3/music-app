<template>
    <form class="max-w-3xl space-y-6" @submit.prevent="submit">
        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700" for="playlist-title">
                Titre
            </label>
            <input
                id="playlist-title"
                v-model="form.title"
                type="text"
                placeholder="Ma playlist"
                required
                class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                :class="{ 'border-red-500': form.errors.title }"
            >
            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
                {{ form.errors.title }}
            </p>
        </div>

        <div>
            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-semibold text-gray-700">Musiques</h2>
                <span class="text-sm text-gray-500">
                    {{ selectedCount }} sélectionnée{{ selectedCount > 1 ? 's' : '' }}
                </span>
            </div>

            <input
                v-model="search"
                type="search"
                placeholder="Rechercher une musique…"
                aria-label="Rechercher une musique"
                class="mb-3 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
            >

            <div
                v-if="filteredTracks.length"
                class="max-h-96 divide-y divide-gray-100 overflow-y-auto rounded-md border border-gray-200"
            >
                <label
                    v-for="track in filteredTracks"
                    :key="track.uuid"
                    class="flex cursor-pointer items-center gap-3 p-3 transition hover:bg-gray-50"
                    :class="{ 'bg-blue-50': isSelected(track) }"
                >
                    <input
                        v-model="form.tracks"
                        type="checkbox"
                        :value="track.uuid"
                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-medium text-gray-900">{{ track.title }}</span>
                        <span class="block truncate text-xs text-gray-500">{{ track.artist }}</span>
                    </span>
                </label>
            </div>

            <p
                v-else
                class="rounded-md border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500"
            >
                Aucune musique ne correspond à votre recherche.
            </p>

            <p v-if="form.errors.tracks" class="mt-1 text-sm text-red-600">
                {{ form.errors.tracks }}
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <button
                type="submit"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Enregistrement…' : submitLabel }}
            </button>
            <Link
                :href="route('playlists.index')"
                class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
            >Annuler</Link>
        </div>
    </form>
</template>

<script>
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'PlaylistForm',
        components: {
            Link,
        },
        props: {
            tracks: {
                type: Array,
                required: true,
            },
            playlist: {
                type: Object,
                default: null,
            },
        },
        data() {
            return {
                search: '',
                form: this.$inertia.form({
                    title: this.playlist?.title ?? '',
                    tracks: this.playlist ? this.playlist.tracks.map(track => track.uuid) : [],
                }),
            };
        },
        computed: {
            filteredTracks() {
                const term = this.search.trim().toLowerCase();

                if (!term) {
                    return this.tracks;
                }

                return this.tracks.filter(track =>
                    track.title.toLowerCase().includes(term)
                    || track.artist.toLowerCase().includes(term)
                );
            },
            selectedCount() {
                return this.form.tracks.length;
            },
            submitLabel() {
                return this.playlist ? 'Enregistrer les modifications' : 'Créer la playlist';
            },
        },
        methods: {
            isSelected(track) {
                return this.form.tracks.includes(track.uuid);
            },
            submit() {
                if (this.playlist) {
                    this.form.put(route('playlists.update', { playlist: this.playlist }));

                    return;
                }

                this.form.post(route('playlists.store'));
            },
        },
    };
</script>
