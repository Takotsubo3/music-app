<script setup>
// Vue reactivity helpers:
// - ref creates reactive state for the search input.
// - computed creates a value that updates automatically when its dependencies change.
import { ref, computed } from 'vue'

// Head updates the browser document title when this Inertia page is rendered.
import { Head } from '@inertiajs/vue3'

// Receive the track list as a prop from the Laravel/Inertia backend.
const props = defineProps({
    tracks: {
        type: Array,
        required: true,
    },
})

// Stores the text entered by the user in the search field.
const search = ref('')

// Filter the tracks based on whether the title or artist contains the search term.
const filteredTracks = computed(() => {
    const term = search.value.toLowerCase()

    // Normalize both the searchable text and the search term to lowercase.
    // This makes the search case-insensitive.
    return props.tracks.filter(track =>
        `${track.title} ${track.artist}`
            .toLowerCase()
            .includes(term)
    )
})
</script>

<template>
    <!-- Set the browser title for this page. -->
    <Head title="Music Library" />

    <main>
        <h1>Music Library</h1>

        <!-- v-model keeps the search ref synchronized with this input. -->
        <input
            v-model="search"
            type="search"
            placeholder="Search music"
        />

        <ul>
            <!-- Render one list item for each track returned by filteredTracks. -->
            <li v-for="track in filteredTracks" :key="track.uuid">
                <!-- Show the cover only when the track has an image. -->
                <img
                    v-if="track.image"
                    :src="`/storage/${track.image}`"
                    :alt="`Cover for ${track.title}`"
                    width="100"
                />

                <h2>{{ track.title }}</h2>
                <p>{{ track.artist }}</p>
            </li>
        </ul>

        <p v-if="filteredTracks.length === 0">No tracks found.</p>
    </main>
</template>
