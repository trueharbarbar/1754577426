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
      <a href="cookies.php" class="text-decoration-underline text-white">política de cookies</a>.</p>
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
        <div class="policyWrapper" id="returnPolicyDocument">
          <div class="policyHeader" id="policyIntroduction">
            <p class="introductoryText">Na Granja Frangos da Fazenda LTDA, valorizamos a sua satisfação e confiança em
              nossos produtos e serviços. Esta Política de Trocas e Devoluções foi elaborada com o objetivo de garantir
              uma experiência de compra transparente e segura, em conformidade com as leis e regulamentações vigentes de
              proteção ao consumidor. Nosso compromisso é assegurar que seus direitos sejam respeitados e que qualquer
              processo de troca ou devolução seja conduzido de forma clara, eficiente e justa.</p>
            <p class="introductoryText">Recomendamos a leitura atenta de todas as informações contidas neste documento
              para que você esteja plenamente ciente dos procedimentos e condições aplicáveis. Ao realizar uma compra em
              nossa plataforma, você concorda com os termos aqui estabelecidos.</p>
          </div>

          <div class="policySection" id="generalConditions">
            <h2 class="sectionHeading">Condições Gerais para Troca ou Devolução</h2>
            <p class="sectionDescription">Para que um processo de troca ou devolução seja elegível, é fundamental que o
              produto e a solicitação atendam a certas condições essenciais:</p>
            <ul class="conditionList">
              <li class="conditionItem">
                <p class="itemDetail"><strong class="conditionTitle">Estado do Produto:</strong> O produto deve ser
                  devolvido em sua embalagem original, sem indícios de uso, montagem, manuseio indevido ou dano de
                  qualquer natureza. Todos os acessórios, manuais, peças, componentes e brindes que o acompanham devem
                  ser incluídos na devolução.</p>
              </li>
              <li class="conditionItem">
                <p class="itemDetail"><strong class="conditionTitle">Integridade da Embalagem:</strong> A embalagem
                  original do produto não pode apresentar avarias, rasgos, amassados ou qualquer tipo de deterioração
                  que impeça sua revenda ou que comprometa a integridade do item.</p>
              </li>
              <li class="conditionItem">
                <p class="itemDetail"><strong class="conditionTitle">Nota Fiscal/Comprovante de Compra:</strong> É
                  indispensável a apresentação da Nota Fiscal Eletrônica (NF-e) ou do Danfe (Documento Auxiliar da Nota
                  Fiscal Eletrônica), ou qualquer outro comprovante de compra válido. Este documento é a garantia da sua
                  aquisição e é necessário para a validação do processo de troca ou devolução.</p>
              </li>
              <li class="conditionItem">
                <p class="itemDetail"><strong class="conditionTitle">Prazo de Solicitação:</strong> A solicitação de
                  troca ou devolução deve ser comunicada à nossa Central de Atendimento dentro dos prazos estipulados
                  por esta política, que variam conforme o motivo da solicitação (arrependimento ou defeito).</p>
              </li>
              <li class="conditionItem">
                <p class="itemDetail"><strong class="conditionTitle">Conformidade com a Inspeção:</strong> Todos os
                  produtos devolvidos passarão por uma análise interna para verificar a conformidade com as condições
                  aqui estabelecidas. Caso alguma das condições não seja atendida, a Granja Frangos da Fazenda LTDA
                  reserva-se o direito de não aceitar a troca ou devolução, reenviando o produto ao cliente.</p>
              </li>
            </ul>
          </div>

          <div class="policySection" id="rightOfRepentance">
            <h2 class="sectionHeading">Direito de Arrependimento (Devolução por Desistência)</h2>
            <p class="sectionDescription">Conforme a legislação vigente de proteção ao consumidor, o cliente possui o
              direito de desistir da compra realizada online ou por outros meios não presenciais, sem a necessidade de
              justificar o motivo, dentro de um prazo determinado.</p>
            <ul class="repentanceDetails">
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Prazo:</strong> O prazo para manifestar o direito de
                  arrependimento é de <strong>7 (sete) dias corridos</strong>, contados a partir da data de recebimento
                  do produto em seu endereço ou da data de retirada, no caso de compras com retirada em ponto físico.
                </p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Condições:</strong> Para exercer o direito de
                  arrependimento, o produto deve ser devolvido em sua embalagem original, sem indícios de uso, com todos
                  os acessórios, manuais e a Nota Fiscal. Produtos que apresentem qualquer sinal de uso, dano ou
                  violação da embalagem original não serão aceitos para devolução por arrependimento.</p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Custo do Frete:</strong> Em casos de devolução por
                  arrependimento, os custos de frete para o retorno do produto ao nosso centro de distribuição serão de
                  responsabilidade da Granja Frangos da Fazenda LTDA.</p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Reembolso:</strong> Após o recebimento e a análise do
                  produto em nosso centro de distribuição, e confirmada a conformidade com as condições de devolução, o
                  valor integral pago pelo produto, incluindo o frete original da compra (se houver sido cobrado), será
                  reembolsado ao cliente. Os métodos de reembolso estão detalhados na seção "Formas de Reembolso".</p>
              </li>
            </ul>
          </div>

          <div class="policySection" id="defectiveProduct">
            <h2 class="sectionHeading">Troca ou Devolução por Defeito no Produto</h2>
            <p class="sectionDescription">A Granja Frangos da Fazenda LTDA garante a qualidade de seus produtos. Caso o
              item adquirido apresente algum defeito de fabricação, o cliente poderá solicitar a troca ou devolução de
              acordo com as seguintes condições:</p>
            <ul class="defectDetails">
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Prazo para Defeitos Aparente ou de Fácil
                    Constatação:</strong> Para produtos que apresentem defeitos de fácil constatação (aqueles que podem
                  ser percebidos logo no momento do recebimento ou uso inicial), o prazo para a reclamação é de
                  <strong>30 (trinta) dias corridos</strong> para produtos não duráveis e <strong>90 (noventa) dias
                    corridos</strong> para produtos duráveis, contados a partir da data de recebimento do produto. É
                  fundamental que o cliente inspecione o produto imediatamente após o recebimento.</p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Prazo para Defeitos Ocultos:</strong> Para defeitos
                  ocultos (aqueles que não são percebidos de imediato e surgem após certo tempo de uso), o prazo para a
                  reclamação também é de 30 ou 90 dias, dependendo da durabilidade do produto, mas a contagem se inicia
                  a partir do momento em que o defeito é constatado pelo consumidor.</p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Processo de Análise:</strong> Todos os produtos com
                  suposto defeito serão submetidos a uma análise técnica por nossa equipe ou por um serviço autorizado
                  do fabricante. O prazo para esta análise é de até <strong>30 (trinta) dias corridos</strong>, a partir
                  do recebimento do produto em nosso centro de distribuição.</p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Soluções em Caso de Defeito Confirmado:</strong>
                <ul class="solutionList">
                  <li class="solutionItem"><strong>Reparo:</strong> Se o defeito for passível de reparo, o produto será
                    consertado e devolvido ao cliente.</li>
                  <li class="solutionItem"><strong>Troca:</strong> Caso o reparo não seja possível ou o prazo de 30 dias
                    para análise/reparo seja excedido, o cliente poderá optar pela troca do produto por outro idêntico
                    (se disponível em estoque) ou por um produto de valor equivalente.</li>
                  <li class="solutionItem"><strong>Crédito:</strong> O cliente poderá optar por receber um crédito no
                    valor do produto para futuras compras em nossa loja.</li>
                  <li class="solutionItem"><strong>Reembolso:</strong> Se nenhuma das opções anteriores for satisfatória
                    ou viável, o valor pago pelo produto será reembolsado integralmente, conforme as formas de reembolso
                    descritas abaixo.</li>
                </ul>
                </p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Custo do Frete:</strong> Em casos de troca ou
                  devolução por defeito comprovado, os custos de frete para o retorno do produto e o envio do novo (se
                  aplicável) serão de responsabilidade da Granja Frangos da Fazenda LTDA.</p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Exclusões:</strong> Defeitos causados por mau uso,
                  instalação inadequada, quedas, exposição a condições adversas, desgaste natural, ou qualquer outra
                  condição que não seja um defeito de fabricação, não serão cobertos por esta política. Nesses casos, o
                  produto será reenviado ao cliente, com os custos de frete por sua conta.</p>
              </li>
            </ul>
          </div>

          <div class="policySection" id="returnProcessSteps">
            <h2 class="sectionHeading">Como Solicitar a Troca ou Devolução</h2>
            <p class="sectionDescription">Para iniciar o processo de troca ou devolução, siga os passos abaixo:</p>
            <ol class="processStepsList">
              <li class="processStepItem">
                <p class="stepDetail"><strong class="stepTitle">1. Contato com a Central de Atendimento:</strong> Entre
                  em contato com nossa Central de Atendimento através dos canais disponíveis em nosso site. Informe o
                  número do seu pedido, o nome do produto que deseja trocar ou devolver e o motivo da solicitação
                  (arrependimento, defeito, etc.).</p>
              </li>
              <li class="processStepItem">
                <p class="stepDetail"><strong class="stepTitle">2. Recebimento das Instruções:</strong> Após a sua
                  solicitação, nossa equipe enviará as instruções detalhadas sobre como proceder com a devolução do
                  produto. Isso pode incluir um código de postagem reversa para envio pelos Correios ou orientações para
                  coleta por transportadora, dependendo do tamanho e tipo do produto.</p>
              </li>
              <li class="processStepItem">
                <p class="stepDetail"><strong class="stepTitle">3. Preparação do Produto para Envio:</strong> Embale o
                  produto cuidadosamente em sua embalagem original, juntamente com todos os acessórios, manuais e a Nota
                  Fiscal. Se a embalagem original estiver danificada, utilize uma embalagem resistente que proteja o
                  produto durante o transporte. Anexe a Nota Fiscal do lado de fora da embalagem, em um envelope
                  plástico transparente, para facilitar a identificação.</p>
              </li>
              <li class="processStepItem">
                <p class="stepDetail"><strong class="stepTitle">4. Envio do Produto:</strong> Siga as instruções
                  fornecidas para postar o produto nos Correios ou aguardar a coleta pela transportadora. Certifique-se
                  de que o produto seja enviado dentro do prazo estipulado para que a solicitação seja válida.</p>
              </li>
              <li class="processStepItem">
                <p class="stepDetail"><strong class="stepTitle">5. Análise e Resolução:</strong> Assim que o produto for
                  recebido em nosso centro de distribuição, ele passará por uma análise interna para verificar a
                  conformidade com as condições de troca ou devolução. Este processo pode levar até 5 (cinco) dias úteis
                  para devolução por arrependimento e até 30 (trinta) dias corridos para análise de defeito. Após a
                  conclusão da análise, entraremos em contato para informar sobre a resolução (reembolso, troca, reparo
                  ou reenvio do produto).</p>
              </li>
            </ol>
          </div>

          <div class="policySection" id="refundMethods">
            <h2 class="sectionHeading">Formas de Reembolso</h2>
            <p class="sectionDescription">O reembolso dos valores pagos será realizado de acordo com a forma de
              pagamento original da compra, após a aprovação da devolução ou cancelamento pela nossa equipe. Os prazos
              para efetivação do reembolso podem variar conforme a modalidade:</p>
            <ul class="refundOptionsList">
              <li class="refundOptionItem">
                <p class="optionDetail"><strong class="optionTitle">Cartão de Crédito:</strong> O estorno será
                  solicitado à administradora do cartão de crédito. O prazo para que o valor seja creditado em sua
                  fatura pode variar de acordo com a operadora do cartão e a data de fechamento da sua fatura, podendo
                  levar de 1 a 2 faturas subsequentes para ser visualizado. Este procedimento é de responsabilidade da
                  administradora do cartão.</p>
              </li>
              <li class="refundOptionItem">
                <p class="optionDetail"><strong class="optionTitle">Boleto Bancário ou Débito Online:</strong> O
                  reembolso será efetuado via transferência bancária para a conta corrente do titular da compra (mesmo
                  CPF/CNPJ). É fundamental que os dados bancários informados sejam do titular da compra para evitar
                  fraudes. O prazo para o crédito em conta é de até 10 (dez) dias úteis após a aprovação da devolução e
                  o fornecimento dos dados bancários completos.</p>
              </li>
              <li class="refundOptionItem">
                <p class="optionDetail"><strong class="optionTitle">Pix:</strong> O reembolso será efetuado via Pix para
                  a mesma chave utilizada na compra ou para uma chave Pix informada pelo cliente, desde que seja do
                  mesmo titular da compra (mesmo CPF/CNPJ). O prazo para o crédito em conta é de até 3 (três) dias úteis
                  após a aprovação da devolução.</p>
              </li>
              <li class="refundOptionItem">
                <p class="optionDetail"><strong class="optionTitle">Crédito em Loja:</strong> O cliente poderá optar por
                  receber um crédito no valor do produto para ser utilizado em futuras compras na Granja Frangos da
                  Fazenda LTDA. O crédito terá validade de 1 (um) ano a partir da data de emissão e será disponibilizado
                  em sua conta de cliente após a aprovação da devolução.</p>
              </li>
            </ul>
            <p class="refundNote">Em todos os casos, o valor a ser reembolsado será o valor efetivamente pago pelo
              produto, descontando eventuais cupons de desconto ou promoções aplicadas no momento da compra. Os custos
              de frete original da compra serão reembolsados apenas em casos de arrependimento ou defeito comprovado,
              conforme descrito nas seções específicas.</p>
          </div>

          <div class="policySection" id="nonReturnableItems">
            <h2 class="sectionHeading">Categorias de Produtos Não Sujeitos a Troca ou Devolução</h2>
            <p class="sectionDescription">Para garantir a segurança, higiene e integridade de nossos produtos e de
              nossos clientes, algumas categorias de itens não são elegíveis para troca ou devolução, exceto em casos de
              defeito de fabricação comprovado e dentro dos prazos legais:</p>
            <ul class="exclusionList">
              <li class="exclusionItem">
                <p class="itemDetail"><strong class="exclusionTitle">Produtos Personalizados:</strong> Itens que foram
                  fabricados ou adaptados especificamente para o cliente (com gravação de nome, medidas especiais, cores
                  exclusivas, etc.), uma vez que sua revenda se torna inviável.</p>
              </li>
              <li class="exclusionItem">
                <p class="itemDetail"><strong class="exclusionTitle">Produtos Perecíveis:</strong> Alimentos, bebidas e
                  outros produtos com data de validade que possam se deteriorar rapidamente ou perder suas propriedades.
                </p>
              </li>
              <li class="exclusionItem">
                <p class="itemDetail"><strong class="exclusionTitle">Produtos de Higiene Pessoal e Cosméticos:</strong>
                  Itens como maquiagens, cremes, perfumes, produtos de cabelo, roupas íntimas, biquínis, cuecas, meias,
                  e outros produtos que, uma vez abertos ou usados, possam comprometer a higiene e saúde de outros
                  consumidores.</p>
              </li>
              <li class="exclusionItem">
                <p class="itemDetail"><strong class="exclusionTitle">Softwares, Jogos e Mídias Digitais:</strong>
                  Produtos que são ativados, registrados ou baixados digitalmente, uma vez que o acesso ao conteúdo é
                  concedido no momento da compra.</p>
              </li>
              <li class="exclusionItem">
                <p class="itemDetail"><strong class="exclusionTitle">Livros e Revistas:</strong> Em casos de devolução
                  por arrependimento, apenas se estiverem lacrados e sem indícios de uso ou manuseio que deprecie o
                  item.</p>
              </li>
              <li class="exclusionItem">
                <p class="itemDetail"><strong class="exclusionTitle">Produtos em Promoção ou Saldão:</strong> Itens
                  adquiridos em promoções especiais, saldões ou com descontos significativos, podem ter condições
                  específicas de troca e devolução informadas claramente no momento da compra. Nesses casos, o direito
                  de arrependimento e a garantia por defeito de fabricação ainda são assegurados, mas outras formas de
                  troca podem ser limitadas.</p>
              </li>
              <li class="exclusionItem">
                <p class="itemDetail"><strong class="exclusionTitle">Produtos com Embalagem Viola ou Ausente:</strong>
                  Itens que não retornem em sua embalagem original completa, com todos os lacres intactos (quando
                  aplicável), ou que apresentem sinais de uso não serão aceitos, exceto em casos de defeito de
                  fabricação comprovado.</p>
              </li>
            </ul>
            <p class="exclusionNote">Esta lista não é exaustiva e outras exceções podem ser aplicadas com base na
              natureza do produto e nas regulamentações específicas, sempre com a devida comunicação ao cliente no
              momento da compra.</p>
          </div>

          <div class="policySection" id="exchangeSpecifics">
            <h2 class="sectionHeading">Política de Troca Específica (Não por Defeito)</h2>
            <p class="sectionDescription">Além das condições de arrependimento e defeito, a Granja Frangos da
              Fazenda LTDA pode oferecer a possibilidade de troca de produtos por outros motivos (ex: tamanho incorreto,
              cor diferente), a critério da empresa e dentro de condições específicas:</p>
            <ul class="exchangeDetails">
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Prazo para Troca:</strong> O prazo para solicitar a
                  troca por motivo diferente de defeito ou arrependimento é de até <strong>30 (trinta) dias
                    corridos</strong> a partir do recebimento do produto, mas está sujeito à nossa aprovação e
                  disponibilidade de estoque.</p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Condições:</strong> O produto deve estar em perfeitas
                  condições, sem indícios de uso, na embalagem original, com todos os acessórios e Nota Fiscal.</p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Custos de Frete:</strong> Nestes casos, os custos de
                  frete para o retorno do produto à Granja Frangos da Fazenda LTDA e para o envio do novo produto são de
                  responsabilidade do cliente.</p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Diferença de Valores:</strong>
                <ul class="valueDifference">
                  <li class="valueOption">Se o novo produto escolhido tiver um valor superior ao produto original, o
                    cliente deverá pagar a diferença.</li>
                  <li class="valueOption">Se o novo produto tiver um valor inferior, a diferença poderá ser convertida
                    em crédito para futuras compras ou reembolsada, conforme nossa política de reembolso.</li>
                </ul>
                </p>
              </li>
              <li class="detailItem">
                <p class="itemContent"><strong class="detailTitle">Disponibilidade:</strong> A troca estará sujeita à
                  disponibilidade de estoque do produto desejado no momento da solicitação. Caso o produto não esteja
                  disponível, o cliente poderá optar por um crédito em loja ou reembolso, conforme a situação.</p>
              </li>
            </ul>
          </div>

          <div class="policySection" id="dataPrivacyNote">
            <h2 class="sectionHeading">Tratamento de Dados Pessoais no Processo de Devolução</h2>
            <p class="sectionDescription">Durante o processo de troca ou devolução, coletaremos e utilizaremos seus
              dados pessoais, como nome completo, CPF, endereço, informações de contato e dados bancários. Estas
              informações são estritamente necessárias para a gestão eficiente da sua solicitação, para a emissão de
              documentos fiscais (como notas de devolução) e para a realização de reembolsos.</p>
            <p class="sectionDescription">A Granja Frangos da Fazenda LTDA compromete-se a proteger a privacidade de
              seus dados, utilizando-os exclusivamente para os fins relacionados à sua solicitação de troca ou
              devolução. Todos os dados serão tratados em conformidade com a nossa Política de Privacidade geral, que
              detalha como coletamos, usamos, armazenamos e protegemos suas informações. Seus dados não serão
              compartilhados com terceiros para fins não relacionados ao processamento da sua solicitação, a menos que
              exigido por lei.</p>
          </div>

          <div class="policySection" id="finalConsiderations">
            <h2 class="sectionHeading">Disposições Finais</h2>
            <p class="sectionDescription">A Granja Frangos da Fazenda LTDA se reserva o direito de modificar esta
              Política de Trocas e Devoluções a qualquer momento, sem aviso prévio, sempre visando aprimorar nossos
              serviços e garantir a conformidade com a legislação. Quaisquer alterações serão publicadas em nosso site e
              entrarão em vigor imediatamente após a publicação.</p>
            <p class="sectionDescription">Em caso de dúvidas ou para mais informações sobre qualquer um dos termos desta
              política, pedimos que entre em contato com nossa Central de Atendimento. Nossa equipe está à disposição
              para auxiliá-lo e garantir que sua experiência de compra seja sempre positiva.</p>
          </div>

          <div class="policySection" id="contactInformation">
            <h2 class="sectionHeading">Canais de Atendimento</h2>
            <p class="sectionDescription">Para qualquer dúvida, solicitação de troca ou devolução, ou para obter
              assistência, entre em contato conosco através dos seguintes canais:</p>
            <ul class="contactList">
              <li class="contactItem">
                <p class="contactDetail"><strong class="contactType">E-mail:</strong> [Endereço de E-mail de Atendimento
                  ao Cliente]</p>
              </li>
              <li class="contactItem">
                <p class="contactDetail"><strong class="contactType">Telefone:</strong> [Número de Telefone de
                  Atendimento ao Cliente]</p>
              </li>
              <li class="contactItem">
                <p class="contactDetail"><strong class="contactType">Chat Online:</strong> Disponível em nosso site
                  durante o horário comercial.</p>
              </li>
              <li class="contactItem">
                <p class="contactDetail"><strong class="contactType">Formulário de Contato:</strong> Preencha o
                  formulário disponível na seção "Contato" do nosso site.</p>
              </li>
            </ul>
            <p class="contactNote">Nosso horário de atendimento é de segunda a sexta-feira, das [Horário de Início] às
              [Horário de Fim], exceto feriados.</p>
          </div>

          <div class="policyFooter" id="policyUpdateDate">
            <p class="updateDate">Esta Política de Trocas e Devoluções foi atualizada pela última vez em: 2025-07-18.
            </p>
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