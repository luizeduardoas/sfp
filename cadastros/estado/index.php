<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("ESTADO");
GF::import(array("estado"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Estados", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Estados", true);
$header->addMenu("ESTADO", "Listagem de Estados", "Visualize, insira, altere e exclua os Estados do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$form = new GForm();

$html = '';
// <editor-fold desc="Lista">
$filtro = '';
global $__arrayAtivo;
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_status", array("-1" => "Todos") + $__arrayAtivo, buscarCookie("filtro_status", "-1"), "Status:", array("class" => "chosen-select"), false, false, false) . '</div>';

$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Estados',
    'id' => 'lista',
    'botaoNovo' => true,
    'filtro' => $filtro,
    'botaoNovoPermissao' => 'ESTADO_INS',
        ));
$colunas = array(
    array("titulo" => "Sigla", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
array("titulo" => "Descrição", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
array("titulo" => "Status", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
array("titulo" => "", "largura" => "80px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
'filtro_status'
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/estado/load.php', $filtros, $colunas, false, 25, false, true, false);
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/estado/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {
           setParametroCookie('filtro_status', jQuery('#filtro_status').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/estado/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/estado/'; ?>view/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Estado?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/estado/'; ?>exec.php", {acao: 'del', est_cha_sigla: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
