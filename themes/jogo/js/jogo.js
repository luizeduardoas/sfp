var tempoRestante;
var tempo = 5000; // 5s
var ace = new Array();


// ao carregar
$(document).ready(function () {
    // tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // lateral
    _lateral.acionar();
    _lateralRolagem.acionar();

    // casos
    _casos.acionar();

    // popup
    _popupMedicamentos.acionar();

    // tela final
    _popupTelaFinal.acionar();
});

// ao redimensionar
$(window).resize(function () {
    // lateral
    _lateralRolagem.acionar();
});

// FUNCOES

// lateral
var _lateral = {
    // config
    config: function () {
        var v = {
            lateral: $('#barraLateral'),
            botaoAbrir: $('.btnAbrirCasos'),
            botaoFechar: $('#barraLateral .topo .cabecalho .icone'),
            sombra: $('#sombraLateral'),
            classeMostrar: 'mostrar',

            links: $('#barraLateral .corpo .lista .item'),
            botaoConfirmar: $('#barraLateral .rodape .botao'),
            classeLinkSelecionado: 'selecionado',
            classeBotaoConfirmarDesativado: 'desativado',
            campoCas_int_codigo: $('#cas_int_codigo')
        }

        return v;
    },

    // cliques
    acionar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $lateral = c.lateral;
        var $botaoAbrir = c.botaoAbrir;
        var $botaoFechar = c.botaoFechar;
        var $sombra = c.sombra;

        // acao: abrir
        $botaoAbrir.off('click').click(function () {
            // abrir
            f.abrir();
        });

        // acao: fechar
        $botaoFechar.off('click').click(function () {
            // abrir
            f.fechar();
        });

        // acao: fechar
        $sombra.off('click').click(function () {
            f.fechar();
        });

        // links
        f.links();

        // confirmar
        // f.confirmar();
    },

    // abrir lateral
    abrir: function () {
        // vars
        var f = this;
        var c = f.config();
        var $lateral = c.lateral;
        var $sombra = c.sombra;
        var classeMostrar = c.classeMostrar;

        // lateral
        $lateral.addClass(classeMostrar);

        // sombra
        $sombra.addClass(classeMostrar);
    },

    // fechar lateral
    fechar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $lateral = c.lateral;
        var $sombra = c.sombra;
        var classeMostrar = c.classeMostrar;

        // lateral
        $lateral.removeClass(classeMostrar);

        // sombra
        $sombra.removeClass(classeMostrar);
    },

    // links
    links: function () {
        // vars
        var f = this;
        var c = f.config();
        var $links = c.links;
        var $botaoConfirmar = c.botaoConfirmar;
        var $campoId = c.campoCas_int_codigo;
        var classeSelecionado = c.classeLinkSelecionado;
        var classeBotaoDesativado = c.classeBotaoConfirmarDesativado;
        var $clicado;

        // click
        $links.off('click').click(function () {
            $clicado = $(this);

            // id selecionado
            $campoId.val($clicado.attr('data-item'));
            $campoId.change();

            // desmarcar todos
            $links.removeClass(classeSelecionado);

            // marcar atual
            $clicado.addClass(classeSelecionado);

            // ativar botao 'confirmar'
            /*
             if ( $botaoConfirmar.hasClass( classeBotaoDesativado ) ){
             $botaoConfirmar.removeClass( classeBotaoDesativado );
             }
             */


            // - - - 


            // lateral e casos

            // fechar lateral
            setTimeout(function () {
                // fechando lateral
                f.fechar();

                // tirando a selecao do item selecionado
                $links.removeClass(classeSelecionado);
            }, 1000);

            // status
            if (_casos.status() == 'fechado') {
                // abrir area do caso escolhido
                _casos.mostrar();
            } else if (_casos.status() == 'aberto') {
                // esconde e atualiza os dados
                _casos.esconder();

                setTimeout(function () {
                    // mostra novamente com os dados atualizados
                    _casos.mostrar();
                }, 550);
            }
        });
    },

    confirmar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $botaoConfirmar = c.botaoConfirmar;
        var classeSelecionado = c.classeLinkSelecionado;
        var $links = c.links;
        var $itemSelecionado;
        var cas_int_codigo;

        // click
        $botaoConfirmar.off('click').click(function () {
            // id do item
            cas_int_codigo = $links.parent().find('.' + classeSelecionado).attr('data-item');

            // fechar lateral
            f.fechar();

            // status
            if (_casos.status() == 'fechado') {
                // abrir area do caso escolhido
                _casos.mostrar();
            } else if (_casos.status() == 'aberto') {
                // esconde e atualiza os dados
                _casos.esconder();

                setTimeout(function () {
                    // mostra novamente com os dados atualizados
                    _casos.mostrar();
                }, 550);
            }
        });
    }
}
var _lateralRolagem = {
    // config
    config: function () {
        var v = {
            area: $('#barraLateral .corpo')
        }

        return v;
    },

    acionar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $area = c.area;

        // rolagem do conteudo
        $area.niceScroll({
            bouncescroll: true,
            cursorcolor: "#E8E8E8",
            cursorborder: "0px",
            cursorborderradius: 10,
            cursoropacitymin: 1,
            cursorwidth: "10px",
            emulatetouch: true,
            horizrailenabled: false,
            zindex: 8,
            railpadding: {
                top: 0,
                right: 5,
                left: 0,
                bottom: 0
            }

        });
        $area.getNiceScroll(0).resize();
        $area.getNiceScroll(0).doScrollTop();
    }
}

// area dos casos
var _casos = {
    // config
    config: function () {
        var v = {
            barra: $('#areaCasos'),
            corpo: $('#corpo'),
            iconeFechar: $('#areaCasos .iconeFechar'),
            classeMostrarBarra: 'mostrar',
            classeCorpoMenor: 'menor'
        }

        return v;
    },

    // acionar
    acionar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $iconeFechar = c.iconeFechar;

        // icone 'fechar'
        $iconeFechar.off('click').click(function () {
            f.esconder();
        });
    },

    // mostrar
    mostrar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $barra = c.barra;
        var $corpo = c.corpo;
        var classeMostrarBarra = c.classeMostrarBarra;
        var classeCorpoMenor = c.classeCorpoMenor;

        // mostrando
        $barra.addClass(classeMostrarBarra);
        $corpo.addClass(classeCorpoMenor);
    },

    // esconder
    esconder: function () {
        // vars
        var f = this;
        var c = f.config();
        var $barra = c.barra;
        var $corpo = c.corpo;
        var classeMostrarBarra = c.classeMostrarBarra;
        var classeCorpoMenor = c.classeCorpoMenor;

        // mostrando
        $barra.removeClass(classeMostrarBarra);
        $corpo.removeClass(classeCorpoMenor);
    },

    // status
    status: function () {
        // vars
        var f = this;
        var c = f.config();
        var $barra = c.barra;
        var classeMostrarBarra = c.classeMostrarBarra;

        if ($barra.hasClass(classeMostrarBarra)) {
            return 'aberto';
        } else {
            return 'fechado';
        }
    }
}

// popup medicamentos
var _popupMedicamentos = {
    // config
    config: function () {
        var v = {
            popup: $('.popup'),
            iconeAbrir: $('#btnConsultarMedicamento'),
            iconeFechar: $('.popup .caixa .cabecalho .iconeFechar'),
            botaoFechar: $('.popup .caixa .rodape .btn'),
            classeMostrar: 'mostrar'
        }

        return v;
    },

    // acionar
    acionar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $iconeAbrir = c.iconeAbrir;
        var $iconeFechar = c.iconeFechar;
        var $botaoFechar = c.botaoFechar;

        // icone 'abrir'
        $iconeAbrir.off('click').click(function () {
            f.abrir();
        });

        // icone 'fechar'
        $iconeFechar.off('click').click(function () {
            f.fechar();
        });

        // botao 'fechar'
        $botaoFechar.off('click').click(function () {
            f.fechar();
        });
    },

    // abrir
    abrir: function () {
        // vars
        var f = this;
        var c = f.config();
        var $popup = c.popup;
        var classeMostrar = c.classeMostrar;

        // mostrando
        $popup.addClass(classeMostrar);
    },

    // fechar
    fechar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $popup = c.popup;
        var classeMostrar = c.classeMostrar;

        // mostrando
        $popup.removeClass(classeMostrar);
    },
}

// popup tela final
var _popupTelaFinal = {
    // config
    config: function () {
        var v = {
            popup: $('#telaFinal'),
            botaoFechar: $('#telaFinalBtnNovaSolicitacao'),
            classeMostrar: 'mostrar',
            classeOk: 'ok',
            classeErro: 'erro',
            classeOutros: 'outros',
        }

        return v;
    },

    // acionar
    acionar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $botaoFechar = c.botaoFechar;

        // botao 'fechar'
        $botaoFechar.off('click').click(function () {
            f.fechar();
        });
    },

    // abrir
    abrir: function (modo) {
        // vars
        var f = this;
        var c = f.config();
        var $popup = c.popup;
        var classeMostrar = c.classeMostrar;
        var classeOk = c.classeOk;
        var classeErro = c.classeErro;
        var classeOutros = c.classeOutros;

        // tipo
        if (modo == 'ok') {
            $popup.addClass(classeOk)
        } else if (modo == 'erro') {
            $popup.addClass(classeErro)
        } else if (modo == 'outros') {
            $popup.addClass(classeOutros)
        }

        // mostrando
        $popup.addClass(classeMostrar);
        jQuery("HTML").addClass("semRolagem");
    },

    // fechar
    fechar: function () {
        // vars
        var f = this;
        var c = f.config();
        var $popup = c.popup;
        var classeMostrar = c.classeMostrar;
        var classeOk = c.classeOk;
        var classeErro = c.classeErro;
        var classeOutros = c.classeOutros;

        // mostrando
        $popup.removeClass(classeMostrar);
        
        jQuery("HTML").removeClass("semRolagem");

        // remover classes
        setTimeout(function () {
            $popup.removeClass(classeOk);
            $popup.removeClass(classeErro);
            $popup.removeClass(classeOutros);
        }, 1000);
    },
}

// carregado
function carregado() {
    // vars
    var $tela = $('#carregando');

    // escondendo
    $tela.addClass('esconder');

    // remover elemento
    setTimeout(function () {
        $tela.remove();
    }, 1000);
}
