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
        <span>Simulação de Autorização</span>
    </div>
    <!-- corpo -->
    <div class="corpo">
        <div class="dados">
            <div class="container">
                <?php
                $simulacao = new Simulacao();
                $simulacao->setSim_int_codigo($_POST["sim_int_codigo"]);
                $simulacaoDao = new SimulacaoDao();
                $simulacao = $simulacaoDao->selectById($simulacao);
                if (!is_null($simulacao->getSim_dti_criacao())) {
                    $medicamentoSimulacao = new MedicamentoSimulacao();
                    $medicamentoSimulacaoDao = new MedicamentoSimulacaoDao();
                    $statusAutorizacao = true;
                    $msgAutorizacao = "";
                    if ($_POST["autorizar"] == 'S') {
                        $return = $medicamentoSimulacaoDao->autorizarBySimulacao($simulacao);
                        $statusAutorizacao = $return["status"];
                        $msgAutorizacao = $return["msg"];
                    }
                    if ($statusAutorizacao) {
                        $arrMedicamentosSimulacao = $medicamentoSimulacaoDao->selectAutorizadosBySimulacao($simulacao);
                        if (count($arrMedicamentosSimulacao)) {
                            $totalVenda = 0;
                            $totalMS = 0;
                            $totalCliente = 0;
                            $totalHiperDiab = 0;
                            $pos = 0;
                            $aut = 0;
                            $sal = 0;

                            $linhaTitulos = '';
                            $linhaTitulos .= '<div class="titulos">';
                            $linhaTitulos .= '<div class="linha">';
                            $linhaTitulos .= '    <div class="coluna t-8">CÓD. BARRAS</div>';
                            $linhaTitulos .= '    <div class="coluna t-20">MEDICAMENTO</div>';
                            $linhaTitulos .= '    <div class="coluna t-7">DT. COMPRA</div>';
                            $linhaTitulos .= '    <div class="coluna t-4">POSI.</div>';
                            $linhaTitulos .= '    <div class="coluna t-4">AUTO.</div>';
                            $linhaTitulos .= '    <div class="coluna t-4">SALDO</div>';
                            $linhaTitulos .= '    <div class="coluna t-8">V. M.S.</div>';
                            $linhaTitulos .= '    <div class="coluna t-8">V. BEN.</div>';
                            $linhaTitulos .= '    <div class="coluna t-7">PROX. COM.</div>';
                            $linhaTitulos .= '</div>';
                            $linhaTitulos .= '</div>';

                            $linhaDados = '';
                            $linhaDados .= '<div class="dados">';
                            foreach ($arrMedicamentosSimulacao as $medicamentoSimulacao) {
                                /* @var $medicamento Medicamento */
                                $medicamento = $medicamentoSimulacao->getMedicamento();
                                // ms_dec_valor_venda é o preço unitário (por caixa); o total
                                // da venda precisa multiplicar pela quantidade autorizada
                                $totalVenda += ($medicamentoSimulacao->getMs_dec_valor_venda() * $medicamentoSimulacao->getMs_int_quantidade());
                                $totalMS += $medicamentoSimulacao->getMs_dec_valor_maximo();
                                $totalCliente += $medicamentoSimulacao->getMs_dec_valor_cliente();
                                $totalHiperDiab += 0;
                                $pos++;
                                $aut = $medicamentoSimulacao->getMs_int_quantidade();
                                $datProximaCompra = date('d/m/Y', strtotime($simulacao->getSim_dat_venda() . ' + ' . $medicamento->getPrincipio()->getPri_int_tempo_bloqueio() . ' days'));

                                $linhaDados .= '<div class="linha">';
                                $linhaDados .= '    <div class="coluna t-8">' . $medicamento->getMed_var_ean() . '</div>';
                                $linhaDados .= '    <div class="coluna t-20">' . $medicamento->getMed_var_nome() . '</div>';
                                $linhaDados .= '    <div class="coluna t-7">' . $simulacao->getSim_dat_venda_format() . '</div>';
                                $linhaDados .= '    <div class="coluna t-4">' . $pos . '</div>';
                                $linhaDados .= '    <div class="coluna t-4">' . $aut . '</div>';
                                $linhaDados .= '    <div class="coluna t-4">' . $sal . '</div>';
                                $linhaDados .= '    <div class="coluna t-8">' . $medicamentoSimulacao->getMs_dec_valor_maximo_format() . '</div>';
                                $linhaDados .= '    <div class="coluna t-8">' . $medicamentoSimulacao->getMs_dec_valor_cliente_format() . '</div>';
                                $linhaDados .= '    <div class="coluna t-7">' . $datProximaCompra . '</div>';
                                $linhaDados .= '</div>';
                            }
                            $linhaDados .= '</div>';
                            $cabecalho = '';
                            $cabecalho .= '<div class="cabecalho">';
                            $cabecalho .= '    <div class="linha">';
                            $cabecalho .= '        <div class="centro">RAZÃO SOCIAL</div>';
                            $cabecalho .= '    </div>';
                            $cabecalho .= '    <div class="linha">';
                            $cabecalho .= '        <div class="esquerda">C.N.P.J</div>';
                            $cabecalho .= '        <div class="direita">: 99.999.999/9999-99</div>';
                            $cabecalho .= '    </div>';
                            $cabecalho .= '    <div class="linha">';
                            $cabecalho .= '        <div class="esquerda">Autorização M.S.</div>';
                            $cabecalho .= '        <div class="direita">: 999.999.999.999.999</div>';
                            $cabecalho .= '    </div>';
                            $cabecalho .= '    <div class="linha">';
                            $cabecalho .= '        <div class="esquerda">Valor Total Venda</div>';
                            $cabecalho .= '        <div class="direita">: ' . GF::formatarMoney($totalVenda) . '</div>';
                            $cabecalho .= '    </div>';
                            $cabecalho .= '    <div class="linha">';
                            $cabecalho .= '        <div class="esquerda">Valor Total M.S.</div>';
                            $cabecalho .= '        <div class="direita">: ' . GF::formatarMoney($totalMS) . '</div>';
                            $cabecalho .= '    </div>';
                            $cabecalho .= '    <div class="linha">';
                            $cabecalho .= '        <div class="esquerda">Valor Total Benef.</div>';
                            $cabecalho .= '        <div class="direita">: ' . GF::formatarMoney($totalCliente) . '</div>';
                            $cabecalho .= '    </div>';
                            $cabecalho .= '    <div class="linha">';
                            $cabecalho .= '        <div class="esquerda">Valor hipertensão/diabetes</div>';
                            $cabecalho .= '        <div class="direita">: ' . GF::formatarMoney($totalHiperDiab) . '</div>';
                            $cabecalho .= '    </div>';
                            $cabecalho .= '</div>';

                            echo '<div id="divPapel" class="row papel">';
                            echo $cabecalho;
                            echo $linhaTitulos;
                            echo $linhaDados;
                            echo '</div>';
                        } else {
                            ?>
                            <div class="row areas">
                                <div class="col-sm-12 mt-4">
                                    <div class="alert alert-danger text-center">
                                        <strong>Atenção!</strong> <?php echo $msgAutorizacao; ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        ?>
                        <div class="row areas">
                            <div class="col-sm-12 mt-4">
                                <div class="alert alert-danger text-center">
                                    <strong>Atenção!</strong> Nenhum medicamento foi autorizado nessa simulação.
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="row areas">
                        <div class="col-xs-12 mt-4">
                            <div class="alert alert-danger text-center">
                                <strong>Atenção!</strong> Desculpa, mas não encontramos essa simulação.
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        <!-- botao -->
        <div class="botoes">
            <!--<a href="#" class="verde btn btn-primary" id="btn_imprimir" onclick="imprimir();" ><i class="uil uil-print"></i> Imprimir</a>-->
            <a href="#" class="azul btn btn-info" onclick="jQuery.gDisplay.loadStart();window.location.reload();" ><i class="uil uil-refresh"></i> Iniciar nova Simulação</a>
        </div>

        <div id="previewImg"></div>
    </div>
</div>
<script type="text/javascript">
    jQuery(document).ready(function () {
        var element = $("#divPapel");
        var getCanvas;


        jQuery("#btn_imprimir").on('click', function () {
            html2canvas(element, {
                onrendered: function (canvas) {
                    jQuery("#previewImg").append(canvas);
                    getCanvas = canvas;
                }
            });
        });
    });
</script>