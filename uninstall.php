<?php
/**
 * Kashiwazaki SEO ProfilePage Maker - Uninstall handler
 *
 * WordPress の「プラグイン」画面でこのプラグインを削除したときに 1 回だけ読み込まれる。
 * (停止しただけのときは読み込まれない)
 *
 * 入力したプロフィールと設定は、標準では残す。入れ直せばそのまま使える。
 * 設定の「プラグインを削除するときに、プロフィールと設定も消す」をオンにしているサイトだけ、すべて消す。
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

$ksppm_settings    = get_option( 'ksppm_settings', array() );
$ksppm_delete_data = is_array( $ksppm_settings ) && ! empty( $ksppm_settings['delete_data_on_uninstall'] );

// (1) 一時的な控え (作り直せるもの) と URL 規則は、どちらの場合も片付ける
$transient_prefix = '_transient_ksppm_';
$site_transient_prefix = '_site_transient_ksppm_';
$wpdb->query( $wpdb->prepare(
	"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
	$wpdb->esc_like( $transient_prefix ) . '%',
	$wpdb->esc_like( $site_transient_prefix ) . '%'
) );
// timeout meta も削除 (F12: site transient の timeout 行も削除して孤立行を残さない)
$wpdb->query( $wpdb->prepare(
	"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
	$wpdb->esc_like( '_transient_timeout_ksppm_' ) . '%',
	$wpdb->esc_like( '_site_transient_timeout_ksppm_' ) . '%'
) );
delete_option( 'rewrite_rules' ); // 次の表示で WordPress が作り直す

if ( ! $ksppm_delete_data ) {
	return;
}

// ここから先は、設定で「プロフィールと設定も消す」を選んだサイトだけ
// (2) 全 ksppm_profile CPT の post + meta を削除
$cpt = 'ksppm_profile';
$post_ids = $wpdb->get_col( $wpdb->prepare(
	"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s",
	$cpt
) );
foreach ( $post_ids as $post_id ) {
	wp_delete_post( (int) $post_id, true ); // force delete (skip trash)
}

// (3) 設定を削除
delete_option( 'ksppm_settings' );
delete_site_option( 'ksppm_settings' ); // multisite 用 (将来対応)

// (4) このプラグイン用の権限を全 role から削除
$capabilities = array(
	'edit_ksppm_profile', 'read_ksppm_profile', 'delete_ksppm_profile',
	'edit_ksppm_profiles', 'edit_others_ksppm_profiles', 'publish_ksppm_profiles',
	'read_private_ksppm_profiles', 'delete_ksppm_profiles', 'delete_private_ksppm_profiles',
	'delete_published_ksppm_profiles', 'delete_others_ksppm_profiles',
	'edit_private_ksppm_profiles', 'edit_published_ksppm_profiles',
);
$roles = wp_roles()->roles;
foreach ( $roles as $role_slug => $role_data ) {
	$role = get_role( $role_slug );
	if ( ! $role ) continue;
	foreach ( $capabilities as $cap ) {
		$role->remove_cap( $cap );
	}
}
