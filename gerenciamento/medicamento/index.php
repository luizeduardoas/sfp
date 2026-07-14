<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("MEDICAMENTO");
GF::import(array("medicamento"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Medicamentos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Medicamentos", true);
$header->addMenu("MEDICAMENTO", "Listagem de Medicamentos", "Visualize, insira, altere e exclua os Medicamentos do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */
$mysql = new GDbMysql();
$opt_pri_var_descricao = $mysql->executeCombo("SELECT pri_int_codigo, pri_var_descricao FROM principio ORDER BY pri_var_descricao;");
$opt_int_var_descricao = $mysql->executeCombo("SELECT int_int_codigo, int_var_descricao FROM intercambialidade ORDER BY int_var_descricao;");

$form = new GForm();
$html = '';
// <editor-fold desc="Lista">
$filtro = '';
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_principio", array("-1" => "Todos") + $opt_pri_var_descricao, buscarCookie("filtro_principio", "-1"), "Principio:", array("class" => "chosen-select"), false, false, false) . '</div>';
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_intercambialidade", array("-1" => "Todos") + $opt_int_var_descricao, buscarCookie("filtro_intercambialidade", "-1"), "Intercambialidade:", array("class" => "chosen-select"), false, false, false) . '</div>';
global $__arraySexoAmbos;
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_sexo", array("-1" => "Todos") + $__arraySexoAmbos, buscarCookie("filtro_sexo", "-1"), "Sexo:", array("class" => "chosen-select"), false, false, false) . '</div>';
$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Medicamentos',
    'id' => 'lista',
    'botaoNovo' => true,
    'filtro' => $filtro,
    'botaoNovoPermissao' => 'MEDICAMENTO_INS',
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
    array("titulo" => "EAN", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Princípio", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Intercambialidade", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Nome", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Apresentação", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Participa", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Contém", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "", "largura" => "80px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
    'filtro_principio', 'filtro_intercambialidade', 'filtro_sexo'
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'gerenciamento/medicamento/load.php', $filtros, $colunas, false, 25, false, true, false);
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
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_principio', jQuery('#filtro_principio').val());
            setParametroCookie('filtro_intercambialidade', jQuery('#filtro_intercambialidade').val());
            setParametroCookie('filtro_sexo', jQuery('#filtro_sexo').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>view/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Medicamento?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/medicamento/'; ?>exec.php", {acao: 'del', med_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
