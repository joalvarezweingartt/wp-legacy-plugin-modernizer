<?php
declare(strict_types=1);

namespace Neuraldev\ProductManager;

class Plugin {
    private static ?Plugin $instance = null;
    
    public static function init(): void {
        if (self::$instance === null) {
            self::$instance = new self();
        }
    }
    
    public function __construct() {
        add_action('init', [$this, 'registerPostType']);
        add_action('rest_api_init', [$this, 'registerRoutes']);
    }
    
    public function registerPostType(): void {
        register_post_type('product', [
            'labels' => ['name' => 'Products', 'singular_name' => 'Product'],
            'public' => true,
            'has_archive' => true,
            'show_in_rest' => true,
            'supports' => ['title', 'editor', 'custom-fields'],
        ]);
    }
    
    public function registerRoutes(): void {
        register_rest_route('product-manager/v1', '/products', [
            'methods' => 'GET',
            'callback' => [Api\EndpointController::class, 'getProducts'],
            'permission_callback' => '__return_true',
        ]);
    }
}
