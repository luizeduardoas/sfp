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
$header->addMenu("EMPRESA", "Manutenção de Empresas", "Insira, altere e exclua os empresas do sistema");
$header->addTheme(Theme::addLib(array("mask")));
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$acao = 'ins';
$emp_int_codigo = '';
$emp_var_nome = '';
$emp_var_razao_social = '';
$emp_var_marca = '';
$emp_var_cnpj = '';
$est_cha_sigla = '-1';
$emp_cha_status = 'A';

global $_id;
$empresa = new Empresa();
$empresa->setEmp_int_codigo($_id);
$empresaDao = new EmpresaDao();
$empresa = $empresaDao->selectById($empresa);
if (!is_null($empresa->getEmp_var_nome())) {
    GSecurity::verificarPermissao("EMPRESA_UPD");
    $acao = 'upd';
    $emp_int_codigo = $empresa->getEmp_int_codigo();
    $emp_var_nome = $empresa->getEmp_var_nome();
    $emp_var_razao_social = $empresa->getEmp_var_razao_social();
    $emp_var_marca = $empresa->getEmp_var_marca();
    $emp_var_cnpj = $empresa->getEmp_var_cnpj();
    $est_cha_sigla = $empresa->getEst_cha_sigla();
    $emp_cha_status = $empresa->getEmp_cha_status();
} else {
    GSecurity::verificarPermissao("EMPRESA_INS");
}

$mysql = new GDbMysql();
$opt_est_var_descricao = $mysql->executeCombo("SELECT est_cha_sigla, est_var_descricao FROM estado ORDER BY est_var_descricao;");

$form = new GForm();
$html = '';
// <editor-fold desc="formulario">
$html .= gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Manutenção de Empresa',
    'id' => 'formulario',
    'col' => 10,
    'fa' => 'edit'
        ));
$html .= $form->open("form");
$html .= $form->addInput('hidden', 'acao', false, array('value' => $acao));
$html .= '<fieldset>';
$html .= $form->addInput("hidden", "emp_int_codigo", false, array("value" => $emp_int_codigo));
$html .= '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "emp_var_razao_social", "Razão social", array("value" => $emp_var_razao_social, "class" => "form-control input", "size" => "80", "maxlength" => "150", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= $form->addInput("text", "emp_var_nome", "Nome fantasia", array("value" => $emp_var_nome, "class" => "form-control input", "size" => "80", "maxlength" => "100", "validate" => "required"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 no-padding-left">';
$html .= '<label>Marca da empresa</label>';
$html .= $form->addInput("hidden", "atual", false, array("value" => $emp_var_marca));
$html .= '<div class="previewMarca" style="background:#f4f4f4;border:1px dashed #ccc;padding:8px;text-align:center;max-width:416px;"><img id="marca" src="' . urlMarcaEmpresa($emp_var_marca) . '" alt="Marca" style="max-width:400px;max-height:120px;"/></div>';
$html .= '<div class="mt-2"><label for="emp_var_marca_arq" class="btn btn-warning"><i class="fa fa-photo"></i> Escolher Marca</label>';
$html .= '<input type="file" name="emp_var_marca_arq" id="emp_var_marca_arq" accept="image/png,image/jpeg,image/gif" style="display: none;" />';
$html .= ' <small class="text-muted">PNG com fundo transparente é o ideal. A imagem é reduzida para no máximo 400 x 120.</small></div>';
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addInput("text", "emp_var_cnpj", "CNPJ", array("value" => $emp_var_cnpj, "class" => "form-control input", "size" => "20", "maxlength" => "18", "validate" => "required;cnpj"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 no-padding-left">';
$html .= $form->addSelect("est_cha_sigla", array("-1" => "") + $opt_est_var_descricao, $est_cha_sigla, "Estado (UF)", array("class" => "form-control chosen-select", "validate" => "([~] != -1)|Obrigatório"), array("class" => "required"));
$html .= '<div class="space space-8"></div>';
$html .= '</div>';
$html .= '<div class="col-lg-3 col-md-3 no-padding-left">';
$html .= $form->addSwitch("emp_cha_status", "Status", (($emp_cha_status == 'A') ? array("checked" => "checked") : false));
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
        jQuery("#emp_var_cnpj").mask("99.999.999/9999-99");

        jQuery("#btn_insert").click(function () {
            jQuery("#emp_cha_status").val(jQuery("#emp_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                enviarForm("calbackCancelar();");
            }
        });
        jQuery("#btn_insert_novo").click(function () {
            jQuery("#emp_cha_status").val(jQuery("#emp_cha_status_switch").is(":checked") ? 'A' : 'I');
            if (jQuery("#form").gValidate()) {
                enviarForm("jQuery.gDisplay.loadStart('HTML');window.location.reload();");
            }
        });
        jQuery("#emp_var_marca_arq").change(function () {
            if (this.files && this.files[0]) {
                if (this.files[0].size > <?php echo MAX_SIZE; ?>) {
                    this.value = "";
                    jQuery('#marca').attr('src', "<?php echo urlMarcaEmpresa($emp_var_marca); ?>");
                    jQuery.gDisplay.showError("A imagem é muito grande. Escolha uma imagem com no máximo <b><?php echo formatarBytes(MAX_SIZE); ?></b>.", "");
                    return;
                }
                var reader = new FileReader();
                reader.onload = function (e) {
                    jQuery('#marca').attr('src', e.target.result);
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "calbackCancelar();", "");
        });
    });

    function enviarForm(callback) {
        var data = new FormData();
        jQuery.each(jQuery('#form').serializeArray(), function (key, input) {
            data.append(input.name, input.value);
        });
        var arq = jQuery('#emp_var_marca_arq')[0].files[0];
        if (arq) {
            data.append('emp_var_marca_arq', arq);
        }
        jQuery.gAjax.execData("<?php echo URL_SYS . 'cadastros/empresa/'; ?>exec.php", data, callback, "");
    }

    function calbackCancelar() {
        jQuery.gDisplay.loadStart('HTML');
        if (QueryString.return == undefined) {
            window.location.href = "<?php echo URL_SYS . 'cadastros/empresa/'; ?>";
        } else {
            window.location.href = "<?php echo URL_SYS; ?>" + QueryString.return;
        }
    }
</script>
