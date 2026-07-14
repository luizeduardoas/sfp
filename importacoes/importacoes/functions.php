<?php

function buscarTipo($tipo) {
    switch ($tipo) {
        case 'P':
            $retorno = 'Paciente';
            break;
        case 'M':
            $retorno = 'Médico';
            break;
        case 'A':
            $retorno = 'Princípio Ativo';
            break;
        case 'R':
            $retorno = 'Retorno';
            break;
        case 'E':
            $retorno = 'Medicamento';
            break;
        default :
            $retorno = null;
            break;
    }
    return $retorno;
}

function buscarCodigoPrincipio($pri_var_identificador) {
    $retorno = null;
    try {
        $mysql = new GDbMysql();
        $mysql->execute("SELECT pri_int_codigo FROM principio WHERE UPPER(pri_var_identificador) = UPPER(?)", array("s", $pri_var_identificador));
        if ($mysql->fetch()) {
            $retorno = $mysql->res["pri_int_codigo"];
        }
    } catch (GDbException $e) {
        $retorno = null;
    }

    return $retorno;
}

function buscarCodigoUsuario($usu_var_identificador) {
    $retorno = null;
    try {
        $mysql = new GDbMysql();
        $mysql->execute("SELECT usu_int_codigo FROM usuario WHERE UPPER(usu_var_identificador) = UPPER(?)", array("s", $usu_var_identificador));
        if ($mysql->fetch()) {
            $retorno = $mysql->res["usu_int_codigo"];
        }
    } catch (GDbException $e) {
        $retorno = null;
    }

    return $retorno;
}

function formatarNascimento($nascimento) {
    $retorno = null;
    if (strpos($nascimento, "-") === false) {
        $data = explode("/", $nascimento);
        if (count($data) > 1) {
            if (checkdate($data[1], $data[0], $data[2])) {
                $retorno = $data[2] . "-" . $data[1] . "-" . $data[0];
            }
        }
    } else {
        $data = explode("-", $nascimento);
        if (count($data) > 1) {
            if (checkdate($data[1], $data[0], $data[2])) {
                $retorno = $data[2] . "-" . $data[1] . "-" . $data[0];
            }
        }
    }
    return $retorno;
}

?>