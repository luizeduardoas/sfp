<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");
GSecurity::verificarPermissao("OPERADOR");
if ((int) getPerfilSessao() != PERFIL_RESPONSAVEL) {
    echo '<script>self.location = "' . URL_SYS . 'painel/";</script>';
    exit;
}
$emp = (int) getEmpresaSessao();

$ops = array();
$mysql = new GDbMysql();
$mysql->execute("SELECT usv.usv_int_codigo, usv.usv_cha_status, usu.usu_var_nome, usu.usu_var_identificador, usu.usu_var_email
    FROM usuario_vinculo usv INNER JOIN usuario usu ON usu.usu_int_codigo = usv.usu_int_codigo
    WHERE usv.emp_int_codigo = ? AND usv.pef_int_codigo = ? ORDER BY usu.usu_var_nome", array("ii", $emp, PERFIL_OPERADOR));
while ($mysql->fetch()) {
    $ops[] = array_map(function ($v) { return $v; }, $mysql->res);
}
$mysql->close();

$header = new GHeaderPainel('Operadores');
$header->show();
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><span class="atual">Operadores</span></div>
<h1 class="painel-titulo">Operadores</h1>
<p class="painel-subtitulo">Gerencie quem pode usar os simuladores na sua empresa.</p>
<div id="sfp-aviso"></div>

<section class="painel-bloco">
    <h2>Incluir operador</h2>
    <div class="painel-linha">
        <div class="painel-campo"><label for="op-cpf">CPF</label><input id="op-cpf" class="m-cpf" placeholder="000.000.000-00" autocomplete="off"></div>
        <div class="painel-campo"><label for="op-nome">Nome</label><input id="op-nome" maxlength="50"></div>
        <div class="painel-campo"><label for="op-email">E-mail</label><input id="op-email" type="email" maxlength="100"></div>
        <div class="painel-campo" style="flex:0 0 auto"><button type="button" id="op-incluir" class="painel-btn">Incluir</button></div>
    </div>
    <div style="font-size:13px;color:var(--pn-suave)">Se o CPF já tiver cadastro como operador, ele é apenas vinculado à sua empresa. Se for novo, enviamos um e-mail com o link para a pessoa criar a própria senha.</div>
</section>

<section class="painel-bloco" style="overflow-x:auto">
    <h2>Operadores da empresa</h2>
    <table class="painel-tabela">
        <thead><tr><th>Nome</th><th>CPF</th><th>E-mail</th><th>Situação</th><th></th></tr></thead>
        <tbody>
            <?php if (!count($ops)) { ?>
                <tr><td colspan="5" style="text-align:center;color:var(--pn-suave);padding:24px 0">Nenhum operador cadastrado.</td></tr>
            <?php } foreach ($ops as $o) { $ativo = ($o["usv_cha_status"] == 'A'); ?>
                <tr>
                    <td><b><?php echo ph($o["usu_var_nome"]); ?></b></td>
                    <td><?php echo ph($o["usu_var_identificador"]); ?></td>
                    <td><?php echo ph($o["usu_var_email"]); ?></td>
                    <td><span class="painel-chip <?php echo $ativo ? 'ok' : 'negado'; ?>"><?php echo $ativo ? 'Ativo' : 'Inativo'; ?></span></td>
                    <td style="white-space:nowrap">
                        <a href="#" class="op-status" data-usv="<?php echo (int) $o["usv_int_codigo"]; ?>" data-status="<?php echo $ativo ? 'I' : 'A'; ?>"><b><?php echo $ativo ? 'Inativar' : 'Ativar'; ?></b></a>
                        &nbsp;·&nbsp;
                        <a href="#" class="op-reenviar" data-usv="<?php echo (int) $o["usv_int_codigo"]; ?>">Reenviar senha</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</section>
<?php
$footer = new GFooterPainel();
$footer->addScript(URL_SYS_TEMA_SIMULADOR . 'js/simulador.js?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'js/simulador.js'));
$footer->addText('<script>window.SFP_URL = "' . URL_SYS . '";</script>');
$footer->addText(<<<'JS'
<script>
jQuery(function () {
    SFP.url = window.SFP_URL;
    jQuery('.m-cpf').mask('999.999.999-99');
    function op(acao, dados, recarregar) {
        jQuery.post(window.SFP_URL + 'painel/operadores/exec.php', jQuery.extend({acao: acao}, dados), null, 'json').done(function (r) {
            if (r && r.status) { SFP.sucesso(r.msg); if (recarregar) setTimeout(function () { location.reload(); }, 900); }
            else { SFP.erro(r && r.msg ? r.msg : 'Não foi possível concluir.'); }
        }).fail(function () { SFP.erro('Falha de comunicação com o servidor.'); });
    }
    jQuery('#op-incluir').on('click', function () { op('incluir', {cpf: jQuery('#op-cpf').val(), nome: jQuery('#op-nome').val(), email: jQuery('#op-email').val()}, true); });
    jQuery('.op-status').on('click', function (e) { e.preventDefault(); op('status', {usv: jQuery(this).data('usv'), status: jQuery(this).data('status')}, true); });
    jQuery('.op-reenviar').on('click', function (e) { e.preventDefault(); op('reenviar', {usv: jQuery(this).data('usv')}, false); });
});
</script>
JS
);
$footer->show();
?>
