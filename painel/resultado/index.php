<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");

$sim = painelCarregarSimulacao((int) $_id);
$header = new GHeaderPainel('Resultado da pré-autorização');
$header->show();
$voltar = ($sim && $sim["sim_cha_tipo"] == 'R') ? 'painel/real/' : 'painel/casos/' . ($sim ? (int) $sim["cas_int_codigo"] . '/' : '');
$corrigir = $voltar . ($sim ? '?corrigir=' . (int) $sim["sim_int_codigo"] : '');
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><span class="atual">Resultado</span></div>
<?php if (is_null($sim)) { ?>
    <div class="painel-caixa-aviso">Simulação não encontrada.</div>
<?php } else {
    $total = count($sim["itens"]);
    $refPac = ($sim["sim_cha_tipo"] == 'R') ? 'CPF ' . ph($sim["pac_var_cpf"]) : 'Caso ' . formataCodigoCaso($sim["cas_int_codigo"]);
    ?>
    <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:28px">
        <div>
            <a href="<?php echo URL_SYS . $corrigir; ?>" style="font-size:14px;font-weight:600;text-decoration:none">← Voltar à simulação</a>
            <h1 class="painel-titulo" style="margin-top:6px">Resultado da pré-autorização</h1>
            <p style="margin:0;font-size:15px;color:var(--pn-suave)"><?php echo ph($sim["pac_var_nome"]); ?> · <?php echo $refPac; ?> · Venda de <?php echo date('d/m/Y', strtotime($sim["sim_dat_venda"])); ?> · <?php echo ph($sim["est_cha_sigla"]); ?></p>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
            <a class="painel-btn secundario" href="<?php echo URL_SYS . $corrigir; ?>"><i class="uil uil-edit"></i> Corrigir simulação</a>
            <a class="painel-btn secundario" href="<?php echo URL_SYS . $voltar; ?>">Nova simulação</a>
            <?php if ($sim["autorizados"] > 0) { ?>
                <a class="painel-btn" href="<?php echo URL_SYS; ?>painel/comprovante/<?php echo (int) $sim["sim_int_codigo"]; ?>/"><i class="uil uil-print"></i> Emitir comprovante</a>
            <?php } ?>
        </div>
    </div>

    <div class="painel-grade g4" style="margin-bottom:28px">
        <div class="painel-bloco" style="margin:0;padding:22px"><div style="font-size:13px;color:var(--pn-suave);font-weight:600">Itens autorizados</div><div style="font-family:'Space Grotesk',sans-serif;font-size:34px;font-weight:700;color:var(--pn-verde);margin-top:6px"><?php echo $sim["autorizados"]; ?> <span style="font-size:16px;font-weight:500;color:var(--pn-suave)">de <?php echo $total; ?></span></div></div>
        <div class="painel-bloco" style="margin:0;padding:22px"><div style="font-size:13px;color:var(--pn-suave);font-weight:600">Total da venda autorizada</div><div style="font-family:'Space Grotesk',sans-serif;font-size:30px;font-weight:700;margin-top:6px"><?php echo pmoeda($sim["total_venda"]); ?></div></div>
        <div class="painel-bloco" style="margin:0;padding:22px"><div style="font-size:13px;color:var(--pn-suave);font-weight:600">Ministério da Saúde paga</div><div style="font-family:'Space Grotesk',sans-serif;font-size:30px;font-weight:700;color:var(--pn-verde);margin-top:6px"><?php echo pmoeda($sim["total_ms"]); ?></div></div>
        <div style="background:var(--pn-azul);border-radius:18px;padding:22px;color:#fff"><div style="font-size:13px;color:#A9D3F0;font-weight:600">Paciente paga</div><div style="font-family:'Space Grotesk',sans-serif;font-size:30px;font-weight:700;margin-top:6px"><?php echo pmoeda($sim["total_paciente"]); ?></div></div>
    </div>

    <div class="painel-grade g2" style="align-items:start">
        <?php foreach ($sim["itens"] as $it) { $ok = ($it["ms_cha_status"] != 'N'); ?>
            <article style="background:#fff;border:1.5px solid <?php echo $ok ? '#BFDFC9' : '#F2C2BC'; ?>;border-radius:18px;padding:26px;display:flex;flex-direction:column;gap:16px">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                    <div><div style="font-size:18px;font-weight:700"><?php echo ph($it["med_var_nome"]); ?></div><div style="font-size:14px;color:var(--pn-suave)"><?php echo ph($it["med_var_apresentacao"]); ?></div></div>
                    <span class="painel-chip <?php echo $ok ? 'ok' : 'negado'; ?>" style="flex:none"><?php echo $ok ? 'Autorizado' : 'Não autorizado'; ?></span>
                </div>
                <?php if ($ok) { ?>
                    <div style="display:flex;flex-direction:column;gap:10px;font-size:14px">
                        <div style="display:flex;justify-content:space-between"><span style="color:var(--pn-suave)">Preço da farmácia (<?php echo (int) $it["ms_int_quantidade"]; ?> × <?php echo pmoeda($it["ms_dec_valor_venda"]); ?>)</span><b><?php echo pmoeda($it["ms_dec_valor_venda"] * $it["ms_int_quantidade"]); ?></b></div>
                        <div style="display:flex;justify-content:space-between"><span style="color:var(--pn-suave)">Valor de referência do MS</span><b><?php echo pmoeda($it["ms_dec_valor_referencia"]); ?></b></div>
                        <div style="display:flex;justify-content:space-between"><span style="color:var(--pn-suave)">Cobertura do programa</span><b><?php echo rtrim(rtrim(number_format((float) $it["ms_dec_taxa"], 2, ',', ''), '0'), ',') . '%' . ((float) $it["ms_dec_taxa"] == 100 ? ' (gratuidade)' : ''); ?></b></div>
                        <div style="height:1px;background:var(--pn-borda)"></div>
                        <div style="display:flex;justify-content:space-between;font-size:16px"><span style="color:var(--pn-suave)">Parte do Ministério da Saúde</span><b style="color:var(--pn-verde)"><?php echo pmoeda($it["ms_dec_valor_ms"]); ?></b></div>
                        <div style="display:flex;justify-content:space-between;font-size:16px"><span style="color:var(--pn-suave)">Parte do paciente</span><b><?php echo pmoeda($it["ms_dec_valor_cliente"]); ?></b></div>
                    </div>
                <?php } else { ?>
                    <div style="background:var(--pn-negado-claro);border-radius:12px;padding:16px 18px">
                        <div style="font-size:13px;font-weight:700;color:var(--pn-negado);margin-bottom:6px">Código <?php echo ph($it["ret_cha_codigo"]); ?></div>
                        <div style="font-size:15px;line-height:1.5;color:#5A1A14"><?php echo ph($it["ret_var_descricao"]); ?></div>
                    </div>
                    <?php if (!seNuloOuVazio($it["ret_var_video"])) { ?>
                        <a href="<?php echo ph($it["ret_var_video"]); ?>" target="_blank" rel="noopener" style="font-size:14px;font-weight:600;text-decoration:none"><i class="uil uil-play-circle"></i> Assistir vídeo explicativo</a>
                    <?php } ?>
                <?php } ?>
            </article>
        <?php } ?>
    </div>
<?php } ?>
<?php
$footer = new GFooterPainel();
$footer->show();
?>
