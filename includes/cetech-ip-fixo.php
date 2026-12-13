<?php
/**
 * CE Tech - Landing page IP Fixo (shortcode)
 *
 * Shortcode: [cetech_ip_fixo]
 * Renderiza landing page completa do serviço IP Fixo.
 *
 * @package CE Tech Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CETECH_IP_FIXO_HANDLE', 'cetech-ip-fixo' );

/**
 * URL de atendimento (WhatsApp) usada nos CTAs.
 *
 * Centralizado para ajuste fácil. Se o número do WhatsApp já estiver
 * configurado no módulo CE Tech WhatsApp, ele é reutilizado.
 *
 * @return string
 */
function cetech_ip_fixo_whatsapp_url() {
	$number = '';

	if ( function_exists( 'cetech_wa_number' ) ) {
		$number = (string) cetech_wa_number();
	}

	// Configuração centralizada (fallback). Preencha com DDI+DDD+número se necessário.
	$fallback_number = '';

	if ( '' === $number ) {
		$number = preg_replace( '/\D/', '', $fallback_number );
	}

	$message = rawurlencode( 'Olá! Tenho interesse no serviço de IP Fixo da CE TECH e gostaria de falar com um consultor.' );

	if ( '' !== $number ) {
		return 'https://wa.me/' . $number . '?text=' . $message;
	}

	// Fallback final: página de contato/atendimento do site.
	return home_url( '/atendimento/' );
}

/**
 * Registra assets.
 */
function cetech_ip_fixo_register_assets() {
	$theme   = wp_get_theme();
	$version = $theme ? $theme->get( 'Version' ) : '1.0.0';
	$base    = get_stylesheet_directory();
	$uri     = get_stylesheet_directory_uri();

	$css = '/assets/css/cetech-ip-fixo.css';
	$js  = '/assets/js/cetech-ip-fixo.js';

	wp_register_style(
		CETECH_IP_FIXO_HANDLE,
		$uri . $css,
		array(),
		file_exists( $base . $css ) ? (string) filemtime( $base . $css ) : $version
	);

	wp_register_script(
		CETECH_IP_FIXO_HANDLE,
		$uri . $js,
		array(),
		file_exists( $base . $js ) ? (string) filemtime( $base . $js ) : $version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'cetech_ip_fixo_register_assets' );

/**
 * Enfileira assets apenas quando o shortcode estiver na página.
 */
function cetech_ip_fixo_maybe_enqueue() {
	if ( is_admin() ) {
		return;
	}

	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return;
	}

	if ( has_shortcode( (string) $post->post_content, 'cetech_ip_fixo' ) ) {
		wp_enqueue_style( CETECH_IP_FIXO_HANDLE );
		wp_enqueue_script( CETECH_IP_FIXO_HANDLE );
	}
}
add_action( 'wp_enqueue_scripts', 'cetech_ip_fixo_maybe_enqueue', 20 );

/**
 * Ícones SVG.
 *
 * @param string $name Nome do ícone.
 * @return string
 */
function cetech_ip_fixo_icon( $name ) {
	$icons = array(
		'remote'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/><path d="m9 9 2 2 4-4"/></svg>',
		'server'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><path d="M7 7h.01M7 17h.01M12 7h5M12 17h5"/></svg>',
		'shield'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3 20 6v6c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V6l8-3Z"/><path d="m9 12 2 2 4-5"/></svg>',
		'network'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M10.2 7 6.8 16.8M13.8 7l3.4 9.8M7.5 19h9"/></svg>',
		'check'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>',
		'building'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 21h18"/><path d="M6 21V7l6-4 6 4v14"/><path d="M9 21v-6h6v6"/><path d="M9 9h.01M15 9h.01M12 9h.01"/></svg>',
		'store'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 9 5 4h14l2 5"/><path d="M3 9a2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 4 0"/><path d="M5 11v9h14v-9"/><path d="M9 20v-5h6v5"/></svg>',
		'briefcase'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5h8v2"/><path d="M3 12h18"/></svg>',
		'camera'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z"/><circle cx="12" cy="13" r="3.5"/></svg>',
		'code'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m16 18 6-6-6-6"/><path d="m8 6-6 6 6 6"/><path d="m13 4-2 16"/></svg>',
		'minus'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M8 12h8"/></svg>',
		'plus'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>',
		'arrow-right' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
		'pin'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.7"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Render do shortcode.
 *
 * @return string
 */
function cetech_ip_fixo_shortcode() {
	wp_enqueue_style( CETECH_IP_FIXO_HANDLE );
	wp_enqueue_script( CETECH_IP_FIXO_HANDLE );

	$wa_url = cetech_ip_fixo_whatsapp_url();

	$hero_image = 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1400&q=80';
	$about_image = 'https://images.unsplash.com/photo-1582139329536-e7284fece509?auto=format&fit=crop&w=1200&q=80';
	$cta_image = 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=80';

	$benefits = array(
		array(
			'icon'  => 'remote',
			'title' => 'Acesso remoto',
			'text'  => 'Acesse equipamentos, câmeras e sistemas de qualquer lugar, conforme a configuração da sua rede.',
		),
		array(
			'icon'  => 'server',
			'title' => 'Servidores e hospedagem',
			'text'  => 'Facilite a configuração de servidores e serviços que precisam de um endereço IP permanente.',
		),
		array(
			'icon'  => 'shield',
			'title' => 'Mais controle e segurança',
			'text'  => 'Configure regras de firewall, VPN e liberações de acesso por endereço IP.',
		),
		array(
			'icon'  => 'network',
			'title' => 'Integração de sistemas',
			'text'  => 'Facilite conexões entre aplicações, equipamentos e plataformas que exigem IP previamente autorizado.',
		),
	);

	$audience = array(
		array(
			'icon'  => 'building',
			'title' => 'Empresas:',
			'text'  => 'Integração de sistemas, redes corporativas e acesso remoto.',
		),
		array(
			'icon'  => 'store',
			'title' => 'Comércios:',
			'text'  => 'Gerenciamento remoto de equipamentos e sistemas de operação.',
		),
		array(
			'icon'  => 'briefcase',
			'title' => 'Escritórios:',
			'text'  => 'Conexões VPN e acesso a recursos internos.',
		),
		array(
			'icon'  => 'camera',
			'title' => 'Sistemas de segurança:',
			'text'  => 'Acesso remoto a câmeras e gravadores de vídeo.',
		),
		array(
			'icon'  => 'code',
			'title' => 'Profissionais de tecnologia:',
			'text'  => 'Servidores, aplicações e gerenciamento de infraestrutura.',
		),
	);

	$comparison = array(
		array(
			'label'   => 'Endereço',
			'dynamic' => 'Pode mudar ao longo do tempo.',
			'fixed'   => 'Permanece o mesmo.',
		),
		array(
			'label'   => 'Configurações',
			'dynamic' => 'Pode exigir atualização de configurações.',
			'fixed'   => 'Facilita configurações permanentes.',
		),
		array(
			'label'   => 'Utilização',
			'dynamic' => 'Indicado para navegação convencional.',
			'fixed'   => 'Indicado para aplicações específicas.',
		),
		array(
			'label'   => 'Acesso remoto',
			'dynamic' => 'Pode exigir soluções adicionais.',
			'fixed'   => 'Facilita o acesso remoto.',
		),
	);

	$faqs = array(
		array(
			'question' => 'O que muda quando contrato um IP Fixo?',
			'answer'   => 'Sua conexão passa a utilizar um endereço IP permanente, facilitando configurações de acesso remoto, servidores, VPNs e sistemas que dependem de um endereço específico.',
		),
		array(
			'question' => 'IP Fixo permite acessar minhas câmeras de segurança remotamente?',
			'answer'   => 'Sim! O IP Fixo pode facilitar o acesso remoto a câmeras e gravadores de vídeo, desde que os equipamentos e a rede estejam configurados corretamente.',
		),
		array(
			'question' => 'Posso utilizar IP Fixo para acessar meu servidor?',
			'answer'   => 'Sim. É uma das aplicações mais comuns, permitindo configurar serviços que precisam ser acessados por um endereço IP constante.',
		),
		array(
			'question' => 'IP Fixo melhora a velocidade da internet?',
			'answer'   => 'Não necessariamente. O IP Fixo não aumenta a velocidade contratada, mas oferece vantagens relacionadas à identificação e ao gerenciamento da conexão.',
		),
		array(
			'question' => 'O IP Fixo funciona com VPN?',
			'answer'   => 'Sim! Ele facilita configurações de VPN que precisam identificar um endereço IP de origem permanente.',
		),
		array(
			'question' => 'Como faço para contratar?',
			'answer'   => 'Entre em contato com a equipe da CE TECH para consultar disponibilidade, condições comerciais e contratação do serviço.',
		),
	);

	ob_start();
	?>
	<div class="cetech-ip-fixo" id="cetech-ip-fixo">
		<section class="cetech-ip-fixo__hero" aria-labelledby="cetech-ip-fixo-hero-title">
			<div class="cetech-ip-fixo__hero-bg" aria-hidden="true">
				<span class="cetech-ip-fixo__hero-grid"></span>
				<span class="cetech-ip-fixo__hero-node cetech-ip-fixo__hero-node--a"></span>
				<span class="cetech-ip-fixo__hero-node cetech-ip-fixo__hero-node--b"></span>
				<span class="cetech-ip-fixo__hero-line cetech-ip-fixo__hero-line--a"></span>
				<span class="cetech-ip-fixo__hero-line cetech-ip-fixo__hero-line--b"></span>
			</div>
			<div class="cetech-ip-fixo__container cetech-ip-fixo__hero-inner">
				<div class="cetech-ip-fixo__hero-copy">
					<p class="cetech-ip-fixo__eyebrow">
						<span class="cetech-ip-fixo__eyebrow-dot" aria-hidden="true"></span>
						<span>CE TECH Internet</span>
					</p>
					<h1 class="cetech-ip-fixo__hero-title" id="cetech-ip-fixo-hero-title">
						IP Fixo: sua conexão com um endereço <span class="cetech-ip-fixo__highlight">exclusivo</span> na internet.
					</h1>
					<p class="cetech-ip-fixo__hero-subtitle">Tenha mais controle, estabilidade e segurança para acessar seus dispositivos e sistemas remotamente.</p>
					<p class="cetech-ip-fixo__hero-desc">Com o IP Fixo da CE TECH, sua conexão conta com um endereço IP permanente, facilitando o acesso remoto, o gerenciamento de redes, a comunicação entre sistemas e a utilização de aplicações que exigem um endereço IP estável.</p>
					<div class="cetech-ip-fixo__actions">
						<a class="cetech-ip-fixo__btn cetech-ip-fixo__btn--primary" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
							<span>Falar com o consultor</span>
							<span class="cetech-ip-fixo__btn-icon" aria-hidden="true"><?php echo cetech_ip_fixo_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</a>
					</div>
					<div class="cetech-ip-fixo__hero-points">
						<span class="cetech-ip-fixo__hero-point"><?php echo cetech_ip_fixo_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>Endereço permanente</span></span>
						<span class="cetech-ip-fixo__hero-point"><?php echo cetech_ip_fixo_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>Mais controle</span></span>
					</div>
				</div>
				<div class="cetech-ip-fixo__hero-media">
					<div class="cetech-ip-fixo__hero-media-frame">
						<img src="<?php echo esc_url( $hero_image ); ?>" alt="Infraestrutura de servidores e rede em data center" loading="eager" fetchpriority="high" decoding="async" />
						<div class="cetech-ip-fixo__hero-float" aria-hidden="true">
							<span class="cetech-ip-fixo__hero-float-label">IP dedicado</span>
							<strong class="cetech-ip-fixo__hero-float-value">Fixo e estável</strong>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section class="cetech-ip-fixo__section cetech-ip-fixo__section--about" aria-labelledby="cetech-ip-fixo-about-title">
			<div class="cetech-ip-fixo__container cetech-ip-fixo__about-grid">
				<div class="cetech-ip-fixo__about-copy">
					<p class="cetech-ip-fixo__tag">Entenda o serviço</p>
					<h2 class="cetech-ip-fixo__title" id="cetech-ip-fixo-about-title">O que é <span class="cetech-ip-fixo__highlight">IP Fixo?</span></h2>
					<p class="cetech-ip-fixo__text">O IP Fixo é um endereço de identificação na internet que permanece o mesmo, mesmo quando sua conexão é reiniciada.</p>
					<p class="cetech-ip-fixo__text">Diferentemente do IP Dinâmico, que pode mudar ao longo do tempo, o IP Fixo oferece um endereço constante para sua conexão, permitindo configurar acessos remotos, serviços online e sistemas que precisam identificar sua rede por um endereço específico.</p>
					<p class="cetech-ip-fixo__text">É uma solução especialmente útil para empresas, profissionais e usuários que precisam de mais controle sobre sua infraestrutura de conexão.</p>
					<div class="cetech-ip-fixo__about-note">
						<span class="cetech-ip-fixo__about-note-icon" aria-hidden="true"><?php echo cetech_ip_fixo_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<p class="cetech-ip-fixo__about-note-text">Um endereço permanente para sua conexão, com mais previsibilidade para suas operações.</p>
					</div>
				</div>
				<div class="cetech-ip-fixo__about-media">
					<div class="cetech-ip-fixo__about-media-frame">
						<img src="<?php echo esc_url( $about_image ); ?>" alt="Câmera de segurança e monitoramento conectado à rede" loading="lazy" decoding="async" />
					</div>
				</div>
			</div>
		</section>

		<section class="cetech-ip-fixo__section cetech-ip-fixo__section--soft" aria-labelledby="cetech-ip-fixo-benefits-title">
			<div class="cetech-ip-fixo__container">
				<div class="cetech-ip-fixo__section-head cetech-ip-fixo__section-head--center">
					<p class="cetech-ip-fixo__tag">Vantagens</p>
					<h2 class="cetech-ip-fixo__title" id="cetech-ip-fixo-benefits-title">Mais possibilidades para sua <span class="cetech-ip-fixo__highlight">conexão</span></h2>
					<p class="cetech-ip-fixo__lead">O IP Fixo amplia o uso da sua internet para cenários que exigem identificação estável e acesso remoto.</p>
				</div>
				<div class="cetech-ip-fixo__benefits-grid">
					<?php foreach ( $benefits as $benefit ) : ?>
						<article class="cetech-ip-fixo__card">
							<span class="cetech-ip-fixo__card-icon"><?php echo cetech_ip_fixo_icon( $benefit['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3 class="cetech-ip-fixo__card-title"><?php echo esc_html( $benefit['title'] ); ?></h3>
							<p class="cetech-ip-fixo__card-text"><?php echo esc_html( $benefit['text'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="cetech-ip-fixo__section" aria-labelledby="cetech-ip-fixo-audience-title">
			<div class="cetech-ip-fixo__container cetech-ip-fixo__audience-grid">
				<div class="cetech-ip-fixo__audience-copy">
					<p class="cetech-ip-fixo__tag">Para quem é indicado</p>
					<h2 class="cetech-ip-fixo__title" id="cetech-ip-fixo-audience-title">Uma solução para diferentes <span class="cetech-ip-fixo__highlight">necessidades.</span></h2>
					<p class="cetech-ip-fixo__text">O IP Fixo da CE TECH atende quem precisa de uma conexão mais previsível e de um endereço permanente para suas operações.</p>
					<ul class="cetech-ip-fixo__audience-list">
						<?php foreach ( $audience as $item ) : ?>
							<li class="cetech-ip-fixo__audience-item">
								<span class="cetech-ip-fixo__audience-icon"><?php echo cetech_ip_fixo_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<div class="cetech-ip-fixo__audience-item-body">
									<strong class="cetech-ip-fixo__audience-item-title"><?php echo esc_html( $item['title'] ); ?></strong>
									<span class="cetech-ip-fixo__audience-item-text"><?php echo esc_html( $item['text'] ); ?></span>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="cetech-ip-fixo__compare-panel">
					<div class="cetech-ip-fixo__compare-panel-head">
						<p class="cetech-ip-fixo__compare-panel-label">Comparativo rápido</p>
						<h3 class="cetech-ip-fixo__compare-panel-title">IP Fixo x IP Dinâmico</h3>
					</div>
					<div class="cetech-ip-fixo__compare-table-wrap">
						<table class="cetech-ip-fixo__compare-table">
							<thead>
								<tr>
									<th scope="col" class="cetech-ip-fixo__compare-th cetech-ip-fixo__compare-th--feature">Ponto</th>
									<th scope="col" class="cetech-ip-fixo__compare-th">IP Dinâmico</th>
									<th scope="col" class="cetech-ip-fixo__compare-th cetech-ip-fixo__compare-th--highlight">IP Fixo</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $comparison as $row ) : ?>
									<tr>
										<th scope="row" class="cetech-ip-fixo__compare-feature"><?php echo esc_html( $row['label'] ); ?></th>
										<td class="cetech-ip-fixo__compare-dynamic"><?php echo esc_html( $row['dynamic'] ); ?></td>
										<td class="cetech-ip-fixo__compare-fixed"><?php echo esc_html( $row['fixed'] ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</section>

		<section class="cetech-ip-fixo__section cetech-ip-fixo__section--soft" aria-labelledby="cetech-ip-fixo-faq-title">
			<div class="cetech-ip-fixo__container cetech-ip-fixo__faq-layout">
				<div class="cetech-ip-fixo__section-head">
					<p class="cetech-ip-fixo__tag">FAQ</p>
					<h2 class="cetech-ip-fixo__title" id="cetech-ip-fixo-faq-title">Dúvidas frequentes sobre <span class="cetech-ip-fixo__highlight">IP Fixo.</span></h2>
					<p class="cetech-ip-fixo__lead">Respostas objetivas para as principais perguntas sobre o serviço.</p>
				</div>
				<div class="cetech-ip-fixo__faq-list" data-cetech-ip-fixo-faq>
					<?php foreach ( $faqs as $index => $faq ) : ?>
						<?php
						$item_id    = 'cetech-ip-fixo-faq-' . ( $index + 1 );
						$button_id  = $item_id . '-button';
						$content_id = $item_id . '-content';
						?>
						<div class="cetech-ip-fixo__faq-item">
							<h3 class="cetech-ip-fixo__faq-heading">
								<button type="button" class="cetech-ip-fixo__faq-button" id="<?php echo esc_attr( $button_id ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $content_id ); ?>">
									<span class="cetech-ip-fixo__faq-question"><?php echo esc_html( $faq['question'] ); ?></span>
									<span class="cetech-ip-fixo__faq-icon" aria-hidden="true">
										<span class="cetech-ip-fixo__faq-icon-plus"><?php echo cetech_ip_fixo_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										<span class="cetech-ip-fixo__faq-icon-minus"><?php echo cetech_ip_fixo_icon( 'minus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									</span>
								</button>
							</h3>
							<div class="cetech-ip-fixo__faq-answer" id="<?php echo esc_attr( $content_id ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $button_id ); ?>" hidden>
								<div class="cetech-ip-fixo__faq-answer-inner">
									<p><?php echo esc_html( $faq['answer'] ); ?></p>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="cetech-ip-fixo__cta" aria-labelledby="cetech-ip-fixo-cta-title">
			<div class="cetech-ip-fixo__container cetech-ip-fixo__cta-inner">
				<div class="cetech-ip-fixo__cta-media" aria-hidden="true">
					<div class="cetech-ip-fixo__cta-media-frame">
						<img src="<?php echo esc_url( $cta_image ); ?>" alt="" loading="lazy" decoding="async" />
						<div class="cetech-ip-fixo__cta-media-overlay"></div>
					</div>
				</div>
				<div class="cetech-ip-fixo__cta-copy">
					<p class="cetech-ip-fixo__tag cetech-ip-fixo__tag--light">Pronto para o próximo passo</p>
					<h2 class="cetech-ip-fixo__cta-title" id="cetech-ip-fixo-cta-title">Sua conexão pode ir <span class="cetech-ip-fixo__highlight">além!</span></h2>
					<p class="cetech-ip-fixo__cta-text">Tenha mais possibilidades com um endereço IP permanente e aproveite todos os benefícios de uma conexão preparada para suas necessidades.</p>
					<p class="cetech-ip-fixo__cta-note">Conte com a CE TECH para conectar seus projetos, sistemas e equipamentos.</p>
				</div>
				<div class="cetech-ip-fixo__cta-action">
					<a class="cetech-ip-fixo__btn cetech-ip-fixo__btn--primary" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">
						<span>Falar com o consultor</span>
						<span class="cetech-ip-fixo__btn-icon" aria-hidden="true"><?php echo cetech_ip_fixo_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
				</div>
			</div>
		</section>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cetech_ip_fixo', 'cetech_ip_fixo_shortcode' );
