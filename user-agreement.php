<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Granja Frangos da Fazenda LTDA - Produtos frescos e naturais diretamente da nossa fazenda para sua mesa. Ovos, carnes e mais, sem antibióticos.">
  <meta name="keywords"
    content="granja, frangos, fazenda, ovos, carne de frango, produtos naturais, sem antibióticos, fazenda orgânica, entrega de alimentos, mercado de fazenda, Brasil, produtos frescos">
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
    <p class="mb-0 text-white small">Usamos cookies para melhorar sua experiência. Ao continuar, você concorda com nossa
      <a href="cookies.php" class="text-decoration-underline text-white">política de cookies</a>.
    </p>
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
              <span id="cart-count"
                class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">0</span>
            </button>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <main>

    <!-- Hero Section -->
    <section class="hero-section text-white d-flex align-items-center justify-content-center text-center py-5"
      style="background: url('static/static/graphics/Sky_Against_Bales_Hay_Sunset_Field_On_During.jpg') no-repeat center center/cover;">
      <div class="container-fluid py-5 overlay">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <h1 class="display-1 fw-bold mb-4">Frescor da Fazenda, Sabor na Sua Mesa!</h1>
            <p class="lead mb-5">Descubra a qualidade incomparável dos nossos produtos naturais, criados com carinho e
              sem antibióticos.</p>
            <a href="index.php#produtos" class="btn btn-lg btn-success shadow-lg">Ver Nossos Produtos <i
                class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </section>

    <div style="padding-top: 50px; padding-bottom: 50px;">

      <div class="rightsCloudWrap">
        <div id="mainAgreementContainer" class="termsAndConditionsWrapper">
          <div class="introductoryStatement">
            <p class="paragraphText">Este instrumento estabelece os termos e condições gerais de uso dos serviços
              oferecidos por Granja Frangos da Fazenda LTDA (doravante denominada "Empresa" ou "Nós") por meio de seu
              website, acessível em Granja Frangos da Fazenda LTDA (doravante denominado "Site"). Ao acessar ou utilizar
              o Site, o usuário (doravante denominado "Usuário" ou "Você") declara ter lido, compreendido e aceito
              integralmente estes Termos e Condições de Uso, bem como a Política de Privacidade e todas as demais
              políticas e princípios que os regem. Caso não concorde com qualquer disposição destes Termos, o Usuário
              não deverá utilizar o Site.</p>
            <p class="paragraphText">Estes Termos e Condições de Uso constituem um contrato legalmente vinculante entre
              Você e a Empresa. É fundamental que Você os leia atentamente, pois eles governam o seu acesso e uso do
              Site e dos serviços oferecidos. A Empresa reserva-se o direito de modificar estes Termos a qualquer
              momento, a seu exclusivo critério, mediante publicação da versão atualizada no Site. Recomenda-se que o
              Usuário revise periodicamente estes Termos para se manter informado sobre quaisquer alterações. O uso
              continuado do Site após a publicação de modificações constituirá sua aceitação das novas disposições.</p>
          </div>

          <div class="generalProvisions" id="generalProvisions">
            <h2 class="sectionHeading">1. Disposições Preliminares e Definições</h2>
            <div class="contentBlock">
              <p class="paragraphText">Para os fins destes Termos e Condições de Uso, as seguintes definições se
                aplicam:</p>
              <ul class="definitionList">
                <li class="listItem"><span class="termHighlight">Empresa/Nós:</span> Refere-se a Granja Frangos da
                  Fazenda LTDA, responsável pela operação e gestão do Site.</li>
                <li class="listItem"><span class="termHighlight">Site:</span> Refere-se ao ambiente online operado por
                  Granja Frangos da Fazenda LTDA, acessível em Granja Frangos da Fazenda LTDA, por meio do qual os
                  serviços são disponibilizados aos Usuários.</li>
                <li class="listItem"><span class="termHighlight">Usuário/Você:</span> Refere-se a qualquer pessoa física
                  ou jurídica que acesse ou utilize o Site e seus serviços, independentemente de ter realizado um
                  cadastro.</li>
                <li class="listItem"><span class="termHighlight">Serviços:</span> Refere-se a todas as funcionalidades,
                  recursos, informações e ferramentas disponibilizadas no Site, excluindo-se especificamente aspectos
                  relacionados a transações comerciais, entrega e devoluções.</li>
                <li class="listItem"><span class="termHighlight">Conteúdo:</span> Refere-se a todo e qualquer material
                  disponibilizado no Site, incluindo, mas não se limitando a, textos, gráficos, imagens, vídeos, áudios,
                  logotipos, ícones, softwares e códigos-fonte.</li>
              </ul>
              <p class="paragraphText">Estes Termos são complementados por outros documentos específicos que podem ser
                publicados no Site, como a Política de Privacidade, que detalha o tratamento dos dados pessoais dos
                Usuários.</p>
            </div>
          </div>

          <div class="userObligations" id="userObligations">
            <h2 class="sectionHeading">2. Obrigações e Responsabilidades do Usuário</h2>
            <div class="contentBlock">
              <p class="paragraphText">Ao utilizar o Site, o Usuário se compromete a:</p>
              <ul class="obligationList">
                <li class="listItem">Utilizar o Site de forma ética e em conformidade com a legislação aplicável, estes
                  Termos e Condições de Uso, e os princípios da moral e bons costumes.</li>
                <li class="listItem">Fornecer informações verdadeiras, precisas, completas e atualizadas ao realizar
                  qualquer tipo de cadastro ou interação no Site. O Usuário é o único responsável pela veracidade e
                  exatidão das informações fornecidas.</li>
                <li class="listItem">Manter a confidencialidade de suas credenciais de acesso (login e senha), caso
                  possua uma conta no Site, e notificar imediatamente a Empresa sobre qualquer uso não autorizado de sua
                  conta ou qualquer outra violação de segurança. A Empresa não se responsabiliza por perdas ou danos
                  decorrentes do uso indevido da conta do Usuário por terceiros, com ou sem o seu conhecimento.</li>
                <li class="listItem">Não praticar ou auxiliar na prática de quaisquer atos que possam danificar,
                  desabilitar, sobrecarregar ou prejudicar o Site ou a rede da Empresa, ou interferir no uso e gozo do
                  Site por terceiros.</li>
                <li class="listItem">Não tentar obter acesso não autorizado a sistemas, contas de outros Usuários, ou
                  redes conectadas ao Site, por meio de hacking, mineração de senhas ou qualquer outro meio.</li>
                <li class="listItem">Não reproduzir, duplicar, copiar, vender, revender ou explorar qualquer parte do
                  Site ou o uso do Site para fins comerciais sem o consentimento expresso por escrito da Empresa.</li>
                <li class="listItem">Não enviar ou transmitir através do Site qualquer material que seja ilegal,
                  difamatório, obsceno, ameaçador, invasivo da privacidade, que infrinja direitos de propriedade
                  intelectual ou que seja de outra forma questionável.</li>
                <li class="listItem">Respeitar os direitos de propriedade intelectual da Empresa e de terceiros,
                  conforme detalhado na seção específica destes Termos.</li>
                <li class="listItem">Assumir total responsabilidade por todas as atividades que ocorram sob sua conta e
                  por quaisquer conteúdos que sejam publicados ou transmitidos por ele no Site.</li>
              </ul>
              <p class="paragraphText">O descumprimento de qualquer uma das obrigações acima pode resultar na suspensão
                ou encerramento da conta do Usuário, bem como na aplicação de outras medidas legais cabíveis, sem
                prejuízo de indenização por perdas e danos causados à Empresa ou a terceiros.</p>
            </div>
          </div>

          <div class="intellectualProperty" id="intellectualProperty">
            <h2 class="sectionHeading">3. Propriedade Intelectual</h2>
            <div class="contentBlock">
              <p class="paragraphText">Todo o Conteúdo presente no Site, incluindo, mas não se limitando a, textos,
                gráficos, logotipos, ícones, imagens, clipes de áudio, downloads digitais, compilações de dados e
                software, é de propriedade exclusiva da Empresa ou de seus licenciadores e é protegido pelas leis de
                propriedade intelectual aplicáveis, incluindo direitos autorais, marcas registradas e patentes.</p>
              <p class="paragraphText">A compilação de todo o conteúdo do Site é de propriedade exclusiva da Empresa e é
                protegida pelas leis de direitos autorais. Todo o software utilizado no Site é de propriedade da Empresa
                ou de seus fornecedores de software e é protegido pelas leis de direitos autorais.</p>
              <p class="paragraphText">O Usuário reconhece e concorda que não adquire nenhum direito de propriedade
                intelectual ao acessar ou utilizar o Site. Qualquer uso não autorizado do Conteúdo, incluindo a
                reprodução, distribuição, modificação, exibição ou transmissão sem a prévia autorização por escrito da
                Empresa, é estritamente proibido e pode resultar em responsabilidade civil e criminal.</p>
              <p class="paragraphText">As marcas, nomes comerciais, logotipos e nomes de domínio exibidos no Site são
                marcas registradas ou não registradas da Empresa ou de terceiros. Nada nestes Termos ou no Site deve ser
                interpretado como concessão de qualquer licença ou direito de uso de qualquer marca, logotipo ou nome
                comercial sem a permissão expressa por escrito do proprietário.</p>
              <p class="paragraphText">A Empresa respeita os direitos de propriedade intelectual de terceiros e espera
                que seus Usuários façam o mesmo. Caso o Usuário acredite que seu trabalho foi copiado de forma que
                constitua uma violação de direitos autorais ou que seus direitos de propriedade intelectual foram
                violados, ele deverá entrar em contato com a Empresa através dos canais de comunicação indicados nestes
                Termos, fornecendo as informações necessárias para a investigação da suposta infração.</p>
            </div>
          </div>

          <div class="websiteUsageDataProtection" id="websiteUsageDataProtection">
            <h2 class="sectionHeading">4. Uso do Site e Proteção de Dados Pessoais</h2>
            <div class="contentBlock">
              <p class="paragraphText">O acesso ao Site é geralmente gratuito, e o Usuário é responsável por obter todo
                o equipamento e serviços de telecomunicações necessários para acessar o Site. A Empresa não garante que
                o Site estará sempre disponível, ininterrupto ou livre de erros. A Empresa reserva-se o direito de
                suspender ou descontinuar o Site, ou qualquer parte dele, a qualquer momento e sem aviso prévio.</p>
              <p class="paragraphText">A Empresa se compromete a tratar os dados pessoais dos Usuários em conformidade
                com a legislação de proteção de dados pessoais aplicável, em especial a Lei Geral de Proteção de Dados
                Pessoais (LGPD). A coleta, armazenamento, uso, compartilhamento e descarte de dados pessoais são
                detalhados em nossa Política de Privacidade, que é parte integrante destes Termos e deve ser lida
                atentamente pelo Usuário.</p>
              <p class="paragraphText">Ao utilizar o Site, o Usuário concorda com a coleta e uso de suas informações
                conforme descrito na Política de Privacidade. A Empresa implementa medidas de segurança técnicas e
                administrativas para proteger os dados pessoais contra acessos não autorizados, perdas, destruição ou
                alteração. No entanto, o Usuário reconhece que nenhuma transmissão de dados pela internet é 100% segura
                e que, portanto, a Empresa não pode garantir a segurança absoluta dos dados transmitidos.</p>
              <p class="paragraphText">O Usuário tem direitos específicos sobre seus dados pessoais, incluindo o direito
                de acesso, correção, exclusão, portabilidade, revogação do consentimento, entre outros, conforme
                previsto na legislação aplicável. Para exercer esses direitos, o Usuário deverá entrar em contato com a
                Empresa pelos canais indicados.</p>
              <p class="paragraphText">A Empresa pode utilizar tecnologias como cookies e outras ferramentas de
                rastreamento para melhorar a experiência do Usuário no Site, personalizar o conteúdo, analisar
                tendências, administrar o Site e coletar informações demográficas. Detalhes sobre o uso dessas
                tecnologias e as opções de controle do Usuário são fornecidos na Política de Privacidade.</p>
              <p class="paragraphText">É proibida a criação de links para o Site sem a prévia autorização por escrito da
                Empresa. Qualquer link deve ser removido imediatamente mediante solicitação da Empresa.</p>
            </div>
          </div>

          <div class="disclaimerLiability" id="disclaimerLiability">
            <h2 class="sectionHeading">5. Isenção de Garantias e Limitação de Responsabilidade</h2>
            <div class="contentBlock">
              <p class="paragraphText">O Site e seu Conteúdo são fornecidos "como estão" e "conforme disponíveis", sem
                garantias de qualquer tipo, expressas ou implícitas, incluindo, mas não se limitando a, garantias
                implícitas de comercialidade, adequação a um fim específico, não infração ou disponibilidade
                ininterrupta ou livre de erros. A Empresa não garante que o Site atenderá às suas expectativas, que será
                ininterrupto, oportuno, seguro ou livre de erros, ou que os resultados que podem ser obtidos com o uso
                do Site serão precisos ou confiáveis.</p>
              <p class="paragraphText">A Empresa não se responsabiliza por quaisquer danos ou perdas resultantes do uso
                ou da incapacidade de usar o Site, incluindo, mas não se limitando a, danos diretos, indiretos,
                incidentais, punitivos, especiais ou consequenciais, lucros cessantes, perda de dados ou interrupção de
                negócios, mesmo que a Empresa tenha sido avisada da possibilidade de tais danos. Esta limitação de
                responsabilidade aplica-se a todas as causas de ação, sejam elas baseadas em contrato, ato ilícito
                (incluindo negligência), responsabilidade estrita ou qualquer outra teoria legal.</p>
              <p class="paragraphText">A Empresa não se responsabiliza por qualquer vírus, malware ou outros componentes
                prejudiciais que possam infectar o equipamento do Usuário em decorrência do acesso, uso ou navegação no
                Site ou do download de qualquer material, dados, texto, imagens, vídeo ou áudio do Site.</p>
              <p class="paragraphText">Em nenhuma circunstância a responsabilidade total da Empresa para com o Usuário
                por todos os danos, perdas e causas de ação (seja em contrato, ato ilícito, incluindo, mas não se
                limitando a, negligência, ou de outra forma) excederá o valor de R$ 100,00 (cem reais) ou o valor total
                pago pelo Usuário à Empresa, se houver, nos últimos doze meses anteriores à ocorrência do evento que deu
                origem à reclamação, o que for menor.</p>
              <p class="paragraphText">O Usuário concorda em defender, indenizar e isentar a Empresa, seus diretores,
                funcionários, afiliados, agentes, licenciadores e parceiros de negócios de e contra todas e quaisquer
                reivindicações, responsabilidades, danos, perdas e despesas, incluindo honorários advocatícios
                razoáveis, decorrentes de ou de alguma forma relacionadas ao seu acesso ou uso do Site, sua violação
                destes Termos, ou sua violação de quaisquer direitos de terceiros.</p>
            </div>
          </div>

          <div class="modificationsTermination" id="modificationsTermination">
            <h2 class="sectionHeading">6. Modificações e Rescisão</h2>
            <div class="contentBlock">
              <p class="paragraphText">A Empresa reserva-se o direito de, a seu exclusivo critério, modificar ou revisar
                estes Termos e Condições de Uso a qualquer momento. Quaisquer alterações entrarão em vigor imediatamente
                após sua publicação no Site. É responsabilidade do Usuário revisar periodicamente estes Termos para se
                manter informado sobre as atualizações. O uso continuado do Site após a publicação de quaisquer
                alterações constitui aceitação tácita das modificações.</p>
              <p class="paragraphText">A Empresa pode, a seu exclusivo critério, suspender ou encerrar o acesso do
                Usuário ao Site ou a qualquer parte dele, a qualquer momento, com ou sem justa causa, com ou sem aviso
                prévio, e sem qualquer responsabilidade para com o Usuário. As disposições destes Termos relacionadas à
                propriedade intelectual, isenção de garantias, limitação de responsabilidade, indenização e disposições
                gerais sobreviverão a qualquer rescisão destes Termos.</p>
              <p class="paragraphText">O Usuário pode rescindir estes Termos a qualquer momento, simplesmente deixando
                de usar o Site. Se o Usuário tiver uma conta, ele poderá solicitar o encerramento da mesma de acordo com
                as instruções fornecidas no Site ou entrando em contato com a Empresa. A rescisão da conta não isenta o
                Usuário de quaisquer obrigações ou responsabilidades que tenham surgido antes da rescisão.</p>
            </div>
          </div>

          <div class="generalProvisionsFinal" id="generalProvisionsFinal">
            <h2 class="sectionHeading">7. Disposições Gerais</h2>
            <div class="contentBlock">
              <p class="paragraphText">Estes Termos e Condições de Uso, juntamente com a Política de Privacidade e
                quaisquer outros avisos legais publicados pela Empresa no Site, constituem o acordo integral entre Você
                e a Empresa em relação ao uso do Site. Caso qualquer disposição destes Termos seja considerada inválida
                ou inexequível por um tribunal de jurisdição competente, tal disposição será interpretada de forma a
                refletir a intenção original das partes, e as demais disposições permanecerão em pleno vigor e efeito.
              </p>
              <p class="paragraphText">A falha da Empresa em exercer ou fazer valer qualquer direito ou disposição
                destes Termos não constituirá uma renúncia a tal direito ou disposição. Os títulos das seções nestes
                Termos são apenas para conveniência e não possuem efeito legal ou contratual.</p>
              <p class="paragraphText">Estes Termos e Condições de Uso são regidos e interpretados de acordo com as leis
                do país onde a Empresa está estabelecida, sem considerar seus conflitos de disposições legais. As partes
                elegem o foro da comarca da sede da Empresa para dirimir quaisquer dúvidas ou litígios decorrentes
                destes Termos, renunciando a qualquer outro, por mais privilegiado que seja.</p>
              <p class="paragraphText">O Usuário não poderá ceder ou transferir estes Termos, ou quaisquer direitos ou
                obrigações aqui contidos, sem o consentimento prévio por escrito da Empresa. A Empresa poderá ceder ou
                transferir estes Termos, ou quaisquer direitos ou obrigações aqui contidos, a seu exclusivo critério,
                sem aviso prévio ao Usuário.</p>
            </div>
          </div>

          <div class="contactInformation" id="contactInformation">
            <h2 class="sectionHeading">8. Informações de Contato</h2>
            <div class="contentBlock">
              <p class="paragraphText">Para quaisquer dúvidas, comentários ou solicitações relacionadas a estes Termos e
                Condições de Uso, ou para exercer seus direitos como titular de dados, o Usuário pode entrar em contato
                com a Empresa através dos seguintes canais:</p>
              <ul class="contactList">
                <li class="listItem">Endereço: Endereço: Avenida Olavo Bilac, 191, Loteamento Parque Agroindustrial,
                  Gurupi – TO, CEP 77.402‑970 – Brasil</li>
                <li class="listItem">E-mail: granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com</li>
                <li class="listItem">Telefone: 5562999247268</li>
              </ul>
              <p class="paragraphText">Agradecemos por ler e compreender nossos Termos e Condições de Uso. Seu uso
                contínuo do Site demonstra sua aceitação destes termos.</p>
            </div>
          </div>

          <div class="dateInformation" id="agreementDate">
            <p class="paragraphText">Última atualização: 2025-06-30</p>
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
            <img src="static/static/logo.svg" alt="Granja Frangos da Fazenda LTDA Logo" class="me-2"
              style="height: 40px;">
            <span class="fw-bold text-white h5 mb-0">Granja Frangos da Fazenda</span>
          </a>
          <p class="small text-light-beige">Qualidade e frescor direto da nossa fazenda para a sua mesa. Produtos
            naturais, sem antibióticos, com o carinho que sua família merece.</p>
        </div>
        <div class="col-md-2 mb-4">
          <h5 class="text-ochre mb-3">Navegação</h5>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="index.php#sobre" class="text-decoration-none text-light-beige">Sobre Nós</a></li>
            <li class="mb-2"><a href="index.php#produtos" class="text-decoration-none text-light-beige">Produtos</a>
            </li>
            <li class="mb-2"><a href="index.php#faq" class="text-decoration-none text-light-beige">FAQ</a></li>
            <li class="mb-2"><a href="index.php#contato" class="text-decoration-none text-light-beige">Contato</a></li>
          </ul>
        </div>
        <div class="col-md-3 mb-4">
          <h5 class="text-ochre mb-3">Políticas e Termos</h5>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="privacy-info.php" class="text-decoration-none text-light-beige">Política de
                Privacidade</a></li>
            <li class="mb-2"><a href="user-agreement.php" class="text-decoration-none text-light-beige">Termos de
                Uso</a></li>
            <li class="mb-2"><a href="legal-disclaimer.php" class="text-decoration-none text-light-beige">Isenção de
                Responsabilidade</a></li>
            <li class="mb-2"><a href="cancel.php" class="text-decoration-none text-light-beige">Política de
                Devolução</a></li>
            <li class="mb-2"><a href="shipping-info.php" class="text-decoration-none text-light-beige">Política de
                Entrega</a></li>
            <li class="mb-2"><a href="cookies.php" class="text-decoration-none text-light-beige">Política de Cookies</a>
            </li>
          </ul>
        </div>
        <div class="col-md-3 mb-4">
          <h5 class="text-ochre mb-3">Contato</h5>
          <ul class="list-unstyled small text-light-beige">
            <li class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i> Endereço: Avenida Olavo Bilac, 191, Loteamento
              Parque Agroindustrial, Gurupi – TO, CEP 77.402‑970 – Brasil</li>
            <li class="mb-2"><i class="bi bi-telephone-fill me-2"></i> <a href="tel:5562999247268"
                class="text-decoration-none text-light-beige">5562999247268</a></li>
            <li class="mb-2"><i class="bi bi-envelope-fill me-2"></i> <a
                href="mailto:granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com"
                class="text-decoration-none text-light-beige">granja-frangos-da-fazenda ltda-accounts@mail.yahoo.com</a>
            </li>
          </ul>
        </div>
      </div>
      <hr class="border-light-beige opacity-25 mt-4 mb-3">
      <div class="text-center small text-light-beige">
        &copy; 2025 Granja Frangos da Fazenda LTDA. Todos os direitos reservados. CNPJ: Granja Frangos da Fazenda LTDA –
        CNPJ: 57.428.596/0001‑42
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JavaScript Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom JavaScript -->
  <script src="static/index.js"></script>
</body>

</html>