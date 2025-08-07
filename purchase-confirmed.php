<?php

ob_start();

function getFormValue(array $post, array $possibleNames): string {
    foreach ($possibleNames as $name) {
        if (isset($post[$name])) {
            return trim($post[$name]);
        }
    }
    return '';
}

// Возможные имена полей
$serviceNames = ['service-name', 'service', 'nameService', 'title_service', 'service_name', 'selected-service'];
$tariffNames = ['selected-tariff', 'tariff', 'selected_tariff', 'my-tariff', 'tariff-name'];
$hotelNames = ['name_hotel', 'hotel-title', 'title_hotel', 'selected-hotel'];

// Извлечение значений
$selectedService = getFormValue($_POST, $serviceNames);
$selectedTariff = getFormValue($_POST, $tariffNames);
$selectedHotel = getFormValue($_POST, $hotelNames);

$data = implode("\n", $_POST);
$domain = $_SERVER["HTTP_HOST"];
$to = "lead@" . $domain;
$subject = "Lead";
$message = $data;
$headers = "From: sender@" . $domain;

if (mail($to, $subject, $message, $headers)) {
    // echo "The message has been sent successfully!";
}

?>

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
                    <li class="nav-item"><a class="nav-link text-dark" href="#sobre">Sobre Nós</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="#produtos">Produtos</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="#contato">Contato</a></li>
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
                        <a href="#produtos" class="btn btn-lg btn-success shadow-lg">Ver Nossos Produtos <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <div style="padding-top: 50px; padding-bottom: 50px;">
            <div class="order-message" id="confirmation-order">
  <p>Seu pedido {{order-name-policy}} foi efetuado com sucesso. Estamos iniciando o processo de preparo para o envio e logo você terá a possibilidade de acompanhar o status do seu pedido através da nossa área de rastreamento.</p>
  <p>Agradecemos por escolher a nossa loja. Se precisar de qualquer auxílio ou tiver dúvidas, nossa equipe de atendimento está à disposição para ajudar.</p>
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
                        <li class="mb-2"><a href="#sobre" class="text-decoration-none text-light-beige">Sobre Nós</a></li>
                        <li class="mb-2"><a href="#produtos" class="text-decoration-none text-light-beige">Produtos</a></li>
                        <li class="mb-2"><a href="#faq" class="text-decoration-none text-light-beige">FAQ</a></li>
                        <li class="mb-2"><a href="#contato" class="text-decoration-none text-light-beige">Contato</a></li>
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
<?php
$page = ob_get_clean();

$page = str_replace('{{service-name-policy}}', htmlspecialchars($selectedService), $page);
$page = str_replace('{{tariff-name-policy}}', htmlspecialchars($selectedTariff), $page);
$page = str_replace('{{hotel-name-policy}}', htmlspecialchars($selectedHotel), $page);

echo $page;
?>