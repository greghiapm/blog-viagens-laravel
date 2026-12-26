<?php

/*
 * Conteúdo de exemplo do blog. "dias" é há quantos dias o post saiu.
 * As ilustrações vêm de scripts/draw-scenes.mjs.
 */
return [
    'categorias' => [
        'Trilhas e parques' => 'Caminhadas, cânions e parques nacionais, com o que levar e quando vale contratar guia.',
        'Cidades históricas' => 'Ladeiras, igrejas e centros antigos para conhecer a pé.',
        'Praias e rios' => 'Água doce ou salgada, com a melhor época para cada lugar.',
        'Viagem de carro' => 'Roteiros em que a estrada faz parte do passeio.',
    ],

    'posts' => [
        [
            'imagem' => 'lencois', 'dias' => 3, 'autor' => 0, 'destaque' => true, 'categoria' => 'Praias e rios',
            'titulo' => 'Lençóis Maranhenses na época das lagoas cheias',
            'resumo' => 'As lagoas dependem da chuva que já caiu. Veja em que meses ir, onde se hospedar e como escolher entre Barreirinhas, Atins e Santo Amaro.',
            'lugar' => 'Barreirinhas, Maranhão', 'uf' => 'MA', 'lat' => -2.7475, 'lng' => -42.8283,
            'tags' => ['lagoas', 'dunas', 'nordeste', 'viagem com guia'],
            'alt' => 'Ilustração de dunas brancas com lagoas azuis entre elas',
            'legendas' => ['Cedo, as dunas ainda estão frescas para andar descalço', 'O fim da tarde é o horário mais disputado', 'A sombra das dunas ajuda a achar o caminho de volta'],
            'texto' => <<<'HTML'
<p>As lagoas dos Lençóis Maranhenses são de água da chuva. Por isso, a pergunta certa não é se vai fazer sol, e sim se já choveu o bastante. A chuva costuma se concentrar no primeiro semestre, e as lagoas ficam mais cheias entre junho e agosto. Em setembro muitas ainda têm água. No fim do ano, boa parte seca.</p>
<h2>Onde ficar</h2>
<p>O parque tem três portas de entrada, e cada uma muda o tipo de viagem.</p>
<ul>
<li><strong>Barreirinhas</strong> tem mais pousadas, restaurantes e agências. É a escolha simples para uma primeira visita.</li>
<li><strong>Santo Amaro</strong> fica bem perto das dunas e costuma ser mais tranquila.</li>
<li><strong>Atins</strong> é uma vila de areia entre o rio e o mar, boa para quem quer ficar mais dias e não tem pressa.</li>
</ul>
<h2>Quantos dias reservar</h2>
<p>Três noites bastam para dois passeios nas dunas e um pelo rio Preguiças. Com cinco noites dá para dividir a estadia entre duas bases e ver paisagens bem diferentes dentro do mesmo parque.</p>
<h2>Como entrar no parque</h2>
<p>Carro particular não entra nas dunas. Os passeios saem em veículos 4x4 de operadores autorizados, com um trecho final a pé na areia. Quem gosta de caminhar pode atravessar o parque em alguns dias, sempre com guia: não há sinalização, e uma duna se parece muito com a outra.</p>
<h2>O que levar</h2>
<ul>
<li>Água, mais do que parece necessário.</li>
<li>Chapéu e camisa de manga comprida. Não há sombra.</li>
<li>Um saco à prova d'água para o celular, por causa da areia fina.</li>
</ul>
<blockquote>Antes de comprar a passagem, ligue para a pousada e pergunte como estão as lagoas. A resposta muda de um ano para o outro.</blockquote>
HTML,
        ],
        [
            'imagem' => 'diamantina', 'dias' => 9, 'autor' => 1, 'destaque' => true, 'categoria' => 'Trilhas e parques',
            'titulo' => 'Chapada Diamantina em cinco dias, sem correria',
            'resumo' => 'Um roteiro que usa duas bases, deixa um dia livre para a chuva e guarda a trilha mais longa para quando as pernas já acordaram.',
            'lugar' => 'Lençóis, Bahia', 'uf' => 'BA', 'lat' => -12.5616, 'lng' => -41.39,
            'tags' => ['trilha', 'cachoeira', 'nordeste', 'mirante'],
            'alt' => 'Ilustração de três morros de topo plano ao entardecer, com vale verde na frente',
            'legendas' => ['A água da Fumaça às vezes vira névoa antes de chegar ao chão', 'Trilha entre os morros, logo cedo', 'Os morros de topo plano no pôr do sol'],
            'texto' => <<<'HTML'
<p>A Chapada Diamantina é maior do que parece no mapa. O erro mais comum é marcar um passeio em cada ponta e passar as férias dentro do carro. Este roteiro usa só duas bases, a cidade de Lençóis e o Vale do Capão.</p>
<h2>Dias 1 e 2: Lençóis</h2>
<p>Use a tarde da chegada para caminhar até as piscinas naturais perto da cidade. No segundo dia, suba o Morro do Pai Inácio no fim da tarde. A subida é curta, mas íngreme, e a entrada fecha antes do pôr do sol: confirme o horário no dia.</p>
<h2>Dia 3: grutas e poços</h2>
<p>O Poço Azul e o Poço Encantado recebem um raio de sol que acende a água em certos meses e horários. Pergunte à agência qual dos dois está melhor na sua data, porque a época de cada um é diferente.</p>
<h2>Dias 4 e 5: Vale do Capão</h2>
<p>Do Capão sai a trilha por cima da Cachoeira da Fumaça, uma das quedas mais altas do país. São cerca de seis quilômetros para ir e outros seis para voltar, com a parte mais dura logo no começo. Deixe o último dia sem plano: se chover no quarto, você tem para onde empurrar a trilha.</p>
<h2>E o Vale do Pati?</h2>
<p>É uma travessia de vários dias, com pernoite na casa de moradores. Vale uma viagem só para ela, com guia e preparo.</p>
<h2>Antes de sair</h2>
<ul>
<li>Leve dinheiro em espécie. O sinal some em muitos trechos.</li>
<li>Use tênis que já conhece o seu pé.</li>
<li>Avise a pousada qual trilha vai fazer e a que horas pretende voltar.</li>
</ul>
HTML,
        ],
        [
            'imagem' => 'ouropreto', 'dias' => 16, 'autor' => 0, 'destaque' => true, 'categoria' => 'Cidades históricas',
            'titulo' => 'Ouro Preto a pé: um fim de semana entre ladeiras',
            'resumo' => 'A ordem das visitas faz diferença quando a cidade só tem subida e descida. Um caminho que começa no alto e termina na mesa.',
            'lugar' => 'Ouro Preto, Minas Gerais', 'uf' => 'MG', 'lat' => -20.3856, 'lng' => -43.5035,
            'tags' => ['igrejas', 'museus', 'fim de semana', 'sudeste'],
            'alt' => 'Ilustração de casario colonial colorido com uma igreja no alto do morro',
            'legendas' => ['As fachadas claras das igrejas mudam de cor ao longo do dia', 'O casario visto do alto, no fim da tarde', 'As ladeiras descem até o rio'],
            'texto' => <<<'HTML'
<p>Em Ouro Preto, a distância no mapa engana. Duas igrejas a trezentos metros uma da outra podem ter uma ladeira de pedra no meio. O segredo é começar pelo alto e descer.</p>
<h2>Sábado de manhã: a praça e em volta dela</h2>
<p>Comece pela Praça Tiradentes, onde fica o Museu da Inconfidência. A poucos passos está a Igreja de São Francisco de Assis, com obras do Aleijadinho e o teto pintado por Mestre Ataíde. Vá sem pressa: é o tipo de lugar em que vale sentar no banco e olhar para cima.</p>
<h2>Sábado à tarde: uma mina</h2>
<p>A cidade cresceu por causa do ouro, e algumas minas antigas recebem visitas guiadas. Os corredores são baixos e úmidos. Quem não gosta de lugar fechado pode trocar pela Matriz do Pilar, conhecida pelo interior coberto de talha dourada.</p>
<h2>Domingo: Mariana</h2>
<p>A cidade vizinha fica a cerca de doze quilômetros, é mais plana e mais calma. Dá para ir de ônibus, passear pela praça das duas igrejas e voltar para o almoço.</p>
<h2>O que saber antes</h2>
<ul>
<li>Muitas igrejas e museus fecham às segundas-feiras.</li>
<li>O calçamento escorrega quando chove. Sapato de sola lisa fica em casa.</li>
<li>Escolha a pousada pela ladeira, não pela distância. Pergunte se o carro chega até a porta.</li>
</ul>
<p>O centro histórico está na lista de Patrimônio Mundial da Unesco desde 1980.</p>
HTML,
        ],
        [
            'imagem' => 'jalapao', 'dias' => 24, 'autor' => 1, 'destaque' => false, 'categoria' => 'Viagem de carro',
            'titulo' => 'Jalapão por conta própria ou com agência?',
            'resumo' => 'Estrada de areia, longas distâncias e quase nenhum sinal de celular. O que pesar antes de decidir quem vai ao volante.',
            'lugar' => 'Mateiros, Tocantins', 'uf' => 'TO', 'lat' => -10.5464, 'lng' => -46.4168,
            'tags' => ['4x4', 'dunas', 'fervedouro', 'norte'],
            'alt' => 'Ilustração de uma duna alaranjada com buritis e chapadas ao fundo',
            'legendas' => ['No fervedouro, a água que brota da areia não deixa afundar', 'A estrada de terra entre as chapadas', 'Buritis marcam onde há água'],
            'texto' => <<<'HTML'
<p>O Jalapão fica no leste do Tocantins, e a volta completa costuma começar e terminar em Palmas. São centenas de quilômetros, a maior parte em estrada de terra e areia. A primeira decisão da viagem é quem vai dirigir.</p>
<h2>Com agência</h2>
<p>O carro 4x4, o motorista, as refeições e as pousadas já vêm combinados. Você perde liberdade de horário, mas ganha alguém que sabe onde a areia está fofa naquela semana. Para uma primeira vez, é o caminho mais tranquilo.</p>
<h2>Por conta própria</h2>
<p>É possível, desde que o carro tenha tração nas quatro rodas e alguém no grupo já tenha dirigido na areia. Leve mapa baixado no celular, compressor para calibrar os pneus e água para um dia inteiro. Abasteça sempre que houver posto.</p>
<h2>As paradas que justificam a viagem</h2>
<ul>
<li><strong>Fervedouros:</strong> nascentes em que a água brota com tanta força que ninguém afunda. Cada um tem limite de pessoas e de tempo, então a ordem do dia depende da fila.</li>
<li><strong>Dunas:</strong> alaranjadas, melhores no fim da tarde.</li>
<li><strong>Mumbuca:</strong> comunidade quilombola conhecida pelo artesanato de capim dourado. Compre direto de quem faz.</li>
</ul>
<h2>Quando ir</h2>
<p>De maio a setembro chove pouco e a estrada fica mais previsível. No período de chuva, o verde impressiona, mas alguns trechos podem fechar.</p>
HTML,
        ],
        [
            'imagem' => 'bonito', 'dias' => 33, 'autor' => 0, 'destaque' => false, 'categoria' => 'Praias e rios',
            'titulo' => 'Flutuação em Bonito: como reservar e o que esperar',
            'resumo' => 'Os rios têm limite diário de visitantes, e os passeios mais procurados acabam cedo. Entenda o voucher e monte os dias na ordem certa.',
            'lugar' => 'Bonito, Mato Grosso do Sul', 'uf' => 'MS', 'lat' => -21.1261, 'lng' => -56.4836,
            'tags' => ['flutuação', 'cachoeira', 'centro-oeste', 'viagem em família'],
            'alt' => 'Ilustração do fundo de um rio transparente com peixes e plantas aquáticas',
            'legendas' => ['Quem flutua parado vê mais peixe', 'Dia de cachoeira, para descansar da roupa de neoprene', 'As plantas do fundo filtram a água'],
            'texto' => <<<'HTML'
<p>A água de Bonito é transparente por causa do calcário das rochas da região, que faz as partículas descerem para o fundo. Na flutuação, você veste roupa de neoprene, máscara e colete, e a correnteza faz o resto.</p>
<h2>Como funciona a reserva</h2>
<p>Quase todos os passeios ficam em propriedades particulares, com número máximo de visitantes por dia. A compra é feita em agências da cidade, que emitem um voucher com horário marcado. O preço é tabelado, então não adianta rodar as agências atrás de desconto. Adianta reservar antes, sobretudo em feriados e férias.</p>
<h2>Uma ordem que funciona</h2>
<ol>
<li>Comece por uma flutuação mais curta, para se acostumar com a máscara.</li>
<li>No dia seguinte, faça a flutuação mais longa do roteiro.</li>
<li>Deixe a gruta e as cachoeiras para o dia em que o corpo pedir descanso.</li>
</ol>
<h2>Na água</h2>
<ul>
<li>Não use protetor solar nem repelente antes de entrar. Eles contaminam o rio, e os guias pedem para tirar.</li>
<li>Não pise no fundo. A areia sobe e quem vem atrás não enxerga nada.</li>
<li>Quem usa óculos pode perguntar por máscara com grau.</li>
</ul>
<h2>Distâncias</h2>
<p>Bonito fica a cerca de 300 quilômetros de Campo Grande. Os passeios se espalham pela zona rural, e o transporte nem sempre está incluído. Some isso ao orçamento.</p>
HTML,
        ],
        [
            'imagem' => 'canion', 'dias' => 41, 'autor' => 1, 'destaque' => false, 'categoria' => 'Trilhas e parques',
            'titulo' => 'Cânion Itaimbezinho: por cima ou por dentro?',
            'resumo' => 'As trilhas da borda são fáceis e saem do Rio Grande do Sul. A trilha do fundo começa em Santa Catarina e pede guia. Saiba qual combina com você.',
            'lugar' => 'Cambará do Sul, Rio Grande do Sul', 'uf' => 'RS', 'lat' => -29.0474, 'lng' => -50.1447,
            'tags' => ['cânion', 'trilha', 'sul', 'mirante'],
            'alt' => 'Ilustração de um cânion com paredões de pedra, cachoeira e araucárias nas bordas',
            'legendas' => ['No inverno, o fim da tarde chega cedo', 'Com neblina, espere: o tempo muda em minutos', 'As araucárias na borda, já no escuro'],
            'texto' => <<<'HTML'
<p>O Itaimbezinho fica no Parque Nacional de Aparados da Serra, na divisa entre o Rio Grande do Sul e Santa Catarina. Dá para conhecer o cânion de dois jeitos, e eles saem de cidades diferentes.</p>
<h2>Por cima: Cambará do Sul</h2>
<p>A Trilha do Vértice é curta e leva aos mirantes das cachoeiras. A Trilha do Cotovelo é mais longa, quase toda plana, e termina na vista mais aberta do paredão. As duas cabem no mesmo dia e servem para quem viaja com criança.</p>
<h2>Por dentro: Praia Grande</h2>
<p>A Trilha do Rio do Boi entra pelo fundo do cânion e parte do lado catarinense. É um dia inteiro andando sobre pedras e atravessando o rio várias vezes. O guia é obrigatório, e o passeio pode ser cancelado se houver previsão de chuva.</p>
<h2>A neblina</h2>
<p>É ela que decide a viagem. O paredão pode sumir em cinco minutos e voltar em dez. Durma duas noites na região para ter uma segunda chance, e vá cedo.</p>
<h2>O que levar</h2>
<ul>
<li>Casaco, mesmo no verão. Venta na borda.</li>
<li>Lanche e água, porque há pouca estrutura perto das trilhas.</li>
<li>Para o Rio do Boi, um tênis que possa molhar.</li>
</ul>
HTML,
        ],
        [
            'imagem' => 'alter', 'dias' => 52, 'autor' => 0, 'destaque' => false, 'categoria' => 'Praias e rios',
            'titulo' => 'Alter do Chão: quando a praia aparece no rio',
            'resumo' => 'A areia branca do Tapajós some na cheia e volta na seca. Escolher o mês é escolher que lugar você vai encontrar.',
            'lugar' => 'Alter do Chão, Pará', 'uf' => 'PA', 'lat' => -2.5047, 'lng' => -54.9533,
            'tags' => ['rio', 'norte', 'barco', 'floresta'],
            'alt' => 'Ilustração de uma ponta de areia branca no rio, com canoas e barracas de palha',
            'legendas' => ['Ao meio-dia, procure a sombra das barracas', 'O pôr do sol na ponta de areia', 'Manhã de rio parado'],
            'texto' => <<<'HTML'
<p>Alter do Chão é uma vila de Santarém, na beira do rio Tapajós. As praias são de rio, com areia clara e água morna, e não existem o ano inteiro. Quando o rio sobe, ele cobre tudo. Quando desce, a areia reaparece.</p>
<h2>Seca ou cheia</h2>
<ul>
<li><strong>De agosto a dezembro</strong>, o nível do rio cai e as praias crescem. É a época mais procurada.</li>
<li><strong>De janeiro a julho</strong>, a água sobe e entra na mata. É o melhor período para passear de canoa entre as árvores.</li>
</ul>
<h2>Três dias, três passeios</h2>
<p>No primeiro, atravesse de barquinho até a Ilha do Amor, em frente à vila. No segundo, combine uma lancha para as pontas de areia rio acima e fique para o pôr do sol. No terceiro, vá à Floresta Nacional do Tapajós, onde moradores guiam a caminhada até as árvores mais antigas.</p>
<h2>A festa</h2>
<p>Em setembro acontece o Çairé, que mistura procissão, música e a disputa dos botos. As pousadas lotam: reserve com meses de antecedência.</p>
<h2>Como chegar</h2>
<p>O aeroporto é o de Santarém, e a vila fica a pouco mais de trinta quilômetros por estrada asfaltada. Leve repelente, roupa leve e algum dinheiro em espécie para os barqueiros.</p>
HTML,
        ],
        [
            'imagem' => 'capivara', 'dias' => 66, 'autor' => 1, 'destaque' => false, 'categoria' => 'Trilhas e parques',
            'titulo' => 'Serra da Capivara: pinturas de milhares de anos no Piauí',
            'resumo' => 'Um parque com centenas de sítios de arte rupestre, passarelas bem cuidadas e pouca gente. Como organizar a visita a partir de São Raimundo Nonato.',
            'lugar' => 'São Raimundo Nonato, Piauí', 'uf' => 'PI', 'lat' => -9.0153, 'lng' => -42.6991,
            'tags' => ['arte rupestre', 'museus', 'nordeste', 'viagem com guia'],
            'alt' => 'Ilustração de um grande arco de pedra avermelhada com mandacarus na frente',
            'legendas' => ['Os paredões de arenito, no fim da tarde', 'As figuras mostram caça, dança e animais', 'O arco de pedra depois que o sol baixa'],
            'texto' => <<<'HTML'
<p>O Parque Nacional da Serra da Capivara guarda uma das maiores concentrações de pinturas rupestres das Américas. São cenas de caça, dança e bichos, pintadas em paredões que hoje se visitam por passarelas. O parque é Patrimônio Mundial da Unesco desde 1991.</p>
<h2>Como visitar</h2>
<p>A entrada é feita com guia credenciado, contratado na cidade. Um grupo pequeno divide o custo. Combine na véspera quais circuitos quer fazer, porque o parque é grande e tem mais de uma portaria.</p>
<h2>Dois dias no parque</h2>
<ol>
<li><strong>Primeiro dia:</strong> Boqueirão da Pedra Furada, com o paredão mais conhecido, e o arco de pedra que virou símbolo do parque.</li>
<li><strong>Segundo dia:</strong> um circuito de mirantes pela manhã e outro de sítios menores à tarde.</li>
</ol>
<h2>Os museus</h2>
<p>O Museu do Homem Americano, em São Raimundo Nonato, explica as escavações. O Museu da Natureza, perto do parque, conta a história do clima e dos animais que viveram ali. Visite um deles antes das trilhas: as pinturas fazem mais sentido depois.</p>
<h2>Calor e caminho</h2>
<p>Comece cedo e pare no meio do dia. Muita gente chega pelo aeroporto de Petrolina, em Pernambuco, e segue por cerca de 300 quilômetros de estrada. Evite dirigir à noite, porque há animais na pista.</p>
HTML,
        ],
        [
            'imagem' => 'paraty', 'dias' => null, 'autor' => 0, 'destaque' => false, 'categoria' => 'Cidades históricas',
            'titulo' => 'Paraty quando a maré entra nas ruas',
            'resumo' => 'Rascunho: a relação entre a lua, a maré e o calçamento do centro histórico.',
            'lugar' => 'Paraty, Rio de Janeiro', 'uf' => 'RJ', 'lat' => -23.2178, 'lng' => -44.7131,
            'tags' => ['sudeste', 'barco', 'fim de semana'],
            'alt' => 'Ilustração de casarões coloniais refletidos na água, com duas canoas',
            'legendas' => [],
            'texto' => <<<'HTML'
<p>O centro de Paraty foi construído de modo que a maré alta pudesse entrar por algumas ruas. Nas luas cheia e nova, a água sobe pelo calçamento.</p>
<h2>A completar</h2>
<ul><li>Conferir a tábua de marés do mês.</li><li>Escolher dois passeios de barco.</li></ul>
HTML,
        ],
    ],
];
