<?php
/**
 * Shortcode Professores: [eme_professores]
 * EME - Escola de Música Esperança
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Divide a bio em trecho visível e restante, para todos os cards mostrarem a mesma
 * quantidade de texto antes do "Ler mais". O corte respeita o fim da palavra.
 *
 * @param string $bio    Texto completo.
 * @param int    $limite Máximo de caracteres visíveis.
 * @return array [trecho visível, restante (vazio quando a bio cabe inteira)]
 */
function eme_split_bio($bio, $limite = 120) {
    $bio = trim($bio);
    if (mb_strlen($bio) <= $limite) {
        return array($bio, '');
    }
    $corte = mb_strrpos(mb_substr($bio, 0, $limite + 1), ' ');
    if (!$corte) {
        $corte = $limite;
    }
    // A pontuação do corte vai para o restante, para não aparecer ",…" antes do botão.
    $inicio = rtrim(mb_substr($bio, 0, $corte), ' ,;:.');
    return array($inicio, mb_substr($bio, mb_strlen($inicio)));
}

/**
 * Grupos de instrumento usados no filtro da página, na ordem em que aparecem.
 *
 * @return array<string, array{label: string, regex: string}>
 */
function eme_prof_grupos() {
    return array(
        'violao'      => array('label' => 'Violão e Guitarra', 'regex' => '/viol[ãa]o|guitarra|cavaquinho/iu'),
        'piano'       => array('label' => 'Piano', 'regex' => '/piano|teclado/iu'),
        'canto'       => array('label' => 'Canto', 'regex' => '/canto/iu'),
        'bateria'     => array('label' => 'Bateria', 'regex' => '/bateria|percuss/iu'),
        'cordas'      => array('label' => 'Violino e Violoncelo', 'regex' => '/violino|viola\b|violoncelo/iu'),
        'contrabaixo' => array('label' => 'Contrabaixo', 'regex' => '/contrabaixo/iu'),
        'sopros'      => array('label' => 'Sopros', 'regex' => '/flauta|sax|sopro/iu'),
        'infantil'    => array('label' => 'Musicalização', 'regex' => '/musicaliza/iu'),
        'teoria'      => array('label' => 'Teoria e Harmonia', 'regex' => '/teoria|harmonia/iu'),
    );
}

/**
 * Grupos (chaves de eme_prof_grupos()) a que um professor pertence, a partir do texto de instrumentos.
 *
 * @param string $instr Ex.: "Violino e Viola".
 * @return string[]
 */
function eme_prof_grupos_de($instr) {
    $grupos = array();
    foreach (eme_prof_grupos() as $chave => $grupo) {
        if (preg_match($grupo['regex'], $instr)) {
            $grupos[] = $chave;
        }
    }
    return $grupos;
}

function eme_shortcode_professores($atts) {
    $professores = [
        [
            'nome' => 'Ana Calina',
            'instr' => 'Violino e Viola',
            'form' => 'Bacharel em Música pela UEMG, sob orientação do prof. Luciano Gatelli.',
            'bio' => 'Atuou como monitora, professora e musicista da Orquestra Jovem do TJ e Orquestra Stradivarius. Acompanhou artistas como Flávio Venturini, Eli Soares, Dudu Nobre, Leila Pinheiro e Ed Motta. Integra a Academia da Orquestra Ouro Preto e o Quarteto de Cordas da Rede Batista.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Ana-Calina-1-scaled.jpg',
            'foto_class' => 'eme-img-ana',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Andrea Souza',
            'instr' => 'Musicalização Infantil, Piano e Flauta Doce',
            'form' => 'Formação em Música (UEMG), Musicoterapia (Censupeg) e Psicologia (UNA).',
            'bio' => 'Educadora musical, musicoterapeuta e psicóloga com mais de 12 anos de experiência. Atua com musicalização infantil, piano e flauta doce, oferecendo um aprendizado humanizado e integrado ao desenvolvimento pessoal.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Andrea-branding28-scaled.jpg',
            'foto_class' => 'eme-img-andrea',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Artiley Fernandes',
            'instr' => 'Contrabaixo Acústico e Elétrico',
            'form' => 'Bacharelado em Música — Habilitação em Contrabaixo Acústico pela UEMG (em andamento).',
            'bio' => 'Músico multi-instrumentista com trajetória iniciada aos 8 anos. Domina violão, contrabaixo acústico e elétrico, flauta transversal, trompete, trombone, saxofone e bateria. Atuou no programa Escola Aberta (PBH) e integrou a Orquestra Parque Sagrada Geração. É professor de contrabaixo na EME, unindo vivência prática, formação técnica e paixão pelo ensino.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Artley.png',
            'foto_class' => 'eme-img-artley',
            'foto_style' => 'object-fit: cover !important; object-position: center 15% !important;'
        ],
        [
            'nome' => 'Ayelén Pacheco',
            'instr' => 'Canto',
            'form' => 'Bacharelado em Canto Lírico (ESMU-UEMG - 7º Período) e Canto Erudito (CEFART - Palácio das Artes).',
            'bio' => 'Soprano argentina residente no Brasil desde 2011. Corista do naipe de Sopranos 1 do Coral Ars Nova da UFMG desde 2023, atuou em óperas renomadas no Palácio das Artes (Suor Angélica, Dido e Aeneas) e como solista convidada no CIAAR/FAB. Professora de canto e teatro desde 2019, desenvolve pesquisa acadêmica em "Artes Cênicas para Músicos", unindo expressão vocal e presença de palco.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/ayelen.png',
            'foto_class' => 'eme-img-ayelen',
            'foto_style' => 'object-fit: cover !important; object-position: center 15% !important;'
        ],
        [
            'nome' => 'Bruna Garcia',
            'instr' => 'Piano Erudito e Popular',
            'form' => 'Bacharelado em Música com habilitação em Piano pela UEMG.',
            'bio' => 'Pianista com premiações no Concurso Nacional de Piano do Conservatório Souza Lima e 2º lugar no concurso Segunda Musical (ALMG 2024). Professora qualificada para o ensino de piano em todas as idades.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Bruna-1-scaled.jpg',
            'foto_class' => 'eme-img-bruna',
            'foto_style' => 'object-fit: cover !important; object-position: center 2% !important;'
        ],
        [
            'nome' => 'Cleberson Pereira',
            'instr' => 'Violão e Guitarra',
            'form' => 'Mais de 20 anos de vivência entre palco, estúdio e sala de aula.',
            'bio' => 'Com mais de 20 anos de dedicação à música, produziu artistas e dirigiu projetos como o Divas do Soul e Festival Tudo é Jazz. Acompanhou artistas renomados e integrou a banda Entre Salmos (vencedora do Festival Promessas da Globo em 2013). Desperta identidade e musicalidade em cada estudante.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Cleberson-11.jpeg',
            'foto_class' => 'eme-img-cleberson',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Daniel Faria',
            'instr' => 'Guitarra',
            'form' => 'Bacharelando em Música na UFMG e formado em Guitarra pela Universidade de Música Popular de Barbacena ("Bituca").',
            'bio' => 'Guitarrista, arranjador e produtor já passou por importantes festivais e pontos culturais de música instrumental de Minas Gerais, como o Savassi Festival, Festival Fartura, Café com Letras e Teatro Raul Belém Machado, apresentando seu show autoral "Nascente" e o projeto "Influências". É também idealizador do "Donato Tributo", grupo criado para homenagear João Donato e contemplado para o Savassi Festival. Atualmente, sob coordenação do Doutor André Queiroz, desenvolve a pesquisa de Iniciação Científica "O jazz latino e o potencial pedagógico de João Donato" pela UFMG. Na mesma instituição, é monitor de produção e transcrição na Geraes Big Band. Na cena local, assina a produção musical do single Belo Horizonte do duo "AnaEsther", Disco Elos de Matheus Avelar e do Disco "771" da artista Vitória Ventura e acompanha diversos novos artistas da música instrumental em Belo Horizonte.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/10/WhatsApp-Image-2026-10-14-at-17.00.22.jpeg',
            'foto_class' => 'eme-img-daniel-faria',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Daniel Matos',
            'instr' => 'Regência Coral, Bateria e Violão',
            'form' => 'Licenciatura em Música. Violão Erudito (Conservatório de Vitória da Conquista) e Regência (Sesi-SP).',
            'bio' => 'Músico, educador e regente há mais de 15 anos. Regente do Coral Esperança e do grupo de câmara Cordas de Esperança na Igreja Esperança em BH. Lançou o EP de música cristã "Em busca do Sol".',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Foto-Daniel-Ortiz-Matos-scaled.jpg',
            'foto_class' => 'eme-img-daniel',
            'foto_style' => 'object-fit: cover !important; object-position: center 15% !important;'
        ],
        [
            'nome' => 'Douglas Santiago',
            'instr' => 'Violoncelo',
            'form' => 'Bacharel em Violoncelo pela UFMG. Integrante da Orquestra Sinfônica da PMMG.',
            'bio' => 'Violoncelista com experiência docente na Escola Municipal de Ipatinga e Sesc BH. Atuou na Orquestra Vale do Aço, Orquestra Sinfônica de Minas e Orquestra Ouro Preto, além de festivais e masterclasses nacionais e internacionais.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Douglas-Santiago-1.jpeg',
            'foto_class' => 'eme-img-douglas',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Esther de Oliveira',
            'instr' => 'Violino e Violão',
            'form' => 'Bacharelado em Música pela UEMG. Integrante do Quarteto de Cordas da Rede Batista.',
            'bio' => 'Violinista com passagem pelas orquestras Jovem Sesi Minas, TJ-MG e Inhotim. Cantora, compositora e produtora (AnaEstherDuo), leciona violino, violão e ukulele com sensibilidade e excelente técnica.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Esther-Oliveira-scaled.jpg',
            'foto_class' => 'eme-img-esther',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Glênio Vilas Boas',
            'instr' => 'Piano e Teoria',
            'form' => 'Licenciado em Piano (UEMG), Esp. Metodologia (FACEL) e Mestre em Música (UFPE).',
            'bio' => 'Músico e educador com mais de 30 anos de experiência. Ex-professor da graduação em música do IF Sertão Pernambucano e atual docente do Colégio Militar de Belo Horizonte (CMBH), promovendo a educação musical com sensibilidade e fé.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Glenio-1.jpeg',
            'foto_class' => 'eme-img-glenio',
            'foto_style' => 'object-fit: cover !important; object-position: center 10% !important;'
        ],
        [
            'nome' => 'Igor Fernandes',
            'instr' => 'Bateria',
            'form' => 'Bacharelando em Percussão Erudita pela UFMG e formado pelo CEFART.',
            'bio' => 'Baterista, percussionista e educador musical. Tem vivência em formações populares e orquestrais, como bandas sinfônicas, grupos de percussão e Orquestra Jazz Sinfônica. É instrutor de bateria, acompanha artistas da cena blues e country e participa de projetos de música cristã.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/12/prof-igor-fernandes.webp',
            'foto_class' => 'eme-img-igor',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'João Marcos Camilo',
            'instr' => 'Harmonia e Violão',
            'form' => 'Músico, arranjador e especialista em Harmonia Funcional e Percepção.',
            'bio' => 'Especialista em Harmonia Funcional, modulação e rearmonização aplicada. Conduz cursos modulares e práticos na EME direcionados a instrumentistas e arranjadores que buscam aprimoramento harmônico.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Joao-marcos.jpg',
            'foto_class' => 'eme-img-joao-marcos',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'João Pedro Gonçalves da Silva',
            'instr' => 'Piano e Canto',
            'form' => 'Licenciatura em Música pela UEMG.',
            'bio' => 'Atua como professor de piano, cantor, corista e pianista em formações musicais de Belo Horizonte. Integra performance técnica instrumental e vocal em sua didática.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/joao-pedro-goncalves.jpeg',
            'foto_class' => 'eme-img-joao-pedro',
            'foto_style' => 'object-fit: cover !important; object-position: center 15% !important;'
        ],
        [
            'nome' => 'Khalil Briki',
            'instr' => 'Contrabaixo Elétrico',
            'form' => 'Conservatório Público de Ariana e Jazz Club de Tunísia (Tunísia) e Bituca, Universidade de Música Popular (Brasil).',
            'bio' => 'Nascido na Tunísia e radicado no Brasil desde 2018, é músico, compositor e educador. Toca baixo, guitarra, oud e gombri, e une em sua linguagem as tradições do norte e do oeste da África, a música afro-brasileira, a música árabe e o jazz. Lidera o Khalil Briki Octet e já se apresentou no Sesc Consolação, no CCBB BH e no BH Instrumental. Nas aulas, integra técnica, escuta, improvisação e identidade artística.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/12/prof-khalil-briki.webp',
            'foto_class' => 'eme-img-khalil',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Pedro Amorim',
            'instr' => 'Contrabaixo Acústico',
            'form' => 'Bacharelando em Contrabaixo Acústico pela UEMG.',
            'bio' => 'Contrabaixista e cantor, é músico da Orquestra Jovem de Belo Horizonte. Tocou em orquestras e grupos de câmara estudantis da UFMG e da UEMG e participa de recitais, corais, festivais e cantatas.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/12/prof-pedro-amorim.webp',
            'foto_class' => 'eme-img-pedro-amorim',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Rafael de Preta',
            'instr' => 'Violão e Cavaquinho',
            'form' => 'Bacharel em Violão pela UEMG e formado pelo CEFART.',
            'bio' => 'Rafael de Preta é violonista, cavaquinista, compositor, arranjador e professor, natural de Chapada do Norte, no Vale do Jequitinhonha (MG), e radicado em Belo Horizonte desde 2010. Bacharel em Violão pela UEMG e formado pelo CEFART, desenvolve seu trabalho entre o violão clássico, o choro, o samba e a música instrumental brasileira. Atua na cena musical de Belo Horizonte como músico e educador, além de desenvolver projetos autorais voltados à música brasileira e às expressões afro-brasileiras.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/10/WhatsApp-Image-2026-10-14-at-16.58.11.jpeg',
            'foto_class' => 'eme-img-rafael-machado',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Regiany Carlos',
            'instr' => 'Violino',
            'form' => 'Bacharel em Violino pela UEMG. Ex-Spalla da Orquestra Vale do Aço.',
            'bio' => 'Iniciou seus estudos no violino aos 9 anos. Atuou em importantes orquestras (Sinfônica do Estado, Sesi Minas, Orquestra de Ouro Preto) e apresentou-se na University for Music and Theater em Rostock, Alemanha.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Regyani-Carlos.jpeg',
            'foto_class' => 'eme-img-regiany',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Roberta Fernandes',
            'instr' => 'Canto',
            'form' => 'Licenciatura em Música (Canto - UFOP) e Pós-Graduada em Canto e Pedagogia Vocal (Instituto JK).',
            'bio' => 'Cantora e educadora vocal com atuação docente desde 2024. Graduada pela UFOP e pós-graduada em Pedagogia Vocal, leciona para alunos iniciantes a avançados (dos 13 aos 80 anos) em gêneros como gospel, pop, rock e erudito. Atuou em projetos operísticos como Don Giovanni, La Clemenza di Tito e Le Nozze di Figaro no Teatro da Ópera de Ouro Preto.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/roberta-fernandes.jpeg',
            'foto_class' => 'eme-img-roberta',
            'foto_style' => 'object-fit: cover !important; object-position: center 15% !important;'
        ],
        [
            'nome' => 'Rodrigo Leles',
            'instr' => 'Bateria',
            'form' => 'Baterista há 25 anos, professor há 18 anos. Prêmio BDMG Jovem Instrumentista (2015).',
            'bio' => 'Coordenador musical da PIB Belo Horizonte e escola Catedral. Acompanha o cantor Marcos Almeida em turnês pelo Brasil, integra a banda Canto Verbo e atua em gravações para produtores nacionais e internacionais.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Rodrigo-Leles.jpeg',
            'foto_class' => 'eme-img-rodrigo',
            'foto_style' => 'object-fit: cover !important; object-position: center 15% !important;'
        ],
        [
            'nome' => 'Samuel Gomes',
            'instr' => 'Contrabaixo Acústico e Elétrico',
            'form' => 'Formado em Baixo Elétrico pela Bituca e Música Popular pela UFMG. Prêmio BDMG Jovem Instrumentista (2012).',
            'bio' => 'Contrabaxista com apresentações e gravações ao lado de grandes nomes como Alok, André Valadão, Gabriel Elias, Melim, Marcos Almeida, Preto no Branco, Márcio Bahia e Nivaldo Ornelas.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Samuel-Gomes-2.jpeg',
            'foto_class' => 'eme-img-samuel',
            'foto_style' => 'object-fit: cover !important; object-position: center 2% !important;'
        ],
        [
            'nome' => 'Sandra Alves',
            'instr' => 'Flauta Transversal e Flauta Doce',
            'form' => 'Graduada (1998), Especialista (2001) e Mestre em Performance pela UFMG. Esp. em Neurociência Aplicada.',
            'bio' => 'Primeira flautista e chefe de naipe da Orquestra Sinfônica de Minas Gerais desde 2009. Apresentou-se como solista em diversas orquestras do país e realizou aperfeiçoamento na Itália.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/WhatsApp-Image-2026-01-05-at-10.47.29.jpeg',
            'foto_class' => 'eme-img-sandra',
            'foto_style' => 'object-fit: cover !important; object-position: center 2% !important;'
        ],
        [
            'nome' => 'Talita Braga Olivetti',
            'instr' => 'Piano Erudito',
            'form' => 'Bacharel em Piano (UNICSUL), Licenciada (Claretiano) e Pós em Cognição Musical (UNINTER).',
            'bio' => 'Pianista com 2º lugar no V Concurso Villa-Lobos. Atuou como correpetidora no Grupo Experimental de Ópera Eloisa Baldin e participou do prestigiado Festival Música nas Montanhas.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Talita-Braga.jpg',
            'foto_class' => 'eme-img-talita',
            'foto_style' => 'object-fit: cover !important; object-position: center 15% !important;'
        ],
        [
            'nome' => 'Thamiris Cunha',
            'instr' => 'Canto e Musicalização Infantil',
            'form' => 'Clarinetista formada pela UEMG e mestranda em Performance Musical pela UFMG.',
            'bio' => 'Clarinetista e cantora de destaque em Belo Horizonte, é pioneira em grupos de formação exclusivamente feminina e diretora musical do coletivo Sonora Samba. Estreou o show autoral "Raízes" em 2023 e foi eleita Melhor Instrumentista na 23ª edição do BDMG Instrumental. Em 2024, participou do show "Canto Negro para Milton Nascimento", ao lado de Luedji Luna.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/12/prof-thamiris-cunha.webp',
            'foto_class' => 'eme-img-thamiris',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ],
        [
            'nome' => 'Warnei Ferreira da Costa',
            'instr' => 'Guitarra e Violão',
            'form' => 'Músico profissional há mais de 10 anos, com formação com Mozart Mello, Nelson Faria e Celso Moreira.',
            'bio' => 'Guitarrista e violonista com vasta experiência em produção e ensino. Desenvolve aulas focadas em harmonia e improvisação com didática clara, objetiva e personalizada.',
            'foto' => 'https://escolaeme.com/wp-content/uploads/2026/09/Warnei.jpeg',
            'foto_class' => 'eme-img-warnei',
            'foto_style' => 'object-fit: cover !important; object-position: center 20% !important;'
        ]
    ];

    ob_start();
    ?>
    <div class="eme-professores-wrapper">
        <!-- Hero Sub-header -->
        <section class="eme-hero-sub">
            <div class="eme-container">
                <span class="eme-badge-tag">Corpo Docente EME</span>
                <h1 class="eme-hero-title">Nossos Professores</h1>
                <p class="eme-hero-subtitle">
                    Músicos e educadores altamente capacitados, apaixonados pela arte de ensinar e transformar vidas através da música.
                </p>
            </div>
        </section>

        <section class="eme-section">
            <div class="eme-container">
                <!-- Introdução Institucional -->
                <div class="eme-prof-intro-box">
                    <p class="eme-prof-intro-text">
                        O corpo docente da Escola de Música Esperança é composto por professores qualificados com formação acadêmica (bacharéis, licenciados e mestres) e vasta vivência de palco, orquestras e estúdios. Conheça a trajetória de quem faz a música acontecer na EME:
                    </p>
                </div>

                <!-- Grid de Cards dos Professores (Ordem Alfabética) -->
                <h2 class="eme-sr-only">Corpo docente</h2>
                <div class="eme-filter-bar" role="group" aria-label="Filtrar professores por instrumento">
                    <button type="button" class="eme-filter-btn active" aria-pressed="true" data-prof-filter="all">Todos</button>
                    <?php foreach (eme_prof_grupos() as $grupo_chave => $grupo): ?>
                        <button type="button" class="eme-filter-btn" aria-pressed="false" data-prof-filter="<?php echo esc_attr($grupo_chave); ?>"><?php echo esc_html($grupo['label']); ?></button>
                    <?php endforeach; ?>
                </div>
                <p class="eme-sr-only" role="status" data-eme-filter-status></p>
                <div class="eme-grid-3 eme-prof-grid">
                    <?php foreach ($professores as $prof): 
                        $primeiro_nome = explode(' ', $prof['nome'])[0];
                        list($bio_inicio, $bio_resto) = eme_split_bio($prof['bio']);
                        $wa_link = eme_wa_link('Olá! Gostaria de agendar uma aula com o(a) professor(a) ' . $prof['nome'] . ' na EME.');
                    ?>
                        <div class="eme-prof-card" data-prof-grupos="<?php echo esc_attr(implode(' ', eme_prof_grupos_de($prof['instr']))); ?>">
                            <div class="eme-prof-header">
                                <div class="eme-prof-avatar">
                                    <?php if (!empty($prof['foto'])): ?>
                                        <img src="<?php echo esc_url(eme_sized_image_url($prof['foto'], 'medium')); ?>" alt="<?php echo esc_attr($prof['nome']); ?>" width="96" height="96" class="eme-prof-img <?php echo esc_attr($prof['foto_class'] ?? ''); ?>" style="<?php echo esc_attr($prof['foto_style'] ?? ''); ?>" decoding="async" loading="lazy" />
                                    <?php else: ?>
                                        <span><?php echo esc_html(mb_substr($prof['nome'], 0, 1)); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="eme-prof-info">
                                    <h3 class="eme-prof-name"><?php echo esc_html($prof['nome']); ?></h3>
                                    <span class="eme-prof-instr"><?php echo esc_html($prof['instr']); ?></span>
                                </div>
                            </div>
                            <div class="eme-prof-body">
                                <?php if (!empty($prof['form'])): ?>
                                <div class="eme-prof-form">
                                    <span class="eme-detail-label">Formação</span> <?php echo esc_html($prof['form']); ?>
                                </div>
                                <?php endif; ?>
                                <div class="eme-prof-bio-box">
                                    <?php if ($bio_resto !== ''): ?>
                                        <p class="eme-prof-bio eme-bio-truncated"><?php echo esc_html($bio_inicio); ?><span class="eme-bio-dots">…</span><span class="eme-bio-rest"><?php echo esc_html($bio_resto); ?></span></p>
                                        <button type="button" class="eme-bio-toggle-btn" aria-expanded="false" aria-label="<?php echo esc_attr('Ler a bio completa de ' . $prof['nome']); ?>">Ler mais</button>
                                    <?php else: ?>
                                        <p class="eme-prof-bio"><?php echo esc_html($bio_inicio); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="eme-prof-footer">
                                <a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener noreferrer" class="eme-prof-wa-btn" title="Falar no WhatsApp da Secretaria">
                                    <span class="eme-btn-inner"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> Quero fazer aula com <?php echo esc_html($primeiro_nome); ?></span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Seção Trabalhe Conosco / Recrutamento -->
                <div class="eme-recruitment-box">
                    <div class="eme-recruitment-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                    </div>
                    <h3>Quer fazer parte do nosso time?</h3>
                    <p>Estamos sempre em busca de educadores e instrumentistas apaixonados pelo ensino da música com excelência e acolhimento. Envie seu currículo para <a href="mailto:coordenacao@escolaeme.com">coordenacao@escolaeme.com</a>.</p>
                    <a href="mailto:coordenacao@escolaeme.com?subject=Curr%C3%ADculo%20-%20Corpo%20Docente%20EME" class="eme-btn-primary">
                        Enviar currículo
                    </a>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('eme_professores', 'eme_shortcode_professores');
