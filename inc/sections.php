<?php
/**
 * Secciones del theme (template-parts/home/{clave}.php): las pintan la portada, las páginas interiores (inc/pages.php)
 * y el widget "Sección del theme" de Elementor. Las fotos por defecto son IDs de la biblioteca de medios de la web.
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'dss_home_parts', function ( $parts ) {
	$title  = [ 'label' => __( 'Titular', 'teraxis' ), 'type' => 'textarea' ];
	$text   = [ 'label' => __( 'Texto', 'teraxis' ), 'type' => 'textarea' ];
	$image  = [ 'label' => __( 'Foto', 'teraxis' ), 'type' => 'image' ];
	$button = [ 'label' => __( 'Botón', 'teraxis' ) ];
	$url    = [ 'label' => __( 'Enlace', 'teraxis' ), 'type' => 'url' ];
	$cta    = [ 'button' => $button, 'url' => $url ];
	$list   = fn( $fields ) => [ 'label' => __( 'Elementos', 'teraxis' ), 'type' => 'repeater', 'title_field' => 'title', 'fields' => $fields ];
	$own    = __( 'Vacío = el de la página.', 'teraxis' );

	return $parts + [
		'hero'           => [
			'label'    => __( 'Hero de portada', 'teraxis' ),
			'fields'   => [ 'image' => $image, 'title' => $title, 'text' => $text ] + $cta + [ 'button2' => [ 'label' => __( 'Segundo botón', 'teraxis' ) ], 'url2' => [ 'label' => __( 'Enlace del segundo botón', 'teraxis' ), 'type' => 'url' ] ],
			'defaults' => [
				'image'  => 6489,
				'title'  => 'Tu bienestar en manos de nuestros fisioterapeutas',
				'text'   => 'Estudiamos tu dolencia y te ofrecemos la atención que verdaderamente necesitas de la mano de nuestros especialistas',
				'button' => 'Pedir cita',
				'url'    => '/reservas/',
				'button2' => 'Ver servicios',
				'url2'   => '/servicios/',
			],
		],
		'page_hero'      => [
			'label'    => __( 'Cabecera de página', 'teraxis' ),
			'fields'   => [
				'image' => $image,
				'title' => $title + [ 'description' => $own ],
				'text'  => $text + [ 'description' => $own ],
			],
			'defaults' => [ 'image' => 0, 'title' => '', 'text' => '' ],
		],
		'profile'        => [
			'label'    => __( 'Presentación del fisioterapeuta', 'teraxis' ),
			'fields'   => [ 'title' => $title, 'subtitle' => [ 'label' => __( 'Subtítulo', 'teraxis' ) ], 'text' => $text ],
			'defaults' => [
				'title'    => 'D. Antonio Jesús Morilla González',
				'subtitle' => 'Colegiado Nº 3059',
				'text'     => "Diplomado en Fisioterapia por la Universidad de Sevilla.\nExperto universitario en Fisioterapia Manual en Osteopatía por la Escuela de Osteopatía de Madrid.\nExperto Universitario en Acupuntura y Auriculoterapia por la Universidad de Cádiz.\nConocimientos en terapias miofasciales, vendaje neuromuscular, posturología y demás técnicas de Fisioterapia.",
			],
		],
		'services'       => [
			'label'    => __( 'Servicios destacados', 'teraxis' ),
			'fields'   => [ 'title' => $title, 'items' => $list( [ 'image' => $image, 'icon' => [ 'label' => __( 'Icono', 'teraxis' ), 'type' => 'image' ], 'title' => $title, 'text' => $text, 'url' => $url ] ) ] + $cta,
			'defaults' => [
				'title'  => 'Nuestras especialidades',
				'items'  => [
					[ 'image' => 6761, 'icon' => 6121, 'title' => 'Fisioterapia', 'text' => 'Persigue la prevención, tratamiento y recuperación de enfermedades y lesiones mediante el uso de diversos tratamientos físicos', 'url' => '/fisioterapia/' ],
					[ 'image' => 6473, 'icon' => 6045, 'title' => 'Osteopatía', 'text' => 'La osteopatía es una técnica de tratamiento manual cuyo fundamento es analizar y corregir pérdidas de movilidad y desequilibrios del cuerpo', 'url' => '/osteopatia/' ],
					[ 'image' => 6575, 'icon' => 6047, 'title' => 'Fisiogenómica', 'text' => 'La fisiogenómica mejora la expresión genética aumentando nutrientes y fitoquímicos o reduciendo alimentos proinflamatorios para tratar patologías musculoesqueléticas', 'url' => '/fisiogenomica/' ],
					[ 'image' => 6478, 'icon' => 6048, 'title' => 'Psicología', 'text' => 'La psicología es la ciencia que estudia la mente y el comportamiento humano, abarcando procesos mentales, emociones y conductas', 'url' => '/psicologia/' ],
				],
				'button' => 'Ver todos los servicios',
				'url'    => '/servicios/',
			],
		],
		'booking'        => [
			'label'    => __( 'Banda de reserva', 'teraxis' ),
			'fields'   => [ 'image' => $image, 'title' => $title ] + $cta,
			'defaults' => [ 'image' => 6258, 'title' => 'Gestiona tu reserva de una manera cómoda', 'button' => 'Pedir cita', 'url' => '/reservas/' ],
		],
		'benefits'       => [
			'label'    => __( 'Beneficios (foto y lista)', 'teraxis' ),
			'fields'   => [ 'items' => $list( [ 'image' => $image, 'title' => $title, 'list' => [ 'label' => __( 'Lista (una línea por punto)', 'teraxis' ), 'type' => 'textarea' ], 'url' => $url ] ), 'button' => $button ],
			'defaults' => [
				'items'  => [
					[ 'image' => 6051, 'title' => 'Beneficios de la Osteopatía', 'list' => "Tratamiento de trastornos del aparato locomotor\nSistema respiratorio\nSistema digestivo\nTracto génito-urinario\nPediátricos\nPsicológicos", 'url' => '/osteopatia/' ],
					[ 'image' => 6052, 'title' => 'Beneficios de la Fisiogenómica', 'list' => "Tratamiento de trastornos del aparato locomotor\nSistema respiratorio\nSistema digestivo\nTracto génito-urinario\nPediátricos\nPsicológicos", 'url' => '/fisiogenomica/' ],
				],
				'button' => 'Saber más',
			],
		],
		'muka'           => [
			'label'    => __( 'Banda Muka Psicología', 'teraxis' ),
			'fields'   => [ 'image' => $image, 'logo' => [ 'label' => __( 'Logo', 'teraxis' ), 'type' => 'image' ], 'text' => $text ] + $cta,
			'defaults' => [ 'image' => 6061, 'logo' => 6062, 'text' => 'Buenas, soy Lucía Muñoz, psicóloga especialista en EMDR. Te espero en Clínica Teraxis.', 'button' => 'Saber más', 'url' => 'https://mukapsicologia.es/' ],
		],
		'care'           => [
			'label'    => __( 'El cuidado de tu cuerpo', 'teraxis' ),
			'fields'   => [ 'image' => $image, 'title' => $title ] + $cta,
			'defaults' => [ 'image' => 6727, 'title' => 'El cuidado de tu cuerpo es el primer paso hacia una vida plena y saludable', 'button' => 'Pedir cita', 'url' => '/reservas/' ],
		],
		'clinic'         => [
			'label'    => __( 'Nuestra clínica', 'teraxis' ),
			'fields'   => [ 'title' => $title, 'text' => $text, 'items' => $list( [ 'image' => $image ] ) ],
			'defaults' => [
				'title' => 'Nuestra clínica',
				'text'  => "Nuestro centro cuenta con las instalaciones y equipamiento necesario para el confort y accesibilidad de nuestros pacientes. Contamos con una amplia sala de espera y recepción con baño adaptado, un gimnasio equipado con mobiliario especializado y dos salas de tratamientos y consulta donde atendemos de forma directa a nuestro público.\n\nPuede encontrarnos en la calle San Fernando, 61, en La Puebla de Cazalla. Muy cerca del centro de la ciudad y a pocos pasos del centro de salud local y de los espacios deportivos como el pabellón cubierto o el polideportivo municipal.",
				'items' => [ [ 'image' => 6705 ], [ 'image' => 6707 ], [ 'image' => 6709 ] ],
			],
		],
		'posts'          => [
			'label'    => __( 'Artículos recientes', 'teraxis' ),
			'fields'   => [ 'title' => $title, 'button' => $button ],
			'defaults' => [ 'title' => 'Artículos recientes', 'button' => 'Blog' ],
		],
		'contact'        => [
			'label'    => __( 'Contacto: mapa y formulario', 'teraxis' ),
			'fields'   => [ 'title' => $title, 'url' => [ 'label' => __( 'Enlace al mapa', 'teraxis' ), 'type' => 'url' ] ],
			'defaults' => [ 'title' => '¿Tienes alguna pregunta?', 'url' => 'https://maps.app.goo.gl/j3iyvo6dz5yBS3HS9' ],
		],
		'podiatry'       => [
			'label'    => __( 'Banda de podología', 'teraxis' ),
			'fields'   => [ 'image' => $image, 'title' => $title, 'text' => $text ] + $cta,
			'defaults' => [ 'image' => 6481, 'title' => "Salud y bienestar\nintegral del pie", 'text' => 'Reserva tu cita con nuestros podólogos y da a tus pies el cuidado especializado que merecen para mantenerte en movimiento sin dolor.', 'button' => 'Saber más', 'url' => '/podologia/' ],
		],
		'instagram'      => [
			'label'    => __( 'Instagram', 'teraxis' ),
			'fields'   => [ 'title' => $title, 'shortcode' => [ 'label' => __( 'Shortcode del feed', 'teraxis' ) ] ],
			'defaults' => [ 'title' => 'Síguenos en Instagram', 'shortcode' => '[elfsight_instagram_feed id="1"]' ],
		],
		'specialties'    => [
			'label'    => __( 'Especialidades (tarjetas con foto)', 'teraxis' ),
			'fields'   => [ 'items' => $list( [ 'image' => $image, 'title' => $title, 'url' => $url ] ), 'button' => [ 'label' => __( 'Texto del enlace', 'teraxis' ) ] ],
			'defaults' => [
				'items'  => [
					[ 'image' => 6139, 'title' => 'Fisioterapia', 'url' => '/fisioterapia/' ],
					[ 'image' => 6140, 'title' => 'Osteopatía', 'url' => '/osteopatia/' ],
					[ 'image' => 6138, 'title' => 'Fisiogenómica', 'url' => '/fisiogenomica/' ],
					[ 'image' => 6489, 'title' => 'Terapia manual', 'url' => '/terapia-manual/' ],
					[ 'image' => 6145, 'title' => 'Psicología', 'url' => '/psicologia/' ],
					[ 'image' => 6144, 'title' => 'Podología', 'url' => '/podologia/' ],
					[ 'image' => 6143, 'title' => 'Acupuntura', 'url' => '/acupuntura/' ],
					[ 'image' => 6146, 'title' => 'Auriculoterapia', 'url' => '/auriculoterapia/' ],
					[ 'image' => 6148, 'title' => 'Kinesiotape', 'url' => '/kinesiotape/' ],
					[ 'image' => 6147, 'title' => 'Ecografía', 'url' => '/ecografia/' ],
					[ 'image' => 6463, 'title' => 'Electrólisis', 'url' => '/electrolisis/' ],
				],
				'button' => 'Más información',
			],
		],
		'service'        => [
			'label'    => __( 'Texto del servicio', 'teraxis' ),
			'fields'   => [
				'heading' => [ 'label' => __( 'Titular', 'teraxis' ), 'description' => $own ],
				'intro'   => [ 'label' => __( 'Entradilla (HTML)', 'teraxis' ), 'type' => 'textarea', 'description' => $own ],
				'photo'   => $image,
				'body'    => [ 'label' => __( 'Texto (HTML)', 'teraxis' ), 'type' => 'textarea', 'description' => $own ],
			],
			'defaults' => [ 'heading' => '', 'intro' => '', 'photo' => 0, 'body' => '' ],
		],
		'about'          => [
			'label'    => __( 'Quiénes somos (foto y texto)', 'teraxis' ),
			'fields'   => [ 'items' => $list( [ 'image' => $image, 'title' => $title, 'text' => $text ] ) ],
			'defaults' => [
				'items' => [
					[
						'image' => 6707,
						'title' => '¿Quiénes somos?',
						'text'  => "Teraxis es un Centro de Rehabilitación cuyo principal objetivo es buscar el desarrollo adecuado de las funciones orgánicas y psíquicas del cuerpo mediante técnicas que previenen, curan, recuperan y readaptan a los pacientes ante un determinado problema. Contamos con distintos profesionales titulados y capacitados para devolver la máxima autonomía y funcionalidad a nuestros pacientes desde las Ciencias Sanitarias de la Fisioterapia, la Psicología y la Medicina en Rehabilitación.\n\nEn nuestro centro buscamos las posibles causas del problema para abordarlo de la forma más eficaz posible, actuando sobre su origen a través de un enfoque especializado y adaptado a cada usuario y su entorno.",
					],
					[
						'image' => 6761,
						'title' => '¿Qué es la rehabilitación?',
						'text'  => "La Medicina Física y Rehabilitación es la especialidad Médica que se encarga del diagnóstico, evaluación, prevención y tratamiento de la discapacidad o restricción de la función.\n\nVa encaminada a facilitar, mantener o devolver el mayor grado de capacidad funcional, independencia tanto personal, social y laboral del paciente.\n\nEl médico rehabilitador es el especialista encargado de prevenir, diagnosticar, evaluar y tratar la discapacidad temporal o permanente.\n\nDicha discapacidad abarca desde enfermedades leves (dolor de espalda, lesiones deportivas...) a graves (secuelas de ictus u otras enfermedades neurológicas, etc.)\n\nEn el manejo de estas patologías el médico utiliza elementos tanto clínicos como instrumentales; los medios terapéuticos que emplea pueden ser farmacológicos, físicos (manipulaciones, ejercicios, electroterapia, masoterapia...), ortésicos (ortesis plantares, lumbosacras, corsés...) así como técnicas intervencionistas (infiltraciones de corticoides, ácido hialurónico...)",
					],
				],
			],
		],
		'about_services' => [
			'label'    => __( 'Nuestros servicios (texto en columnas)', 'teraxis' ),
			'fields'   => [ 'title' => $title, 'text' => $text ],
			'defaults' => [
				'title' => '¿Cuáles son nuestros servicios?',
				'text'  => "Somos un centro de salud integral que ofrece una amplia gama de servicios diseñados para mejorar el bienestar físico y emocional de nuestros pacientes. Tenemos un enfoque multidisciplinario y personalizado que nos permite abordar diversas necesidades de salud con tratamientos especializados.\n\nUno de nuestros servicios principales es la Fisioterapia, donde trabajamos para restaurar la función y la movilidad, aliviar el dolor y prevenir lesiones a través de técnicas avanzadas y planes de tratamiento personalizados. Complementando esta especialidad, ofrecemos Terapia manual, en la cual estamos especializados, una técnica para tratar disfunciones musculoesqueléticas mediante la manipulación de tejidos blandos y articulaciones, lo que mejora la movilidad y reduce el dolor.\n\nEn el ámbito de la Osteopatía, nos enfocamos en diagnosticar y tratar desequilibrios del cuerpo mediante técnicas manuales específicas que buscan restablecer la salud integral del organismo. Además, en Teraxis tenemos una amplia formación en Fisiogenómica, un enfoque innovador que combina la fisioterapia con la genética. Mediante el análisis del perfil genético de cada paciente, diseñamos terapias que optimizan su salud y rendimiento físico de manera personalizada.\n\nLa Psicología es otro pilar fundamental en nuestra clínica, la cual cuenta con una gran profesional, Muka Psicología. Entendemos que la salud mental es crucial para el bienestar general, por lo que ofrecemos terapias adaptadas a las necesidades individuales de cada paciente.\n\nEn el campo de la Podología, nuestra especialista se encarga del diagnóstico y tratamiento de afecciones del pie, proporcionando soluciones efectivas para problemas comunes como fascitis plantar, juanetes y uñas encarnadas. La Acupuntura y la Auriculoterapia son técnicas de la medicina tradicional china que utilizamos para aliviar el dolor, reducir el estrés y tratar diversas condiciones de salud mediante la inserción de agujas finas en puntos específicos del cuerpo y la estimulación de puntos reflejos en la oreja, respectivamente.\n\nPara complementar nuestros tratamientos, ofrecemos Kinesiotape, una técnica que utiliza cintas elásticas adhesivas para apoyar y estabilizar músculos y articulaciones sin restringir el movimiento, promoviendo la curación y el alivio del dolor. La Ecografía es una herramienta diagnóstica clave en nuestra clínica, permitiendo visualizar estructuras internas del cuerpo en tiempo real y realizar diagnósticos precisos que guían los tratamientos.\n\nPor último, también ofrecemos Electrólisis percutánea terapéutica (EPTE), un tratamiento innovador que aplicamos para abordar lesiones crónicas y tendinopatías. Esta técnica utiliza una corriente galvánica para inducir la reparación de tejidos lesionados de manera efectiva y rápida.",
			],
		],
	];
} );
