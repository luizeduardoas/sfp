<?php

/**
 * Layout das telas de acesso (login e escolha de perfil/empresa).
 * O modelo vem da constante SYS_LOGIN_MODELO (inc/global.php):
 *   'prototipo' = tela dividida (painel verde + formulário), conforme o protótipo
 *   'simples'   = cartão central sobre fundo claro
 */

/**
 * Pilula azul 3D da marca (corpo esferico, borda escura, corte com labio claro).
 * $id: prefixo unico para os ids de gradiente; $classe: classe CSS do svg; $op: opacidade do conjunto.
 */
function acessoPilulaSvg($id, $classe, $op = 1)
{
    // imagem da pilula 3D da marca (themes/simulador/images/pilula.png), aplicada via CSS
    return '<span class="' . $classe . ' pilula-img" style="opacity:' . $op . '" aria-hidden="true"></span>';
}

function acessoModelo() {
    return (defined('SYS_LOGIN_MODELO') && SYS_LOGIN_MODELO == 'simples') ? 'simples' : 'prototipo';
}

function acessoRodapeTexto() {
    $ano = (int) SYS_ANO_INICIO;
    $periodo = ((int) date('Y') > $ano) ? $ano . '&ndash;' . date('Y') : (string) $ano;
    return '&copy; ' . $periodo . ' ' . htmlspecialchars(SYS_NOME, ENT_QUOTES, 'UTF-8') . ' &middot; Vers&atilde;o ' . htmlspecialchars(SYS_VERSAO, ENT_QUOTES, 'UTF-8') . (SYS_VERSAO_DATA != '' ? ' &middot; ' . SYS_VERSAO_DATA : '');
}

function acessoAbrir() {
    $logo = LOGO_HORIZONTAL;
    $url = URL_SYS;
    $nome = htmlspecialchars(SYS_NOME, ENT_QUOTES, 'UTF-8');
    echo '<script>document.body.className += " acesso-pg";</script>';
    if (acessoModelo() == 'simples') {
        echo '<div class="acesso"><div class="acesso-marca"><a href="' . $url . '" title="' . $nome . '"><img src="' . $logo . '" alt="' . $nome . '"></a></div>';
        return;
    }
    echo '<div class="proto">';
    echo '<section class="proto-esq">';
    echo '  <svg class="onda" viewBox="0 0 800 220" preserveAspectRatio="none" aria-hidden="true"><path d="M0 120C160 60 300 70 460 120S700 170 800 90V220H0Z" fill="#005F22" opacity=".55"/><path d="M0 170C180 110 320 140 480 175S700 200 800 140V220H0Z" fill="#00531E" opacity=".7"/><path d="M380 220C520 190 680 150 800 100V135C690 180 560 205 450 220Z" fill="#FFBF00"/></svg>';
    echo '  ' . acessoPilulaSvg('pc', 'circulo', 0.14);
    echo '  <div class="proto-esq-conteudo">';
    echo '    <a href="' . $url . '"><img class="proto-logo" src="' . $logo . '" alt="' . $nome . '"></a>';
    echo '    <div><h1>Simule a dispensação com as regras do programa.</h1><p>Veja na hora se o medicamento é autorizado e quanto cada parte paga.</p></div>';
    echo '    <div class="proto-itens">';
    $svg = function ($d) {
        return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFBF00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
    };
    $itens = array(
        array('<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h4"/>', 'Simulador por casos', 'Treine com situações prontas e fixe as regras.'),
        array('<path d="m10.5 20.5-7-7a4.95 4.95 0 0 1 7-7l7 7a4.95 4.95 0 0 1-7 7zM8.5 8.5l7 7"/>', 'Simulação livre', 'Informe paciente, receita e medicamentos do balcão.'),
        array('<path d="M6 9V3h12v6M6 18H4a1 1 0 0 1-1-1v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6a1 1 0 0 1-1 1h-2M7 14h10v7H7z"/>', 'Comprovante na tela', 'Resultado completo, pronto para imprimir.'),
        array('<path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h2M13 9h2M9 13h2M13 13h2M10 21v-4h4v4"/>', 'Gestão da empresa', 'Sua marca, seus operadores e os dados da farmácia em um só lugar.'),
        array('<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>', 'Acompanhamento', 'Veja quem simulou, quando e o resultado de cada simulação.'),
        array('<path d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14"/>', 'Histórico e exportação', 'Consulte tudo o que foi simulado e leve para uma planilha.'),
    );
    foreach ($itens as $i) {
        echo '<div class="proto-item"><span class="ic">' . $svg($i[0]) . '</span><div><b>' . $i[1] . '</b><span>' . $i[2] . '</span></div></div>';
    }
    echo '    </div>';
    echo '  </div>';
    echo '</section>';
    echo '<section class="proto-dir"><div class="proto-form">';
}

function acessoFechar() {
    if (acessoModelo() == 'simples') {
        echo '<div class="acesso-rodape">' . acessoRodapeTexto() . '</div></div>';
        return;
    }
    echo '</div><div class="proto-base">' . acessoRodapeTexto() . '</div></section></div>';
}

/**
 * Tela de mensagem/erro (404, 403, 500, sessão expirada, conta ativada...).
 * @param array $o icone (erro|ok|sessao|bloqueio|busca), codigo (ex.: '404', opcional), titulo, texto (HTML),
 *                 botoes (lista de array(rótulo, url, principal?)), rodape (HTML opcional)
 */
function acessoStatus($o) {
    $nome = htmlspecialchars(SYS_NOME, ENT_QUOTES, 'UTF-8');
    $pilula = acessoPilulaSvg('ps', 'status-pilula');
    $icones = array(
        'erro' => '<path d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/>',
        'ok' => '<path d="M22 11.1V12a10 10 0 1 1-5.9-9.1M22 4 12 14l-3-3"/>',
        'sessao' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'bloqueio' => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'busca' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
    );
    $icone = $icones[$o['icone'] ?? 'erro'] ?? $icones['erro'];
    $cls = (($o['icone'] ?? '') == 'ok') ? ' ok' : '';
    echo '<script>document.body.className += " acesso-pg";</script>';
    echo '<div class="status' . $cls . '">';
    echo '<a class="status-logo" href="' . URL_SYS . '"><img src="' . LOGO_HORIZONTAL . '" alt="' . $nome . '"></a>';
    echo '<div class="status-corpo">';
    if (!empty($o['codigo'])) {
        $html = '';
        foreach (str_split((string) $o['codigo']) as $c) {
            $html .= ($c == '0') ? $pilula : '<span>' . htmlspecialchars($c, ENT_QUOTES, 'UTF-8') . '</span>';
        }
        echo '<div class="status-codigo" aria-label="Erro ' . htmlspecialchars($o['codigo'], ENT_QUOTES, 'UTF-8') . '">' . $html . '</div>';
    } else {
        echo '<div class="status-icone"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icone . '</svg></div>';
    }
    echo '<h1 class="status-titulo">' . $o['titulo'] . '</h1>';
    echo '<p class="status-texto">' . $o['texto'] . '</p>';
    if (!empty($o['botoes'])) {
        echo '<div class="status-botoes">';
        foreach ($o['botoes'] as $b) {
            echo '<a class="status-btn' . (empty($b[2]) ? ' sec' : '') . '" href="' . $b[1] . '">' . $b[0] . '</a>';
        }
        echo '</div>';
    }
    echo '</div>';
    echo '<div class="acesso-rodape">' . acessoRodapeTexto() . '</div>';
    echo '<svg class="status-onda" viewBox="0 0 800 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60C160 20 300 30 460 60S700 90 800 40V120H0Z" fill="#007027" opacity=".10"/><path d="M380 120C520 95 680 70 800 45V62C690 90 560 110 450 120Z" fill="#FFBF00" opacity=".55"/></svg>';
    echo '</div>';
}
