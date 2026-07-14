<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("CRONAGENTS");

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Administração >> Cron de Atualização com Inserção de Users Agents", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Administração >> Cron de Atualização com Inserção de Users Agents", true);
$header->addMenu("CRONAGENTS", "Cron de Atualização com Inserção de Users Agents", "Execute Cron de Atualização com Inserção de Users Agents");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */
$html = '';

$html .= '<div class="col-xs-12">';
$html .= '  <h3 class="header smaller lighter green">Cron de Atualização com Inserção de Users Agents</h3>';
$html .= '  <p>Ao executar esse Cron, o sistema irá buscar todas os users agents sem identificação e inserir.</p>';
$html .= '  <div class="col-xs-2 col-xs-offset-5">';
$html .= '      <button class="btn btn-lg btn-block btn-warning" onclick="__executar()"><i class="ace-icon fa fa-cog bigger-130"></i>Executar</button>';
$html .= '  </div>';
$html .= '</div>';

echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script>
    function __executar() {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'administracao/cronagents/'; ?>exec/";
    }
</script>