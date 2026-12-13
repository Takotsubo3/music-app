export const DEFAULT_TRACK_IMAGE = '/images/default-track.svg';

// Drop the fallback audio file in storage/app/public/music and keep this path in sync.
export const DEFAULT_TRACK_MUSIC = '/storage/music/Men%20I%20Trust%20-%20I%20hope%20to%20be%20around.mp3';

export function trackImageUrl(track) {
    if (!track?.image) {
        return DEFAULT_TRACK_IMAGE;
    }

    return track.image.startsWith('http')
        ? track.image
        : encodeURI(`/storage/${track.image}`);
}

export function trackMusicUrl(track) {
    if (!track?.music) {
        return DEFAULT_TRACK_MUSIC;
    }

    return track.music.startsWith('http')
        ? track.music
        : encodeURI(`/storage/${track.music}`);
}
