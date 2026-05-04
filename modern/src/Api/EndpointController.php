<?php
declare(strict_types=1);

namespace Neuraldev\ProductManager\Api;

use WP_REST_Request;
use WP_REST_Response;
use WP_Query;

class EndpointController {
    public static function getProducts(WP_REST_Request $request): WP_REST_Response {
        $query = new WP_Query([
            'post_type' => 'product',
            'posts_per_page' => $request->get_param('per_page') ?? 10,
            'paged' => $request->get_param('page') ?? 1,
        ]);
        
        $products = array_map(function ($post) {
            return [
                'id' => $post->ID,
                'name' => $post->post_title,
                'description' => $post->post_content,
                'price' => get_post_meta($post->ID, '_price', true),
            ];
        }, $query->posts);
        
        return new WP_REST_Response([
            'products' => $products,
            'total' => $query->found_posts,
            'pages' => $query->max_num_pages,
        ]);
    }
}
