<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("PRINCIPIO");
GF::import(array("principio"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Princípios Ativos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Princípios Ativos", true);
$header->addMenu("PRINCIPIO", "Visualização de Princípios Ativos", "Visualize as informações desse Principio do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$principio = new Principio();
$principio->setPri_int_codigo($_id);
$principioDao = new PrincipioDao();
$principio = $principioDao->selectById($principio);
if (is_null($principio->getPri_var_descricao())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Principio',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "pri_int_codigo", false, array("value" => $principio->getPri_int_codigo()));
    $arr = array();
//    $arr['Código'] = formataDadoVazio($principio->getPri_int_codigo());
    $arr['Identificador'] = formataDadoVazio($principio->getPri_var_identificador());
    $arr['Descrição'] = formataDadoVazio($principio->getPri_var_descricao());
    $arr['Sexo'] = formataDadoVazio($principio->getPri_cha_sexo_format());
    $arr['Idade Mínima'] = formataDadoVazio($principio->getPri_int_idade_minima());
    $arr['Idade Máxima'] = formataDadoVazio($principio->getPri_int_idade_maxima());
    $arr['Dias de Validade'] = formataDadoVazio($principio->getPri_int_validade());
    $arr['Quantidade Mínima'] = formataDadoVazio($principio->getPri_int_quantidade_minima());
    $arr['Quantidade Máxima'] = formataDadoVazio($principio->getPri_int_quantidade_maxima());
    $arr['Tempo de Bloqueio'] = formataDadoVazio($principio->getPri_int_tempo_bloqueio());
    $arr['Taxa'] = formataDadoVazio($principio->getPri_dec_taxa_format());

    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("PRECO", false)) {
        $arrayBotoes["btn_precos"] = "Preços";
    }
    if (GSecurity::verificarPermissao("PRINCIPIO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("PRINCIPIO_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/'; ?>form/" + jQuery("#pri_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse principio?", "__calbackExcluir('" + jQuery("#pri_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/'; ?>";
        });
        jQuery("#btn_precos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>" + jQuery("#pri_int_codigo").val();
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/'; ?>exec.php", {acao: 'del', pri_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/principio/'; ?>';", "");
    }
</script>
