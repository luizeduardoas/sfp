<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");
GF::import(array("estado"));

$empresaAtual = carregarEmpresaSessao();
if ((int) getPerfilSessao() != PERFIL_RESPONSAVEL || is_null($empresaAtual)) {
    echo '<script>self.location = "' . URL_SYS . 'painel/";</script>';
    exit;
}
$emp = (int) $empresaAtual->getEmp_int_codigo();
$marcaArq = basename((string) $empresaAtual->getEmp_var_marca());
$temMarca = ($marcaArq != '' && file_exists(ROOT_UPLOAD . 'empresa/' . $marcaArq));

$htmlUF = '';
foreach ((new EstadoDao())->select("WHERE est_cha_status = 'A'") as $estado) {
    $sel = ($empresaAtual->getEst_cha_sigla() == $estado->getEst_cha_sigla()) ? ' selected ' : '';
    $htmlUF .= '<option value="' . $estado->getEst_cha_sigla() . '"' . $sel . '>' . ph($estado->getEst_var_descricao()) . ' (' . $estado->getEst_cha_sigla() . ')</option>';
}

// resumo da empresa
$mysql = new GDbMysql();
$qtdOperadores = (int) $mysql->executeValue("SELECT COUNT(*) FROM usuario_vinculo WHERE emp_int_codigo = ? AND pef_int_codigo = ? AND usv_cha_status = 'A';", array("ii", $emp, PERFIL_OPERADOR));
$mysql = new GDbMysql();
$qtdSim = (int) $mysql->executeValue("SELECT COUNT(*) FROM simulacao WHERE emp_int_codigo = ?;", array("i", $emp));
$mysql = new GDbMysql();
$qtdSimMes = (int) $mysql->executeValue("SELECT COUNT(*) FROM simulacao WHERE emp_int_codigo = ? AND sim_dti_criacao >= DATE_FORMAT(NOW(), '%Y-%m-01');", array("i", $emp));
$mysql = new GDbMysql();
$qtdPac = (int) $mysql->executeValue("SELECT COUNT(*) FROM paciente WHERE emp_int_codigo = ?;", array("i", $emp));

// operadores: simulações e último acesso
$operadores = array();
$mysql = new GDbMysql();
$mysql->execute("SELECT usu.usu_var_nome, usu.usu_var_email, usu.usu_dti_ultimo, v.usv_cha_status,
        (SELECT COUNT(*) FROM simulacao s WHERE s.usu_int_codigo = usu.usu_int_codigo AND s.emp_int_codigo = v.emp_int_codigo) AS total,
        (SELECT COUNT(*) FROM simulacao s WHERE s.usu_int_codigo = usu.usu_int_codigo AND s.emp_int_codigo = v.emp_int_codigo AND s.sim_dti_criacao >= DATE_FORMAT(NOW(), '%Y-%m-01')) AS mes,
        (SELECT MAX(s.sim_dti_criacao) FROM simulacao s WHERE s.usu_int_codigo = usu.usu_int_codigo AND s.emp_int_codigo = v.emp_int_codigo) AS ultima
    FROM usuario_vinculo v INNER JOIN usuario usu ON usu.usu_int_codigo = v.usu_int_codigo
    WHERE v.emp_int_codigo = ? AND v.pef_int_codigo = ? ORDER BY usu.usu_var_nome", array("ii", $emp, PERFIL_OPERADOR));
while ($mysql->fetch()) {
    $operadores[] = array_map(function ($v) { return $v; }, $mysql->res);
}
$mysql->close();
// atividade recente da empresa
$atividade = array();
$mysql = new GDbMysql();
$mysql->execute("SELECT sim.sim_int_codigo, sim.sim_dti_criacao, sim.sim_cha_tipo, sim.cas_int_codigo, usu.usu_var_nome,
        (SELECT COUNT(*) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo) AS itens,
        (SELECT COUNT(*) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo AND ms.ms_cha_status = 'N') AS negados
    FROM simulacao sim LEFT JOIN usuario usu ON usu.usu_int_codigo = sim.usu_int_codigo
    WHERE sim.emp_int_codigo = ? ORDER BY sim.sim_dti_criacao DESC LIMIT 10", array("i", $emp));
while ($mysql->fetch()) {
    $atividade[] = array_map(function ($v) { return $v; }, $mysql->res);
}
$mysql->close();

$header = new GHeaderPainel('Minha empresa');
$header->show();
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><span class="atual">Minha empresa</span></div>
<h1 class="painel-titulo">Minha empresa</h1>
<p class="painel-subtitulo">Dados e marca da sua empresa.</p>
<div id="sfp-aviso"></div>

<div class="painel-grade g4" style="margin-bottom:28px">
    <div class="painel-bloco" style="margin:0;padding:22px"><div style="font-size:13px;color:var(--pn-suave);font-weight:600">Operadores ativos</div><div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:700;color:var(--pn-verde);margin-top:6px"><?php echo $qtdOperadores; ?></div></div>
    <div class="painel-bloco" style="margin:0;padding:22px"><div style="font-size:13px;color:var(--pn-suave);font-weight:600">Simulações no mês</div><div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:700;margin-top:6px"><?php echo $qtdSimMes; ?></div></div>
    <div class="painel-bloco" style="margin:0;padding:22px"><div style="font-size:13px;color:var(--pn-suave);font-weight:600">Simulações no total</div><div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:700;margin-top:6px"><?php echo $qtdSim; ?></div></div>
    <div class="painel-bloco" style="margin:0;padding:22px"><div style="font-size:13px;color:var(--pn-suave);font-weight:600">Pacientes cadastrados</div><div style="font-family:'Space Grotesk',sans-serif;font-size:32px;font-weight:700;margin-top:6px"><?php echo $qtdPac; ?></div></div>
</div>

<div class="painel-grade g2" style="align-items:start">
    <section class="painel-bloco">
        <h2>Dados da empresa</h2>
        <div class="painel-campo"><label>Razão social</label><input value="<?php echo ph($empresaAtual->getEmp_var_razao_social()); ?>" readonly></div>
        <div class="painel-grade g2" style="gap:16px">
            <div class="painel-campo"><label>CNPJ</label><input value="<?php echo ph($empresaAtual->getEmp_var_cnpj()); ?>" readonly></div>
            <div class="painel-campo"><label for="e-uf">Estado</label><select id="e-uf" disabled><?php echo $htmlUF; ?></select></div>
        </div>
        <div class="painel-campo"><label for="e-nome">Nome fantasia</label><input id="e-nome" maxlength="100" value="<?php echo ph($empresaAtual->getEmp_var_nome()); ?>"></div>
        <p style="margin:0 0 16px;font-size:13px;color:var(--pn-suave)">Você pode alterar o nome fantasia e a marca. Razão social, CNPJ e estado são mantidos pelo administrador do sistema.</p>
        <button type="button" id="btn-empresa" class="painel-btn">Salvar dados</button>
    </section>
    <section class="painel-bloco">
        <h2>Marca da empresa</h2>
        <div class="painel-foto">
            <div class="previa marca" id="marca-previa"><?php echo $temMarca ? '<img src="' . ph(URL_UPLOAD . 'empresa/' . rawurlencode($marcaArq)) . '" alt="">' : '<span style="font-size:13px;color:var(--pn-suave);font-weight:500">Sem marca</span>'; ?></div>
            <div class="acoes">
                <label class="painel-btn secundario" for="e-marca"><i class="uil uil-image-upload"></i> Escolher imagem</label>
                <input type="file" id="e-marca" accept="image/png,image/jpeg,image/gif" style="display:none">
                <span>JPG, PNG ou GIF. A imagem é reduzida para no máximo 400 x 120 px e aparece no topo do sistema, ao lado da logo.</span>
                <a id="marca-remover" style="<?php echo $temMarca ? '' : 'display:none'; ?>"><i class="uil uil-trash-alt"></i> Remover marca</a>
            </div>
        </div>
        <button type="button" id="btn-marca" class="painel-btn">Salvar marca</button>
    </section>
</div>

<h2 class="painel-secao">Operadores</h2>
<div class="painel-bloco" style="overflow-x:auto">
    <table class="painel-tabela">
        <thead><tr><th>Operador</th><th>Situação</th><th>Simulações no mês</th><th>Total</th><th>Última simulação</th><th>Último acesso</th></tr></thead>
        <tbody>
            <?php if (!count($operadores)) { ?>
                <tr><td colspan="6" style="text-align:center;color:var(--pn-suave);padding:24px 0">Nenhum operador cadastrado. <a href="<?php echo URL_SYS; ?>painel/operadores/"><b>Cadastrar operador</b></a></td></tr>
            <?php } foreach ($operadores as $o) { ?>
                <tr>
                    <td><b><?php echo ph($o["usu_var_nome"]); ?></b><div style="font-size:13px;color:var(--pn-suave)"><?php echo ph($o["usu_var_email"]); ?></div></td>
                    <td><?php echo $o["usv_cha_status"] == 'A' ? '<span class="painel-chip ok">Ativo</span>' : '<span class="painel-chip negado">Inativo</span>'; ?></td>
                    <td><?php echo (int) $o["mes"]; ?></td>
                    <td><?php echo (int) $o["total"]; ?></td>
                    <td style="color:var(--pn-suave)"><?php echo empty($o["ultima"]) ? '-' : date('d/m/Y H:i', strtotime($o["ultima"])); ?></td>
                    <td style="color:var(--pn-suave)"><?php echo empty($o["usu_dti_ultimo"]) ? 'Nunca acessou' : date('d/m/Y H:i', strtotime($o["usu_dti_ultimo"])); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<h2 class="painel-secao">Atividade recente</h2>
<div class="painel-bloco" style="overflow-x:auto">
    <?php if (!count($atividade)) { ?>
        <div style="text-align:center;color:var(--pn-suave);padding:12px 0">Ainda não há simulações na sua empresa.</div>
    <?php } else { ?>
        <table class="painel-tabela">
            <thead><tr><th>Data</th><th>Operador</th><th>Tipo</th><th>Referência</th><th>Itens</th><th>Resultado</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($atividade as $u) { ?>
                    <tr>
                        <td style="color:var(--pn-suave)"><?php echo date('d/m/Y H:i', strtotime($u["sim_dti_criacao"])); ?></td>
                        <td><?php echo ph($u["usu_var_nome"]); ?></td>
                        <td><?php echo ($u["sim_cha_tipo"] == 'R') ? 'Livre' : 'Por casos'; ?></td>
                        <td><?php echo ($u["sim_cha_tipo"] == 'R') ? '-' : 'Caso ' . formataCodigoCaso($u["cas_int_codigo"]); ?></td>
                        <td><?php echo (int) $u["itens"]; ?></td>
                        <td><?php echo ((int) $u["negados"] > 0) ? '<span class="painel-chip negado">' . (int) $u["negados"] . ' negado(s)</span>' : '<span class="painel-chip ok">Todos autorizados</span>'; ?></td>
                        <td><a href="<?php echo URL_SYS; ?>painel/resultado/<?php echo (int) $u["sim_int_codigo"]; ?>/"><b>Ver</b></a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</div>
<?php
$footer = new GFooterPainel();
$footer->addScript(URL_SYS_TEMA_SIMULADOR . 'js/simulador.js?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'js/simulador.js'));
$footer->addText('<script>window.SFP_URL = "' . URL_SYS . '";</script>');
$footer->addText(<<<'JS'
<script>
jQuery(function () {
    var removerMarca = false;
    function enviar(fd, depois) {
        jQuery.ajax({url: window.SFP_URL + 'painel/empresa/exec.php', type: 'POST', data: fd, processData: false, contentType: false, dataType: 'json'})
            .done(function (r) {
                if (r && r.status) { SFP.sucesso(r.msg || 'Salvo com sucesso.'); if (depois) setTimeout(depois, 800); }
                else { SFP.erro(r && r.msg ? r.msg : 'Não foi possível concluir.'); }
            }).fail(function (xhr) { SFP.erro('Falha de comunicação com o servidor.'); });
    }
    jQuery('#e-marca').on('change', function () {
        var f = this.files[0];
        if (!f) return;
        removerMarca = false;
        var rd = new FileReader();
        rd.onload = function (e) { jQuery('#marca-previa').html('<img alt="">').find('img').attr('src', e.target.result); jQuery('#marca-remover').show(); };
        rd.readAsDataURL(f);
    });
    jQuery('#marca-remover').on('click', function () {
        removerMarca = true;
        jQuery('#e-marca').val('');
        jQuery('#marca-previa').html('<span style="font-size:13px;color:#5B6B70;font-weight:500">Sem marca</span>');
        jQuery(this).hide();
    });
    jQuery('#btn-empresa').on('click', function () {
        if (jQuery.trim(jQuery('#e-nome').val()).length < 3) { SFP.erro('Informe o nome fantasia da empresa.'); return; }
        var fd = new FormData();
        fd.append('acao', 'dados');
        fd.append('nome', jQuery('#e-nome').val());
        enviar(fd, function () { location.reload(); });
    });
    jQuery('#btn-marca').on('click', function () {
        var f = jQuery('#e-marca')[0].files[0];
        if (!f && !removerMarca) { SFP.erro('Escolha uma imagem ou remova a marca atual.'); return; }
        var fd = new FormData();
        fd.append('acao', 'marca');
        if (removerMarca) fd.append('remover', '1');
        else fd.append('marca', f);
        enviar(fd, function () { location.reload(); });
    });
});
</script>
JS
);
$footer->show();
?>
