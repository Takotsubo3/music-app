<template>
    <MusicLayout>
        <template #title>
            Musiques
        </template>

        <template #action>
            <Link
                v-if="$page.props.isAdmin"
                :href="route('tracks.create')"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                Créer une musique
            </Link>
        </template>

        <template #content>
            <div :class="{ 'pb-24': currentTrack }">
                <div class="mb-5 flex flex-wrap items-center gap-3">
                    <div class="relative w-full max-w-md">
                        <svg
                            class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                            aria-hidden="true"
                        >
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                        </svg>
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Rechercher un titre ou un artiste…"
                            aria-label="Rechercher une musique"
                            class="w-full rounded-md border-gray-300 pl-9 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>
                    <p class="text-sm text-gray-500">{{ resultLabel }}</p>
                </div>

                <div
                    v-if="filteredTracks.length"
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                >
                    <Track
                        v-for="track in filteredTracks"
                        :key="track.uuid"
                        :track="track"
                        :is-active="currentTrack?.uuid === track.uuid"
                        :is-playing="currentTrack?.uuid === track.uuid && isPlaying"
                        @play="toggleTrack"
                    />
                </div>

                <div v-else class="rounded-lg border border-dashed border-gray-300 bg-white p-10 text-center">
                    <p class="font-medium">Aucune musique trouvée</p>
                    <p class="mt-1 text-sm text-gray-500">Essayez un autre titre ou un autre artiste.</p>
                    <button
                        v-if="search"
                        type="button"
                        class="mt-4 rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                        @click="search = ''"
                    >Effacer la recherche</button>
                </div>
            </div>

            <div
                v-if="currentTrack"
                class="fixed inset-x-0 bottom-0 z-20 border-t border-gray-200 bg-white shadow-lg"
                role="region"
                aria-label="Lecteur audio"
            >
                <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-3 sm:flex-nowrap sm:px-6 lg:px-8">
                    <img
                        :src="playerImageUrl"
                        alt=""
                        class="h-12 w-12 rounded object-cover"
                        @error="playerImageFailed = true"
                    >

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold">{{ currentTrack.title }}</p>
                        <p v-if="playbackError" class="truncate text-xs text-red-600">{{ playbackError }}</p>
                        <p v-else class="truncate text-xs text-gray-500">{{ currentTrack.artist }}</p>
                    </div>

                    <div class="flex w-full items-center gap-3 sm:w-auto sm:flex-1">
                        <button
                            type="button"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white transition hover:bg-blue-700"
                            :aria-label="isPlaying ? 'Mettre en pause' : 'Lire'"
                            @click="toggleTrack(currentTrack)"
                        >
                            <svg v-if="isPlaying" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M6 5h4v14H6zM14 5h4v14h-4z" />
                            </svg>
                            <svg v-else class="ml-0.5 h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </button>

                        <span class="w-10 shrink-0 text-right text-xs tabular-nums text-gray-500">
                            {{ formatTime(progress) }}
                        </span>

                        <input
                            type="range"
                            min="0"
                            :max="duration || 0"
                            step="0.1"
                            :value="progress"
                            :disabled="!duration"
                            aria-label="Position de lecture"
                            class="h-1 flex-1 cursor-pointer accent-blue-600 disabled:cursor-not-allowed"
                            @input="seek"
                        >

                        <span class="w-10 shrink-0 text-xs tabular-nums text-gray-500">
                            {{ formatTime(duration) }}
                        </span>
                    </div>

                    <button
                        type="button"
                        class="rounded-md p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700"
                        aria-label="Arrêter la lecture"
                        @click="stop"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import { markRaw } from 'vue';
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue';
    import { Link } from '@inertiajs/vue3';
    import { DEFAULT_TRACK_IMAGE, trackImageUrl, trackMusicUrl } from '@/trackMedia';

    export default {
        name: 'Index',
        components: {
            MusicLayout,
            Track,
            Link,
        },
        props: {
            tracks: Array,
        },
        data() {
            return {
                audio: null,
                currentTrack: null,
                isPlaying: false,
                progress: 0,
                duration: 0,
                search: '',
                playerImageFailed: false,
                playbackError: '',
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
            resultLabel() {
                const count = this.filteredTracks.length;
                const total = this.tracks.length;

                if (this.search.trim()) {
                    return `${count} résultat${count > 1 ? 's' : ''} sur ${total}`;
                }

                return `${total} musique${total > 1 ? 's' : ''}`;
            },
            playerImageUrl() {
                if (!this.currentTrack || this.playerImageFailed) {
                    return DEFAULT_TRACK_IMAGE;
                }

                return trackImageUrl(this.currentTrack);
            },
        },
        methods: {
            toggleTrack(track) {
                if (this.currentTrack?.uuid === track.uuid) {
                    if (this.audio.paused) {
                        this.playAudio();
                    } else {
                        this.audio.pause();
                    }

                    return;
                }

                this.stop();

                const audio = markRaw(new Audio(trackMusicUrl(track)));

                audio.addEventListener('play', () => {
                    if (this.audio !== audio) {
                        return;
                    }

                    this.isPlaying = true;
                    this.playbackError = '';
                });
                audio.addEventListener('pause', () => {
                    if (this.audio !== audio) {
                        return;
                    }

                    this.isPlaying = false;
                });
                audio.addEventListener('timeupdate', () => {
                    if (this.audio !== audio) {
                        return;
                    }

                    this.progress = audio.currentTime;
                });
                audio.addEventListener('loadedmetadata', () => {
                    if (this.audio !== audio) {
                        return;
                    }

                    this.duration = Number.isFinite(audio.duration) ? audio.duration : 0;
                });
                audio.addEventListener('ended', () => {
                    if (this.audio !== audio) {
                        return;
                    }

                    this.isPlaying = false;
                    this.progress = 0;
                });
                audio.addEventListener('error', () => {
                    if (this.audio !== audio) {
                        return;
                    }

                    this.isPlaying = false;
                    this.playbackError = 'Impossible de lire ce fichier.';
                });

                this.audio = audio;
                this.currentTrack = track;
                this.progress = 0;
                this.duration = 0;
                this.playerImageFailed = false;
                this.playbackError = '';
                this.playAudio();
            },
            playAudio() {
                if (!this.audio) {
                    return;
                }

                this.audio.play()?.catch(() => {
                    this.isPlaying = false;
                    this.playbackError = 'Impossible de lire ce fichier.';
                });
            },
            seek(event) {
                if (!this.audio) {
                    return;
                }

                this.audio.currentTime = Number(event.target.value);
                this.progress = this.audio.currentTime;
            },
            stop() {
                if (this.audio) {
                    this.audio.pause();
                }

                this.audio = null;
                this.currentTrack = null;
                this.isPlaying = false;
                this.progress = 0;
                this.duration = 0;
                this.playbackError = '';
            },
            formatTime(value) {
                if (!Number.isFinite(value) || value < 0) {
                    return '0:00';
                }

                const minutes = Math.floor(value / 60);
                const seconds = Math.floor(value % 60);

                return `${minutes}:${String(seconds).padStart(2, '0')}`;
            },
        },
        unmounted() {
            if (this.audio) {
                this.audio.pause();
            }
        },
    };
</script>
