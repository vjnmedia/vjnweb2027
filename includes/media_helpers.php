<?php
/**
 * Global Media Helper Functions
 *
 * Provides standardized functions to retrieve media records, URLs,
 * thumbnails, alt text, and usage information across the CMS.
 */

require_once APP_ROOT . '/repositories/MediaRepository.php';

/**
 * Retrieve a media record by ID or UUID
 */
function getMedia($idOrUuid): ?array {
    if (empty($idOrUuid)) {
        return null;
    }
    if (is_numeric($idOrUuid)) {
        return MediaRepository::getById((int)$idOrUuid);
    }
    return MediaRepository::getByUuid((string)$idOrUuid);
}

/**
 * Get the public URL for a media asset by ID, UUID, or relative path
 */
function getMediaUrl($idOrPath, ?string $default = null): string {
    if (empty($idOrPath)) {
        return $default ? media_url($default) : '';
    }

    if (is_numeric($idOrPath)) {
        $media = MediaRepository::getById((int)$idOrPath);
        if ($media && !empty($media['file_url'])) {
            return $media['file_url'];
        }
    }

    return media_url($idOrPath, $default);
}

/**
 * Get the thumbnail URL for a media asset
 */
function getMediaThumbnail($idOrPath, ?string $default = null): string {
    if (empty($idOrPath)) {
        return $default ? media_url($default) : '';
    }

    if (is_numeric($idOrPath)) {
        $media = MediaRepository::getById((int)$idOrPath);
        if ($media) {
            return $media['thumbnail_url'] ?: $media['file_url'];
        }
    }

    return media_url($idOrPath, $default);
}

/**
 * Get accessible alt text for an image asset
 */
function getMediaAlt($idOrPath, string $default = ''): string {
    if (empty($idOrPath)) {
        return $default;
    }

    if (is_numeric($idOrPath)) {
        $media = MediaRepository::getById((int)$idOrPath);
        if ($media && !empty($media['alt_text'])) {
            return $media['alt_text'];
        }
        if ($media && !empty($media['title'])) {
            return $media['title'];
        }
    }

    return $default;
}

/**
 * Get content references / usage for a media item
 */
function getMediaUsage(int $mediaId): array {
    return MediaRepository::getUsage($mediaId);
}
