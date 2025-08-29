<?php
/**
 * Plugin Name: Hello Shortcode
 * Plugin URI: https://example.com/hello-shortcode
 * Description: Adds a shortcode [hello_message name="YourName"] to display a custom greeting.
 * Version: 1.0.0
 * Author: Pulak It Dev
 * Author URI: https://example.com
 * License: GPL2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HelloShortcode {

    public function __construct() {
        add_shortcode( 'hello_message', [ $this, 'render_shortcode' ] );
    }

    public function render_shortcode( $atts = [], $content = null ) {
        $atts = shortcode_atts( [
            'name' => 'WordPress User',
        ], $atts, 'hello_message' );

        $message = "<div style='padding:10px; border:1px solid #ccc; margin:10px 0; background:#f9f9f9; text-align:center;'>
                        👋 Hello, <strong>{$atts['name']}</strong>! Welcome to my WordPress plugin.
                    </div>";

        return $message;
    }
}

new HelloShortcode();