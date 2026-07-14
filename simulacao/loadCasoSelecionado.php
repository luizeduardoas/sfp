<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

GF::import(array("caso", "medicamentoCaso"));

$caso = new Caso();
$caso->setCas_int_codigo($_POST["cas_int_codigo"]);
$casoDao = new CasoDao();
$caso = $casoDao->selectById($caso);
if ($caso->getCas_cha_status() == 'A') {
    $medicamentoCasoDao = new MedicamentoCasoDao();
    $arrMedicamentos = $medicamentoCasoDao->selectByCaso($caso);
    if (count($arrMedicamentos) > 0) {
        $arrCrm = explode('-', $caso->getMedico()->getMed_var_crm());
        ?>
        <div class="conjunto">
            <div class="row partes">
                <!-- apresentacao -->
                <div class="col-xl-3 col-lg-3 col-md-4">
                    <div class="areaDescricaoCaso">
                        <div class="titulo">CASO <?php echo formataCodigoCaso($caso->getCas_int_codigo()); ?>:</div>
                        <div class="descricao"><?php echo $caso->getCas_var_titulo(); ?></div>
                    </div>
                </div>

                <!-- paciente -->
                <div class="col-xl-2 col-lg-2 col-md-4">
                    <div class="itemCor roxo">
                        <div class="item">Nome: <?php echo $caso->getPaciente()->getPac_var_nome(); ?></div>
                        <div class="item">Sexo: <?php echo $caso->getPaciente()->getPac_cha_sexo_format(); ?></div>
                        <div class="item">Idade: <?php echo $caso->getPaciente()->getPac_int_idade(); ?></div>
                        <div class="item cor">CPF: <?php echo $caso->getPaciente()->getPac_var_cpf(); ?><button type="button" class="btnCopiar copiar" data-clipboard-text="<?php echo $caso->getPaciente()->getPac_var_cpf(); ?>" data-toggle="tooltip" data-placement="top" title="Copiar CPF"><i class="uil uil-copy"></i></button></div>
                        <div class="linhaCor"></div>
                    </div>
                </div>

                <!-- medico e data -->
                <div class="col-xl-2 col-lg-2 col-md-4">
                    <div class="itemCor laranja margemRodape">
                        <div class="item">Nome: <?php echo $caso->getMedico()->getMed_var_nome(); ?></div>
                        <div class="item cor">CRM: <?php echo $arrCrm[0]; ?> - <?php echo $arrCrm[1]; ?><button type="button" class="btnCopiar copiar" data-clipboard-text="<?php echo $arrCrm[0]; ?>" data-toggle="tooltip" data-placement="top" title="Copiar CRM"><i class="uil uil-copy"></i></button></div>
                        <div class="linhaCor"></div>
                    </div>

                    <div class="itemCor verde">
                        <div class="item cor">Data de prescrição: <?php echo $caso->getCas_dat_prescricao_format(); ?><button type="button" class="btnCopiar copiar" data-clipboard-text="<?php echo $caso->getCas_dat_prescricao_format(); ?>" data-toggle="tooltip" data-placement="top" title="Copiar data"><i class="uil uil-copy"></i></button></div>
                        <div class="linhaCor"></div>
                    </div>
                </div>

                <?php
                foreach ($arrMedicamentos as $medicamentoCaso) {
                    $principio = $medicamentoCaso->getMedicamento()->getPrincipio();
                    ?>
                    <!-- medicamento -->
                    <div class="col-xl-5 col-lg-5 col-md-12">
                        <div class="itemCor azul">
                            <div class="item cor">EAN: <?php echo $medicamentoCaso->getMedicamento()->getMed_var_ean(); ?><button type="button" class="btnCopiar copiar" data-clipboard-text="<?php echo $medicamentoCaso->getMedicamento()->getMed_var_ean(); ?>" data-toggle="tooltip" data-placement="top" title="Copiar EAN"><i class="uil uil-copy"></i></button></div>
                            <div class="item">Medicamento: <?php echo $medicamentoCaso->getMedicamento()->getMed_var_nome() . ' (' . $medicamentoCaso->getMedicamento()->getMed_var_apresentacao() . ')'; ?></div>
                            <div class="item">Princípio Ativo: <?php echo $principio->getPri_var_descricao(); ?></div>
                            <div class="item">Quantidade: <?php echo $medicamentoCaso->getMc_int_quantidade(); ?></div>
                            <div class="item">Posologia: <?php echo $medicamentoCaso->getMc_var_posologia(); ?></div>
                            <div class="item">Preço: <?php echo $medicamentoCaso->getMc_dec_preco_format(); ?></div>
                            <div class="linhaCor"></div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    } else {
        ?>
        <div class="alert alert-danger text-center">
            <strong>Atenção!</strong> Medicamentos não configurados para o caso.
        </div>
        <?php
    }
} else {
    ?>
    <div class="alert alert-danger text-center">
        <strong>Atenção!</strong> Nenhum caso foi selecionado.
    </div>
    <?php
}
?>