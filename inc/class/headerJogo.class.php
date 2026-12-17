<?php

class GHeaderJogo extends GHeaderJogoParent {

    private $titulo;
    private $descricao;

    /**
     * Carrega todo o cabeçalho da página com o título passado e se caso for administrativo limpa a sessão da empresa
     *
     * @param String $tilulo
     */
    function __construct($tilulo, $theme = true) {
        parent::__construct(SYS_NOME . ' - ' . $tilulo, $theme);
    }

    /**
     *
     * @param boolean $isIframe false
     * @param boolean $metas default true
     */
    function show($isIframe = false, $metas = true) {
        parent::set_exibirMeta($metas);
        parent::show();
        // <editor-fold desc="Variáveis">
        GSecurity::verificarPerfis(array(PERFIL_OPERADOR, PERFIL_RESPONSAVEL));
        $usuarioSessao = getUsuarioSessao();
        // </editor-fold>
        $show = '';
        // <editor-fold desc="Topo">
        $show .= '<header>';
        if (!$isIframe) {
            $show .= '<div class="topoFixe">';
            $show .= '   <div class="marca"><img src="' . LOGO_HORIZONTAL_TRANSPARENTE . '" alt="' . SYS_NOME . '"></div>';
            $show .= '   <div class="menu">';
            $show .= '      <a class="botaoVoltar" href="' . URL_SYS . 'painel/"><i class="uil uil-arrow-left"></i> Voltar ao início</a>';
            $show .= '      <div class="botaoCasos btnAbrirCasos"><i class="uil uil-book-medical"></i> casos para simulação</div>';
            $show .= '   </div>';
            $show .= '   <div class="usuario"><div class="dados"><p>' . $usuarioSessao->getUsu_var_nome() . '</p><a href="' . URL_SYS . 'sair/"><i class="uil uil-exit"></i> Sair</a></div><img src="' . $usuarioSessao->getUsu_var_foto() . '" alt="' . $usuarioSessao->getUsu_var_nome() . '"></div>';
            $show .= '</div>';
            $show .= '<div class="topoRelative">';
            $show .= '   <div class="topoSuperior">';
            $show .= '      <div class="marca"><img src="' . LOGO_HORIZONTAL_TRANSPARENTE . '" alt="' . SYS_NOME . '"></div>';
            $show .= '      <div class="usuario"><div class="dados"><p>' . $usuarioSessao->getUsu_var_nome() . '</p><a href="' . URL_SYS . 'sair/"><i class="uil uil-exit"></i> Sair</a></div><img src="' . $usuarioSessao->getUsu_var_foto() . '" alt="' . $usuarioSessao->getUsu_var_nome() . '"></div>';
            $show .= '   </div>';
            $show .= '   <div class="menu">';
            $show .= '      <a class="botaoVoltar" href="' . URL_SYS . 'painel/"><i class="uil uil-arrow-left"></i> Voltar ao início</a>';
            $show .= '      <div class="botaoCasos btnAbrirCasos"><i class="uil uil-book-medical"></i> casos para simulação</div>';
            $show .= '   </div>';
            $show .= '</div>';
            $show .= '</header>';
        }
        $show .= '<main>';
        echo $show;
        // </editor-fold>
    }

}

?>
