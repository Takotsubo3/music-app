<template>
    <MusicLayout>
        <template #title>
            Modifier « {{ playlist.title }} »
        </template>

        <template #content>
            <PlaylistForm :tracks="tracks" :playlist="playlist" />
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import PlaylistForm from '@/Components/PlaylistForm.vue';

    export default {
        name: 'Edit',
        components: {
            MusicLayout,
            PlaylistForm,
        },
        props: {
            playlist: Object,
            tracks: Array,
        },
    };
</script>
