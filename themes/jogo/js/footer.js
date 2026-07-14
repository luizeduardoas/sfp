$(document).ready(function () {

    // copiar
    var clipboard = new ClipboardJS('.copiar');

    // toast
    $('.copiar').click(function () {
        var valor = $(this).attr('data-clipboard-text');

        // mensagem
        $.toast({
            heading: "Copiado",
            text: valor,
            icon: false,
            showHideTransition: 'fade',
            allowToastClose: true,
            hideAfter: 3000,
            stack: 5,
            position: 'bottom-left',
            textAlign: 'left',
            loader: true,
            loaderBg: '#1BBC9B'
        });
    });


    // validacao
    var $formSimulacao = $("#formSimulacao");

    $formSimulacao.validate({
        ignore: [],

        // regras
        rules: {
            cp_dt_dataPrescricao: {required: true},
            cp_pc_cpf: {required: true},
            cp_md_crm: {required: true},
            cp_md_uf: {required: true},
            cp_mdc_qtdCaixas: {required: true, min: 1},
            cp_mdc_posologia: {required: true, min: 1},
            cp_mdc_preco: {required: true, min: 1},
        },

        // mensagens
        messages: {
            cp_dt_dataPrescricao: {required: "Obrigatório"},
            cp_pc_cpf: {required: "Obrigatório"},
            cp_md_crm: {required: "Obrigatório"},
            cp_md_uf: {required: "Obrigatório"},
            cp_mdc_qtdCaixas: {required: "Obrigatório", min: "Mínimo: 1"},
            cp_mdc_posologia: {required: "Obrigatório", min: "Mínimo: 1"},
            cp_mdc_preco: {required: "Obrigatório", min: "Mínimo: 1"},
        },

        // erros
        highlight: function (element) {
            $(element).addClass('temErro');
        },
        unhighlight: function (element) {
            $(element).removeClass('temErro');
        },
        errorElement: 'span', errorClass: 'erro animated shake',
        errorPlacement: function (error, element) {
            //error.insertAfter(element);

            // form-group
            if (element.closest('.form-group')) {
                //error.insertAfter( element.closest('.form-group') );
                element.closest('.form-group').append(error);
            }
        },

        // tudo "ok"
        submitHandler: function (form) {
            // janela
            /*
             var $confirmar = $.confirm({
             // config
             title: 'Contatos',
             columnClass: 'medium', theme: 'crushme',
             
             // conteudo
             content: function() {
             var j = this;
             
             return $.ajax({
             url: 'e-mail/contatos/enviar.php',
             dataType: 'JSON',
             method: 'POST',
             
             data:{
             "nome": $("#cp_nome").val(), 
             "email": $("#cp_email").val(), 
             "mensagem": $("#cp_msg").val()
             }                                             
             })
             .done(function (respota) {
             // enviado
             j.setTitle(respota.titulo);
             j.setContent(respota.msg);
             
             // botao
             j.buttons.ok.show();
             })
             .fail(function(){
             // ops
             j.setTitle("Ops...");
             j.setContent("Aconteceu algo errado.");
             j.buttons.ok.show();
             });
             },
             
             // botoes
             buttons: {
             ok: {
             text: 'Ok',
             isHidden: true,
             action: function () {
             // resetar form
             $formSimulacao[0].reset();
             }
             }
             }
             });
             */
        }
    });
});