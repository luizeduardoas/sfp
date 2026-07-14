<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("PACIENTE");
GF::import(array("paciente"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Pacientes", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Pacientes", true);
$header->addMenu("PACIENTE", "Listagem de Pacientes", "Visualize, insira, altere e exclua os Pacientes do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$form = new GForm();

$html = '';
// <editor-fold desc="Lista">
$filtro = '';
global $__arraySexo;
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_sexo", array("-1" => "Todos") + $__arraySexo, buscarCookie("filtro_sexo", "-1"), "Sexo:", array("class" => "chosen-select"), false, false, false) . '</div>';
global $__arrayAtivo;
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_status", array("-1" => "Todos") + $__arrayAtivo, buscarCookie("filtro_status", "-1"), "Status:", array("class" => "chosen-select"), false, false, false) . '</div>';

$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Pacientes',
    'id' => 'lista',
    'botaoNovo' => true,
    'filtro' => $filtro,
    'botaoNovoPermissao' => 'PACIENTE_INS',
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Nome", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "CPF", "largura" => "120px", "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Sexo", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Idade", "largura" => "60px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Status", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "", "largura" => "80px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
    'filtro_sexo', 'filtro_status'
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/paciente/load.php', $filtros, $colunas, false, 25, false, true, false);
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/paciente/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_sexo', jQuery('#filtro_sexo').val());
            setParametroCookie('filtro_status', jQuery('#filtro_status').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/paciente/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/paciente/'; ?>view/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Paciente?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/paciente/'; ?>exec.php", {acao: 'del', pac_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
