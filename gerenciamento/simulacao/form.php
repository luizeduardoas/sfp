<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("SIMULACAO");
GF::import(array("simulacao", "caso", "usuario", "empresa", "estado"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamento >> Simulações", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Gerenciamento >> Simulações", true);
$header->addMenu("SIMULACAO", "Manutenção de Simulações", "Insira, altere e exclua as simulações do sistema");
$header->addTheme(Theme::addLib(array("datepicker")));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$mysql = new GDbMysql();
$opt_cas_var_titulo = $mysql->executeCombo("SELECT cas_int_codigo, cas_var_titulo FROM caso ORDER BY cas_var_titulo;");
$opt_emp_var_nome = $mysql->executeCombo("SELECT emp_int_codigo, emp_var_nome FROM empresa ORDER BY emp_var_nome;");
$opt_est_var_descricao = $mysql->executeCombo("SELECT est_cha_sigla, est_var_descricao FROM estado ORDER BY est_var_descricao;");


$acao = 'ins';
$sim_int_codigo = '';
$cas_int_codigo = '';
$cas_var_titulo = '';
$usu_int_codigo = '';
$usu_var_nome = '';
$emp_int_codigo = '-1';
$est_cha_sigla = '-1';
$sim_dti_criacao = '';
$sim_dat_venda = '';
$sim_dat_prescricao = '';

global $_id;
$simulacao = new Simulacao();
$simulacao->setSim_int_codigo($_id);
$simulacaoDao = new SimulacaoDao();
$simulacao = $simulacaoDao->selectById($simulacao);
if (!is_null($simulacao->getSim_dti_criacao())) {
    GSecurity::verificarPermissao("SIMULACAO_UPD");
    $acao = 'upd';
    $sim_int_codigo = $simulacao->getSim_int_codigo();
    $cas_int_codigo = $simulacao->getCaso()->getCas_int_codigo();
    $cas_var_titulo = $simulacao->getCaso()->getCas_var_titulo();
    $usu_int_codigo = $simulacao->getUsuario()->getUsu_int_codigo();
    $usu_var_nome = $simulacao->getUsuario()->getUsu_var_nome();
    $emp_int_codigo = is_null($simulacao->getEmpresa()->getEmp_int_codigo()) ? '-1' : $simulacao->getEmpresa()->getEmp_int_codigo();
    $est_cha_sigla = $simulacao->getEstado()->getEst_cha_sigla();
    $sim_dti_criacao = $simulacao->getSim_dti_criacao();
    $sim_dat_venda = $simulacao->getSim_dat_venda();
    $sim_dat_prescricao = $simulacao->getSim_dat_prescricao();
} else {
    GSecurity::verificarPermissao("SIMULACAO_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Simulação',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "sim_int_codigo", false, array("value" => $sim_int_codigo));
if ($acao == 'upd') {
    $html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
    $html .= $form->addDatePicker("sim_dti_criacao", "Data e Hora", true, array("value" => $sim_dti_criacao, "size" => "22", "class" => "form-control", "validate" => "required", "disabled" => "disabled"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
}

$html .= '<div class="col-xs-12 no-padding-left">';
$html .= $form->addLov(array("id" => "cas_int_codigo", "titulo" => "Caso:", "path" => URL_SYS . 'gerenciamento/caso/lista.php', "valueCodigo" => $cas_int_codigo, "valueIdentificador" => $cas_int_codigo, "valueValor" => $cas_var_titulo, "paramChave" => array(), "paramCodigo" => array("placeholder" => "Código"), "paramCampo" => array("placeholder" => "Título", "validate" => "required"), "sizeCodigo" => "col-xs-1", "sizeValue" => "col-xs-11", "onkeypress" => "", "paramTitulo" => array("class" => "required"), "visualizador" => array("btnViewSelect" => URL_SYS . 'gerenciamento/caso/viewLista/'), "templateView" => array('600px', '400px')));
$html .= '<div class="clearfix"></div>';
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '<div class="col-xs-12 no-padding-left">';
$html .= $form->addLov(array("id" => "usu_int_codigo", "titulo" => "Usuário:", "path" => URL_SYS . 'cadastros/usuario/lista.php', "valueCodigo" => $usu_int_codigo, "valueIdentificador" => $usu_int_codigo, "valueValor" => $usu_var_nome, "paramChave" => array(), "paramCodigo" => array("placeholder" => "Código"), "paramCampo" => array("placeholder" => "Nome", "validate" => "required"), "sizeCodigo" => "col-xs-1", "sizeValue" => "col-xs-11", "onkeypress" => "", "paramTitulo" => array("class" => "required"), "visualizador" => array("btnViewSelect" => URL_SYS . 'cadastros/usuario/viewLista/'), "templateView" => array('600px', '300px')));
$html .= '<div class="clearfix"></div>';
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '<div class="col-xs-12 no-padding-left">';
$html .= $form->addSelect("emp_int_codigo", array("-1" => "Sem empresa") + $opt_emp_var_nome, $emp_int_codigo, "Empresa", array("class" => "form-control chosen-select"), false);$html .= '<div class="clearfix"></div>';
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSelect("est_cha_sigla", $opt_est_var_descricao, $est_cha_sigla, "Estado", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 no-padding-left">';
$html .= $form->addDatePicker("sim_dat_venda", "Data de Venda", false, array("value" => $sim_dat_venda, "size" => "14", "class" => "form-control", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-2 col-md-3 col-sm-4 col-xs-12 no-padding-left">';
$html .= $form->addDatePicker("sim_dat_prescricao", "Data de Prescrição", false, array("value" => $sim_dat_prescricao, "size" => "14", "class" => "form-control", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';

$html .= '</fieldset>';
if ($acao == 'ins')
    $html .= carregarBotoes("N");
else
    $html .= carregarBotoes("I");
$html .= $form->close();
$html .= gerarRodape(array('tipo' => 'box', 'col' => 10));
// </editor-fold>
echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery('#form').attr('autocomplete', 'off');
        jQuery(":input:visible:enabled:not([readonly='readonly']):not('.nav-search-input'):first").focus();
        jQuery('.chosen-select').chosen(paramChosen);

        jQuery("#btn_insert").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {

            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
