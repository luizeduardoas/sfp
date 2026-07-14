<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("ALUNO");
GF::import(array("aluno", "usuario", "estado"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Alunos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Alunos", true);
$header->addMenu("ALUNO", "Visualização de Alunos", "Visualize as informações desse Aluno do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$aluno = new Aluno();
$aluno->setAlu_int_codigo($_id);
$alunoDao = new AlunoDao();
$aluno = $alunoDao->selectById($aluno);
if (is_null($aluno->getAlu_var_nome())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Aluno',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "alu_int_codigo", false, array("value" => $aluno->getAlu_int_codigo()));
    $arr = array();
    $arr['Código'] = formataDadoVazio($aluno->getAlu_int_codigo());
    if (GSecurity::verificarPermissao("USUARIO", false))
        $arr['Usuário'] = '<a data-toggle="tooltip" title="Visualizar Usuário" href="' . URL_SYS . 'cadastros/usuario/view/' . $aluno->getUsuario()->getUsu_int_codigo() . '">' . $aluno->getUsuario()->getDescricao() . '</a>';
    else
        $arr['Usuário'] = $aluno->getUsuario()->getDescricao();
    $arr['Usuário AVA'] = formataDadoVazio($aluno->getUse_int_codigo());
    $arr['Nome'] = formataDadoVazio($aluno->getAlu_var_nome());
    if (GSecurity::verificarPermissao("ESTADO", false))
        $arr['Estado'] = '<a data-toggle="tooltip" title="Visualizar Estado" href="' . URL_SYS . 'cadastros/estado/view/' . $aluno->getEstado()->getEst_cha_sigla() . '">' . $aluno->getEstado()->getDescricao() . '</a>';
    else
        $arr['Estado'] = $aluno->getEstado()->getDescricao();
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("ALUNO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("ALUNO_DEL", false)) {
        $arrayBotoes["btn_excluir"] = "Excluir";
    }
    $arrayBotoes["btn_voltar"] = "Voltar";

    $html .= carregarBotoes($arrayBotoes);
    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    echo $html;
}


/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("#btn_alterar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/aluno/'; ?>form/" + jQuery("#alu_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir esse aluno?", "__calbackExcluir('" + jQuery("#alu_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/aluno/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/aluno/'; ?>exec.php", {acao: 'del', alu_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/aluno/'; ?>';", "");
    }
</script>
