<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("IMPORTACOES");

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);

$header = new GHeader("Importações", true);
$header->addMenu("IMPORTACOES", "Importações", "Importações");
$header->show(false, $breadcrumb);

$html = '';
$html .= '<div class="col-xs-12">';
$html .= '  <h3 class="header smaller lighter green">Importações</h3>';
$html .= '  <div class="alert alert-info"><i class="ace-icon fa fa-database"></i> Para importar a base de médicos do CNES (arquivos grandes enviados por FTP), use <a href="' . URL_SYS . 'importacoes/cnes/"><b>Importar Médicos (CNES)</b></a>.</div>';
$html .= '  <div class="alert alert-info"><i class="ace-icon fa fa-stethoscope"></i> Para diagnosticar a consulta de CRM no CFM, use <a href="' . URL_SYS . 'importacoes/cfm/"><b>Testar consulta ao CFM</b></a>.</div>';
$html .= '  <form autocomplete="off" accept-charset="utf-8" id="mform1" class="mform" method="post" enctype="multipart/form-data" action="importar.php">';
$html .= '      <div class="col-xs-6">';
$html .= '          <label for="tipo" class="required">Tipo</label>';
$html .= '          <select id="tipo" name="tipo" class="form-control"><option value="P">Pacientes</option><option value="M">Médicos</option><option value="A">Princípios Ativos</option><option value="R">Retornos</option><option value="E">Medicamentos</option></select>';
$html .= '      </div>';
$html .= '      <div class="col-xs-6">';
$html .= '          <label for="arquivo" class="required">Arquivo</label>';
$html .= '          <input type="file" id="arquivo" name="arquivo" class="form-control"/>';
$html .= '      </div>';
$html .= '      <div style="display: block; clear: both;"></div>';
$html .= '      <div class="col-xs-6 col-xs-offset-3" style="margin-top: 40px; text-align: center">';
$html .= '          <a class="btn btn-lg btn-info mr-2" id="btn_download"><i class="ace-icon fa fa-download bigger-130"></i> Baixar Modelo</a>';
$html .= '          <button class="btn btn-lg btn-warning ml-2" id="btn_submit"><i class="ace-icon fa fa-upload bigger-130"></i> Importar</button>';
$html .= '      </div>';
$html .= '  </form>';
$html .= '</div>';

echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#btn_submit").click(function () {
            jQuery.gDisplay.loadStart("BODY");
            jQuery("#mform1").submit();
        });
        jQuery("#btn_download").click(function () {
            var tipo = jQuery("#tipo").val();
            var modelo = '';
            switch (tipo) {
                case 'P':
                    modelo = 'paciente';
                    break;
                case 'M':
                    modelo = 'medico';
                    break;
                case 'A':
                    modelo = 'principio';
                    break;
                case 'R':
                    modelo = 'retorno';
                    break;
                case 'E':
                    modelo = 'medicamento';
                    break;
                default:
                    modelo = '';
                    break;
            }
            window.open("<?php echo URL_SYS . 'importacoes/importacoes/modelos/'; ?>" + modelo + ".csv");
        });
    });
</script>
