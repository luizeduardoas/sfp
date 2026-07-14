<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");
GSecurity::verificarPermissao("EMAIL");
GF::import(array("emailForm"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Comunicação >> Emails", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Comunicação >> Emails", true);
$header->addMenu("EMAIL", "Listagem de Emails", "Visualize, insira, altere e exclua os Emails do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */


$form = new GForm();

global $__arrayStatusEmail;
$html = '';
// <editor-fold desc="Lista">
$filtro = '';
$filtro .= $form->addSelect("filtro_status", array("-1" => "Todos") + $__arrayStatusEmail, "-1", "Status:", false, false, false, false);

$html .= gerarCabecalho(array(
    'tipo' => 'full',
    'titulo' => 'Listagem de Emails',
    'id' => 'lista',
    'botaoNovo' => false,
    'botaoAtualizar' => true,
    'filtro' => $filtro
        ));
$colunas = array(
    array("titulo" => "Código", "largura" => "80px", "ordem" => true, "visivel" => false, "classe" => "center"),
    array("titulo" => "Data de Envio", "largura" =>  "130px", "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Nome", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Email", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Assunto", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Contatos", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
//    array("titulo" => "Mensagem", "largura" => false, "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "Status", "largura" => "80px", "ordem" => true, "visivel" => true, "classe" => "left"),
    array("titulo" => "", "largura" => "80px", "ordem" => false, "visivel" => true, "classe" => "center")
);
$filtros = array(
    'filtro_status'
);
$html .= getTableDataServerSide("dt_dados", URL_SYS . 'comunicacao/email/load.php', $filtros, $colunas, false);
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
        jQuery(".formFiltros select").change(function () {
            dt_dados.ajax.reload();
        });
        
        jQuery("#btn_atualizar").click(function () {
            dt_dados.ajax.reload();
        });
    });

    function __naoLida(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'comunicacao/email/'; ?>exec.php", {acao: 'naolida', ema_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
    
    function __lida(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'comunicacao/email/'; ?>exec.php", {acao: 'lida', ema_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }

    function __visualizar(codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'comunicacao/email/'; ?>view/" + codigo + "/";
    }

    function __excluir(codigo) {
        jQuery.gDisplay.showYN("Deseja realmente excluir esse Email?", "__calbackExcluir('" + codigo + "');");
    }
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'comunicacao/email/'; ?>exec.php", {acao: 'del', ema_int_codigo: codigo}, "dt_dados.ajax.reload();", "");
    }
</script>
