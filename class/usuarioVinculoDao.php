<?php

/**
 * Vínculos do usuário: perfil + empresa (tabela usuario_vinculo).
 * Escrita sempre pelas procedures sp_usuario_vinculo_ins / upd / del.
 * Cada vínculo é um array: usv_int_codigo, pef_int_codigo, pef_var_descricao, pef_cha_escopo,
 * emp_int_codigo (null quando global), emp_var_nome, usv_cha_status.
 */
class UsuarioVinculoDao {

    private $sql;

    function __construct() {
        $this->sql = "SELECT v.usv_int_codigo, v.pef_int_codigo, pef.pef_var_descricao, pef.pef_cha_escopo, v.emp_int_codigo, emp.emp_var_nome, v.usv_cha_status "
                . "FROM usuario_vinculo v "
                . "INNER JOIN perfil pef ON (pef.pef_int_codigo = v.pef_int_codigo) "
                . "LEFT JOIN empresa emp ON (emp.emp_int_codigo = v.emp_int_codigo) ";
    }

    /**
     * @param int $usu_int_codigo
     * @return array lista de vínculos do usuário
     */
    public function selectByUsuario($usu_int_codigo) {
        $array = array();
        $param = array("i", (int) $usu_int_codigo);
        try {
            $mysql = new GDbMysql();
            $mysql->execute($this->sql . " WHERE v.usu_int_codigo = ? ORDER BY pef.pef_var_descricao, emp.emp_var_nome ", $param);
            while ($mysql->fetch()) {
                $array[] = array(
                    "usv_int_codigo" => (int) $mysql->res["usv_int_codigo"],
                    "pef_int_codigo" => (int) $mysql->res["pef_int_codigo"],
                    "pef_var_descricao" => $mysql->res["pef_var_descricao"],
                    "pef_cha_escopo" => $mysql->res["pef_cha_escopo"],
                    "emp_int_codigo" => is_null($mysql->res["emp_int_codigo"]) ? null : (int) $mysql->res["emp_int_codigo"],
                    "emp_var_nome" => $mysql->res["emp_var_nome"],
                    "usv_cha_status" => $mysql->res["usv_cha_status"]
                );
            }
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $array;
    }

    /**
     * Quantidade de vínculos do usuário com empresa
     * @param int $usu_int_codigo
     * @return int
     */
    public function countComEmpresa($usu_int_codigo) {
        $qtd = 0;
        $param = array("i", (int) $usu_int_codigo);
        try {
            $mysql = new GDbMysql();
            $mysql->execute("SELECT COUNT(*) FROM usuario_vinculo WHERE usu_int_codigo = ? AND emp_int_codigo IS NOT NULL", $param);
            if ($mysql->fetch())
                $qtd = (int) $mysql->res[0];
            $mysql->close();
        } catch (GDbException $e) {
            echo $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $qtd;
    }

    /**
     * Valida a lista de vínculos enviada pelo formulário.
     * Regras: perfil existente e ativo; perfil de empresa exige empresa ativa; perfil global não leva empresa;
     * sem repetição de perfil + empresa; o perfil principal do usuário precisa estar entre os vínculos
     * (se for global e faltar, é incluído automaticamente).
     *
     * @param array $lista vínculos enviados
     * @param int $pef_principal perfil principal do usuário
     * @return array status, msg, lista (normalizada)
     */
    public function validar($lista, $pef_principal) {
        $retorno = array("status" => false, "msg" => "", "lista" => array());
        $perfis = array();
        $empresas = array();
        try {
            $mysqlPef = new GDbMysql();
            $mysqlPef->execute("SELECT pef_int_codigo, pef_cha_escopo, pef_cha_status FROM perfil");
            while ($mysqlPef->fetch()) {
                $perfis[(int) $mysqlPef->res["pef_int_codigo"]] = array("escopo" => $mysqlPef->res["pef_cha_escopo"], "status" => $mysqlPef->res["pef_cha_status"]);
            }
            $mysqlPef->close();
            $mysqlEmp = new GDbMysql();
            $mysqlEmp->execute("SELECT emp_int_codigo, emp_cha_status FROM empresa");
            while ($mysqlEmp->fetch()) {
                $empresas[(int) $mysqlEmp->res["emp_int_codigo"]] = $mysqlEmp->res["emp_cha_status"];
            }
            $mysqlEmp->close();
        } catch (GDbException $e) {
            $retorno["msg"] = $e->getError();
            return $retorno;
        }

        $chaves = array();
        $normalizada = array();
        foreach ($lista as $v) {
            $pef = (int) ($v["pef_int_codigo"] ?? 0);
            $emp = (int) ($v["emp_int_codigo"] ?? 0);
            $usv = (int) ($v["usv_int_codigo"] ?? 0);
            $status = (($v["usv_cha_status"] ?? 'A') == 'I') ? 'I' : 'A';
            if (!isset($perfis[$pef])) {
                $retorno["msg"] = "Há um vínculo sem perfil válido.";
                return $retorno;
            }
            if ($perfis[$pef]["escopo"] == 'E') {
                if ($emp <= 0 || !isset($empresas[$emp])) {
                    $retorno["msg"] = "Informe a empresa de todos os vínculos de perfil por empresa (Operador e Responsável).";
                    return $retorno;
                }
            } else {
                $emp = 0;
            }
            // vínculo novo precisa de perfil e empresa ativos (um vínculo já existente pode continuar mesmo que o perfil ou a empresa tenham sido inativados)
            if ($usv <= 0) {
                if ($perfis[$pef]["status"] != 'A') {
                    $retorno["msg"] = "Não é possível incluir vínculo com perfil inativo.";
                    return $retorno;
                }
                if ($emp > 0 && $empresas[$emp] != 'A') {
                    $retorno["msg"] = "Não é possível incluir vínculo com empresa inativa.";
                    return $retorno;
                }
            }
            $chave = $pef . '|' . $emp;
            if (isset($chaves[$chave])) {
                $retorno["msg"] = "Há vínculos repetidos (mesmo perfil e mesma empresa).";
                return $retorno;
            }
            $chaves[$chave] = true;
            $normalizada[] = array("usv_int_codigo" => $usv, "pef_int_codigo" => $pef, "emp_int_codigo" => ($emp > 0 ? $emp : null), "usv_cha_status" => $status);
        }

        // o perfil principal precisa estar entre os vínculos
        $pef_principal = (int) $pef_principal;
        $temPrincipal = false;
        foreach ($normalizada as $v) {
            if ($v["pef_int_codigo"] == $pef_principal) {
                $temPrincipal = true;
                break;
            }
        }
        if (!$temPrincipal) {
            if (isset($perfis[$pef_principal]) && $perfis[$pef_principal]["escopo"] == 'G') {
                $normalizada[] = array("usv_int_codigo" => 0, "pef_int_codigo" => $pef_principal, "emp_int_codigo" => null, "usv_cha_status" => 'A');
            } else {
                $retorno["msg"] = "O perfil principal é por empresa: inclua ao menos um vínculo com esse perfil e a empresa.";
                return $retorno;
            }
        }
        $retorno["status"] = true;
        $retorno["lista"] = $normalizada;
        return $retorno;
    }

    /**
     * Deixa os vínculos do usuário no banco iguais à lista informada (já validada):
     * remove os que saíram, muda o status dos que mudaram e inclui os novos (nessa ordem).
     *
     * @param int $usu_int_codigo
     * @param array $lista saída de validar()
     * @return array status, msg
     */
    public function sincronizar($usu_int_codigo, $lista) {
        $atuais = $this->selectByUsuario($usu_int_codigo);
        $porId = array();
        foreach ($atuais as $a) {
            $porId[$a["usv_int_codigo"]] = $a;
        }
        $enviados = array();
        foreach ($lista as $v) {
            if ($v["usv_int_codigo"] > 0) {
                $enviados[$v["usv_int_codigo"]] = $v;
            }
        }
        // 1) remover
        foreach ($porId as $id => $a) {
            if (!isset($enviados[$id])) {
                $r = $this->executar("CALL sp_usuario_vinculo_del(?);", array("i", $id));
                if (!$r["status"])
                    return $r;
            }
        }
        // 2) mudar status
        foreach ($enviados as $id => $v) {
            if (isset($porId[$id]) && $porId[$id]["usv_cha_status"] != $v["usv_cha_status"]) {
                $r = $this->executar("CALL sp_usuario_vinculo_upd(?,?);", array("is", $id, $v["usv_cha_status"]));
                if (!$r["status"])
                    return $r;
            }
        }
        // 3) incluir
        foreach ($lista as $v) {
            if ($v["usv_int_codigo"] <= 0) {
                $r = $this->executar("CALL sp_usuario_vinculo_ins(?,?,?,?);", array("iiis", (int) $usu_int_codigo, $v["pef_int_codigo"], $v["emp_int_codigo"], $v["usv_cha_status"]));
                if (!$r["status"])
                    return $r;
            }
        }
        return array("status" => true, "msg" => "Vínculos atualizados com sucesso.");
    }

    /**
     * Remove os vínculos globais (sem empresa) do usuário. Usado antes de excluir o usuário,
     * que só é permitido quando não há vínculo com empresa.
     * @param int $usu_int_codigo
     * @return array status, msg
     */
    public function excluirGlobais($usu_int_codigo) {
        foreach ($this->selectByUsuario($usu_int_codigo) as $a) {
            if (is_null($a["emp_int_codigo"])) {
                $r = $this->executar("CALL sp_usuario_vinculo_del(?);", array("i", $a["usv_int_codigo"]));
                if (!$r["status"])
                    return $r;
            }
        }
        return array("status" => true, "msg" => "");
    }

    /**
     * Inclui um vínculo avulso (sem mexer nos demais).
     * @return array status, msg
     */
    public function incluir($usu_int_codigo, $pef_int_codigo, $emp_int_codigo, $status = 'A') {
        return $this->executar("CALL sp_usuario_vinculo_ins(?,?,?,?);", array("iiis", (int) $usu_int_codigo, (int) $pef_int_codigo, $emp_int_codigo, $status));
    }

    /**
     * Altera o status (A/I) de um vínculo.
     * @return array status, msg
     */
    public function alterarStatus($usv_int_codigo, $status) {
        return $this->executar("CALL sp_usuario_vinculo_upd(?,?);", array("is", (int) $usv_int_codigo, $status == 'I' ? 'I' : 'A'));
    }

    private function executar($call, $param) {
        $return = array();
        try {
            $mysql = new GDbMysql();
            $mysql->execute($call, $param);
            $mysql->fetch();
            $return["status"] = ($mysql->res[0]) ? true : false;
            $return["msg"] = $mysql->res[1];
            if ($return["status"]) {
                salvarEvento('S', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            } else {
                salvarEvento('A', $return["msg"], json_encode($param, JSON_UNESCAPED_UNICODE));
            }
            $mysql->close();
        } catch (GDbException $e) {
            $return["status"] = false;
            $return["msg"] = $e->getError();
            salvarEvento('E', $e->getError(), json_encode($param, JSON_UNESCAPED_UNICODE));
        }
        return $return;
    }

}
