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
$header->addMenu("INTERCAMBIALIDADE", "Listagem de Intercambialidades", "Visualize, insira, altere e exclua as Intercambialidades do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$form = new GForm();

$html = '';
// <editor-fold desc="Lista">
$filtro = '';
$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Intercambialidades',
    'id' => 'lista',
    'botaoNovo' => true,
    'filtro' => $filtro,
    'botaoNovoPermissao' => 'INTERCAMBIALIDADE_INS',
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Descrição", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "", "largura" => "100px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/intercambialidade/load.php', $filtros, $colunas, false, 25, false, true, false);
$html .= gerarRodape(array('tipo' => 'full'));
// </editor-fold>
echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>

<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery('.chosen-select').chosen(paramChosenInline);
        jQuery("#btn_novo").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {

            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>view/" + codigo + "/";
    }

    function __restricao(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>restricao/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir essa Intercambialidade?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/intercambialidade/'; ?>exec.php", {acao: 'del', int_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
