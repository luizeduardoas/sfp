<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");

// links dos vídeos explicativos (vazio = mostra o espaço reservado); aceita URL de incorporação (embed)
$videos = array('casos' => '', 'livre' => '');

$header = new GHeaderPainel('Simuladores');
$header->show();
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><span class="atual">Simuladores</span></div>
<h1 class="painel-titulo">Qual simulador você quer usar?</h1>
<p class="painel-subtitulo">Os dois usam as mesmas regras do programa. A diferença está em quem informa os dados: você, de uma venda real, ou o sistema, em uma situação pronta para treino.</p>

<div class="sim-escolha">
    <section class="sim-op casos">
        <span class="sim-rotulo">Treino com situações prontas</span>
        <div class="sim-topo">
            <div class="icone"><?php echo iconeSimulador('casos', 32); ?></div>
            <h2>Simulador por casos</h2>
        </div>
        <p class="sim-resumo">O sistema apresenta um caso pronto, com paciente, receita e medicamentos. Você decide o que dispensar e confere o resultado.</p>

        <div class="sim-video">
            <?php if (!empty($videos["casos"])) { ?>
            <iframe src="<?php echo htmlspecialchars($videos["casos"], ENT_QUOTES, 'UTF-8'); ?>" title="Vídeo" allowfullscreen loading="lazy"></iframe>
            <?php } else { ?>
        <div class="sim-tela" aria-hidden="true">
            <div class="sim-barra"><i></i><i></i><i></i></div>
            <div class="sim-corpo">
                <div class="sim-caso"><span class="sim-etiqueta">Caso 07</span><span>Paciente 58 anos · receita de 2 itens</span></div>
                <div class="sim-balao"><i class="uil uil-file-medical-alt"></i><span>Receita com validade em 12 dias. O que fazer?</span></div>
                <div class="sim-item"><b></b><span>Medicamento A</span><em>Qtd. 2</em></div>
                <div class="sim-item"><b></b><span>Medicamento B</span><em>Qtd. 1</em></div>
                <div class="sim-acoes"><span class="ok">Autorizar</span><span class="no">Negar</span></div>
                <div class="sim-resultado ok"><i class="uil uil-check-circle"></i> Você acertou! Veja a explicação</div>
            </div>
        </div>
            <div class="sim-play"><i class="uil uil-play"></i><span>Vídeo explicativo em breve</span></div>
            <?php } ?>
        </div>

        <h3 class="sim-sub">Como funciona</h3>
        <ol class="sim-passos">
            <li>O sistema sorteia um caso pronto, com paciente, receita e medicamentos.</li>
            <li>Você analisa a situação e decide: autorizar ou negar a dispensação.</li>
            <li>O sistema mostra o resultado das regras do programa e explica o motivo.</li>
        </ol>
        <p class="sim-quando"><b>Use quando:</b> quiser treinar ou capacitar operadores com situações do dia a dia.</p>
        <a class="sim-botao azul" href="<?php echo URL_SYS; ?>painel/casos/">Começar um caso <i class="uil uil-arrow-right"></i></a>
    </section>
    <section class="sim-op livre">
        <span class="sim-rotulo">Venda real do balcão</span>
        <div class="sim-topo">
            <div class="icone"><?php echo iconeSimulador('livre', 32); ?></div>
            <h2>Simulação livre</h2>
        </div>
        <p class="sim-resumo">Você informa os dados da venda de verdade e o sistema mostra se a dispensação seria autorizada, antes de atender o paciente.</p>

        <div class="sim-video">
            <?php if (!empty($videos["livre"])) { ?>
            <iframe src="<?php echo htmlspecialchars($videos["livre"], ENT_QUOTES, 'UTF-8'); ?>" title="Vídeo" allowfullscreen loading="lazy"></iframe>
            <?php } else { ?>
        <div class="sim-tela" aria-hidden="true">
            <div class="sim-barra"><i></i><i></i><i></i></div>
            <div class="sim-corpo">
                <div class="sim-linha"><span class="sim-campo g">CPF do paciente</span><span class="sim-campo p">UF</span></div>
                <div class="sim-linha"><span class="sim-campo g">Dados da receita</span><span class="sim-campo p">Data</span></div>
                <div class="sim-item"><b></b><span>Medicamento</span><em>Qtd. 2</em><em>R$ 18,90</em></div>
                <div class="sim-item"><b></b><span>Medicamento</span><em>Qtd. 1</em><em>R$ 32,40</em></div>
                <div class="sim-resultado ok"><i class="uil uil-check-circle"></i> Autorizado · Ministério paga R$ 41,20</div>
            </div>
        </div>
            <div class="sim-play"><i class="uil uil-play"></i><span>Vídeo explicativo em breve</span></div>
            <?php } ?>
        </div>

        <h3 class="sim-sub">Como funciona</h3>
        <ol class="sim-passos">
            <li>Você informa o CPF do paciente, os dados da receita e os medicamentos.</li>
            <li>O sistema aplica as regras do programa e mostra se a dispensação seria autorizada.</li>
            <li>Você vê o valor do Ministério e do paciente e pode imprimir o comprovante.</li>
        </ol>
        <p class="sim-quando"><b>Use quando:</b> for atender uma venda real e quiser conferir a autorização.</p>
        <a class="sim-botao" href="<?php echo URL_SYS; ?>painel/real/">Nova simulação <i class="uil uil-arrow-right"></i></a>
    </section>
</div>
<?php
$footer = new GFooterPainel();
$footer->show();
?>
