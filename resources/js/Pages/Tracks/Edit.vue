<template>
    <MusicLayout>
        <template #title>
            Modifier « {{ track.title }} »
        </template>

        <template #content>
            <form class="max-w-2xl space-y-5" @submit.prevent="submit">
                <div class="flex items-center gap-4">
                    <img
                        :src="imageUrl"
                        :alt="`Pochette de ${track.title}`"
                        class="h-16 w-16 rounded object-cover"
                        @error="previewFailed = true"
                    >
                    <p class="text-sm text-gray-500">
                        {{ track.artist }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="title">
                        Titre
                    </label>
                    <input
                        id="title"
                        v-model="form.title"
                        type="text"
                        placeholder="Titre de la musique"
                        required
                        class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        :class="{ 'border-red-500': form.errors.title }"
                    >
                    <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
                        {{ form.errors.title }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="artist">
                        Artiste
                    </label>
                    <input
                        id="artist"
                        v-model="form.artist"
                        type="text"
                        placeholder="Nom de l'artiste"
                        required
                        class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        :class="{ 'border-red-500': form.errors.artist }"
                    >
                    <p v-if="form.errors.artist" class="mt-1 text-sm text-red-600">
                        {{ form.errors.artist }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="submit"
                        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Enregistrement…' : 'Enregistrer les modifications' }}
                    </button>
                    <Link
                        :href="route('tracks.index')"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                    >Annuler</Link>
                </div>
            </form>
        </template>
    </MusicLayout>
</template>

<script>
    import { Link } from '@inertiajs/vue3';
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import { DEFAULT_TRACK_IMAGE, trackImageUrl } from '@/trackImage';

    export default {
        name: 'Edit',
        components: {
            MusicLayout,
            Link,
        },
        props: {
            track: Object,
        },
        data() {
            return {
                previewFailed: false,
                form: this.$inertia.form({
                    title: this.track.title,
                    artist: this.track.artist,
                }),
            };
        },
        computed: {
            imageUrl() {
                return this.previewFailed
                    ? DEFAULT_TRACK_IMAGE
                    : trackImageUrl(this.track);
            },
        },
        methods: {
            submit() {
                this.form.put(route('tracks.update', { track: this.track }));
            },
        },
    };
</script>
