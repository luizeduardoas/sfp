<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("MEDICAMENTO");
GF::import(array("medicamento", "principio", "intercambialidade"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Medicamentos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Medicamentos", true);
$header->addMenu("MEDICAMENTO", "Visualização de Medicamentos", "Visualize as informações desse Medicamento do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$medicamento = new Medicamento();
$medicamento->setMed_int_codigo($_id);
$medicamentoDao = new MedicamentoDao();
$medicamento = $medicamentoDao->selectById($medicamento);
if (is_null($medicamento->getMed_var_ean())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Medicamento',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "med_int_codigo", false, array("value" => $medicamento->getMed_int_codigo()));
    $arr = array();
//    $arr['Código'] = formataDadoVazio($medicamento->getMed_int_codigo());
    $arr['EAN'] = formataDadoVazio($medicamento->getMed_var_ean());
    if (GSecurity::verificarPermissao("PRINCIPIO", false))
        $arr['Princípio'] = '<a data-toggle="tooltip" title="Visualizar Princípio Ativo" href="' . URL_SYS . 'cadastros/principio/view/' . $medicamento->getPrincipio()->getPri_int_codigo() . '">' . $medicamento->getPrincipio()->getDescricao() . '</a>';
    else
        $arr['Princípio'] = $medicamento->getPrincipio()->getDescricao();
    if (GSecurity::verificarPermissao("INTERCAMBIALIDADE", false))
        $arr['Intercambialidade'] = '<a data-toggle="tooltip" title="Visualizar Intercambialidade" href="' . URL_SYS . 'cadastros/intercambialidade/view/' . $medicamento->getIntercambialidade()->getInt_int_codigo() . '">' . $medicamento->getIntercambialidade()->getDescricao() . '</a>';
    else
        $arr['Intercambialidade'] = $medicamento->getIntercambialidade()->getDescricao();
    $arr['Nome'] = formataDadoVazio($medicamento->getMed_var_nome());
    $arr['Apresentação'] = formataDadoVazio($medicamento->getMed_var_apresentacao());
    $arr['Participa'] = '<span class="label label-sm label-' . labelStatus($medicamento->getMed_cha_participa()) . ' label-white middle"> ' . $medicamento->getMed_cha_participa_format() . '</span>';
    $arr['Quantidade de Apresentação'] = formataDadoVazio($medicamento->getMed_int_quantidade_apresentacao());
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("MEDICAMENTO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("MEDICAMENTO_DEL", false)) {
        $arrayBotoes["btn_excluir"] = "Excluir";
    }
    $arrayBotoes["btn_voltar"] = "Voltar";

    $html .= carregarBotoes($arrayBotoes);
    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    echo $html;
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#btn_alterar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>form/" + jQuery("#med_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse medicamento?", "__calbackExcluir('" + jQuery("#med_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>";
        });

        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>exec.php", {acao: 'del', med_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>';", "");
    }
</script>
