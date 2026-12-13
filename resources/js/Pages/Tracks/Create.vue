<template>
    <MusicLayout>
        <template #title>
            Créer une musique
        </template>

        <template #content>
            <form class="max-w-2xl space-y-5" @submit.prevent="submit">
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

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="image">
                        Image
                    </label>
                    <input
                        id="image"
                        type="file"
                        accept="image/*"
                        class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200"
                        :class="{ 'border-red-500': form.errors.image }"
                        @input="setFile('image', $event)"
                    >
                    <p v-if="imageName" class="mt-1 text-xs text-gray-500">
                        Fichier sélectionné : {{ imageName }}
                    </p>
                    <p v-if="form.errors.image" class="mt-1 text-sm text-red-600">
                        {{ form.errors.image }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="music">
                        Musique
                    </label>
                    <input
                        id="music"
                        type="file"
                        accept="audio/*,.mp3,.wav"
                        class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200"
                        :class="{ 'border-red-500': form.errors.music }"
                        @input="setFile('music', $event)"
                    >
                    <p v-if="musicName" class="mt-1 text-xs text-gray-500">
                        Fichier sélectionné : {{ musicName }}
                    </p>
                    <p v-if="form.errors.music" class="mt-1 text-sm text-red-600">
                        {{ form.errors.music }}
                    </p>
                </div>

                <div v-if="form.progress" class="h-1 w-full overflow-hidden rounded bg-gray-200">
                    <div class="h-1 bg-blue-600 transition-all" :style="{ width: `${form.progress.percentage}%` }"></div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="submit"
                        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Création…' : 'Créer la musique' }}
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

    export default {
        name: 'Create',
        components: {
            MusicLayout,
            Link,
        },
        data() {
            return {
                imageName: '',
                musicName: '',
                form: this.$inertia.form({
                    title: '',
                    artist: '',
                    image: null,
                    music: null,
                }),
            };
        },
        methods: {
            setFile(field, event) {
                const file = event.target.files[0] ?? null;

                this.form[field] = file;

                if (field === 'image') {
                    this.imageName = file?.name ?? '';
                } else {
                    this.musicName = file?.name ?? '';
                }
            },
            submit() {
                this.form.post(route('tracks.store'));
            },
        },
    };
</script>
