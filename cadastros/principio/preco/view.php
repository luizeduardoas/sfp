<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");

GSecurity::verificarPermissao("PRECO");
GF::import(array("preco", "principio", "principio"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Princípio", URL_SYS . 'cadastros/principio/', 1);
$breadcrumb->add("Preços dos Princípios", URL_SYS . 'cadastros/principio/preco/' . $_id, 2);
$breadcrumb->add("Visualização", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Cadastros >> Princípios >> Preços dos Princípios", true);
$header->addMenu("PRINCIPIO", "Visualização de Preços dos Princípios", "Visualize as informações de Preço desse Princípio do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$principio = new Principio();
$principio->setPri_int_codigo($_id);
$principioDao = new PrincipioDao();
$principio = $principioDao->selectById($principio);
if (is_null($principio->getPri_var_ean())) {
    echo carregarPagina500();
} else {

    $form = new GForm();
    $html = '';

    global $__array;
    $principio = new Principio();
    $principio->setPri_int_codigo($__array[5]);

    $preco = new Preco();
    $preco->setPrincipio($principio);
    $precoDao = new PrecoDao();
    $preco = $precoDao->selectById($preco);
    if (is_null($preco->getPre_dec_valor_referencia())) {
        echo carregarPagina500();
    } else {
        $html .= gerarCabecalho(array(
            'tipo' => 'box',
            'titulo' => 'Visualização de Preço do Princípio',
            'id' => 'visualizacao',
            'col' => 10,
            'fa' => 'eye'
        ));
        $html .= $form->open("form");
        $html .= $form->addInput("hidden", "pre_int_codigo", false, array("value" => $preco->getPre_int_codigo()));
        $html .= $form->addInput("hidden", "pri_int_codigo", false, array("value" => $preco->getPrincipio()->getPri_int_codigo()));
        $arr = array();
        if (GSecurity::verificarPermissao("PRINCIPIO", false))
            $arr['Principio'] = '<a data-toggle="tooltip" title="Visualizar Princípio" href="' . URL_SYS . 'cadastros/principio/view/' . $preco->getPrincipio()->getPri_int_codigo() . '">' . $preco->getPrincipio()->getDescricao(true) . '</a>';
        else
            $arr['Principio'] = $preco->getPrincipio()->getDescricao(true);
        if (GSecurity::verificarPermissao("ESTADO", false))
            $arr['Estado'] = '<a data-toggle="tooltip" title="Visualizar Estado" href="' . URL_SYS . 'cadastros/estado/view/' . $preco->getEstado()->getEst_cha_sigla() . '">' . $preco->getEstado()->getDescricao(true) . '</a>';
        else
            $arr['Estado'] = $preco->getEstado()->getDescricao(true);
        $arr['Valor de Referência'] = formataDadoVazio($preco->getPre_dec_valor_referencia_format());
        $html .= gerarCamposVisualizacao($arr);
        $arrayBotoes = array();
        $arrayBotoes["btn_todos"] = "Ver Todos";
        if (GSecurity::verificarPermissao("PRECO_UPD", false)) {
            $arrayBotoes["btn_alterar"] = "Alterar";
        }
        if (GSecurity::verificarPermissao("PRECO_DEL", false)) {
            $arrayBotoes["btn_excluir"] = "Excluir";
        }
        $arrayBotoes["btn_voltar"] = "Voltar";

        $html .= carregarBotoes($arrayBotoes);
        $html .= $form->close();
        $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

        echo $html;
    }
}

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#btn_alterar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>form/" + jQuery("#pri_int_codigo").val() + "/" + jQuery("#pre_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse preco?", "__calbackExcluir('" + jQuery("#pre_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>" + jQuery("#pri_int_codigo").val() + "/";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>exec.php", {acao: 'del', pre_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/principio/preco/'; ?>'" + pri_int_codigo + ";", "");
    }
</script>
