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
<div class="privacy-policy" id="privacy-policy">
  <h2 class="section-box-title">Política de Privacidade</h2>
  <p>A proteção dos dados pessoais dos nossos clientes é de extrema importância para a Granja Frangos da Fazenda LTDA. Esta política de privacidade, em conformidade com a Lei Geral de Proteção de Dados (LGPD) do Brasil, descreve como coletamos, usamos e protegemos as informações que você nos fornece ao utilizar nossos serviços.</p>
  
  <div class="data-collection" id="data-collection">
    <h3>1. Coleta de Dados</h3>
    <p>Os dados pessoais coletados podem incluir, mas não se limitam a: nome, endereço, endereço de e-mail, número de telefone e informações de pagamento. A coleta dessas informações tem como objetivo principal proporcionar um melhor serviço e experiência de compra aos nossos clientes.</p>
  </div>

  <div class="use-of-data" id="use-of-data">
    <h3>2. Uso de Dados</h3>
    <p>Os dados coletados são utilizados para:</p>
    <ul>
      <li>Processamento de pedidos e pagamentos;</li>
      <li>Melhorar nossos serviços e personalizar sua experiência de compra;</li>
      <li>Enviar notificações sobre seu pedido e promoções especiais;</li>
      <li>Atendimento ao cliente.</li>
    </ul>
  </div>

  <div class="data-protection" id="data-protection">
    <h3>3. Proteção de Dados</h3>
    <p>Implementamos medidas de segurança técnicas e organizacionais adequadas para proteger seus dados pessoais contra acesso não autorizado, alteração, divulgação ou destruição.</p>
  </div>
  
  <div class="cookies" id="cookies">
    <h3>4. Uso de Cookies</h3>
    <p>Utilizamos cookies para otimizar sua experiência em nosso site e para finalidades de marketing, conforme permitido pela legislação vigente. Você pode gerenciar suas preferências de cookies através de configurações do seu navegador.</p>
  </div>
  
  <div class="data-sharing" id="data-sharing">
    <h3>5. Compartilhamento de Dados</h3>
    <p>Não vendemos, trocamos ou divulgamos seus dados pessoais a terceiros, salvo quando necessário para completar uma transação, cumprir uma obrigação legal ou proteger nossos direitos.</p>
  </div>

  <div class="user-rights" id="user-rights">
    <h3>6. Direitos dos Usuários</h3>
    <p>Conforme garantido pela LGPD, você tem o direito de acessar, corrigir, excluir ou restringir o uso de seus dados pessoais. Para exercer esses direitos, entre em contato através do e-mail granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com.</p>
  </div>

  <div class="changes-policy" id="changes-policy">
    <h3>7. Alterações nesta Política</h3>
    <p>Reservamo-nos o direito de atualizar esta política de privacidade periodicamente. A data da última atualização será sempre indicada no início do documento: 2025-07-02.</p>
  </div>
  
  <div class="terms-service" id="terms-service">
    <h2 class="section-box-title">Condições de Entrega e Pagamento</h2>
    
    <div class="delivery" id="delivery">
      <h3>1. Entrega</h3>
      <p>Oferecemos opções de entrega para todo o Brasil. O tempo estimado de entrega e o custo serão apresentados no carrinho de compras antes da finalização do pedido. Se houver qualquer atraso, entraremos em contato através do número 5562999247268.</p>
    </div>

    <div class="payment" id="payment">
      <h3>2. Pagamento</h3>
      <p>Os métodos de pagamento aceitos incluem cartão de crédito, boleto bancário e PIX. Todas as transações são realizadas com segurança e criptografia para proteger suas informações de pagamento.</p>
    </div>
  </div>

  <div class="return-policy" id="return-policy">
    <h2 class="section-box-title">Política de Devolução</h2>
    <div class="return-conditions" id="return-conditions">
      <h3>1. Condições de Devolução</h3>
      <p>Se você não estiver satisfeito com sua compra, pode solicitar a devolução no prazo de 30 dias a partir da data de recebimento. O produto deve estar em sua embalagem original e não ter sido utilizado.</p>
    </div>
    
    <div class="return-process" id="return-process">
      <h3>2. Processo de Devolução</h3>
      <p>Para iniciar uma devolução, entre em contato conosco em granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com descrevendo o motivo da devolução. Nossa equipe fornecerá as instruções necessárias para o envio do produto de volta.</p>
    </div>

    <div class="refunds" id="refunds">
      <h3>3. Reembolsos</h3>
      <p>Após o recebimento e inspeção do produto devolvido, processaremos o reembolso conforme o método de pagamento original em até 10 dias úteis. Para mais informações sobre devoluções, contate granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com.</p>
    </div>
  </div>

  <div class="contact-info" id="contact-info">
    <h2 class="section-box-title">Informações de Contato</h2>
    <p>Para qualquer dúvida ou solicitação, entre em contato conosco:</p>
    <ul>
      <li>E-mail: granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com</li>
      <li>Telefone: 5562999247268</li>
      <li>Endereço: Endereço: Avenida Olavo Bilac, 191, Loteamento Parque Agroindustrial, Gurupi – TO, CEP 77.402‑970 – Brasil</li>
    </ul>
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