<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");

$ehResponsavel = ((int) getPerfilSessao() == PERFIL_RESPONSAVEL);
$porPagina = 15;
$pagina = max(1, (int) ($_GET["pg"] ?? 1));
$tipo = $_GET["tipo"] ?? '';
$res = $_GET["res"] ?? '';
$dias = (int) ($_GET["dias"] ?? 30);
if (!in_array($dias, array(30, 90, 365))) {
    $dias = 30;
}

$param = array();
$tipos = "";
$cond = painelCondicaoAcesso($param, $tipos);
$where = " WHERE " . $cond . " AND sim.sim_dti_criacao >= DATE_SUB(NOW(), INTERVAL " . $dias . " DAY)";
if ($tipo == 'C' || $tipo == 'R') {
    $where .= " AND sim.sim_cha_tipo = '" . $tipo . "'";
}
$negados = "(SELECT COUNT(*) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo AND ms.ms_cha_status = 'N')";
if ($res == 'ok') {
    $where .= " AND " . $negados . " = 0";
} elseif ($res == 'neg') {
    $where .= " AND " . $negados . " > 0";
}

$mysql = new GDbMysql();
$mysql->execute("SELECT COUNT(*) FROM simulacao sim" . $where, array_merge(array($tipos), $param));
$mysql->fetch();
$total = (int) $mysql->res[0];
$mysql->close();

$linhas = array();
$mysql = new GDbMysql();
$mysql->execute("SELECT sim.sim_int_codigo, sim.sim_dti_criacao, sim.sim_cha_tipo, sim.cas_int_codigo, pac.pac_var_cpf, usu.usu_var_nome,
        (SELECT COUNT(*) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo) AS itens,
        " . $negados . " AS negados,
        (SELECT COALESCE(SUM(ms.ms_dec_valor_ms),0) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo AND ms.ms_cha_status <> 'N') AS vms,
        (SELECT COALESCE(SUM(ms.ms_dec_valor_cliente),0) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo AND ms.ms_cha_status <> 'N') AS vpac
    FROM simulacao sim LEFT JOIN paciente pac ON pac.pac_int_codigo = sim.pac_int_codigo LEFT JOIN usuario usu ON usu.usu_int_codigo = sim.usu_int_codigo"
        . $where . " ORDER BY sim.sim_dti_criacao DESC LIMIT " . $porPagina . " OFFSET " . (($pagina - 1) * $porPagina), array_merge(array($tipos), $param));
while ($mysql->fetch()) {
    $linhas[] = array_map(function ($v) { return $v; }, $mysql->res);
}
$mysql->close();

// exportação em CSV (abre direto no Excel): mesmos filtros da tela, sem paginação
if (($_GET["exportar"] ?? '') == '1') {
    $mysql = new GDbMysql();
    $mysql->execute("SELECT sim.sim_int_codigo, sim.sim_dti_criacao, sim.sim_cha_tipo, sim.cas_int_codigo, pac.pac_var_cpf, usu.usu_var_nome,
            (SELECT COUNT(*) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo) AS itens,
            " . $negados . " AS negados,
            (SELECT COALESCE(SUM(ms.ms_dec_valor_ms),0) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo AND ms.ms_cha_status <> 'N') AS vms,
            (SELECT COALESCE(SUM(ms.ms_dec_valor_cliente),0) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo AND ms.ms_cha_status <> 'N') AS vpac
        FROM simulacao sim LEFT JOIN paciente pac ON pac.pac_int_codigo = sim.pac_int_codigo LEFT JOIN usuario usu ON usu.usu_int_codigo = sim.usu_int_codigo"
            . $where . " ORDER BY sim.sim_dti_criacao DESC LIMIT 5000", array_merge(array($tipos), $param));
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="historico-simulacoes-' . date('Ymd-His') . '.csv"');
    echo "\xEF\xBB\xBF";
    $saida = fopen('php://output', 'w');
    $cab = array('Código', 'Data', 'Tipo', 'Referência');
    if ($ehResponsavel) {
        $cab[] = 'Operador';
    }
    fputcsv($saida, array_merge($cab, array('Itens', 'Itens negados', 'MS paga (R$)', 'Paciente paga (R$)')), ';');
    while ($mysql->fetch()) {
        $linha = array($mysql->res["sim_int_codigo"], date('d/m/Y H:i', strtotime($mysql->res["sim_dti_criacao"])), $mysql->res["sim_cha_tipo"] == 'R' ? 'Livre' : 'Por casos',
            $mysql->res["sim_cha_tipo"] == 'R' ? 'CPF ' . preg_replace('/^(\d{3})\.(\d{3})\.(\d{3})-(\d{2})$/', '***.$2.$3-**', (string) $mysql->res["pac_var_cpf"]) : 'Caso ' . formataCodigoCaso($mysql->res["cas_int_codigo"]));
        if ($ehResponsavel) {
            $linha[] = $mysql->res["usu_var_nome"];
        }
        fputcsv($saida, array_merge($linha, array($mysql->res["itens"], $mysql->res["negados"], number_format((float) $mysql->res["vms"], 2, ',', ''), number_format((float) $mysql->res["vpac"], 2, ',', ''))), ';');
    }
    $mysql->close();
    fclose($saida);
    exit;
}

$header = new GHeaderPainel('Histórico');
$header->show();
function urlHist($extra) {
    $q = array_merge(array("tipo" => $_GET["tipo"] ?? '', "res" => $_GET["res"] ?? '', "dias" => $_GET["dias"] ?? 30), $extra);
    return URL_SYS . 'painel/historico/?' . http_build_query($q);
}
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><span class="atual">Histórico</span></div>
<h1 class="painel-titulo">Histórico de simulações</h1>
<p class="painel-subtitulo"><?php echo $ehResponsavel ? 'Simulações de todos os operadores da sua empresa.' : 'Revise o resultado de cada simulação feita por você.'; ?></p>

<form method="get" class="painel-bloco" style="padding:20px 24px">
    <div class="painel-linha">
        <div class="painel-campo" style="margin:0"><label>Período</label><select name="dias"><option value="30"<?php echo $dias == 30 ? ' selected' : ''; ?>>Últimos 30 dias</option><option value="90"<?php echo $dias == 90 ? ' selected' : ''; ?>>Últimos 90 dias</option><option value="365"<?php echo $dias == 365 ? ' selected' : ''; ?>>Último ano</option></select></div>
        <div class="painel-campo" style="margin:0"><label>Tipo</label><select name="tipo"><option value="">Todos</option><option value="C"<?php echo $tipo == 'C' ? ' selected' : ''; ?>>Por casos</option><option value="R"<?php echo $tipo == 'R' ? ' selected' : ''; ?>>Livre</option></select></div>
        <div class="painel-campo" style="margin:0"><label>Resultado</label><select name="res"><option value="">Todos</option><option value="ok"<?php echo $res == 'ok' ? ' selected' : ''; ?>>Todos autorizados</option><option value="neg"<?php echo $res == 'neg' ? ' selected' : ''; ?>>Com itens negados</option></select></div>
        <div class="painel-campo" style="margin:0;flex:0 0 auto"><button class="painel-btn" type="submit">Filtrar</button></div>
        <div class="painel-campo" style="margin:0;flex:0 0 auto"><a class="painel-btn secundario" href="<?php echo urlHist(array("exportar" => 1)); ?>"><i class="uil uil-download-alt"></i> Exportar CSV</a></div>
    </div>
</form>

<div class="painel-bloco" style="overflow-x:auto">
    <table class="painel-tabela">
        <thead><tr><th>Data</th><th>Tipo</th><th>Referência</th><?php if ($ehResponsavel) { ?><th>Operador</th><?php } ?><th>Itens</th><th>Resultado</th><th>MS paga</th><th>Paciente</th><th></th></tr></thead>
        <tbody>
            <?php if (!count($linhas)) { ?>
                <tr><td colspan="9" style="text-align:center;color:var(--pn-suave);padding:28px 0">Nenhuma simulação encontrada.</td></tr>
            <?php } foreach ($linhas as $l) { ?>
                <tr>
                    <td style="color:var(--pn-suave)"><?php echo date('d/m/Y H:i', strtotime($l["sim_dti_criacao"])); ?></td>
                    <td style="font-weight:600;color:<?php echo $l["sim_cha_tipo"] == 'R' ? 'var(--pn-verde)' : 'var(--pn-azul)'; ?>"><?php echo $l["sim_cha_tipo"] == 'R' ? 'Livre' : 'Por casos'; ?></td>
                    <td><?php echo $l["sim_cha_tipo"] == 'R' ? 'CPF ' . ph(preg_replace('/^(\d{3})\.(\d{3})\.(\d{3})-(\d{2})$/', '***.$2.$3-**', (string) $l["pac_var_cpf"])) : 'Caso ' . formataCodigoCaso($l["cas_int_codigo"]); ?></td>
                    <?php if ($ehResponsavel) { ?><td><?php echo ph($l["usu_var_nome"]); ?></td><?php } ?>
                    <td><?php echo (int) $l["itens"]; ?></td>
                    <td><?php echo ((int) $l["negados"] > 0) ? '<span class="painel-chip negado">' . (int) $l["negados"] . ' negado(s)</span>' : '<span class="painel-chip ok">Todos autorizados</span>'; ?></td>
                    <td><b><?php echo pmoeda($l["vms"]); ?></b></td>
                    <td><b><?php echo pmoeda($l["vpac"]); ?></b></td>
                    <td><a href="<?php echo URL_SYS; ?>painel/resultado/<?php echo (int) $l["sim_int_codigo"]; ?>/"><b>Ver</b></a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <div style="display:flex;justify-content:space-between;align-items:center;padding-top:18px;font-size:14px;color:var(--pn-suave);flex-wrap:wrap;gap:12px">
        <span><?php echo $total == 0 ? '' : 'Mostrando ' . ((($pagina - 1) * $porPagina) + 1) . '–' . min($total, $pagina * $porPagina) . ' de ' . $total . ' simulações'; ?></span>
        <span style="display:flex;gap:8px">
            <?php if ($pagina > 1) { ?><a class="painel-btn secundario" style="height:38px" href="<?php echo urlHist(array("pg" => $pagina - 1)); ?>">Anterior</a><?php } ?>
            <?php if ($pagina * $porPagina < $total) { ?><a class="painel-btn secundario" style="height:38px" href="<?php echo urlHist(array("pg" => $pagina + 1)); ?>">Próxima</a><?php } ?>
        </span>
    </div>
</div>
<?php
$footer = new GFooterPainel();
$footer->show();
?>
