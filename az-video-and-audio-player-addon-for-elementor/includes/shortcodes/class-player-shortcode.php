<?php
namespace LeanPL\Shortcodes;
use LeanPL\Assets_Manager;
use LeanPL\Player_Renderer;
use LeanPL\Config_Merger;
use LeanPL\Metaboxes;

/**
 * Player Shortcode Class
 * Handles [lean_player] shortcode functionality
 * Renders players from lean_player post type
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class Player_Shortcode {

    /**
     * Instance of this class
     */
    private static $instance = null;

    /** Source keys swapped in by render_with_source(), for one render only. */
    private $source_override = [];

    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->init();
    }

    /**
     * Initialize shortcode
     */
    public function init() {
        add_action('init', [$this, 'register_shortcode']);
    }

    /**
     * Register player shortcode
     */
    public function register_shortcode() {
        add_shortcode('lean_player', [$this, 'render_player_shortcode']);
    }

    /**
     * Render a saved player with its media swapped for another one. Every
     * other setting still comes from the saved player.
     *
     * @param int   $post_id Player post ID.
     * @param array $source  Keys from leanpl_source_override_from_value(),
     *                       plus 'poster' and, for audio, 'audio_title'.
     * @return string
     */
    public function render_with_source($post_id, array $source) {
        $this->source_override = $source;
        try {
            return $this->render_player_shortcode(['id' => $post_id]);
        } finally {
            $this->source_override = [];
        }
    }

    /**
     * Player shortcode handler
     * 
     * Usage:
     * [lean_player id="123"]
     * 
     * @param array $atts Shortcode attributes
     * @param string|null $content Shortcode content (unused)
     * @return string Shortcode output
     */
    public function render_player_shortcode($atts, $content = null) {
        global $wp_scripts;
        
        if (is_admin() && !leanpl_is_elementor_editor() && !apply_filters('leanpl/shortcode/render_in_admin', false)) {
            // Don't render in admin area except in Elementor editor, or when
            // a caller (e.g. a background request rendering a single embed)
            // explicitly allows it via the filter.
            return '';
        }

        // Ensure assets are loaded even used with do_shortcode()
        if( !wp_script_is('leanpl-main', 'enqueued') ){
            Assets_Manager::get_instance()->load_assets_by_context('frontend');
        }

        // Get post ID from attributes
        $post_id = $this->get_post_id($atts);
        
        if (!$post_id) {
            return $this->render_error(__('Player ID is required. Usage: [lean_player id="123"]', 'vapfem'));
        }

        // Get the post
        $post = get_post($post_id);
        
        if (!$post || $post->post_type !== 'lean_player') {
            return $this->render_error(__('Player not found.', 'vapfem'));
        }

        if ( ! in_array( $post->post_status, [ 'publish', 'draft' ], true ) ) {
            return $this->render_error( __( 'Player not found.', 'vapfem' ) );
        }

        // Lets other code replace this player's output entirely (a string
        // return wins; null renders the player as usual).
        $pre = apply_filters( 'leanpl/player/pre_render', null, $post_id );
        if ( is_string( $pre ) ) {
            return $pre;
        }

        // Player type must be set
        $player_type = Metaboxes::get_field_value($post_id, '_player_type');
        if (!$player_type) {
            return $this->render_error(__('Player type is not set.', 'vapfem'));
        }

        // Prepare instance config from post meta
        $config = [];

        $config['autoplay'] = Metaboxes::get_field_value($post_id, '_autoplay');
        $config['muted'] = Metaboxes::get_field_value($post_id, '_muted');
        $config['loop'] = Metaboxes::get_field_value($post_id, '_loop');
        $config['volume'] = Metaboxes::get_field_value($post_id, '_volume');
        $config['invert_time'] = Metaboxes::get_field_value($post_id, '_invert_time');
        $config['seek_time'] = Metaboxes::get_field_value($post_id, '_seek_time');
        $config['tooltips_seek'] = Metaboxes::get_field_value($post_id, '_tooltips_seek');
        $config['speed_selected'] = Metaboxes::get_field_value($post_id, '_speed_selected');
        $config['storage_enabled'] = Metaboxes::get_field_value($post_id, '_storage_enabled');
        $config['video_type'] = Metaboxes::get_field_value($post_id, '_video_type');
        $config['poster'] = Metaboxes::get_field_value($post_id, '_poster');
        $config['click_to_play'] = Metaboxes::get_field_value($post_id, '_click_to_play');
        $config['fullscreen_enabled'] = Metaboxes::get_field_value($post_id, '_fullscreen_enabled');
        $config['hide_controls'] = Metaboxes::get_field_value($post_id, '_hide_controls');
        $config['reset_on_end'] = Metaboxes::get_field_value($post_id, '_reset_on_end');
        $config['tooltips_controls'] = Metaboxes::get_field_value($post_id, '_tooltips_controls');
        $config['preload'] = Metaboxes::get_field_value($post_id, '_preload');

        // Per-player video aspect ratio (empty = automatic). Plyr "W:H" form.
        // A shape outside leanpl_get_ratio_options() is treated as automatic:
        // '_ratio' was free text through 3.3.1, so a player can still hold
        // something the picker does not offer ('21:9', '2.35:1'), and the
        // picker already falls back to Automatic for it. Applying it anyway
        // would leave the edit screen saying one thing and the rendered player
        // doing another.
        //
        // Deliberately here and not in Player_Renderer: the Elementor widgets
        // and [lean_video] both expose a free-text ratio ("e.g. 16:9 or 4:3 or
        // other") and must keep accepting any shape. This is the only path that
        // reads the '_ratio' post meta, so it is the only one to gate.
        $per_player_ratio = Metaboxes::get_field_value($post_id, '_ratio');
        if (!empty($per_player_ratio) && isset(leanpl_get_ratio_options()[$per_player_ratio])) {
            $config['ratio'] = $per_player_ratio;
        }

        // Per-player max height for portrait (9:16-style) videos (empty = use global default).
        $per_player_max_h = Metaboxes::get_field_value($post_id, '_portrait_max_height');
        if (!empty($per_player_max_h)) {
            $config['portrait_max_height'] = $per_player_max_h;
        }

        // Per-player Max Width + Alignment (empty width = fill the space).
        // Saved players only: playlists build their config elsewhere and
        // never read these keys. The renderer validates both before use.
        $per_player_max_w = Metaboxes::get_field_value($post_id, '_max_width');
        if (!empty($per_player_max_w)) {
            $config['max_width']    = $per_player_max_w;
            $config['player_align'] = Metaboxes::get_field_value($post_id, '_player_align');
        }

        // Per-player controls (empty array means inherit from global)
        // If empty array or not set, controls will inherit from global/defaults via Config_Merger
        $per_player_controls = Metaboxes::get_field_value($post_id, '_controls');
        if (is_array($per_player_controls) && !empty($per_player_controls)) {
            $config['controls'] = $per_player_controls;
        }

        // Per-player accent color (empty string means inherit from global)
        $per_player_primary_color = Metaboxes::get_field_value($post_id, '_primary_color');
        if (!empty($per_player_primary_color)) {
            $config['per_player_primary_color'] = $per_player_primary_color;
        }

        // Per-player layout preset (empty string means inherit from global)
        $per_player_layout = Metaboxes::get_field_value($post_id, '_player_layout');
        if (!empty($per_player_layout)) {
            $config['player_layout'] = $per_player_layout;
        }

        // Special processing (not direct match)
        if ($player_type === 'video') {
            $this->process_video_source($post_id, $config);
        } elseif ($player_type === 'audio') {
            $this->process_audio_source($post_id, $config);
        }

        // Process poster
        $config['poster'] = $this->process_poster($post_id);

        // Audio title. With a poster: custom text wins, empty falls back to
        // the post title — unchanged from before this field existed, so
        // upgraded sites with a poster keep showing what they always showed.
        // Without a poster: no auto fallback. A no-poster player that never
        // touched this field must stay silent (that's most existing audio
        // players), so only genuinely explicit text turns a title on — and
        // even then, the renderer only displays it on the Classic layout
        // (render_html5_audio_markup()).
        if ($player_type === 'audio') {
            $custom_title = Metaboxes::get_field_value($post_id, '_audio_title');
            if (!empty($config['poster'])) {
                $config['audio_title'] = !empty($custom_title) ? $custom_title : get_the_title($post_id);
            } elseif (!empty($custom_title)) {
                $config['audio_title'] = $custom_title;
            }
            $config['audio_title_enabled'] = Metaboxes::get_field_value($post_id, '_audio_title_enabled') !== '0';
        }

        // A widget swapped this player's media (render_with_source()): the new
        // source, poster and title replace the saved ones, nothing else does.
        if ($this->source_override) {
            $config = array_merge($config, $this->source_override);
            if (isset($config['audio_title']) && '' === $config['audio_title']) {
                unset($config['audio_title']);
            }
        }

        $renderer = Player_Renderer::get_instance();

        ob_start();
        
        if ($player_type === 'audio') {
            $renderer->render_audio_player($config, $post_id);
        } else {
            $renderer->render_video_player($config, $post_id);
        }
        
        return ob_get_clean();
    }

    /**
     * Get post ID from shortcode attributes
     * 
     * @param array $atts Shortcode attributes
     * @return int|null Post ID or null
     */
    private function get_post_id($atts) {
        // Get post ID from attributes
        if (isset($atts['id'])) {
            $post_id = absint($atts['id']);
            return $post_id > 0 ? $post_id : null;
        }

        return null;
    }

    /**
     * Process poster field
     * 
     * @param int $post_id Post ID
     * @return string|null Poster URL or null
     */
    private function process_poster($post_id) {
        $poster_id = Metaboxes::get_field_value($post_id, '_poster');
        
        if (!$poster_id) {
            return null;
        }

        // If numeric, it's an attachment ID
        if (is_numeric($poster_id)) {
            return wp_get_attachment_image_url($poster_id, 'full');
        }

        // Already a URL
        return esc_url_raw($poster_id);
    }

    /**
     * Process audio source field
     * 
     * @param int $post_id Post ID
     * @param array &$config Config array (passed by reference)
     * @return void
     */
    private function process_audio_source($post_id, &$config) {
        // Get audio source type (raw post meta - Config_Merger will handle priority)
        $audio_source_type = get_post_meta($post_id, '_audio_source_type', true);
        if (!$audio_source_type) {
            $audio_source_type = 'upload';
        }

        $audio_url = '';

        // Get audio URL based on source type
        if ($audio_source_type === 'upload') {
            // Media library upload
            $audio_source = get_post_meta($post_id, '_audio_source', true);
            if ($audio_source) {
                $audio_url = is_numeric($audio_source) 
                    ? wp_get_attachment_url($audio_source) 
                    : esc_url_raw($audio_source);
            }
        } else {
            // Direct URL (CDN/link)
            $html5_audio_url = get_post_meta($post_id, '_html5_audio_url', true);
            if ($html5_audio_url) {
                $audio_url = esc_url_raw($html5_audio_url);
            }
        }

        if ($audio_url) {
            $config['url'] = $audio_url;
        }
    }

    /**
     * Process video source fields
     * 
     * @param int $post_id Post ID
     * @param array &$config Config array (passed by reference)
     * @return void
     */
    private function process_video_source($post_id, &$config) {
        // Get video type (raw post meta - Config_Merger will handle priority)
        $video_type = get_post_meta($post_id, '_video_type', true);
        if (!$video_type) {
            $video_type = 'youtube';
        }
        
        $config['video_type'] = $video_type;

        // Process based on video type
        if ($video_type === 'youtube') {
            $this->process_youtube_source($post_id, $config);
        } elseif ($video_type === 'vimeo') {
            $this->process_vimeo_source($post_id, $config);
        } else {
            $this->process_html5_source($post_id, $config);
        }
    }

    /**
     * Process YouTube source
     * 
     * @param int $post_id Post ID
     * @param array &$config Config array (passed by reference)
     * @return void
     */
    private function process_youtube_source($post_id, &$config) {
        $youtube_url = get_post_meta($post_id, '_youtube_url', true);
        
        if (!$youtube_url) {
            return;
        }

        $video_info = leanpl_parse_video_url($youtube_url);
        $config['video_id'] = $video_info['id'];
        $config['sources'] = [];
    }

    /**
     * Process Vimeo source
     * 
     * @param int $post_id Post ID
     * @param array &$config Config array (passed by reference)
     * @return void
     */
    private function process_vimeo_source($post_id, &$config) {
        $vimeo_url = get_post_meta($post_id, '_vimeo_url', true);
        
        if (!$vimeo_url) {
            return;
        }

        $video_info = leanpl_parse_video_url($vimeo_url);
        $config['video_id'] = $video_info['id'];
        $config['sources'] = [];
    }

    /**
     * Process HTML5 video source
     * 
     * @param int $post_id Post ID
     * @param array &$config Config array (passed by reference)
     * @return void
     */
    private function process_html5_source($post_id, &$config) {
        // Get HTML5 source type (raw post meta - Config_Merger will handle priority)
        $html5_source_type = get_post_meta($post_id, '_html5_source_type', true);
        if (!$html5_source_type) {
            $html5_source_type = 'link';
        }

        $video_url = '';

        // Get video URL based on source type
        if ($html5_source_type === 'upload') {
            // Media library upload
            $video_source = get_post_meta($post_id, '_video_source', true);
            if ($video_source) {
                $video_url = is_numeric($video_source) 
                    ? wp_get_attachment_url($video_source) 
                    : esc_url_raw($video_source);
            }
        } else {
            // Direct URL (CDN/link)
            $html5_video_url = get_post_meta($post_id, '_html5_video_url', true);
            if ($html5_video_url) {
                $video_url = esc_url_raw($html5_video_url);
            }
        }

        // Parse video URL to create HTML5 sources
        if ($video_url) {
            $video_info = leanpl_parse_video_url($video_url);
            $config['video_id'] = $video_info['id'];
            $config['sources'] = $video_info['sources'];
        }
    }

    /**
     * Render error message
     * 
     * @param string $message Error message
     * @return string Error HTML
     */
    private function render_error($message) {
        return sprintf(
            '<div class="lpl-error" style="padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; border-radius: 4px;">%s</div>',
            esc_html($message)
        );
    }
}

// Initialize the player shortcode
Player_Shortcode::get_instance();

