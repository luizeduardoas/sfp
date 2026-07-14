<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

GF::import(array("medicamento"));

$medicamento = new Medicamento();
$medicamento->setMed_int_codigo($_POST["med_int_codigo"]);
$medicamentoDao = new MedicamentoDao();
$medicamento = $medicamentoDao->selectById($medicamento);
if (!is_null($medicamento->getMed_var_ean())) {
    $med_var_ean = $medicamento->getMed_var_ean();
    $med_var_nome = $medicamento->getMed_var_nome();
    $pri_var_descricao = $medicamento->getPrincipio()->getPri_var_descricao();
    $med_var_apresentacao = $medicamento->getMed_var_apresentacao();
    $med_int_quantidade_apresentacao = $medicamento->getMed_int_quantidade_apresentacao();
} else {
    $med_var_ean = '';
    $med_var_nome = '';
    $pri_var_descricao = '';
    $med_var_apresentacao = '';
    $med_int_quantidade_apresentacao = '';
}
?>
<div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
    <div class="form-group">
        <label for="med_var_ean" class="form-label">Código Barras</label>
        <input type="text" class="form-control" name="med_var_ean" id="med_var_ean" placeholder="Digite e tecle Tab" value="<?php echo $med_var_ean; ?>">
    </div>
</div>                                                            
<div class="col-xl-5 col-lg-4 col-md-8 col-sm-6">
    <div class="form-group">
        <label for="med_var_nome" class="form-label">Medicamento</label>
        <input type="text" class="form-control" name="med_var_nome" id="med_var_nome" placeholder="Preenchido automaticamente" readonly value="<?php echo $med_var_nome; ?>">
    </div>
</div>                                                            
<div class="col-xl-5 col-lg-5 col-md-12">
    <div class="form-group">
        <label for="pri_var_descricao" class="form-label">Princípio ativo</label>
        <input type="text" class="form-control" name="pri_var_descricao" id="pri_var_descricao" placeholder="Preenchido automaticamente" readonly value="<?php echo $pri_var_descricao; ?>">
    </div>
</div> 

<div class="col-xl-5 col-lg-5 col-md-12">
    <div class="form-group">
        <label for="med_var_apresentacao" class="form-label">Apresentação</label>
        <input type="text" class="form-control" name="med_var_apresentacao" id="med_var_apresentacao" placeholder="Preenchido automaticamente" readonly value="<?php echo $med_var_apresentacao; ?>">
    </div>
</div>
<div class="col-xl-1 col-lg-1 col-md-12">
    <div class="form-group">
        <label for="med_int_quantidade_apresentacao" class="form-label">Contém</label>
        <input type="text" class="form-control" name="med_int_quantidade_apresentacao" id="med_int_quantidade_apresentacao" placeholder="auto" readonly value="<?php echo $med_int_quantidade_apresentacao; ?>">
    </div>
</div>
<div class="col-xl-2 col-lg-2 col-md-3 col-sm-4">
    <div class="form-group">
        <label for="mc_var_posologia" class="form-label">Posologia</label>
        <input type="number" class="form-control" name="mc_var_posologia" id="mc_var_posologia" placeholder="" value="0" min="0">
    </div>
</div>
<div class="col-xl-2 col-lg-2 col-md-3 col-sm-4">
    <div class="form-group">
        <label for="mc_int_quantidade" class="form-label">QTD</label>
        <input type="number" class="form-control" name="mc_int_quantidade" id="mc_int_quantidade" placeholder="" value="0" min="0">
    </div>
</div>
<div class="col-xl-2 col-lg-2 col-md-3 col-sm-4">
    <div class="form-group">
        <label for="mc_dec_preco" class="form-label">Preço</label>
        <input type="number" class="form-control" name="mc_dec_preco" id="mc_dec_preco" placeholder="Ex.: 12.50" value="" min="0">
    </div>
</div>