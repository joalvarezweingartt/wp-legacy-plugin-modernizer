<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Neuraldev\ProductManager\Plugin;

class PluginTest extends TestCase {
    public function testPluginCanBeInstanced(): void {
        $plugin = new Plugin();
        $this->assertInstanceOf(Plugin::class, $plugin);
    }
    
    public function testRestRouteIsRegistered(): void {
        $routes = rest_get_server()->get_routes();
        $this->assertArrayHasKey('product-manager/v1/products', $routes);
    }
}
