<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");
GSecurity::verificarAutenticacao();
GSecurity::redirecionarInicio("SIMULACAO");

GF::import(array("estado", "caso"));

$isIframe = isFrame();

$header = new GHeaderJogo('Simulador');
$header->addLib(array("colorbox", "jqprint", "html2canvas"));
$header->addTheme(Theme::addLib(array("printThis")));
$header->show($isIframe);

$empresaSessao = carregarEmpresaSessao();
$ufPadrao = is_null($empresaSessao) ? '' : $empresaSessao->getEst_cha_sigla();
unset($_SESSION["medicamentos"]);

// <editor-fold defaultstate="collapsed" desc="Estados">
$estado = new Estado();
$estadoDao = new EstadoDao();
$arrEstados = $estadoDao->select("WHERE est_cha_status = 'A'");
$htmlUF = '<option value="-1"></option>';
$htmlEstado = '<option value="-1"></option>';
foreach ($arrEstados as $estado) {
    $htmlUF .= '<option value="' . $estado->getEst_cha_sigla() . '">' . $estado->getEst_cha_sigla() . '</option>';
    $selected = ($ufPadrao == $estado->getEst_cha_sigla() ? ' selected ' : '');
    $htmlEstado .= '<option value="' . $estado->getEst_cha_sigla() . '" ' . $selected . '>' . $estado->getEst_var_descricao() . ' (' . $estado->getEst_cha_sigla() . ')</option>';
}
// </editor-fold>
// <editor-fold defaultstate="collapsed" desc="Casos">
$caso = new Caso();
$casoDao = new CasoDao();
$arrCasos = $casoDao->select();
$htmlCaso = '';
foreach ($arrCasos as $caso) {
    $htmlCaso .= '<div class="item" data-item="' . $caso->getCas_int_codigo() . '">';
    $htmlCaso .= '<div class="titulo">Caso: ' . formataCodigoCaso($caso->getCas_int_codigo()) . '</div>';
    $htmlCaso .= '<div class="descricao">' . $caso->getCas_var_titulo() . '</div>';
    $htmlCaso .= '</div>';
}
$htmlCaso .= '<div class="ultimoItem"></div>';
// </editor-fold>

/* -------------------------------------------------------------------------- */
?>
<!-- carregando -->
<div id="carregando"></div>

<!-- popup -->
<div class="popup">
    <div class="caixa">
        <!-- cabecalho -->
        <div class="cabecalho">
            <div class="titulo">Buscar Medicamento</div>
            <div class="iconeFechar"></div>
        </div>

        <!-- corpo -->
        <div class="corpo">
            <!-- buscar -->
            <div class="row campos">
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 area">
                    <label for="txt_buscar_ean">Código de barras</label>
                    <input type="text" class="form-control" placeholder="Ex.: 7891234567890" id="txt_buscar_ean" name="txt_buscar_ean">
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 area">
                    <label for="txt_buscar_pa">Princípio ativo</label>
                    <input type="text" class="form-control" placeholder="Ex.: Losartana" id="txt_buscar_pa" name="txt_buscar_pa">
                </div>
                <div class="col-xl-4 col-lg-4 col-md-8 col-sm-8 area">
                    <label for="txt_buscar_nome">Nome comercial</label>
                    <input type="text" class="form-control" placeholder="Ex.: Amaryl" id="txt_buscar_nome" name="txt_buscar_nome">
                </div>
                <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 area areaBotoes">
                    <button class="btn azul" type="button" id="btn_buscar_medicamento" name="btn_buscar_medicamento" data-toggle="tooltip" data-placement="top" title="Buscar">
                        <i class="uil uil-search"></i>
                    </button>
                    <button class="btn vermelho" type="button" id="btn_limpar_medicamento" name="btn_limpar_medicamento" data-toggle="tooltip" data-placement="top" title="Limpar">
                        <i class="uil uil-trash"></i>
                    </button>
                </div>
            </div>

            <!-- selecionar itens -->
            <div class="row selecionarItens">
                <!--<div class="col-xl-12 areaSuperior">Selecione um dos itens:</div>-->
                <div class="col-xl-12 areaInferior" id="divLoadBuscarMedicamento"></div>
            </div>
        </div>
    </div>
</div>

<!-- barra lateral -->
<div id="barraLateral">
    <!-- topo -->
    <div class="topo">
        <div class="cabecalho">
            <div class="texto">Casos para simulação</div>
            <div class="icone">
                <i class="uil uil-multiply"></i>
            </div>
        </div>
    </div>

    <!-- corpo -->
    <div class="corpo">
        <div class="lista">
            <?php echo $htmlCaso; ?>
        </div>
    </div>

    <!-- rodape -->
    <!--
    <div class="rodape">
         <div class="botao desativado"><i class="uil uil-check-square"></i> confirmar</div>
    </div>
    -->
</div>
<div id="sombraLateral"></div>

<!-- corpo -->
<div id="corpo" style="<?php echo ($isIframe ? 'margin-top: 0' : ''); ?>">               

    <!-- casos -->
    <div id="areaCasos">
        <!-- icones -->
        <div class="areaBotoes">
            <div class="iconeFechar" data-toggle="tooltip" data-placement="top" title="Fechar">
                <i class="uil uil-multiply"></i>
            </div>
        </div>

        <!-- dados -->
        <div class="container-fluid local">
            <div class="row colunas">
                <!-- caso 1 -->
                <div class="col-xl-12 caso atual" id="divCasoAtual"></div>
            </div>
        </div>
    </div>

    <!-- form -->
    <form action="" autocomplete="off" enctype="multipart/form-data" id="form" lang="pt" method="post" name="form">
        <div class="container-fluid">
            <div class="row areas">

                <!-- id do caso selecionado -->
                <label for="cas_int_codigo" style="display:none">Caso</label>
                <input type="hidden" id="cas_int_codigo" name="cas_int_codigo" value="" validate="required">

                <?php if ($isIframe) { ?>
                    <!-- caixa  -->
                    <div class="col-xl-12 areaCaixa">
                        <div class="caixa semCor">
                            <!-- dados -->
                            <div class="areaDados">
                                <div class="row">
                                    <div class="col-xl-12 text-center">
                                        <div id="btnAbrirCasos"><i class="uil uil-book-medical"></i> Casos para Simulação</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <!-- caixa verde: datas -->
                <div class="col-xl-12 areaCaixa">
                    <div class="legenda">Dados de Prescrição e Venda</div>
                    <div class="caixa verde">
                        <!-- cor -->
                        <div class="areaCor"></div>

                        <!-- dados -->
                        <div class="areaDados">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sim_dat_venda" class="form-label">Data da Venda</label>
                                        <div class="input-group" style="max-width: 170px;">
                                            <div class="input-group-prepend disabled">
                                                <span class="input-group-text">
                                                    <i class="uil uil-calender"></i>
                                                </span>
                                            </div>
                                            <input type="text" id="sim_dat_venda" name="sim_dat_venda" class="form-control" placeholder="dd/mm/aaaa" disabled="disabled" readonly value="<?php echo date("d/m/Y"); ?>" validate="required;data">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sim_dat_prescricao" class="form-label">Data de Prescrição</label>
                                        <div class="input-group" style="max-width: 170px;">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i class="uil uil-calender"></i>
                                                </span>
                                            </div>
                                            <input type="text" id="sim_dat_prescricao" name="sim_dat_prescricao" class="form-control" placeholder="dd/mm/aaaa" validate="required;data">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group" style="max-width: 250px;">
                                        <label for="est_cha_sigla" class="form-label">Estado</label>
                                        <select class="form-control" id="est_cha_sigla" name="est_cha_sigla" validate="([~] != -1)|Obrigatório">
                                            <?php echo $htmlEstado; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- caixa roxa: paciente -->
                <div class="col-xl-6 col-lg-6 areaCaixa">
                    <div class="legenda">Paciente</div>
                    <div class="caixa roxo">
                        <!-- cor -->
                        <div class="areaCor"></div>

                        <!-- dados -->
                        <div class="areaDados">
                            <div class="row">
                                <div class="col-xl-6 col-lg-8 col-md-10">
                                    <div class="form-group">
                                        <label for="pac_var_cpf" class="form-label">CPF</label>
                                        <input type="text" class="form-control" name="pac_var_cpf" id="pac_var_cpf" maxlength="15" placeholder="000.000.000-00" validate="required;cpf">
                                    </div>
                                </div>

                                <!--                                <div class="col-xl-3 col-lg-4 col-md-4">
                                                                    <label class="form-label naoExibir">&nbsp;</label>
                                                                    <div class="btn-group bloco" role="group">
                                                                        <button type="button" class="btn verde" data-toggle="tooltip" data-placement="top" title="Consultar" id="btn_buscar_paciente"><i class="uil uil-search"></i></button>
                                                                        <button type="button" class="btn vermelho" data-toggle="tooltip" data-placement="top" title="Limpar campos" id="btn_limpar_paciente"><i class="uil uil-trash"></i></button>
                                                                    </div>
                                                                </div>
                                
                                                                <div class="col-xl-6 col-lg-6 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="pac_var_nome" class="form-label">Nome Paciente</label>
                                                                        <input type="text" class="form-control" name="pac_var_nome" id="pac_var_nome" placeholder="" readonly validate="required">
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-4 col-lg-4 col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="pac_cha_sexo" class="form-label">Sexo</label>
                                                                        <input type="text" class="form-control" name="pac_cha_sexo" id="pac_cha_sexo" placeholder="" readonly validate="required">
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-2 col-lg-2 col-md-2">
                                                                    <div class="form-group">
                                                                        <label for="pac_int_idade" class="form-label">Idade</label>
                                                                        <input type="text" class="form-control" name="pac_int_idade" id="pac_int_idade" placeholder="" readonly validate="required">
                                                                    </div>
                                                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- caixa roxa: medico -->
                <div class="col-xl-6 col-lg-6 areaCaixa">
                    <div class="legenda">Médico</div>
                    <div class="caixa laranja">
                        <!-- cor -->
                        <div class="areaCor"></div>

                        <!-- dados -->
                        <div class="areaDados">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="med_var_crm" class="form-label">CRM</label>
                                        <input type="text" class="form-control" name="med_var_crm" id="med_var_crm" placeholder="Ex.: 123456" maxlength="7" validate="required">
                                    </div>
                                </div>

                                <div class="col-xl-4 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="med_cha_uf" class="form-label">UF</label>
                                        <select class="form-control" id="med_cha_uf" name="med_cha_uf" validate="([~] != -1)|Obrigatório">
                                            <?php echo $htmlUF; ?>
                                        </select>
                                    </div>
                                </div>

                                <!--                                <div class="col-xl-3 col-lg-4 col-md-4">
                                                                    <label class="form-label naoExibir">&nbsp;</label>
                                                                    <div class="btn-group bloco" role="group">
                                                                        <button type="button" class="btn verde" data-toggle="tooltip" data-placement="top" title="Consultar" id="btn_buscar_medico"><i class="uil uil-search"></i></button>
                                                                        <button type="button" class="btn vermelho" data-toggle="tooltip" data-placement="top" title="Limpar campos" id="btn_limpar_medico"><i class="uil uil-trash"></i></button>
                                                                    </div>
                                                                </div>
                                
                                                                <div class="col-xl-12">
                                                                    <div class="form-group">
                                                                        <label for="med_var_nome" class="form-label">Nome Prescritor</label>
                                                                        <input type="text" class="form-control" name="med_var_nome" id="med_var_nome" placeholder="" readonly validate="required">
                                                                    </div>
                                                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- caixa verde: medicamento -->
                <div class="col-xl-12 areaCaixa">
                    <div class="legenda">Medicamento</div>
                    <div class="caixa azul medicamento">
                        <!-- cor -->
                        <div class="areaCor"></div>

                        <!-- dados -->
                        <div class="areaDados">
                            <div class="row">
                                <!-- id do medicamento selecionado -->
                                <input type="hidden" id="med_int_codigo" value="">
                                
                                <!-- botoes -->
                                <div class="col-xl-2 col-lg-3 col-md-4 ladoBotoes">
                                    <label class="form-label naoExibir">&nbsp;</label>
                                    <button id="btnConsultarMedicamento" type="button" class="btn btn-primary bloco verde" data-toggle="tooltip" data-placement="top" title="Consultar">
                                        <i class="uil uil-search"></i>&nbsp;Consultar
                                    </button>
                                    <label class="form-label naoExibir">&nbsp;</label>
                                    <button id="btnAdicionarMedicamento" type="button" class="btn btn-secondary bloco azul" data-toggle="tooltip" data-placement="top" title="Adicionar">
                                        <i class="uil uil-plus-circle"></i>&nbsp;Adicionar
                                    </button>
                                </div>
                                
                                <!-- campos -->
                                <div class="col-xl-10 col-lg-9 col-md-8 ladoCampos">
                                    <div class="row" id="divMedicamentoAtual"></div>
                                </div>
                                
                            </div>
                        </div>
                        <!-- dados -->
                    </div>
                </div>

                <!-- caixa verde: incluidos -->
                <div class="col-xl-12 areaCaixa">
                    <div class="legenda">Medicamentos incluídos</div>
                    <div class="caixa cinza">
                        <!-- cor -->
                        <div class="areaCor"></div>

                        <!-- dados -->
                        <div class="areaDados">
                            <div class="row">
                                <div class="col-xl-12">
                                    <!-- tabela de resultados -->
                                    <div class="table-responsive">
                                        <table class="table" id="tabelaMedicamentos"></table>
                                    </div>
                                    <!-- tabela de resultados -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- caixa  -->
                <div class="col-xl-12 areaCaixa">
                    <div class="caixa semCor caixaBotaoSolicitar">
                        <!-- dados -->
                        <div class="areaDados">
                            <div class="row">
                                <div class="col-xl-12 text-center">
                                    <div id="btnChamarCaixaFinal" class="btn btn-primary verde mb-0"><i class="uil uil-check-circle"></i> Solicitar Pré-autorização</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- tela final -->
<div id="telaFinal"></div>    


<?php
/* -------------------------------------------------------------------------- */
$footer = new GFooterJogo();
$footer->show(false);
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#pac_var_cpf").mask("999.999.999-99");
        jQuery("#med_var_crm").mask("9999999");
        jQuery("#sim_dat_prescricao").mask("99/99/9999");

        jQuery("#btn_buscar_medicamento").click(function () {
            buscarMedicamentos();
        });

        jQuery("#btn_limpar_medicamento").click(function () {
            jQuery("#txt_buscar_ean, #txt_buscar_pa, #txt_buscar_nome").val('');
            jQuery("#divLoadBuscarMedicamento").html('');
            jQuery("#txt_buscar_ean").focus();
        });

        pressEnter("#txt_buscar_ean", 'buscarMedicamentos();');
        pressEnter("#txt_buscar_pa", 'buscarMedicamentos();');
        pressEnter("#txt_buscar_nome", 'buscarMedicamentos();');

        // guarda o valor do EAN ao focar, para só pesquisar se houver alteração
        var _eanOriginal = '';
        jQuery("#divMedicamentoAtual").on("focusin", "#med_var_ean", function () {
            _eanOriginal = jQuery.trim(jQuery(this).val());
        });

        // ao sair do campo Código de Barras, pesquisa o medicamento pelo EAN
        jQuery("#divMedicamentoAtual").on("focusout", "#med_var_ean", function () {
            var ean = jQuery.trim(jQuery(this).val());
            if (ean === '' || ean === _eanOriginal) {
                return;
            }
            jQuery.gAjax.exec("<?php echo URL_SYS . 'simulacao/'; ?>buscarMedicamentoEan.php", {med_var_ean: ean},
                    "jQuery('#med_int_codigo').val(json.med_int_codigo); carregarMedicamentoAtual();",
                    "jQuery('#med_int_codigo').val(''); carregarMedicamentoAtual();",
                    false);
        });

//        jQuery("#btn_buscar_paciente").click(function () {
//            if (jQuery("#pac_var_cpf").val() !== '') {
//                jQuery.ajax({
//                    type: "POST",
//                    url: "<?php //echo URL_SYS . 'inc/load/paciente.php';   ?>",
//                    data: {pac_var_cpf: jQuery("#pac_var_cpf").val()},
//                    dataType: 'json',
//                    beforeSend: function () {
//                        jQuery.gDisplay.loadStart('HTML');
//                    },
//                    error: function () {
//                        jQuery.gDisplay.loadError('HTML', "Erro ao carregar a página...");
//                    },
//                    success: function (json) {
//                        jQuery.gDisplay.loadStop('HTML');
//                        if (json.status) {
//                            jQuery("#pac_var_nome").val(json.pac_var_nome);
//                            jQuery("#pac_cha_sexo").val(json.pac_cha_sexo);
//                            jQuery("#pac_int_idade").val(json.pac_int_idade);
//                        } else {
//                            jQuery.gDisplay.showError(json.msg, '');
//                        }
//                    }
//                });
//            } else {
//                jQuery.gDisplay.showError()('CPF do paciente não informado', 'jQuery("#pac_var_cpf").focus();');
//            }
//        });
//
//        jQuery("#btn_limpar_paciente").click(function () {
//            jQuery("#pac_var_cpf").val('');
//            jQuery("#pac_var_nome").val('');
//            jQuery("#pac_cha_sexo").val('');
//            jQuery("#pac_int_idade").val('');
//        });
//
//        jQuery("#btn_buscar_medico").click(function () {
//            if (jQuery("#med_var_crm").val() !== '') {
//                if (jQuery("#med_cha_uf").val() !== '') {
//                    jQuery.ajax({
//                        type: "POST",
//                        url: "<?php //echo URL_SYS . 'inc/load/medico.php';   ?>",
//                        data: {med_var_crm: jQuery("#med_var_crm").val() + '-' + jQuery("#med_cha_uf").val()},
//                        dataType: 'json',
//                        beforeSend: function () {
//                            jQuery.gDisplay.loadStart('HTML');
//                        },
//                        error: function () {
//                            jQuery.gDisplay.loadError('HTML', "Erro ao carregar a página...");
//                        },
//                        success: function (json) {
//                            jQuery.gDisplay.loadStop('HTML');
//                            if (json.status) {
//                                jQuery("#med_var_nome").val(json.med_var_nome);
//                            } else {
//                                jQuery.gDisplay.showError(json.msg, '');
//                            }
//                        }
//                    });
//                } else {
//                    jQuery.gDisplay.showError('Sigla UF CRM do médico que emitiu a receita não informada', 'jQuery("#med_cha_uf").focus();');
//                }
//            } else {
//                jQuery.gDisplay.showError('CRM do médico que emitiu a receita não informado', 'jQuery("#med_var_crm").focus();');
//            }
//        });
//
//        jQuery("#btn_limpar_medico").click(function () {
//            jQuery("#med_var_crm").val('');
//            jQuery("#med_cha_uf").val('');
//            jQuery("#med_var_nome").val('');
//        });

        jQuery("#btnChamarCaixaFinal").click(function () {
            if (jQuery("#form").gValidate()) {
                var partesData = jQuery("#sim_dat_prescricao").val().split("/");
                var data = new Date(partesData[2], partesData[1] - 1, partesData[0]);
                if (data <= new Date()) {
                    if (jQuery("#tabelaMedicamentos tbody tr td.nenhumDado").length > 0) {
                        jQuery.gDisplay.showError('Favor informar ao menos um medicamento', '');
                    } else {
                        jQuery.gAjax.exec("<?php echo URL_SYS . 'simulacao/'; ?>exec.php", jQuery("#form").serializeArray(), "carregarPreAutorizacao(json.sim_int_codigo);", "", false);
                    }
                } else {
                    jQuery.gDisplay.showError('A data de prescrição não pode ser futura', 'jQuery("#sim_dat_prescricao").focus();');
                }
            }
        });

        jQuery("#btnAdicionarMedicamento").click(function () {
            if (jQuery("#med_int_codigo").val() != '') {
                if (jQuery("#mc_int_quantidade").val() > 0) {
                    if (jQuery("#mc_var_posologia").val() > 0) {
                        if (jQuery("#mc_dec_preco").val() > 0) {
                            jQuery.gAjax.exec("<?php echo URL_SYS . 'simulacao/'; ?>addMedicamento.php", {med_int_codigo: jQuery("#med_int_codigo").val(), mc_int_quantidade: jQuery("#mc_int_quantidade").val(), mc_var_posologia: jQuery("#mc_var_posologia").val(), mc_dec_preco: jQuery("#mc_dec_preco").val()}, "carregarMedicamentosIncluidos();", "", false);
                        } else {
                            jQuery.gDisplay.showError("Favor informar o preço do medicamento.", "jQuery('#mc_dec_preco').focus();");
                        }
                    } else {
                        jQuery.gDisplay.showError("Favor informar a posologia do medicamento.", "jQuery('#mc_var_posologia').focus();");
                    }
                } else {
                    jQuery.gDisplay.showError("Favor informar a quantidade do medicamento.", "jQuery('#mc_int_quantidade').focus();");
                }
            } else {
                jQuery.gDisplay.showError("Primeiro selecione um medicamento.");
            }
        });

        jQuery("#cas_int_codigo").change(function () {
            carregarCasoAtual();
        });

        carregarMedicamentoAtual();
        carregarMedicamentosIncluidos();
<?php
global $__p2, $__p3;
if ($__p2 == 'P') {
    echo 'carregarPreAutorizacao(' . $__p3 . ');';
} elseif ($__p2 == 'A') {
    echo 'carregarAutorizacao(' . $__p3 . ', "N");';
}
?>
    });

    function carregarCasoAtual() {
        jQuery.gAjax.load("<?php echo URL_SYS . 'simulacao/loadCasoSelecionado.php'; ?>", {cas_int_codigo: jQuery("#cas_int_codigo").val()}, "#divCasoAtual");
    }

    function carregarMedicamentoAtual() {
        jQuery.gAjax.load("<?php echo URL_SYS . 'simulacao/loadMedicamentoSelecionado.php'; ?>", {med_int_codigo: jQuery("#med_int_codigo").val()}, "#divMedicamentoAtual");
    }

    function carregarMedicamentosIncluidos() {
        jQuery("#med_int_codigo").val('');
        carregarMedicamentoAtual();
        jQuery.gAjax.load("<?php echo URL_SYS . 'simulacao/loadMedicamentosIncluidos.php'; ?>", false, "#tabelaMedicamentos");
    }

    function carregarPreAutorizacao(sim_int_codigo) {
        jQuery.gAjax.load("<?php echo URL_SYS . 'simulacao/loadRetornoPreAutorizacao.php'; ?>", {sim_int_codigo: sim_int_codigo}, "#telaFinal", undefined, false);
        _popupTelaFinal.abrir();
    }

    function carregarAutorizacao(sim_int_codigo, autorizar = 'S') {
        jQuery.gAjax.load("<?php echo URL_SYS . 'simulacao/loadRetornoAutorizacao.php'; ?>", {sim_int_codigo: sim_int_codigo, autorizar: autorizar}, "#telaFinal", undefined, false);
        if (autorizar === 'N') {
            _popupTelaFinal.abrir();
    }
    }

    function fecharTelaFinal() {
        _popupTelaFinal.fechar();
    }

    function buscarMedicamentos() {
        var ean = jQuery.trim(jQuery("#txt_buscar_ean").val());
        var pa = jQuery.trim(jQuery("#txt_buscar_pa").val());
        var nome = jQuery.trim(jQuery("#txt_buscar_nome").val());
        if (ean.length < 3 && pa.length < 3 && nome.length < 3) {
            jQuery.gDisplay.showError("Informe pelo menos 3 caracteres em um dos filtros.", "jQuery('#txt_buscar_ean').focus();");
            return;
        }
        jQuery("#divLoadBuscarMedicamento").html('');
        jQuery.gAjax.load("<?php echo URL_SYS . 'simulacao/'; ?>loadBuscaMedicamentos.php", {ean: ean, pa: pa, nome: nome}, "#divLoadBuscarMedicamento");
    }

    function selecionarMedicamento(med_int_codigo) {
        _popupMedicamentos.fechar();
        jQuery("#med_int_codigo").val(med_int_codigo);
        carregarMedicamentoAtual();
    }

    function excluirMedicamento(i) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse medicamento?", "__calbackExcluir('" + i + "');");
    }

    function __calbackExcluir(i) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'simulacao/'; ?>delMedicamento.php", {pos: i}, "carregarMedicamentosIncluidos();", "", false);
    }

    function imprimir()
    {
        //jQuery('#divPapel').printThis();
        //jQuery('#divPapel').jqprint();
    }
</script>
