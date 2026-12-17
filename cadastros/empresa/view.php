<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("EMPRESA");
GF::import(array("empresa"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Cadastros >> Empresas", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Cadastros >> Empresas", true);
$header->addMenu("EMPRESA", "Visualização de Empresa", "Visualize as informações dessa Empresa do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$empresa = new Empresa();
$empresa->setEmp_int_codigo($_id);
$empresaDao = new EmpresaDao();
$empresa = $empresaDao->selectById($empresa);
if (is_null($empresa->getEmp_var_nome())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Empresa',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "emp_int_codigo", false, array("value" => $empresa->getEmp_int_codigo()));
    $arr = array();
    $arr['Código'] = formataDadoVazio($empresa->getEmp_int_codigo());
    $arr['Razão social'] = formataDadoVazio($empresa->getEmp_var_razao_social());
    $arr['Nome fantasia'] = formataDadoVazio($empresa->getEmp_var_nome());
    $arr['Marca'] = '<img src="' . urlMarcaEmpresa($empresa->getEmp_var_marca()) . '" alt="Marca" style="max-width:400px;max-height:120px;">';
    $arr['CNPJ'] = formataDadoVazio($empresa->getEmp_var_cnpj());
    $arr['UF'] = formataDadoVazio($empresa->getEst_cha_sigla());
    $arr['Status'] = '<span class="label label-sm label-' . labelStatus($empresa->getEmp_cha_status()) . '  label-white middle">' . $empresa->getEmp_cha_status_format() . '</span>';
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("EMPRESA_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("EMPRESA_DEL", false)) {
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
            window.location.href = "<?php echo URL_SYS . 'cadastros/empresa/'; ?>form/" + jQuery("#emp_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir essa empresa?", "__calbackExcluir('" + jQuery("#emp_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'cadastros/empresa/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'cadastros/empresa/'; ?>exec.php", {acao: 'del', emp_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'cadastros/empresa/'; ?>';", "");
    }
</script>
