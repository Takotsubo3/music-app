<template>
    <MusicLayout>
        <template #title>
            Créer une playlist
        </template>

        <template #content>
            <PlaylistForm :tracks="tracks" />
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import PlaylistForm from '@/Components/PlaylistForm.vue';

    export default {
        name: 'Create',
        components: {
            MusicLayout,
            PlaylistForm,
        },
        props: {
            tracks: Array,
        },
    };
</script>
