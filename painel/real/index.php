<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");
GF::import(array("estado"));

$empresaSessao = carregarEmpresaSessao();
$ufPadrao = is_null($empresaSessao) ? '' : $empresaSessao->getEst_cha_sigla();
unset($_SESSION["painel_itens"]);
$dadosCorrecao = null;
if (!empty($_GET["corrigir"])) {
    $dadosCorrecao = painelDadosCorrecao((int) $_GET["corrigir"]);
    if (!is_null($dadosCorrecao) && $dadosCorrecao["tipo"] == 'R') {
        $_SESSION["painel_itens"] = $dadosCorrecao["itens"];
    } else {
        $dadosCorrecao = null;
    }
}

$estadoDao = new EstadoDao();
$htmlEstado = '';
$htmlUF = '<option value=""></option>';
foreach ($estadoDao->select("WHERE est_cha_status = 'A'") as $estado) {
    $sel = ($ufPadrao == $estado->getEst_cha_sigla()) ? ' selected ' : '';
    $htmlEstado .= '<option value="' . $estado->getEst_cha_sigla() . '"' . $sel . '>' . $estado->getEst_var_descricao() . ' (' . $estado->getEst_cha_sigla() . ')</option>';
    $htmlUF .= '<option value="' . $estado->getEst_cha_sigla() . '">' . $estado->getEst_var_descricao() . ' (' . $estado->getEst_cha_sigla() . ')</option>';
}

$header = new GHeaderPainel('Simulação livre');
$header->show();
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><span class="atual">Simulação livre</span></div>
<h1 class="painel-titulo">Simulação livre</h1>
<p class="painel-subtitulo">Informe o CPF, a receita e os medicamentos como no balcão. O sistema aplica as regras do programa e mostra o resultado.</p>

<?php if (is_null($empresaSessao)) { ?>
    <div class="painel-caixa-aviso">A simulação livre usa os pacientes da sua empresa. Escolha um perfil vinculado a uma empresa para usar esta tela.</div>
<?php } else { ?>
    <div id="sfp-aviso"></div>
    <div class="painel-colunas">
        <div class="principal">
            <section class="painel-bloco">
                <div class="painel-passo"><span class="num">1</span><h2>Paciente</h2></div>
                <div class="painel-linha">
                    <div class="painel-campo campo-cpf"><label for="cpf">CPF do paciente</label><input id="cpf" class="m-cpf" placeholder="000.000.000-00" autocomplete="off"></div>
                    <div class="painel-campo" style="flex:0 0 auto"><button type="button" id="btn-consultar" class="painel-btn">Consultar CPF</button></div>
                </div>
                <div id="pac-inicial" style="font-size:14px;color:var(--pn-suave)">Informe o CPF e clique em Consultar. Se o paciente ainda não existir na sua empresa, você poderá cadastrá-lo.</div>
                <div id="pac-encontrado" class="painel-caixa-ok" style="display:none">
                    <i class="uil uil-check-circle" style="font-size:30px;color:var(--pn-verde)"></i>
                    <div style="flex:1"><div id="pac-nome" style="font-weight:700;font-size:16px"></div><div id="pac-detalhe" style="font-size:14px;color:#2F4A3D"></div></div>
                    <span class="painel-chip ok" style="background:#fff;border:1px solid #BFDFC9">Cadastro encontrado</span>
                </div>
                <div id="pac-novo" style="display:none">
                    <div class="painel-caixa-aviso" style="margin-bottom:16px"><b>CPF ainda não cadastrado.</b> Informe os dados abaixo. Eles ficam salvos na sua empresa e não serão pedidos novamente nas próximas simulações com este CPF.</div>
                    <div class="painel-grade" style="grid-template-columns:2fr 1fr 1fr">
                        <div class="painel-campo"><label for="nome">Nome completo</label><input id="nome" maxlength="100"></div>
                        <div class="painel-campo"><label for="nasc">Data de nascimento</label><input id="nasc" class="m-data" placeholder="dd/mm/aaaa"></div>
                        <div class="painel-campo"><label for="sexo">Sexo</label><select id="sexo"><option value="F">Feminino</option><option value="M">Masculino</option></select></div>
                    </div>
                    <button type="button" id="btn-salvar-pac" class="painel-btn">Salvar paciente</button>
                </div>
            </section>

            <section class="painel-bloco">
                <div class="painel-passo"><span class="num">2</span><h2>Receita e médico</h2></div>
                <div class="painel-grade g4">
                    <div class="painel-campo"><label for="dp">Data da prescrição</label><input id="dp" class="m-data" placeholder="dd/mm/aaaa"></div>
                    <div class="painel-campo"><label for="uf">Estado da farmácia</label><select id="uf"><?php echo $htmlEstado; ?></select></div>
                    <div class="painel-campo"><label for="crm">CRM</label><input id="crm" placeholder="Ex.: 123456" maxlength="10"></div>
                    <div class="painel-campo"><label for="crmuf">UF do CRM</label><select id="crmuf"><?php echo $htmlUF; ?></select></div>
                </div>
                <div id="info-med" class="sfp-info"></div>
            </section>

            <section class="painel-bloco">
                <div class="painel-passo"><span class="num">3</span><h2>Medicamentos</h2></div>
                <div class="painel-linha">
                    <div class="painel-campo" style="flex:1 1 220px"><label for="ean">Código de barras (EAN)</label><input id="ean" placeholder="Digite o código" autocomplete="off"></div>
                    <div class="painel-campo" style="flex:0 0 150px"><label for="qtd">Caixas</label><input id="qtd" value="1"></div>
                    <div class="painel-campo" style="flex:0 0 150px"><label for="pr">Preço por caixa (R$)</label><input id="pr" placeholder="0,00"></div>
                    <div class="painel-campo" style="flex:0 0 150px"><label for="pos">Posologia (por dia)</label><input id="pos" value="0"></div>
                    <div class="painel-campo" style="flex:0 0 auto"><button type="button" id="btn-add" class="painel-btn secundario"><i class="uil uil-plus"></i> Adicionar</button></div>
                </div>
                <div id="sfp-med" style="display:none;margin-bottom:12px"><b id="sfp-med-nome"></b><div id="sfp-med-detalhe" style="font-size:13px;color:var(--pn-suave)"></div></div>
                <div style="font-size:13px;color:var(--pn-suave);margin-bottom:8px">Ao informar o EAN, o nome, o princípio ativo e a apresentação aparecem automaticamente.</div>
                <div style="overflow-x:auto">
                    <table class="painel-tabela" id="sfp-itens"><thead><tr><th>EAN</th><th>Medicamento</th><th>Caixas</th><th>Preço</th><th>Total</th><th></th></tr></thead><tbody></tbody></table>
                </div>
            </section>
        </div>

        <aside class="painel-resumo">
            <h2>Resumo da simulação</h2>
            <div class="linha"><span>Paciente</span><span id="res-pac" style="font-weight:600;text-align:right">Não informado</span></div>
            <div class="linha"><span>Itens</span><span id="sfp-resumo-itens" style="font-weight:600">0</span></div>
            <div class="linha total"><span style="color:var(--pn-suave)">Total informado</span><span id="sfp-resumo-total">R$ 0,00</span></div>
            <button type="button" id="btn-solicitar" class="painel-btn grande" style="width:100%;margin-top:8px">Solicitar pré-autorização</button>
            <p style="margin:16px 0 0;font-size:13px;line-height:1.5;color:var(--pn-suave)">O resultado mostra, por item, se foi autorizado, quanto o Ministério da Saúde paga e quanto o paciente paga.</p>
        </aside>
    </div>
<?php } ?>
<?php
$footer = new GFooterPainel();
$footer->addScript(URL_SYS_TEMA_SIMULADOR . 'js/simulador.js?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'js/simulador.js'));
$footer->addText(<<<'JS'
<script>
jQuery(function () {
    if (!jQuery('#btn-solicitar').length) return;
    SFP.init(window.SFP_URL);
    var pacienteOk = false;
    function mostrar(qual) {
        jQuery('#pac-inicial,#pac-encontrado,#pac-novo').hide();
        jQuery('#' + qual).show();
    }
    jQuery('#btn-consultar').on('click', function () {
        pacienteOk = false;
        jQuery('#res-pac').text('Não informado');
        SFP.post('consultarCpf', {cpf: jQuery('#cpf').val()}, function (r) {
            if (r.encontrado) {
                pacienteOk = true;
                var p = r.paciente;
                jQuery('#pac-nome').text(p.nome);
                jQuery('#pac-detalhe').text(p.sexo + (p.nascimento ? ' · nascido(a) em ' + p.nascimento : '') + ' · ' + p.idade + ' anos');
                jQuery('#res-pac').text(p.nome + ' · ' + p.idade + ' anos');
                mostrar('pac-encontrado');
            } else {
                mostrar('pac-novo');
            }
        });
    });
    jQuery('#cpf').on('input', function () { pacienteOk = false; mostrar('pac-inicial'); });
    jQuery('#btn-salvar-pac').on('click', function () {
        SFP.post('salvarPaciente', {cpf: jQuery('#cpf').val(), nome: jQuery('#nome').val(), nasc: jQuery('#nasc').val(), sexo: jQuery('#sexo').val()}, function () {
            jQuery('#btn-consultar').click();
        });
    });
    if (window.SFP_PREENCHER) { jQuery('#btn-consultar').click(); }
    jQuery('#btn-solicitar').on('click', function () {
        if (!pacienteOk) { SFP.erro('Consulte o CPF e confirme o paciente antes de solicitar.'); return; }
        SFP.post('solicitar', {tipo: 'R', cpf: jQuery('#cpf').val(), dp: jQuery('#dp').val(), uf: jQuery('#uf').val(), crm: jQuery('#crm').val(), crm_uf: jQuery('#crmuf').val()}, function (r) {
            self.location = window.SFP_URL + 'painel/resultado/' + r.sim_int_codigo + '/';
        });
    });
});
</script>
JS
);
$footer->addText('<script>window.SFP_URL = "' . URL_SYS . '";</script>');
if (!is_null($dadosCorrecao)) {
    $footer->addText(painelJsPreencher($dadosCorrecao));
}
$footer->show();
?>
