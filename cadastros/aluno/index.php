<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("ALUNO");
GF::import(array("aluno"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Alunos", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Alunos", true);
$header->addMenu("ALUNO", "Listagem de Alunos", "Visualize, insira, altere e exclua os Alunos do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */
$mysql = new GDbMysql();
$opt_usu_var_identificador = $mysql->executeCombo("SELECT usu_int_codigo, usu_var_identificador FROM usuario ORDER BY usu_var_identificador;");
$mysql = new GDbMysql();
$opt_est_var_descricao = $mysql->executeCombo("SELECT est_cha_sigla, est_var_descricao FROM estado ORDER BY est_var_descricao;");


$form = new GForm();

$html = '';
// <editor-fold desc="Lista">
$filtro = '';
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_estado", array("-1" => "Todos") + $opt_est_var_descricao, buscarCookie("filtro_estado", "-1"), "Estado:", array("class" => "chosen-select"), false, false, false) . '</div>';

$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Alunos',
    'id' => 'lista',
    'botaoNovo' => true,
    'filtro' => $filtro,
    'botaoNovoPermissao' => 'ALUNO_INS',
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
array("titulo" => "Usuário", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
array("titulo" => "Usuário AVA", "largura" => false, "ordem" => true, "visivel" => false, "classe" => "left"),
array("titulo" => "Nome", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
array("titulo" => "Estado", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
array("titulo" => "", "largura" => "80px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
'filtro_estado'
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'cadastros/aluno/load.php', $filtros, $colunas, false, 25, false, true, false);
$html .= gerarRodape(array('tipo' => 'full'));
// </editor-fold>
echo $html;

/* -------------------------------------------------------------------------- */
$footer = new GFooter();
$footer->show();
?>

<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery('.chosen-select').chosen(paramChosenInline);
        jQuery("#btn_novo").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/aluno/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {
           setParametroCookie('filtro_estado', jQuery('#filtro_estado').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/aluno/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'cadastros/aluno/'; ?>view/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Aluno?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/aluno/'; ?>exec.php", {acao: 'del', alu_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
