<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Description: Hiển thị thống kê khóa học và học viên cho LearnPress.
 * Version: 1.0
 * Author: [Nguyễn Văn Nghĩa]
 */

if ( ! defined( 'ABSPATH' ) ) exit; 

// ==========================================
// BƯỚC 1: HÀM LẤY DỮ LIỆU (LOGIC)
// ==========================================
function lp_get_stats_data() {
    global $wpdb;

    // Lấy tổng số khóa học đã xuất bản
    $total_courses = wp_count_posts('lp_course')->publish;

    // Lấy tổng số học viên duy nhất từ bảng tiến độ học tập của LearnPress
    $table_items = $wpdb->prefix . 'learnpress_user_items';
    $total_students = $wpdb->get_var("SELECT COUNT(DISTINCT user_id) FROM $table_items");

    // Lấy số lượng khóa học đã hoàn thành 
    $completed_courses = $wpdb->get_var("SELECT COUNT(*) FROM $table_items WHERE status = 'completed' AND item_type = 'lp_course'");

    return array(
        'courses'   => $total_courses,
        'students'  => (int)$total_students,
        'completed' => (int)$completed_courses
    );
}

// ==========================================
// BƯỚC 2: HIỂN THỊ TRONG ADMIN (DASHBOARD WIDGET)
// ==========================================
add_action('wp_dashboard_setup', 'lp_stats_dashboard_widget');

function lp_stats_dashboard_widget() {
    wp_add_dashboard_widget('lp_stats_widget', 'LearnPress Statistics Quick View', 'lp_stats_widget_display');
}

function lp_stats_widget_display() {
    $stats = lp_get_stats_data();
    echo '<div class="main">';
    echo '<ul>';
    echo '<li><strong>Tổng khóa học hiện có:</strong> ' . $stats['courses'] . '</li>';
    echo '<li><strong>Học viên đã đăng ký:</strong> ' . $stats['students'] . '</li>';
    echo '<li><strong>Khóa học đã hoàn thành:</strong> ' . $stats['completed'] . '</li>';
    echo '</ul>';
    echo '</div>';
}

// ==========================================
// BƯỚC 3: HIỂN THỊ Ở TRANG CHỦ (SHORTCODE)
// ==========================================
add_shortcode('lp_total_stats', 'lp_stats_shortcode_display');

function lp_stats_shortcode_display() {
    $stats = lp_get_stats_data();
    
    $html = '<div class="lp-stats-wrapper" style="font-family: Arial, sans-serif; background: #ffffff; border: 1px solid #e1e1e1; border-radius: 12px; padding: 25px; max-width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 20px 0;">'; 
    $html .= '<h3 style="margin: 0 0 20px 0; color: #2c3e50; text-align: center; border-bottom: 2px solid #3498db; padding-bottom: 10px;">Thống Kê Hệ Thống</h3>';
    

    $html .= '<div style="display: flex; flex-direction: column; gap: 15px;">';
    
    // Mục 1: Tổng khóa học
    $html .= '<div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: #f8f9fa; border-left: 5px solid #3498db; border-radius: 4px;">';
    $html .= '<span style="color: #7f8c8d; font-weight: bold;">📚 Tổng khóa học:</span>';
    $html .= '<span style="font-size: 1.2em; color: #2980b9; font-weight: 800;">' . $stats['courses'] . '</span>';
    $html .= '</div>';
    
    // Mục 2: Tổng học viên
    $html .= '<div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: #f8f9fa; border-left: 5px solid #2ecc71; border-radius: 4px;">';
    $html .= '<span style="color: #7f8c8d; font-weight: bold;">👥 Tổng học viên:</span>';
    $html .= '<span style="font-size: 1.2em; color: #27ae60; font-weight: 800;">' . $stats['students'] . '</span>';
    $html .= '</div>';
    
    // Mục 3: Khóa học hoàn thành
    $html .= '<div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: #f8f9fa; border-left: 5px solid #e67e22; border-radius: 4px;">';
    $html .= '<span style="color: #7f8c8d; font-weight: bold;">✅ Đã hoàn thành:</span>';
    $html .= '<span style="font-size: 1.2em; color: #d35400; font-weight: 800;">' . $stats['completed'] . '</span>';
    $html .= '</div>';
    
    $html .= '</div>'; 
    $html .= '</div>'; 
    
    return $html;
}