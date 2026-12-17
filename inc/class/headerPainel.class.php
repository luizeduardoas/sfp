<?php

/**
 * Cabeçalho da área do Operador e do Responsável (tema "simulador").
 * Mostra a marca do sistema e, quando houver, a marca da empresa do contexto escolhido.
 */
class GHeaderPainel extends GHeaderJogoParent {

    /**
     * @param String $titulo
     * @param boolean $theme carregar os arquivos do tema simulador
     */
    function __construct($titulo, $theme = true) {
        // o pai só carrega o tema "jogo"; aqui ele é dispensado e o tema simulador é carregado abaixo
        parent::__construct(SYS_NOME . ' - ' . $titulo, false);
        if ($theme) {
            require_once(ROOT_SYS_TEMA_SIMULADOR . 'theme.php');
            $tema = new Theme();
            $this->addTheme($tema->getFiles('header'));
            $this->_cor = $tema->info["cor"];
            $this->_autor = $tema->info["autor"];
        }
    }

    /**
     * @param boolean $isIframe false
     * @param boolean $metas default true
     */
    function show($isIframe = false, $metas = true) {
        parent::set_exibirMeta($metas);
        parent::show();
        // tela de carregamento: aparece até a página terminar de carregar (ver SFPCarga em painel.js)
        echo '<div id="sfp-carga" class="sfp-carga" role="status" aria-live="polite"><div class="sfp-carga-caixa"><div class="sfp-flag"><span class="sfp-losango"></span><span class="sfp-pilula"></span></div><div class="sfp-carga-texto">Carregando…</div></div></div>';
        GSecurity::verificarPerfis(array(PERFIL_OPERADOR, PERFIL_RESPONSAVEL));
        $usuarioSessao = getUsuarioSessao();

        $nomeEmpresa = $_SESSION["emp_var_nome"] ?? '';
        $contexto = $usuarioSessao->getPerfil()->getPef_var_descricao() . ($nomeEmpresa == '' ? '' : ' - ' . $nomeEmpresa);

        // iniciais para o avatar (primeira letra do primeiro e do último nome)
        $partesNome = preg_split('/\s+/', trim($usuarioSessao->getUsu_var_nome()));
        $iniciais = mb_strtoupper(mb_substr($partesNome[0], 0, 1, 'UTF-8') . (count($partesNome) > 1 ? mb_substr(end($partesNome), 0, 1, 'UTF-8') : ''), 'UTF-8');

        // foto do usuário (se não houver, mostra as iniciais)
        $fotoArq = basename((string) $usuarioSessao->getUsu_var_foto(false));
        $temFoto = ($fotoArq != '' && file_exists(ROOT_UPLOAD . 'usuario/' . $fotoArq));
        $ehResponsavel = ((int) getPerfilSessao() == PERFIL_RESPONSAVEL);
        $nomePerfil = $usuarioSessao->getPerfil()->getPef_var_descricao();

        // menu e item ativo
        $menu = self::menu();
        $uri = strtok($_SERVER["REQUEST_URI"], '?');
        $ativo = self::itemAtivo($menu, $uri);

        $show = '<div class="painel">';
        if (!$isIframe) {
            $show .= '<header class="painel-topo"><div class="topo-conteudo">';
            $show .= '   <div class="marcas">';
            $show .= '      <a class="marca-sistema" href="' . URL_SYS . 'painel/" title="' . htmlspecialchars(SYS_NOME, ENT_QUOTES, 'UTF-8') . '"><img src="' . URL_SYS_TEMA_GLOBAL . 'images/logo/icone.png" alt="' . htmlspecialchars(SYS_NOME, ENT_QUOTES, 'UTF-8') . '"></a>';
            if (!empty($_SESSION["emp_int_codigo"])) {
                $show .= '   <span class="separador"></span>';
                $show .= '   <a class="marca-empresa" href="' . URL_SYS . 'painel/"><img src="' . urlMarcaEmpresa($this->marcaEmpresaAtual()) . '" alt="' . htmlspecialchars($nomeEmpresa, ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars($nomeEmpresa, ENT_QUOTES, 'UTF-8') . '"></a>';
            }
            $show .= '   </div>';
            $show .= '   <nav class="menu" id="menu-principal">';
            foreach ($menu["principal"] as $item) {
                $show .= '<a href="' . URL_SYS . $item[2] . '"' . ($item[0] == $ativo ? ' class="ativo"' : '') . '>' . $item[1] . '</a>';
            }
            if (!is_null($menu["gestao"])) {
                $grupoAtivo = false;
                $itensGrupo = '';
                foreach ($menu["gestao"][1] as $item) {
                    if ($item[0] == $ativo) {
                        $grupoAtivo = true;
                    }
                    $itensGrupo .= '<a href="' . URL_SYS . $item[2] . '"' . ($item[0] == $ativo ? ' class="ativo"' : '') . '><i class="uil ' . $item[3] . '"></i> ' . $item[1] . '</a>';
                }
                $show .= '<div class="grupo"><a href="#" class="grupo-titulo' . ($grupoAtivo ? ' ativo' : '') . '">' . $menu["gestao"][0] . ' <i class="uil uil-angle-down seta-grupo"></i></a><div class="grupo-itens">' . $itensGrupo . '</div></div>';
            }
            $show .= '   </nav>';
            $show .= '   <div class="topo-direita">';
            $show .= '      <a class="btn-ajuda' . ($ativo == 'ajuda' ? ' ativo' : '') . '" href="' . URL_SYS . 'painel/ajuda/" title="Ajuda" aria-label="Ajuda"><i class="uil uil-question"></i></a>';
            $show .= '      <div class="usuario" title="Menu do usuário">';
            $show .= '         <div class="dados"><div class="nome">' . htmlspecialchars($usuarioSessao->getUsu_var_nome(), ENT_QUOTES, 'UTF-8') . '</div>' . ($nomeEmpresa == '' ? '' : '<div class="empresa">' . htmlspecialchars($nomeEmpresa, ENT_QUOTES, 'UTF-8') . '</div>') . '<div class="perfil">' . htmlspecialchars($nomePerfil, ENT_QUOTES, 'UTF-8') . '</div></div>';
            $show .= '         <div class="avatar">' . ($temFoto ? '<img src="' . URL_UPLOAD . 'usuario/' . rawurlencode($fotoArq) . '" alt="">' : htmlspecialchars($iniciais, ENT_QUOTES, 'UTF-8')) . '</div>';
            $show .= '         <i class="uil uil-angle-down seta"></i>';
            $show .= '         <div class="menu-usuario">';
            $show .= '            <div class="cabecalho"><b>' . htmlspecialchars($usuarioSessao->getUsu_var_nome(), ENT_QUOTES, 'UTF-8') . '</b><span>' . htmlspecialchars($usuarioSessao->getUsu_var_email(), ENT_QUOTES, 'UTF-8') . '</span></div>';
            $show .= '            <a href="' . URL_SYS . $menu["conta"][2] . '"><i class="uil ' . $menu["conta"][3] . '"></i> ' . $menu["conta"][1] . '</a>';
            if ((int) ($_SESSION["qtd_contextos"] ?? 0) > 1) {
                $urlEscolha = (strlen($_SERVER["REQUEST_URI"]) > 1) ? '?url=' . $_SERVER["REQUEST_URI"] : '';
                $show .= '         <a href="' . URL_SYS . 'minhaconta/escolherperfil/' . $urlEscolha . '"><i class="uil uil-exchange"></i> Trocar Perfil/Empresa</a>';
            }
            $show .= '            <a href="' . URL_SYS . 'sair/" class="sair"><i class="uil uil-exit"></i> Sair</a>';
            $show .= '         </div>';
            $show .= '      </div>';
            $show .= '   </div>';
            $show .= '   <button type="button" class="menu-toggle" aria-label="Abrir menu" aria-controls="menu-principal"><i class="uil uil-bars"></i></button>';
            $show .= '</div></header>';
        }
        $show .= '<main class="painel-main">';
        echo $show;
    }

    /**
     * Estrutura do menu da área (usada no topo e no rodapé).
     * Cada item: array(chave, texto, caminho, ícone)
     */
    public static function menu() {
        $resp = ((int) getPerfilSessao() == PERFIL_RESPONSAVEL);
        return array(
            "principal" => array(
                array('inicio', 'Início', 'painel/', 'uil-estate'),
                array('simulador', 'Simuladores', 'painel/simulador/', 'uil-calculator-alt'),
                array('historico', 'Histórico', 'painel/historico/', 'uil-history')
            ),
            "gestao" => $resp ? array('Gestão', array(
                    array('operadores', 'Operadores', 'painel/operadores/', 'uil-users-alt'),
                    array('empresa', 'Minha empresa', 'painel/empresa/', 'uil-building')
                )) : null,
            "ajuda" => array('ajuda', 'Ajuda', 'painel/ajuda/', 'uil-question-circle'),
            "conta" => array('conta', 'Meus dados', 'painel/conta/', 'uil-user'),
            "simuladores" => array(
                array('casos', 'Simulador por casos', 'painel/casos/', 'uil-book-medical'),
                array('real', 'Simulação livre', 'painel/real/', 'uil-calculator-alt')
            )
        );
    }

    /** chave do item do menu correspondente à URL */
    public static function itemAtivo($menu, $uri) {
        $todos = array_merge($menu["principal"], is_null($menu["gestao"]) ? array() : $menu["gestao"][1], array($menu["ajuda"], $menu["conta"]));
        $ativo = 'inicio';
        foreach ($todos as $item) {
            if ($item[0] != 'inicio' && strpos($uri, '/' . rtrim($item[2], '/')) !== false) {
                $ativo = $item[0];
            }
        }
        // as telas dos dois simuladores pertencem ao item "Simulador"
        if (preg_match('#/painel/(casos|real|simulador)(/|$)#', $uri)) {
            $ativo = 'simulador';
        }
        return $ativo;
    }

    /** nome do arquivo da marca da empresa do contexto, lido do banco (a sessão pode estar desatualizada) */
    private function marcaEmpresaAtual() {
        $empresa = carregarEmpresaSessao();
        if (!is_null($empresa)) {
            $_SESSION["emp_var_marca"] = $empresa->getEmp_var_marca();
            return $empresa->getEmp_var_marca();
        }
        return $_SESSION["emp_var_marca"] ?? null;
    }
}

?>
