<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");

$sim = painelCarregarSimulacao((int) $_id);
$header = new GHeaderPainel('Comprovante');
$header->show();
function linhaLR($e, $d, $negrito = false) {
    return '<div style="display:flex;justify-content:space-between;gap:8px' . ($negrito ? ';font-weight:600' : '') . '"><span>' . $e . '</span><span>' . $d . '</span></div>';
}
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><?php if ($sim) { ?><a href="<?php echo URL_SYS; ?>painel/resultado/<?php echo (int) $sim["sim_int_codigo"]; ?>/">Resultado</a><span class="sep">›</span><?php } ?><span class="atual">Comprovante</span></div>
<?php if (is_null($sim)) { ?>
    <div class="painel-caixa-aviso">Simulação não encontrada.</div>
<?php } else {
    $nomeEmpresa = $sim["emp_var_nome"] ?? '';
    $cpfMask = preg_replace('/^(\d{3})\.(\d{3})\.(\d{3})-(\d{2})$/', '***.$2.$3-**', (string) $sim["pac_var_cpf"]);
    ?>
    <div class="painel-colunas" style="justify-content:center">
        <div style="flex:0 0 auto">
            <div id="papel" class="papel" style="width:380px;background:#FFFEF7;padding:26px 24px;font-family:'IBM Plex Mono',ui-monospace,Menlo,Consolas,monospace;font-size:13px;line-height:1.5;color:#1B1B1B;box-shadow:0 12px 24px rgba(0,0,0,.18)">
                <div style="text-align:center;font-weight:600;font-size:15px;letter-spacing:.04em">SIMULADOR<br>FARMÁCIA POPULAR</div>
                <div style="text-align:center;margin-top:6px;font-weight:600">COMPROVANTE DE<br>PRÉ-AUTORIZAÇÃO</div>
                <div style="text-align:center;font-size:11px;margin-top:4px">** SIMULAÇÃO — SEM VALOR FISCAL **</div>
                <div style="border-top:2px dashed #1B1B1B;margin:12px 0"></div>
                <?php if ($nomeEmpresa != '') { ?><div>FARMÁCIA: <?php echo ph($nomeEmpresa); ?></div><?php } ?>
                <div>OPERADOR: <?php echo ph($sim["usu_var_nome"]); ?></div>
                <div>DATA/HORA: <?php echo date('d/m/Y H:i', strtotime($sim["sim_dti_criacao"])); ?></div>
                <div>Nº SIMULAÇÃO: <?php echo str_pad((int) $sim["sim_int_codigo"], 6, '0', STR_PAD_LEFT); ?></div>
                <div style="border-top:2px dashed #1B1B1B;margin:12px 0"></div>
                <div>PACIENTE: <?php echo ph($sim["pac_var_nome"]); ?></div>
                <div>CPF: <?php echo ph($cpfMask); ?></div>
                <div>MÉDICO: <?php echo ($sim["med_var_crm"] == '') ? 'CRM não validado (não consta na base)' : 'CRM ' . ph($sim["med_var_crm"] . ($sim["med_cha_uf"] != '' ? '-' . $sim["med_cha_uf"] : '')); ?></div>
                <div>RECEITA: <?php echo date('d/m/Y', strtotime($sim["sim_dat_prescricao"])); ?></div>
                <div style="border-top:2px dashed #1B1B1B;margin:12px 0"></div>
                <div style="font-weight:600;text-align:center">ITENS</div>
                <?php foreach ($sim["itens"] as $it) { $ok = ($it["ms_cha_status"] != 'N'); ?>
                    <div style="margin-top:10px">
                        <div style="font-weight:600"><?php echo ph(mb_strtoupper($it["med_var_nome"], 'UTF-8')); ?></div>
                        <?php
                        if ($ok) {
                            echo linhaLR((int) $it["ms_int_quantidade"] . ' x ' . number_format($it["ms_dec_valor_venda"], 2, ',', '.'), number_format($it["ms_dec_valor_venda"] * $it["ms_int_quantidade"], 2, ',', '.'));
                            echo linhaLR(' MS (' . rtrim(rtrim(number_format((float) $it["ms_dec_taxa"], 2, ',', ''), '0'), ',') . '%)', number_format($it["ms_dec_valor_ms"], 2, ',', '.'));
                            echo linhaLR(' PACIENTE', number_format($it["ms_dec_valor_cliente"], 2, ',', '.'));
                        } else {
                            echo linhaLR((int) $it["ms_int_quantidade"] . ' x ' . number_format($it["ms_dec_valor_venda"], 2, ',', '.'), '--');
                            echo linhaLR(' NAO AUTORIZADO', ph($it["ret_cha_codigo"]));
                        }
                        ?>
                    </div>
                <?php } ?>
                <div style="border-top:2px dashed #1B1B1B;margin:14px 0 10px"></div>
                <?php
                echo linhaLR('TOTAL AUTORIZADO', pmoeda($sim["total_venda"]));
                echo linhaLR('MIN. DA SAÚDE PAGA', pmoeda($sim["total_ms"]), true);
                echo linhaLR('PACIENTE PAGA', pmoeda($sim["total_paciente"]), true);
                ?>
                <div style="border-top:2px dashed #1B1B1B;margin:12px 0"></div>
                <div style="text-align:center;font-size:11px;letter-spacing:.1em"><?php echo str_pad((int) $sim["sim_int_codigo"], 6, '0', STR_PAD_LEFT) . '-' . date('Y-m-d', strtotime($sim["sim_dti_criacao"])); ?></div>
                <div style="text-align:center;font-size:11px;margin-top:10px">Obrigado!</div>
            </div>
        </div>
        <aside style="flex:1 1 320px;max-width:400px;display:flex;flex-direction:column;gap:16px" class="nao-imprimir">
            <div style="background:var(--pn-verde);color:#fff;border-radius:20px;padding:26px 28px">
                <div style="font-weight:600;font-size:15px;margin-bottom:8px"><i class="uil uil-check-circle" style="color:var(--pn-amarelo)"></i> Liberação emitida</div>
                <div style="font-family:'Space Grotesk',sans-serif;font-size:26px;font-weight:700;line-height:1.2"><?php echo $sim["autorizados"] . ' de ' . count($sim["itens"]); ?> itens autorizados</div>
                <div style="font-size:14px;line-height:1.5;color:#E3F3E8;margin-top:8px">O item não autorizado aparece no comprovante com o código de retorno do programa.</div>
            </div>
            <div class="painel-bloco" style="margin:0;display:flex;flex-direction:column;gap:12px">
                <div style="font-weight:600">Largura do papel</div>
                <div style="display:flex;gap:10px">
                    <button type="button" class="painel-btn" id="p80" style="flex:1">80 mm</button>
                    <button type="button" class="painel-btn secundario" id="p58" style="flex:1">58 mm</button>
                </div>
                <button type="button" class="painel-btn" id="btn-imprimir"><i class="uil uil-print"></i> Imprimir comprovante</button>
            </div>
            <div style="display:flex;gap:12px;flex-wrap:wrap">
                <a class="painel-btn secundario" style="flex:1" href="<?php echo URL_SYS; ?>painel/resultado/<?php echo (int) $sim["sim_int_codigo"]; ?>/">Ver resultado</a>
                <a class="painel-btn amarelo" style="flex:1" href="<?php echo URL_SYS . (($sim["sim_cha_tipo"] == 'R') ? 'painel/real/' : 'painel/casos/'); ?>">Nova simulação</a>
            </div>
        </aside>
    </div>
<?php } ?>
<?php
$footer = new GFooterPainel();
$footer->addText('<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;600&display=swap" rel="stylesheet">');
$footer->addText(<<<'JS'
<style>
@media print {
    body * { visibility: hidden; }
    #papel, #papel * { visibility: visible; }
    #papel { position: absolute; left: 0; top: 0; box-shadow: none !important; }
}
</style>
<script>
jQuery(function () {
    function largura(px, on, off) { jQuery('#papel').css('width', px + 'px'); jQuery(on).removeClass('secundario'); jQuery(off).addClass('secundario'); }
    jQuery('#p80').on('click', function () { largura(380, '#p80', '#p58'); });
    jQuery('#p58').on('click', function () { largura(296, '#p58', '#p80'); });
    jQuery('#btn-imprimir').on('click', function () { window.print(); });
});
</script>
JS
);
$footer->show();
?>
