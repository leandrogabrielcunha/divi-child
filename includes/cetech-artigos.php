<?php
/**
 * CE Tech - Artigos (shortcode + importador)
 *
 * Registra o shortcode [artigos] para listar posts do WordPress
 * e uma ferramenta em Configurações para importar os artigos
 * padrão da CeTech.
 *
 * Carregado em functions.php.
 *
 * @package CE Tech Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------
 * 1. Assets do front-end
 * ------------------------------------------------------------ */
function cetech_artigos_enqueue_assets() {
	if ( is_admin() ) {
		return;
	}

	$theme = wp_get_theme();

	wp_register_style(
		'cetech-artigos',
		get_stylesheet_directory_uri() . '/assets/css/cetech-artigos.css',
		array(),
		$theme->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'cetech_artigos_enqueue_assets' );

/* ------------------------------------------------------------
 * 2. Shortcode [artigos]
 * ------------------------------------------------------------ */
function cetech_artigos_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'quantidade' => 6,
			'categoria'  => '',
			'colunas'    => 3,
		),
		$atts,
		'artigos'
	);

	$quantidade = max( 1, min( 30, absint( $atts['quantidade'] ) ) );
	$colunas    = max( 1, min( 4, absint( $atts['colunas'] ) ) );
	$paged      = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $quantidade,
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	$categoria = sanitize_title( $atts['categoria'] );
	if ( '' !== $categoria ) {
		$args['category_name'] = $categoria;
	}

	$query = new WP_Query( $args );

	if ( ! $query->have_posts() ) {
		return '<p class="cetech-artigos__empty">Nenhum artigo publicado no momento.</p>';
	}

	wp_enqueue_style( 'cetech-artigos' );

	ob_start();
	?>
	<section class="cetech-artigos" aria-label="Artigos">
		<div class="cetech-artigos__grid cetech-artigos__grid--cols-<?php echo esc_attr( (string) $colunas ); ?>">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				$post_id   = get_the_ID();
				$permalink = get_permalink( $post_id );
				$title     = get_the_title( $post_id );
				$excerpt   = get_the_excerpt( $post_id );
				$date      = get_the_date( 'd \d\e F \d\e Y', $post_id );
				$cats      = get_the_category( $post_id );
				$cat_name  = ! empty( $cats ) ? $cats[0]->name : 'Artigo';
				$thumb_id  = get_post_thumbnail_id( $post_id );
				$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : '';
				?>
				<article class="cetech-artigo-card">
					<a class="cetech-artigo-card__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
						<?php if ( $thumb_url ) : ?>
							<img class="cetech-artigo-card__img" src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" />
						<?php else : ?>
							<span class="cetech-artigo-card__placeholder" aria-hidden="true">
								<span class="cetech-artigo-card__placeholder-icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
								</span>
							</span>
						<?php endif; ?>
						<span class="cetech-artigo-card__cat"><?php echo esc_html( $cat_name ); ?></span>
					</a>
					<div class="cetech-artigo-card__body">
						<p class="cetech-artigo-card__date"><?php echo esc_html( $date ); ?></p>
						<h3 class="cetech-artigo-card__title">
							<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
						</h3>
						<p class="cetech-artigo-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
						<a class="cetech-artigo-card__more" href="<?php echo esc_url( $permalink ); ?>">
							<span>Ler artigo</span>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
						</a>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
		<?php if ( $query->max_num_pages > 1 ) : ?>
			<nav class="cetech-artigos__pagination" aria-label="Paginação de artigos">
				<?php
				echo paginate_links(
					array(
						'total'     => $query->max_num_pages,
						'current'   => $paged,
						'prev_text' => '&lsaquo; Anterior',
						'next_text' => 'Próximo &rsaquo;',
						'type'      => 'list',
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'artigos', 'cetech_artigos_shortcode' );
add_shortcode( 'cetech_artigos', 'cetech_artigos_shortcode' );

/* ------------------------------------------------------------
 * 3. Dados dos 15 artigos padrão para importação
 * ------------------------------------------------------------ */
function cetech_artigos_import_defaults() {
	return array(
		array(
			'title'     => 'Fibra óptica: por que ela é a melhor internet para sua casa',
			'category'  => 'Internet',
			'image'     => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>A fibra óptica se tornou a tecnologia preferida de quem busca internet rápida, estável e preparada para o dia a dia conectado. Diferente das conexões antigas, ela transmite dados por pulsos de luz, o que garante muito mais desempenho.</p><h2>Mais velocidade para toda a família</h2><p>Com a fibra óptica, é possível assistir a filmes em alta resolução, participar de videochamadas, estudar online e jogar sem disputas por banda. Isso faz diferença principalmente em casas com vários dispositivos conectados ao mesmo tempo.</p><h2>Estabilidade e menor oscilação</h2><p>A fibra sofre menos interferências externas e mantém a qualidade do sinal por distâncias maiores. Na prática, isso significa menos quedas e uma navegação mais confiável.</p><h2>Ideal para o futuro</h2><p>À medida que serviços digitais evoluem, a demanda por internet cresce. A fibra óptica está pronta para acompanhar esse avanço, oferecendo uma base sólida para streaming, trabalho remoto e casas inteligentes.</p>',
		),
		array(
			'title'     => 'Como escolher o plano de internet ideal para sua família',
			'category'  => 'Dicas',
			'image'     => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Escolher o plano de internet ideal vai além de olhar apenas o preço. É importante entender como sua família usa a conexão no dia a dia.</p><h2>Quantas pessoas usam a internet?</h2><p>Quanto mais pessoas conectadas ao mesmo tempo, maior deve ser a velocidade contratada. Casas com crianças estudando online, streaming e redes sociais ativas pedem um plano mais robusto.</p><h2>Quais atividades são mais comuns?</h2><p>Navegação simples e mensagens exigem menos. Já reuniões por vídeo, jogos online e filmes em 4K pedem mais desempenho e estabilidade.</p><h2>Considere também o suporte</h2><p>Um bom plano precisa vir acompanhado de atendimento próximo e eficiente. Com a CeTech, você conta com internet de qualidade e suporte local quando precisar.</p>',
		),
		array(
			'title'     => 'Wi-Fi lento em casa? Veja 7 causas comuns e como resolver',
			'category'  => 'Wi-Fi',
			'image'     => 'https://images.unsplash.com/photo-1558346490-a72e53ae2d4f?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Sentir o Wi-Fi lento é frustrante, mas na maioria das vezes o problema tem solução. Confira as causas mais comuns.</p><h2>1. Roteador mal posicionado</h2><p>Deixe o roteador em local central, alto e longe de obstáculos como paredes grossas e móveis grandes.</p><h2>2. Interferências</h2><p>Eletrodomésticos, espelhos e outras redes próximas podem atrapalhar o sinal.</p><h2>3. Muitos dispositivos conectados</h2><p>Quando tudo está conectado ao mesmo tempo, a rede pode ficar sobrecarregada.</p><h2>4. Equipamento desatualizado</h2><p>Roteadores antigos podem limitar a velocidade do seu plano.</p><h2>5. Senha fraca</h2><p>Vizinhos usando sua rede sem autorização consomem banda.</p><h2>6. Vírus ou apps em segundo plano</h2><p>Dispositivos infectados ou com muitas atualizações podem consumir internet.</p><h2>7. Plano inadequado</h2><p>Às vezes o plano não acompanha o uso atual da casa. Fale com a CeTech e encontre a melhor opção.</p>',
		),
		array(
			'title'     => 'Internet para home office: o que não pode faltar',
			'category'  => 'Home Office',
			'image'     => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Trabalhar de casa exige uma conexão confiável. Quedas e lentidão impactam reuniões, prazos e produtividade.</p><h2>Estabilidade acima de tudo</h2><p>Mais do que picos de velocidade, o home office precisa de conexão estável para videochamadas e acesso a sistemas.</p><h2>Boa velocidade de upload</h2><p>Enviar arquivos, compartilhar tela e participar de chamadas dependem do upload. A fibra óptica oferece ótimo equilíbrio entre download e upload.</p><h2>Wi-Fi bem distribuído</h2><p>Garanta que o sinal chegue com qualidade no ambiente de trabalho. Repetidores ou roteadores em malha podem ajudar.</p><h2>Suporte rápido</h2><p>Quando a internet é ferramenta de trabalho, contar com atendimento ágil faz toda a diferença.</p>',
		),
		array(
			'title'     => 'Entenda a diferença entre Mbps e MB: guia simples',
			'category'  => 'Dicas',
			'image'     => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>É comum confundir Mbps com MB, mas eles medem coisas diferentes. Entender isso ajuda a escolher melhor seu plano.</p><h2>O que é Mbps?</h2><p>Mbps (megabits por segundo) é a medida usada para velocidade de internet. É o número que aparece nos planos: 300 Mbps, 500 Mbps, 700 Mbps.</p><h2>O que é MB?</h2><p>MB (megabyte) é usado para medir tamanho de arquivos. Um arquivo de 10 MB tem 10 megabytes.</p><h2>Como converter?</h2><p>1 byte tem 8 bits. Então, uma conexão de 100 Mbps transfere, em teoria, até cerca de 12,5 MB por segundo.</p><h2>Por que isso importa?</h2><p>Ao saber a diferença, você consegue estimar melhor o tempo de download e entender se o plano atende suas necessidades.</p>',
		),
		array(
			'title'     => '5 dicas para melhorar o sinal do Wi-Fi na sua casa',
			'category'  => 'Wi-Fi',
			'image'     => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Pequenas mudanças podem melhorar muito a qualidade do Wi-Fi. Veja dicas práticas.</p><h2>1. Posicione o roteador no centro</h2><p>Quanto mais central, melhor a distribuição do sinal pelos cômodos.</p><h2>2. Evite barreiras</h2><p>Paredes, lajes e móveis metálicos reduzem o alcance.</p><h2>3. Use a frequência correta</h2><p>2.4 GHz alcança mais distância; 5 GHz oferece mais velocidade em curtas distâncias.</p><h2>4. Atualize o equipamento</h2><p>Roteadores modernos suportam mais dispositivos e entregam melhor desempenho.</p><h2>5. Proteja sua rede</h2><p>Use senha forte e criptografia WPA2/WPA3 para evitar uso indevido.</p>',
		),
		array(
			'title'     => 'Internet para empresas: como garantir produtividade e conexão estável',
			'category'  => 'Empresarial',
			'image'     => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>A internet é infraestrutura essencial para qualquer empresa. De vendas a atendimento, tudo depende de conexão.</p><h2>Estabilidade para operações críticas</h2><p>Sistemas de gestão, emissão de notas, pagamentos e comunicação não podem parar.</p><h2>Velocidade para equipes</h2><p>Quanto mais colaboradores conectados, maior a necessidade de capacidade.</p><h2>Suporte local e ágil</h2><p>Ter um provedor que conhece a região e responde rápido reduz impactos no negócio.</p><h2>Escalabilidade</h2><p>Conforme a empresa cresce, o plano precisa acompanhar. A CeTech oferece soluções para negócios de todos os portes.</p>',
		),
		array(
			'title'     => 'Segurança na internet: cuidados essenciais para proteger sua rede',
			'category'  => 'Segurança',
			'image'     => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Proteger sua rede Wi-Fi e seus dispositivos é fundamental para evitar golpes e invasões.</p><h2>Troque a senha padrão do roteador</h2><p>Senhas padrão são fáceis de descobrir. Crie uma senha forte e única.</p><h2>Use WPA2 ou WPA3</h2><p>Esses padrões de criptografia protegem os dados que trafegam na sua rede.</p><h2>Mantenha dispositivos atualizados</h2><p>Atualizações corrigem falhas de segurança.</p><h2>Desconfie de links suspeitos</h2><p>Phishing é uma das formas mais comuns de ataque. Verifique remetentes e endereços antes de clicar.</p><h2>Crie uma rede de convidados</h2><p>Separe dispositivos de visitas da sua rede principal.</p>',
		),
		array(
			'title'     => 'Streaming sem travar: qual velocidade de internet você precisa',
			'category'  => 'Streaming',
			'image'     => 'https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Assistir a filmes e séries sem travamentos depende da velocidade da internet e da qualidade do Wi-Fi.</p><h2>Velocidades recomendadas</h2><p>Para HD, recomenda-se pelo menos 5 a 10 Mbps por tela. Para 4K, o ideal é 25 Mbps ou mais por dispositivo.</p><h2>Mais de uma tela ao mesmo tempo</h2><p>Se a família assiste a conteúdos diferentes simultaneamente, some as necessidades.</p><h2>Wi-Fi faz diferença</h2><p>Mesmo com um bom plano, um Wi-Fi mal posicionado pode causar buffering.</p><h2>Fibra óptica é a melhor escolha</h2><p>Com baixa latência e alta estabilidade, a fibra entrega a experiência que o streaming exige.</p>',
		),
		array(
			'title'     => 'O que é latência e por que ela importa nos jogos online',
			'category'  => 'Games',
			'image'     => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Quem joga online sabe: não é só velocidade que importa. A latência pode definir sua experiência.</p><h2>O que é latência?</h2><p>Latência é o tempo que um pacote de dados leva para ir e voltar entre seu dispositivo e o servidor. É medida em milissegundos (ms).</p><h2>Ping baixo, jogo melhor</h2><p>Quanto menor o ping, mais rápida a resposta do jogo. Em jogos competitivos, isso é decisivo.</p><h2>Como reduzir a latência</h2><p>Use cabo de rede quando possível, mantenha o roteador atualizado e evite downloads pesados durante as partidas.</p><h2>Fibra ajuda?</h2><p>Sim. A fibra óptica geralmente oferece menor latência e mais estabilidade do que tecnologias antigas.</p>',
		),
		array(
			'title'     => 'Como funciona a instalação da internet fibra óptica',
			'category'  => 'Fibra Óptica',
			'image'     => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Muita gente tem dúvidas sobre como é a instalação da fibra óptica. O processo é simples e rápido.</p><h2>1. Verificação de viabilidade</h2><p>Primeiro confirmamos se há cobertura no seu endereço.</p><h2>2. Agendamento</h2><p>A equipe define o melhor horário para realizar a instalação.</p><h2>3. Passagem do cabo</h2><p>O técnico leva a fibra até sua residência ou empresa com cuidado e organização.</p><h2>4. Configuração do equipamento</h2><p>O roteador é instalado e configurado para entregar o melhor desempenho.</p><h2>5. Testes finais</h2><p>Antes de concluir, a equipe testa a conexão para garantir que tudo esteja funcionando perfeitamente.</p>',
		),
		array(
			'title'     => 'Sinais de que está na hora de trocar seu roteador',
			'category'  => 'Wi-Fi',
			'image'     => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>O roteador é peça-chave da sua experiência de internet. Quando ele fica defasado, o desempenho cai.</p><h2>Quedas frequentes</h2><p>Se a conexão cai mesmo com o sinal da operadora estável, o roteador pode ser o vilão.</p><h2>Velocidade muito abaixo do plano</h2><p>Roteadores antigos podem não suportar a velocidade contratada.</p><h2>Pouco alcance</h2><p>Se alguns cômodos ficam sem sinal, pode ser hora de atualizar.</p><h2>Superaquecimento</h2><p>Aparelhos que esquentam demais tendem a falhar.</p><h2>Falta de recursos modernos</h2><p>Padrões como Wi-Fi 5/6 e suporte a múltiplos dispositivos fazem diferença no uso atual.</p>',
		),
		array(
			'title'     => 'Por que o suporte local faz diferença na hora de escolher um provedor',
			'category'  => 'CeTech',
			'image'     => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Na hora de contratar internet, muita gente olha só para o preço. Mas o suporte é o que garante tranquilidade.</p><h2>Atendimento próximo</h2><p>Um provedor local conhece a região e entende as necessidades dos clientes.</p><h2>Resolução mais rápida</h2><p>Quando há algum problema, a resposta é ágil e humanizada.</p><h2>Confiança</h2><p>Saber com quem falar e ter um time acessível cria uma relação de confiança.</p><h2>Compromisso com a cidade</h2><p>A CeTech investe na região e trabalha para levar conexão de qualidade a cada vez mais pessoas.</p>',
		),
		array(
			'title'     => 'Internet e estudos: como uma boa conexão ajuda no aprendizado',
			'category'  => 'Educação',
			'image'     => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>A internet se tornou parte essencial do aprendizado. De pesquisas a aulas online, tudo depende de uma boa conexão.</p><h2>Aulas ao vivo sem interrupções</h2><p>Videochamadas exigem estabilidade para que o aluno não perca conteúdo.</p><h2>Acesso a plataformas e materiais</h2><p>Ambientes virtuais, vídeos e atividades online precisam carregar rápido.</p><h2>Mais oportunidades</h2><p>Com internet de qualidade, estudantes podem acessar cursos, bibliotecas digitais e conteúdos do mundo todo.</p><h2>Inclusão digital</h2><p>Levar fibra óptica para mais lares é também apoiar a educação e o desenvolvimento da comunidade.</p>',
		),
		array(
			'title'     => 'Casa conectada: como preparar sua rede para dispositivos inteligentes',
			'category'  => 'Tecnologia',
			'image'     => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=1600&q=80',
			'content'   => '<p>Smart TVs, câmeras, assistentes de voz e lâmpadas inteligentes estão cada vez mais presentes nas casas. Mas todos eles dependem de uma boa rede.</p><h2>Mais dispositivos, mais demanda</h2><p>Cada aparelho conectado consome parte da banda. Planeje sua internet pensando no total de dispositivos.</p><h2>Cobertura Wi-Fi</h2><p>Dispositivos inteligentes ficam espalhados pela casa. Um Wi-Fi bem distribuído é essencial.</p><h2>Segurança</h2><p>Mantenha senhas fortes e atualize os dispositivos para evitar vulnerabilidades.</p><h2>Uma base de qualidade</h2><p>A fibra óptica da CeTech oferece a estabilidade necessária para uma casa realmente conectada.</p>',
		),
	);
}

/* ------------------------------------------------------------
 * 4. Admin: página de importação
 * ------------------------------------------------------------ */
function cetech_artigos_register_import_page() {
	add_options_page(
		'Importar Artigos CeTech',
		'Importar Artigos',
		'manage_options',
		'cetech-importar-artigos',
		'cetech_artigos_render_import_page'
	);
}
add_action( 'admin_menu', 'cetech_artigos_register_import_page' );

function cetech_artigos_render_import_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$defaults = cetech_artigos_import_defaults();
	$imported = isset( $_GET['cetech_artigos_imported'] ) ? absint( $_GET['cetech_artigos_imported'] ) : 0;
	$skipped  = isset( $_GET['cetech_artigos_skipped'] ) ? absint( $_GET['cetech_artigos_skipped'] ) : 0;
	$errors   = isset( $_GET['cetech_artigos_errors'] ) ? absint( $_GET['cetech_artigos_errors'] ) : 0;
	?>
	<div class="wrap">
		<h1>Importar Artigos CeTech</h1>
		<p>Importe os 15 artigos padrão (título, conteúdo e imagem de capa). Artigos já existentes (mesmo título/slug) serão ignorados.</p>

		<?php if ( isset( $_GET['cetech_artigos_done'] ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><strong>Importação concluída.</strong> Importados: <?php echo esc_html( (string) $imported ); ?> | Ignorados (já existiam): <?php echo esc_html( (string) $skipped ); ?> | Erros: <?php echo esc_html( (string) $errors ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'cetech_artigos_import', 'cetech_artigos_import_nonce' ); ?>
			<input type="hidden" name="action" value="cetech_artigos_import" />
			<p>
				<button type="submit" class="button button-primary button-hero">Importar 15 artigos</button>
			</p>
		</form>

		<h2 style="margin-top:28px;">Artigos que serão importados</h2>
		<table class="widefat striped" style="max-width:1100px;">
			<thead>
				<tr>
					<th style="width:60px;">#</th>
					<th>Título</th>
					<th style="width:160px;">Categoria</th>
					<th style="width:120px;">Status</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $defaults as $index => $item ) : ?>
					<?php
					$existing = get_page_by_path( sanitize_title( $item['title'] ), OBJECT, 'post' );
					?>
					<tr>
						<td><?php echo esc_html( (string) ( $index + 1 ) ); ?></td>
						<td><strong><?php echo esc_html( $item['title'] ); ?></strong></td>
						<td><?php echo esc_html( $item['category'] ); ?></td>
						<td>
							<?php if ( $existing ) : ?>
								<span style="color:#1a7f37;font-weight:600;">Já existe</span>
							<?php else : ?>
								<span style="color:#8a6d00;font-weight:600;">Pendente</span>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

function cetech_artigos_handle_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Sem permissão.' );
	}

	check_admin_referer( 'cetech_artigos_import', 'cetech_artigos_import_nonce' );

	$defaults = cetech_artigos_import_defaults();
	$imported = 0;
	$skipped  = 0;
	$errors   = 0;

	foreach ( $defaults as $item ) {
		$slug     = sanitize_title( $item['title'] );
		$existing = get_page_by_path( $slug, OBJECT, 'post' );

		if ( $existing ) {
			$skipped++;
			continue;
		}

		$category_id = 0;
		$category_name = isset( $item['category'] ) ? sanitize_text_field( $item['category'] ) : '';
		if ( '' !== $category_name ) {
			$term = term_exists( $category_name, 'category' );
			if ( ! $term ) {
				$term = wp_insert_term( $category_name, 'category' );
			}
			if ( is_array( $term ) && isset( $term['term_id'] ) ) {
				$category_id = (int) $term['term_id'];
			} elseif ( is_numeric( $term ) ) {
				$category_id = (int) $term;
			}
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => wp_strip_all_tags( $item['title'] ),
				'post_name'    => $slug,
				'post_content' => wp_kses_post( $item['content'] ),
				'post_excerpt' => wp_trim_words( wp_strip_all_tags( $item['content'] ), 28, '...' ),
				'post_category' => $category_id ? array( $category_id ) : array(),
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$errors++;
			continue;
		}

		$image_url = isset( $item['image'] ) ? esc_url_raw( $item['image'] ) : '';
		if ( '' !== $image_url ) {
			$thumb_id = cetech_artigos_sideload_image( $image_url, $post_id, $item['title'] );
			if ( $thumb_id ) {
				set_post_thumbnail( $post_id, $thumb_id );
			}
		}

		$imported++;
	}

	$redirect = add_query_arg(
		array(
			'page'                    => 'cetech-importar-artigos',
			'cetech_artigos_done'     => '1',
			'cetech_artigos_imported' => $imported,
			'cetech_artigos_skipped'  => $skipped,
			'cetech_artigos_errors'   => $errors,
		),
		admin_url( 'options-general.php' )
	);

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_cetech_artigos_import', 'cetech_artigos_handle_import' );

/**
 * Baixa uma imagem remota e cria anexo no Media Library.
 *
 * @param string $url     URL da imagem.
 * @param int    $post_id Post pai.
 * @param string $desc    Descrição.
 * @return int|false
 */
function cetech_artigos_sideload_image( $url, $post_id, $desc = '' ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = download_url( $url, 20 );

	if ( is_wp_error( $tmp ) ) {
		return false;
	}

	$file_array = array(
		'name'     => wp_basename( parse_url( $url, PHP_URL_PATH ) ),
		'tmp_name' => $tmp,
	);

	// Garante extensão quando a URL não tiver.
	if ( ! preg_match( '/\.(jpg|jpeg|png|gif|webp)$/i', $file_array['name'] ) ) {
		$file_array['name'] = sanitize_title( $desc ) . '.jpg';
	}

	$attachment_id = media_handle_sideload( $file_array, $post_id, $desc );

	if ( is_wp_error( $attachment_id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		return false;
	}

	return (int) $attachment_id;
}
