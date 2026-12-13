<template>
    <MusicLayout>
        <template #title>
            Mes clés API
        </template>

        <template #action>
            <Link
                :href="route('api-keys.create')"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
                Créer une clé API
            </Link>
            <Link
                :href="route('api-keys.test')"
                class="bg-gray-600 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded"
            >
                Tester une clé
            </Link>
        </template>

        <template #content>
            <div v-if="newApiKey" class="bg-green-50 border border-green-400 rounded p-4 mb-6">
                <p class="font-bold text-green-800">
                    Votre nouvelle clé API
                </p>
                <p class="text-green-700 text-sm mb-2">
                    Copiez-la maintenant, elle ne sera plus affichée.
                </p>
                <code class="block bg-white rounded p-2 break-all">{{ newApiKey }}</code>
            </div>

            <p class="text-gray-600 mb-4">
                Utilisez le header <code class="bg-gray-100 px-1">x-api-key</code>
                pour appeler <code class="bg-gray-100 px-1">/api/playlists</code>.
            </p>

            <div v-if="apiKeys.length" class="space-y-2">
                <div
                    v-for="apiKey in apiKeys"
                    :key="apiKey.uuid"
                    class="bg-white border rounded p-4 flex flex-wrap items-center justify-between gap-2"
                >
                    <span class="font-medium">{{ apiKey.name }}</span>

                    <div class="flex gap-4">
                        <Link
                            :href="route('api-keys.edit', { api_key: apiKey.uuid })"
                            class="text-blue-600 hover:text-blue-800"
                        >
                            Modifier
                        </Link>
                        <Link
                            :href="route('api-keys.destroy', { api_key: apiKey.uuid })"
                            method="delete"
                            as="button"
                            preserve-scroll
                            class="text-red-600 hover:text-red-800"
                        >
                            Supprimer
                        </Link>
                    </div>
                </div>
            </div>

            <p v-else class="text-gray-500">
                Aucune clé API pour le moment.
            </p>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Index',
        components: {
            MusicLayout,
            Link,
        },
        props: {
            apiKeys: Array,
            newApiKey: String,
        },
    }
</script>
