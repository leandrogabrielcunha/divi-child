<?php
/**
 * CE Tech - Header global customizado
 *
 * Estrutura do cabecalho (logo + menu + acoes) renderizada no topo do
 * conteudo via hook proprio do Divi (et_before_main_content).
 * O header nativo do Divi e ocultado por CSS (style.css).
 *
 * Carregado em functions.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------
 * 1. Local de menu "Menu Principal"
 * ------------------------------------------------------------ */
function cetech_register_header_menu() {
	register_nav_menus(
		array(
			'cetech-header' => 'CE Tech - Menu Principal',
		)
	);
}
add_action( 'after_setup_theme', 'cetech_register_header_menu' );

/* ------------------------------------------------------------
 * 2. Scripts do header (menu mobile)
 * ------------------------------------------------------------ */
function cetech_header_enqueue_assets() {
	$theme = wp_get_theme();

	wp_enqueue_script(
		'cetech-header',
		get_stylesheet_directory_uri() . '/header.js',
		array(),
		$theme->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'cetech_header_enqueue_assets' );

/* ------------------------------------------------------------
 * 3. URLs dos botoes de acao
 * ------------------------------------------------------------ */

/**
 * URL do botao "Área do Cliente" (CE Tech).
 *
 * @return string
 */
function cetech_cliente_url() {
	return apply_filters( 'cetech_cliente_url', 'https://cetech.sgp.net.br/centralweb/login' );
}

/* ------------------------------------------------------------
 * 4. Renderizacao do header
 * ------------------------------------------------------------ */

/**
 * Renderiza o header global no topo do conteudo (#main-content), logo
 * apos a abertura do container principal do Divi. O header nativo do
 * Divi e ocultado por CSS, entao o customizado fica no topo visual.
 */
function cetech_render_header() {
	if ( cetech_header_is_hidden() ) {
		return;
	}
	echo cetech_header_markup();
}
add_action( 'et_before_main_content', 'cetech_render_header', 1 );

/**
 * Markup completa do header global.
 *
 * Estrutura: logo (esquerda) | menu central (dinamico) | acoes (direita).
 * Em telas estreitas, o menu colapsa em um painel acionado pelo hamburger.
 *
 * @return string
 */
function cetech_header_markup() {
	$home = home_url( '/' );

	$logo = 'https://cetech.net.br/wp-content/uploads/2025/07/0ed00f6e-440c-4b1f-88b5-117e555dd9d0-Photoroom.png';

	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$custom_logo_url = wp_get_attachment_image_url( (int) $custom_logo_id, 'full' );
		if ( $custom_logo_url && false === strpos( $custom_logo_url, '01-Logo-Horizontal-Principal-2' ) ) {
			$logo = $custom_logo_url;
		}
	}

	ob_start();
	?>
	<header class="cetech-header" id="cetech-header" role="banner">
		<div class="cetech-header__box">
			<div class="cetech-header__start">
				<a class="cetech-header__logo" href="<?php echo esc_url( $home ); ?>" aria-label="CE Tech">
					<img src="<?php echo esc_url( $logo ); ?>" alt="CE Tech" height="44" loading="eager">
				</a>
			</div>

			<nav class="cetech-header__nav" id="cetech-header-menu" aria-label="Menu principal">
				<?php cetech_header_menu(); ?>

				<div class="cetech-header__mobile-actions">
					<a class="cetech-header__btn cetech-header__btn--cliente" href="<?php echo esc_url( cetech_cliente_url() ); ?>" target="_blank" rel="noopener noreferrer">Área do Cliente</a>
				</div>
			</nav>

			<div class="cetech-header__end">
				<a class="cetech-header__btn cetech-header__btn--cliente" href="<?php echo esc_url( cetech_cliente_url() ); ?>" target="_blank" rel="noopener noreferrer">Área do Cliente</a>
				<button class="cetech-header__burger" type="button" aria-expanded="false" aria-controls="cetech-header-menu" aria-label="Abrir menu">
					<span class="cetech-header__burger-line"></span>
					<span class="cetech-header__burger-line"></span>
					<span class="cetech-header__burger-line"></span>
				</button>
			</div>
		</div>
	</header>
	<?php
	return ob_get_clean();
}

/* ------------------------------------------------------------
 * 5. Menu principal (dinamico - sem fallback)
 * ------------------------------------------------------------ */

/**
 * Renderiza o menu principal. Usa apenas o menu atribuido em
 * Aparência > Menus > "CE Tech - Menu Principal".
 * Se nenhum menu for atribuido, nada e exibido.
 */
function cetech_header_menu() {
	if ( has_nav_menu( 'cetech-header' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'cetech-header',
				'container'      => false,
				'menu_class'     => 'cetech-header__list',
				'menu_id'        => 'cetech-header-list',
				'depth'          => 2,
				'fallback_cb'    => '__return_false',
			)
		);
	}
}

/* ------------------------------------------------------------
 * 6. Ocultar o header por pagina
 *
 * Metabox "Cabeçalho" no editor (paginas, posts e post types
 * publicos) com a opcao de nao exibir o header global.
 * ------------------------------------------------------------ */

/**
 * Tipos de conteudo que recebem o metabox do header.
 *
 * @return array
 */
function cetech_header_meta_post_types() {
	$post_types = get_post_types(
		array(
			'public' => true,
		),
		'names'
	);

	return array_values( $post_types );
}

/**
 * Registra o metabox de opcoes do header.
 */
function cetech_header_meta_box() {
	add_meta_box(
		'cetech_header_options',
		'Cabecalho',
		'cetech_header_meta_box_render',
		cetech_header_meta_post_types(),
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'cetech_header_meta_box' );

function cetech_header_meta_box_render( $post ) {
	wp_nonce_field( 'cetech_header_options', 'cetech_header_options_nonce' );
	$hidden = '1' === get_post_meta( $post->ID, '_cetech_hide_header', true );
	?>
	<label for="cetech_hide_header">
		<input type="checkbox" id="cetech_hide_header" name="cetech_hide_header" value="1" <?php checked( $hidden ); ?> />
		Ocultar o cabeçalho nesta página
	</label>
	<p class="description">
		Remove o cabeçalho global (logo, menu e ações) do topo desta página.
	</p>
	<?php
}

function cetech_header_meta_box_save( $post_id ) {
	if ( ! isset( $_POST['cetech_header_options_nonce'] ) || ! wp_verify_nonce( $_POST['cetech_header_options_nonce'], 'cetech_header_options' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( ! empty( $_POST['cetech_hide_header'] ) ) {
		update_post_meta( $post_id, '_cetech_hide_header', '1' );
	} else {
		delete_post_meta( $post_id, '_cetech_hide_header' );
	}
}
add_action( 'save_post', 'cetech_header_meta_box_save' );

/**
 * O header deve ser ocultado na pagina atual?
 *
 * @return bool
 */
function cetech_header_is_hidden() {
	$post_id = get_queried_object_id();

	if ( ! $post_id ) {
		return false;
	}

	return '1' === get_post_meta( $post_id, '_cetech_hide_header', true );
}
