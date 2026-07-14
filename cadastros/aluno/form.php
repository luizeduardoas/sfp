<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("ALUNO");
GF::import(array("aluno", "usuario", "estado"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Alunos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Alunos", true);
$header->addMenu("ALUNO", "Manutenção de Alunos", "Insira, altere e exclua os alunos do sistema");
$header->addTheme(Theme::addLib(array("datepicker", "mask")));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$mysql = new GDbMysql();
$opt_usu_var_identificador = $mysql->executeCombo("SELECT usu_int_codigo, usu_var_identificador FROM usuario ORDER BY usu_var_identificador;");
$opt_est_var_descricao = $mysql->executeCombo("SELECT est_cha_sigla, est_var_descricao FROM estado ORDER BY est_var_descricao;");

$acao = 'ins';
$criar_usuario = 'N';
$usu_var_token = '';
$pef_int_codigo = PERFIL_ALUNO;
$usu_cha_status = 'A';
$usu_var_nome = '';
$usu_var_identificador = '';
$usu_var_email = '';
$usu_var_foto = URL_UPLOAD . 'usuario/unknown.png';
$usu_var_motivo = '';
$usu_cha_validado = 'S';

$alu_int_codigo = '';
$usu_int_codigo = '-1';
$use_int_codigo = '';
$alu_var_nome = '';
$est_cha_sigla = '-1';

global $_id;
$aluno = new Aluno();
$aluno->setAlu_int_codigo($_id);
$alunoDao = new AlunoDao();
$aluno = $alunoDao->selectById($aluno);
if (!is_null($aluno->getAlu_var_nome())) {
    GSecurity::verificarPermissao("ALUNO_UPD");
    $acao = 'upd';
    $alu_int_codigo = $aluno->getAlu_int_codigo();
    $usuario = $aluno->getUsuario();
    $usu_int_codigo = $usuario->getUsu_int_codigo();
    $usu_var_token = $usuario->getUsu_var_token();
    $usu_var_nome = $usuario->getUsu_var_nome();
    $usu_cha_status = $usuario->getUsu_cha_status();
    $usu_var_identificador = $usuario->getUsu_var_identificador();
    $usu_var_email = $usuario->getUsu_var_email();
    $usu_var_foto = $usuario->getUsu_var_foto();
    $usu_var_motivo = $usuario->getUsu_var_motivo();
    $usu_cha_validado = $usuario->getUsu_cha_validado();

    $use_int_codigo = $aluno->getUse_int_codigo();
    $alu_var_nome = $aluno->getAlu_var_nome();
    $est_cha_sigla = $aluno->getEstado()->getEst_cha_sigla();
} else {
    GSecurity::verificarPermissao("ALUNO_INS");
}

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Aluno',
    'id' => 'formulario',
    'col' => 12,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "alu_int_codigo", false, array("value" => $alu_int_codigo));
$html .= $form->addInput("hidden", "pef_int_codigo", false, array("value" => PERFIL_ALUNO));
$html .= $form->addInput("hidden", "usu_int_codigo", false, array("value" => $usu_int_codigo));
$html .= $form->addInput("hidden", "usu_var_token", false, array("value" => $usu_var_token));
$html .= $form->addInput('hidden', 'usu_cha_status', false, array('value' => $usu_cha_status));
$html .= $form->addInput('hidden', 'usu_cha_validado', false, array('value' => $usu_cha_validado));
$html .= $form->addInput('hidden', 'usu_var_motivo', false, array('value' => $usu_var_motivo));
$html .= $form->addInput('hidden', 'usu_var_foto', false, array('value' => $usu_var_foto));
$html .= '<div class="col-sm-6 col-xs-12 no-padding-left">';
$arrAttrNome = ($acao == 'ins') ? array() : array("readonly" => "readonly", "onfocus" => "if (this.hasAttribute('readonly')) { this.removeAttribute('readonly'); this.blur(); this.focus(); }", "style" => "background: #ffffff!important;");
$html .= $form->addInput("text", "alu_var_nome", "Nome", array_merge(array("value" => $alu_var_nome, "class" => "form-control input", "size" => "80", "maxlength" => "100", "validate" => "required"), $arrAttrNome), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSelect("est_cha_sigla", $opt_est_var_descricao, $est_cha_sigla, "Estado", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
if ($acao == 'ins') {
    $html .= '<div class="col-sm-3 col-xs-12 no-padding-left">';
    $html .= $form->addSwitch("criar_usuario", "Criar Usuário?", (($criar_usuario == 'S') ? array("checked" => "checked") : false), false, 'sim-nao');
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
}
//$html .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
//$html .= $form->addInput("text", "use_int_codigo", "Usuário AVA", array("value" => $use_int_codigo, "class" => "form-control input", "size" => "20", "maxlength" => "20"));
//$html .= '<div class="space space-8"></div>';
//$html .= '</div>';
$html .= '<div class="clearfix"></div>';
if ($acao == 'ins') {
    $html .= '<div id="divCriarUsuario" class="caixa">';
    $html .= '<label class="tituloCaixa">Dados para Usuário</label>';
    $html .= '<div class="col-sm-4 col-xs-12 no-padding-left">';
    $html .= $form->addInput("text", "usu_var_identificador", "CPF", array("value" => $usu_var_identificador, "class" => "form-control __lower", "size" => "20", "maxlength" => "25", "autocomplete" => "off", "onKeypress" => "return validarUsuario(event)", "validate" => "requiredVisible;cpf"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="col-sm-4 col-xs-12 no-padding-left">';
    $html .= $form->addInput("password", "usu_var_senha", "Senha", array("class" => "form-control", "size" => "17", "maxlength" => "20", "autocomplete" => "off", "validate" => "requiredVisible;conferencia"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="col-sm-4 col-xs-12 no-padding-left">';
    $html .= $form->addInput("password", "usu_var_senha_conf", "Senha Confirmação", array("class" => "form-control", "size" => "17", "maxlength" => "20", "autocomplete" => "off", "validate" => "requiredVisible;senha"), array("class" => "required"));
    $html .= '<div class="space space-8"></div>';
    $html .= '</div>';
    $html .= '<div class="clearfix"></div>';
    $html .= '</div>';
}
$html .= '<div id="divEscolherUsuario">';
$html .= '<div class="col-xs-12 no-padding-left">';
$html .= $form->addLov(array("id" => "usu_int_codigo", "titulo" => "Usuário:", "path" => URL_SYS . 'cadastros/usuario/lista.php', "valueCodigo" => $usu_int_codigo, "valueIdentificador" => $usu_var_identificador, "valueValor" => $usu_var_nome, "paramChave" => array(), "paramCodigo" => array("placeholder" => "CPF"), "paramCampo" => array("placeholder" => "Nome", "validate" => "required"), "sizeCodigo" => "col-xs-4", "sizeValue" => "col-xs-8", "onkeypress" => "", "paramTitulo" => array("class" => "required"), "visualizador" => array("btnViewSelect" => URL_SYS . 'cadastros/usuario/viewLista/'), "templateView" => array('600px', '300px')));
$html .= '<div class="clearfix"></div>';
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '</div>';
$html .= '</fieldset>';
if ($acao == 'ins')
    $html .= carregarBotoes("N");
else
    $html .= carregarBotoes("I");
$html .= $form->close();
$html .= gerarRodape(array('tipo' => 'box', 'col' => 12));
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
        jQuery("#usu_var_identificador").mask("999.999.999-99");
        jQuery("#txt_cod_usu_int_codigo").mask("999.999.999-99");

        CriarUsuario();

        jQuery("#btn_insert").click(function () {
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/aluno/'; ?>exec.php", jQuery("#form").serializeArray(), "calbackCancelar();", "");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            if (jQuery("#form").gValidate()) {
                jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/aluno/'; ?>exec.php", jQuery("#form").serializeArray(), "jQuery.gDisplay.loadStart('HTML');window.location.reload();", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
        jQuery("#criar_usuario_switch").change(function () {
            CriarUsuario();
        });
    });

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/aluno/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
    function CriarUsuario() {
        if (jQuery("#criar_usuario_switch").is(":checked")) {
            jQuery("#divCriarUsuario").show();
            jQuery("#divEscolherUsuario").hide();
        } else {
            jQuery("#divCriarUsuario").hide();
            jQuery("#divEscolherUsuario").show();
        }
    }
</script>
