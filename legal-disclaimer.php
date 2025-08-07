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
<div class="disclaimer" id="disclaimer">
    <p>Data de atualização: <span class="date">2025-06-19</span></p>
    <p>Bem-vindo ao Granja Frangos da Fazenda LTDA. Ao utilizar nosso site e realizar compras, você aceita os termos descritos neste aviso de responsabilidade. O uso de nosso site implica concordância com as práticas de privacidade e de proteção de dados aqui descritas.</p>

    <h2 class="section-block-title">1. Uso de Informações Pessoais</h2>
    <p>Coletamos informações pessoais para melhorar sua experiência de usuário. Comprometemo-nos a proteger sua privacidade e a não compartilhar, vender ou alugar suas informações pessoais a terceiros sem seu consentimento, exceto quando exigido por lei.</p>
    <p>As informações coletadas são usadas para processar pedidos, melhorar nossos serviços e personalizar seu uso do site.</p>

    <h2 class="section-container-title">2. Cookies e Tecnologias Semelhantes</h2>
    <p>Nosso site utiliza cookies para fornecer uma experiência de navegação mais eficiente. Os cookies ajudam a lembrar suas preferências e a personalizar o conteúdo apresentado para você.</p>

    <p class="cookie-policy-link">Para mais informações sobre o uso de cookies, consulte nossa <a href="cookies.php">política de cookies</a>.</p>

    <h2 class="section-wrap-title">3. Responsabilidade Limitada</h2>
    <p>O Granja Frangos da Fazenda LTDA não se responsabiliza por quaisquer danos diretos, indiretos, incidentais ou consequenciais oriundos do uso deste site ou de qualquer conteúdo neste contido. Fazemos o nosso melhor para garantir que todas as informações fornecidas sejam precisas, mas não oferecemos garantias quanto à exatidão ou integridade dos materiais.</p>

    <h2 class="section-wrap-title">4. Alterações de Política</h2>
    <p>Reservamo-nos o direito de modificar esta política a qualquer momento. Quaisquer alterações serão notificadas através de nosso site e é de responsabilidade do usuário consultar estas políticas regularmente.</p>

    <h2 class="section-box-title">5. Publicidade e Regras de Anúncio</h2>
    <p>Os anúncios exibidos no Granja Frangos da Fazenda LTDA estão em conformidade com as diretrizes atuais estabelecidas pelo Google Ads. Valorizamos a transparência e a confiança, e garantimos que todos os anúncios são revisados e aprovados em conformidade com as políticas da plataforma.</p>

    <p>Ao continuar a utilizar nosso site, você concorda com os termos acima e aceita nossa política de privacidade e de cookies.</p>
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