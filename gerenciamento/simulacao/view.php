<?php
global $genesis;
if (is_null($genesis))
    require_once(__DIR__ . "/../../inc/global.php");

GSecurity::verificarPermissao("SIMULACAO");
GF::import(array("simulacao", "caso", "usuario", "empresa", "estado"));

$breadcrumb = new Breadcrumb();
$breadcrumb->add("Início", URL_SYS, 0);
$breadcrumb->add("Gerenciamento >> Simulações", $_SERVER["REQUEST_URI"], 1);

$header = new GHeader("Gerenciamento >> Simulações", true);
$header->addMenu("SIMULACAO", "Visualização de Simulações", "Visualize as informações dessa Simulacao do sistema");
$header->show(false, $breadcrumb);
/* -------------------------------------------------------------------------- */

$form = new GForm();
$html = '';

global $_id;
$simulacao = new Simulacao();
$simulacao->setSim_int_codigo($_id);
$simulacaoDao = new SimulacaoDao();
$simulacao = $simulacaoDao->selectById($simulacao);
if (is_null($simulacao->getSim_dti_criacao())) {
    echo carregarPagina500();
} else {
    $html .= gerarCabecalho(array(
        'tipo' => 'box',
        'titulo' => 'Visualização de Simulação',
        'id' => 'visualizacao',
        'col' => 10,
        'fa' => 'eye'
    ));
    $html .= $form->open("form");
    $html .= $form->addInput("hidden", "sim_int_codigo", false, array("value" => $simulacao->getSim_int_codigo()));
    $arr = array();
    $arr['Código'] = formataDadoVazio($simulacao->getSim_int_codigo());
    if (GSecurity::verificarPermissao("CASO", false))
        $arr['Caso'] = '<a data-toggle="tooltip" title="Visualizar Caso" href="' . URL_SYS . 'gerenciamento/caso/view/' . $simulacao->getCaso()->getCas_int_codigo() . '">' . $simulacao->getCaso()->getDescricao(true) . '</a>';
    else
        $arr['Caso'] = $simulacao->getCaso()->getDescricao(true);
    if (GSecurity::verificarPermissao("USUARIO", false))
        $arr['Usuário'] = '<a data-toggle="tooltip" title="Visualizar Usuário" href="' . URL_SYS . 'cadastros/usuario/view/' . $simulacao->getUsuario()->getUsu_int_codigo() . '">' . $simulacao->getUsuario()->getDescricao() . '</a>';
    else
        $arr['Usuário'] = $simulacao->getUsuario()->getDescricao();
    if (is_null($simulacao->getEmpresa()->getEmp_int_codigo()))
        $arr['Empresa'] = '-';
    else if (GSecurity::verificarPermissao("EMPRESA", false))
        $arr['Empresa'] = '<a data-toggle="tooltip" title="Visualizar Empresa" href="' . URL_SYS . 'cadastros/empresa/view/' . $simulacao->getEmpresa()->getEmp_int_codigo() . '">' . $simulacao->getEmpresa()->getDescricao() . '</a>';
    else
        $arr['Empresa'] = $simulacao->getEmpresa()->getDescricao();
    if (GSecurity::verificarPermissao("ESTADO", false))
        $arr['Estado'] = '<a data-toggle="tooltip" title="Visualizar Estado" href="' . URL_SYS . 'cadastros/estado/view/' . $simulacao->getEstado()->getEst_cha_sigla() . '">' . $simulacao->getEstado()->getDescricao() . '</a>';
    else
        $arr['Estado'] = $simulacao->getEstado()->getDescricao();
    if (GSecurity::verificarPermissao("MEDICO", false))
        $arr['Médico'] = '<a data-toggle="tooltip" title="Visualizar Médico" href="' . URL_SYS . 'cadastros/medico/view/' . $simulacao->getMedico()->getMed_int_codigo() . '">' . $simulacao->getMedico()->getDescricao() . '</a>';
    else
        $arr['Médico'] = $simulacao->getMedico()->getDescricao();
    if (GSecurity::verificarPermissao("PACIENTE", false))
        $arr['Paciente'] = '<a data-toggle="tooltip" title="Visualizar Paciente" href="' . URL_SYS . 'cadastros/paciente/view/' . $simulacao->getPaciente()->getPac_int_codigo() . '">' . $simulacao->getPaciente()->getDescricao() . '</a>';
    else
        $arr['Paciente'] = $simulacao->getPaciente()->getDescricao();
    $arr['Data e Hora'] = formataDadoVazio($simulacao->getSim_dti_criacao_format());
    $arr['Data de Venda'] = formataDadoVazio($simulacao->getSim_dat_venda_format());
    $arr['Data de Prescrição'] = formataDadoVazio($simulacao->getSim_dat_prescricao_format());
    $html .= gerarCamposVisualizacao($arr);
    $arrayBotoes = array();
    $arrayBotoes["btn_todos"] = "Ver Todos";
    if (GSecurity::verificarPermissao("SIMULACAO_UPD", false)) {
        $arrayBotoes["btn_alterar"] = "Alterar";
    }
    if (GSecurity::verificarPermissao("SIMULACAO_DEL", false)) {
        $arrayBotoes["btn_excluir"] = "Excluir";
    }
    $arrayBotoes["btn_voltar"] = "Voltar";

    $html .= carregarBotoes($arrayBotoes);
    $html .= $form->close();
    $html .= gerarRodape(array('tipo' => 'box', 'col' => 10));

    $html .= '<div class="col-xs-12"><div class="hr hr-18 dotted hr-double"></div></div>';

    $html .= gerarCabecalho(array(
        'tipo' => 'full',
        'titulo' => 'Medicamentos',
        'id' => 'lista',
        'botaoNovo' => false
    ));
    $colunas = array(
        array("titulo" => "Código", "largura" => false, "ordem" => false, "visivel" => false, "classe" => "left"),
        array("titulo" => "EAN", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "Nome", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "Princípio Ativo", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "Apresentação", "largura" => false, "ordem" => false, "visivel" => false, "classe" => "left"),
        array("titulo" => "Participa", "largura" => false, "ordem" => false, "visivel" => false, "classe" => "left"),
        array("titulo" => "Contém", "largura" => false, "ordem" => false, "visivel" => false, "classe" => "left"),
        array("titulo" => "QTD", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "Posologia", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "V.R.", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "V.V.", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "V.M.", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "Taxa", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "Status", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "V.MS.", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "V.C.", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "Cod. Auto.", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "Retorno", "largura" => false, "ordem" => false, "visivel" => true, "classe" => "left"),
        array("titulo" => "", "largura" => "30px", "ordem" => false, "visivel" => true, "classe" => "center")
    );
    $filtros = array(
        "sim_int_codigo"
    );
    $html .= getTableDataServerSide("dt_dados", URL_SYS . 'gerenciamento/simulacao/loadMedicamentos.php', $filtros, $colunas, false, 25, false, true, false);
    $html .= carregarLegenda(array("V.R." => "Valor de Referência", "V.V." => "Valor de Venda", "V.M." => "Valor Máximo", "V.MS." => "Valor do Ministério da Saúde", "V.C." => "Valor do Cliente", "Cód. Auto." => "Código de Autorização"));
    $html .= gerarRodape(array('tipo' => 'full'));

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
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>form/" + jQuery("#sim_int_codigo").val() + "/";
        });
        jQuery("#btn_excluir").click(function () {
            jQuery.gDisplay.showYN("Deseja realmente excluir essa simulação?", "__calbackExcluir('" + jQuery("#sim_int_codigo").val() + "');");
        });
        jQuery("#btn_todos").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.location.href = "<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>";
        });
        jQuery("#btn_voltar").click(function () {
            jQuery.gDisplay.loadStart('HTML');
            window.history.back();
        });
    });
    function __calbackExcluir(codigo) {
        jQuery.gAjax.exec("<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>exec.php", {acao: 'del', sim_int_codigo: codigo}, "jQuery.gDisplay.loadStart('HTML'); window.location.href = '<?php echo URL_SYS . 'gerenciamento/simulacao/'; ?>';", "");
    }
    function __visualizar(sim_int_codigo, med_int_codigo) {
        jQuery.gDisplay.loadStart('HTML');
        window.location.href = "<?php echo URL_SYS . 'gerenciamento/simulacao/medicamento/'; ?>view/" + sim_int_codigo + "/" + med_int_codigo + "/";
    }
</script>
