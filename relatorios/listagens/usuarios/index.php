<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../../inc/global.php");
GSecurity::verificarPermissao("LISTAGENSUSUARIOS");

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Relatórios >> Listagens", URL_SYS . 'relatorios/listagens/', 1);
$breadcrumb->add("Usuários", URL_SYS . 'relatorios/listagens/usuarios/', 2);

$header = new GHeader("Relatório de Listagens de Usuários", true);
$header->addMenu("LISTAGENSUSUARIOS", "Relatório de Listagens de Usuários", "Visualize as informações dos Usuários do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$mysql = new GDbMysql();
$opt_pef_var_descricao = $mysql->executeCombo("SELECT pef_int_codigo, pef_var_descricao FROM perfil ORDER BY pef_var_descricao;");

$html = '';
$form = new GForm();
// <editor-fold desc="Lista">
$filtro = '';
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_perfil", array("-1" => "Todos") + $opt_pef_var_descricao, buscarCookie("filtro_perfil", "-1"), "Perfil:", array("class" => "chosen-select"), false, false, false) . '</div>';
$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Relatório de Listagens de Usuários',
    'id' => 'lista',
    'botaoNovo' => false,
    'export' => false,
    'botaoExcel' => true,
    'botaoAtualizar' => true,
    'filtro' => $filtro,
    'botaoAtualizar' => true,
    'botaoExcel' => true
        ));
$html .= '<div id="dt_dados_limpa" class="dataTables_wrapper"></div>';
$html .= gerarRodape(array('tipo' => 'full'));
// </editor-fold>

echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_perfil', jQuery('#filtro_perfil').val());
            atualizar();
        });
        jQuery("#btn_atualizar").click(function () {
            atualizar();
        });
        atualizar();
        jQuery("#btn_excel").click(function () {
            var filtro = "";
            filtro += "?filtro_perfil=" + jQuery('#filtro_perfil').val();
            window.open("<?php echo URL_SYS . 'relatorios/listagens/'; ?>usuarios/excel/" + filtro);
        });
    });
    function atualizar() {
        jQuery.gAjax.load("<?php echo URL_SYS . 'relatorios/listagens/usuarios/load.php'; ?>", {filtro_perfil: jQuery('#filtro_perfil').val()}, "#dt_dados_limpa");
    }
</script>