<?php
/**
 * CE Tech - Hero interno padrão para páginas
 *
 * Adiciona metabox nas páginas para configurar um Hero interno
 * (imagem de fundo, descrição e botão) e renderiza uma faixa visual
 * padronizada nas páginas internas, sem afetar a Home.
 *
 * Carregado em functions.php.
 *
 * @package CE Tech Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------
 * 1. Metabox (admin)
 * ------------------------------------------------------------ */
function cetech_page_hero_add_meta_box() {
	add_meta_box(
		'cetech_page_hero_fields',
		__( 'Hero da Página Interna (CeTech)', 'Divi' ),
		'cetech_page_hero_meta_box_render',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_page', 'cetech_page_hero_add_meta_box' );

function cetech_page_hero_meta_box_render( $post ) {
	wp_nonce_field( 'cetech_page_hero_fields', 'cetech_page_hero_fields_nonce' );

	$enabled     = get_post_meta( $post->ID, '_cetech_page_hero_enabled', true );
	$subtitle    = get_post_meta( $post->ID, '_cetech_page_hero_subtitle', true );
	$btn_text    = get_post_meta( $post->ID, '_cetech_page_hero_btn_text', true );
	$btn_link    = get_post_meta( $post->ID, '_cetech_page_hero_btn_link', true );
	$bg_image_id = absint( get_post_meta( $post->ID, '_cetech_page_hero_bg_image', true ) );

	if ( '' === $enabled ) {
		$enabled = '1';
	}
	?>
	<div class="cetech-page-hero-admin">
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Exibir Hero interno', 'Divi' ); ?></th>
				<td>
					<label for="cetech-page-hero-enabled-1" style="margin-right:12px;">
						<input type="radio" name="_cetech_page_hero_enabled" id="cetech-page-hero-enabled-1" value="1" <?php checked( '1', $enabled ); ?> />
						<?php esc_html_e( 'Ativo', 'Divi' ); ?>
					</label>
					<label for="cetech-page-hero-enabled-0">
						<input type="radio" name="_cetech_page_hero_enabled" id="cetech-page-hero-enabled-0" value="0" <?php checked( '0', $enabled ); ?> />
						<?php esc_html_e( 'Inativo', 'Divi' ); ?>
					</label>
					<p class="description"><?php esc_html_e( 'Quando ativo, exibe o Hero padrão CeTech no topo desta página interna (não afeta a Home).', 'Divi' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label><?php esc_html_e( 'Imagem de fundo', 'Divi' ); ?></label>
				</th>
				<td>
					<?php cetech_page_hero_render_image_field( '_cetech_page_hero_bg_image', $bg_image_id ); ?>
					<p class="description"><?php esc_html_e( 'Imagem panorâmica de fundo (recomendado: 1920×900 px ou maior, JPG/WEBP). Cada página deve ter sua própria imagem.', 'Divi' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="cetech-page-hero-subtitle"><?php esc_html_e( 'Descrição', 'Divi' ); ?></label>
				</th>
				<td>
					<textarea class="large-text" rows="3" name="_cetech_page_hero_subtitle" id="cetech-page-hero-subtitle"><?php echo esc_textarea( $subtitle ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Texto exibido abaixo do título. Deixe em branco para ocultar.', 'Divi' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="cetech-page-hero-btn-text"><?php esc_html_e( 'Texto do botão (opcional)', 'Divi' ); ?></label>
				</th>
				<td>
					<input type="text" class="regular-text" name="_cetech_page_hero_btn_text" id="cetech-page-hero-btn-text" value="<?php echo esc_attr( $btn_text ); ?>" />
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="cetech-page-hero-btn-link"><?php esc_html_e( 'Link do botão (opcional)', 'Divi' ); ?></label>
				</th>
				<td>
					<input type="url" class="regular-text" name="_cetech_page_hero_btn_link" id="cetech-page-hero-btn-link" value="<?php echo esc_url( $btn_link ); ?>" placeholder="https://" />
					<p class="description"><?php esc_html_e( 'O botão só aparece quando texto e link estiverem preenchidos.', 'Divi' ); ?></p>
				</td>
			</tr>
		</table>
		<p class="description" style="margin-top:8px;"><?php esc_html_e( 'O título exibido no Hero é o título da própria página (campo "Título" acima).', 'Divi' ); ?></p>
	</div>
	<?php
}

function cetech_page_hero_render_image_field( $meta_key, $image_id ) {
	$preview = '';

	if ( $image_id ) {
		$preview = wp_get_attachment_image(
			$image_id,
			'large',
			false,
			array( 'style' => 'max-width:360px;height:auto;border-radius:8px;display:block;' )
		);
	}
	?>
	<div class="cetech-page-hero-image-field" data-preview-style="max-width:360px;height:auto;border-radius:8px;display:block;">
		<input type="hidden" name="<?php echo esc_attr( $meta_key ); ?>" value="<?php echo esc_attr( (string) $image_id ); ?>" />
		<div class="cetech-page-hero-image-field__preview"><?php echo $preview; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image escapa. ?></div>
		<p>
			<button type="button" class="button cetech-page-hero-image-field__add" data-media-title="<?php echo esc_attr__( 'Selecionar imagem de fundo', 'Divi' ); ?>"><?php esc_html_e( 'Selecionar imagem', 'Divi' ); ?></button>
			<button type="button" class="button cetech-page-hero-image-field__remove" <?php echo $image_id ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Remover', 'Divi' ); ?></button>
		</p>
	</div>
	<?php
}

/* ------------------------------------------------------------
 * 2. Salvar metabox
 * ------------------------------------------------------------ */
function cetech_page_hero_meta_box_save( $post_id ) {
	if ( ! isset( $_POST['cetech_page_hero_fields_nonce'] ) || ! wp_verify_nonce( $_POST['cetech_page_hero_fields_nonce'], 'cetech_page_hero_fields' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$enabled = '1' === ( isset( $_POST['_cetech_page_hero_enabled'] ) ? (string) $_POST['_cetech_page_hero_enabled'] : '0' ) ? '1' : '0';
	update_post_meta( $post_id, '_cetech_page_hero_enabled', $enabled );

	$subtitle = sanitize_textarea_field( isset( $_POST['_cetech_page_hero_subtitle'] ) ? wp_unslash( $_POST['_cetech_page_hero_subtitle'] ) : '' );
	$subtitle = trim( $subtitle );

	if ( '' === $subtitle ) {
		delete_post_meta( $post_id, '_cetech_page_hero_subtitle' );
	} else {
		update_post_meta( $post_id, '_cetech_page_hero_subtitle', $subtitle );
	}

	$btn_text = sanitize_text_field( isset( $_POST['_cetech_page_hero_btn_text'] ) ? wp_unslash( $_POST['_cetech_page_hero_btn_text'] ) : '' );
	$btn_text = trim( $btn_text );

	if ( '' === $btn_text ) {
		delete_post_meta( $post_id, '_cetech_page_hero_btn_text' );
	} else {
		update_post_meta( $post_id, '_cetech_page_hero_btn_text', $btn_text );
	}

	$btn_link = esc_url_raw( trim( isset( $_POST['_cetech_page_hero_btn_link'] ) ? wp_unslash( $_POST['_cetech_page_hero_btn_link'] ) : '' ) );

	if ( '' === $btn_link ) {
		delete_post_meta( $post_id, '_cetech_page_hero_btn_link' );
	} else {
		update_post_meta( $post_id, '_cetech_page_hero_btn_link', $btn_link );
	}

	$bg_image_id = isset( $_POST['_cetech_page_hero_bg_image'] ) ? absint( $_POST['_cetech_page_hero_bg_image'] ) : 0;

	if ( 0 === $bg_image_id ) {
		delete_post_meta( $post_id, '_cetech_page_hero_bg_image' );
	} else {
		update_post_meta( $post_id, '_cetech_page_hero_bg_image', $bg_image_id );
	}
}
add_action( 'save_post_page', 'cetech_page_hero_meta_box_save' );

/* ------------------------------------------------------------
 * 3. Assets do admin (mídia)
 * ------------------------------------------------------------ */
function cetech_page_hero_admin_enqueue( $hook_suffix ) {
	$screen = get_current_screen();

	if ( ! $screen || 'page' !== $screen->post_type ) {
		return;
	}

	$is_editor = in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true );

	if ( ! $is_editor ) {
		return;
	}

	wp_enqueue_media();

	wp_enqueue_script(
		'cetech-page-hero-admin',
		get_stylesheet_directory_uri() . '/assets/js/cetech-page-hero-admin.js',
		array( 'media-editor' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'cetech_page_hero_admin_enqueue' );

/* ------------------------------------------------------------
 * 4. Assets do front-end
 * ------------------------------------------------------------ */
function cetech_page_hero_enqueue_assets() {
	if ( ! cetech_page_hero_should_render() ) {
		return;
	}

	$theme = wp_get_theme();

	wp_enqueue_style(
		'cetech-page-hero',
		get_stylesheet_directory_uri() . '/assets/css/cetech-page-hero.css',
		array(),
		$theme->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'cetech_page_hero_enqueue_assets' );

/* ------------------------------------------------------------
 * 5. Condição de renderização
 * ------------------------------------------------------------ */
function cetech_page_hero_should_render() {
	if ( is_admin() || is_front_page() || ! is_singular( 'page' ) ) {
		return false;
	}

	$page_id = get_queried_object_id();

	if ( ! $page_id ) {
		return false;
	}

	$enabled = get_post_meta( $page_id, '_cetech_page_hero_enabled', true );

	// Padrão: ativo em todas as páginas internas (pode ser desativado no metabox).
	if ( '' === $enabled || false === $enabled ) {
		return true;
	}

	return '1' === (string) $enabled;
}

/**
 * Classe utilitária no body quando o Hero interno estiver ativo.
 */
function cetech_page_hero_body_class( $classes ) {
	if ( cetech_page_hero_should_render() ) {
		$classes[] = 'cetech-has-page-hero';
	}

	return $classes;
}
add_filter( 'body_class', 'cetech_page_hero_body_class' );

/* ------------------------------------------------------------
 * 6. Renderização do Hero interno
 * ------------------------------------------------------------ */
function cetech_page_hero_render() {
	if ( ! cetech_page_hero_should_render() ) {
		return;
	}

	$page_id     = get_queried_object_id();
	$title       = get_the_title( $page_id );
	$subtitle    = get_post_meta( $page_id, '_cetech_page_hero_subtitle', true );
	$btn_text    = get_post_meta( $page_id, '_cetech_page_hero_btn_text', true );
	$btn_link    = get_post_meta( $page_id, '_cetech_page_hero_btn_link', true );
	$bg_image_id = absint( get_post_meta( $page_id, '_cetech_page_hero_bg_image', true ) );
	$bg_image_url = '';

	if ( $bg_image_id ) {
		$bg_image_url = wp_get_attachment_image_url( $bg_image_id, '2048x2048' );

		if ( ! $bg_image_url ) {
			$bg_image_url = wp_get_attachment_image_url( $bg_image_id, 'full' );
		}
	}

	$style_attr = '';

	if ( $bg_image_url ) {
		$style_attr = ' style="--cetech-page-hero-bg-image: url(\'' . esc_url( $bg_image_url ) . '\');"';
	}

	?>
	<section class="cetech-page-hero" aria-label="<?php echo esc_attr( wp_strip_all_tags( $title ) ); ?>">
		<div class="cetech-page-hero__bg"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Valor montado com esc_url. ?> aria-hidden="true"></div>
		<div class="cetech-page-hero__overlay" aria-hidden="true"></div>
		<div class="cetech-page-hero__inner">
			<div class="cetech-page-hero__content">
				<p class="cetech-page-hero__eyebrow">
					<span class="cetech-page-hero__eyebrow-line" aria-hidden="true"></span>
					<span class="cetech-page-hero__eyebrow-text">CeTech Internet</span>
				</p>
				<h1 class="cetech-page-hero__title"><?php echo esc_html( $title ); ?></h1>
				<?php if ( $subtitle ) : ?>
					<p class="cetech-page-hero__desc"><?php echo esc_html( $subtitle ); ?></p>
				<?php endif; ?>
				<?php if ( $btn_text && $btn_link ) : ?>
					<div class="cetech-page-hero__actions">
						<a class="cetech-page-hero__btn" href="<?php echo esc_url( $btn_link ); ?>">
							<?php echo esc_html( $btn_text ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}
add_action( 'et_before_main_content', 'cetech_page_hero_render', 5 );

/**
 * Preload da imagem de fundo do Hero interno (LCP).
 */
function cetech_page_hero_preload_bg() {
	if ( ! cetech_page_hero_should_render() ) {
		return;
	}

	$page_id     = get_queried_object_id();
	$bg_image_id = absint( get_post_meta( $page_id, '_cetech_page_hero_bg_image', true ) );

	if ( ! $bg_image_id ) {
		return;
	}

	$bg_image_url = wp_get_attachment_image_url( $bg_image_id, '2048x2048' );

	if ( ! $bg_image_url ) {
		$bg_image_url = wp_get_attachment_image_url( $bg_image_id, 'full' );
	}

	if ( ! $bg_image_url ) {
		return;
	}

	echo '<link rel="preload" as="image" href="' . esc_url( $bg_image_url ) . '" fetchpriority="high" />' . "\n";
}
add_action( 'wp_head', 'cetech_page_hero_preload_bg', 2 );
