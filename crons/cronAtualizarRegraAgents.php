<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

$fp = fopen(ROOT_VAR . "log/crons/cronAtualizarRegraAgents_" . date("Y-m-d") . ".txt", "a");
$escreve = fwrite($fp, "\n\n");
$escreve = fwrite($fp, date("d/m/Y H:i:s") . " ------ INÍCIO CRON -----\n");

salvarEvento('S', 'Cron de Atualização de Regras de Users Agents - INICIANDO', '');

ob_start();

$form = new GForm();
echo gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Cron de Atualização de Regras de Users Agents',
    'id' => 'cron',
    'col' => 8,
    'fa' => 'cogs'
));
echo $form->open("form");
echo '<fieldset>';
echo '<dl class="dl-horizontal dl-imagens">';
try {
    try {
        $mysqlUpd = new GDbMysql();
        $mysql = new GDbMysql();
        $mysql->execute("SELECT DISTINCT(age_var_identificador) FROM agente");
        $total = $mysql->numRows();
        $i = 0;
        if ($total) {
            echo '<dt>Atualizando</dt><dd>' . $total . ' agentes</dd>';
            echo '<hr/>';
            while ($mysql->fetch()) {
                $i++;
                $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Buscando Agente: ' . $mysql->res["age_var_identificador"] . "\n");
                echo '<dt>Buscando Agente ' . $i . '/' . $total . '</dt><dd>' . $mysql->res["age_var_identificador"] . '</dd>';
                $query = http_build_query(array('access_key' => USERSTACK_KEY, 'ua' => $mysql->res["age_var_identificador"]));
                $url = USERSTACK_URL . '?' . $query;
                $json = file_get_contents($url);
                $results = json_decode($json, TRUE);
                $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Encontrado Agente: ' . $results["type"] . "\n");
                echo '<dt>Encontrado Agente ' . $i . '/' . $total . '</dt><dd>' . $results["type"] . '</dd>';
                list($valido, $motivo) = validarUserAgent($results);
                $param = array("ssssssssssss", $results["type"], convertBooleanToChar($results["device"]["is_mobile_device"]), $results["os"]["code"], $results["os"]["name"], $results["browser"]["name"], $results["browser"]["version"], $results["browser"]["version_major"], convertBooleanToChar($results["crawler"]["is_crawler"]), $json, $valido, $motivo, $results["ua"]);
                $mysqlUpd->execute("UPDATE agente SET age_var_tipo = ?, age_cha_mobile = ?, age_var_os_codigo = ?, age_var_os_name = ?, age_var_browser = ?, age_var_browser_versao = ?, age_var_browser_maior = ?, age_cha_crawler = ?, age_txt_json = ?, age_cha_valido = ?, age_var_motivo = ? WHERE age_var_identificador = ?", $param, false);
                $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Alterando Agente: ' . (($mysqlUpd->affectedRows() > 1) ? 'Atenção, mais de um registro atualizado' : 'Sucesso') . "\n");
                echo '<dt>Alterando Agente ' . $i . '/' . $total . '</dt><dd>' . (($mysqlUpd->affectedRows() > 1) ? '<i class="ace-icon fa fa-exclamation-triangle bigger-110 orange"></i> Atenção, mais de um registro atualizado' : '<i class="ace-icon fa fa-check bigger-110 green"></i> Sucesso') . '</dd>';
                echo '<hr/>';
                echo '<script>window.scrollTo(0,document.body.scrollHeight);</script>';
                flush();
                ob_flush();
            }
            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ' . $total . ' agentes foram alterados' . "\n");
            echo '<dt>Resultado</dt><dd>' . $total . ' agentes foram alterados</dd>';
        } else {
            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Nenhum agente foi encontrado para atualizar' . "\n");
            echo '<dt>Resultado</dt><dd>Nenhum agente foi encontrado para atualizar</dd>';
        }
        echo '<script>window.scrollTo(0,document.body.scrollHeight);</script>';
        $mysql->close();
    } catch (GDbException $ex) {
        throw new Exception($ex);
    }
} catch (Exception $e) {
    echo 'Erro ao executar cron de Atualização de Regras de Users Agents: <br/>' . $e->getMessage();
    $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Erro ao executar cron de Atualização de Regras de Users Agents: ' . $e->getMessage() . "\n");
    salvarEvento('E', $e->getErrorLog(), '');
}
echo '</dl>';
echo '</fieldset>';
echo carregarBotoes("V");
echo $form->close();
echo gerarRodape(array('tipo' => 'box', 'col' => 8));

salvarEvento('S', 'Cron de Atualização de Regras de Users Agents - FINALIZADO', '');

$escreve = fwrite($fp, date("d/m/Y H:i:s") . " ------ TÉRMINO CRON -----\n");
fclose($fp);
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
</script>