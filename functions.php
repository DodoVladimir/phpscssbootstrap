<?php
// Безопасность: запрет прямого доступа
if (!defined('ABSPATH')) exit;

// Подключение вспомогательных файлов
require_once get_template_directory() . '/inc/theme-setup.php';

// Регистрация стилей и скриптов
function my_theme_scripts() {
    $ver = 0.01;
    // Стили
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
    wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/main.css');
    
    // Скрипты
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/jquery.min.js', array(), '3.7.1', true, $ver);
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), '5.3.0', true, $ver);
    wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0', true, $ver);
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');

// Поддержка функций темы
function my_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list'));
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'my-theme'),
    ));
}
add_action('after_setup_theme', 'my_theme_setup');