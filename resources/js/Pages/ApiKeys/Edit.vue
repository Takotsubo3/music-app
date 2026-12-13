<template>
    <MusicLayout>
        <template #title>
            Modifier la clé API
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
            <form class="max-w-md" @submit.prevent="submit">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                        Titre
                    </label>
                    <input
                        id="name"
                        v-model="form.name"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        :class="{ 'border-red-500': form.errors.name }"
                        type="text"
                        required
                    >
                    <div v-if="form.errors.name" class="text-red-500 text-sm">
                        {{ form.errors.name }}
                    </div>
                </div>

                <input
                    type="submit"
                    value="Modifier la clé API"
                    class="text-white font-bold py-2 px-4 rounded"
                    :class="[form.processing ? 'bg-gray-500' : 'bg-blue-500 hover:bg-blue-700']"
                    :disabled="form.processing"
                >
            </form>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Edit',
        components: {
            MusicLayout,
            Link,
        },
        props: {
            apiKey: Object,
        },
        data() {
            return {
                form: this.$inertia.form({
                    name: this.apiKey.name,
                }),
            }
        },
        methods: {
            submit() {
                this.form.put(route('api-keys.update', { api_key: this.apiKey.uuid }));
            }
        }
    }
</script>
