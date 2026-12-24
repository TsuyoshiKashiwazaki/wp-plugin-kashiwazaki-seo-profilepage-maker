<?php
/**
 * Shortcode (FRO-01, FRO-14)
 * [kashiwazaki_profilepage id="123" section="all" layout="page7_like"]
 * [kashiwazaki_profile section="books"]
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class KSPPM_Shortcode {

	public static function init() {
		add_shortcode( 'kashiwazaki_profilepage', array( __CLASS__, 'render' ) );
		add_shortcode( 'kashiwazaki_profile', array( __CLASS__, 'render' ) );
		// (v0.0.15-beta): 汎用 namespace alias 追加 (作者名 namespace の長期固定回避)
		add_shortcode( 'ksppm_profile', array( __CLASS__, 'render' ) );
	}

	/**
	 * 番号を指定しないときに出すプロフィール。設定のメインプロフィール、無ければいちばん新しく公開したもの。
	 *
	 * @return int 投稿 ID (無ければ 0)
	 */
	public static function main_profile_id() {
		$settings = get_option( KSPPM_OPTION_KEY, array() );
		$main_id  = isset( $settings['main_profile_post'] ) ? absint( $settings['main_profile_post'] ) : 0;
		// 選んだ人がもう削除されていたら、選んでいないときと同じ
		if ( $main_id && get_post_type( $main_id ) === KSPPM_CPT && get_post_status( $main_id ) !== 'trash' ) return $main_id;

		// 管理者が見ても同じ人になるよう、公開中のものだけから選ぶ
		$q = new WP_Query( array(
			'post_type'      => KSPPM_CPT,
			'post_status'    => 'publish',
			'has_password'   => false,
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
			'no_found_rows'  => true,
		) );
		return ! empty( $q->posts ) ? (int) $q->posts[0] : 0;
	}

	public static function render( $atts ) {
		$atts = shortcode_atts(
			array(
				'id'       => 0,
				'section'  => 'all',
				'layout'   => '', // 未指定なら設定の並び順に従う
			),
			$atts,
			'kashiwazaki_profilepage'
		);

		// 番号は「#16」の形でも受け取る。番号として読めないときは、別の人を出さずに何も出さない
		$id = ltrim( trim( (string) $atts['id'] ), '#' );
		if ( $id !== '' && ! ctype_digit( $id ) ) return '<!-- KSPPM: id は数字で指定してください -->';
		$post_id = absint( $id );
		if ( ! $post_id ) $post_id = self::main_profile_id();
		if ( ! $post_id ) return '<!-- KSPPM: プロフィール未作成 -->';

		return KSPPM_Frontend::render( $post_id, array(
			'section'  => sanitize_key( $atts['section'] ) ?: 'all',
			'layout'   => sanitize_key( $atts['layout'] ),
		) );
	}
}
