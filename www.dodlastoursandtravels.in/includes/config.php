<?php
/**
 * Global configuration and Phase-safe URL routing helpers.
 * Zero database/SQL dependency; designed for static-to-PHP parity.
 */
if (!defined('DODLA_CONFIG_LOADED')) {
    define('DODLA_CONFIG_LOADED', true);
    define('DODLA_SITE_NAME', "Dodla's Tours & Travels");
    define('DODLA_WA_PHONE', '919848124759');
    define('DODLA_PHONE_PRIMARY', '+91 98481 24759');
    define('DODLA_PHONE_SECONDARY', '+91 94945 31001');
    define('DODLA_EMAIL', 'dodlahemanth@gmail.com');

    /**
     * Explicit list of page basenames migrated to PHP (Phase 1 + Phase 2 Batches 1–2: 26 pages).
     * Unmigrated pages automatically keep their working .html target.
     */
    function dodla_url(string $slug, string $suffix = ''): string
    {
        static $phpPages = [
            // Phase 1
            'index'               => true,
            'about'               => true,
            'contact'             => true,
            'enquiry'             => true,
            'services'            => true,
            // Phase 2 - Batch 1
            'our-heritage'        => true,
            'gallery'             => true,
            'faq'                 => true,
            'privacy'             => true,
            'termsconditions'     => true,
            'sitemap'             => true,
            'fixeddeparture'      => true,
            'pilgrimage-tours'    => true,
            'holidaytours'        => true,
            'destination'         => true,
            'special-itineraries' => true,
            'special-itinerary-details' => true,
            // Phase 2 - Batch 2
            'packages'            => true,
            'tour-packages'       => true,
            'domestic-tours'      => true,
            'international-tours' => true,
            'amarnathkashmir'     => true,
            'chardham'            => true,
            'kailash'             => true,
            'nepalmukthinath'     => true,
            'north'               => true,
            'south'               => true,
            'srilankasankari'     => true,
        ];

        $ext = isset($phpPages[$slug]) ? '.php' : '.html';
        return $slug . $ext . $suffix;
    }
}
