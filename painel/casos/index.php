<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");
GF::import(array("estado", "caso", "medicamentoCaso"));

$empresaSessao = carregarEmpresaSessao();
$ufPadrao = is_null($empresaSessao) ? '' : $empresaSessao->getEst_cha_sigla();
unset($_SESSION["painel_itens"]);

$estadoDao = new EstadoDao();
$htmlEstado = '';
$htmlUF = '<option value=""></option>';
foreach ($estadoDao->select("WHERE est_cha_status = 'A'") as $estado) {
    $sel = ($ufPadrao == $estado->getEst_cha_sigla()) ? ' selected ' : '';
    $htmlEstado .= '<option value="' . $estado->getEst_cha_sigla() . '"' . $sel . '>' . $estado->getEst_var_descricao() . ' (' . $estado->getEst_cha_sigla() . ')</option>';
    $htmlUF .= '<option value="' . $estado->getEst_cha_sigla() . '">' . $estado->getEst_var_descricao() . ' (' . $estado->getEst_cha_sigla() . ')</option>';
}

$casoDao = new CasoDao();
$arrCasos = $casoDao->select("WHERE cas.cas_cha_status = 'A' ORDER BY cas.cas_int_codigo");
$dadosCorrecao = null;
if (!empty($_GET["corrigir"])) {
    $dadosCorrecao = painelDadosCorrecao((int) $_GET["corrigir"]);
    if (!is_null($dadosCorrecao) && $dadosCorrecao["tipo"] == 'C') {
        $_id = (int) $dadosCorrecao["cas_int_codigo"];
        $_SESSION["painel_itens"] = $dadosCorrecao["itens"];
    } else {
        $dadosCorrecao = null;
    }
}
$casoAtual = null;
foreach ($arrCasos as $c) {
    if (is_null($casoAtual) && (empty($_id) || (int) $_id == $c->getCas_int_codigo())) {
        $casoAtual = $c;
    }
}

$header = new GHeaderPainel('Simulador por casos');
$header->show();
if (!function_exists('h')) { function h($t) { return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8'); } }
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><span class="atual">Simulador por casos</span></div>
<h1 class="painel-titulo">Simulador por casos</h1>
<p class="painel-subtitulo">Escolha um caso, copie os dados do enunciado para o formulário e solicite a pré-autorização.</p>
<?php if (is_null($casoAtual)) { ?>
    <div class="painel-caixa-aviso">Nenhum caso disponível no momento.</div>
<?php } else {
    $paciente = $casoAtual->getPaciente();
    $medico = $casoAtual->getMedico();
    $crmPartes = array($medico->getMed_var_crm(), $medico->getMed_cha_uf());
    $mcs = (new MedicamentoCasoDao())->selectByCaso($casoAtual);
    ?>
    <div id="sfp-aviso"></div>
    <div class="painel-colunas">
        <aside style="flex:0 0 300px;max-width:100%">
            <h2 style="margin:0 0 12px;font-size:20px;font-weight:700">Casos <span style="font-size:14px;font-weight:500;color:var(--pn-suave)">(<?php echo count($arrCasos); ?>)</span></h2>
            <div class="casos-lista">
            <?php foreach ($arrCasos as $c) { $sel = ($c->getCas_int_codigo() == $casoAtual->getCas_int_codigo()); ?>
                <a class="caso-item<?php echo $sel ? ' sel' : ''; ?>" href="<?php echo URL_SYS; ?>painel/casos/<?php echo $c->getCas_int_codigo(); ?>/" style="display:block;text-decoration:none;color:var(--pn-texto);background:<?php echo $sel ? 'var(--pn-verde-claro)' : '#fff'; ?>;border:1.5px solid <?php echo $sel ? 'var(--pn-verde)' : 'var(--pn-borda)'; ?>;border-radius:14px;padding:14px 16px">
                    <div style="font-size:14px;font-weight:700;color:var(--pn-verde);margin-bottom:4px">Caso <?php echo formataCodigoCaso($c->getCas_int_codigo()); ?></div>
                    <div style="font-size:13px;line-height:1.5;color:#3E4F54"><?php echo h($c->getCas_var_titulo()); ?></div>
                </a>
            <?php } ?>
            </div>
        </aside>

        <div class="principal">
            <div style="background:var(--pn-azul);color:#fff;border-radius:18px;padding:28px 32px;margin-bottom:24px">
                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px">
                    <span style="background:var(--pn-amarelo);color:var(--pn-azul);font-weight:700;font-size:13px;padding:5px 12px;border-radius:999px">CASO <?php echo formataCodigoCaso($casoAtual->getCas_int_codigo()); ?></span>
                    <span style="font-size:16px;color:#D9ECFA"><?php echo h($casoAtual->getCas_var_titulo()); ?></span>
                </div>
                <?php
                $grupos = array(
                    'Paciente' => array(
                        array('Nome', $paciente->getPac_var_nome(), null),
                        array('Sexo', $paciente->getPac_cha_sexo_format(), null),
                        array('Idade', $paciente->getPac_int_idade() . ' anos', null),
                        array('CPF', $paciente->getPac_var_cpf(), $paciente->getPac_var_cpf())),
                    'Médico e receita' => array(
                        array('Médico', $medico->getMed_var_nome(), null),
                        array('CRM', $crmPartes[0], $crmPartes[0]),
                        array('UF do CRM', $crmPartes[1] ?? '', null),
                        array('Data da prescrição', $casoAtual->getCas_dat_prescricao_format(), $casoAtual->getCas_dat_prescricao_format()))
                );
                ?>
                <div class="painel-grade g3" style="gap:28px">
                    <?php foreach ($grupos as $titulo => $campos) { ?>
                        <div>
                            <div style="font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:#A9D3F0;font-weight:600;padding-bottom:8px;border-bottom:1px solid rgba(255,255,255,.22);margin-bottom:10px"><?php echo h($titulo); ?></div>
                            <?php foreach ($campos as $f) { ?>
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px">
                                    <div style="min-width:0"><div style="font-size:12px;color:#A9D3F0"><?php echo h($f[0]); ?></div><div style="font-size:14px;font-weight:600;overflow-wrap:anywhere"><?php echo h($f[1]); ?></div></div>
                                    <?php if (!is_null($f[2])) { ?><button type="button" class="sfp-copiar" data-valor="<?php echo h($f[2]); ?>" style="flex:none;height:30px;padding:0 10px;border-radius:8px;border:1px solid rgba(255,255,255,.35);background:rgba(255,255,255,.12);color:#fff;font-size:12px;font-weight:600;cursor:pointer"><i class="uil uil-copy"></i> Copiar</button><?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <div>
                        <div style="font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:#A9D3F0;font-weight:600;padding-bottom:8px;border-bottom:1px solid rgba(255,255,255,.22);margin-bottom:10px">Medicamentos</div>
                        <?php foreach ($mcs as $mc) { $m = $mc->getMedicamento(); ?>
                            <div style="margin-bottom:14px">
                                <div style="font-size:14px;font-weight:600;line-height:1.4"><?php echo h($m->getMed_var_nome() . ' (' . $m->getMed_var_apresentacao() . ')'); ?></div>
                                <?php
                                $linhas = array(array('EAN', $m->getMed_var_ean(), $m->getMed_var_ean()), array('Quantidade', $mc->getMc_int_quantidade() . ' caixa(s)', $mc->getMc_int_quantidade()), array('Posologia', $mc->getMc_var_posologia(), null), array('Preço', $mc->getMc_dec_preco_format(), number_format((float) $mc->getMc_dec_preco(), 2, ',', '')));
                                foreach ($linhas as $l) { ?>
                                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:6px"><span style="font-size:13px"><span style="color:#A9D3F0"><?php echo h($l[0]); ?>:</span> <?php echo h($l[1]); ?></span>
                                        <?php if (!is_null($l[2])) { ?><button type="button" class="sfp-copiar" data-valor="<?php echo h($l[2]); ?>" style="flex:none;height:26px;padding:0 8px;border-radius:7px;border:1px solid rgba(255,255,255,.35);background:rgba(255,255,255,.12);color:#fff;font-size:11px;font-weight:600;cursor:pointer"><i class="uil uil-copy"></i></button><?php } ?></div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <section class="painel-bloco">
                <div class="painel-passo"><span class="num">1</span><h2>Venda, paciente e médico</h2></div>
                <div class="painel-grade g3">
                    <div class="painel-campo"><label>Data da venda</label><input value="<?php echo date('d/m/Y'); ?>" readonly></div>
                    <div class="painel-campo"><label for="dp">Data da prescrição</label><input id="dp" class="m-data" placeholder="dd/mm/aaaa"></div>
                    <div class="painel-campo"><label for="uf">Estado da farmácia</label><select id="uf"><?php echo $htmlEstado; ?></select></div>
                </div>
                <div class="painel-grade g3">
                    <div class="painel-campo campo-cpf"><label for="cpf">CPF do paciente</label><input id="cpf" class="m-cpf" placeholder="000.000.000-00" autocomplete="off"></div>
                    <div class="painel-campo"><label for="crm">CRM</label><input id="crm" placeholder="Ex.: 123456" maxlength="10"></div>
                    <div class="painel-campo"><label for="crmuf">UF do CRM</label><select id="crmuf"><?php echo $htmlUF; ?></select></div>
                </div>
                <div class="painel-grade g3"><div id="info-pac" class="sfp-info" style="grid-column:1"></div><div id="info-med" class="sfp-info" style="grid-column:2 / span 2"></div></div>
            </section>

            <section class="painel-bloco">
                <div class="painel-passo"><span class="num">2</span><h2>Medicamentos</h2></div>
                <div class="painel-linha">
                    <div class="painel-campo" style="flex:1 1 220px"><label for="ean">Código de barras (EAN)</label><input id="ean" placeholder="Digite o código" autocomplete="off"></div>
                    <div class="painel-campo" style="flex:0 0 150px"><label for="qtd">Quantidade</label><input id="qtd" value="1"></div>
                    <div class="painel-campo" style="flex:0 0 150px"><label for="pr">Preço (R$)</label><input id="pr" placeholder="0,00"></div>
                    <div class="painel-campo" style="flex:0 0 150px"><label for="pos">Posologia</label><input id="pos" value="0"></div>
                    <div class="painel-campo" style="flex:0 0 auto"><button type="button" id="btn-add" class="painel-btn secundario"><i class="uil uil-plus"></i> Adicionar à venda</button></div>
                </div>
                <div id="sfp-med" style="display:none;margin-bottom:12px"><b id="sfp-med-nome"></b><div id="sfp-med-detalhe" style="font-size:13px;color:var(--pn-suave)"></div></div>
                <div style="overflow-x:auto">
                    <table class="painel-tabela" id="sfp-itens"><thead><tr><th>EAN</th><th>Medicamento</th><th>Qtd</th><th>Preço</th><th>Total</th><th></th></tr></thead><tbody></tbody></table>
                </div>
            </section>

            <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap">
                <div style="font-size:15px;color:var(--pn-suave)">Itens: <b id="sfp-resumo-itens" style="color:var(--pn-texto)">0</b> · Total informado: <b id="sfp-resumo-total" style="color:var(--pn-texto)">R$ 0,00</b></div>
                <button type="button" id="btn-solicitar" class="painel-btn grande">Solicitar pré-autorização</button>
            </div>
        </div>
    </div>
<?php } ?>
<?php
$footer = new GFooterPainel();
$footer->addScript(URL_SYS_TEMA_SIMULADOR . 'js/simulador.js?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'js/simulador.js'));
$casoId = is_null($casoAtual) ? 0 : (int) $casoAtual->getCas_int_codigo();
$footer->addText('<script>window.SFP_URL = "' . URL_SYS . '"; window.SFP_CASO = ' . $casoId . ';</script>');
if (!is_null($dadosCorrecao)) {
    $footer->addText(painelJsPreencher($dadosCorrecao));
}
$footer->addText(<<<'JS'
<script>
jQuery(function () {
    if (!jQuery('#btn-solicitar').length) return;
    SFP.init(window.SFP_URL);
    var lista = jQuery('.casos-lista'), selItem = lista.find('.caso-item.sel');
    if (lista.length && selItem.length) { lista.scrollTop(selItem[0].offsetTop - lista[0].offsetTop - 8); }
    jQuery(document).on('click', '.sfp-copiar', function () {
        var b = jQuery(this), v = String(b.data('valor'));
        var ok = function () { var t = b.html(); b.text('Copiado'); setTimeout(function () { b.html(t); }, 1200); };
        if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(v).then(ok, ok); }
        else { var ta = document.createElement('textarea'); ta.value = v; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); } catch (e) {} ta.remove(); ok(); }
    });
    jQuery('#btn-solicitar').on('click', function () {
        SFP.post('solicitar', {tipo: 'C', cas_int_codigo: window.SFP_CASO, cpf: jQuery('#cpf').val(), dp: jQuery('#dp').val(), uf: jQuery('#uf').val(), crm: jQuery('#crm').val(), crm_uf: jQuery('#crmuf').val()}, function (r) {
            self.location = window.SFP_URL + 'painel/resultado/' + r.sim_int_codigo + '/';
        });
    });
});
</script>
JS
);
$footer->show();
?>
