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
$header->addMenu("PRINCIPIO", "Listagem de Princípios Ativos", "Visualize, insira, altere e exclua os Princípios Ativos do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$form = new GForm();

$html = '';
// <editor-fold desc="Lista">
$filtro = '';
$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Princípios Ativos',
    'id' => 'lista',
    'botaoNovo' => true,
    'filtro' => $filtro,
    'botaoNovoPermissao' => 'PRINCIPIO_INS',
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
    array("titulo" => "Identif.", "largura" => "60px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Descrição", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Sexo", "largura" => "60px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Idade Mínima", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Idade Máxima", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Dias de Validade", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Quantidade Mínima", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Quantidade Máxima", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Tempo de Bloqueio", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Taxa", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "", "largura" => "110px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/principio/load.php', $filtros, $colunas, false, 25, false, true, false);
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/principio/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {

            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/principio/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/principio/'; ?>view/" + codigo + "/";
    }

    function __restricao(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/principio/'; ?>restricao/" + codigo + "/";
    }

    function __precos(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/principio/'; ?>preco/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Princípio Ativo?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/principio/'; ?>exec.php", {acao: 'del', pri_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
