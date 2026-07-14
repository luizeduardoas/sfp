<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

GF::import(array("simulacao", "retorno", "medicamento", "medicamentoSimulacao"));
?>
<div class="caixa outros">
    <!-- barra -->
    <div class="barra">
        <span>Simulação de Pré-Autorização</span>
    </div>
    <!-- corpo -->
    <div class="corpo">
        <div class="dados">
            <div class="container">
                <div class="row areas">
                    <?php
                    $existeNaoAutorizado = false;
                    $existePreAutorizado = false;
                    $simulacao = new Simulacao();
                    $simulacao->setSim_int_codigo($_POST["sim_int_codigo"]);
                    $simulacaoDao = new SimulacaoDao();
                    $simulacao = $simulacaoDao->selectById($simulacao);
                    if (!is_null($simulacao->getSim_dti_criacao())) {
                        $medicamentoSimulacao = new MedicamentoSimulacao();
                        $medicamentoSimulacaoDao = new MedicamentoSimulacaoDao();
                        $arrMedicamentosSimulacao = $medicamentoSimulacaoDao->selectBySimulacao($simulacao);
                        if (count($arrMedicamentosSimulacao)) {
                            foreach ($arrMedicamentosSimulacao as $medicamentoSimulacao) {
                                $medicamento = $medicamentoSimulacao->getMedicamento();
                                $retorno = $medicamentoSimulacao->getRetorno();
                                if (!is_null($medicamento->getMed_var_ean())) {
                                    ?>
                                    <div class="col-lg-6 col-md-12 ladoTexto">
                                        <div class="msg <?php echo ($medicamentoSimulacao->getMs_cha_status() == 'N' ? 'naoAutorizado' : ''); ?>">
                                            <div class="linhaItem"><div class="titulo"><?php echo $medicamentoSimulacao->getMs_cha_status_format(); ?></div></div>
                                            <div class="linhaItem"><div class="nome">Nome comercial:</div> <div class="valor"><?php echo $medicamento->getMed_var_nome(); ?></div></div>
                                            <div class="linhaItem"><div class="nome">Princípio Ativo:</div> <div class="valor"><?php echo $medicamento->getPrincipio()->getPri_var_descricao(); ?></div></div>
                                            <div class="linhaItem"><div class="nome">Apresentação:</div> <div class="valor"><?php echo $medicamento->getMed_var_apresentacao(); ?></div></div>
                                            <div class="linhaItem"><div class="nome">Contém:</div> <div class="valor"><?php echo $medicamento->getMed_int_quantidade_apresentacao(); ?></div></div>
                                            <div class="linhaItem"><div class="nome">Código:</div> <div class="valor"><?php echo $medicamento->getMed_var_ean(); ?></div></div>
                                            <?php
                                            if ($medicamentoSimulacao->getMs_cha_status() == 'N') {
                                                $existeNaoAutorizado = true;
                                                ?>
                                                <div class="linhaItem"><div class="nome">Mensagem:</div> <div class="valor"><?php echo $retorno->getRet_cha_codigo() . ' - ' . $retorno->getRet_var_descricao(); ?></div></div>
                                                <?php if (!seNuloOuVazio($retorno->getRet_var_video())) { ?>
                                                    <div class="linhaItem"><div class="nome">Vídeo explicativo:</div> <div class="valor"><a class="linkVideo" href="<?php echo $retorno->getRet_var_video(); ?>"><i class="uil uil-film"></i> Abrir Vídeo</a></div></div>
                                                    <?php
                                                }
                                            } else {
                                                $existePreAutorizado = true;
                                                ?>
                                                <div class="linhaItem"><div class="nome">Preço:</div> <div class="valor"><?php echo $medicamentoSimulacao->getMs_dec_valor_venda_format(); ?></div></div>
                                                <div class="linhaItem"><div class="nome">Quantidade:</div> <div class="valor"><?php echo formatarGratis($medicamentoSimulacao->getMs_int_quantidade()); ?></div></div>
                                                <div class="linhaItem"><div class="nome">Parte do MS:</div> <div class="valor"><?php echo $medicamentoSimulacao->getMs_dec_valor_maximo_format(); ?></div></div>
                                                <div class="linhaItem"><div class="nome">Valor a Pagar:</div> <div class="valor"><?php echo formatarGratis($medicamentoSimulacao->getMs_dec_valor_cliente_format()); ?></div></div>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?php
                                } else {
                                    ?>
                                    <div class="col-sm-12 mt-4">
                                        <div class="alert alert-danger text-center">
                                            <strong>Atenção!</strong> Não foi possível encontrar o Medicamento informado nessa simulação.
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                        } else {
                            ?>
                            <div class="col-sm-12 mt-4">
                                <div class="alert alert-danger text-center">
                                    <strong>Atenção!</strong> Nenhum medicamento foi informado nessa simulação.
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        ?>
                        <div class="col-xs-12 mt-4">
                            <div class="alert alert-danger text-center">
                                <strong>Atenção!</strong> Desculpa, mas não encontramos essa simulação.
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <!-- botao -->
        <div class="botoes">
            <?php if ($existeNaoAutorizado) { ?>  
                <a href="#" class="vermelho btn btn-warning" onclick="fecharTelaFinal();" ><i class="uil uil-arrow-circle-left"></i> Voltar para Corrigir</a>
            <?php } if ($existePreAutorizado) { ?>                
                <a href="#" class="verde btn btn-primary" onclick="carregarAutorizacao(<?php echo $simulacao->getSim_int_codigo(); ?>);" ><i class="uil uil-check-circle"></i> Confirmar Autorização</a>
            <?php } ?>
            <a href="#" class="azul btn btn-info" onclick="jQuery.gDisplay.loadStart();window.location.reload();" ><i class="uil uil-refresh"></i> Iniciar nova Simulação</a>
        </div>
    </div>
</div>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery(".linkVideo").colorbox({iframe: true, innerWidth: 600, innerHeight: 350});
    });
</script>