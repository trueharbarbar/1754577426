<?php
// Query params are: external_id={clickId}&ad_campaign_id={campaignId}&source={networkSource}&sub1={sn_sub1}&sub2={sn_sub2}&sub3={sn_sub3}&sub4={sn_sub4}&sub5={sn_sub5}&sub6={sn_sub6}&campaign_name={campaignName}&app_num={appNum}&app_bundle={appBundle}&adset_id={adsetId}&adset_name={adsetName}&ad_id={adId}&ad_name={adName}&network_channel={networkChannel}&is_organic={isOrganic}&gaid={gaid}&isBackUrl={isBackUrl}&fbp={fbp}&ttp={ttp}&bgp={bgp}&os_name={osName}&os_ver={osVer}&language={language}&country={country}

// Получаем токен из URL (?token=...) или используем дефолтный
$token = isset($_GET['token']) && !empty($_GET['token']) 
    ? $_GET['token'] 
    : 'N9mkTTv2t9Rbkcpf';

require_once dirname(__FILE__) . '/kclient.php';

$client = new KClient('https://trackerlab.org/', $token);

$client->sendAllParams();        // to send all params from page query
$client->forceRedirectOffer();   // redirect to offer if an offer is chosen
// $client->param('sub_id_5', '123'); // you can send any params
// $client->keyword('PASTE_KEYWORD');  // send custom keyword
// $client->currentPageAsReferrer(); // to send current page URL as click referrer
// $client->disableSessions(); // to disable using session cookie (without this cookie restoreFromSession wouldn't work)
// $client->debug();              // to enable debug mode and show the errors
// $client->execute();           // request to api, show the output and continue
$client->param('sub_id_9', $_SERVER['HTTP_HOST']);
$client->executeAndBreak();      // to stop page execution if there is redirect or some output
?>
<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Granja Frangos da Fazenda LTDA - Produtos frescos e naturais diretamente da nossa fazenda para sua mesa. Ovos, carnes e mais, sem antibióticos."
    />
    <meta
      name="keywords"
      content="granja, frangos, fazenda, ovos, carne de frango, produtos naturais, sem antibióticos, fazenda orgânica, entrega de alimentos, mercado de fazenda, Brasil, produtos frescos"
    />
    <title>Granja Frangos da Fazenda LTDA - Produtos Frescos da Fazenda</title>

    <!-- Bootstrap 5 CSS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    />
    <!-- Bootstrap Icons CSS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <!-- Google Fonts (Poppins) -->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap"
    />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="static/layout.css" />
    <link rel="icon" type="image/svg+xml" href="static/static/favicon.svg" />
  </head>
  <body>
    <!-- Cookie Consent Banner -->
    <div
      id="cookie-banner"
      class="cookie-banner py-2 px-3 d-flex justify-content-between align-items-center"
    >
      <p class="mb-0 text-white small">
        Usamos cookies para melhorar sua experiência. Ao continuar, você
        concorda com nossa
        <a href="cookies.php" class="text-decoration-underline text-white"
          >política de cookies</a
        >.
      </p>
      <div class="d-flex">
        <button id="accept-all-cookies" class="btn btn-sm btn-light me-2">
          Aceitar Todos
        </button>
        <button id="customize-cookies" class="btn btn-sm btn-outline-light">
          Configurar
        </button>
      </div>
    </div>

    <!-- Header -->
    <header
      class="bg-white shadow-sm py-3 headerTop"
      style="top: var(--cookie-banner-height, 0px); z-index: 1020"
    >
      <div class="container justify-content-between align-items-center">
        <a href="./" class="navbar-brand align-items-center">
          <img
            src="static/static/logo.svg"
            alt="Granja Frangos da Fazenda LTDA Logo"
            class="me-2"
            style="height: 40px"
          />
          <span class="fw-bold text-success h4 mb-0"
            >Granja Frangos da Fazenda</span
          >
        </a>
        <nav>
          <ul class="nav">
            <li class="nav-item">
              <a class="nav-link text-dark" href="#sobre">Sobre Nós</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-dark" href="#produtos">Produtos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-dark" href="#faq">FAQ</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-dark" href="#contato">Contato</a>
            </li>
            <li class="nav-item">
              <button
                id="open-cart-btn"
                class="btn btn-outline-success ms-3 position-relative"
              >
                <i class="bi bi-cart"></i> Carrinho
                <span
                  id="cart-count"
                  class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle"
                  >0</span
                >
              </button>
            </li>
          </ul>
        </nav>
      </div>
    </header>

    <main>
      <!-- Hero Section -->
      <section
        class="hero-section text-white d-flex align-items-center justify-content-center text-center py-5"
        style="
          background: url('static/static/graphics/Sky_Against_Bales_Hay_Sunset_Field_On_During.jpg')
            no-repeat center center/cover;
        "
      >
        <div class="container-fluid py-5 overlay">
          <div class="row justify-content-center">
            <div class="col-lg-8">
              <h1 class="display-1 fw-bold mb-4">
                Frescor da Fazenda, Sabor na Sua Mesa!
              </h1>
              <p class="lead mb-5">
                Descubra a qualidade incomparável dos nossos produtos naturais,
                criados com carinho e sem antibióticos.
              </p>
              <a href="#produtos" class="btn btn-lg btn-success shadow-lg"
                >Ver Nossos Produtos <i class="bi bi-arrow-right"></i
              ></a>
            </div>
          </div>
        </div>
      </section>

      <!-- Promo Banner (About Us) -->
      <section id="sobre" class="promo-banner py-5 bg-beige">
        <div class="container">
          <div class="row align-items-center g-4">
            <div class="col-md-6">
              <img
                src="static/static/graphics/Farmer_And_Chicken_Field_Poultry.jpg"
                class="img-fluid rounded shadow-sm"
                alt="Fazenda Granja Frangos da Fazenda"
              />
            </div>
            <div class="col-md-6 text-center text-md-start">
              <h2 class="display-5 fw-bold text-green mb-4">
                Nossa História: Paixão Pelo Que Fazemos
              </h2>
              <p class="lead mb-4 text-dark-gray">
                Na Granja Frangos da Fazenda LTDA, cultivamos a tradição e o
                respeito pela natureza. Desde 2005, dedicamo-nos à criação de
                aves e produção de ovos com os mais altos padrões de qualidade,
                garantindo alimentos puros e saudáveis para sua família.
              </p>
              <p class="text-dark-gray">
                Nossos animais são alimentados com ração 100% natural, livres de
                hormônios e antibióticos, resultando em produtos de sabor
                autêntico e frescor inigualável. Acreditamos que a saúde começa
                na fazenda!
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Product List & Filters -->
      <section id="produtos" class="py-5 bg-light-green">
        <div class="container">
          <h2 class="text-center display-5 fw-bold text-green mb-5">
            Nossos Produtos Frescos
          </h2>
          <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-lg-3 mb-4">
              <div class="card shadow-sm border-0">
                <div class="card-body">
                  <h5 class="card-title text-green mb-3">Filtrar Produtos</h5>
                  <div class="mb-4">
                    <label for="sort-products" class="form-label fw-bold"
                      >Ordenar por:</label
                    >
                    <select
                      class="form-select form-select-sm"
                      id="sort-products"
                    >
                      <option value="default">Padrão</option>
                      <option value="price-asc">Preço: Menor para Maior</option>
                      <option value="price-desc">
                        Preço: Maior para Menor
                      </option>
                      <option value="name-asc">Nome: A-Z</option>
                      <option value="name-desc">Nome: Z-A</option>
                    </select>
                  </div>
                  <div class="mb-4">
                    <h6 class="fw-bold text-green">Categorias</h6>
                    <div class="form-check">
                      <input
                        class="form-check-input filter-category"
                        type="checkbox"
                        value="all"
                        id="category-all"
                        checked
                      />
                      <label class="form-check-label" for="category-all"
                        >Todas as Categorias</label
                      >
                    </div>
                    <div class="form-check">
                      <input
                        class="form-check-input filter-category"
                        type="checkbox"
                        value="ovos"
                        id="category-ovos"
                      />
                      <label class="form-check-label" for="category-ovos"
                        >Ovos</label
                      >
                    </div>
                    <div class="form-check">
                      <input
                        class="form-check-input filter-category"
                        type="checkbox"
                        value="carnes"
                        id="category-carnes"
                      />
                      <label class="form-check-label" for="category-carnes"
                        >Carnes de Frango</label
                      >
                    </div>
                    <div class="form-check">
                      <input
                        class="form-check-input filter-category"
                        type="checkbox"
                        value="kits"
                        id="category-kits"
                      />
                      <label class="form-check-label" for="category-kits"
                        >Kits e Cestas</label
                      >
                    </div>
                  </div>
                  <div class="mb-4">
                    <h6 class="fw-bold text-green">Outros Filtros</h6>
                    <div class="form-check">
                      <input
                        class="form-check-input filter-attribute"
                        type="checkbox"
                        value="promocao"
                        id="filter-promocao"
                      />
                      <label class="form-check-label" for="filter-promocao"
                        >Em Promoção</label
                      >
                    </div>
                    <div class="form-check">
                      <input
                        class="form-check-input filter-attribute"
                        type="checkbox"
                        value="novo"
                        id="filter-novo"
                      />
                      <label class="form-check-label" for="filter-novo"
                        >Novidade</label
                      >
                    </div>
                  </div>
                </div>
              </div>

              <!-- Guarantee Block -->
              <div class="card bg-success text-white shadow-sm border-0 mt-4">
                <div class="card-body d-flex align-items-center">
                  <i class="bi bi-shield-check fs-3 me-3"></i>
                  <div>
                    <h5 class="card-title mb-1">Garantia de Frescor</h5>
                    <p class="card-text small mb-0">
                      Seus produtos chegam frescos ou seu dinheiro de volta!
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Product List -->
            <div class="col-lg-9">
              <div
                id="product-list"
                class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4"
              >
                <!-- Product items will be dynamically loaded here -->
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Featured Products (Example of Product Item Block) -->
      <section class="py-5 bg-ochre-light">
        <div class="container">
          <h2 class="text-center display-5 fw-bold text-green mb-5">
            Destaques da Fazenda
          </h2>
          <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            <div class="col">
              <div class="card h-100 shadow-sm border-0 bg-white">
                <div class="card-body text-center">
                  <img
                    src="static/static/graphics/featured-chicken.jpg"
                    alt="Frango Caipira Inteiro"
                    class="img-fluid mb-3 rounded-circle"
                    style="width: 120px; height: 120px; object-fit: cover"
                  />
                  <h5 class="card-title text-green">Frango Caipira Inteiro</h5>
                  <p class="text-muted small">Criação livre de gaiolas.</p>
                  <span class="badge bg-success mb-3">98% Recomendam</span>
                  <p class="h4 fw-bold text-ochre">R$ 45,00/kg</p>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card h-100 shadow-sm border-0 bg-white">
                <div class="card-body text-center">
                  <img
                    src="static/static/graphics/featured-eggs.jpg"
                    alt="Cesta de Ovos Orgânicos"
                    class="img-fluid mb-3 rounded-circle"
                    style="width: 120px; height: 120px; object-fit: cover"
                  />
                  <h5 class="card-title text-green">Cesta de Ovos Orgânicos</h5>
                  <p class="text-muted small">12 ovos grandes e frescos.</p>
                  <span class="badge bg-warning mb-3">Edição Limitada</span>
                  <p class="h4 fw-bold text-ochre">R$ 22,50/dúzia</p>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card h-100 shadow-sm border-0 bg-white">
                <div class="card-body text-center">
                  <img
                    src="static/static/graphics/featured-cuts.jpg"
                    alt="Cortes Nobres de Frango"
                    class="img-fluid mb-3 rounded-circle"
                    style="width: 120px; height: 120px; object-fit: cover"
                  />
                  <h5 class="card-title text-green">Filé de Peito Premium</h5>
                  <p class="text-muted small">
                    Cortes selecionados para sua receita.
                  </p>
                  <span class="badge bg-info mb-3">Mais Vendido</span>
                  <p class="h4 fw-bold text-ochre">R$ 38,00/kg</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- FAQ Section -->
      <section id="faq" class="py-5 bg-beige">
        <div class="container">
          <h2 class="text-center display-5 fw-bold text-green mb-5">
            Perguntas Frequentes
          </h2>
          <div class="accordion accordion-flush" id="faqAccordion">
            <div class="accordion-item shadow-sm mb-3 border-0 rounded">
              <h2 class="accordion-header" id="flush-headingOne">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseOne"
                  aria-expanded="false"
                  aria-controls="flush-collapseOne"
                >
                  Nossos produtos são realmente orgânicos?
                </button>
              </h2>
              <div
                id="flush-collapseOne"
                class="accordion-collapse collapse"
                aria-labelledby="flush-headingOne"
                data-bs-parent="#faqAccordion"
              >
                <div class="accordion-body">
                  Sim, na Granja Frangos da Fazenda, nossos animais são criados
                  em ambiente natural, com alimentação balanceada e livre de
                  hormônios, antibióticos e qualquer aditivo químico. Buscamos a
                  certificação orgânica para toda a nossa produção.
                </div>
              </div>
            </div>
            <div class="accordion-item shadow-sm mb-3 border-0 rounded">
              <h2 class="accordion-header" id="flush-headingTwo">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseTwo"
                  aria-expanded="false"
                  aria-controls="flush-collapseTwo"
                >
                  Como é feita a entrega para garantir o frescor?
                </button>
              </h2>
              <div
                id="flush-collapseTwo"
                class="accordion-collapse collapse"
                aria-labelledby="flush-headingTwo"
                data-bs-parent="#faqAccordion"
              >
                <div class="accordion-body">
                  Utilizamos veículos refrigerados e embalagens térmicas para
                  garantir que seus produtos cheguem em perfeito estado,
                  mantendo a cadeia de frio desde a fazenda até sua porta.
                  Priorizamos entregas rápidas e eficientes.
                </div>
              </div>
            </div>
            <div class="accordion-item shadow-sm mb-3 border-0 rounded">
              <h2 class="accordion-header" id="flush-headingThree">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseThree"
                  aria-expanded="false"
                  aria-controls="flush-collapseThree"
                >
                  Posso visitar a fazenda?
                </button>
              </h2>
              <div
                id="flush-collapseThree"
                class="accordion-collapse collapse"
                aria-labelledby="flush-headingThree"
                data-bs-parent="#faqAccordion"
              >
                <div class="accordion-body">
                  Atualmente, não oferecemos visitas públicas à fazenda para
                  garantir a biossegurança de nossos animais. No entanto,
                  compartilhamos regularmente fotos e vídeos de nossas
                  instalações em nossas redes sociais para que você possa
                  conhecer nosso trabalho.
                </div>
              </div>
            </div>
            <div class="accordion-item shadow-sm mb-3 border-0 rounded">
              <h2 class="accordion-header" id="flush-headingFour">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseFour"
                  aria-expanded="false"
                  aria-controls="flush-collapseFour"
                >
                  Qual a diferença entre ovos brancos e ovos caipiras?
                </button>
              </h2>
              <div
                id="flush-collapseFour"
                class="accordion-collapse collapse"
                aria-labelledby="flush-headingFour"
                data-bs-parent="#faqAccordion"
              >
                <div class="accordion-body">
                  Os ovos brancos vêm de galinhas de linhagem específica,
                  enquanto os ovos caipiras (ou vermelhos/marrons) vêm de
                  galinhas criadas soltas, com acesso a pastagem e alimentação
                  mais variada. A cor da casca não afeta o valor nutricional,
                  mas muitos preferem o sabor dos ovos caipiras devido à dieta e
                  estilo de vida das galinhas.
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Payment Methods -->
      <section class="py-5 bg-light-green">
        <div class="container">
          <h2 class="text-center display-5 fw-bold text-green mb-5">
            Formas de Pagamento
          </h2>
          <div class="row justify-content-center">
            <div class="col-md-8">
              <ul class="list-inline text-center mb-4">
                <li class="list-inline-item mx-3">
                  <i
                    class="bi bi-credit-card-fill fs-1 text-ochre"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Aceitamos todos os cartões de crédito e débito. Processamento seguro."
                  ></i>
                  <p class="small text-muted mt-2">Cartão de Crédito/Débito</p>
                </li>
                <li class="list-inline-item mx-3">
                  <i
                    class="bi bi-currency-dollar fs-1 text-ochre"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Pagamento em dinheiro na entrega. Troco disponível."
                  ></i>
                  <p class="small text-muted mt-2">Dinheiro na Entrega</p>
                </li>
                <li class="list-inline-item mx-3">
                  <i
                    class="bi bi-qr-code fs-1 text-ochre"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Pagamento via PIX. Confirmação instantânea."
                  ></i>
                  <p class="small text-muted mt-2">PIX</p>
                </li>
                <li class="list-inline-item mx-3">
                  <i
                    class="bi bi-bank fs-1 text-ochre"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Transferência bancária. Envie o comprovante para agilizar."
                  ></i>
                  <p class="small text-muted mt-2">Transferência Bancária</p>
                </li>
              </ul>
              <p class="text-center text-muted small">
                Todas as transações são seguras e seus dados protegidos. Não há
                taxas adicionais para pagamentos online.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Shipping Zones & Delivery Process -->
      <section class="py-5 bg-beige">
        <div class="container">
          <h2 class="text-center display-5 fw-bold text-green mb-5">
            Regiões e Processo de Entrega
          </h2>
          <div class="row g-4">
            <div class="col-md-6">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                  <h5 class="card-title text-green mb-3">
                    Regiões de Entrega e Custos
                  </h5>
                  <p class="card-text">
                    Entregamos em diversas regiões, com prazos e custos variados
                    para garantir a melhor experiência:
                  </p>
                  <ul class="list-group list-group-flush">
                    <li
                      class="list-group-item d-flex justify-content-between align-items-center"
                    >
                      Capital (Ex: São Paulo):
                      <span class="badge bg-ochre rounded-pill"
                        >24-48h | R$ 15,00</span
                      >
                    </li>
                    <li
                      class="list-group-item d-flex justify-content-between align-items-center"
                    >
                      Grande SP (até 50km):
                      <span class="badge bg-ochre rounded-pill"
                        >48-72h | R$ 25,00</span
                      >
                    </li>
                    <li
                      class="list-group-item d-flex justify-content-between align-items-center"
                    >
                      Interior Próximo (até 150km):
                      <span class="badge bg-ochre rounded-pill"
                        >3-5 dias | R$ 40,00</span
                      >
                    </li>
                    <li
                      class="list-group-item d-flex justify-content-between align-items-center"
                    >
                      Outras Regiões (consultar):
                      <span class="badge bg-ochre rounded-pill"
                        >Variável | Consultar</span
                      >
                    </li>
                  </ul>
                  <p class="small text-muted mt-3">
                    Para entregas em outras localidades, por favor, entre em
                    contato conosco para verificar a disponibilidade e custos.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                  <h5 class="card-title text-green mb-3">
                    Nosso Processo de Entrega
                  </h5>
                  <div class="d-flex align-items-start mb-3">
                    <i class="bi bi-box-seam fs-4 text-ochre me-3"></i>
                    <div>
                      <h6 class="mb-1 fw-bold">1. Preparação do Pedido</h6>
                      <p class="small mb-0">
                        Seu pedido é cuidadosamente separado e embalado em
                        caixas térmicas com gelo reutilizável para manter a
                        temperatura ideal.
                      </p>
                    </div>
                  </div>
                  <div class="d-flex align-items-start mb-3">
                    <i class="bi bi-truck fs-4 text-ochre me-3"></i>
                    <div>
                      <h6 class="mb-1 fw-bold">2. Rota Otimizada</h6>
                      <p class="small mb-0">
                        Nossa equipe planeja a rota mais eficiente para garantir
                        a entrega mais rápida possível.
                      </p>
                    </div>
                  </div>
                  <div class="d-flex align-items-start mb-3">
                    <i class="bi bi-house-door fs-4 text-ochre me-3"></i>
                    <div>
                      <h6 class="mb-1 fw-bold">3. Entrega na Sua Porta</h6>
                      <p class="small mb-0">
                        Seus produtos frescos chegam diretamente na sua casa,
                        com toda a segurança e higiene.
                      </p>
                    </div>
                  </div>
                  <p class="small text-muted mt-3">
                    Receba um aviso por SMS ou e-mail com a previsão de chegada
                    do seu pedido.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Gallery Section -->
      <section class="py-5 bg-light-green">
        <div class="container">
          <h2 class="text-center display-5 fw-bold text-green mb-5">
            Nossa Fazenda em Imagens
          </h2>
          <div class="row g-4">
            <div class="col-md-4">
              <img
                src="static/static/graphics/Dogs_Driving_With_Countryside_Tractor_In_On_Day_Farmer_Sunny_Woman.jpg"
                class="img-fluid rounded shadow-sm"
                alt="Galinhas caipiras na fazenda"
              />
            </div>
            <div class="col-md-4">
              <img
                src="static/static/graphics/fresh-eggs-nest.jpg"
                class="img-fluid rounded shadow-sm"
                alt="Ovos frescos recém-coletados"
              />
            </div>
            <div class="col-md-4">
              <img
                src="static/static/graphics/chicken-coop-interior.webp"
                class="img-fluid rounded shadow-sm"
                alt="Criação de frangos em ambiente natural"
              />
            </div>
            <div class="col-md-4">
              <img
                src="static/static/graphics/farmer-collecting-eggs.webp"
                class="img-fluid rounded shadow-sm"
                alt="Funcionário coletando ovos"
              />
            </div>
            <div class="col-md-4">
              <img
                src="static/static/graphics/farm-landscape.jpeg"
                class="img-fluid rounded shadow-sm"
                alt="Área verde da fazenda"
              />
            </div>
            <div class="col-md-4">
              <img
                src="static/static/graphics/packaged-products.jpg"
                class="img-fluid rounded shadow-sm"
                alt="Embalagem de produtos da fazenda"
              />
            </div>
          </div>
        </div>
      </section>

      <!-- Store Info / Contact Section -->
      <section id="contato" class="py-5 bg-beige">
        <div class="container">
          <h2 class="text-center display-5 fw-bold text-green mb-5">
            Fale Conosco
          </h2>
          <div class="row justify-content-center">
            <div class="col-md-8">
              <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                  <h5 class="card-title text-green mb-3">
                    Granja Frangos da Fazenda LTDA
                  </h5>
                  <address class="mb-3 text-dark-gray">
                    <i class="bi bi-geo-alt-fill me-2 text-ochre"></i> Endereço:
                    Avenida Olavo Bilac, 191, Loteamento Parque Agroindustrial,
                    Gurupi – TO, CEP 77.402‑970 – Brasil<br />
                    <i class="bi bi-telephone-fill me-2 text-ochre"></i>
                    Telefone:
                    <a
                      href="tel:5562999247268"
                      class="text-decoration-none text-dark-gray"
                      >5562999247268</a
                    ><br />
                    <i class="bi bi-envelope-fill me-2 text-ochre"></i> E-mail:
                    <a
                      href="mailto:granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com"
                      class="text-decoration-none text-dark-gray"
                      >granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com</a
                    ><br />
                    <i class="bi bi-whatsapp me-2 text-ochre"></i> WhatsApp:
                    <a
                      href="https://wa.me/5562999247268"
                      target="_blank"
                      class="text-decoration-none text-dark-gray"
                      >5562999247268</a
                    >
                  </address>
                  <p class="mb-3 text-dark-gray">Horário de Atendimento:</p>
                  <ul class="list-unstyled text-dark-gray">
                    <li>Segunda a Sexta: 08:00 - 18:00</li>
                    <li>Sábados: 08:00 - 12:00</li>
                    <li>Domingos e Feriados: Fechado</li>
                  </ul>
                  <p class="small text-muted">
                    CNPJ: Granja Frangos da Fazenda LTDA – CNPJ:
                    57.428.596/0001‑42
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer class="bg-dark-green text-white py-5">
      <div class="container">
        <div class="row">
          <div class="col-md-4 mb-4">
            <a href="./" class="navbar-brand align-items-center mb-3">
              <img
                src="static/static/logo.svg"
                alt="Granja Frangos da Fazenda LTDA Logo"
                class="me-2"
                style="height: 40px"
              />
              <span class="fw-bold text-white h5 mb-0"
                >Granja Frangos da Fazenda</span
              >
            </a>
            <p class="small text-light-beige">
              Qualidade e frescor direto da nossa fazenda para a sua mesa.
              Produtos naturais, sem antibióticos, com o carinho que sua família
              merece.
            </p>
          </div>
          <div class="col-md-2 mb-4">
            <h5 class="text-ochre mb-3">Navegação</h5>
            <ul class="list-unstyled small">
              <li class="mb-2">
                <a href="#sobre" class="text-decoration-none text-light-beige"
                  >Sobre Nós</a
                >
              </li>
              <li class="mb-2">
                <a
                  href="#produtos"
                  class="text-decoration-none text-light-beige"
                  >Produtos</a
                >
              </li>
              <li class="mb-2">
                <a href="#faq" class="text-decoration-none text-light-beige"
                  >FAQ</a
                >
              </li>
              <li class="mb-2">
                <a href="#contato" class="text-decoration-none text-light-beige"
                  >Contato</a
                >
              </li>
            </ul>
          </div>
          <div class="col-md-3 mb-4">
            <h5 class="text-ochre mb-3">Políticas e Termos</h5>
            <ul class="list-unstyled small">
              <li class="mb-2">
                <a
                  href="privacy-info.php"
                  class="text-decoration-none text-light-beige"
                  >Política de Privacidade</a
                >
              </li>
              <li class="mb-2">
                <a
                  href="user-agreement.php"
                  class="text-decoration-none text-light-beige"
                  >Termos de Uso</a
                >
              </li>
              <li class="mb-2">
                <a
                  href="legal-disclaimer.php"
                  class="text-decoration-none text-light-beige"
                  >Isenção de Responsabilidade</a
                >
              </li>
              <li class="mb-2">
                <a
                  href="cancel.php"
                  class="text-decoration-none text-light-beige"
                  >Política de Devolução</a
                >
              </li>
              <li class="mb-2">
                <a
                  href="shipping-info.php"
                  class="text-decoration-none text-light-beige"
                  >Política de Entrega</a
                >
              </li>
              <li class="mb-2">
                <a
                  href="cookies.php"
                  class="text-decoration-none text-light-beige"
                  >Política de Cookies</a
                >
              </li>
            </ul>
          </div>
          <div class="col-md-3 mb-4">
            <h5 class="text-ochre mb-3">Contato</h5>
            <ul class="list-unstyled small text-light-beige">
              <li class="mb-2">
                <i class="bi bi-geo-alt-fill me-2"></i> Endereço: Avenida Olavo
                Bilac, 191, Loteamento Parque Agroindustrial, Gurupi – TO, CEP
                77.402‑970 – Brasil
              </li>
              <li class="mb-2">
                <i class="bi bi-telephone-fill me-2"></i>
                <a
                  href="tel:5562999247268"
                  class="text-decoration-none text-light-beige"
                  >5562999247268</a
                >
              </li>
              <li class="mb-2">
                <i class="bi bi-envelope-fill me-2"></i>
                <a
                  href="mailto:granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com"
                  class="text-decoration-none text-light-beige"
                  >granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com</a
                >
              </li>
            </ul>
          </div>
        </div>
        <hr class="border-light-beige opacity-25 mt-4 mb-3" />
        <div class="text-center small text-light-beige">
          &copy; 2025 Granja Frangos da Fazenda LTDA. Todos os direitos
          reservados. CNPJ: Granja Frangos da Fazenda LTDA – CNPJ:
          57.428.596/0001‑42
        </div>
      </div>
    </footer>

    <!-- Cart Modal -->
    <div
      class="modal fade"
      id="cartModal"
      tabindex="-1"
      aria-labelledby="cartModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="cartModalLabel">
              <i class="bi bi-cart-fill me-2"></i>Seu Carrinho de Compras
            </h5>
            <button
              type="button"
              class="btn-close btn-close-white"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <div id="cart-items-container" class="mb-4">
              <!-- Cart items will be rendered here by JS -->
            </div>
            <p id="cart-empty-message" class="text-center text-muted lead">
              Seu carrinho está vazio.
            </p>
            <div
              class="d-flex justify-content-between align-items-center mb-3 border-top pt-3"
            >
              <h4 class="mb-0 text-green">Total:</h4>
              <h4 id="cart-total" class="mb-0 text-ochre">R$ 0,00</h4>
            </div>
            <p class="text-muted small mt-4">
              <strong>Formas de Pagamento:</strong> Aceitamos Cartão de
              Crédito/Débito, PIX, Transferência Bancária e Dinheiro na Entrega.
              <br /><strong>Entrega:</strong> Realizamos entregas em veículos
              refrigerados. Prazos e custos variam por região. Consulte a seção
              'Regiões e Processo de Entrega' para mais detalhes.
            </p>
          </div>
          <div class="modal-footer d-block">
            <button
              type="button"
              class="btn btn-outline-secondary"
              data-bs-dismiss="modal"
            >
              Continuar Comprando
            </button>
            <button
              id="checkout-btn"
              type="button"
              class="btn btn-success btn-lg float-end"
              disabled
            >
              Finalizar Pedido
            </button>

            <!-- Checkout Form (initially hidden) -->
            <div
              id="checkout-form-container"
              class="mt-4 p-3 border rounded bg-light-beige"
              style="display: none"
            >
              <h5 class="text-green mb-3">Dados para Entrega</h5>
              <form
                id="checkout-form"
                action="purchase-confirmed.php"
                method="POST"
                novalidate
              >
                <input
                  type="hidden"
                  name="service-name"
                  id="selected-delivery-service"
                  value=""
                />

                <div class="mb-3">
                  <label for="checkout-name" class="form-label"
                    >Nome Completo <span class="text-danger">*</span></label
                  >
                  <input
                    type="text"
                    class="form-control"
                    id="checkout-name"
                    name="name"
                    placeholder="Ex: Maria Silva"
                    required
                    pattern="^[A-Za-zÀ-ÖØ-öø-ÿ\s']{2,100}$"
                    title="Por favor, insira um nome válido (apenas letras e espaços, mínimo 2 caracteres)."
                  />
                  <div class="invalid-feedback">
                    Por favor, insira seu nome completo (apenas letras e
                    espaços, mínimo 2 caracteres).
                  </div>
                </div>
                <div class="mb-3">
                  <label for="checkout-email" class="form-label"
                    >Email <span class="text-danger">*</span></label
                  >
                  <input
                    type="email"
                    class="form-control"
                    id="checkout-email"
                    name="email"
                    placeholder="Ex: seuemail@dominio.com"
                    required
                    pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                    title="Por favor, insira um email válido."
                  />
                  <div class="invalid-feedback">
                    Por favor, insira um email válido.
                  </div>
                </div>

                <div class="mb-3">
                  <label for="checkout-address" class="form-label"
                    >Endereço <span class="text-danger">*</span></label
                  >
                  <input
                    type="text"
                    class="form-control"
                    id="checkout-address"
                    name="address"
                    placeholder="Ex: Rua das Flores, 123"
                    required
                    pattern="^[A-Za-zÀ-ÖØ-öø-ÿ0-9\s',.\-]{5,200}$"
                    title="Por favor, insira um endereço válido (mínimo 5 caracteres)."
                  />
                  <div class="invalid-feedback">
                    Por favor, insira seu endereço completo.
                  </div>
                </div>
                <div class="row mb-3">
                  <div class="col-md-6">
                    <label for="checkout-city" class="form-label"
                      >Cidade <span class="text-danger">*</span></label
                    >
                    <input
                      type="text"
                      class="form-control"
                      id="checkout-city"
                      name="city"
                      placeholder="Ex: São Paulo"
                      required
                      pattern="^[A-Za-zÀ-ÖØ-öø-ÿ\s']{2,100}$"
                      title="Por favor, insira uma cidade válida."
                    />
                    <div class="invalid-feedback">
                      Por favor, insira sua cidade.
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="checkout-zip" class="form-label"
                      >CEP <span class="text-danger">*</span></label
                    >
                    <input
                      type="text"
                      class="form-control"
                      id="checkout-zip"
                      name="zip"
                      placeholder="Ex: 00000-000"
                      required
                      pattern="^\d{5}-?\d{3}$"
                      title="Por favor, insira um CEP válido (Ex: 00000-000)."
                    />
                    <div class="invalid-feedback">
                      Por favor, insira um CEP válido.
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="delivery-service" class="form-label"
                    >Serviço de Entrega
                    <span class="text-danger">*</span></label
                  >
                  <select
                    class="form-select"
                    id="delivery-service"
                    name="delivery_service"
                    required
                  >
                    <option value="" disabled selected>
                      Selecione uma opção
                    </option>
                    <option value="entrega-expressa">
                      Entrega Expressa (24-48h)
                    </option>
                    <option value="entrega-padrao">
                      Entrega Padrão (48-72h)
                    </option>
                    <option value="retirada-local">
                      Retirada na Fazenda (Agendamento)
                    </option>
                  </select>
                  <div class="invalid-feedback">
                    Por favor, selecione um serviço de entrega.
                  </div>
                </div>
                <div class="mb-3">
                  <label for="checkout-comment" class="form-label"
                    >Comentários (Opcional)</label
                  >
                  <textarea
                    class="form-control"
                    id="checkout-comment"
                    name="comment"
                    rows="3"
                    placeholder="Ex: Deixar na portaria."
                  ></textarea>
                </div>
                <button
                  type="submit"
                  id="form-submit-btn"
                  class="btn btn-success btn-lg w-100 mt-3"
                >
                  Confirmar Pedido
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Order Confirmation Modal -->
    <div
      class="modal fade"
      id="orderConfirmationModal"
      tabindex="-1"
      aria-labelledby="orderConfirmationModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="orderConfirmationModalLabel">
              <i class="bi bi-check-circle-fill me-2"></i>Pedido Realizado com
              Sucesso!
            </h5>
            <button
              type="button"
              class="btn-close btn-close-white"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body text-center">
            <p class="lead text-green">
              Obrigado pela sua compra na Granja Frangos da Fazenda LTDA!
            </p>
            <p>Seu pedido foi recebido e será processado em breve.</p>
            <p class="mb-1">
              <strong>ID do Pedido:</strong>
              <span id="order-id" class="text-ochre fw-bold"></span>
            </p>
            <p class="small text-muted">
              Um e-mail de confirmação com os detalhes do pedido foi enviado
              para o seu endereço de e-mail.
            </p>
            <p class="mt-4">
              Agradecemos a preferência e a confiança em nossos produtos frescos
              e naturais.
            </p>
          </div>
          <div class="modal-footer justify-content-center">
            <button
              type="button"
              class="btn btn-success"
              data-bs-dismiss="modal"
            >
              Fechar
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Cookie Customization Modal -->
    <div
      class="modal fade"
      id="cookieCustomizationModal"
      tabindex="-1"
      aria-labelledby="cookieCustomizationModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="cookieCustomizationModalLabel">
              <i class="bi bi-gear-fill me-2"></i>Configurações de Cookies
            </h5>
            <button
              type="button"
              class="btn-close btn-close-white"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <p class="text-muted small">
              Gerencie suas preferências de cookies. Você pode alterar essas
              configurações a qualquer momento.
            </p>
            <div class="form-check mb-2">
              <input
                class="form-check-input"
                type="checkbox"
                id="cookie-obligatory"
                checked
                disabled
              />
              <label class="form-check-label fw-bold" for="cookie-obligatory">
                Obrigatórios
              </label>
              <p class="small text-muted mb-0">
                Esses cookies são essenciais para o funcionamento básico do site
                e não podem ser desativados.
              </p>
            </div>
            <div class="form-check mb-2">
              <input
                class="form-check-input"
                type="checkbox"
                id="cookie-analytics"
              />
              <label class="form-check-label fw-bold" for="cookie-analytics">
                Análise
              </label>
              <p class="small text-muted mb-0">
                Nos ajudam a entender como os visitantes interagem com o site,
                coletando informações de forma anônima.
              </p>
            </div>
            <div class="form-check mb-2">
              <input
                class="form-check-input"
                type="checkbox"
                id="cookie-marketing"
              />
              <label class="form-check-label fw-bold" for="cookie-marketing">
                Marketing
              </label>
              <p class="small text-muted mb-0">
                Usados para exibir anúncios relevantes para você com base em
                seus interesses.
              </p>
            </div>
            <p class="small text-muted mt-3">
              Para mais informações, consulte nossa
              <a
                href="cookies.php"
                class="text-success text-decoration-underline"
                >Política de Cookies</a
              >.
            </p>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-outline-secondary"
              data-bs-dismiss="modal"
            >
              Cancelar
            </button>
            <button
              type="button"
              id="save-cookie-preferences"
              class="btn btn-success"
            >
              Salvar Escolha
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap 5 JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JavaScript -->
    <script src="static/index.js"></script>
  </body>
</html>
