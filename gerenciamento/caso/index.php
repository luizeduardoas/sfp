<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("CASO");
GF::import(array("caso"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamento >> Casos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Gerenciamento >> Casos", true);
$header->addMenu("CASO", "Listagem de Casos", "Visualize, insira, altere e exclua os Casos do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */
$mysql = new GDbMysql();
$opt_pac_var_nome = $mysql->executeCombo("SELECT pac_int_codigo, pac_var_nome FROM paciente ORDER BY pac_var_nome;");
$mysql = new GDbMysql();
$opt_med_var_nome = $mysql->executeCombo("SELECT med_int_codigo, med_var_nome FROM medico ORDER BY med_var_nome;");


$form = new GForm();

$html = '';
// <editor-fold desc="Lista">
$filtro = '';
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_paciente", array("-1" => "Todos") + $opt_pac_var_nome, buscarCookie("filtro_paciente", "-1"), "Paciente:", array("class" => "chosen-select"), false, false, false) . '</div>';
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_medico", array("-1" => "Todos") + $opt_med_var_nome, buscarCookie("filtro_medico", "-1"), "Medico:", array("class" => "chosen-select"), false, false, false) . '</div>';
global $__arrayAtivo;
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_status", array("-1" => "Todos") + $__arrayAtivo, buscarCookie("filtro_status", "-1"), "Status:", array("class" => "chosen-select"), false, false, false) . '</div>';

$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Casos',
    'id' => 'lista',
    'botaoNovo' => true,
    'filtro' => $filtro,
    'botaoNovoPermissao' => 'CASO_INS',
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "60px", "ordem" => true, "visivel" => true, "classe" => "center"),
    array("titulo" => "Paciente", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Médico", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Título", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Prescrição", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Status", "largura" => "60px", "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "", "largura" => "100px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
    'filtro_paciente', 'filtro_medico', 'filtro_status'
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'gerenciamento/caso/load.php', $filtros, $colunas, false, 25, false, true, false);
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
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_paciente', jQuery('#filtro_paciente').val());
            setParametroCookie('filtro_medico', jQuery('#filtro_medico').val());
            setParametroCookie('filtro_status', jQuery('#filtro_status').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/'; ?>view/" + codigo + "/";
    }

    function __medicamentos(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/caso/medicamentos/'; ?>" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Caso?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/caso/'; ?>exec.php", {acao: 'del', cas_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
