<?php
declare(strict_types=1);

namespace Neuraldev\ProductManager\Admin;

class SettingsPage {
    public static function render(): void {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        ?>
        <div class="wrap">
            <h1>Product Manager Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('product_manager'); ?>
                <table class="form-table">
                    <tr>
                        <th>Products per page</th>
                        <td><input type="number" name="pm_products_per_page" value="<?php echo esc_attr(get_option('pm_products_per_page', 20)); ?>" /></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
