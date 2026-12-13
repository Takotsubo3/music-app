<template>
    <div class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
        <header class="border-b border-gray-700 bg-gray-800">
            <nav
                class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:gap-4 sm:px-6 lg:px-8"
                aria-label="Navigation principale"
            >
                <div class="flex min-w-0 items-center gap-3 sm:gap-6">
                    <Link :href="route('tracks.index')" class="flex shrink-0 items-center gap-2">
                        <img class="h-7 w-auto sm:h-8" src="/images/spotify.png" alt="Musiques">
                    </Link>

                    <div class="flex items-center gap-1">
                        <Link
                            :href="route('tracks.index')"
                            class="rounded-md px-2 py-1.5 text-sm font-medium transition sm:px-3 sm:py-2"
                            :class="navLinkClass('tracks.*')"
                            :aria-current="route().current('tracks.*') ? 'page' : undefined"
                        >Musiques</Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('playlists.index')"
                            class="rounded-md px-2 py-1.5 text-sm font-medium transition sm:px-3 sm:py-2"
                            :class="navLinkClass('playlists.*')"
                            :aria-current="route().current('playlists.*') ? 'page' : undefined"
                        >Mes playlists</Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('api-keys.index')"
                            class="rounded-md px-2 py-1.5 text-sm font-medium transition sm:px-3 sm:py-2"
                            :class="navLinkClass('api-keys.*', 'api-keys.test')"
                            :aria-current="route().current('api-keys.*') && ! route().current('api-keys.test') ? 'page' : undefined"
                        >Clés API</Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('api-keys.test')"
                            class="hidden rounded-md px-2 py-1.5 text-sm font-medium transition sm:block sm:px-3 sm:py-2"
                            :class="navLinkClass('api-keys.test')"
                            :aria-current="route().current('api-keys.test') ? 'page' : undefined"
                        >Tester l'API</Link>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-3">
                    <template v-if="$page.props.auth.user">
                        <span class="hidden text-sm text-gray-300 sm:inline">
                            {{ $page.props.auth.user.name }}
                        </span>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            preserve-scroll
                            class="rounded-md border border-gray-600 px-2 py-1.5 text-xs font-medium text-gray-200 transition hover:border-gray-400 hover:text-white sm:px-3 sm:text-sm"
                        >Déconnexion</Link>
                    </template>
                    <Link
                        v-else
                        :href="route('login')"
                        class="rounded-md bg-white px-3 py-1.5 text-sm font-medium text-gray-800 transition hover:bg-gray-200"
                    >Connexion</Link>
                </div>
            </nav>
        </header>

        <div
            v-if="flashMessage && flashMessage !== dismissedFlash"
            class="border-b border-green-200 bg-green-50"
            role="status"
        >
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 text-sm text-green-800 sm:px-6 lg:px-8">
                <p>{{ flashMessage }}</p>
                <button
                    type="button"
                    class="-mr-2 rounded p-1 text-green-700 transition hover:bg-green-100"
                    aria-label="Fermer le message"
                    @click="dismissFlash"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </div>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-2xl font-bold sm:text-3xl">
                    <slot name="title" />
                </h1>
                <div class="flex flex-wrap items-center gap-2">
                    <slot name="action" />
                </div>
            </div>

            <slot name="content" />
        </main>
    </div>
</template>

<script>
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'MusicLayout',
        components: {
            Link,
        },
        data() {
            return {
                dismissedFlash: null,
            };
        },
        computed: {
            flashMessage() {
                return this.$page.props.flash?.success ?? null;
            },
        },
        watch: {
            flashMessage() {
                this.dismissedFlash = null;
            },
        },
        methods: {
            navLinkClass(pattern, exclude = null) {
                const isActive = this.route().current(pattern)
                    && (! exclude || ! this.route().current(exclude));

                return isActive
                    ? 'bg-gray-900 text-white'
                    : 'text-gray-300 hover:bg-gray-700 hover:text-white';
            },
            dismissFlash() {
                this.dismissedFlash = this.flashMessage;
            },
        },
    };
</script>
