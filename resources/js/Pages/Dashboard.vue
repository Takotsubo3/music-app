<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Components/Welcome.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <Welcome />
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mt-6 p-6">
                    <h3 class="text-lg font-medium text-gray-900">
                        Clés API
                    </h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Gérez les clés qui permettent d'accéder à vos playlists via l'API.
                    </p>
                    <Link
                        :href="route('api-keys.index')"
                        class="inline-block mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    >
                        Gérer mes clés API
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
