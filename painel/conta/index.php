<?php
require_once(__DIR__ . "/../guard.php");
require_once(__DIR__ . "/../lib.php");

$usuario = getUsuarioSessao();
$fotoArq = basename((string) $usuario->getUsu_var_foto(false));
$temFoto = ($fotoArq != '' && file_exists(ROOT_UPLOAD . 'usuario/' . $fotoArq));
$partesNome = preg_split('/\s+/', trim($usuario->getUsu_var_nome()));
$iniciais = mb_strtoupper(mb_substr($partesNome[0], 0, 1, 'UTF-8') . (count($partesNome) > 1 ? mb_substr(end($partesNome), 0, 1, 'UTF-8') : ''), 'UTF-8');
$header = new GHeaderPainel('Minha conta');
$header->show();
?>
<div class="painel-trilha"><a href="<?php echo URL_SYS; ?>painel/">Início</a><span class="sep">›</span><span class="atual">Minha conta</span></div>
<h1 class="painel-titulo">Meus dados</h1>
<p class="painel-subtitulo">Atualize seu nome, e-mail e foto e altere sua senha. O CPF não pode ser alterado.</p>
<div id="sfp-aviso"></div>

<div class="painel-grade g2" style="align-items:start">
    <section class="painel-bloco">
        <h2>Meus dados</h2>
        <div class="painel-foto">
            <div class="previa" id="foto-previa"><?php echo $temFoto ? '<img src="' . ph(URL_UPLOAD . 'usuario/' . rawurlencode($fotoArq)) . '" alt="">' : ph($iniciais); ?></div>
            <div class="acoes">
                <label class="painel-btn secundario" for="c-foto"><i class="uil uil-camera"></i> Escolher foto</label>
                <input type="file" id="c-foto" accept="image/png,image/jpeg,image/gif" style="display:none">
                <span>JPG, PNG ou GIF.</span>
                <a id="foto-remover" style="<?php echo $temFoto ? '' : 'display:none'; ?>"><i class="uil uil-trash-alt"></i> Remover foto</a>
            </div>
        </div>
        <div class="painel-campo"><label for="c-nome">Nome</label><input id="c-nome" maxlength="50" value="<?php echo ph($usuario->getUsu_var_nome()); ?>"></div>
        <div class="painel-campo"><label for="c-email">E-mail</label><input id="c-email" maxlength="100" value="<?php echo ph($usuario->getUsu_var_email()); ?>"></div>
        <div class="painel-campo"><label>CPF</label><input value="<?php echo ph($usuario->getUsu_var_identificador()); ?>" readonly></div>
        <button type="button" id="btn-dados" class="painel-btn">Salvar dados</button>
    </section>
    <section class="painel-bloco">
        <h2>Alterar senha</h2>
        <div class="painel-campo"><label for="s-atual">Senha atual</label><input id="s-atual" type="password" maxlength="20" autocomplete="off"></div>
        <div class="painel-campo"><label for="s-nova">Senha nova</label><input id="s-nova" type="password" maxlength="20" autocomplete="off"></div>
        <div class="painel-campo"><label for="s-conf">Repita a senha nova</label><input id="s-conf" type="password" maxlength="20" autocomplete="off"></div>
        <button type="button" id="btn-senha" class="painel-btn">Alterar senha</button>
    </section>
</div>
<?php
$footer = new GFooterPainel();
$footer->addScript(URL_SYS_TEMA_SIMULADOR . 'js/simulador.js?' . filemtime(ROOT_SYS_TEMA_SIMULADOR . 'js/simulador.js'));
$footer->addText('<script>window.SFP_URL = "' . URL_SYS . '"; window.SFP_FOTO = ' . json_encode($usuario->getUsu_var_foto(false)) . '; window.SFP_CPF = ' . json_encode($usuario->getUsu_var_identificador()) . '; window.SFP_INICIAIS = ' . json_encode($iniciais) . ';</script>');
$footer->addText(<<<'JS'
<script>
jQuery(function () {
    function enviar(url, dados, depois) {
        jQuery.post(url, dados, null, 'json').done(function (r) {
            if (r && r.status) { SFP.sucesso(r.msg || 'Salvo com sucesso.'); if (depois) depois(); }
            else { SFP.erro(r && r.msg ? r.msg : 'Não foi possível concluir.'); }
        }).fail(function () { SFP.erro('Falha de comunicação com o servidor.'); });
    }
    var removerFoto = false;
    jQuery('#c-foto').on('change', function () {
        var f = this.files[0];
        if (!f) return;
        removerFoto = false;
        var rd = new FileReader();
        rd.onload = function (e) { jQuery('#foto-previa').html('<img alt="">').find('img').attr('src', e.target.result); jQuery('#foto-remover').show(); };
        rd.readAsDataURL(f);
    });
    jQuery('#foto-remover').on('click', function () {
        removerFoto = true;
        jQuery('#c-foto').val('');
        jQuery('#foto-previa').text(window.SFP_INICIAIS);
        jQuery(this).hide();
    });
    jQuery('#btn-dados').on('click', function () {
        var email = jQuery.trim(jQuery('#c-email').val());
        if (jQuery.trim(jQuery('#c-nome').val()).length < 3) { SFP.erro('Informe seu nome.'); return; }
        if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) { SFP.erro('Informe um e-mail válido.'); return; }
        var fd = new FormData();
        fd.append('acao', 'meusDados');
        fd.append('usu_var_nome', jQuery('#c-nome').val());
        fd.append('usu_var_email', email);
        fd.append('usu_var_identificador', window.SFP_CPF);
        fd.append('atual', removerFoto ? '' : window.SFP_FOTO);
        var f = jQuery('#c-foto')[0].files[0];
        if (f && !removerFoto) fd.append('usu_var_foto', f);
        jQuery.ajax({url: window.SFP_URL + 'minhaconta/meusdados/exec.php', type: 'POST', data: fd, processData: false, contentType: false, dataType: 'json'})
            .done(function (r) {
                if (r && r.status) { SFP.sucesso(r.msg || 'Dados salvos.'); setTimeout(function () { location.reload(); }, 800); }
                else { SFP.erro(r && r.msg ? r.msg : 'Não foi possível concluir.'); }
            }).fail(function () { SFP.erro('Falha de comunicação com o servidor.'); });
    });
    jQuery('#btn-senha').on('click', function () {
        var nova = jQuery('#s-nova').val();
        if (!jQuery('#s-atual').val() || !nova) { SFP.erro('Informe a senha atual e a nova senha.'); return; }
        if (nova !== jQuery('#s-conf').val()) { SFP.erro('A confirmação não confere com a senha nova.'); return; }
        enviar(window.SFP_URL + 'inc/exe/usuario.php', {acao: 'alterarSenha', usu_var_senha: jQuery('#s-atual').val(), usu_var_senha_new: nova}, function () { jQuery('#s-atual,#s-nova,#s-conf').val(''); });
    });
});
</script>
JS
);
$footer->show();
?>
