<?php

function model_portfolio_scripts() {
    wp_enqueue_style('main-style', get_stylesheet_uri());

    wp_enqueue_style('bootstrap-css','https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css', array(), '5.3.2');
    wp_enqueue_style('custom-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('main-styles', get_template_directory_uri() . '/assets/css/main.css');
    
    wp_enqueue_script('bootstrap-js','https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',array('jquery'), '5.3.2',true );
    wp_enqueue_script('custom-script', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), null, true);
    
}
add_action('wp_enqueue_scripts', 'model_portfolio_scripts');

function model_portfolio_setup() {
    register_nav_menus(array(
        'header-menu' => __('Header menu', 'model-portfolio'),
    ));

    add_theme_support('post-thumbnails');

    add_theme_support('title-tag');
}

if (function_exists('acf_add_options_page')) {
    
    acf_add_options_page(array(
        'page_title'    => 'Настройки сайта',
        'menu_title'    => 'Настройки сайта',
        'menu_slug'     => 'site-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false,
        'position'      => 30,
        'icon_url'      => 'dashicons-admin-generic'
    ));
}
add_action('after_setup_theme', 'model_portfolio_setup');

function theme_add_fancybox() {
    wp_enqueue_style(
        'fancybox-css',
        'https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css',
        [],
        null
    );

    wp_enqueue_script(
        'fancybox-js',
        'https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js',
        [],
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'theme_add_fancybox');

add_action('wpcf7_before_send_mail', 'send_to_telegram_only', 10, 1);
function send_to_telegram_only($contact_form) {
    $submission = WPCF7_Submission::get_instance();
    if (!$submission) return;

    $data = $submission->get_posted_data();

    $bot_token = '8581210853:AAGrdgbreK0R0ROUkt1xrySl4TySVY3RgVQ';
    $chat_id   = '-5280207335';

   $telegram = $data['your-tg'] ?? '-';

if (!empty($telegram) && $telegram !== '-') {
    if (strpos($telegram, 'https://t.me/') === 0 || strpos($telegram, 'http://t.me/') === 0 || strpos($telegram, 't.me/') !== false) {
        $telegram_link = $telegram;
        $display_text = $telegram;
    } else {
        $clean_username = ltrim($telegram, '@');
        $telegram_link = 'https://t.me/' . $clean_username;
        $display_text = $telegram;
    }
    $telegram_display = $telegram_link;
} else {
    $telegram_display = '-';
}

$message = "📩 Новая заявка с сайта\n\n";
$message .= "👤 Имя: " . ($data['your-name'] ?? '-') . "\n";
$message .= "📞 Телеграм: " . $telegram_display . "\n";
$message .= "✉ Сообщение: " . ($data['your-message'] ?? '-') . "\n";

    $response = wp_remote_post(
        "https://api.telegram.org/bot{$bot_token}/sendMessage",
        [
            'timeout' => 20,
            'body' => [
                'chat_id' => $chat_id,
                'text' => $message,
            ],
        ]
    );

    if (is_wp_error($response)) {
        error_log('Telegram error: ' . $response->get_error_message());
        $submission->set_response('Произошла ошибка при отправке заявки. Попробуйте позже.');
    }
    add_filter('wpcf7_skip_mail', '__return_true');
}

add_filter('wpcf7_ajax_json_echo', 'custom_cf7_ajax_response', 10, 2);
function custom_cf7_ajax_response($response, $result) {
    if ($result['status'] === 'mail_sent') {
        $response['message'] = 'Ваша заявка успешно отправлена!';
    }
    return $response;
}