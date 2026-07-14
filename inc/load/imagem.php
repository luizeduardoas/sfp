<?php
global $genesis;
if (is_null($genesis))
    require_once("../global.php");

$header = new GHeader(SYS_SLOGAN);
$header->show(true);

$img_int_codigo = $_GET["img_int_codigo"];
$campo = $_GET["campo"];

$html = '';
$html .= '<div class="page">';
$html .= '  <div class="pagina col-xs-12 text-center">';
$mysql = new GDbMysql();
$mysql->execute("SELECT ima_int_codigo, ima_var_descricao, ima_var_arquivo FROM imagem WHERE ima_cha_status = 'A' ORDER BY ima_var_descricao;");
if ($mysql->numRows()) {
    while ($mysql->fetch()) {
        $html .= '<div class="col-sm-4 col-xs-6" style="margin-top: 10px;">';
        $html .= '  <img id="' . $mysql->res["ima_int_codigo"] . '" class="iconeImagem ' . ($img_int_codigo == $mysql->res["ima_int_codigo"] ? 'select' : '') . ' img-responsive" src="' . URL_UPLOAD . 'imagem/' . $mysql->res["ima_var_arquivo"] . '"/>';
        $html .= '</div>';
    }
}
$html .= '    <div class="clearfix"></div>';
$html .= '    <div class="col-lg-12 text-center margin-top divBotoes">';
$html .= '        <button type="button" id="btn_escolher" name="btn_escolher" class="btn btn-success"><i class="fa fa-check" aria-hidden="true"></i> Escolher</button>';
$html .= '        <button type="button" id="btn_cancel" name="btn_cancel" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i> Cancelar</button>';
$html .= '    </div>';
$html .= '  </div>';
$html .= '</div>';

echo $html;
$footer = new GFooter();
$footer->show(true);
?>
<style>
    #cboxTitle {
        padding-left: 10px !important;
    }
</style>
<script>
    jQuery(document).ready(function () {
        jQuery("#btn_escolher").click(function () {
            var item = jQuery(".select").attr("id");
            var src = jQuery(".select").attr("src");
            if (item != undefined) {
                __escolher(item, src);
            } else {
                jQuery.gDisplay.showError("Favor selecionar uma imagem.", "");
            }
        });
        jQuery("#btn_cancel").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente cancelar?", "closeColorbox();", "");
        });
        jQuery(".iconeImagem").click(function () {
            jQuery(".iconeImagem").removeClass("select");
            jQuery(this).addClass("select");
        });
    });
    function __escolher(codigo, src) {
        jQuery.gDisplay.loadStart("HTML");
        parent.jQuery("#<?php echo $campo; ?>").val(codigo);
        parent.jQuery("#img_<?php echo $campo; ?>").attr('src', src);
        closeColorbox();
        return false;
    }
</script>