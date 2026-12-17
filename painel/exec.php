<?php

/**
 * Ações (AJAX) das telas do painel: simulador por casos e simulação livre.
 * Responde sempre JSON.
 */
// Garante resposta JSON mesmo com aviso/erro do PHP: descarta saída solta e devolve a mensagem do erro fatal
ob_start();
register_shutdown_function(function () {
    $e = error_get_last();
    if ($e && in_array($e["type"], array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR))) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array("status" => false, "msg" => "Erro no servidor: " . $e["message"] . " (" . basename($e["file"]) . ":" . $e["line"] . ")"), JSON_UNESCAPED_UNICODE);
    }
});
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

if (!GSecurity::verificarPermissaoAjax("PAINEL")) {
    exit;
}
require_once(ROOT_SYS_CLASS . "motorSimulacao.php");
require_once(ROOT_SYS_CLASS . "crmValidatorService.php");
GF::import(array("caso", "estado", "medicamento", "medicamentoCaso", "paciente", "medico", "simulacao"));

header('Content-Type: application/json; charset=utf-8');

function resp($status, $msg = '', $extra = array()) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(array("status" => $status, "msg" => $msg), $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

/** converte "12,50" ou "12.50" em float */
function precoParaFloat($valor) {
    $valor = trim((string) $valor);
    if (strpos($valor, ',') !== false) {
        $valor = str_replace('.', '', $valor);
        $valor = str_replace(',', '.', $valor);
    }
    return (float) $valor;
}

/** "dd/mm/aaaa" -> "aaaa-mm-dd" ou null */
function dataParaIso($data) {
    $p = explode('/', trim((string) $data));
    if (count($p) != 3 || !checkdate((int) $p[1], (int) $p[0], (int) $p[2])) {
        return null;
    }
    return sprintf('%04d-%02d-%02d', $p[2], $p[1], $p[0]);
}

function idadeEm($nascimentoIso, $refIso) {
    return (int) date_diff(date_create($nascimentoIso), date_create($refIso))->y;
}

function itensSessao() {
    return $_SESSION["painel_itens"] ?? array();
}

function resumoItens() {
    $itens = itensSessao();
    $lista = array();
    $total = 0;
    foreach ($itens as $i => $it) {
        $lista[] = array("pos" => $i + 1, "ean" => $it["med_var_ean"], "nome" => $it["med_var_nome"], "apresentacao" => $it["med_var_apresentacao"],
            "qtd" => (int) $it["mc_int_quantidade"], "preco" => number_format($it["mc_dec_preco"], 2, ',', '.'), "total" => number_format($it["total"], 2, ',', '.'));
        $total += $it["total"];
    }
    return array("itens" => $lista, "total" => number_format($total, 2, ',', '.'), "qtd_itens" => count($lista));
}

$empresa = carregarEmpresaSessao();
$usuario = getUsuarioSessao();
if (is_null($usuario)) {
    resp(false, "Sessão expirada. Entre novamente.");
}
$acao = $_POST["acao"] ?? '';

switch ($acao) {

    case "pesquisarMedicamentos":
        $nome = trim($_POST["nome"] ?? '');
        $pa = trim($_POST["pa"] ?? '');
        if (mb_strlen($nome, 'UTF-8') < 3 && mb_strlen($pa, 'UTF-8') < 3) {
            resp(false, "Informe ao menos 3 letras do nome ou do princípio ativo.");
        }
        $lista = (new MedicamentoDao())->selectByFiltros('', $pa, $nome);
        $itens = array();
        foreach (array_slice($lista, 0, 50) as $m) {
            $itens[] = array("ean" => $m->getMed_var_ean(), "nome" => $m->getMed_var_nome(),
                "principio" => $m->getPrincipio()->getPri_var_descricao(), "apresentacao" => $m->getMed_var_apresentacao());
        }
        resp(true, '', array("itens" => $itens, "mais" => count($lista) > 50));

    case "detalhePaciente":
        $cpf = trim($_POST["cpf"] ?? '');
        if (!validaCPF($cpf)) {
            resp(true, '', array("encontrado" => false));
        }
        $paciente = new Paciente();
        $paciente->setPac_var_cpf(formatarCpf(preg_replace('/\D/', '', $cpf)));
        $paciente = (new PacienteDao())->selectByCpf($paciente);
        if (is_null($paciente->getPac_int_codigo())) {
            resp(true, '', array("encontrado" => false));
        }
        resp(true, '', array("encontrado" => true, "paciente" => array("nome" => $paciente->getPac_var_nome(),
                "sexo" => $paciente->getPac_cha_sexo() == 'M' ? 'Masculino' : 'Feminino', "idade" => (int) $paciente->getPac_int_idade())));

    case "detalheMedico":
        $crm = trim($_POST["crm"] ?? '');
        $crmUf = trim($_POST["crm_uf"] ?? '');
        // valida pela base local (a consulta ao vivo no CFM está desligada; ver CrmValidatorService::CONSULTAR_CFM)
        $v = (new CrmValidatorService())->validar($crm, $crmUf);
        if (!$v["encontrado"]) {
            resp(true, '', array("encontrado" => false, "origem" => $v["origem"], "mensagem" => $v["mensagem"] ?? ''));
        }
        resp(true, '', array("encontrado" => true, "origem" => $v["origem"], "medico" => array("nome" => $v["nome"], "crm" => $v["crm"], "status" => $v["status"])));

    case "limpar":
        unset($_SESSION["painel_itens"]);
        resp(true);

    case "buscarEan":
        $ean = trim($_POST["ean"] ?? '');
        if ($ean == '') {
            resp(false, "Informe o código de barras.");
        }
        $medicamento = new Medicamento();
        $medicamento->setMed_var_ean($ean);
        $medicamento = (new MedicamentoDao())->selectByEan($medicamento);
        if (is_null($medicamento->getMed_int_codigo())) {
            resp(false, "Nenhum medicamento encontrado com esse código de barras.");
        }
        resp(true, '', array("med" => array(
                "codigo" => $medicamento->getMed_int_codigo(),
                "nome" => $medicamento->getMed_var_nome(),
                "principio" => $medicamento->getPrincipio()->getPri_var_descricao(),
                "apresentacao" => $medicamento->getMed_var_apresentacao(),
                "contem" => $medicamento->getMed_int_quantidade_apresentacao())));

    case "addItem":
        $medicamento = new Medicamento();
        $medicamento->setMed_var_ean(trim($_POST["ean"] ?? ''));
        $medicamento = (new MedicamentoDao())->selectByEan($medicamento);
        if (is_null($medicamento->getMed_int_codigo())) {
            resp(false, "Medicamento não encontrado. Informe um código de barras válido.");
        }
        $qtd = (int) ($_POST["qtd"] ?? 0);
        $preco = precoParaFloat($_POST["preco"] ?? '0');
        $pos = (int) ($_POST["pos"] ?? 0);
        if ($qtd <= 0) {
            resp(false, "A quantidade de caixas deve ser informada.");
        }
        if ($preco <= 0) {
            resp(false, "O preço do medicamento deve ser informado.");
        }
        $itens = itensSessao();
        $itens[] = array(
            "med_int_codigo" => $medicamento->getMed_int_codigo(),
            "med_var_ean" => $medicamento->getMed_var_ean(),
            "med_var_nome" => $medicamento->getMed_var_nome(),
            "med_var_apresentacao" => $medicamento->getMed_var_apresentacao(),
            "med_int_quantidade_apresentacao" => $medicamento->getMed_int_quantidade_apresentacao(),
            "mc_int_quantidade" => $qtd,
            "mc_var_posologia" => $pos,
            "mc_dec_preco" => $preco,
            "ms" => $preco,
            "total" => $qtd * $preco
        );
        $_SESSION["painel_itens"] = $itens;
        resp(true, "Medicamento adicionado.", resumoItens());

    case "delItem":
        $itens = itensSessao();
        $pos = (int) ($_POST["pos"] ?? 0) - 1;
        if (!isset($itens[$pos])) {
            resp(false, "Medicamento não encontrado para remover.");
        }
        unset($itens[$pos]);
        $_SESSION["painel_itens"] = array_values($itens);
        resp(true, "Medicamento removido.", resumoItens());

    case "listItens":
        resp(true, '', resumoItens());

    case "consultarCpf":
        if (is_null($empresa)) {
            resp(false, "A simulação livre exige uma empresa no contexto escolhido.");
        }
        $cpf = trim($_POST["cpf"] ?? '');
        if (!validaCPF($cpf)) {
            resp(false, "CPF inválido.");
        }
        $paciente = new Paciente();
        $paciente->setPac_var_cpf(formatarCpf(preg_replace('/\D/', '', $cpf)));
        $paciente = (new PacienteDao())->selectByCpfEmpresa($paciente, $empresa->getEmp_int_codigo());
        if (is_null($paciente)) {
            resp(true, '', array("encontrado" => false));
        }
        $idade = empty($paciente->getPac_dat_nascimento()) ? (int) $paciente->getPac_int_idade() : idadeEm($paciente->getPac_dat_nascimento(), date('Y-m-d'));
        resp(true, '', array("encontrado" => true, "paciente" => array(
                "codigo" => $paciente->getPac_int_codigo(), "nome" => $paciente->getPac_var_nome(),
                "sexo" => $paciente->getPac_cha_sexo() == 'M' ? 'Masculino' : 'Feminino',
                "nascimento" => $paciente->getPac_dat_nascimento_format(), "idade" => $idade)));

    case "salvarPaciente":
        if (is_null($empresa)) {
            resp(false, "A simulação livre exige uma empresa no contexto escolhido.");
        }
        $cpf = trim($_POST["cpf"] ?? '');
        $nome = trim($_POST["nome"] ?? '');
        $sexo = $_POST["sexo"] ?? '';
        $nasc = dataParaIso($_POST["nasc"] ?? '');
        if (!validaCPF($cpf)) {
            resp(false, "CPF inválido.");
        }
        if (mb_strlen($nome, 'UTF-8') < 3) {
            resp(false, "Informe o nome completo do paciente.");
        }
        if (!in_array($sexo, array('M', 'F'))) {
            resp(false, "Informe o sexo do paciente.");
        }
        if (is_null($nasc) || $nasc > date('Y-m-d') || $nasc < '1900-01-01') {
            resp(false, "A data de nascimento está inválida.");
        }
        $paciente = new Paciente();
        $paciente->setPac_var_nome($nome);
        $paciente->setPac_var_cpf(formatarCpf(preg_replace('/\D/', '', $cpf)));
        $paciente->setPac_cha_sexo($sexo);
        $paciente->setPac_int_idade(idadeEm($nasc, date('Y-m-d')));
        $paciente->setPac_dat_nascimento($nasc);
        $paciente->setEmp_int_codigo($empresa->getEmp_int_codigo());
        $r = (new PacienteDao())->insertReal($paciente);
        resp($r["status"], $r["msg"]);

    case "solicitar":
        $tipo = ($_POST["tipo"] ?? '') == 'R' ? 'R' : 'C';
        $itensSessao = itensSessao();
        if (empty($itensSessao)) {
            resp(false, "Nenhum medicamento foi incluído para solicitar a pré-autorização.");
        }
        $iso = dataParaIso($_POST["dp"] ?? '');
        if (is_null($iso)) {
            resp(false, "A data de prescrição está inválida.");
        }
        $hoje = date('Y-m-d');
        if ($iso > $hoje) {
            resp(false, "A data de prescrição não pode ser futura.");
        }
        $estado = new Estado();
        $estado->setEst_cha_sigla($_POST["uf"] ?? '');
        $estado = (new EstadoDao())->selectById($estado);
        if ($estado->getEst_cha_status() != 'A') {
            resp(false, "Estado não foi localizado para solicitar a pré-autorização.");
        }
        $crm = trim($_POST["crm"] ?? '');
        $crmUf = $_POST["crm_uf"] ?? '';
        if ($crm == '' || $crmUf == '') {
            resp(false, "Informe o CRM e a UF do CRM.");
        }
        $medico = new Medico();
        $medico->setMed_var_crm($crm);
        $medico->setMed_cha_uf($crmUf);
        $medico = (new MedicoDao())->selectByCrm($medico);

        $cas_int_codigo = null;
        if ($tipo == 'C') {
            $caso = new Caso();
            $caso->setCas_int_codigo((int) ($_POST["cas_int_codigo"] ?? 0));
            $caso = (new CasoDao())->selectById($caso);
            if ($caso->getCas_cha_status() != 'A') {
                resp(false, "Caso não foi localizado para solicitar a pré-autorização.");
            }
            $cas_int_codigo = $caso->getCas_int_codigo();
            $cpfPac = trim($_POST["cpf"] ?? '');
            $paciente = new Paciente();
            $paciente->setPac_var_cpf($cpfPac);
            $paciente = (new PacienteDao())->selectByCpf($paciente);
            $pacMotor = null; // o motor busca pelo CPF
            $cpfMotor = $cpfPac;
        } else {
            if (is_null($empresa)) {
                resp(false, "A simulação livre exige uma empresa no contexto escolhido.");
            }
            $cpf = trim($_POST["cpf"] ?? '');
            if (!validaCPF($cpf)) {
                resp(false, "CPF do paciente inválido.");
            }
            $paciente = new Paciente();
            $paciente->setPac_var_cpf(formatarCpf(preg_replace('/\D/', '', $cpf)));
            $paciente = (new PacienteDao())->selectByCpfEmpresa($paciente, $empresa->getEmp_int_codigo());
            if (is_null($paciente)) {
                resp(false, "Paciente não cadastrado. Consulte o CPF e cadastre o paciente antes de simular.");
            }
            if (!empty($paciente->getPac_dat_nascimento())) {
                $paciente->setPac_int_idade(idadeEm($paciente->getPac_dat_nascimento(), $hoje));
            }
            $pacMotor = $paciente;
            $cpfMotor = $paciente->getPac_var_cpf();
        }
        $pac_int_codigo = $paciente->getPac_int_codigo();
        $med_int_codigo = $medico->getMed_int_codigo();
        $usu_int_codigo = $usuario->getUsu_int_codigo();
        $emp_int_codigo = is_null($empresa) ? null : $empresa->getEmp_int_codigo();

        $mysql = new GDbMysql();
        $mysql->autoCommit(false);
        try {
            $param = array("siiisssii", $tipo, $cas_int_codigo, $usu_int_codigo, $emp_int_codigo, $estado->getEst_cha_sigla(), $hoje, $iso, $med_int_codigo, $pac_int_codigo);
            $mysql->execute("INSERT INTO simulacao ( sim_cha_tipo, cas_int_codigo, usu_int_codigo, emp_int_codigo, est_cha_sigla, sim_dti_criacao, sim_dat_venda, sim_dat_prescricao, med_int_codigo, pac_int_codigo ) VALUES (?,?,?,?,?,NOW(),?,?,?,?);", $param, false);
            $sim_int_codigo = $mysql->insertId();

            $avaliados = MotorSimulacao::avaliar($estado, $iso, $cpfMotor, $crm, $crmUf, $itensSessao, $pacMotor, ($tipo == 'C'));
            foreach ($avaliados as $item) {
                $v = $item["validacao"];
                $param = array("iiiisssssssss", $item["medicamento"]->getMed_int_codigo(), $sim_int_codigo, $item["arr"]["mc_int_quantidade"], $item["arr"]["mc_var_posologia"], $item["total_referencia"], $item["arr"]["mc_dec_preco"], $item["principio"]->getPri_dec_taxa(), $item["ms_dec_valor_maximo"], $v["ms_cha_status"], $item["ms_dec_valor_ms"], $item["ms_dec_valor_cliente"], $v["ms_var_autorizacao"], $v["ret_cha_codigo"]);
                $mysql->execute("INSERT INTO medicamento_simulacao ( med_int_codigo, sim_int_codigo, ms_int_quantidade, ms_int_posologia, ms_dec_valor_referencia, ms_dec_valor_venda, ms_dec_taxa, ms_dec_valor_maximo, ms_cha_status, ms_dec_valor_ms, ms_dec_valor_cliente, ms_var_autorizacao, ret_cha_codigo) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?);", $param, false);
            }
            $mysql->commit();
            // guarda os dados enviados para a opção "Corrigir simulação" do resultado
            $snap = $_SESSION["painel_corrigir"] ?? array();
            $snap[$sim_int_codigo] = array("dp" => date('d/m/Y', strtotime($iso)), "uf" => $estado->getEst_cha_sigla(), "cpf" => trim($_POST["cpf"] ?? ''), "crm" => $crm, "crm_uf" => $crmUf, "itens" => $itensSessao);
            $_SESSION["painel_corrigir"] = array_slice($snap, -20, 20, true);
            unset($_SESSION["painel_itens"]);
            resp(true, "Pré-autorização solicitada.", array("sim_int_codigo" => $sim_int_codigo));
        } catch (GDbException $e) {
            $mysql->rollback();
            resp(false, $e->getError());
        }

    default:
        resp(false, "Ação inválida.");
}
