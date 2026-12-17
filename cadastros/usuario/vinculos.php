<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("USUARIO");
GSecurity::verificarPermissao("USUARIO_UPD");
GF::import(array("usuario", "usuarioVinculo"));

global $_id;
$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS . 'home/', 0);
$breadcrumb->add("Cadastros >> Usuários", URL_SYS . 'cadastros/usuario/', 1);
$breadcrumb->add("Visualização", URL_SYS . 'cadastros/usuario/view/' . (int) $_id, 2);
$breadcrumb->add("Vínculos", $_SERVER["REQUEST_URI"], 3);

$header = new GHeader("Vínculos do Usuário", true);
$header->addMenu("USUARIO", "Vínculos do Usuário", "Defina os perfis e as empresas desse usuário");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();

$html = '';
$usuario = new Usuario();
$usuario->setUsu_int_codigo(seVazioRetorneNulo($_id));
$usuarioDao = new UsuarioDao();
$usuario = $usuarioDao->selectById($usuario);
if (is_null($usuario->getUsu_var_nome())) {
    echo carregarPagina500();
    $arr_vinculos = $arr_perfis_vinculo = $arr_empresas_vinculo = array();
} else {
    $vinculoDao = new UsuarioVinculoDao();
    $arr_vinculos = $vinculoDao->selectByUsuario($usuario->getUsu_int_codigo());
    $arr_perfis_vinculo = array();
    $mysqlPef = new GDbMysql();
    $mysqlPef->execute("SELECT pef_int_codigo, pef_var_descricao, pef_cha_escopo FROM perfil WHERE pef_cha_status = 'A' ORDER BY pef_var_descricao");
    while ($mysqlPef->fetch()) {
        $arr_perfis_vinculo[] = array("id" => (int) $mysqlPef->res["pef_int_codigo"], "descricao" => $mysqlPef->res["pef_var_descricao"], "escopo" => $mysqlPef->res["pef_cha_escopo"]);
    }
    $mysqlPef->close();
    $arr_empresas_vinculo = array();
    $mysqlEmp = new GDbMysql();
    $mysqlEmp->execute("SELECT emp_int_codigo, emp_var_nome FROM empresa WHERE emp_cha_status = 'A' ORDER BY emp_var_nome");
    while ($mysqlEmp->fetch()) {
        $arr_empresas_vinculo[] = array("id" => (int) $mysqlEmp->res["emp_int_codigo"], "nome" => $mysqlEmp->res["emp_var_nome"]);
    }
    $mysqlEmp->close();

    $html .= gerarCabecalho(array('tipo' => 'box', 'titulo' => 'Vínculos do Usuário', 'id' => 'vinculos', 'col' => 8, 'fa' => 'link'));
    $html .= $form->open("form");
    $html .= '<input type="hidden" id="usu_int_codigo" value="' . $usuario->getUsu_int_codigo() . '"/>';
    $html .= '<div class="col-xs-12">';
    $html .= '<h4 class="header smaller lighter blue"><i class="ace-icon fa fa-user"></i> ' . htmlspecialchars($usuario->getUsu_var_nome(), ENT_QUOTES, 'UTF-8') . ' <small>' . htmlspecialchars($usuario->getUsu_var_identificador() ?? '', ENT_QUOTES, 'UTF-8') . '</small></h4>';
    $html .= '<p class="text-muted">Operador e Responsável sempre pertencem a uma empresa. Um usuário pode ter vários vínculos. Para trocar o perfil ou a empresa de um vínculo, remova-o e inclua outro.</p>';
    $html .= '<table class="table table-bordered table-condensed" style="border: 1px solid #e5e5e5;" id="tb_vinculos"><thead><tr><th style="width:35%">Perfil</th><th>Empresa</th><th style="width:140px">Status</th><th style="width:60px"></th></tr></thead><tbody></tbody></table>';
    $html .= '<button type="button" id="btn_add_vinculo" class="btn btn-sm btn-info mt-4"><i class="fa fa-plus"></i> Adicionar vínculo</button>';
    $html .= '<div class="space space-12"></div>';
    $html .= '</div><div class="clearfix"></div>';
    $html .= carregarBotoes(array("btn_salvar" => "Salvar", "btn_voltar" => "Voltar"));
    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 8));
    echo $html;
}
/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    var VINCULO_PERFIS = <?php echo json_encode($arr_perfis_vinculo, JSON_UNESCAPED_UNICODE); ?>;
    var VINCULO_EMPRESAS = <?php echo json_encode($arr_empresas_vinculo, JSON_UNESCAPED_UNICODE); ?>;
    var VINCULO_ATUAIS = <?php echo json_encode($arr_vinculos, JSON_UNESCAPED_UNICODE); ?>;
    var URL_VIEW = "<?php echo URL_SYS . 'cadastros/usuario/view/'; ?>" + jQuery("#usu_int_codigo").val();

    function escopoDoPerfil(id) {
        for (var i = 0; i < VINCULO_PERFIS.length; i++) {
            if (VINCULO_PERFIS[i].id == id)
                return VINCULO_PERFIS[i].escopo;
        }
        return 'G';
    }

    function adicionarLinhaVinculo(v) {
        var existente = v && v.usv_int_codigo > 0;
        var $tr = jQuery('<tr class="linha-vinculo"></tr>').attr('data-usv', existente ? v.usv_int_codigo : 0);

        var $pef = jQuery('<select class="form-control vin-perfil"></select>');
        $pef.append('<option value="">Selecione</option>');
        var achou = false;
        jQuery.each(VINCULO_PERFIS, function (i, p) {
            $pef.append(jQuery('<option></option>').val(p.id).text(p.descricao));
            if (v && v.pef_int_codigo == p.id)
                achou = true;
        });
        if (existente && !achou) {
            $pef.append(jQuery('<option></option>').val(v.pef_int_codigo).text(v.pef_var_descricao + ' (inativo)'));
        }
        if (v)
            $pef.val(v.pef_int_codigo);

        var $emp = jQuery('<select class="form-control vin-empresa"></select>');
        $emp.append('<option value="">Selecione</option>');
        var achouEmp = false;
        jQuery.each(VINCULO_EMPRESAS, function (i, e) {
            $emp.append(jQuery('<option></option>').val(e.id).text(e.nome));
            if (v && v.emp_int_codigo == e.id)
                achouEmp = true;
        });
        if (existente && v.emp_int_codigo && !achouEmp) {
            $emp.append(jQuery('<option></option>').val(v.emp_int_codigo).text(v.emp_var_nome + ' (inativa)'));
        }
        if (v && v.emp_int_codigo)
            $emp.val(v.emp_int_codigo);

        var $sta = jQuery('<select class="form-control vin-status"><option value="A">Ativo</option><option value="I">Inativo</option></select>');
        if (v)
            $sta.val(v.usv_cha_status);
        var $rem = jQuery('<a class="red __pointer" title="Remover vínculo"><i class="ace-icon fa fa-trash-o bigger-130"></i></a>');
        $rem.click(function () {
            $tr.remove();
        });

        if (existente) {
            $pef.prop('disabled', true);
            $emp.prop('disabled', true);
        }
        $pef.change(function () {
            atualizarEmpresaVisivel($tr);
        });

        jQuery('<td></td>').append($pef).appendTo($tr);
        jQuery('<td></td>').append($emp).append('<span class="vin-sem-empresa text-muted" style="display:none">Sem empresa (perfil global)</span>').appendTo($tr);
        jQuery('<td></td>').append($sta).appendTo($tr);
        jQuery('<td class="center"></td>').append($rem).appendTo($tr);
        jQuery('#tb_vinculos tbody').append($tr);
        atualizarEmpresaVisivel($tr);
    }

    function atualizarEmpresaVisivel($tr) {
        var pef = $tr.find('.vin-perfil').val();
        var escopoE = pef != '' && escopoDoPerfil(pef) == 'E';
        var $emp = $tr.find('.vin-empresa');
        if (pef == '' || escopoE) {
            $emp.show();
            $tr.find('.vin-sem-empresa').hide();
        } else {
            $emp.hide().val('');
            $tr.find('.vin-sem-empresa').show();
        }
    }

    function serializarVinculos() {
        var lista = [];
        jQuery('#tb_vinculos tbody tr.linha-vinculo').each(function () {
            var $tr = jQuery(this);
            lista.push({
                usv_int_codigo: parseInt($tr.attr('data-usv'), 10) || 0,
                pef_int_codigo: $tr.find('.vin-perfil').val(),
                emp_int_codigo: $tr.find('.vin-empresa').val(),
                usv_cha_status: $tr.find('.vin-status').val()
            });
        });
        return JSON.stringify(lista);
    }

    jQuery(document).ready(function () {
        jQuery.each(VINCULO_ATUAIS, function (i, v) {
            adicionarLinhaVinculo(v);
        });
        jQuery('#btn_add_vinculo').click(function () {
            adicionarLinhaVinculo(null);
        });
        jQuery('#btn_salvar').click(function () {
            jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/usuario/'; ?>exec.php", {acao: 'vinculos', usu_int_codigo: jQuery("#usu_int_codigo").val(), vinculos: serializarVinculos()}, "jQuery.gDisplay.loadStart('HTML'); window.location.reload();", "");
        });
        jQuery('#btn_voltar').click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = URL_VIEW;
        });
    });
</script>
