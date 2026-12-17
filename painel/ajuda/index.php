<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");

$codigos = array();
$mysql = new GDbMysql();
$mysql->execute("SELECT ret_cha_codigo, ret_var_descricao FROM retorno ORDER BY ret_cha_codigo");
while ($mysql->fetch()) {
    $codigos[] = array_map(function ($v) { return $v; }, $mysql->res);
}
$mysql->close();

$perguntas = array(
    array('Qual a diferença entre o simulador por casos e a simulação livre?', 'No simulador por casos você resolve situações prontas, com paciente, receita e medicamentos já definidos. Na simulação livre você informa os dados do balcão e o sistema autoriza ou nega com as mesmas regras.'),
    array('Como o sistema calcula quanto o Ministério da Saúde paga?', 'Vale o menor valor entre o preço da farmácia e o valor de referência, aplicada a cobertura do medicamento. O que sobra do preço da farmácia fica com o paciente.'),
    array('O que significa gratuidade (100%)?', 'Alguns medicamentos têm cobertura total. Nesse caso o Ministério da Saúde paga o valor até o limite de referência, e o paciente só paga a diferença, se houver.'),
    array('Por que o sistema pede o CPF do paciente?', 'O CPF identifica o paciente e permite conferir idade e sexo para aplicar as regras do programa. Na simulação livre o paciente é cadastrado uma vez e fica salvo na sua empresa.'),
    array('Posso imprimir o comprovante?', 'Sim. Depois do resultado, use Emitir comprovante. Ele aparece como um cupom de impressora térmica, em papel de 80 mm ou 58 mm.')
);

$header = new GHeaderPainel('Ajuda');
$header->show();
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><span class="atual">Ajuda</span></div>
<div style="background:linear-gradient(160deg,#008A32,#005F22);border-radius:22px;padding:40px 44px;color:#fff;margin-bottom:28px">
    <h1 style="margin:0 0 8px;font-size:34px;font-weight:700">Como podemos ajudar?</h1>
    <p style="margin:0;font-size:16px;color:#D5EBDC">Aprenda a usar os simuladores e entenda cada resposta do programa.</p>
</div>

<div class="painel-colunas">
    <section class="painel-bloco principal" style="margin:0">
        <h2>Perguntas frequentes</h2>
        <?php foreach ($perguntas as $q) { ?>
            <details style="border-bottom:1px solid #EDF1F2;padding:6px 0">
                <summary style="cursor:pointer;font-size:16px;font-weight:600;padding:12px 4px"><?php echo ph($q[0]); ?></summary>
                <div style="padding:0 4px 16px;font-size:15px;line-height:1.6;color:#40535A"><?php echo ph($q[1]); ?></div>
            </details>
        <?php } ?>
    </section>
    <aside style="flex:0 0 420px;max-width:100%">
        <section class="painel-bloco">
            <h2>Códigos de retorno</h2>
            <div style="font-size:14px;color:var(--pn-suave);margin-bottom:12px">Quando um item não é autorizado, o código indica o motivo.</div>
            <div class="painel-campo" style="margin-bottom:8px"><input id="busca-cod" placeholder="Buscar código ou texto"></div>
            <div style="max-height:460px;overflow-y:auto">
                <?php foreach ($codigos as $c) { ?>
                    <div class="cod" style="display:flex;gap:14px;align-items:flex-start;padding:10px 0;border-top:1px solid #EDF1F2"><span style="flex:none;min-width:54px;text-align:center;font-weight:700;font-size:13px;color:var(--pn-negado);background:var(--pn-negado-claro);border-radius:8px;padding:5px 8px"><?php echo ph($c["ret_cha_codigo"]); ?></span><span style="font-size:14px;line-height:1.5"><?php echo ph($c["ret_var_descricao"]); ?></span></div>
                <?php } ?>
            </div>
        </section>
    </aside>
</div>
<?php
$footer = new GFooterPainel();
$footer->addText(<<<'JS'
<script>
jQuery(function () {
    jQuery('#busca-cod').on('input', function () {
        var t = jQuery(this).val().toLowerCase();
        jQuery('.cod').each(function () { jQuery(this).toggle(jQuery(this).text().toLowerCase().indexOf(t) !== -1); });
    });
});
</script>
JS
);
$footer->show();
?>
