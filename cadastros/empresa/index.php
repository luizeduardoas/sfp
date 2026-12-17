<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("EMPRESA");
GF::import(array("empresa"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Empresas", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Empresas", true);
$header->addMenu("EMPRESA", "Listagem de Empresas", "Visualize, insira, altere e exclua os Empresas do sistema");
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
    'titulo' => 'Listagem de Empresas',
    'id' => 'lista',
    'botaoNovo' => true,
    'filtro' => $filtro,
    'botaoNovoPermissao' => 'EMPRESA_INS',
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Nome fantasia", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Marca", "largura" => "140px", "ordem" => false, "visivel" => true, "classe" => "center"),
    array("titulo" => "CNPJ", "largura" => "160px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "UF", "largura" => "60px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Responsáveis", "largura" => "110px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Status", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "", "largura" => "80px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
    'filtro_status'
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/empresa/load.php', $filtros, $colunas, false, 25, false, true, false);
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/empresa/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_status', jQuery('#filtro_status').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/empresa/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/empresa/'; ?>view/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir essa Empresa?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/empresa/'; ?>exec.php", {acao: 'del', emp_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
