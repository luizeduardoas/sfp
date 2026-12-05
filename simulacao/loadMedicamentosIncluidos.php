<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With');

global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../inc/global.php");

$arrMedicamentos = $_SESSION["medicamentos"] ?? array();
?>
<thead>
    <tr>
        <th></th>
        <th>Código Barras</th>
        <th>Item</th>
        <th>Apresentação</th>
        <th>Contém</th>
        <th class="center">Posologia</th>
        <th class="center">QTD</th>
        <th class="right">Preço R$</th>
        <th class="right">MS R$</th>
        <th class="right">Total R$</th>
        <th></th>
    </tr>
</thead>
<tbody>
    <?php
    if (count($arrMedicamentos)) {
        $i = 0;
        foreach ($arrMedicamentos as $arr) {
            $i++;
            echo '<tr>';
            echo '<td>' . $i . '</td>';
            echo '<td>' . $arr["med_var_ean"] . '</td>';
            echo '<td>' . $arr["med_var_nome"] . '</td>';
            echo '<td>' . $arr["med_var_apresentacao"] . '</td>';
            echo '<td>' . $arr["med_int_quantidade_apresentacao"] . '</td>';
            echo '<td class="center">' . $arr["mc_var_posologia"] . '</td>';
            echo '<td class="center">' . $arr["mc_int_quantidade"] . '</td>';            
            echo '<td class="right">' . GF::formatarMoney($arr["mc_dec_preco"]) . '</td>';
            echo '<td class="right">' . GF::formatarMoney($arr["ms"]) . '</td>';
            echo '<td class="right">' . GF::formatarMoney($arr["total"]) . '</td>';
            echo '<td><button type="button" class="btn btn-secondary bloco mini vermelho botaoExcluirMedicamento" onclick="excluirMedicamento(' . $i . ');" data-toggle="tooltip" data-placement="top" title="Excluir"><i class="uil uil-times-circle"></i></button></td>';
            //echo '<td><a href="#" class="botaoExcluirMedicamento" onclick="excluirMedicamento(' . $i . ');"><i class="uil uil-times-circle"></i></a></td>';
            echo '</tr>';
        }
    } else {
        ?>
        <tr>
            <td colspan="11" class="nenhumDado">Nenhum medicamento adicionado</td>
        </tr>
        <?php
    }
    ?>
</tbody>