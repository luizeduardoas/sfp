// Tela de carregamento (preload): bloqueia a tela enquanto a página/ação carrega
var SFPCarga = {
    cont: 0,
    mostrar: function () {
        SFPCarga.cont++;
        var el = document.getElementById('sfp-carga');
        if (el) el.classList.remove('oculto');
    },
    esconder: function (forcar) {
        SFPCarga.cont = forcar ? 0 : Math.max(0, SFPCarga.cont - 1);
        if (SFPCarga.cont > 0) return;
        var el = document.getElementById('sfp-carga');
        if (el) el.classList.add('oculto');
        // remove também o aviso antigo do tema jogo, se existir
        jQuery('body > div.__preloader').remove();
    }
};
// chamada pelo <body onLoad="carregado()"> do cabeçalho
function carregado() {
    SFPCarga.esconder(true);
}
window.addEventListener('pageshow', function () { SFPCarga.esconder(true); });
// segurança: nunca deixa a tela travada
setTimeout(function () { SFPCarga.esconder(true); }, 20000);
jQuery(document).on('click', 'a[href]', function (e) {
    var a = this, h = a.getAttribute('href') || '';
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.which > 1 || e.isDefaultPrevented()) return;
    if (h === '' || h.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(h)) return;
    if (a.target && a.target !== '_self') return;
    if (a.hasAttribute('download') || jQuery(a).is('[data-toggle],[data-sem-carga]')) return;
    if (a.hostname && a.hostname !== location.hostname) return;
    SFPCarga.mostrar();
});
// Tema Simulador: comportamentos comuns da área Operador/Responsável
jQuery(document).ready(function () {
    // menu do usuário (abre e fecha)
    jQuery(document).on('click', '.painel-topo .usuario', function (e) {
        if (jQuery(e.target).closest('.menu-usuario a').length) return;
        e.stopPropagation();
        jQuery('.painel-topo .grupo').removeClass('aberto');
        jQuery(this).toggleClass('aberto');
    });
    // submenu "Gestão"
    jQuery(document).on('click', '.painel-topo .grupo > .grupo-titulo', function (e) {
        e.preventDefault();
        e.stopPropagation();
        jQuery('.painel-topo .usuario').removeClass('aberto');
        jQuery(this).parent().toggleClass('aberto');
    });
    // menu no celular
    jQuery(document).on('click', '.painel-topo .menu-toggle', function (e) {
        e.stopPropagation();
        jQuery('#menu-principal').toggleClass('aberto');
    });
    jQuery(document).on('click', function (e) {
        if (jQuery(e.target).closest('.painel-topo .grupo-itens').length) return;
        jQuery('.painel-topo .usuario, .painel-topo .grupo').removeClass('aberto');
    });
    jQuery(document).on('keydown', function (e) {
        if (e.which === 27) jQuery('.painel-topo .usuario, .painel-topo .grupo').removeClass('aberto');
    });
});
