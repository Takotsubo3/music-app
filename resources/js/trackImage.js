export const DEFAULT_TRACK_IMAGE = '/images/default-track.svg';

export function trackImageUrl(track) {
    if (!track?.image) {
        return DEFAULT_TRACK_IMAGE;
    }

    return track.image.startsWith('http')
        ? track.image
        : `/storage/${track.image}`;
}
