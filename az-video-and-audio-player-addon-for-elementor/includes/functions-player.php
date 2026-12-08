<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

function leanpl_get_player_defaults(){
    return include LEANPL_DIR . '/includes/player-defaults.php';
}

function leanpl_get_video_defaults(){
    $defaults = include LEANPL_DIR . '/includes/player-defaults.php';
    return array_merge($defaults['shared'], $defaults['video']);
}

function leanpl_get_audio_defaults(){
    $defaults = include LEANPL_DIR . '/includes/player-defaults.php';
    return array_merge($defaults['shared'], $defaults['audio']);
}

/**
 * Controls Registry — SSOT for all valid Plyr control slugs.
 *
 * Keys   : Plyr control slug (passed directly to Plyr's `controls` array)
 * Values : [
 *   'label'      => Human-readable label for admin UI
 *   'video_only' => bool — only valid for video players
 *   'audio_only' => bool — only valid for audio players
 *   'default'    => bool — included in the default controls set
 * ]
 *
 * Order here = default order in the metabox checkbox list.
 */
function leanpl_get_controls_registry() {
    return [
        'play-large' => [
            'label'      => __( 'Play Large (Video Only)',   'vapfem' ),
            'video_only' => true,
            'audio_only' => false,
            'default'    => true,
        ],
        'restart' => [
            'label'      => __( 'Restart',      'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => false,
        ],
        'rewind' => [
            'label'      => __( 'Rewind',       'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => false,
        ],
        'play' => [
            'label'      => __( 'Play',         'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => true,
        ],
        'fast-forward' => [
            'label'      => __( 'Fast Forward', 'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => false,
        ],
        'progress' => [
            'label'      => __( 'Progress Bar', 'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => true,
        ],
        'current-time' => [
            'label'      => __( 'Current Time', 'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => true,
        ],
        'duration' => [
            'label'      => __( 'Duration',     'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => false,
        ],
        'mute' => [
            'label'      => __( 'Mute',         'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => true,
        ],
        'volume' => [
            'label'      => __( 'Volume',       'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => true,
        ],
        'captions' => [
            'label'      => __( 'Captions (Video Only)',     'vapfem' ),
            'video_only' => true,
            'audio_only' => false,
            'default'    => true,
        ],
        'settings' => [
            'label'      => __( 'Settings',     'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => true,
        ],
        'pip' => [
            'label'      => __( 'PIP (Video Only)',          'vapfem' ),
            'video_only' => true,
            'audio_only' => false,
            'default'    => true,
        ],
        'airplay' => [
            'label'      => __( 'Airplay',      'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => true,
        ],
        'download' => [
            'label'      => __( 'Download',     'vapfem' ),
            'video_only' => false,
            'audio_only' => false,
            'default'    => false,
        ],
        'fullscreen' => [
            'label'      => __( 'Fullscreen (Video Only)',   'vapfem' ),
            'video_only' => true,
            'audio_only' => false,
            'default'    => true,
        ],
    ];
}

/**
 * Speed Registry — SSOT for the playback speeds the plugin offers.
 *
 * Keys   : speed value as a string, matching the stored `speed_selected` /
 *          `speed_options` format. Note PHP casts the integer-like keys
 *          ('1', '2', '4') to int — compare loosely or cast, never assume string.
 * Values : Human-readable label for admin UI.
 *
 * Order here = ascending, which is also the order Plyr renders the speed menu in.
 *
 * YouTube and Vimeo cap playback speed at 0.5x-2x and silently drop anything
 * outside that range, so 4x only ever appears on HTML5 media.
 */
function leanpl_get_speed_registry() {
    return [
        '0.5'  => __( '0.5x (Slow)',      'vapfem' ),
        '0.75' => __( '0.75x',            'vapfem' ),
        '1'    => __( '1x (Normal)',      'vapfem' ),
        '1.25' => __( '1.25x',            'vapfem' ),
        '1.5'  => __( '1.5x',             'vapfem' ),
        '1.75' => __( '1.75x',            'vapfem' ),
        '2'    => __( '2x (Fast)',        'vapfem' ),
        '4'    => __( '4x (Very Fast)',   'vapfem' ),
    ];
}

/**
 * Aspect Ratio Registry — SSOT for the shapes the "Video Shape (Aspect Ratio)"
 * picker offers, and the allowlist the per-player path validates against.
 *
 * Keys   : `ratio` value in Plyr's "W:H" form; '' means automatic (16:9).
 * Values : Human-readable label for admin UI.
 *
 * `_ratio` was a free-text input through 3.3.1 and became a <select> in 3.3.2.
 * These five entries are exactly what that text field's tooltip and placeholder
 * ever suggested, so upgrading loses nothing anyone was told to type. A player
 * still holding something else (a self-invented '21:9', '2.35:1') is treated as
 * automatic — see Player_Shortcode::build_config_from_post().
 *
 * Scope note: this gates the per-player picker only. The Elementor widgets and
 * the [lean_video] shortcode keep a free-text ratio ("e.g. 16:9 or 4:3 or
 * other") and accept any shape, so they never consult this list.
 */
function leanpl_get_ratio_options() {
    return [
        ''     => __( 'Automatic (16:9)',      'vapfem' ),
        '16:9' => __( '16:9 (Widescreen)',     'vapfem' ),
        '4:3'  => __( '4:3 (Standard)',        'vapfem' ),
        '1:1'  => __( '1:1 (Square)',          'vapfem' ),
        '9:16' => __( '9:16 (Vertical / Reel)', 'vapfem' ),
    ];
}

/**
 * Where a player with a Max Width sits in its space. SSOT for the per-player
 * `_player_align` field: the Edit Player buttons, the save check and the
 * renderer all read this list.
 *
 * Keys   : stored `_player_align` value, printed as data-lpl-align.
 * Values : Human-readable label for admin UI.
 */
function leanpl_get_player_align_options() {
    return [
        'left'   => __( 'Left',   'vapfem' ),
        'center' => __( 'Center', 'vapfem' ),
        'right'  => __( 'Right',  'vapfem' ),
    ];
}

/**
 * Player Layout Registry — SSOT for the control-bar layouts offered under the
 * "Preset" label in the UI. See CLAUDE.md "Vocabulary: skin vs layout vs preset".
 *
 * Keys   : `player_layout` value, validated against by the renderer.
 * Values : [
 *   'label'    => Human-readable label for admin UI (this is the user-facing "Preset")
 *   'image'    => Preview image URL for the image-select field
 *   'controls' => ['video' => [...], 'video_portrait' => [...], 'audio' => [...]]
 *                 of Plyr control slugs. Every layout defines 'video'/'audio';
 *                 Player_Renderer uses it as the controls array outright,
 *                 overriding whatever $config['controls'] (the retired
 *                 standalone Controls picker, Lock A2) resolved to — full
 *                 override, not a subset. An unresolved/empty `player_layout`
 *                 (nothing chosen anywhere in the merge chain) resolves to
 *                 `classic`'s array — see resolve_layout_controls() in
 *                 class-player-renderer.php.
 *                 'video_portrait' is optional — only present on layouts
 *                 whose full 'video' set is too crowded for a narrow 9:16
 *                 (Shorts) frame. resolve_layout_controls() uses it in place
 *                 of 'video' whenever the video is portrait, falling back to
 *                 'video' when the layout has no portrait-specific list
 *                 (Simple/Minimal aren't crowded to begin with). Everything
 *                 dropped for portrait stays reachable another way — e.g.
 *                 captions/quality/speed are still in the settings menu, they
 *                 just lose their standalone control-bar button.
 * ]
 *
 * Order here = order in the metabox / Settings image-select grid.
 */
function leanpl_get_player_layouts() {
    return [
        'classic' => [
            'label' => __( 'Default', 'vapfem' ),
            'image' => LEANPL_URI . '/assets/img/player-layouts/classic.webp',
            // Fixed like every other layout below (guarantees play-large on
            // video) rather than deferring to the retired standalone Controls
            // picker. Mirrors VIDEO_DEFAULT_CONTROLS / AUDIO_DEFAULT_CONTROLS
            // in assets/js/player-utils.js.
            'controls' => [
                'video'          => [ 'play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'captions', 'settings', 'pip', 'airplay', 'fullscreen' ],
                'video_portrait' => [ 'play-large', 'play', 'progress', 'current-time', 'mute', 'settings', 'fullscreen' ],
                'audio'          => [ 'play', 'progress', 'mute', 'volume', 'settings' ],
            ],
        ],
        'modern' => [
            'label' => __( 'Modern', 'vapfem' ),
            'image' => LEANPL_URI . '/assets/img/player-layouts/modern.webp',
            // 'progress' must stay in this array even though the CSS reorder
            // rule below moves it onto its own row — omitting it means Plyr
            // never builds .plyr__progress__container at all (no scrubber,
            // and no flex spacer, which left every other control bunched at
            // the right edge). Its position here doesn't matter, only its
            // presence; the bottom-row order that does matter is
            // rewind/play/fast-forward, then mute+volume, then time, then
            // settings/pip/airplay/fullscreen.
            'controls' => [
                'video'          => [ 'play-large', 'rewind', 'play', 'fast-forward', 'progress', 'mute', 'volume', 'current-time', 'captions', 'settings', 'pip', 'airplay', 'fullscreen' ],
                'video_portrait' => [ 'play-large', 'play', 'progress', 'current-time', 'mute', 'settings', 'fullscreen' ],
                'audio'          => [ 'rewind', 'play', 'fast-forward', 'progress', 'mute', 'volume', 'current-time', 'settings', 'airplay', 'download' ],
            ],
        ],
        'simple' => [
            'label' => __( 'Simple', 'vapfem' ),
            'image' => LEANPL_URI . '/assets/img/player-layouts/simple.webp',
            'controls' => [
                'video' => [ 'play-large', 'play', 'progress', 'fullscreen' ],
                'audio' => [ 'play', 'progress' ],
            ],
        ],
        'floating' => [
            'label' => __( 'Floating', 'vapfem' ),
            'image' => LEANPL_URI . '/assets/img/player-layouts/floating.webp',
            'controls' => [
                'video'          => [ 'play-large', 'rewind', 'play', 'fast-forward', 'progress', 'mute', 'volume', 'current-time', 'captions', 'settings', 'pip', 'airplay', 'fullscreen' ],
                // No 'mute' in the bottom bar on Floating specifically -
                // 'play-large' (the big centre button) plus the small bar
                // 'play' cover play/pause, mute is judged skippable for a
                // portrait clip. Landscape ('video' above) is untouched.
                'video_portrait' => [ 'play-large', 'play', 'progress', 'current-time', 'settings', 'fullscreen' ],
                'audio'          => [ 'rewind', 'play', 'fast-forward', 'progress', 'mute', 'volume', 'current-time', 'settings', 'airplay', 'download' ],
            ],
        ],
        'minimal' => [
            'label' => __( 'Minimal', 'vapfem' ),
            'image' => LEANPL_URI . '/assets/img/player-layouts/minimal.webp',
            'controls' => [
                'video' => [ 'play-large' ],
                'audio' => [ 'play' ],
            ],
        ],
    ];
}

function leanpl_get_playlist_defaults() {
    return include LEANPL_DIR . '/includes/playlist/playlist-defaults.php';
}

require_once LEANPL_DIR . '/includes/playlist/playlist-meta-field-schema.php';

function leanpl_resolve_playlist_custom_config() {
    $default      = leanpl_get_playlist_defaults();
    $saved_custom = leanpl_get_option( 'playlist', [] );
    if ( ! is_array( $saved_custom ) ) {
        $saved_custom = [];
    }
    return array_merge( $default, $saved_custom );
}

/**
 * Recognise a Bunny Stream video link.
 *
 * Accepted shapes (the video ID is always a 36-character GUID):
 *   https://player.mediadelivery.net/play/{library}/{guid}
 *   https://player.mediadelivery.net/embed/{library}/{guid}
 *   https://iframe.mediadelivery.net/embed/{library}/{guid}   (older)
 *   https://video.bunnycdn.com/play/{library}/{guid}          (older)
 *   https://{cdn host}/{guid}/playlist.m3u8                   (direct stream)
 *
 * The direct stream form carries no library number, only the host it lives
 * on, so 'library_id' is '' and 'host' is set. The other forms are the
 * reverse. A bare GUID on its own is not accepted: nothing in it says which
 * library it belongs to.
 *
 * @param string $url Pasted link.
 * @return array{library_id: string, guid: string, host: string}|null
 */
function leanpl_parse_bunny_stream_url( $url ) {
    $url = trim( (string) $url );
    if ( $url === '' ) {
        return null;
    }

    $guid = '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}';

    if ( preg_match( '~^https?://(?:player|iframe)\.mediadelivery\.net/(?:embed|play)/(\d+)/(' . $guid . ')(?:[/?#]|$)~i', $url, $m )
        || preg_match( '~^https?://video\.bunnycdn\.com/(?:embed|play)/(\d+)/(' . $guid . ')(?:[/?#]|$)~i', $url, $m ) ) {
        return [
            'library_id' => $m[1],
            'guid'       => strtolower( $m[2] ),
            'host'       => '',
        ];
    }

    if ( preg_match( '~^https?://([a-z0-9.-]+)/(' . $guid . ')/playlist\.m3u8(?:[?#]|$)~i', $url, $m ) ) {
        return [
            'library_id' => '',
            'guid'       => strtolower( $m[2] ),
            'host'       => strtolower( $m[1] ),
        ];
    }

    return null;
}

/**
 * Parse video URL to extract type, ID, and create HTML5 sources if needed
 * 
 * Shared utility function for video URL parsing
 * Used by both Video_Shortcode and Player_Shortcode classes
 * 
 * @param string $url Video URL
 * @return array Video info with type, id, and sources
 */
function leanpl_parse_video_url($url) {
    // Do not use sanitize_text_field() here: it strips %XX sequences (e.g. %20),
    // corrupting file URLs that contain spaces/special chars. YouTube/Vimeo IDs are
    // extracted via strict regex below, and html5 URLs are esc_url()'d on output,
    // so tag-stripping + trim is sufficient and safe while preserving encoding.
    $url = trim(wp_strip_all_tags(wp_unslash($url)));

    // Bunny Stream links. Checked first so a library number in the path is
    // never read as a Vimeo ID. 'sources' keeps the pasted address so
    // callers that only read sources behave exactly as for any other link.
    $bunny = leanpl_parse_bunny_stream_url($url);
    if ($bunny) {
        return [
            'type'       => 'bunny',
            'id'         => $bunny['guid'],
            'library_id' => $bunny['library_id'],
            'host'       => $bunny['host'],
            'sources'    => [
                [
                    'url'  => esc_url($url),
                    'size' => '',
                ],
            ],
        ];
    }

    // YouTube patterns
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches)) {
        return [
            'type' => 'youtube',
            'id' => $matches[1],
            'sources' => []
        ];
    }

    // YouTube plain 11-char ID
    if (preg_match('/^[A-Za-z0-9_-]{11}$/', $url)) {
        return [
            'type' => 'youtube',
            'id' => $url,
            'sources' => []
        ];
    }

    // Vimeo patterns. 'video/' covers the embed form, player.vimeo.com/video/ID.
    // 'hash' is the unlisted-video code, from vimeo.com/ID/HASH or ?h=HASH.
    // Vimeo only describes an unlisted video when it is asked with it.
    if (preg_match('/(?:vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/(?:[^\/]*)\/videos\/|video\/|)(\d+)(?:|\/\?))/', $url, $matches)) {
        $hash = '';
        if (preg_match('/vimeo\.com\/(?:video\/)?\d+\/([0-9a-f]+)(?:[\/?#&]|$)/i', $url, $hash_match)
            || preg_match('/[?&]h=([0-9a-f]+)(?:[&#]|$)/i', $url, $hash_match)) {
            $hash = strtolower($hash_match[1]);
        }

        return [
            'type' => 'vimeo',
            'id' => $matches[1],
            'hash' => $hash,
            'sources' => []
        ];
    }

    // Vimeo plain numeric ID
    if (preg_match('/^\d+$/', $url)) {
        return [
            'type' => 'vimeo',
            'id' => $url,
            'hash' => '',
            'sources' => []
        ];
    }

    // HTML5 - direct video file
    if (preg_match('/\.(mp4|webm|ogg)$/i', $url)) {
        return [
            'type' => 'html5',
            'id' => '',
            'sources' => [
                [
                    'url' => esc_url($url),
                    'size' => '' // No quality specified for single file
                ]
            ]
        ];
    }

    // Default to HTML5 if no pattern matches
    return [
        'type' => 'html5',
        'id' => '',
        'sources' => [
            [
                'url' => esc_url($url),
                'size' => ''
            ]
        ]
    ];
}

/**
 * The video ID from a box that takes either an ID or a full link.
 *
 * Used by the Elementor Video Player widget's YouTube and Vimeo boxes, which
 * often get a full link (typed, or from an ACF URL field). A plain ID is
 * returned as is, without parsing, so an 11-digit Vimeo number is never
 * mistaken for a YouTube ID. A link is only read when it belongs to the
 * box's own service; anything else comes back unchanged.
 *
 * @param string $value Box value: an ID or a link.
 * @param string $type  'youtube' or 'vimeo'.
 * @return string The video ID, or the trimmed value when it can't be read.
 */
function leanpl_embed_id_from_value($value, $type) {
    $value = trim((string) $value);
    if ('' === $value) {
        return '';
    }

    $is_plain_id = 'vimeo' === $type
        ? ctype_digit($value)
        : (bool) preg_match('/^[A-Za-z0-9_-]{11}$/', $value);
    if ($is_plain_id) {
        return $value;
    }

    $info = leanpl_parse_video_url($value);
    return ($type === $info['type'] && '' !== $info['id']) ? $info['id'] : $value;
}

/**
 * The source keys for a saved player whose media is swapped for another one.
 *
 * Used by the Elementor Video and Audio widgets' "Video/Audio Source Override" box.
 * A bare ID belongs to the saved player's own service, since an ID alone
 * can't tell YouTube from Vimeo. Anything else must be a recognised link.
 *
 * @param string $value            Box value: a link or an ID.
 * @param string $player_type      'video' or 'audio'.
 * @param string $saved_video_type The saved player's _video_type.
 * @return array|null Config keys to merge, or null when it can't be read.
 */
function leanpl_source_override_from_value($value, $player_type, $saved_video_type = '') {
    $value = trim((string) $value);
    if ('' === $value) {
        return null;
    }

    $is_link = (bool) preg_match('#^https?://#i', $value);

    if ('audio' === $player_type) {
        return $is_link ? ['url' => esc_url_raw($value)] : null;
    }

    // Bare ID: no slash or dot, read with the saved player's service.
    if (!preg_match('#[/.]#', $value)) {
        if ('vimeo' === $saved_video_type && ctype_digit($value)) {
            return ['video_type' => 'vimeo', 'video_id' => $value, 'sources' => [], 'bunny_url' => ''];
        }
        if ('youtube' === $saved_video_type && preg_match('/^[A-Za-z0-9_-]{11}$/', $value)) {
            return ['video_type' => 'youtube', 'video_id' => $value, 'sources' => [], 'bunny_url' => ''];
        }
        return null;
    }

    $info = leanpl_parse_video_url($value);
    switch ($info['type']) {
        case 'youtube':
        case 'vimeo':
            return ['video_type' => $info['type'], 'video_id' => $info['id'], 'sources' => [], 'bunny_url' => ''];
        case 'bunny':
            return ['video_type' => 'bunny', 'video_id' => '', 'sources' => [], 'bunny_url' => esc_url_raw($value)];
        default:
            // parse_video_url() calls anything else html5; only trust real links.
            return $is_link
                ? ['video_type' => 'html5', 'video_id' => '', 'sources' => $info['sources'], 'bunny_url' => '']
                : null;
    }
}

/**
 * Get media filename from attachment ID
 * 
 * @param int $attachment_id Media attachment ID
 * @return string Filename or empty string
 */
function leanpl_get_media_filename($attachment_id) {
    if (!$attachment_id || !is_numeric($attachment_id)) {
        return '';
    }
    
    $file_path = get_attached_file($attachment_id);
    if (!$file_path) {
        return '';
    }
    
    return basename($file_path);
}

/**
 * Get human-readable player type label
 * 
 * @param string $player_type 'video' or 'audio'
 * @return string 'Video' or 'Audio'
 */
function leanpl_get_player_type_label($player_type) {
    if ($player_type === 'audio') {
        return __('Audio', 'vapfem');
    }
    return __('Video', 'vapfem');
}

/**
 * Get source type label for a player
 * 
 * @param int $post_id Post ID
 * @return string Source type label (YouTube, Vimeo, HTML5 Video, Audio File)
 */
function leanpl_get_source_type_label($post_id) {
    $player_type = \LeanPL\Metaboxes::get_field_value($post_id, '_player_type');
    
    if ($player_type === 'audio') {
        // Check if uploaded or external
        $audio_source_type = \LeanPL\Metaboxes::get_field_value($post_id, '_audio_source_type');
        
        if ($audio_source_type === 'upload') {
            return __('Uploaded File', 'vapfem');
        } elseif ($audio_source_type === 'link') {
            return __('External File', 'vapfem');
        }
        
        // Fallback for old data that might not have source type
        return __('Audio File', 'vapfem');
    }
    
    // For video, check video type
    $video_type = \LeanPL\Metaboxes::get_field_value($post_id, '_video_type');
    
    switch ($video_type) {
        case 'youtube':
            return __('YouTube', 'vapfem');
        case 'vimeo':
            return __('Vimeo', 'vapfem');
        case 'bunny':
            return __('Bunny', 'vapfem');
        case 'html5':
            // Check if uploaded or external
            $html5_source_type = \LeanPL\Metaboxes::get_field_value($post_id, '_html5_source_type');
            
            if ($html5_source_type === 'upload') {
                return __('Uploaded File', 'vapfem');
            } elseif ($html5_source_type === 'link') {
                return __('External File', 'vapfem');
            }
            
            // Fallback for old data
            return __('HTML5 Video', 'vapfem');
        default:
            return __('YouTube', 'vapfem'); // Default fallback
    }
}

/** 
 * Get youtube video thumbnail URL
 * @param string $video_id YouTube video ID
 * @return string YouTube video thumbnail URL
 */
function leanpl_get_youtube_video_thumbnail_url($video_id) {
    $thumbnail_url = '';
    $quality = '0';

    if(empty($video_id)) {
        return $thumbnail_url;
    }

    $thumbnail_url = 'https://img.youtube.com/vi/' . $video_id . '/' . $quality . '.jpg';

    return $thumbnail_url;
}

/** 
 * Get vimeo video thumbnail URL
 * @param string $video_id Vimeo video ID
 * @return string Vimeo video thumbnail URL
 */
function leanpl_get_vimeo_video_thumbnail_url($video_id) {
    $thumbnail_url = '';

    if(empty($video_id)) {
        return $thumbnail_url;
    }

    $thumbnail_url = 'https://i.vimeocdn.com/video/' . $video_id . '_640.jpg';

    return $thumbnail_url;
}

/**
 * Derive thumbnail URL from a YouTube or Vimeo video URL.
 *
 * YouTube: direct URL, zero HTTP cost.
 * Vimeo: oEmbed fetch cached by video ID for 7 days.
 *
 * @param string $video_url Full video URL.
 * @return string Thumbnail URL or empty string.
 */
function leanpl_derive_thumbnail_from_url( string $video_url ): string {
    if ( empty( $video_url ) ) {
        return '';
    }

    // Bare Vimeo numeric ID (no domain) — normalise to full URL so regex matches.
    if ( ctype_digit( $video_url ) ) {
        $video_url = 'https://vimeo.com/' . $video_url;
    }

    $info = leanpl_parse_video_url( $video_url );

    if ( empty( $info['type'] ) || empty( $info['id'] ) ) {
        return '';
    }

    if ( $info['type'] === 'youtube' ) {
        return leanpl_get_youtube_video_thumbnail_url( $info['id'] );
    }

    if ( $info['type'] === 'bunny' ) {
        /**
         * Thumbnail for a Bunny Stream link. Its address depends on the
         * library's web address, so nothing is known here by default.
         *
         * @param string $thumbnail Thumbnail URL, '' when unknown.
         * @param array  $info      Parsed link (see leanpl_parse_video_url()).
         */
        return (string) apply_filters( 'leanpl/bunny/thumbnail_url', '', $info );
    }

    if ( $info['type'] === 'vimeo' ) {
        $test_mode = function_exists( 'leanpl_is_test_mode' ) && leanpl_is_test_mode();
        $hash      = $info['hash'] ?? '';
        $cache_key = 'leanpl_vimeo_thumb_' . $info['id'] . ( '' !== $hash ? '_' . $hash : '' );

        if ( ! $test_mode ) {
            $cached = get_transient( $cache_key );
            if ( false !== $cached ) {
                return (string) $cached;
            }
        }

        // Always use canonical URL for oEmbed — raw input may be bare ID or variant URL.
        // An unlisted video is only described when asked with its hash, and a
        // site-only video only when the request names the site (Referer).
        $canonical = 'https://vimeo.com/' . $info['id'] . ( '' !== $hash ? '/' . $hash : '' );
        $response  = wp_remote_get(
            'https://vimeo.com/api/oembed.json?url=' . rawurlencode( $canonical ),
            [
                'timeout' => 5,
                'headers' => [ 'Referer' => home_url( '/' ) ],
            ]
        );

        if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) !== 200 ) {
            if ( ! $test_mode ) {
                set_transient( $cache_key, '', DAY_IN_SECONDS );
            }
            return '';
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        $url  = $body['thumbnail_url'] ?? '';

        if ( ! $test_mode ) {
            set_transient( $cache_key, $url, 7 * DAY_IN_SECONDS );
        }

        return $url;
    }

    return '';
}

/**
 * Fetch a YouTube or Vimeo video's oEmbed details: title and length.
 *
 * One request serves both fields, so the Batch Add title lookup and the
 * duration lookup share a single cached answer instead of asking twice.
 * Vimeo's oEmbed includes "duration" (seconds); YouTube's never does, so a
 * YouTube result always carries 0.
 *
 * Results cache by video ID for 7 days, mirroring
 * leanpl_derive_thumbnail_from_url(). Failures cache for a day so a dead link
 * in a re-pasted batch does not pay the timeout on every retry. The cache
 * key prefix is new (it used to hold the title string alone), so an old
 * title-only entry is ignored rather than misread.
 *
 * @param string $video_url Full video URL.
 * @return array{title: string, duration: int} Empty title and 0 duration
 *         when the URL is not YouTube/Vimeo or the request failed.
 */
function leanpl_fetch_oembed_data( string $video_url ): array {
    $empty = [ 'title' => '', 'duration' => 0 ];

    if ( empty( $video_url ) ) {
        return $empty;
    }

    $info = leanpl_parse_video_url( $video_url );

    if ( empty( $info['id'] ) || ! in_array( $info['type'], [ 'youtube', 'vimeo' ], true ) ) {
        return $empty;
    }

    $is_youtube = $info['type'] === 'youtube';
    $test_mode  = function_exists( 'leanpl_is_test_mode' ) && leanpl_is_test_mode();
    $hash       = $info['hash'] ?? '';
    $cache_key  = 'leanpl_oembed_data_' . $info['type'] . '_' . $info['id'] . ( '' !== $hash ? '_' . $hash : '' );

    if ( ! $test_mode ) {
        $cached = get_transient( $cache_key );
        if ( is_array( $cached ) ) {
            return array_merge( $empty, $cached );
        }
    }

    // Canonical URL for oEmbed — raw input may be a variant (youtu.be, /embed/, ?t=).
    $args = [ 'timeout' => 5 ];
    if ( $is_youtube ) {
        $canonical = 'https://www.youtube.com/watch?v=' . $info['id'];
        $endpoint  = 'https://www.youtube.com/oembed?format=json&url=' . rawurlencode( $canonical );
    } else {
        // An unlisted video is only described when asked with its hash, and a
        // site-only video only when the request names the site (Referer).
        $canonical       = 'https://vimeo.com/' . $info['id'] . ( '' !== $hash ? '/' . $hash : '' );
        $endpoint        = 'https://vimeo.com/api/oembed.json?url=' . rawurlencode( $canonical );
        $args['headers'] = [ 'Referer' => home_url( '/' ) ];
    }

    $response = wp_remote_get( $endpoint, $args );

    if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) !== 200 ) {
        if ( ! $test_mode ) {
            set_transient( $cache_key, $empty, DAY_IN_SECONDS );
        }
        return $empty;
    }

    $body = json_decode( wp_remote_retrieve_body( $response ), true );
    $data = [
        'title'    => isset( $body['title'] ) ? sanitize_text_field( $body['title'] ) : '',
        'duration' => isset( $body['duration'] ) ? max( 0, (int) $body['duration'] ) : 0,
    ];

    if ( ! $test_mode ) {
        set_transient( $cache_key, $data, 7 * DAY_IN_SECONDS );
    }

    return $data;
}

/**
 * Resolve a display title for a YouTube or Vimeo URL via oEmbed.
 *
 * Batch Add creates players from bare URLs with no user-entered title, so a
 * fetch failure must never block creation: every failure path returns the
 * "YouTube Video (ID)" / "Vimeo Video (ID)" fallback instead of an error.
 * The fetch and its caching live in leanpl_fetch_oembed_data().
 *
 * @param string $video_url Full video URL.
 * @return string Title, or empty string if the URL is not YouTube/Vimeo.
 */
function leanpl_fetch_oembed_title( string $video_url ): string {
    if ( empty( $video_url ) ) {
        return '';
    }

    $info = leanpl_parse_video_url( $video_url );

    if ( empty( $info['id'] ) || ! in_array( $info['type'], [ 'youtube', 'vimeo' ], true ) ) {
        return '';
    }

    $title = leanpl_fetch_oembed_data( $video_url )['title'];

    if ( '' !== $title ) {
        return $title;
    }

    return $info['type'] === 'youtube'
        /* translators: %s: YouTube video ID. */
        ? sprintf( __( 'YouTube Video (%s)', 'vapfem' ), $info['id'] )
        /* translators: %s: Vimeo video ID. */
        : sprintf( __( 'Vimeo Video (%s)', 'vapfem' ), $info['id'] );
}

/**
 * Get video thumbnail URL
 * @param int $player_id Player ID
 * @return string Video thumbnail URL
 */
function leanpl_get_video_thumbnail_url($player_id) {
    $thumbnail_url = '';

    if(empty($player_id)) {
        return $thumbnail_url;
    }

    // Generate native thumbnail for youtube and vimeo first
    $video_type = get_post_meta($player_id, '_video_type', true);
    if($video_type === 'youtube') {
        $video_id = get_post_meta($player_id, '_youtube_url', true);

        // Parse only if it's a valid URL
        if(filter_var($video_id, FILTER_VALIDATE_URL)) {
            $video_info = leanpl_parse_video_url($video_id);
            $video_id = $video_info['id'];
        }

        if(!empty($video_id)) {
            $thumbnail_url = leanpl_get_youtube_video_thumbnail_url($video_id);
        }
    } elseif($video_type === 'vimeo') {
        $video_id = get_post_meta($player_id, '_vimeo_url', true);

        // Parse only if it's a valid URL
        if(filter_var($video_id, FILTER_VALIDATE_URL)) {
            $video_info = leanpl_parse_video_url($video_id);
            $video_id = $video_info['id'];
        }

        if(!empty($video_id)) {
            $thumbnail_url = leanpl_get_vimeo_video_thumbnail_url($video_id);
        }
    } elseif($video_type === 'bunny') {
        $thumbnail_url = leanpl_derive_thumbnail_from_url((string) get_post_meta($player_id, '_bunny_url', true));
    }

    // No matter what video type is if poster image is set, use it
    $poster_image = get_post_meta($player_id, '_poster', true);
    if( !empty($poster_image) ) {
        $thumbnail_url = wp_get_attachment_image_url($poster_image, 'thumbnail');
    }
    
    return $thumbnail_url;
}

/**
 * Get the lowercase file extension from a media URL.
 *
 * Reads the extension from the URL *path* only. pathinfo() on a whole URL
 * treats everything after the last dot as the extension, so a signed CDN link
 * like `song.mp3?Expires=1&Signature=xy` yields `mp3?Expires=1&Signature=xy`.
 * That value feeds the MIME helpers and ends up in `<source type="">`, where a
 * malformed type makes the browser refuse to play the file with no error.
 *
 * @param string $url Media URL.
 * @return string Lowercase extension, or '' when the URL has none (live streams).
 */
function leanpl_get_url_extension( $url ) {
    if ( empty( $url ) ) {
        return '';
    }

    $path = (string) wp_parse_url( $url, PHP_URL_PATH );

    return strtolower( (string) pathinfo( $path, PATHINFO_EXTENSION ) );
}

/**
 * Work out whether a video shape is "tall" (portrait), and if so, how wide it
 * is compared to its height.
 *
 * Examples:
 *   "9:16"  ->  "0.5625"   (9 divided by 16 — taller than it is wide)
 *   "3:4"   ->  "0.75"     (also taller than wide)
 *   "16:9"  ->  ""         (wider than tall — not portrait, nothing to do)
 *   "1:1"   ->  ""         (square — not portrait)
 *   "oops"  ->  ""         (not a shape we understand)
 *
 * main.css multiplies this number by the maximum height to work out how wide a
 * vertical player is allowed to be.
 *
 * @param string $ratio Shape written as "width:height", e.g. "9:16". May be empty.
 * @return string Width divided by height as text, or '' when it is not portrait.
 */
function leanpl_get_portrait_ratio_num( $ratio ) {
    $ratio = trim( (string) $ratio );

    // It has to look exactly like "number:number", for example "9:16".
    // Anything else (empty, "16-9", "banana") is not something we can use.
    if ( ! preg_match( '/^(\d+)\s*:\s*(\d+)$/', $ratio, $matches ) ) {
        return '';
    }

    $width  = (int) $matches[1];
    $height = (int) $matches[2];

    // Stop nonsense like "0:16" or "9:0" before we divide by zero.
    if ( $width < 1 || $height < 1 ) {
        return '';
    }

    // Only tall videos get the special treatment. If the height is not bigger
    // than the width, this is a square or widescreen video: leave it alone.
    if ( $height <= $width ) {
        return '';
    }

    // Turn 9 / 16 into "0.5625".
    $decimal = number_format( $width / $height, 4, '.', '' );

    // Tidy the tail so 1:2 reads as "0.5" and not "0.5000".
    $decimal = rtrim( $decimal, '0' );
    $decimal = rtrim( $decimal, '.' );

    return $decimal;
}

/**
 * Let through only a safe CSS size, because whatever this returns gets printed
 * straight into a style="..." attribute on the page.
 *
 * Allowed:  "70vh", "600px", "50%", "2.5rem"
 * Blocked:  "red", "70" (no unit), "-10px", and anything trying to smuggle in
 *           extra styling such as "70vh; background: url(something-nasty)".
 *
 * @param string $value Whatever the user typed into the setting box.
 * @return string The value when it is a real size, or '' when it is not.
 */
function leanpl_sanitize_css_length( $value ) {
    $value = trim( (string) $value );

    // A number, optionally with decimals, followed by a unit we recognise.
    // Nothing else is allowed anywhere in the string.
    if ( preg_match( '/^\d+(\.\d+)?(vh|vw|px|rem|em|%)$/', $value ) ) {
        return $value;
    }

    return '';
}

/**
 * Get MIME type for video file based on extension
 *
 * @param string $file_extension File extension (e.g., 'mp4', 'webm', 'ogg')
 * @return string MIME type (e.g., 'video/mp4', 'video/webm', 'video/ogg')
 */
function leanpl_get_video_mime_type($file_extension) {
    $ext = strtolower($file_extension);
    // Extensions whose MIME type is not simply 'video/{ext}'. Browsers refuse
    // the literal video/ogv, video/mkv and video/mov, so the fallback below
    // would silently kill playback for those containers.
    $mime_map = [
        'mp4'  => 'video/mp4',
        'm4v'  => 'video/mp4',
        'webm' => 'video/webm',
        'ogg'  => 'video/ogg',
        'ogv'  => 'video/ogg',
        'mkv'  => 'video/x-matroska',
        'mov'  => 'video/quicktime',
        '3gp'  => 'video/3gpp',
        'm3u8' => 'application/x-mpegURL',
    ];
    return isset($mime_map[$ext]) ? $mime_map[$ext] : 'video/' . $ext;
}

/**
 * Get MIME type for audio file based on extension
 *
 * @param string $file_extension File extension (e.g., 'mp3', 'm4a', 'ogg')
 * @return string MIME type (e.g., 'audio/mpeg', 'audio/mp4', 'audio/ogg')
 */
function leanpl_get_audio_mime_type($file_extension) {
    // Normalize extension to lowercase
    $ext = strtolower($file_extension);
    
    // Map file extensions to correct MIME types. opus and oga are Ogg
    // containers: browsers refuse the literal audio/opus and audio/oga, so
    // without these the fallback below silently kills playback.
    $mime_map = [
        'mp3' => 'audio/mpeg',
        'ogg' => 'audio/ogg',
        'oga' => 'audio/ogg',
        'opus' => 'audio/ogg',
        'wav' => 'audio/wav',
        'm4a' => 'audio/mp4',
        'aac' => 'audio/aac',
        'aacp' => 'audio/aac',
        'flac' => 'audio/flac',
    ];
    
    // Return mapped MIME type or default to audio/{extension}
    return isset($mime_map[$ext]) ? $mime_map[$ext] : 'audio/' . $ext;
}

/**
 * Get playlist preset
 * @param string $preset_id Preset ID
 * @return array Preset array
 */
function leanpl_get_playlist_preset($preset_id) {
    if(empty($preset_id)) {
        return [];
    }

    $preset_path = LEANPL_DIR . '/includes/playlist/pressets/' . $preset_id . '.php';
    if(file_exists($preset_path)) {
        return include $preset_path;
    }

    return [];
}

/**
 * Get source badge data for a player — used for playlist builder badges.
 *
 * Returns the specific source type (youtube, vimeo, self-hosted, external)
 * rather than the generic player type (video/audio).
 *
 * @param int $player_id Player post ID.
 * @return array{type: string, label: string}
 */
function leanpl_get_player_source_badge( $player_id ) {
    $player_type = get_post_meta( $player_id, '_player_type', true ) ?: 'video';

    if ( $player_type === 'audio' ) {
        $audio_source_type = get_post_meta( $player_id, '_audio_source_type', true ) ?: 'upload';
        if ( $audio_source_type === 'link' ) {
            return [
                'type'  => 'external',
                'label' => __( 'External Link', 'vapfem' ),
            ];
        }
        return [
            'type'  => 'self-hosted',
            'label' => __( 'Self Hosted', 'vapfem' ),
        ];
    }

    // Video branch
    $video_type = get_post_meta( $player_id, '_video_type', true ) ?: 'html5';

    if ( $video_type === 'youtube' ) {
        return [
            'type'  => 'youtube',
            'label' => __( 'YouTube', 'vapfem' ),
        ];
    }

    if ( $video_type === 'vimeo' ) {
        return [
            'type'  => 'vimeo',
            'label' => __( 'Vimeo', 'vapfem' ),
        ];
    }

    if ( $video_type === 'bunny' ) {
        return [
            'type'  => 'bunny',
            'label' => __( 'Bunny', 'vapfem' ),
        ];
    }

    $html5_source_type = get_post_meta( $player_id, '_html5_source_type', true ) ?: 'upload';
    if ( $html5_source_type === 'link' ) {
        return [
            'type'  => 'external',
            'label' => __( 'External Link', 'vapfem' ),
        ];
    }

    return [
        'type'  => 'self-hosted',
        'label' => __( 'Self Hosted', 'vapfem' ),
    ];
}

/**
 * Input hints for the playlist builder's add surfaces, per playlist type.
 *
 * Kept beside leanpl_create_player_from_url() on purpose: the copy describes
 * exactly what that function accepts, so the accepted-source lists ($audio_exts
 * / $video_exts) and the wording the user reads stay in one place. Audio has no
 * streaming provider — YouTube/Vimeo are rejected with type_mismatch — so the
 * audio strings promise only direct files, and titles from the file name (there
 * is no oEmbed source to fetch from).
 *
 * @param string $playlist_type 'video' or 'audio'.
 * @return array{omnibox: string, omnibox_examples: string, qa_url: string, ba_placeholder: string, ba_desc: string}
 */
function leanpl_get_playlist_source_hints( $playlist_type ) {
    if ( $playlist_type === 'audio' ) {
        return [
            'omnibox'          => __( 'Paste a direct audio file link (MP3, WAV, M4A…)', 'vapfem' ),
            'omnibox_examples' => __( "e.g. https://example.com/song.mp3, https://example.com/episode.m4a,\nor any direct .wav file URL.", 'vapfem' ),
            'qa_url'           => __( 'Direct audio file URL (MP3, WAV, M4A…)', 'vapfem' ),
            'ba_placeholder'   => __( "One URL per line, e.g:\nhttps://example.com/song.mp3\nhttps://example.com/episode.m4a\nhttps://example.com/track.wav", 'vapfem' ),
            'ba_desc'          => __( 'Direct audio file links, one per line. Titles are taken from the file name. Up to 50 per batch.', 'vapfem' ),
        ];
    }

    return [
        'omnibox'          => __( 'Paste a YouTube, Vimeo, Bunny Stream, or direct media link…', 'vapfem' ),
        'omnibox_examples' => __( "e.g. https://www.youtube.com/watch?v=bTqVqk7FSmY, https://vimeo.com/22439234,\nor any direct .mp4 file URL.", 'vapfem' ),
        'qa_url'           => __( 'YouTube, Vimeo, Bunny Stream, or direct media file URL', 'vapfem' ),
        'ba_placeholder'   => __( "One URL per line, e.g:\nhttps://www.youtube.com/watch?v=bTqVqk7FSmY\nhttps://vimeo.com/22439234\nhttps://example.com/video.mp4", 'vapfem' ),
        'ba_desc'          => __( 'YouTube, Vimeo, or direct media file links. Titles are fetched automatically. Up to 50 per batch.', 'vapfem' ),
    ];
}

/**
 * List of every post meta key that can hold a player's source.
 *
 * Used when swapping a track's source (e.g. YouTube → uploaded MP4): every
 * key here gets deleted first so no stale value from the old source type
 * lingers, then only the freshly detected keys are written back.
 *
 * @return string[] Meta keys.
 */
function leanpl_get_player_source_meta_keys() {
    return [
        '_video_type',
        '_youtube_url',
        '_vimeo_url',
        '_bunny_url',
        '_bunny_video',
        '_html5_source_type',
        '_html5_video_url',
        '_video_source',
        '_audio_source_type',
        '_html5_audio_url',
        '_audio_source',
    ];
}

/**
 * Probe a URL's actual content-type via a HEAD request, for the cases the
 * extension-based rules in leanpl_detect_player_source() cannot resolve -
 * chiefly a live radio/video stream, whose address has no file ending to
 * read at all (e.g. ".../groovesalad-128-mp3", a hyphen not a dot).
 *
 * A clean HTTP response is cached, keyed by the URL, so re-pasting the same
 * address is free the second time: a real answer for a few hours, a
 * confirmed 404 for a shorter spell in case the link comes back. A network
 * failure (timeout, DNS, connection refused) is never cached and never
 * treated as an error by the caller - it just means "unknown", so a
 * station having a bad moment isn't remembered as broken for hours and
 * never blocks the person who pasted the link.
 *
 * @param string $url Media URL to probe. Caller is expected to have already
 *                     validated it as a well-formed URL.
 * @return array{kind: string, dead: bool} kind is 'audio', 'video', or
 *         'unknown' (any other/missing content-type, or the request
 *         failed). dead is true only for a confirmed 404.
 */
function leanpl_probe_media_kind( $url ) {
    $url = trim( (string) $url );
    if ( $url === '' ) {
        return [ 'kind' => 'unknown', 'dead' => false ];
    }

    $test_mode = function_exists( 'leanpl_is_test_mode' ) && leanpl_is_test_mode();
    $cache_key = 'leanpl_probe_' . md5( $url );

    if ( ! $test_mode ) {
        $cached = get_transient( $cache_key );
        if ( is_array( $cached ) ) {
            return $cached;
        }
    }

    // wp_safe_remote_head(), not wp_remote_head(): it applies
    // wp_http_validate_url(), which rejects loopback and private-network
    // addresses. This is the SSRF protection for fetching a URL a person
    // typed into a text box, and it is the single most important line here.
    // Redirects are followed (some stations 302 through a redirect whose
    // pre-redirect Content-Type is text/html), and 8 seconds is deliberate -
    // real stations measured during development took as long as 5.5s.
    $response = wp_safe_remote_head( $url, [
        'timeout'     => 8,
        'redirection' => 5,
    ] );

    if ( is_wp_error( $response ) ) {
        return [ 'kind' => 'unknown', 'dead' => false ];
    }

    if ( wp_remote_retrieve_response_code( $response ) === 404 ) {
        $result = [ 'kind' => 'unknown', 'dead' => true ];
        if ( ! $test_mode ) {
            set_transient( $cache_key, $result, 15 * MINUTE_IN_SECONDS );
        }
        return $result;
    }

    $content_type = (string) wp_remote_retrieve_header( $response, 'content-type' );
    $kind         = 'unknown';
    if ( stripos( $content_type, 'audio/' ) === 0 ) {
        $kind = 'audio';
    } elseif ( stripos( $content_type, 'video/' ) === 0 ) {
        $kind = 'video';
    }

    $result = [ 'kind' => $kind, 'dead' => false ];

    if ( ! $test_mode ) {
        set_transient( $cache_key, $result, 6 * HOUR_IN_SECONDS );
    }

    return $result;
}

/**
 * Whether a media URL will be silently blocked by the visitor's browser:
 * the site itself is served over https but the URL is a plain http://
 * address. Browsers block that "mixed content" combination with no error a
 * visitor can act on, so it is worth flagging while the link is still being
 * edited.
 *
 * This has to be a plain scheme comparison, not something read off the
 * probe's HEAD response - the station itself answers our server's request
 * perfectly well (this is exactly the Radio Caroline case). Only the
 * visitor's own browser refuses it, so relying on the probe's answer would
 * never catch the problem.
 *
 * @param string $url Media URL.
 * @return bool
 */
function leanpl_is_insecure_media_url( $url ) {
    return is_ssl() && stripos( trim( (string) $url ), 'http://' ) === 0;
}

/**
 * Detect what kind of media source a URL or attachment is, for a given
 * playlist type.
 *
 * Detection rules:
 *   - YouTube / Vimeo URL (via leanpl_parse_video_url) → video player
 *   - .mp4/.webm/.ogv URL → html5 video via link
 *   - .mp3/.m4a/.aac/.wav/.opus/.oga/.flac URL → audio via link
 *   - .ogg URL → resolved by playlist type (valid for both media kinds)
 *   - attachment_id → decided by attachment MIME type
 *   - still unclear, and $probe is true → leanpl_probe_media_kind() asks
 *     the address directly (live streams: no file ending to read)
 *
 * The detected player type must match $playlist_type, otherwise a
 * type_mismatch error is returned. This is the single shared rule set used
 * by both creating a new track and editing an existing one, so the two
 * flows can never drift apart.
 *
 * @param string $url           Media URL. Mutually exclusive with $attachment_id.
 * @param int    $attachment_id Media library attachment ID.
 * @param string $playlist_type 'video' or 'audio'.
 * @param bool   $probe         Opt-in: when the URL is otherwise unrecognised,
 *                               probe it with a HEAD request before giving up.
 *                               Defaults false so every existing caller keeps
 *                               today's exact behaviour unless it opts in.
 * @return array|WP_Error {
 *     @type string $type Detected player type, 'video' or 'audio'.
 *     @type array  $meta Post meta keys/values to write for this source.
 * }
 */
function leanpl_detect_player_source( $url, $attachment_id, $playlist_type, $probe = false ) {
    $url           = trim( (string) $url );
    $attachment_id = absint( $attachment_id );

    if ( $url === '' && ! $attachment_id ) {
        return new WP_Error( 'missing_source', __( 'Please enter a media URL or choose an upload.', 'vapfem' ) );
    }

    $detected_type = '';
    $source_meta   = [];

    if ( $attachment_id ) {
        $mime = get_post_mime_type( $attachment_id );
        if ( ! $mime ) {
            return new WP_Error( 'invalid_attachment', __( 'That media file could not be found.', 'vapfem' ) );
        }
        if ( strpos( $mime, 'video/' ) === 0 ) {
            $detected_type = 'video';
            $source_meta   = [
                '_video_type'        => 'html5',
                '_html5_source_type' => 'upload',
                '_video_source'      => $attachment_id,
            ];
        } elseif ( strpos( $mime, 'audio/' ) === 0 ) {
            $detected_type = 'audio';
            $source_meta   = [
                '_audio_source_type' => 'upload',
                '_audio_source'      => $attachment_id,
            ];
        } else {
            return new WP_Error( 'unsupported_attachment', __( 'That file is not a video or audio file.', 'vapfem' ) );
        }
    } else {
        if ( ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
            return new WP_Error( 'invalid_url', __( 'That does not look like a valid URL.', 'vapfem' ) );
        }

        $ext = leanpl_get_url_extension( $url );

        // Same endings leanpl_get_audio_mime_type() maps for playback. Some
        // hosts serve opus as application/octet-stream, so the probe below
        // can't rescue it: without the ending here, every save of such a
        // track was rejected.
        $audio_exts = [ 'mp3', 'm4a', 'aac', 'wav', 'opus', 'oga', 'flac' ];
        $video_exts = [ 'mp4', 'webm', 'ogv' ];

        if ( in_array( $ext, $audio_exts, true ) ) {
            $detected_type = 'audio';
            $source_meta   = [
                '_audio_source_type' => 'link',
                '_html5_audio_url'   => esc_url_raw( $url ),
            ];
        } elseif ( $ext === 'ogg' ) {
            // Valid for both media kinds — the playlist type decides.
            if ( $playlist_type === 'audio' ) {
                $detected_type = 'audio';
                $source_meta   = [
                    '_audio_source_type' => 'link',
                    '_html5_audio_url'   => esc_url_raw( $url ),
                ];
            } else {
                $detected_type = 'video';
                $source_meta   = [
                    '_video_type'        => 'html5',
                    '_html5_source_type' => 'link',
                    '_html5_video_url'   => esc_url_raw( $url ),
                ];
            }
        } else {
            $info = leanpl_parse_video_url( $url );

            if ( $info['type'] === 'youtube' ) {
                $detected_type = 'video';
                $source_meta   = [
                    '_video_type'  => 'youtube',
                    '_youtube_url' => esc_url_raw( $url ),
                ];
            } elseif ( $info['type'] === 'vimeo' ) {
                $detected_type = 'video';
                $source_meta   = [
                    '_video_type' => 'vimeo',
                    '_vimeo_url'  => esc_url_raw( $url ),
                ];
            } elseif ( $info['type'] === 'bunny' ) {
                if ( ! leanpl_is_pro_active() ) {
                    return new WP_Error( 'bunny_pro', __( 'Bunny Stream links play with Pro.', 'vapfem' ) );
                }
                $detected_type = 'video';
                $source_meta   = [
                    '_video_type'  => 'bunny',
                    '_bunny_url'   => esc_url_raw( $url ),
                    '_bunny_video' => [
                        'library_id' => $info['library_id'],
                        'guid'       => $info['id'],
                        'host'       => $info['host'],
                    ],
                ];
            } elseif ( in_array( $ext, $video_exts, true ) ) {
                $detected_type = 'video';
                $source_meta   = [
                    '_video_type'        => 'html5',
                    '_html5_source_type' => 'link',
                    '_html5_video_url'   => esc_url_raw( $url ),
                ];
            } elseif ( $probe ) {
                // Layer 3, opt-in only: the extension told us nothing, which
                // is what a live stream address looks like. Ask the address
                // directly instead of guessing "video" by default.
                $probed = leanpl_probe_media_kind( $url );

                if ( $probed['kind'] === 'audio' ) {
                    $detected_type = 'audio';
                    $source_meta   = [
                        '_audio_source_type' => 'link',
                        '_html5_audio_url'   => esc_url_raw( $url ),
                    ];
                } elseif ( $probed['kind'] === 'video' ) {
                    $detected_type = 'video';
                    $source_meta   = [
                        '_video_type'        => 'html5',
                        '_html5_source_type' => 'link',
                        '_html5_video_url'   => esc_url_raw( $url ),
                    ];
                } else {
                    return new WP_Error( 'unsupported_url', __( 'Unsupported media URL. Use a YouTube, Vimeo, or direct media file link.', 'vapfem' ) );
                }
            } else {
                // leanpl_parse_video_url falls back to html5 for anything,
                // so gate on known media extensions to reject junk URLs.
                return new WP_Error( 'unsupported_url', __( 'Unsupported media URL. Use a YouTube, Vimeo, or direct media file link.', 'vapfem' ) );
            }
        }
    }

    if ( $detected_type !== $playlist_type ) {
        $message = $playlist_type === 'audio'
            ? __( 'That URL is a video source, but this is an audio playlist.', 'vapfem' )
            : __( 'That URL is an audio source, but this is a video playlist.', 'vapfem' );
        return new WP_Error( 'type_mismatch', $message );
    }

    return [
        'type' => $detected_type,
        'meta' => $source_meta,
    ];
}

/**
 * Create a published lean_player post from a media URL or attachment.
 *
 * @param array $args {
 *     @type string $url           Media URL. Mutually exclusive with attachment_id.
 *     @type int    $attachment_id Media library attachment ID.
 *     @type string $title         Player title. Optional; falls back to the
 *                                 attachment title or a filename-derived title.
 *     @type int    $poster_id     Optional image attachment ID for _poster.
 *     @type string $duration      Optional manual duration text.
 *     @type string $meta_text     Optional meta text.
 *     @type string $playlist_type 'video' or 'audio'. Default 'video'.
 * }
 * @return array|WP_Error Row data array (id, title, source_type, source_label,
 *                        duration, meta_text) or WP_Error on failure.
 */
function leanpl_create_player_from_url( $args ) {
    $playlist_type = ( isset( $args['playlist_type'] ) && $args['playlist_type'] === 'audio' ) ? 'audio' : 'video';
    $title         = isset( $args['title'] ) ? trim( sanitize_text_field( $args['title'] ) ) : '';
    $url           = isset( $args['url'] ) ? trim( (string) $args['url'] ) : '';
    $attachment_id = isset( $args['attachment_id'] ) ? absint( $args['attachment_id'] ) : 0;

    $detected = leanpl_detect_player_source( $url, $attachment_id, $playlist_type, ! empty( $args['probe'] ) );
    if ( is_wp_error( $detected ) ) {
        return $detected;
    }
    $detected_type = $detected['type'];
    $source_meta   = $detected['meta'];

    /**
     * A connected media service knows its own titles and lengths.
     *
     * A link to a hosted service carries an id, not a name, so a track made
     * from one would otherwise be called after that id. The service fills
     * both in here; whatever the caller passed always wins.
     *
     * @param array  $details       [ 'title' => '', 'duration' => '' ].
     * @param string $url           The link the player is being made from.
     * @param string $detected_type 'video' or 'audio'.
     * @param array  $source_meta   Meta the detection step worked out.
     */
    $source_details = apply_filters( 'leanpl/player/source_details', [ 'title' => '', 'duration' => '' ], $url, $detected_type, $source_meta );

    if ( $title === '' && ! empty( $source_details['title'] ) ) {
        $title = trim( sanitize_text_field( $source_details['title'] ) );
    }

    // Title is optional: fall back to the attachment title, or a title
    // derived from the URL's filename, or a generic placeholder.
    if ( $title === '' ) {
        if ( $attachment_id ) {
            $title = get_the_title( $attachment_id );
        } else {
            $filename = pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_FILENAME );
            $title    = trim( str_replace( [ '-', '_' ], ' ', $filename ) );
            $title    = $title !== '' ? ucwords( $title ) : '';
        }
        if ( $title === '' ) {
            $title = __( 'Untitled', 'vapfem' );
        }
    }

    $post_id = wp_insert_post( [
        'post_type'   => 'lean_player',
        'post_status' => 'publish',
        'post_title'  => $title,
    ], true );

    if ( is_wp_error( $post_id ) ) {
        return new WP_Error( 'insert_failed', __( 'Could not create the player. Please try again.', 'vapfem' ) );
    }

    update_post_meta( $post_id, '_player_type', $detected_type );
    foreach ( $source_meta as $key => $value ) {
        update_post_meta( $post_id, $key, $value );
    }

    $poster_id = isset( $args['poster_id'] ) ? absint( $args['poster_id'] ) : 0;
    if ( $poster_id ) {
        update_post_meta( $post_id, '_poster', $poster_id );
    }

    $duration  = isset( $args['duration'] ) ? sanitize_text_field( $args['duration'] ) : '';
    if ( $duration === '' && ! empty( $source_details['duration'] ) ) {
        $duration = sanitize_text_field( $source_details['duration'] );
    }
    $meta_text = isset( $args['meta_text'] ) ? sanitize_text_field( $args['meta_text'] ) : '';
    if ( $duration !== '' ) {
        update_post_meta( $post_id, '_duration', $duration );
    }
    if ( $meta_text !== '' ) {
        update_post_meta( $post_id, '_meta_text', $meta_text );
    }

    $badge = leanpl_get_player_source_badge( $post_id );

    return [
        'id'           => $post_id,
        'title'        => $title,
        'source_type'  => $badge['type'],
        'source_label' => $badge['label'],
        'duration'     => $duration,
        'meta_text'    => $meta_text,
    ];
}

/**
 * Update an existing lean_player post from builder edit-form args.
 *
 * Same args shape as leanpl_create_player_from_url(), plus the player ID.
 * Returns the same row-data shape the creator returns, so the JS refresh
 * path is identical for "added" and "edited" rows.
 *
 * Unlike create, an empty poster/duration/meta value here clears the
 * existing value rather than being skipped, because editing must be able
 * to remove a value the track already has.
 *
 * @param int   $player_id Existing lean_player post ID.
 * @param array $args      Same shape as leanpl_create_player_from_url().
 * @return array|WP_Error Row data array or WP_Error on failure.
 */
function leanpl_update_player_from_url( $player_id, $args ) {
    $player_id = absint( $player_id );

    if ( ! $player_id || get_post_type( $player_id ) !== 'lean_player' ) {
        return new WP_Error( 'invalid_player', __( 'That track could not be found.', 'vapfem' ) );
    }

    $playlist_type = ( isset( $args['playlist_type'] ) && $args['playlist_type'] === 'audio' ) ? 'audio' : 'video';
    $title         = isset( $args['title'] ) ? trim( sanitize_text_field( $args['title'] ) ) : '';
    $url           = isset( $args['url'] ) ? trim( (string) $args['url'] ) : '';
    $attachment_id = isset( $args['attachment_id'] ) ? absint( $args['attachment_id'] ) : 0;

    $detected = leanpl_detect_player_source( $url, $attachment_id, $playlist_type, ! empty( $args['probe'] ) );
    if ( is_wp_error( $detected ) ) {
        return $detected;
    }
    $detected_type = $detected['type'];
    $source_meta   = $detected['meta'];

    if ( $title === '' ) {
        $title = get_the_title( $player_id );
    }

    wp_update_post( [
        'ID'         => $player_id,
        'post_title' => $title,
    ] );

    update_post_meta( $player_id, '_player_type', $detected_type );

    // Source swap is clean: delete every known source key, then write
    // only the newly detected ones (prevents stale _youtube_url etc.
    // lingering after switching a track from YouTube to an MP4).
    foreach ( leanpl_get_player_source_meta_keys() as $key ) {
        delete_post_meta( $player_id, $key );
    }
    foreach ( $source_meta as $key => $value ) {
        update_post_meta( $player_id, $key, $value );
    }

    // Poster / duration / meta: empty value clears it (create only ever
    // sets non-empty values, but edit must be able to remove one).
    $poster_id = isset( $args['poster_id'] ) ? absint( $args['poster_id'] ) : 0;
    if ( $poster_id ) {
        update_post_meta( $player_id, '_poster', $poster_id );
    } else {
        delete_post_meta( $player_id, '_poster' );
    }

    $duration  = isset( $args['duration'] ) ? sanitize_text_field( $args['duration'] ) : '';
    $meta_text = isset( $args['meta_text'] ) ? sanitize_text_field( $args['meta_text'] ) : '';

    if ( $duration !== '' ) {
        update_post_meta( $player_id, '_duration', $duration );
    } else {
        delete_post_meta( $player_id, '_duration' );
    }

    if ( $meta_text !== '' ) {
        update_post_meta( $player_id, '_meta_text', $meta_text );
    } else {
        delete_post_meta( $player_id, '_meta_text' );
    }

    $badge = leanpl_get_player_source_badge( $player_id );

    return [
        'id'           => $player_id,
        'title'        => $title,
        'source_type'  => $badge['type'],
        'source_label' => $badge['label'],
        'duration'     => $duration,
        'meta_text'    => $meta_text,
    ];
}

/**
 * Read a lean_player post's current data for the builder's edit panel.
 *
 * The inverse of leanpl_detect_player_source(): reads the meta keys that
 * function writes, and rebuilds the url / attachment_id pair the edit form
 * needs to prefill. Exactly one of url / attachment_id is populated,
 * mirroring how the source was originally stored.
 *
 * @param int $player_id Existing lean_player post ID.
 * @return array|WP_Error {
 *     @type int    $id
 *     @type string $title
 *     @type string $url
 *     @type int    $attachment_id
 *     @type string $attachment_url
 *     @type int    $poster_id
 *     @type string $poster_url
 *     @type string $duration
 *     @type string $meta_text
 * } or WP_Error on failure.
 */
function leanpl_get_player_edit_data( $player_id ) {
    $player_id = absint( $player_id );

    if ( ! $player_id || get_post_type( $player_id ) !== 'lean_player' ) {
        return new WP_Error( 'invalid_player', __( 'That track could not be found.', 'vapfem' ) );
    }

    $player_type = get_post_meta( $player_id, '_player_type', true ) ?: 'video';

    $url           = '';
    $attachment_id = 0;

    if ( $player_type === 'audio' ) {
        $source_type = get_post_meta( $player_id, '_audio_source_type', true ) ?: 'upload';
        if ( $source_type === 'link' ) {
            $url = (string) get_post_meta( $player_id, '_html5_audio_url', true );
        } else {
            $attachment_id = absint( get_post_meta( $player_id, '_audio_source', true ) );
        }
    } else {
        $video_type = get_post_meta( $player_id, '_video_type', true ) ?: 'html5';
        if ( $video_type === 'youtube' ) {
            $url = (string) get_post_meta( $player_id, '_youtube_url', true );
        } elseif ( $video_type === 'vimeo' ) {
            $url = (string) get_post_meta( $player_id, '_vimeo_url', true );
        } elseif ( $video_type === 'bunny' ) {
            $url = (string) get_post_meta( $player_id, '_bunny_url', true );
        } else {
            $source_type = get_post_meta( $player_id, '_html5_source_type', true ) ?: 'upload';
            if ( $source_type === 'link' ) {
                $url = (string) get_post_meta( $player_id, '_html5_video_url', true );
            } else {
                $attachment_id = absint( get_post_meta( $player_id, '_video_source', true ) );
            }
        }
    }

    $attachment_url = $attachment_id ? (string) wp_get_attachment_url( $attachment_id ) : '';

    $poster_id  = absint( get_post_meta( $player_id, '_poster', true ) );
    $poster_url = $poster_id ? (string) wp_get_attachment_url( $poster_id ) : '';

    return [
        'id'             => $player_id,
        // Raw title, not get_the_title(): the latter runs the_title display
        // filters (wptexturize turns " - " into an "&#8211;" entity), which
        // would show literally in the edit input and round-trip back into the
        // DB on save. WP's own edit screens read post_title raw for the same
        // reason; the builder row does too (esc_html( $player->post_title )).
        'title'          => (string) get_post_field( 'post_title', $player_id ),
        'url'            => $url,
        'attachment_id'  => $attachment_id,
        'attachment_url' => $attachment_url,
        'poster_id'      => $poster_id,
        'poster_url'     => $poster_url,
        'duration'       => (string) ( get_post_meta( $player_id, '_duration', true ) ?: '' ),
        'meta_text'      => (string) ( get_post_meta( $player_id, '_meta_text', true ) ?: '' ),
    ];
}

