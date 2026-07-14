<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

GF::import(array("medicamento"));

$ean = isset($_POST["ean"]) ? $_POST["ean"] : '';
$pa = isset($_POST["pa"]) ? $_POST["pa"] : '';
$nome = isset($_POST["nome"]) ? $_POST["nome"] : '';

$medicamentoDao = new MedicamentoDao();
$arrMedicamentos = $medicamentoDao->selectByFiltros($ean, $pa, $nome);
if (count($arrMedicamentos) > 0) {
    ?>
    <!-- tabela -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <td class="center">Cód. barras</td>
                    <td>Princípio ativo</td>
                    <td>Nome comercial</td>
                    <td>Apresentação</td>
                    <td class="center">Contém</td>
                    <td class="center"></td>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($arrMedicamentos as $medicamento) {
                    echo '<tr>';
                    echo '<td class="center">' . $medicamento->getMed_var_ean() . '</td>';
                    echo '<td>' . $medicamento->getPrincipio()->getPri_var_descricao() . '</td>';
                    echo '<td>' . $medicamento->getMed_var_nome() . '</td>';
                    echo '<td>' . $medicamento->getMed_var_apresentacao() . '</td>';
                    echo '<td class="center">' . $medicamento->getMed_int_quantidade_apresentacao() . '</td>';
                    echo '<td class="center"><a href="#" class="botaoSelecionarMedicamento" onclick="selecionarMedicamento(' . $medicamento->getMed_int_codigo() . ');"><i class="uil uil-check-circle"></i></a></td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
    <?php
} else {
    ?>
    <div class="col-xl-12">
        <div class="alert alert-danger text-center">
            <strong>Atenção!</strong> Nenhum medicamento encontrado com o filtro informado.
        </div>
    </div>
    <?php
}
?>