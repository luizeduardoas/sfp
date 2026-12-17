<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("IMPORTACOES");

GF::import(array("medico"));
require_once(ROOT_SYS_CLASS . "cnesImportService.php");

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Importações", URL_SYS . 'importacoes/importacoes/', 1);

$header = new GHeader("Importar Médicos (CNES)", true);
$header->addMenu("IMPORTACOES", "Importar Médicos (CNES)", "Lê os arquivos do CNES que estão na pasta do servidor e cadastra os médicos que ainda não existem");
$header->show(false, $breadcrumb);

$competencias = CnesImportService::listarCompetencias();
$competencia = preg_replace('/\D/', '', (string) ($_POST["competencia"] ?? ''));
$processar = ($competencia !== '');

function cnesTamanho($b) {
    if ($b >= 1073741824) {
        return number_format($b / 1073741824, 2, ',', '.') . ' GB';
    }
    return number_format($b / 1048576, 1, ',', '.') . ' MB';
}

function cnesCompetenciaTexto($c) {
    return substr($c, 4, 2) . '/' . substr($c, 0, 4);
}

$html = '<div class="col-xs-12">';
$html .= '<h3 class="header smaller lighter green">Importar médicos do CNES</h3>';
$html .= '<div class="alert alert-info">';
$html .= '<b>Como funciona:</b> envie por FTP, para a pasta <code>importacoes/importacoes/importadas/</code> do servidor, os <b>dois arquivos da mesma competência</b>, com estes nomes (AAAAMM = ano e mês, ex.: 202610):<br>';
$html .= '&bull; <code>' . CnesImportService::PREFIXO_VINCULOS . 'AAAAMM.csv</code> &mdash; vínculos (número do registro/CRM, conselho de classe, CBO e UF)<br>';
$html .= '&bull; <code>' . CnesImportService::PREFIXO_DADOS . 'AAAAMM.csv</code> &mdash; dados do profissional (nome)<br>';
$html .= 'O sistema encontra os dois pelo nome, cruza pela chave <code>CO_PROFISSIONAL_SUS</code>, mantém somente médicos (conselho 71 ou CBO iniciado em 225) ';
$html .= 'e <b>cadastra apenas os que ainda não existem</b> (CRM + UF). Quem já está cadastrado não é alterado.';
$html .= '</div>';
echo $html;

if (!$processar) {
    $html = '<form id="mform1" method="post" autocomplete="off" action="">';
    if (count($competencias) == 0) {
        $html .= '<div class="alert alert-warning">Nenhum arquivo do CNES encontrado na pasta. Coloque os arquivos <code>' . CnesImportService::PREFIXO_VINCULOS . 'AAAAMM.csv</code> e <code>' . CnesImportService::PREFIXO_DADOS . 'AAAAMM.csv</code>.</div>';
    } else {
        $html .= '<table class="table table-striped table-bordered"><thead><tr><th style="width:40px"></th><th>Competência</th><th>Vínculos</th><th>Dados dos profissionais</th></tr></thead><tbody>';
        $marcado = false;
        foreach ($competencias as $c => $r) {
            $ok = $r["completa"];
            $html .= '<tr' . ($ok ? '' : ' class="warning"') . '><td class="center">';
            if ($ok) {
                $html .= '<input type="radio" name="competencia" id="c' . $c . '" value="' . $c . '"' . ($marcado ? '' : ' checked') . '>';
                $marcado = true;
            }
            $html .= '</td><td><label for="c' . $c . '" style="margin:0"><b>' . cnesCompetenciaTexto($c) . '</b></label></td>';
            foreach (array("vinculos", "dados") as $t) {
                $a = $r[$t];
                $html .= '<td>' . (is_null($a) ? '<span class="text-danger">arquivo não encontrado</span>' :
                                htmlspecialchars($a["nome"], ENT_QUOTES, 'UTF-8') . ' <small class="text-muted">(' . cnesTamanho($a["tamanho"]) . ')</small>') . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        if ($marcado) {
            $html .= '<div style="margin:20px 0"><button type="submit" class="btn btn-lg btn-warning" id="btn_processar"><i class="ace-icon fa fa-cogs bigger-130"></i> Processar competência</button></div>';
        } else {
            $html .= '<div class="alert alert-warning">Nenhuma competência está com os dois arquivos na pasta.</div>';
        }
    }
    $html .= '</form>';
    echo $html;
} else {
    if (!isset($competencias[$competencia]) || !$competencias[$competencia]["completa"]) {
        echo carregarMensagem('E', 'Os dois arquivos dessa competência não foram encontrados na pasta de importação.', 12, false);
    } else {
        // resposta em partes: mostra o andamento enquanto lê os arquivos
        while (ob_get_level() > 0) {
            @ob_end_flush();
        }
        @ob_implicit_flush(true);
        echo '<h4>Processando a competência ' . cnesCompetenciaTexto($competencia) . '</h4>';
        echo '<div class="well well-sm" style="max-height:300px;overflow:auto;font-family:monospace;font-size:12px" id="cnes-log">';
        echo str_repeat(' ', 2048);
        flush();
        $log = @fopen(ROOT_SYS . "importacoes/importacoes/logs/CNES_" . date("Y-m-d") . ".txt", "a");
        $saida = function ($texto) use ($log) {
            echo '<div>' . date('H:i:s') . ' - ' . htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') . '</div>';
            echo '<script>var l=document.getElementById("cnes-log");if(l){l.scrollTop=l.scrollHeight;}</script>';
            flush();
            if ($log) {
                fwrite($log, date("d/m/Y H:i:s") . ' - ' . $texto . "\n");
            }
        };
        salvarEvento('S', 'Iniciando importação de médicos do CNES', $competencia);
        try {
            $r = (new CnesImportService())->processar($competencia, $saida);
        } catch (Exception $e) {
            $r = array("status" => false, "msg" => "Erro durante a importação: " . $e->getMessage());
        }
        echo '</div>';
        if ($r["status"]) {
            $saida("Concluído em " . $r["tempo"] . " s");
            salvarEvento('S', 'Importação de médicos do CNES concluída', json_encode($r, JSON_UNESCAPED_UNICODE));
            echo carregarMensagem('S', 'Importação concluída.', 12, false);
            echo '<table class="table table-bordered" style="max-width:560px"><tbody>';
            $linhas = array("Linhas lidas no arquivo de vínculos" => $r["lidasVinculos"], "Médicos identificados nos vínculos" => $r["medicosIdentificados"],
                "Linhas lidas no arquivo de dados" => $r["lidasDados"], "Médicos únicos (CRM + UF)" => $r["medicos"],
                "Novos médicos cadastrados" => $r["inseridos"], "Já cadastrados (não alterados)" => $r["existentes"],
                "Médicos sem nome no arquivo de dados" => $r["semNome"], "UF obtida pelo município/UF do estabelecimento" => $r["ufDerivada"]);
            foreach ($linhas as $t => $v) {
                echo '<tr><td>' . $t . '</td><td class="text-right"><b>' . number_format($v, 0, ',', '.') . '</b></td></tr>';
            }
            echo '<tr><td>Tempo de execução</td><td class="text-right"><b>' . $r["tempo"] . ' s</b></td></tr>';
            echo '</tbody></table>';
            if ($r["ufDerivada"] > 0) {
                echo '<p class="text-muted"><small>Quando o arquivo não traz a UF do CRM, é usada a UF do município (ou do estabelecimento) do vínculo; isso pode diferir da UF em que o médico tem registro.</small></p>';
            }
        } else {
            $saida("ERRO: " . $r["msg"]);
            salvarEvento('E', 'Importação de médicos do CNES falhou', $r["msg"]);
            echo carregarMensagem('E', htmlspecialchars($r["msg"], ENT_QUOTES, 'UTF-8'), 12, false);
            if (!empty($r["colunas"])) {
                echo '<p><b>Colunas encontradas no arquivo:</b><br><code>' . htmlspecialchars(implode(' ; ', $r["colunas"]), ENT_QUOTES, 'UTF-8') . '</code></p>';
            }
        }
        if ($log) {
            fclose($log);
        }
    }
    echo '<p><a class="btn btn-info" href="' . URL_SYS . 'importacoes/cnes/"><i class="ace-icon fa fa-arrow-left"></i> Voltar</a></p>';
}
echo '</div>';

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#mform1").on("submit", function () {
            return confirm("Processar a competência selecionada? Arquivos grandes podem levar vários minutos; não feche esta página.");
        });
    });
</script>
