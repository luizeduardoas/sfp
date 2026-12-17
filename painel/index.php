<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");
GSecurity::verificarAutenticacao();
GSecurity::verificarPermissao("PAINEL");
require_once(__DIR__ . "/lib.php");
// quem é da área administrativa volta para a home administrativa
if (!in_array((int) getPerfilSessao(), array(PERFIL_OPERADOR, PERFIL_RESPONSAVEL))) {
    echo '<script>self.location = "' . URL_SYS . 'home/";</script>';
    exit;
}

$header = new GHeaderPainel('Painel');
$header->show();

$usuarioSessao = getUsuarioSessao();
$ehResponsavel = ($usuarioSessao->getPerfil()->getPef_int_codigo() == PERFIL_RESPONSAVEL);
$nomeEmpresa = $_SESSION["emp_var_nome"] ?? '';
?>
<h1 class="painel-titulo">Olá, <?php echo htmlspecialchars(strtok($usuarioSessao->getUsu_var_nome(), ' '), ENT_QUOTES, 'UTF-8'); ?>!</h1>
<p class="painel-subtitulo">O que você quer fazer hoje?</p>

<?php
// primeiros passos do Responsável: some quando tudo estiver feito
if ($ehResponsavel && !is_null(getEmpresaSessao())) {
    $empObj = carregarEmpresaSessao();
    $empId = (int) getEmpresaSessao();
    $marcaArqOnb = is_null($empObj) ? '' : basename((string) $empObj->getEmp_var_marca());
    $temMarcaOnb = ($marcaArqOnb != '' && file_exists(ROOT_UPLOAD . 'empresa/' . $marcaArqOnb));
    $mysqlOnb = new GDbMysql();
    $temOperadorOnb = ((int) $mysqlOnb->executeValue("SELECT COUNT(*) FROM usuario_vinculo WHERE emp_int_codigo = ? AND pef_int_codigo = ?;", array("ii", $empId, PERFIL_OPERADOR)) > 0);
    $mysqlOnb = new GDbMysql();
    $temSimOnb = ((int) $mysqlOnb->executeValue("SELECT COUNT(*) FROM simulacao WHERE emp_int_codigo = ?;", array("i", $empId)) > 0);
    $passosOnb = array(
        array($temMarcaOnb, 'Adicionar a marca da empresa', 'painel/empresa/'),
        array($temOperadorOnb, 'Cadastrar o primeiro operador', 'painel/operadores/'),
        array($temSimOnb, 'Fazer a primeira simulação', 'painel/real/')
    );
    $feitosOnb = 0;
    foreach ($passosOnb as $p) {
        $feitosOnb += $p[0] ? 1 : 0;
    }
    if ($feitosOnb < count($passosOnb)) {
        ?>
        <div class="painel-bloco" style="border-left:6px solid var(--pn-amarelo)">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center;margin-bottom:12px">
                <h2 style="margin:0;font-size:20px;font-weight:700">Primeiros passos da sua empresa</h2>
                <span class="painel-chip ok"><?php echo $feitosOnb; ?> de <?php echo count($passosOnb); ?> concluídos</span>
            </div>
            <div style="display:flex;flex-direction:column;gap:10px">
                <?php foreach ($passosOnb as $p) { ?>
                    <a href="<?php echo URL_SYS . $p[2]; ?>" style="display:flex;align-items:center;gap:12px;text-decoration:none;color:<?php echo $p[0] ? 'var(--pn-suave)' : 'var(--pn-texto)'; ?>;font-size:15px;font-weight:<?php echo $p[0] ? '400' : '600'; ?>">
                        <i class="uil <?php echo $p[0] ? 'uil-check-circle' : 'uil-circle'; ?>" style="font-size:24px;color:<?php echo $p[0] ? 'var(--pn-verde)' : '#9AA9AD'; ?>"></i>
                        <span<?php echo $p[0] ? ' style="text-decoration:line-through"' : ''; ?>><?php echo ph($p[1]); ?></span>
                    </a>
                <?php } ?>
            </div>
        </div>
        <?php
    }
}
?>
<div class="painel-destaques">
    <a class="painel-destaque casos" href="<?php echo URL_SYS; ?>painel/casos/">
        <div class="icone"><?php echo iconeSimulador('casos', 32); ?></div>
        <h3>Simulador por casos</h3>
        <p>Treine com situações prontas de balcão: paciente, receita e medicamentos já definidos. O sistema autoriza ou nega com as regras do programa.</p>
        <span class="acao">Começar um caso →</span>
    </a>
    <a class="painel-destaque" href="<?php echo URL_SYS; ?>painel/real/">
        <div class="icone"><?php echo iconeSimulador('livre', 32); ?></div>
        <h3>Simulação livre</h3>
        <p>Informe o CPF, a receita e os medicamentos de uma venda real do balcão e veja o resultado da pré-autorização.</p>
        <span class="acao">Nova simulação →</span>
    </a>
</div>

<h2 class="painel-secao">Atalhos</h2>
<div class="painel-cards">
    <a class="painel-card" href="<?php echo URL_SYS; ?>painel/historico/">
        <div class="icone"><i class="uil uil-history"></i></div>
        <h3>Histórico</h3>
        <p>Revise o resultado de cada simulação feita.</p>
    </a>
    <a class="painel-card" href="<?php echo URL_SYS; ?>painel/ajuda/">
        <div class="icone"><i class="uil uil-question-circle"></i></div>
        <h3>Ajuda</h3>
        <p>Perguntas frequentes e códigos de retorno do programa.</p>
    </a>
    <?php if ($ehResponsavel) { ?>
        <a class="painel-card" href="<?php echo URL_SYS; ?>painel/operadores/">
            <div class="icone"><i class="uil uil-users-alt"></i></div>
            <h3>Operadores</h3>
            <p>Gerencie os operadores da sua empresa.</p>
        </a>
        <a class="painel-card" href="<?php echo URL_SYS; ?>painel/empresa/">
            <div class="icone"><i class="uil uil-building"></i></div>
            <h3>Minha empresa</h3>
            <p>Marca, dados e atividade dos operadores.</p>
        </a>
    <?php } ?>
    <a class="painel-card" href="<?php echo URL_SYS; ?>simulacao/">
        <div class="icone"><i class="uil uil-clock-eight"></i></div>
        <h3>Simulador de casos (modelo antigo)</h3>
        <p>Versão anterior, mantida por enquanto. Será desativada.</p>
    </a>
</div>

<?php
// últimas simulações do usuário
$mysql = new GDbMysql();
$ultimas = array();
$mysql->execute("SELECT sim.sim_int_codigo, sim.sim_dti_criacao, sim.sim_cha_tipo, sim.cas_int_codigo,
        (SELECT COUNT(*) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo) AS itens,
        (SELECT COUNT(*) FROM medicamento_simulacao ms WHERE ms.sim_int_codigo = sim.sim_int_codigo AND ms.ms_cha_status = 'N') AS negados
    FROM simulacao sim WHERE sim.usu_int_codigo = ? ORDER BY sim.sim_dti_criacao DESC LIMIT 5", array("i", $usuarioSessao->getUsu_int_codigo()));
while ($mysql->fetch()) {
    $ultimas[] = array_map(function ($v) { return $v; }, $mysql->res);
}
$mysql->close();
?>
<h2 class="painel-secao">Últimas simulações</h2>
<div class="painel-bloco">
    <?php if (count($ultimas) == 0) { ?>
        <div style="text-align:center;color:var(--pn-suave);padding:12px 0">Você ainda não fez nenhuma simulação.</div>
    <?php } else { ?>
        <table class="painel-tabela">
            <thead><tr><th>Data</th><th>Tipo</th><th>Referência</th><th>Itens</th><th>Resultado</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($ultimas as $u) { ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($u["sim_dti_criacao"])); ?></td>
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
$footer->show();
?>
