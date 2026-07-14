<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

$fp = fopen(ROOT_VAR . "log/crons/cronAgents_" . date("Y-m-d") . ".txt", "a");
chown(ROOT_VAR . "log/crons/cronAgents_" . date("Y-m-d") . ".txt", 'apache');
$escreve = fwrite($fp, "\n\n");
$escreve = fwrite($fp, date("d/m/Y H:i:s") . " ------ INÍCIO CRON -----\n");

salvarEvento('S', 'Cron de Atualização com Inserção de Users Agents - INICIADO', '');

ob_start();

$form = new GForm();
echo gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Cron de Atualização com Inserção de Users Agents',
    'id' => 'cron',
    'col' => 8,
    'fa' => 'cogs'
));
echo $form->open("form");
echo '<fieldset>';
echo '<dl class="dl-horizontal dl-imagens">';
try {
    try {
        $mysqlIns = new GDbMysql();
        $mysql = new GDbMysql();
        $mysql->execute("SELECT DISTINCT(ace.ace_var_agent) FROM acesso ace WHERE ace.ace_var_agent IS NOT NULL AND NOT EXISTS (SELECT 1 FROM agente age WHERE ace.ace_var_agent = age.age_var_identificador )");
        $total = $mysql->numRows();
        $i = 0;
        if ($total) {
            echo '<dt>Processando</dt><dd>' . $total . ' agentes</dd>';
            echo '<hr/>';
            while ($mysql->fetch()) {
                $i++;
                $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Buscando Agente: ' . $mysql->res["ace_var_agent"] . "\n");
                echo '<dt>Buscando Agente ' . $i . '/' . $total . '</dt><dd>' . $mysql->res["ace_var_agent"] . '</dd>';
                $query = http_build_query(array('access_key' => USERSTACK_KEY, 'ua' => $mysql->res["ace_var_agent"]));
                $url = USERSTACK_URL . '?' . $query;
                $json = file_get_contents($url);
                $results = json_decode($json, TRUE);
                $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Encontrado Agente: ' . $results["type"] . "\n");
                echo '<dt>Encontrado Agente ' . $i . '/' . $total . '</dt><dd>' . $results["type"] . '</dd>';
                list($valido, $motivo) = validarUserAgent($results);
                $param = array("ssssssssssss", $results["ua"], $results["type"], convertBooleanToChar($results["device"]["is_mobile_device"]), $results["os"]["code"], $results["os"]["name"], $results["browser"]["name"], $results["browser"]["version"], $results["browser"]["version_major"], convertBooleanToChar($results["crawler"]["is_crawler"]), $json, $valido, $motivo);
                $mysqlIns->execute("INSERT INTO agente (age_var_identificador, age_var_tipo, age_cha_mobile, age_var_os_codigo, age_var_os_name, age_var_browser, age_var_browser_versao, age_var_browser_maior, age_cha_crawler, age_txt_json, age_cha_valido, age_var_motivo) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)", $param, false);
                $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Inserindo Agente: ' . (($mysqlIns->affectedRows() == 1) ? 'Sucesso' : 'Erro') . "\n");
                echo '<dt>Inserindo Agente ' . $i . '/' . $total . '</dt><dd>' . (($mysqlIns->affectedRows() == 1) ? '<i class="ace-icon fa fa-check bigger-110 green"></i> Sucesso' : '<i class="ace-icon fa fa-times bigger-110 red"></i> Erro') . '</dd>';
                echo '<hr/>';
                echo '<script>window.scrollTo(0,document.body.scrollHeight);</script>';
                flush();
                ob_flush();
            }
            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ' . $total . ' agentes foram inseridos' . "\n");
            echo '<dt>Resultado</dt><dd>' . $total . ' agentes foram inseridos</dd>';
        } else {
            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Nenhum agente novo foi encontrado para inserir' . "\n");
            echo '<dt>Processamento</dt><dd>Nenhum agente novo foi encontrado para inserir</dd>';
        }
        echo '<script>window.scrollTo(0,document.body.scrollHeight);</script>';
        $mysql->close();
    } catch (GDbException $ex) {
        throw new Exception($ex);
    }
} catch (Exception $e) {
    echo 'Erro ao executar Cron de Atualização com Inserção de Users Agents: <br/>' . $e->getMessage();
    $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Erro ao executar Cron de Atualização com Inserção de Users Agents: ' . $e->getMessage() . "\n");
    salvarEvento('E', $e->getErrorLog(), '');
}
echo '</dl>';
echo '</fieldset>';
echo carregarBotoes("V");
echo $form->close();
echo gerarRodape(array('tipo' => 'box', 'col' => 8));

salvarEvento('S', 'Cron de Atualização com Inserção de Users Agents - FINALIZADO', '');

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