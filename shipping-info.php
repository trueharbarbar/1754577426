<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Granja Frangos da Fazenda LTDA - Produtos frescos e naturais diretamente da nossa fazenda para sua mesa. Ovos, carnes e mais, sem antibióticos.">
    <meta name="keywords" content="granja, frangos, fazenda, ovos, carne de frango, produtos naturais, sem antibióticos, fazenda orgânica, entrega de alimentos, mercado de fazenda, Brasil, produtos frescos">
    <title>Granja Frangos da Fazenda LTDA - Produtos Frescos da Fazenda</title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts (Poppins) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="static/layout.css">
<link rel="icon" type="image/svg+xml" href="static/static/favicon.svg">
</head>
<body>

    <!-- Cookie Consent Banner -->
    <div id="cookie-banner" class="cookie-banner py-2 px-3 d-flex justify-content-between align-items-center">
        <p class="mb-0 text-white small">Usamos cookies para melhorar sua experiência. Ao continuar, você concorda com nossa <a href="cookies.php" class="text-decoration-underline text-white">política de cookies</a>.</p>
        <div class="d-flex">
            <button id="accept-all-cookies" class="btn btn-sm btn-light me-2">Aceitar Todos</button>
            <button id="customize-cookies" class="btn btn-sm btn-outline-light">Configurar</button>
        </div>
    </div>

    <!-- Header -->
    <header class="bg-white shadow-sm py-3 headerTop" style="top: var(--cookie-banner-height, 0px); z-index: 1020;">
        <div class="container justify-content-between align-items-center">
            <a href="./" class="navbar-brand align-items-center">
                <img src="static/static/logo.svg" alt="Granja Frangos da Fazenda LTDA Logo" class="me-2" style="height: 40px;">
                <span class="fw-bold text-success h4 mb-0">Granja Frangos da Fazenda</span>
            </a>
            <nav>
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link text-dark" href="index.php#sobre">Sobre Nós</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="index.php#produtos">Produtos</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="index.php#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="index.php#contato">Contato</a></li>
                    <li class="nav-item">
                        <button id="open-cart-btn" class="btn btn-outline-success ms-3 position-relative">
                            <i class="bi bi-cart"></i> Carrinho
                            <span id="cart-count" class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">0</span>
                        </button>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>

        <!-- Hero Section -->
        <section class="hero-section text-white d-flex align-items-center justify-content-center text-center py-5" style="background: url('static/static/graphics/Sky_Against_Bales_Hay_Sunset_Field_On_During.jpg') no-repeat center center/cover;">
            <div class="container-fluid py-5 overlay">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h1 class="display-1 fw-bold mb-4">Frescor da Fazenda, Sabor na Sua Mesa!</h1>
                        <p class="lead mb-5">Descubra a qualidade incomparável dos nossos produtos naturais, criados com carinho e sem antibióticos.</p>
                        <a href="index.php#produtos" class="btn btn-lg btn-success shadow-lg">Ver Nossos Produtos <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <div style="padding-top: 50px; padding-bottom: 50px;">
            
<div class="rightsCloudWrap">
<div id="deliveryPaymentContainer" class="mainContentArea">
    <div class="introBlock">
        <p class="introText">Na Granja Frangos da Fazenda LTDA, valorizamos a sua experiência de compra e nos dedicamos a tornar cada etapa do processo o mais transparente e eficiente possível. Esta seção foi cuidadosamente elaborada para fornecer todas as informações necessárias sobre como seus pedidos são processados, enviados e as diversas opções de pagamento disponíveis. Nosso compromisso é garantir que você receba seus produtos com segurança, rapidez e comodidade, enquanto mantemos a clareza sobre cada detalhe da transação. Pedimos que leia atentamente as informações a seguir para entender nossos procedimentos e políticas, garantindo uma compra tranquila e sem surpresas. Nosso objetivo é superar suas expectativas, desde a navegação em nosso catálogo até o momento em que o produto chega à sua porta, sempre com o máximo de respeito à sua privacidade e segurança.</p>
    </div>

    <div id="shippingInformation" class="contentBlock">
        <h2 class="blockTitle">Informações Detalhadas de Entrega</h2>
        <p class="blockDescription">Compreendemos a importância de receber seus produtos no prazo e em perfeitas condições. Por isso, dedicamos atenção especial a cada etapa do processo logístico, desde a preparação do pedido até a entrega final em suas mãos. Nossos métodos de envio são pensados para oferecer flexibilidade e segurança, adaptando-se às suas necessidades, seja qual for sua urgência ou localização. Trabalhamos com parceiros logísticos renomados para assegurar a integridade de sua compra.</p>

        <div id="deliveryMethods" class="subSection">
            <h3 class="subSectionTitle">Métodos de Entrega Disponíveis</h3>
            <p class="subSectionText">Oferecemos diferentes modalidades de entrega para atender às suas expectativas de tempo e custo, permitindo que você escolha a opção que melhor se adequa ao seu perfil e à sua necessidade no momento da compra. Cada método foi cuidadosamente selecionado para oferecer o melhor equilíbrio entre eficiência e valor.</p>
            <ul class="methodList">
                <li class="methodItem">
                    <h4 class="methodName">Entrega Padrão (Econômica)</h4>
                    <p class="methodDetails">Esta é a nossa opção mais econômica, ideal para quem não tem urgência em receber o pedido e busca o melhor custo-benefício. Utilizamos transportadoras parceiras de confiança e serviços postais que cobrem todo o território, garantindo que mesmo as localidades mais distantes sejam atendidas. O prazo de entrega para esta modalidade é geralmente mais longo, mas o custo é significativamente menor, tornando-a acessível para a maioria dos nossos clientes. Seu pedido será cuidadosamente embalado e despachado em até 2 dias úteis após a confirmação do pagamento. Este período permite que nossa equipe realize a conferência de estoque, separação dos itens, embalagem segura e emissão da documentação fiscal necessária. O tempo de trânsito pode variar de 5 a 15 dias úteis, dependendo da sua localidade, da infraestrutura logística da região e da eficiência dos serviços de entrega. Esta opção é ideal para compras planejadas, grandes volumes ou para quem busca otimizar os custos de envio.</p>
                </li>
                <li class="methodItem">
                    <h4 class="methodName">Entrega Expressa (Prioritária)</h4>
                    <p class="methodDetails">Para aqueles que precisam de seus produtos com maior agilidade, a Entrega Expressa é a escolha perfeita. Trabalhamos com serviços de entrega prioritários que garantem um envio mais rápido e um tratamento diferenciado para seu pedido. Seu pedido terá prioridade máxima no processamento e será despachado em até 1 dia útil após a confirmação do pagamento, minimizando o tempo de espera inicial. O prazo de trânsito para esta modalidade é tipicamente de 2 a 7 dias úteis, variando conforme a distância entre nosso centro de distribuição e o endereço de destino, bem como a disponibilidade do serviço prioritário em sua área. Embora o custo seja mais elevado devido à urgência e à infraestrutura logística envolvida, a rapidez e a conveniência compensam para situações de urgência, presentes de última hora ou produtos de alta necessidade. Esta opção está disponível para a maioria das capitais e grandes centros urbanos, mas recomendamos fortemente que você verifique a disponibilidade exata para seu CEP no momento da compra, inserindo-o no campo de cálculo de frete.</p>
                </li>
                <li class="methodItem">
                    <h4 class="methodName">Retirada Local (Em Pontos Designados)</h4>
                    <p class="methodDetails">Em algumas localidades específicas, oferecemos a opção de retirada gratuita do seu pedido em um de nossos pontos de coleta designados. Esta é uma excelente alternativa para quem reside próximo, trabalha na região ou simplesmente prefere a flexibilidade e a conveniência de retirar o produto pessoalmente, sem custos de frete. Após a confirmação do pagamento, seu pedido entrará em processo de separação e estará disponível para retirada em nosso ponto em até 1 dia útil. Você será notificado por e-mail ou SMS assim que seu pedido estiver pronto para retirada, com o endereço completo do ponto de coleta, os horários de funcionamento e quaisquer instruções adicionais. É imprescindível apresentar um documento de identificação original com foto (RG ou CNH) e o número do pedido no momento da retirada para garantir a segurança e a entrega correta do item. Caso outra pessoa vá retirar, ela deverá apresentar uma autorização por escrito do comprador, juntamente com cópias dos documentos de identificação do comprador e do autorizado. Por favor, verifique a disponibilidade desta opção para sua região durante o processo de checkout, pois ela pode ser limitada a determinadas áreas.</p>
                </li>
            </ul>
        </div>

        <div id="deliveryTimeframes" class="subSection">
            <h3 class="subSectionTitle">Prazos de Entrega Estimados</h3>
            <p class="subSectionText">O prazo total para a entrega do seu pedido é uma combinação cuidadosa do tempo que levamos para processar e despachar sua compra e o tempo que a transportadora leva para levá-la até você. É importante notar que todos os prazos são contados em dias úteis, o que significa que feriados nacionais, estaduais ou municipais, bem como fins de semana, não são incluídos na contagem.</p>
            <ul class="timeframeList">
                <li class="timeframeItem">
                    <h4 class="timeframeTitle">Tempo de Processamento e Despacho Interno</h4>
                    <p class="timeframeDetails">Após a confirmação bem-sucedida do pagamento do seu pedido, dedicamos um período para preparar cuidadosamente seu pacote para o envio. Este processo inclui a verificação do estoque, a separação dos produtos, a embalagem segura para garantir a integridade durante o transporte e a emissão de todas as notas fiscais e documentos de transporte necessários. Para pedidos com Entrega Padrão, este tempo é de até 2 dias úteis. Para a Entrega Expressa e a Retirada Local, priorizamos o processamento, que ocorre em até 1 dia útil. Este período é essencial para garantir que seu produto seja conferido, embalado de forma segura e preparado para o envio com a máxima eficiência, minimizando erros e garantindo a qualidade da entrega.</p>
                </li>
                <li class="timeframeItem">
                    <h4 class="timeframeTitle">Tempo de Trânsito da Transportadora</h4>
                    <p class="timeframeDetails">O tempo de trânsito começa a contar a partir do momento em que seu pedido é coletado pela transportadora em nosso centro de distribuição. Ele varia significativamente conforme o método de entrega escolhido (Padrão ou Expressa) e a sua localização geográfica. As estimativas de tempo de trânsito são fornecidas no momento do checkout, com base no seu CEP de destino. É crucial entender que estas são estimativas fornecidas pelas transportadoras e podem ser influenciadas por diversos fatores externos que fogem ao nosso controle direto, mas sobre os quais nos esforçamos para monitorar e mitigar impactos.</p>
                </li>
                <li class="timeframeItem">
                    <h4 class="timeframeTitle">Fatores que Podem Influenciar o Prazo de Entrega</h4>
                    <p class="timeframeDetails">Embora nos esforcemos para cumprir rigorosamente os prazos informados e trabalhamos com parceiros logísticos de alta confiabilidade, alguns fatores podem, ocasionalmente, impactar o tempo de entrega e causar atrasos inesperados. Isso inclui, mas não se limita a: greves ou paralisações dos Correios ou de transportadoras parceiras, desastres naturais (como enchentes, deslizamentos), condições climáticas extremas que afetam o transporte (chuvas fortes, nevascas), feriados prolongados que impactam a operação logística, problemas alfandegários (em casos específicos de produtos importados, se aplicável), ou atrasos inesperados por parte da transportadora devido a alto volume de entregas. Em tais situações, faremos o possível para manter você informado sobre o status do seu pedido e as novas estimativas de entrega, buscando soluções alternativas sempre que possível.</p>
                </li>
                <li class="timeframeItem">
                    <h4 class="timeframeTitle">Rastreamento Detalhado do Pedido</h4>
                    <p class="timeframeDetails">Assim que seu pedido for despachado de nosso centro de distribuição, você receberá um e-mail com o código de rastreamento exclusivo e as instruções detalhadas para acompanhar a entrega diretamente no site da transportadora ou em nossa plataforma de rastreamento integrada. Recomendamos que você monitore o status regularmente, pois o rastreamento é a melhor forma de estar ciente de qualquer atualização, mudança de status ou eventualidade no percurso do seu pacote. Em caso de dúvidas sobre o rastreamento, ou se o status não for atualizado por um período prolongado, nossa equipe de atendimento está à disposição para auxiliar na verificação e no contato com a transportadora, oferecendo todo o suporte necessário.</p>
                </li>
            </ul>
        </div>

        <div id="shippingCosts" class="subSection">
            <h3 class="subSectionTitle">Custos de Envio</h3>
            <p class="subSectionText">O valor do frete é calculado automaticamente no momento do checkout, com base em diversos fatores para garantir um custo justo, transparente e que reflita a complexidade da logística envolvida. Nosso sistema de cálculo é otimizado para oferecer a melhor tarifa possível para sua localidade e o tipo de produto adquirido.</p>
            <ul class="costFactorsList">
                <li class="costFactorItem">
                    <h4 class="costFactorTitle">Peso e Dimensões do Pacote</h4>
                    <p class="costFactorDetails">O volume (dimensões cúbicas) e o peso físico dos produtos em seu carrinho de compras são os principais determinantes do custo de envio. Transportadoras e serviços postais utilizam uma combinação desses fatores para definir o valor do frete. Produtos maiores ou mais pesados naturalmente exigem mais espaço e recursos de transporte, o que se reflete em um frete mais elevado. Nosso sistema calcula o peso cúbico e o peso real, utilizando o maior valor para o cálculo do frete, conforme as normas das transportadoras.</p>
                </li>
                <li class="costFactorItem">
                    <h4 class="costFactorTitle">Distância do Local de Entrega</h4>
                    <p class="costFactorDetails">O CEP de destino que você informa é utilizado para calcular a distância exata entre nosso centro de distribuição e o endereço de entrega final. Quanto maior a distância, maior será o custo logístico envolvido no transporte, impactando diretamente o valor do frete. Regiões mais remotas ou de difícil acesso podem ter um custo de frete proporcionalmente maior.</p>
                </li>
                <li class="costFactorItem">
                    <h4 class="costFactorTitle">Método de Entrega Escolhido</h4>
                    <p class="costFactorDetails">Como mencionado anteriormente, a escolha entre a Entrega Padrão e a Entrega Expressa influencia diretamente o custo do frete. A Entrega Expressa, por oferecer maior agilidade e prioridade no manuseio e transporte, terá um custo superior à Entrega Padrão. O sistema apresentará claramente os custos de cada opção para que você possa fazer a melhor escolha.</p>
                </li>
                <li class="costFactorItem">
                    <h4 class="costFactorTitle">Promoções de Frete Grátis e Descontos</h4>
                    <p class="costFactorDetails">Periodicamente, a Granja Frangos da Fazenda LTDA pode oferecer promoções especiais de frete grátis para compras acima de um determinado valor, para produtos específicos ou para regiões geográficas selecionadas. Fique atento aos nossos comunicados em nosso site, redes sociais e e-mails promocionais para aproveitar essas oportunidades e economizar no frete. Quando aplicável, o frete grátis ou o desconto no frete será automaticamente calculado e exibido no seu carrinho de compras antes da finalização do pedido, sem a necessidade de cupons ou códigos.</p>
                </li>
            </ul>
            <p class="finalCostNote">O valor exato e final do frete para o seu pedido será exibido de forma clara e detalhada no seu carrinho de compras antes da finalização do pedido, permitindo que você revise todos os custos envolvidos (produtos + frete) antes de confirmar a compra. Não haverá surpresas no valor final.</p>
        </div>

        <div id="deliveryRegions" class="subSection">
            <h3 class="subSectionTitle">Regiões de Entrega Abrangidas</h3>
            <p class="subSectionText">Temos o prazer de informar que a Granja Frangos da Fazenda LTDA realiza entregas em todo o território nacional, cobrindo uma vasta extensão geográfica para que nossos produtos cheguem até você, onde quer que esteja. No entanto, é importante considerar que a disponibilidade de certos métodos de entrega (como a Entrega Expressa) e os prazos de entrega podem variar significativamente dependendo da sua localização específica. Áreas rurais, regiões de difícil acesso, localidades com restrições de entrega por parte das transportadoras ou aquelas que exigem logística especial podem ter prazos de entrega estendidos ou, em alguns casos, requerer a retirada do pacote em uma agência dos Correios ou ponto de coleta da transportadora mais próximo. Para evitar qualquer inconveniente, recomendamos sempre verificar a disponibilidade dos serviços e os prazos estimados para o seu CEP diretamente no campo de cálculo de frete em nosso site, antes de finalizar sua compra. Nosso sistema é projetado para fornecer a informação mais precisa possível para sua localidade.</p>
        </div>

        <div id="deliveryProcedures" class="subSection">
            <h3 class="subSectionTitle">Procedimentos e Condições de Entrega</h3>
            <p class="subSectionText">Para garantir que sua entrega ocorra de forma tranquila e segura, pedimos sua atenção aos seguintes procedimentos e condições:</p>
            <ul class="procedureList">
                <li class="procedureItem">
                    <h4 class="procedureTitle">Recebimento do Pedido e Tentativas de Entrega</h4>
                    <p class="procedureDetails">É fundamental que haja alguém no endereço de entrega para receber o pacote no momento em que a transportadora chegar. A maioria das transportadoras parceiras e os Correios realizam um número limitado de tentativas de entrega, geralmente entre 2 e 3 tentativas, em dias úteis consecutivos. Após a terceira tentativa de entrega sem sucesso (por ausência do recebedor, endereço incorreto ou inacessível, ou recusa de recebimento), o pacote poderá ser devolvido ao nosso centro de distribuição. Nestes casos, custos adicionais de reenvio poderão ser aplicados e serão de responsabilidade do cliente. Para evitar transtornos, certifique-se de que haverá alguém disponível para receber a encomenda ou forneça um endereço onde haja sempre alguém para recebê-la, como um endereço comercial.</p>
                </li>
                <li class="procedureItem">
                    <h4 class="procedureTitle">Assinatura e Comprovação de Recebimento</h4>
                    <p class="procedureDetails">Ao receber o pedido, o recebedor (que pode ser o próprio comprador ou uma pessoa autorizada presente no local da entrega, como um porteiro, familiar ou colega de trabalho) deverá assinar o comprovante de entrega fornecido pela transportadora. É importante que o nome completo e o documento de identificação do recebedor sejam legíveis no comprovante. Este procedimento é uma medida de segurança essencial que garante a comprovação legal da entrega do produto e protege tanto você quanto a Granja Frangos da Fazenda LTDA contra extravios e fraudes. Não será possível deixar o pedido sem a devida assinatura e identificação do recebedor.</p>
                </li>
                <li class="procedureItem">
                    <h4 class="procedureTitle">Inspeção da Embalagem e Conteúdo no Ato da Entrega</h4>
                    <p class="procedureDetails">Recomendamos fortemente que você inspecione a embalagem externa e, se possível, o conteúdo do pedido no momento da entrega, ainda na presença do entregador. Verifique se a embalagem está violada, amassada, rasgada, molhada, aberta ou se há quaisquer outros sinais visíveis de danos ou adulteração. Caso identifique qualquer irregularidade grave na embalagem ou suspeite de avarias no produto antes mesmo de abrir, recuse o recebimento do pacote e anote o motivo da recusa no verso do comprovante de entrega. Em seguida, entre em contato imediatamente com nosso Serviço de Atendimento ao Cliente para que possamos tomar as devidas providências. Se o produto for recebido e, posteriormente, forem identificadas avarias não aparentes na embalagem no momento da entrega, você terá um prazo específico para nos notificar, conforme detalhado em nossa política de trocas e devoluções.</p>
                </li>
                <li class="procedureItem">
                    <h4 class="procedureTitle">Endereço Incorreto ou Incompleto Fornecido</h4>
                    <p class="procedureDetails">É de total responsabilidade do cliente fornecer um endereço de entrega completo, correto e atualizado no momento da compra. Isso inclui o nome da rua, número, complemento (apartamento, bloco, casa, etc.), bairro, cidade, estado e o CEP correto. Em caso de endereço incorreto, incompleto, inexistente ou com informações insuficientes que resultem na impossibilidade de a transportadora realizar a entrega ou na devolução do pedido ao nosso centro de distribuição, o custo de reenvio do pedido será de responsabilidade exclusiva do cliente. Pedimos que revise cuidadosamente todos os dados de entrega antes de finalizar sua compra para evitar atrasos e custos adicionais.</p>
                </li>
            </ul>
        </div>
    </div>

    <div id="paymentInformation" class="contentBlock">
        <h2 class="blockTitle">Informações de Pagamento Seguras e Flexíveis</h2>
        <p class="blockDescription">Oferecemos uma variedade de métodos de pagamento para sua conveniência, garantindo que suas transações sejam seguras e protegidas por tecnologia de ponta. Sua segurança financeira é uma de nossas maiores prioridades, e para isso, trabalhamos com os mais confiáveis parceiros de processamento de pagamentos.</p>

        <div id="acceptedPayments" class="subSection">
            <h3 class="subSectionTitle">Métodos de Pagamento Aceitos</h3>
            <p class="subSectionText">Para tornar sua experiência de compra ainda mais fácil e acessível, a Granja Frangos da Fazenda LTDA disponibiliza diversas opções de pagamento, projetadas para atender às suas preferências e necessidades financeiras:</p>
            <ul class="paymentMethodList">
                <li class="paymentMethodItem">
                    <h4 class="paymentMethodName">Cartão de Crédito</h4>
                    <p class="paymentMethodDetails">Aceitamos as principais bandeiras de cartão de crédito amplamente utilizadas, incluindo Visa, MasterCard, American Express, Elo, Hipercard, entre outras. Você tem a flexibilidade de parcelar suas compras em até X vezes sem juros (ou com juros, conforme política vigente e valor mínimo da compra, o que será claramente indicado no checkout). O processamento do pagamento por cartão de crédito é geralmente instantâneo, o que agiliza significativamente o despacho do seu pedido, pois a confirmação é imediata. Todas as transações são realizadas em um ambiente de alta segurança, com criptografia de ponta a ponta (SSL/TLS), garantindo a proteção e a confidencialidade dos seus dados financeiros. É importante ressaltar que a Granja Frangos da Fazenda LTDA não armazena informações sensíveis do seu cartão de crédito (como o número completo, código de segurança ou data de validade) em seus servidores; todo o processamento é feito diretamente por gateways de pagamento certificados e em total conformidade com as rigorosas normas de segurança PCI DSS (Payment Card Industry Data Security Standard).</p>
                </li>
                <li class="paymentMethodItem">
                    <h4 class="paymentMethodName">Cartão de Débito</h4>
                    <p class="paymentMethodDetails">Também aceitamos pagamentos via cartão de débito, oferecendo uma opção prática e direta para quem prefere pagar à vista e ter o valor debitado imediatamente de sua conta bancária. As bandeiras aceitas incluem Visa Débito e MasterCard Débito, entre outras. O pagamento é processado em tempo real, e a confirmação é geralmente imediata, o que permite o rápido processamento do seu pedido, similar ao cartão de crédito. Assim como nos pagamentos com crédito, a segurança dos seus dados é garantida por meio de tecnologias de criptografia avançadas e a utilização de processadores de pagamento seguros e certificados, que não permitem o armazenamento de suas informações bancárias sensíveis por parte da loja.</p>
                </li>
                <li class="paymentMethodItem">
                    <h4 class="paymentMethodName">Boleto Bancário</h4>
                    <p class="paymentMethodDetails">Para quem prefere pagar sem usar cartão ou deseja uma opção para pagamento em dinheiro, o boleto bancário é uma excelente alternativa. Ao selecionar esta modalidade no checkout, um boleto será gerado automaticamente com o valor total da sua compra. Você poderá pagá-lo em qualquer banco, casa lotérica, correspondente bancário ou convenientemente via internet banking ou aplicativo do seu banco. O prazo de vencimento do boleto é de 3 dias úteis a partir da data de emissão. A confirmação do pagamento do boleto pode levar de 1 a 3 dias úteis após o pagamento, dependendo da instituição financeira e do horário em que o pagamento foi efetuado. É crucial entender que o pedido só será despachado após a confirmação do pagamento do boleto em nosso sistema. É importante efetuar o pagamento dentro do prazo de vencimento para evitar o cancelamento automático do pedido e a necessidade de realizar uma nova compra.</p>
                </li>
                <li class="paymentMethodItem">
                    <h4 class="paymentMethodName">Pix (Pagamento Instantâneo)</h4>
                    <p class="paymentMethodDetails">O Pix é o método de pagamento instantâneo mais moderno, eficiente e popular, oferecendo uma experiência de compra ágil e segura. Ao escolher Pix como forma de pagamento, você receberá um QR Code ou um código "copia e cola" exclusivo para realizar o pagamento diretamente do seu aplicativo bancário. A grande vantagem do Pix é a confirmação imediata do pagamento, que ocorre 24 horas por dia, 7 dias por semana, incluindo feriados. Isso significa que seu pedido pode ser processado e despachado muito mais rapidamente do que com outras formas de pagamento, como o boleto. O Pix é seguro, prático e não exige o compartilhamento de dados bancários sensíveis com a loja, pois a transação ocorre diretamente entre as instituições financeiras envolvidas.</p>
                </li>
                <li class="paymentMethodItem">
                    <h4 class="paymentMethodName">Transferência Bancária Direta (TED/DOC)</h4>
                    <p class="paymentMethodDetails">Para sua conveniência e para quem prefere a segurança de uma transação bancária direta, também aceitamos transferências bancárias via TED (Transferência Eletrônica Disponível) ou DOC (Documento de Ordem de Crédito). Ao selecionar esta opção, os dados da nossa conta bancária (banco, agência, conta, CNPJ) serão fornecidos na tela de confirmação do pedido e também enviados para o seu e-mail. Você poderá realizar a transferência através do seu internet banking ou diretamente em uma agência bancária. É crucial que o comprovante da transferência seja enviado para nosso e-mail de contato (indicado na confirmação do pedido) para agilizar a identificação e a conciliação do pagamento. A confirmação da transferência pode levar de 1 a 2 dias úteis, dependendo do banco de origem, do banco de destino e do horário da transação. O pedido será processado e despachado somente após a confirmação do crédito em nossa conta, o que pode atrasar um pouco o envio em comparação com métodos de pagamento instantâneos.</p>
                </li>
            </ul>
        </div>

        <div id="paymentSecurity" class="subSection">
            <h3 class="subSectionTitle">Segurança e Proteção dos Seus Dados de Pagamento</h3>
            <p class="subSectionText">A segurança das suas informações financeiras e pessoais é nossa prioridade máxima na Granja Frangos da Fazenda LTDA. Implementamos e mantemos rigorosas medidas de segurança para proteger seus dados em todas as etapas do processo de pagamento, garantindo que suas transações sejam realizadas em um ambiente confiável e protegido contra acessos não autorizados.</p>
            <ul class="securityMeasuresList">
                <li class="securityMeasureItem">
                    <h4 class="securityMeasureTitle">Criptografia SSL/TLS Avançada</h4>
                    <p class="securityMeasureDetails">Todas as transações financeiras realizadas em nosso site, bem como todo o tráfego de dados entre seu navegador e nossos servidores, são protegidos por criptografia SSL/TLS (Secure Socket Layer/Transport Layer Security) de última geração. Isso significa que todas as informações que você insere, desde seus dados pessoais até os detalhes de pagamento, são codificadas e transformadas em um formato ilegível para terceiros não autorizados. Você pode verificar a presença do cadeado de segurança na barra de endereço do seu navegador e o prefixo "https://" em nossa URL, indicando uma conexão segura e protegida, essencial para a confidencialidade de suas informações.</p>
                </li>
                <li class="securityMeasureItem">
                    <h4 class="securityMeasureTitle">Conformidade com PCI DSS (Payment Card Industry Data Security Standard)</h4>
                    <p class="securityMeasureDetails">Trabalhamos exclusivamente com gateways de pagamento e processadores de cartão de crédito que são certificados e em total conformidade com o Padrão de Segurança de Dados da Indústria de Cartões de Pagamento (PCI DSS). Este é um conjunto global de requisitos de segurança que as empresas devem seguir para garantir o manuseio, processamento e armazenamento seguros de informações de cartão de crédito. Isso significa que seus dados de cartão de crédito são processados em um ambiente altamente seguro e auditado regularmente. A Granja Frangos da Fazenda LTDA não armazena os dados completos do seu cartão de crédito em seus próprios servidores; essas informações sensíveis são tokenizadas e tratadas diretamente pelos processadores de pagamento certificados, minimizando drasticamente os riscos de vazamento ou uso indevido.</p>
                </li>
                <li class="securityMeasureItem">
                    <h4 class="securityMeasureTitle">Monitoramento Contínuo e Sistemas de Prevenção de Fraudes</h4>
                    <p class="securityMeasureDetails">Nossas plataformas de pagamento e sistemas internos utilizam tecnologias avançadas de detecção e prevenção de fraudes, que monitoram as transações em tempo real para identificar e bloquear atividades suspeitas ou padrões incomuns. Isso protege tanto você, nosso cliente, quanto a nossa empresa contra tentativas de fraude e uso indevido de informações. Em alguns casos, para a sua própria segurança e para a validação da compra, poderemos solicitar informações adicionais ou realizar uma verificação de dados mais aprofundada antes de aprovar um pagamento, especialmente em transações de alto valor ou com características atípicas. Este é um procedimento padrão para garantir a legitimidade da compra e a proteção de todos os envolvidos.</p>
                </li>
            </ul>
        </div>
    </div>

    <div id="importantNotes" class="contentBlock">
        <h2 class="blockTitle">Observações Importantes e Políticas Adicionais</h2>
        <p class="blockDescription">Para garantir uma experiência de compra ainda mais completa, transparente e segura, considere as seguintes informações e políticas adicionais que regem nossas operações e o tratamento de seus dados.</p>

        <div id="orderConfirmation" class="subSection">
            <h3 class="subSectionTitle">Confirmação do Pedido e Comunicações</h3>
            <p class="subSectionText">Após a finalização da sua compra em nosso site e a aprovação do pagamento pela instituição financeira, você receberá um e-mail de confirmação do pedido em seu endereço eletrônico cadastrado. Este e-mail é de suma importância, pois contém todos os detalhes da sua compra, incluindo os itens adquiridos, o valor total da transação, o endereço de entrega fornecido, o método de envio escolhido e, em breve, o código de rastreamento. Este e-mail serve como sua prova de compra e deve ser guardado para referência futura. Caso não receba este e-mail em até algumas horas após a finalização do pedido, pedimos que verifique sua caixa de spam ou lixo eletrônico, pois às vezes nossos e-mails podem ser direcionados para lá. Se ainda assim não o encontrar, por favor, entre em contato imediatamente com nosso Serviço de Atendimento ao Cliente para que possamos verificar o status do seu pedido e reenviar a confirmação.</p>
        </div>

        <div id="changesCancellations" class="subSection">
            <h3 class="subSectionTitle">Alterações e Cancelamentos Após a Confirmação da Compra</h3>
            <p class="subSectionText">Uma vez que um pedido é finalizado em nosso site e o pagamento é confirmado, nosso sistema o envia para processamento e despacho com a maior agilidade possível, visando reduzir o tempo de espera para o recebimento do seu produto. Devido à rapidez e automação de nosso processo logístico, alterações no endereço de entrega, no método de envio ou o cancelamento do pedido podem não ser possíveis após a confirmação do pagamento. Se você precisar de alguma alteração urgente ou desejar cancelar seu pedido, pedimos que entre em contato com nosso Serviço de Atendimento ao Cliente imediatamente após a conclusão da compra. Faremos o possível para atender à sua solicitação, mas não podemos garantir a alteração ou o cancelamento se o pedido já estiver em fase avançada de processamento, já tiver sido embalado ou, especialmente, se já tiver sido despachado para a transportadora. Nesses casos, as condições de nossa política de trocas e devoluções serão aplicáveis.</p>
        </div>

        <div id="dataPrivacyNotice" class="subSection">
            <h3 class="subSectionTitle">Privacidade e Proteção de Dados Pessoais (Lei Geral de Proteção de Dados - LGPD)</h3>
            <p class="subSectionText">A sua privacidade e a segurança dos seus dados pessoais são de extrema importância e um compromisso inabalável para a Granja Frangos da Fazenda LTDA. Ao realizar uma compra em nosso site e utilizar nossos serviços, você nos fornece dados pessoais essenciais para que possamos processar e entregar seu pedido, bem como para gerenciar o pagamento de forma eficiente e segura. Todo este tratamento de dados é realizado em estrita conformidade com a Lei Geral de Proteção de Dados Pessoais (Lei nº 13.709/2018), a LGPD, que estabelece as regras para a coleta, uso, tratamento e armazenamento de dados pessoais.</p>
            <ul class="privacyDetailsList">
                <li class="privacyDetailItem">
                    <h4 class="privacyDetailTitle">Dados Coletados e Sua Finalidade Específica</h4>
                    <p class="privacyDetailDescription">Para fins de entrega e cumprimento do contrato de compra e venda, coletamos seu nome completo, CPF (Cadastro de Pessoas Físicas, necessário para a emissão da nota fiscal eletrônica e conformidade com a legislação tributária), endereço completo (incluindo CEP, nome da rua, número, complemento como apartamento ou bloco, bairro e cidade/estado), telefone de contato e e-mail. Estes dados são estritamente necessários para a execução do contrato, permitindo que a transportadora localize você e realize a entrega, que possamos emitir a nota fiscal do produto e enviar comunicações importantes sobre o status do seu pedido (confirmação, rastreamento, etc.). Para fins de pagamento, coletamos informações relacionadas ao método de pagamento escolhido (por exemplo, dados do cartão de crédito, que são tokenizados e processados por terceiros seguros; ou dados para geração de boleto/Pix). Não coletamos dados desnecessários, excessivos ou que não tenham uma finalidade legítima e explícita para a prestação dos nossos serviços.</p>
                </li>
                <li class="privacyDetailItem">
                    <h4 class="privacyDetailTitle">Compartilhamento de Dados com Terceiros Essenciais</h4>
                    <p class="privacyDetailDescription">Seus dados pessoais são compartilhados apenas com terceiros que são estritamente necessários para a prestação dos serviços que você contratou ao realizar a compra e para o funcionamento legítimo de nosso negócio. Isso inclui, mas não se limita a: transportadoras e serviços de entrega (para que possam realizar a entrega física do seu pedido), gateways de pagamento e instituições financeiras (para processar as transações financeiras de forma segura e em conformidade com as normas do setor), e, em alguns casos, plataformas de antifraude (para proteger você e a Granja Frangos da Fazenda LTDA contra atividades fraudulentas). Todos os nossos parceiros são selecionados com base em sua reputação, robustez de segurança e comprovada conformidade com as leis de proteção de dados, incluindo a LGPD. Além disso, eles são contratualmente obrigados a proteger suas informações e utilizá-las apenas para os fins específicos da prestação de serviços a nós, não podendo utilizá-las para outros fins ou compartilhá-las indevidamente.</p>
                </li>
                <li class="privacyDetailItem">
                    <h4 class="privacyDetailTitle">Medidas de Segurança e Proteção dos Dados</h4>
                    <p class="privacyDetailDescription">A Granja Frangos da Fazenda LTDA emprega medidas técnicas e organizacionais robustas e atualizadas para proteger seus dados pessoais contra acesso não autorizado, alteração, divulgação, destruição ou qualquer forma de tratamento inadequado ou ilícito. Isso inclui, mas não se limita a: criptografia de dados (conforme detalhado na seção de segurança de pagamento), firewalls avançados, controles de acesso rigorosos baseados em necessidade (apenas funcionários autorizados têm acesso aos dados, e somente quando necessário para suas funções), sistemas de monitoramento de segurança e treinamento regular de pessoal sobre as melhores práticas de proteção de dados e privacidade. As informações financeiras sensíveis (como números completos de cartão de crédito) são processadas diretamente por parceiros certificados PCI DSS, sem que a Granja Frangos da Fazenda LTDA as armazene em seus próprios servidores, reforçando a segurança da sua transação.</p>
                </li>
                <li class="privacyDetailItem">
                    <h4 class="privacyDetailTitle">Seus Direitos como Titular dos Dados (LGPD)</h4>
                    <p class="privacyDetailDescription">De acordo com a Lei Geral de Proteção de Dados Pessoais (LGPD), você, como titular dos dados, possui uma série de direitos sobre suas informações pessoais. Você pode, a qualquer momento, solicitar acesso aos seus dados que mantemos, correção de informações incorretas ou desatualizadas, anonimização, bloqueio ou eliminação de dados que sejam desnecessários, excessivos ou que tenham sido tratados em desconformidade com a LGPD. Além disso, você tem o direito à portabilidade dos seus dados para outro fornecedor de serviço ou produto, e o direito de revogar o consentimento (quando aplicável) para o tratamento de seus dados. Para exercer qualquer um desses direitos ou para obter mais informações detalhadas sobre como tratamos seus dados pessoais e nossa política de privacidade completa, por favor, entre em contato conosco através dos canais de atendimento indicados em nosso site. Estamos à disposição para atendê-lo e garantir que seus direitos sejam plenamente respeitados.</p>
                </li>
            </ul>
            <p class="privacyNote">Data da última atualização desta seção: 2025-07-18.</p>
        </div>

        <div id="customerSupport" class="subSection">
            <h3 class="subSectionTitle">Suporte ao Cliente e Canais de Atendimento</h3>
            <p class="subSectionText">Nossa equipe de atendimento está sempre pronta para ajudar e garantir que todas as suas dúvidas sejam esclarecidas e suas necessidades atendidas. Acreditamos que um excelente suporte ao cliente é fundamental para uma experiência de compra satisfatória. Se você tiver qualquer dúvida sobre nossos métodos de entrega, opções de pagamento, o status do seu pedido, rastreamento, ou qualquer outra questão relacionada à sua compra ou aos nossos serviços, não hesite em nos contatar. Estamos disponíveis através do nosso formulário de contato dedicado em nosso site, por e-mail (endereço a ser fornecido em local apropriado no site) ou por telefone durante nosso horário de funcionamento (horário a ser especificado no site). Sua satisfação é nossa prioridade máxima, e faremos o possível para fornecer uma resposta rápida e eficaz para todas as suas solicitações.</p>
        </div>
    </div>
</div>
</div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-dark-green text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <a href="./" class="navbar-brand align-items-center mb-3">
                        <img src="static/static/logo.svg" alt="Granja Frangos da Fazenda LTDA Logo" class="me-2" style="height: 40px;">
                        <span class="fw-bold text-white h5 mb-0">Granja Frangos da Fazenda</span>
                    </a>
                    <p class="small text-light-beige">Qualidade e frescor direto da nossa fazenda para a sua mesa. Produtos naturais, sem antibióticos, com o carinho que sua família merece.</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h5 class="text-ochre mb-3">Navegação</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="index.php#sobre" class="text-decoration-none text-light-beige">Sobre Nós</a></li>
                        <li class="mb-2"><a href="index.php#produtos" class="text-decoration-none text-light-beige">Produtos</a></li>
                        <li class="mb-2"><a href="index.php#faq" class="text-decoration-none text-light-beige">FAQ</a></li>
                        <li class="mb-2"><a href="index.php#contato" class="text-decoration-none text-light-beige">Contato</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="text-ochre mb-3">Políticas e Termos</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="privacy-info.php" class="text-decoration-none text-light-beige">Política de Privacidade</a></li>
                        <li class="mb-2"><a href="user-agreement.php" class="text-decoration-none text-light-beige">Termos de Uso</a></li>
                        <li class="mb-2"><a href="legal-disclaimer.php" class="text-decoration-none text-light-beige">Isenção de Responsabilidade</a></li>
                        <li class="mb-2"><a href="cancel.php" class="text-decoration-none text-light-beige">Política de Devolução</a></li>
                        <li class="mb-2"><a href="shipping-info.php" class="text-decoration-none text-light-beige">Política de Entrega</a></li>
                        <li class="mb-2"><a href="cookies.php" class="text-decoration-none text-light-beige">Política de Cookies</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="text-ochre mb-3">Contato</h5>
                    <ul class="list-unstyled small text-light-beige">
                        <li class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i> Endereço: Avenida Olavo Bilac, 191, Loteamento Parque Agroindustrial, Gurupi – TO, CEP 77.402‑970 – Brasil</li>
                        <li class="mb-2"><i class="bi bi-telephone-fill me-2"></i> <a href="tel:5562999247268" class="text-decoration-none text-light-beige">5562999247268</a></li>
                        <li class="mb-2"><i class="bi bi-envelope-fill me-2"></i> <a href="mailto:granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com" class="text-decoration-none text-light-beige">granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-light-beige opacity-25 mt-4 mb-3">
            <div class="text-center small text-light-beige">
                &copy; 2025 Granja Frangos da Fazenda LTDA. Todos os direitos reservados. CNPJ: Granja Frangos da Fazenda LTDA – CNPJ: 57.428.596/0001‑42
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JavaScript -->
    <script src="static/index.js"></script>
</body>
</html>