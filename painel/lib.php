<?php
// Funções comuns das telas de resultado, comprovante e histórico do painel

function ph($t) {
    return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8');
}

function pmoeda($v) {
    return 'R$ ' . number_format((float) $v, 2, ',', '.');
}

/** condição de acesso: simulações do próprio usuário; o Responsável vê também as da empresa */
function painelCondicaoAcesso(&$param, &$tipos) {
    $usu = getUsuarioSessao();
    $emp = getEmpresaSessao();
    if ((int) getPerfilSessao() == PERFIL_RESPONSAVEL && !empty($emp)) {
        $param[] = $emp;
        $tipos .= "i";
        return "(sim.emp_int_codigo = ?)";
    }
    $param[] = $usu->getUsu_int_codigo();
    $tipos .= "i";
    return "(sim.usu_int_codigo = ?)";
}

/**
 * Carrega a simulação e seus itens (null se não existir ou sem acesso).
 * @return array|null
 */
function painelCarregarSimulacao($sim_int_codigo) {
    $param = array((int) $sim_int_codigo);
    $tipos = "i";
    $cond = painelCondicaoAcesso($param, $tipos);
    $mysql = new GDbMysql();
    $mysql->execute("SELECT sim.sim_int_codigo, sim.sim_cha_tipo, sim.cas_int_codigo, sim.sim_dti_criacao, sim.sim_dat_venda, sim.sim_dat_prescricao, sim.est_cha_sigla,
            pac.pac_var_nome, pac.pac_var_cpf, mdc.med_var_crm, mdc.med_cha_uf, usu.usu_var_nome, emp.emp_var_nome
        FROM simulacao sim
        LEFT JOIN paciente pac ON pac.pac_int_codigo = sim.pac_int_codigo
        LEFT JOIN medico mdc ON mdc.med_int_codigo = sim.med_int_codigo
        LEFT JOIN usuario usu ON usu.usu_int_codigo = sim.usu_int_codigo
        LEFT JOIN empresa emp ON emp.emp_int_codigo = sim.emp_int_codigo
        WHERE sim.sim_int_codigo = ? AND " . $cond, array_merge(array($tipos), $param));
    $sim = null;
    if ($mysql->fetch()) {
        $sim = array_map(function ($v) { return $v; }, $mysql->res);
    }
    $mysql->close();
    if (is_null($sim)) {
        return null;
    }
    $sim["itens"] = array();
    $mysql = new GDbMysql();
    $mysql->execute("SELECT ms.ms_int_quantidade, ms.ms_dec_valor_referencia, ms.ms_dec_valor_venda, ms.ms_dec_taxa, ms.ms_cha_status, ms.ms_dec_valor_ms, ms.ms_dec_valor_cliente, ms.ret_cha_codigo,
            ms.ms_int_posologia, m.med_int_codigo, m.med_var_ean, m.med_int_quantidade_apresentacao,
            m.med_var_nome, m.med_var_apresentacao, ret.ret_var_descricao, ret.ret_var_video
        FROM medicamento_simulacao ms
        INNER JOIN medicamento m ON m.med_int_codigo = ms.med_int_codigo
        LEFT JOIN retorno ret ON ret.ret_cha_codigo = ms.ret_cha_codigo
        WHERE ms.sim_int_codigo = ? ORDER BY m.med_var_nome", array("i", (int) $sim_int_codigo));
    while ($mysql->fetch()) {
        $sim["itens"][] = array_map(function ($v) { return $v; }, $mysql->res);
    }
    $mysql->close();
    // totais dos itens autorizados
    $sim["autorizados"] = 0;
    $sim["total_venda"] = 0;
    $sim["total_ms"] = 0;
    $sim["total_paciente"] = 0;
    foreach ($sim["itens"] as $it) {
        if ($it["ms_cha_status"] != 'N') {
            $sim["autorizados"]++;
            $sim["total_venda"] += $it["ms_dec_valor_venda"] * $it["ms_int_quantidade"];
            $sim["total_ms"] += $it["ms_dec_valor_ms"];
            $sim["total_paciente"] += $it["ms_dec_valor_cliente"];
        }
    }
    return $sim;
}

/**
 * Dados da simulação para a opção "Corrigir": usa o que foi digitado (guardado na sessão)
 * ou, se não houver, remonta a partir do que foi gravado.
 * @return array|null com dp, uf, cpf, crm, crm_uf, itens
 */
function painelDadosCorrecao($sim_int_codigo) {
    $sim = painelCarregarSimulacao((int) $sim_int_codigo);
    if (is_null($sim)) {
        return null;
    }
    $snap = $_SESSION["painel_corrigir"][(int) $sim_int_codigo] ?? null;
    if (!is_null($snap)) {
        $snap["tipo"] = $sim["sim_cha_tipo"];
        $snap["cas_int_codigo"] = $sim["cas_int_codigo"];
        return $snap;
    }
    $itens = array();
    foreach ($sim["itens"] as $it) {
        $preco = (float) $it["ms_dec_valor_venda"];
        $qtd = (int) $it["ms_int_quantidade"];
        $itens[] = array("med_int_codigo" => $it["med_int_codigo"], "med_var_ean" => $it["med_var_ean"], "med_var_nome" => $it["med_var_nome"],
            "med_var_apresentacao" => $it["med_var_apresentacao"], "med_int_quantidade_apresentacao" => $it["med_int_quantidade_apresentacao"],
            "mc_int_quantidade" => $qtd, "mc_var_posologia" => (int) $it["ms_int_posologia"], "mc_dec_preco" => $preco, "ms" => $preco, "total" => $qtd * $preco);
    }
    return array("tipo" => $sim["sim_cha_tipo"], "cas_int_codigo" => $sim["cas_int_codigo"], "dp" => date('d/m/Y', strtotime($sim["sim_dat_prescricao"])),
        "uf" => $sim["est_cha_sigla"], "cpf" => (string) $sim["pac_var_cpf"], "crm" => (string) $sim["med_var_crm"],
        "crm_uf" => (string) $sim["med_cha_uf"], "itens" => $itens);
}

/** javascript que preenche o formulário com os dados da correção */
function painelJsPreencher($dados) {
    $d = array("dp" => $dados["dp"], "uf" => $dados["uf"], "cpf" => $dados["cpf"], "crm" => $dados["crm"], "crm_uf" => $dados["crm_uf"]);
    return '<script>window.SFP_PREENCHER = ' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . ';</script>';
}

/**
 * Ícones dos simuladores (SVG próprio, herda a cor do texto).
 * casos = prancheta com comprimido (caso fixo, pronto); livre = receita com caneta (venda real).
 */
function iconeSimulador($tipo, $tam = 30) {
    $d = ($tipo == 'casos')
        ? '<rect x="5" y="3.5" width="14" height="17.5" rx="2"/><path d="M9 3.5V2.5h6v1"/><g transform="rotate(-40 12 13)"><rect x="7" y="10.5" width="10" height="5" rx="2.5"/><path d="M12 10.5v5"/></g>'
        : '<path d="M6 3h8l4 4v5"/><path d="M14 3v4h4"/><path d="M6 3v18h6"/><path d="M9 11h6M9 15h3"/><path d="M14 21l.8-3 4-4a1.5 1.5 0 0 1 2.1 2.1l-4 4z"/>';
    return '<svg width="' . $tam . '" height="' . $tam . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}
