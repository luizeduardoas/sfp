<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
require_once("functions.php");

ini_set("display_errors", 1);
ini_set("display_startup_erros", 1);
error_reporting(E_ALL);
set_time_limit(3000);
ini_set('memory_limit', '256M');

GSecurity::verificarPermissao("IMPORTACOES");

GF::import(array("paciente", "usuario", "perfil"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);

$header = new GHeader("Importações", true);
$header->addMenu("IMPORTACOES", "Importações", "Importações");
$header->show(false, $breadcrumb);

$form = new GForm();

echo gerarCabecalho(array(
    'tipo' => 'box',
    'titulo' => 'Importando',
    'id' => 'visualizacao',
    'col' => 10,
    'fa' => 'upload'
));
echo $form->open("form");
echo '<fieldset>';
echo '<dl class="dl-horizontal">';
$count = 0;
if ($_FILES["arquivo"]["size"]) {
    $fp = fopen(ROOT_SYS . "importacoes/importacoes/logs/" . $_POST["tipo"] . "_" . date("Y-m-d") . ".txt", "a");
    if ($fp !== false) {
        try {
            $escreve = fwrite($fp, "\n\n");
            $escreve = fwrite($fp, date("d/m/Y H:i:s") . " ------ INÍCIO IMPORTAÇÃO -----\n");

            salvarEvento('S', 'Iniciando importação de dados do tipo: ' . buscarTipo($_POST["tipo"]), '');

            ob_start();

            $arquivo = uniqid() . "." . pathinfo("importadas/" . basename($_FILES["arquivo"]["name"]), PATHINFO_EXTENSION);

            if (!move_uploaded_file($_FILES["arquivo"]["tmp_name"], "importadas/" . $arquivo)) {
                echo carregarMensagem('E', 'Não foi possível fazer upload do Arquivo', 12, false);
            } else {

                $csv = file("importadas/" . $arquivo);

                salvarEvento('S', 'Arquivo importado para o servidor: ' . $arquivo, '');
                $linha = 0;
                foreach ($csv as $val) {
                    $val = trim(preg_replace('/\s/', ' ', $val));
                    $val = GF::converter($val);
                    $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - Linha[' . $linha . ']: ' . $val . "\n");
                    if ($linha >= 0) {
                        echo '<dt class="text-primary">Linha[' . $linha . ']</dt><dd class="text-primary">' . $val . '</dd>';
                    }
                    if ($linha > 0) {
                        $arr = explode(";", $val);
                        switch ($_POST["tipo"]) {
                            case "P":
                                // <editor-fold defaultstate="collapsed" desc="Paciente">
                                try {
                                    $cpf = formatarCpf($arr[0]);
                                    $nome = $arr[1];
                                    $sexo = $arr[2];
                                    $idade = $arr[3];

                                    if ((!seNuloOuVazio($cpf)) && (!seNuloOuVazio($nome)) && (!seNuloOuVazio($sexo)) && (!seNuloOuVazio($idade))) {
                                        $mysql = new GDbMysql();
                                        $mysql->autoCommit(false);

                                        $mysql->execute("SELECT pac_int_codigo FROM paciente WHERE pac_var_cpf = ?", array("s", $cpf));
                                        if (!$mysql->fetch()) {
                                            $param = array("sssi", $cpf, $nome, $sexo, $idade);
                                            $query = "INSERT INTO paciente ";
                                            $query .= "(pac_var_cpf, pac_var_nome, pac_cha_sexo, pac_int_idade, pac_cha_status) ";
                                            $query .= "VALUES (?,?,?,?,'A');";
                                            $mysql->execute($query, $param, false);
                                            $pac_int_codigo = $mysql->insertId();
                                            $count++;
                                            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - SUCESSO - Paciente importado com sucesso' . "\n");
                                            echo '<dt class="text-success">Inserindo</dt><dd class="text-success">Paciente importado com sucesso</dd>';
                                        } else {
                                            $pac_int_codigo = $mysql->res["pac_int_codigo"];
                                            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ATENÇÃO - Paciente já existe' . "\n");
                                            echo '<dt class="text-warning">Já Existe</dt><dd class="text-warning">Paciente já existe</dd>';
                                        }
                                        $mysql->commit();
                                        $mysql->close();
                                    } else {
                                        $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ERRO - ' . $cpf . ' / ' . $nome . ' / ' . $sexo . ' / ' . $idade . ' - Os campos CPF, Nome, Sexo e Idade são obrigatórios' . "\n");
                                        echo '<dt class="text-danger">Validação</dt><dd class="text-danger">' . $cpf . ' / ' . $nome . ' / ' . $sexo . ' / ' . $idade . ' - Os campos CPF, Nome, Sexo e Idade são obrigatórios</dd>';
                                    }
                                } catch (GDbException $e) {
                                    $mysql->rollback();
                                    $return["status"] = false;
                                    $return["msg"] = $e->getError();
                                    $return["exception"] = $e->getMessage();
                                    salvarEvento('E', $e->getError(), json_encode($_POST, JSON_UNESCAPED_UNICODE));
                                }
                                // </editor-fold>
                                break;

                            case "M":
                                // <editor-fold defaultstate="collapsed" desc="Médico">
                                try {
                                    $crmNum = ltrim(preg_replace('/\D/', '', (string) $arr[0]), '0');
                                    $crmUf = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string) $arr[1]), 0, 2));
                                    $crm = $crmNum . '-' . $crmUf;
                                    $nome = $arr[2];

                                    if ((!seNuloOuVazio($crm)) && (!seNuloOuVazio($nome))) {
                                        $mysql = new GDbMysql();
                                        $mysql->autoCommit(false);

                                        $mysql->execute("SELECT med_int_codigo FROM medico WHERE med_var_crm = ? AND med_cha_uf = ?", array("ss", $crmNum, $crmUf));
                                        if (!$mysql->fetch()) {
                                            $param = array("sss", $crmNum, $crmUf, $nome);
                                            $query = "INSERT INTO medico ";
                                            $query .= "(med_var_crm, med_cha_uf, med_var_nome, med_cha_status) ";
                                            $query .= "VALUES (?,?,?,'A');";
                                            $mysql->execute($query, $param, false);
                                            $med_int_codigo = $mysql->insertId();
                                            $count++;
                                            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - SUCESSO - Médico importado com sucesso' . "\n");
                                            echo '<dt class="text-success">Inserindo</dt><dd class="text-success">Médico importado com sucesso</dd>';
                                        } else {
                                            $med_int_codigo = $mysql->res["med_int_codigo"];
                                            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ATENÇÃO - Médico já existe' . "\n");
                                            echo '<dt class="text-warning">Já Existe</dt><dd class="text-warning">Médico já existe</dd>';
                                        }
                                        $mysql->commit();
                                        $mysql->close();
                                    } else {
                                        $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ERRO - ' . $crm . ' / ' . $nome . ' - Os campos CRM e Nome são obrigatórios' . "\n");
                                        echo '<dt class="text-danger">Validação</dt><dd class="text-danger">' . $crm . ' / ' . $nome . ' - Os campos CRM e Nome são obrigatórios</dd>';
                                    }
                                } catch (GDbException $e) {
                                    $mysql->rollback();
                                    $return["status"] = false;
                                    $return["msg"] = $e->getError();
                                    $return["exception"] = $e->getMessage();
                                    salvarEvento('E', $e->getError(), json_encode($_POST, JSON_UNESCAPED_UNICODE));
                                }
                                // </editor-fold>
                                break;

                            case "A":
                                // <editor-fold defaultstate="collapsed" desc="Princípios Ativos">
                                try {
                                    $identificador = $arr[0];
                                    $descricao = $arr[1];

                                    if ((!seNuloOuVazio($identificador)) && (!seNuloOuVazio($descricao))) {
                                        $mysql = new GDbMysql();
                                        $mysql->autoCommit(false);

                                        $mysql->execute("SELECT pri_int_codigo FROM principio WHERE pri_var_identificador = ?", array("s", $identificador));
                                        if (!$mysql->fetch()) {
                                            $param = array("ss", $identificador, $descricao);
                                            $query = "INSERT INTO principio ";
                                            $query .= "(pri_var_identificador, pri_var_descricao) ";
                                            $query .= "VALUES (?,?);";
                                            $mysql->execute($query, $param, false);
                                            $pri_int_codigo = $mysql->insertId();
                                            $count++;
                                            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - SUCESSO - Princípio Ativo importado com sucesso' . "\n");
                                            echo '<dt class="text-success">Inserindo</dt><dd class="text-success">Princípio Ativo importado com sucesso</dd>';
                                        } else {
                                            $pri_int_codigo = $mysql->res["pri_int_codigo"];
                                            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ATENÇÃO - Princípio Ativo já existe' . "\n");
                                            echo '<dt class="text-warning">Já Existe</dt><dd class="text-warning">Princípio Ativo já existe</dd>';
                                        }
                                        $mysql->commit();
                                        $mysql->close();
                                    } else {
                                        $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ERRO - ' . $identificador . ' / ' . $descricao . ' - Os campos Identificador e Descrição são obrigatórios' . "\n");
                                        echo '<dt class="text-danger">Validação</dt><dd class="text-danger">' . $identificador . ' / ' . $descricao . ' - Os campos Identificador e Descrição são obrigatórios</dd>';
                                    }
                                } catch (GDbException $e) {
                                    $mysql->rollback();
                                    $return["status"] = false;
                                    $return["msg"] = $e->getError();
                                    $return["exception"] = $e->getMessage();
                                    salvarEvento('E', $e->getError(), json_encode($_POST, JSON_UNESCAPED_UNICODE));
                                }
                                // </editor-fold>
                                break;

                            case "R":
                                // <editor-fold defaultstate="collapsed" desc="Retornos">
                                try {
                                    $codigo = $arr[0];
                                    $descricao = $arr[1];

                                    if ((!seNuloOuVazio($codigo)) && (!seNuloOuVazio($descricao))) {
                                        $mysql = new GDbMysql();
                                        $mysql->autoCommit(false);

                                        $mysql->execute("SELECT ret_cha_codigo FROM retorno WHERE ret_cha_codigo = ?", array("s", $codigo));
                                        if (!$mysql->fetch()) {
                                            $param = array("ss", $codigo, $descricao);
                                            $query = "INSERT INTO retorno ";
                                            $query .= "(ret_cha_codigo, ret_var_descricao) ";
                                            $query .= "VALUES (?,?);";
                                            $mysql->execute($query, $param, false);
                                            $count++;
                                            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - SUCESSO - Retorno importado com sucesso' . "\n");
                                            echo '<dt class="text-success">Inserindo</dt><dd class="text-success">Retorno importado com sucesso</dd>';
                                        } else {
                                            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ATENÇÃO - Retorno já existe' . "\n");
                                            echo '<dt class="text-warning">Já Existe</dt><dd class="text-warning">Retorno já existe</dd>';
                                        }
                                        $mysql->commit();
                                        $mysql->close();
                                    } else {
                                        $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ERRO - ' . $codigo . ' / ' . $descricao . ' - Os campos Código e Descrição são obrigatórios' . "\n");
                                        echo '<dt class="text-danger">Validação</dt><dd class="text-danger">' . $codigo . ' / ' . $descricao . ' - Os campos Código e Descrição são obrigatórios</dd>';
                                    }
                                } catch (GDbException $e) {
                                    $mysql->rollback();
                                    $return["status"] = false;
                                    $return["msg"] = $e->getError();
                                    $return["exception"] = $e->getMessage();
                                    salvarEvento('E', $e->getError(), json_encode($_POST, JSON_UNESCAPED_UNICODE));
                                }
                                // </editor-fold>
                                break;

                            case "E":
                                // <editor-fold defaultstate="collapsed" desc="Medicamentos">
                                try {
                                    $pri_int_codigo = buscarCodigoPrincipio($arr[0]);
                                    $int_int_codigo = $arr[1];
                                    $ean = $arr[2];
                                    $nome = $arr[3];
                                    $apresentacao = $arr[4];
                                    $sexo = $arr[5];
                                    $idade_minima = $arr[6];
                                    $idade_maxima = $arr[7];
                                    $validade = $arr[8];
                                    $qtd_minima = $arr[9];
                                    $qtd_maxima = $arr[10];
                                    $vr = GF::trocarPonto($arr[11], 'V');
                                    $bloqueio = $arr[12];
                                    $qtd_apresentacao = $arr[13];

                                    if ((!seNuloOuVazio($pri_int_codigo)) && (!seNuloOuVazio($int_int_codigo)) && (!seNuloOuVazio($ean)) && (!seNuloOuVazio($nome)) && (!seNuloOuVazio($apresentacao)) && (!seNuloOuVazio($sexo)) && (!seNuloOuVazio($idade_minima)) && (!seNuloOuVazio($idade_maxima)) && (!seNuloOuVazio($validade)) && (!seNuloOuVazio($qtd_minima)) && (!seNuloOuVazio($qtd_maxima)) && (!seNuloOuVazio($vr)) && (!seNuloOuVazio($bloqueio)) && (!seNuloOuVazio($qtd_apresentacao))) {
                                        $mysql = new GDbMysql();
                                        $mysql->autoCommit(false);

                                        $mysql->execute("SELECT med_int_codigo FROM medicamento WHERE med_var_ean = ?", array("s", $ean));
                                        if (!$mysql->fetch()) {
                                            try {
                                                $param = array("iissssiiiiisii", $pri_int_codigo, $int_int_codigo, $ean, $nome, $apresentacao, $sexo, $idade_minima, $idade_maxima, $validade, $qtd_minima, $qtd_maxima, $vr, $bloqueio, $qtd_apresentacao);
                                                $query = "INSERT INTO medicamento ";
                                                $query .= "(pri_int_codigo, int_int_codigo, med_var_ean, med_var_nome, med_var_apresentacao, med_cha_sexo, med_int_idade_minima, med_int_idade_maxima, med_int_validade, med_int_quantidade_minima, med_int_quantidade_maxima, med_dec_valor_referencia, med_int_tempo_bloqueio, med_int_quantidade_apresentacao) ";
                                                $query .= "VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?);";
                                                $mysql->execute($query, $param, false);
//                                                $med_int_codigo = $mysql->insertId();
//
//                                                $param = array("iss", $med_int_codigo, $vr, $vr);
//                                                $query = "INSERT INTO preco (med_int_codigo, est_cha_sigla, pre_dec_valor_referencia, pre_dec_taxa, pre_dec_valor_maximo) ";
//                                                $query .= "SELECT ?, est_cha_sigla, ?, 100, ? ";
//                                                $query .= "FROM estado;";
//                                                $mysql->execute($query, $param, false);

                                                $count++;
                                                $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - SUCESSO - Medicamento importado com sucesso' . "\n");
                                                echo '<dt class="text-success">Inserindo</dt><dd class="text-success">Medicamento importado com sucesso</dd>';
                                            } catch (GDbException $e) {
                                                $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ERRO - ' . $e->getError() . "\n");
                                                echo '<dt class="text-danger">ERRO</dt><dd class="text-warning">' . $e->getError() . '</dd>';
                                            }
                                        } else {
                                            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ATENÇÃO - Medicamento já existe' . "\n");
                                            echo '<dt class="text-warning">Já Existe</dt><dd class="text-warning">Medicamento já existe</dd>';
                                        }
                                        $mysql->commit();
                                        $mysql->close();
                                    } else {
                                        $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ERRO - Todos os campos são obrigatórios' . "\n");
                                        echo '<dt class="text-danger">Validação</dt><dd class="text-danger">Todos os campos são obrigatórios</dd>';
                                    }
                                } catch (GDbException $e) {
                                    $mysql->rollback();
                                    $return["status"] = false;
                                    $return["msg"] = $e->getError();
                                    $return["exception"] = $e->getMessage();
                                    salvarEvento('E', $e->getError(), json_encode($_POST, JSON_UNESCAPED_UNICODE));
                                }
                                // </editor-fold>
                                break;
                        }
                    }
                    echo '<hr/>';
                    echo '<script>window.scrollTo(0,document.body.scrollHeight);</script>';
                    $linha++;
                    flush();
                    if (ob_get_level() > 0)
                        ob_flush();
                }
            }
            switch ($_POST["tipo"]) {
                case "P":
                    echo carregarMensagem('S', 'Importação realizada com sucesso.<br/>Pacientes inseridos: ' . $count . '.', 12, false);
                    $escreve = fwrite($fp, date("d/m/Y H:i:s") . 'Importação realizada com sucesso.<br/>Pacientes inseridos: ' . $count . '.' . "\n");
                    break;
                case "M":
                    echo carregarMensagem('S', 'Importação realizada com sucesso.<br/>Médicos inseridos: ' . $count . '.', 12, false);
                    $escreve = fwrite($fp, date("d/m/Y H:i:s") . 'Importação realizada com sucesso.<br/>Médicos inseridos: ' . $count . '.' . "\n");
                    break;
                case "A":
                    echo carregarMensagem('S', 'Importação realizada com sucesso.<br/>Princípios Ativos inseridos: ' . $count . '.', 12, false);
                    $escreve = fwrite($fp, date("d/m/Y H:i:s") . 'Importação realizada com sucesso.<br/>Princípios Ativos inseridos: ' . $count . '.' . "\n");
                    break;
                case "R":
                    echo carregarMensagem('S', 'Importação realizada com sucesso.<br/>Retornos inseridos: ' . $count . '.', 12, false);
                    $escreve = fwrite($fp, date("d/m/Y H:i:s") . 'Importação realizada com sucesso.<br/>Retornos inseridos: ' . $count . '.' . "\n");
                    break;
                case "E":
                    echo carregarMensagem('S', 'Importação realizada com sucesso.<br/>Medicamentos inseridos: ' . $count . '.', 12, false);
                    $escreve = fwrite($fp, date("d/m/Y H:i:s") . 'Importação realizada com sucesso.<br/>Medicamentos inseridos: ' . $count . '.' . "\n");
                    break;
                default:
                    echo carregarMensagem('A', 'Tipo de importação inválido!', 12, false);
                    $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ERRO - Tipo de importação inválido!' . "\n");
                    break;
            }
        } catch (GDbException $e) {
            echo carregarMensagem('E', 'Não foi possível realizar sua importação: ' . $e->getError(), 12, false);
            $escreve = fwrite($fp, date("d/m/Y H:i:s") . ' - ERRO - Não foi possível realizar sua importação: ' . $e->getError() . "\n");
        }

        salvarEvento('S', 'Finalizando importação de dados do tipo: ' . buscarTipo($_POST["tipo"]), '');

        $escreve = fwrite($fp, date("d/m/Y H:i:s") . " ------ TÉRMINO IMPORTAÇÃO -----\n");
        fclose($fp);
    } else {
        echo carregarMensagem('E', 'Não foi possível realizar sua importação porque não tem permissão para gerar o log', 12, false);
    }
} else {
    echo carregarMensagem('E', 'Não foi possível realizar sua importação porque o arquivo é muito grande. Limite: ' . ini_get("upload_max_filesize"), 12, false);
}
echo '</dl>';
echo '</fieldset>';
echo carregarBotoes(array("btn_voltar" => "Voltar"));
echo $form->close();
echo gerarRodape(array('tipo' => 'box', 'col' => 10));

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script>
    jQuery(document).ready(function () {
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
</script>