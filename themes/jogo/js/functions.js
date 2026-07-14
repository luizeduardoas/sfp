var URL_SYS_TEMA = URL_SYS + 'themes/jogo/';
var paramCookie = {expires: 30, path: '/'};
var TEMA = 'JOGO';

function redirecionar(url) {
    jQuery.gDisplay.loadStart('HTML');
    window.location = url;
}

function getVisualizacaoCookie(modulo, sevazio) {
    var retorno = jQuery.cookie(modulo);
    if (retorno == '' || retorno == undefined) {
        retorno = sevazio;
    }
    return retorno;
}
function setVisualizacaoCookie(modulo, opcao) {
    return jQuery.cookie(modulo, opcao, paramCookie);
}

function getParametroCookie(parametro, sevazio) {
    var retorno = jQuery.cookie(parametro);
    if (retorno == '' || retorno == undefined) {
        retorno = sevazio;
    }
    return retorno;
}
function setParametroCookie(parametro, valor) {
    return jQuery.cookie(parametro, valor);
}

//tooltip placement on right or left
function tooltip_placement(context, source) {
    var $source = $(source);
    var $parent = $source.closest('table');
    var off1 = $parent.offset();
    var w1 = $parent.width();

    var off2 = $source.offset();
    //var w2 = $source.width();

    if (parseInt(off2.left) < parseInt(off1.left) + parseInt(w1 / 2))
        return 'right';
    return 'left';
}

function formatarNota(nota) {
    var retorno = nota;
//    if (parseInt(nota) > 0 && parseInt(nota) < 100) {
//        retorno = (parseInt(nota) / 10).toString();
//        retorno = retorno.replace(".", ",");
//    } else if (parseInt(nota) == 100) {
//        retorno = "10";
//    }
    return retorno;
}
function recolherMenu() {
    jQuery("#sidebar").addClass("menu-min");
}
function espandirMenu() {
    jQuery("#sidebar").removeClass("menu-min");
}
function jsonConcat(o1, o2) {
    for (var key in o2) {
        o1[key] = o2[key];
    }
    return o1;
}
function isIframe() {
    if (window.location != window.parent.location) {
        jQuery('head').append('<link rel="stylesheet" type="text/css" href="' + URL_SYS_TEMA + 'css/iframe.css">');
        return true;
    } else {
        return false;
    }
}
function verListaSucessosErros() {
    jQuery(".listaSucessosErros").toggle("fast");
}