<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("IMPORTACOES");

GF::import(array("medico"));
require_once(ROOT_SYS_CLASS . "crmValidatorService.php");

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Importações", URL_SYS . 'importacoes/importacoes/', 1);

$header = new GHeader("Testar consulta ao CFM", true);
$header->addMenu("IMPORTACOES", "Testar consulta ao CFM", "Diagnóstico da consulta de CRM no CFM: mostra o que foi enviado e o que o CFM respondeu. Não grava nada no banco");
$header->show(false, $breadcrumb);

$crm = Medico::normalizarCrm($_POST["crm"] ?? '');
$uf = Medico::normalizarUf($_POST["uf"] ?? '');
$urlManual = trim($_POST["url"] ?? '');
$metodo = (($_POST["metodo"] ?? 'POST') === 'GET') ? 'GET' : 'POST';
$corpoManual = trim($_POST["corpo"] ?? '');

$h = function ($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
};

$html = '<div class="col-xs-12">';
$html .= '<h3 class="header smaller lighter green">Testar consulta ao CFM</h3>';
$html .= '<div class="alert alert-info">Envia uma consulta de teste ao CFM e mostra o código HTTP, o tempo e a resposta crua. <b>Nada é gravado no banco.</b> '
        . 'Para testar outro endereço (descoberto no navegador, aba Rede/Network do portal do CFM), preencha o endereço e, se precisar, o corpo JSON.</div>';
$html .= '<form method="post" class="form-horizontal" action="">';
$html .= '<div class="row">';
$html .= '<div class="col-sm-2"><label>CRM (número)</label><input type="text" name="crm" class="form-control" value="' . $h($crm) . '" maxlength="10"></div>';
$html .= '<div class="col-sm-1"><label>UF</label><input type="text" name="uf" class="form-control" value="' . $h($uf) . '" maxlength="2"></div>';
$html .= '<div class="col-sm-1"><label>Método</label><select name="metodo" class="form-control"><option' . ($metodo == 'POST' ? ' selected' : '') . '>POST</option><option' . ($metodo == 'GET' ? ' selected' : '') . '>GET</option></select></div>';
$html .= '<div class="col-sm-8"><label>Endereço (opcional; vazio = endereço atual do sistema)</label><input type="text" name="url" class="form-control" value="' . $h($urlManual) . '" placeholder="' . $h(CrmValidatorService::URL_CFM) . '"></div>';
$html .= '</div><div class="space space-8"></div>';
$html .= '<label>Corpo JSON (opcional; vazio = corpo atual do sistema)</label>';
$html .= '<textarea name="corpo" class="form-control" rows="4">' . $h($corpoManual) . '</textarea>';
$html .= '<div class="space space-8"></div><button type="submit" class="btn btn-sm btn-success"><i class="ace-icon fa fa-play"></i> Testar</button>';
$html .= '</form>';

if ($crm !== '' && strlen($uf) == 2) {
    $url = ($urlManual !== '') ? $urlManual : CrmValidatorService::URL_CFM;
    $corpo = ($corpoManual !== '') ? $corpoManual : CrmValidatorService::montarCorpo($crm, $uf);
    $r = CrmValidatorService::requisitar($url, $corpo, $metodo);

    $html .= '<hr><h4>Resultado</h4><table class="table table-bordered table-condensed">';
    $html .= '<tr><th style="width:160px">Método / endereço</th><td>' . $metodo . ' ' . $h($url) . '</td></tr>';
    if ($metodo == 'POST') {
        $html .= '<tr><th>Corpo enviado</th><td><pre style="white-space:pre-wrap">' . $h($corpo) . '</pre></td></tr>';
    }
    $html .= '<tr><th>Código HTTP</th><td><b>' . ($r["http"] ?: '-') . '</b>' . $h(CrmValidatorService::explicarHttp($r["http"])) . '</td></tr>';
    $html .= '<tr><th>Tempo</th><td>' . $r["ms"] . ' ms</td></tr>';
    if ($r["corpo"] === false) {
        $html .= '<tr><th>Erro de conexão</th><td class="red">' . $h($r["erro"]) . '</td></tr>';
    } else {
        $bruto = (string) $r["corpo"];
        $json = json_decode($bruto, true);
        $bonito = is_array($json) ? json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $bruto;
        $html .= '<tr><th>Formato</th><td>' . (is_array($json) ? 'JSON válido' : 'não é JSON (pode ser página HTML, captcha ou erro)') . '</td></tr>';
        $html .= '<tr><th>Resposta (primeiros 6.000 caracteres)</th><td><pre style="max-height:420px;overflow:auto;white-space:pre-wrap">' . $h(mb_substr($bonito, 0, 6000, 'UTF-8')) . '</pre></td></tr>';
    }
    $html .= '</table>';
    $html .= '<div class="alert alert-warning"><b>Como ler:</b> 200 com lista = o endereço funciona; 200 com lista vazia = médico não encontrado; 404 = endereço errado; 403/429 = bloqueio ou captcha; sem conexão = o servidor não alcança o CFM.</div>';
} elseif (!empty($_POST)) {
    $html .= '<div class="alert alert-danger">Informe o CRM (número) e a UF com 2 letras.</div>';
}
$html .= '</div>';
echo $html;

$footer = new GFooter();
$footer->show();
