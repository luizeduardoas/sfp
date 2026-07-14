<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("INTERCAMBIALIDADE");
GF::import(array("intercambialidade"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Intercambialidades", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Intercambialidades", true);
$header->addMenu("INTERCAMBIALIDADE", "Visualização de Intercambialidades", "Visualize as informações dessa Intercambialidade do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$intercambialidade = new Intercambialidade();
$intercambialidade->setInt_int_codigo($_id);
$intercambialidadeDao = new IntercambialidadeDao();
$intercambialidade = $intercambialidadeDao->selectById($intercambialidade);
if (is_null($intercambialidade->getInt_var_descricao())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Intercambialidade',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "int_int_codigo", false, array("value" => $intercambialidade->getInt_int_codigo()));
    $arr = array();
    $arr['Código'] = formataDadoVazio($intercambialidade->getInt_int_codigo());
    $arr['Descrição'] = formataDadoVazio($intercambialidade->getInt_var_descricao());
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("INTERCAMBIALIDADE_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("INTERCAMBIALIDADE_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>form/" + jQuery("#int_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir essa intercambialidade?", "__calbackExcluir('" + jQuery("#int_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>exec.php", {acao: 'del', int_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>';", "");
    }
</script>
