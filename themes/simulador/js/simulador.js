// Simulador (Operador/Responsável): funções comuns das telas de simulação
var SFP = {
    url: '',
    post: function (acao, dados, ok, falha) {
        dados = dados || {};
        dados.acao = acao;
        SFPCarga.mostrar();
        jQuery.ajax({url: SFP.url + 'painel/exec.php', type: 'POST', data: dados, dataType: 'json'})
                .always(function () { SFPCarga.esconder(); })
                .done(function (r) {
                    if (r && r.status) {
                        if (ok) ok(r);
                    } else {
                        SFP.erro((r && r.msg) ? r.msg : 'Não foi possível concluir a operação.');
                        if (falha) falha(r);
                    }
                })
                .fail(function (xhr) {
                    var det = (xhr && xhr.responseText) ? jQuery('<div>').html(xhr.responseText).text().replace(/\s+/g, ' ').substring(0, 300) : '';
                    SFP.erro('Falha de comunicação com o servidor. Tente novamente.' + (det ? ' Detalhe: ' + det : ''));
                    if (falha) falha(null);
                });
    },
    erro: function (msg) {
        var el = jQuery('#sfp-aviso');
        if (!el.length) {
            alert(msg);
            return;
        }
        el.text(msg).removeClass('ok').addClass('erro').show();
        jQuery('html,body').animate({scrollTop: el.offset().top - 90}, 200);
    },
    sucesso: function (msg) {
        jQuery('#sfp-aviso').text(msg).removeClass('erro').addClass('ok').show().delay(2500).fadeOut();
    },
    esc: function (t) {
        return jQuery('<div>').text(t == null ? '' : t).html();
    },
    // desenha a tabela de medicamentos incluídos (#sfp-itens) e atualiza o resumo
    renderItens: function (r) {
        var corpo = '';
        if (!r.itens.length) {
            corpo = '<tr><td colspan="6" style="text-align:center;color:#5B6B70;padding:24px 0">Nenhum medicamento incluído ainda.</td></tr>';
        }
        jQuery.each(r.itens, function (i, it) {
            corpo += '<tr><td>' + SFP.esc(it.ean) + '</td><td><b>' + SFP.esc(it.nome) + '</b><div style="font-size:13px;color:#5B6B70">' + SFP.esc(it.apresentacao) + '</div></td><td>' + it.qtd + '</td><td>R$ ' + it.preco + '</td><td><b>R$ ' + it.total + '</b></td><td><a href="#" class="sfp-del" data-pos="' + it.pos + '" title="Remover" style="color:#5B6B70"><i class="uil uil-trash-alt"></i></a></td></tr>';
        });
        jQuery('#sfp-itens tbody').html(corpo);
        jQuery('#sfp-resumo-itens').text(r.qtd_itens);
        jQuery('#sfp-resumo-total').text('R$ ' + r.total);
    },
    buscarEan: function () {
        var ean = jQuery.trim(jQuery('#ean').val());
        if (!ean) {
            jQuery('#sfp-med').hide();
            return;
        }
        SFP.post('buscarEan', {ean: ean}, function (r) {
            jQuery('#sfp-med-nome').text(r.med.nome);
            jQuery('#sfp-med-detalhe').text(r.med.principio + ' · ' + r.med.apresentacao + ' · contém ' + r.med.contem);
            jQuery('#sfp-med').show();
        }, function () {
            jQuery('#sfp-med').hide();
        });
    },
    // campo numérico com botões - e +
    spin: function (sel, min, max) {
        var inp = jQuery(sel);
        if (!inp.length || inp.parent().hasClass('sfp-spin')) return;
        inp.wrap('<div class="sfp-spin"></div>');
        var box = inp.parent();
        var menos = jQuery('<button type="button" tabindex="-1" aria-label="Diminuir">−</button>').insertBefore(inp);
        var mais = jQuery('<button type="button" tabindex="-1" aria-label="Aumentar">+</button>').insertAfter(inp);
        var ajusta = function (d) {
            var v = parseInt(String(inp.val()).replace(/\D/g, ''), 10);
            if (isNaN(v)) v = min;
            v += d;
            if (v < min) v = min;
            if (max != null && v > max) v = max;
            inp.val(v).trigger('change');
        };
        menos.on('click', function () { ajusta(-1); });
        mais.on('click', function () { ajusta(1); });
        inp.attr({inputmode: 'numeric', autocomplete: 'off'}).on('input', function () {
            var d = this.value.replace(/\D/g, '');
            if (d !== this.value) this.value = d;
        }).on('blur', function () { if (this.value === '') this.value = min; });
        inp.on('keydown', function (e) {
            if (e.which === 38) { e.preventDefault(); ajusta(1); }
            if (e.which === 40) { e.preventDefault(); ajusta(-1); }
        });
    },
    // máscara de moeda: os dígitos entram pelas casas decimais (1 -> 0,01; 1250 -> 12,50)
    moeda: function (sel) {
        jQuery(sel).attr({inputmode: 'numeric', autocomplete: 'off'}).on('input', function () {
            var d = this.value.replace(/\D/g, '').replace(/^0+/, '');
            if (d === '') { this.value = ''; return; }
            while (d.length < 3) d = '0' + d;
            var inteiro = d.slice(0, -2).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            this.value = inteiro + ',' + d.slice(-2);
        });
    },
    // janela de pesquisa de medicamento por nome ou princípio ativo
    pesquisar: function () {
        var fundo = jQuery('<div class="sfp-modal-fundo"><div class="sfp-modal">' +
                '<h2>Pesquisar medicamento<a href="#" class="sfp-fechar" title="Fechar">×</a></h2>' +
                '<div class="painel-linha">' +
                '<div class="painel-campo"><label>Nome do medicamento</label><input id="pq-nome" maxlength="60" autocomplete="off"></div>' +
                '<div class="painel-campo"><label>Princípio ativo</label><input id="pq-pa" maxlength="60" autocomplete="off"></div>' +
                '<div class="painel-campo" style="flex:0 0 auto"><button type="button" id="pq-ir" class="painel-btn">Pesquisar</button></div></div>' +
                '<div style="font-size:13px;color:#5B6B70">Informe ao menos 3 letras em um dos campos.</div>' +
                '<div class="res" id="pq-res" style="display:none"></div></div></div>').appendTo('body');
        var fecha = function () { fundo.remove(); jQuery(document).off('keydown.sfpmodal'); };
        fundo.on('click', '.sfp-fechar', function (e) { e.preventDefault(); fecha(); });
        fundo.on('mousedown', function (e) { if (e.target === fundo[0]) fecha(); });
        jQuery(document).on('keydown.sfpmodal', function (e) { if (e.which === 27) fecha(); });
        var buscar = function () {
            var res = fundo.find('#pq-res').show().html('<div style="padding:16px;color:#5B6B70">Pesquisando...</div>');
            jQuery.ajax({url: SFP.url + 'painel/exec.php', type: 'POST', dataType: 'json', data: {acao: 'pesquisarMedicamentos', nome: fundo.find('#pq-nome').val(), pa: fundo.find('#pq-pa').val()}})
                    .done(function (r) {
                        if (!r || !r.status) { res.html('<div style="padding:16px;color:#B3261E">' + SFP.esc((r && r.msg) || 'Não foi possível pesquisar.') + '</div>'); return; }
                        if (!r.itens.length) { res.html('<div style="padding:16px;color:#5B6B70">Nenhum medicamento encontrado.</div>'); return; }
                        var h = '<table>';
                        jQuery.each(r.itens, function (i, m) {
                            h += '<tr><td><b>' + SFP.esc(m.nome) + '</b><div style="font-size:13px;color:#5B6B70">' + SFP.esc(m.principio) + ' · ' + SFP.esc(m.apresentacao) + '</div><div style="font-size:12px;color:#5B6B70">EAN ' + SFP.esc(m.ean) + '</div></td>' +
                                    '<td style="text-align:right"><button type="button" class="painel-btn secundario pq-sel" data-ean="' + SFP.esc(m.ean) + '" style="height:38px;padding:0 16px">Selecionar</button></td></tr>';
                        });
                        res.html(h + '</table>' + (r.mais ? '<div style="padding:12px;font-size:13px;color:#5B6B70">Mostrando os primeiros resultados. Refine a pesquisa para ver outros.</div>' : ''));
                    })
                    .fail(function () { res.html('<div style="padding:16px;color:#B3261E">Falha de comunicação com o servidor.</div>'); });
        };
        fundo.on('click', '#pq-ir', buscar);
        fundo.on('keydown', 'input', function (e) { if (e.which === 13) { e.preventDefault(); buscar(); } });
        fundo.on('click', '.pq-sel', function () {
            jQuery('#ean').val(jQuery(this).data('ean')).trigger('change');
            fecha();
            jQuery('#pr').focus();
        });
        fundo.find('#pq-nome').focus();
    },
    // detalhes abaixo do CPF (casos) e do CRM
    infoPaciente: function () {
        var cpf = jQuery('#cpf').val(), box = jQuery('#info-pac');
        if (!box.length) return;
        if (cpf.length < 14) { box.attr('class', 'sfp-info').empty(); return; }
        SFP.post('detalhePaciente', {cpf: cpf}, function (r) {
            if (r.encontrado) box.attr('class', 'sfp-info ok').html('<b>' + SFP.esc(r.paciente.nome) + '</b><br>' + SFP.esc(r.paciente.sexo) + ' · ' + r.paciente.idade + ' anos');
            else box.attr('class', 'sfp-info nao').text('Paciente não encontrado para este CPF.');
        });
    },
    infoMedico: function () {
        var crm = jQuery.trim(jQuery('#crm').val()), uf = jQuery('#crmuf').val(), box = jQuery('#info-med');
        if (!box.length) return;
        if (!crm || !uf) { box.attr('class', 'sfp-info').empty(); return; }
        SFP.post('detalheMedico', {crm: crm, crm_uf: uf}, function (r) {
            if (r.encontrado) {
                var inativo = (r.medico.status === 'I');
                box.attr('class', 'sfp-info ' + (inativo ? 'nao' : 'ok')).html('<b>' + SFP.esc(r.medico.nome) + '</b><br>CRM ' + SFP.esc(r.medico.crm)
                        + (inativo ? '<br><b>Atenção:</b> este CRM consta como <b>Inativo</b>.' : '') + (r.origem === 'cfm' ? '<br><small>Consultado no CFM e salvo na base.</small>' : ''));
            } else if (r.origem === 'nao_encontrado' && r.mensagem && r.mensagem.indexOf('Informe') !== 0) {
                box.attr('class', 'sfp-info aviso').text(r.mensagem);
            } else if (r.origem === 'erro_api') {
                box.attr('class', 'sfp-info nao').text(r.mensagem || 'Não foi possível consultar o CFM no momento.');
            } else {
                box.attr('class', 'sfp-info nao').text(r.mensagem || 'Médico não encontrado para este CRM/UF.');
            }
        });
    },
    // preenche o formulário com os dados de uma simulação a corrigir
    preencher: function (d) {
        if (!d) return;
        jQuery('#dp').val(d.dp);
        if (d.uf) jQuery('#uf').val(d.uf);
        jQuery('#cpf').val(d.cpf).trigger('input');
        jQuery('#crm').val(d.crm);
        jQuery('#crmuf').val(d.crm_uf);
        SFP.infoMedico();
    },
    addItem: function () {
        SFP.post('addItem', {ean: jQuery('#ean').val(), qtd: jQuery('#qtd').val(), preco: jQuery('#pr').val(), pos: jQuery('#pos').val()}, function (r) {
            SFP.renderItens(r);
            jQuery('#ean,#pr').val('');
            jQuery('#qtd').val('1');
            jQuery('#pos').val('0');
            jQuery('#sfp-med').hide();
            jQuery('#ean').focus();
        });
    },
    init: function (url) {
        SFP.url = url;
        jQuery(document).on('click', '.sfp-del', function (e) {
            e.preventDefault();
            SFP.post('delItem', {pos: jQuery(this).data('pos')}, SFP.renderItens);
        });
        jQuery('#ean').on('change blur', SFP.buscarEan);
        jQuery('#btn-add').on('click', function (e) {
            e.preventDefault();
            SFP.addItem();
        });
        SFP.spin('#qtd', 1, 999);
        SFP.spin('#pos', 0, 999);
        SFP.moeda('#pr');
        jQuery('#ean').closest('.painel-campo').find('#ean').wrap('<div class="sfp-ean"></div>');
        jQuery('<button type="button" class="sfp-lupa" title="Pesquisar medicamento por nome ou princípio ativo"><i class="uil uil-search"></i></button>').insertAfter('#ean').on('click', SFP.pesquisar);
        jQuery('#crm').on('change blur', SFP.infoMedico);
        jQuery('#crmuf').on('change', SFP.infoMedico);
        if (jQuery('#info-pac').length) jQuery('#cpf').on('input', SFP.infoPaciente);
        jQuery('.m-data').mask('99/99/9999').each(function () {
            var $t = jQuery(this);
            if ($t.prop('readonly') || $t.prop('disabled')) { return; }
            $t.wrap('<div class="sfp-data"></div>');
            var $cal = jQuery('<input type="date" class="sfp-cal" tabindex="-1" aria-hidden="true">');
            var $btn = jQuery('<button type="button" class="sfp-cal-btn" title="Escolher no calendário"><i class="uil uil-calendar-alt"></i></button>');
            $t.after($btn).after($cal);
            $btn.on('click', function () {
                var m = ($t.val() || '').match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
                $cal.val(m ? m[3] + '-' + m[2] + '-' + m[1] : '');
                try { $cal[0].showPicker(); } catch (e) { $cal[0].focus(); $cal[0].click(); }
            });
            $cal.on('change', function () {
                var v = $cal.val();
                if (v) { $t.val(v.split('-').reverse().join('/')).trigger('input').trigger('change'); }
            });
        });
        jQuery('.m-cpf').mask('999.999.999-99');
        SFP.post('listItens', {}, SFP.renderItens);
        if (window.SFP_PREENCHER) SFP.preencher(window.SFP_PREENCHER);
    }
};
