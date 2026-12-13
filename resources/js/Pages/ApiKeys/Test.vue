<template>
    <MusicLayout>
        <template #title>
            Tester une clé API
        </template>

        <template #action>
            <Link
                :href="route('api-keys.index')"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
                Retour
            </Link>
        </template>

        <template #content>
            <div class="max-w-2xl">
                <p class="text-gray-600 mb-4">
                    Collez votre clé API pour appeler
                    <code class="bg-gray-100 px-1">GET /api/playlists</code>
                    et vérifier qu'elle fonctionne.
                </p>

                <form @submit.prevent="testKey">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="key">
                        Clé API
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <input
                            id="key"
                            v-model="key"
                            class="shadow appearance-none border rounded flex-1 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline font-mono"
                            type="text"
                            placeholder="Collez votre clé API"
                            autocomplete="off"
                            spellcheck="false"
                            required
                        >
                        <input
                            type="submit"
                            value="Tester"
                            class="text-white font-bold py-2 px-4 rounded"
                            :class="[loading ? 'bg-gray-500' : 'bg-blue-500 hover:bg-blue-700']"
                            :disabled="loading"
                        >
                    </div>
                </form>

                <div v-if="error" class="mt-4 bg-red-50 border border-red-300 text-red-700 rounded p-4">
                    {{ error }}
                </div>

                <div v-if="playlists !== null" class="mt-4">
                    <p class="font-bold text-green-700 mb-2">
                        Clé valide, voici vos playlists :
                    </p>

                    <div v-if="playlists.length" class="space-y-3">
                        <div
                            v-for="playlist in playlists"
                            :key="playlist.uuid"
                            class="bg-white border rounded p-4"
                        >
                            <h3 class="font-bold">{{ playlist.title }}</h3>

                            <ul v-if="playlist.tracks.length" class="mt-2 text-sm text-gray-600">
                                <li v-for="track in playlist.tracks" :key="track.uuid">
                                    {{ track.title }} — {{ track.artist }}
                                </li>
                            </ul>

                            <p v-else class="mt-2 text-sm text-gray-500">
                                Aucune musique.
                            </p>
                        </div>
                    </div>

                    <p v-else class="text-gray-500">
                        Aucune playlist pour le moment.
                    </p>
                </div>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Test',
        components: {
            MusicLayout,
            Link,
        },
        data() {
            return {
                key: '',
                loading: false,
                error: null,
                playlists: null,
            };
        },
        methods: {
            async testKey() {
                this.loading = true;
                this.error = null;
                this.playlists = null;

                try {
                    const response = await fetch('/api/playlists', {
                        headers: {
                            'x-api-key': this.key,
                            'Accept': 'application/json',
                        },
                    });

                    const data = await response.json();

                    if (! response.ok) {
                        this.error = data.message || `Erreur ${response.status}`;
                        return;
                    }

                    this.playlists = data;
                } catch (error) {
                    this.error = "Impossible de contacter l'API.";
                } finally {
                    this.loading = false;
                }
            },
        },
    }
</script>
