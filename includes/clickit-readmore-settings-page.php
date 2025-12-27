<?php
if (!defined('ABSPATH')) exit;

/**
 * Register settings
 */
function clickit_readmore_register_settings()
{

    register_setting('clickit_readmore_settings_group', 'readmore_btn_bg', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    register_setting('clickit_readmore_settings_group', 'readmore_btn_bg_hover', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    register_setting('clickit_readmore_settings_group', 'readmore_btn_color', array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    register_setting('clickit_readmore_settings_group', 'readmore_btn_color_hover',  array(
        'type' => 'string',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    register_setting('clickit_readmore_settings_group', 'readmore_btn_size', array(
        'type' => 'integer',
        'sanitize_callback' => 'absint'
    ));
    register_setting('clickit_readmore_settings_group', 'readmore_btn_padding', array(
        'type' => 'string',
        'sanitize_callback' => 'clickit_sanitize_padding'
    ));

    add_settings_section(
        'clickit_readmore_section',
        'Read More Button Settings',
        function () {
            echo '<p>Customize Read More button styles.</p>';
        },
        'clickit-readmore'
    );

    // Add fields
    add_settings_field(
        'readmore_btn_bg',
        'Button Background Color',
        function () {
            echo '<input type="color" name="readmore_btn_bg" value="' . esc_attr(get_option('readmore_btn_bg', '#0073aa')) . '" class="regular-text">';
        },
        'clickit-readmore',
        'clickit_readmore_section'
    );

    add_settings_field(
        'readmore_btn_bg_hover',
        'Button Hover Background Color',
        function () {
            echo '<input type="color" name="readmore_btn_bg_hover" value="' . esc_attr(get_option('readmore_btn_bg_hover', '#005177')) . '" class="regular-text">';
        },
        'clickit-readmore',
        'clickit_readmore_section'
    );



    add_settings_field(
        'readmore_btn_color',
        'Button Text Color',
        function () {
            echo '<input type="color" name="readmore_btn_color" value="' . esc_attr(get_option('readmore_btn_color', '#ffffff')) . '" class="regular-text">';
        },
        'clickit-readmore',
        'clickit_readmore_section'
    );


    add_settings_field(
        'readmore_btn_color_hover',
        'Button Hover Text Color',
        function () {
            echo '<input type="color" name="readmore_btn_color_hover" value="' . esc_attr(get_option('readmore_btn_color_hover', '#ffffff')) . '" class="regular-text">';
        },
        'clickit-readmore',
        'clickit_readmore_section'
    );

    add_settings_field(
        'readmore_btn_size',
        'Button Text Size (px)',
        function () {
            echo '<input type="number" name="readmore_btn_size" value="' . esc_attr(get_option('readmore_btn_size', 18)) . '" class="small-text">';
        },
        'clickit-readmore',
        'clickit_readmore_section'
    );

    add_settings_field(
        'readmore_btn_padding',
        'Button Padding (e.g. 6px 12px)',
        function () {
            echo '<input type="text" name="readmore_btn_padding" value="' . esc_attr(get_option('readmore_btn_padding', '10px 20px')) . '" class="regular-text">';
        },
        'clickit-readmore',
        'clickit_readmore_section'
    );
}
add_action('admin_init', 'clickit_readmore_register_settings');

add_action('admin_menu', function () {
    add_options_page(
        'Read More Settings',
        'Read More',
        'manage_options',
        'clickit-readmore',
        'clickit_readmore_settings_page'
    );
});

function clickit_sanitize_padding($value)
{
    return preg_replace('/[^0-9pxrem% .-]/', '', $value);
}



/**
 * Render settings page
 */
function clickit_readmore_settings_page()
{
?>
    <div class="wrap">
        <h1>Read More Settings</h1>

        <form method="post" action="options.php">
            <?php
            settings_fields('clickit_readmore_settings_group');
            do_settings_sections('clickit-readmore');
            submit_button();
            ?>
        </form>


    </div>
<?php
}
