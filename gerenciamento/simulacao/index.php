<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("SIMULACAO");
GF::import(array("simulacao"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamento >> Simulações", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Gerenciamento >> Simulações", true);
$header->addMenu("SIMULACAO", "Listagem de Simulações", "Visualize, insira, altere e exclua as Simulações do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$mysql = new GDbMysql();
$opt_cas_var_titulo = $mysql->executeCombo("SELECT cas_int_codigo, CONCAT(LPAD(cas_int_codigo, 3, '0'), ' - ', SUBSTRING(cas_var_titulo, 1, 100), '...') FROM caso ORDER BY cas_var_titulo;");
$opt_usu_var_nome = $mysql->executeCombo("SELECT usu_int_codigo, usu_var_nome FROM usuario WHERE usu_int_codigo IN (SELECT usu_int_codigo FROM simulacao WHERE usu_int_codigo IS NOT NULL) ORDER BY usu_var_nome;");
$opt_est_var_descricao = $mysql->executeCombo("SELECT est_cha_sigla, est_var_descricao FROM estado ORDER BY est_var_descricao;");


$form = new GForm();

$html = '';
// <editor-fold desc="Lista">
$filtro = '';
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_caso", array("-1" => "Todos") + $opt_cas_var_titulo, buscarCookie("filtro_caso", "-1"), "Caso:", array("class" => "chosen-select"), false, false, false) . '</div>';
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_usuario", array("-1" => "Todos") + $opt_usu_var_nome, buscarCookie("filtro_usuario", "-1"), "Usuário:", array("class" => "chosen-select"), false, false, false) . '</div>';
$filtro .= '<div class="filtroInline">' . $form->addSelect("filtro_estado", array("-1" => "Todos") + $opt_est_var_descricao, buscarCookie("filtro_estado", "-1"), "Estado:", array("class" => "chosen-select"), false, false, false) . '</div>';
$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Simulações',
    'id' => 'lista',
    'botaoNovo' => false,
    'filtro' => $filtro,
    'botaoNovoPermissao' => 'SIMULACAO_INS',
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
    array("titulo" => "Caso", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Usuário", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Empresa", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Estado", "largura" => "100px", "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Data e Hora", "largura" => "120px", "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Venda", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Prescrição", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "", "largura" => "60px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
    'filtro_caso', 'filtro_usuario', 'filtro_estado'
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'gerenciamento/simulacao/load.php', $filtros, $colunas, false, 25, false, true, false);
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
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>form/";
        });
        jQuery(".formFiltros select").change(function () {
            setParametroCookie('filtro_caso', jQuery('#filtro_caso').val());
            setParametroCookie('filtro_usuario', jQuery('#filtro_usuario').val());
            setParametroCookie('filtro_estado', jQuery('#filtro_estado').val());
            dt_dados.ajax.reload();
        });
    });

    function __alterar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>form/" + codigo + "/";
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>view/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir essa Simulação?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>exec.php", {acao: 'del', sim_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
