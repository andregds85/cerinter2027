@push('page_css')
<style>
    .cnes-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 15px;
    }

    .cnes-hero.card {
        border: 0;
        border-top: 0;
        border-bottom: 4px solid var(--sc-yellow, #FFF200);
        border-radius: 14px;
        background: linear-gradient(120deg, var(--sc-red, #ED1C24) 0%, #c41219 45%, var(--sc-green-deep, #227a32) 100%);
        color: #fff;
        overflow: hidden;
        box-shadow: 0 10px 26px rgba(35, 31, 32, 0.18);
    }

    .cnes-hero .card-body {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 22px 24px;
    }

    .cnes-hero h2 {
        margin: 0 0 4px;
        font-size: 1.55rem;
        font-weight: 800;
        color: #fff;
    }

    .cnes-hero p {
        margin: 0;
        opacity: 0.92;
        font-size: 0.95rem;
    }

    .cnes-hero .cnes-total {
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.45);
        border-radius: 999px;
        padding: 8px 16px;
        font-weight: 700;
        white-space: nowrap;
    }

    .cnes-busca-card.card {
        border: 1px solid #e3ead8;
        border-top: 1px solid #e3ead8;
        border-radius: 12px;
        box-shadow: 0 4px 14px rgba(35, 31, 32, 0.06);
    }

    .cnes-busca-card .input-group-text {
        background: rgba(166, 206, 57, 0.22);
        border-color: #cfe0b4;
        color: var(--sc-green-deep, #227a32);
    }

    .cnes-lista {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .cnes-hospital.card {
        border: 1px solid #e3ead8;
        border-left: 5px solid var(--sc-green-dark, #3DB44A);
        border-top: 1px solid #e3ead8;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(35, 31, 32, 0.07);
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .cnes-hospital.card.aberto {
        border-left-color: var(--sc-red, #ED1C24);
        box-shadow: 0 8px 20px rgba(35, 31, 32, 0.12);
    }

    .cnes-hospital-header {
        display: flex;
        align-items: center;
        gap: 14px;
        width: 100%;
        border: 0;
        background: #fff;
        padding: 14px 16px;
        text-align: left;
        cursor: pointer;
        color: var(--sc-ink, #231f20);
        transition: background-color 0.2s ease;
    }

    .cnes-hospital-header:hover,
    .cnes-hospital-header:focus {
        background: rgba(166, 206, 57, 0.14);
        outline: none;
    }

    .cnes-hospital-icon {
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--sc-green-dark, #3DB44A), var(--sc-green-deep, #227a32));
        color: #fff;
        font-size: 1rem;
        box-shadow: 0 0 0 3px rgba(166, 206, 57, 0.28);
    }

    .cnes-hospital.aberto .cnes-hospital-icon {
        background: linear-gradient(135deg, var(--sc-red, #ED1C24), #c41219);
        box-shadow: 0 0 0 3px rgba(237, 28, 36, 0.16);
    }

    .cnes-hospital-info {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .cnes-hospital-nome {
        font-weight: 700;
        font-size: 0.98rem;
        color: var(--sc-green-deep, #227a32);
        line-height: 1.25;
    }

    .cnes-hospital-codigo {
        font-size: 0.8rem;
        color: #6c757d;
        font-weight: 600;
        margin-top: 2px;
    }

    .cnes-chevron {
        flex: 0 0 auto;
        color: var(--sc-green-dark, #3DB44A);
        transition: transform 0.2s ease;
    }

    .cnes-hospital.aberto .cnes-chevron {
        transform: rotate(180deg);
        color: var(--sc-red, #ED1C24);
    }

    .cnes-hospital-body {
        padding: 0 16px 18px;
        border-top: 1px solid rgba(61, 180, 74, 0.2);
        background: #fbfdf6;
    }

    .cnes-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 14px 0;
    }

    .cnes-carregando {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 18px 4px;
        color: var(--sc-green-deep, #227a32);
        font-weight: 600;
    }

    .cnes-spinner {
        width: 22px;
        height: 22px;
        border: 3px solid rgba(61, 180, 74, 0.25);
        border-top-color: var(--sc-green-dark, #3DB44A);
        border-radius: 50%;
        animation: cnes-girar 0.8s linear infinite;
    }

    @keyframes cnes-girar {
        to { transform: rotate(360deg); }
    }

    .cnes-erro {
        margin: 6px 0 0;
        padding: 12px 14px;
        border-radius: 10px;
        background: rgba(237, 28, 36, 0.08);
        border: 1px solid rgba(237, 28, 36, 0.35);
        color: #a50f16;
        font-weight: 600;
    }

    .cnes-detalhes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 12px;
    }

    .cnes-bloco {
        background: #fff;
        border: 1px solid #e3ead8;
        border-radius: 10px;
        padding: 12px 14px;
    }

    .cnes-bloco h6 {
        margin: 0 0 10px;
        padding-bottom: 6px;
        border-bottom: 2px solid var(--sc-green-light, #A6CE39);
        color: var(--sc-green-deep, #227a32);
        font-weight: 800;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .cnes-campo {
        display: flex;
        flex-direction: column;
        margin-bottom: 8px;
    }

    .cnes-campo:last-child {
        margin-bottom: 0;
    }

    .cnes-campo-rotulo {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: #7a8571;
    }

    .cnes-campo-valor {
        font-size: 0.9rem;
        color: var(--sc-ink, #231f20);
        word-break: break-word;
    }

    .cnes-badge {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        background: rgba(166, 206, 57, 0.25);
        color: var(--sc-green-deep, #227a32);
    }

    .cnes-badge.sim {
        background: rgba(61, 180, 74, 0.18);
        color: #1f7a2d;
    }

    .cnes-badge.nao {
        background: rgba(35, 31, 32, 0.08);
        color: #5b5b5b;
    }

    .cnes-paginacao {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin: 22px 0 8px;
    }

    .cnes-paginacao a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 42px;
        height: 42px;
        padding: 0 14px;
        border-radius: 10px;
        border: 2px solid var(--sc-green-dark, #3DB44A);
        color: var(--sc-green-deep, #227a32);
        font-weight: 800;
        text-decoration: none;
        background: #fff;
        transition: all 0.2s ease;
    }

    .cnes-paginacao a:hover {
        background: rgba(166, 206, 57, 0.22);
    }

    .cnes-paginacao a.ativo {
        background: var(--sc-red, #ED1C24);
        border-color: var(--sc-red, #ED1C24);
        color: #fff;
        box-shadow: 0 4px 10px rgba(237, 28, 36, 0.28);
    }

    @media (max-width: 576px) {
        .cnes-page { padding: 8px; }
        .cnes-hero .card-body { padding: 18px; }
        .cnes-hero h2 { font-size: 1.25rem; }
    }

    @media print {
        .main-header,
        .main-sidebar,
        .main-footer,
        .cnes-hero,
        .cnes-busca-card,
        .cnes-paginacao,
        .cnes-actions,
        .cnes-hospital.cnes-print-hide {
            display: none !important;
        }

        .content-wrapper {
            margin-left: 0 !important;
            background: #fff !important;
        }

        .cnes-page {
            padding: 0;
            max-width: none;
        }

        .cnes-hospital.card {
            border: 1px solid #999;
            box-shadow: none;
        }
    }
</style>
@endpush

<div class="cnes-page">
    <div class="cnes-hero card mb-4">
        <div class="card-body">
            <div>
                <h2><i class="fas fa-hospital mr-2"></i>Hospitais / Dados CNES</h2>
                <p>Cadastro Nacional de Estabelecimentos de Saúde &mdash; DATASUS / Ministério da Saúde</p>
            </div>
            <span class="cnes-total" id="cnesTotal">{{ count($hospitais) }} estabelecimentos</span>
        </div>
    </div>

    <div class="cnes-busca-card card mb-4">
        <div class="card-body py-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                </div>
                <input type="search" id="cnesBusca" class="form-control"
                       placeholder="Buscar estabelecimento por nome ou código CNES..."
                       autocomplete="off" aria-label="Buscar estabelecimento">
            </div>
        </div>
    </div>

    <div id="cnesLista" class="cnes-lista">
        @foreach ($hospitais as $codigo => $nome)
            <div class="cnes-hospital card" data-codigo="{{ $codigo }}" data-nome="{{ $nome }}">
                <button type="button" class="cnes-hospital-header" aria-expanded="false">
                    <span class="cnes-hospital-icon"><i class="fas fa-hospital"></i></span>
                    <span class="cnes-hospital-info">
                        <span class="cnes-hospital-nome">{{ $nome }}</span>
                        <span class="cnes-hospital-codigo">Código CNES: {{ $codigo }}</span>
                    </span>
                    <span class="cnes-chevron"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="cnes-hospital-body" hidden>
                    <div class="cnes-actions">
                        <button type="button" class="btn btn-sm btn-primary cnes-btn-imprimir">
                            <i class="fas fa-print mr-1"></i> Imprimir
                        </button>
                        <a class="btn btn-sm btn-default" target="_blank" rel="noopener"
                           href="https://apidadosabertos.saude.gov.br/cnes/estabelecimentos/{{ $codigo }}">
                            <i class="fas fa-external-link-alt mr-1"></i> Ver JSON original
                        </a>
                    </div>
                    <div class="cnes-detalhes" data-estado="vazio"></div>
                </div>
            </div>
        @endforeach
    </div>

    <div id="cnesVazio" class="alert alert-warning mt-3" hidden>
        Nenhum estabelecimento encontrado para a busca informada.
    </div>

    <nav class="cnes-paginacao" aria-label="Paginação dos hospitais">
        @if (($paginaAtual ?? 1) == 1)
            <a href="{{ url('/cnes') }}" class="ativo">1</a>
            <a href="{{ url('/cnes1') }}">2</a>
        @else
            <a href="{{ url('/cnes') }}">1</a>
            <a href="{{ url('/cnes1') }}" class="ativo">2</a>
        @endif
    </nav>
</div>

@push('page_scripts')
<script>
(function () {
    'use strict';

    var DADOS_LOCAIS = @json(parse_url(url('dados/cnes'), PHP_URL_PATH));
    var API_BASE = @json(parse_url(url('cnes/estabelecimento'), PHP_URL_PATH));
    var lista = document.getElementById('cnesLista');
    if (!lista) {
        return;
    }

    var cards = Array.prototype.slice.call(lista.querySelectorAll('.cnes-hospital'));
    var busca = document.getElementById('cnesBusca');
    var totalEl = document.getElementById('cnesTotal');
    var vazioEl = document.getElementById('cnesVazio');
    var cache = {};

    function normalizar(texto) {
        return String(texto || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function escapar(valor) {
        return String(valor == null ? '' : valor)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function valorOuNaoInformado(valor) {
        if (valor === null || valor === undefined || valor === '') {
            return 'Não informado';
        }
        return valor;
    }

    function formatarSimNao(valor) {
        if (valor === null || valor === undefined || valor === '') {
            return '<span class="cnes-badge nao">Não informado</span>';
        }
        var texto = String(valor).trim().toUpperCase();
        var sim = texto === 'SIM' || texto === '1' || texto === 'S' || texto === 'TRUE';
        var nao = texto === 'NAO' || texto === 'NÃO' || texto === '0' || texto === 'N' || texto === 'FALSE';
        if (sim) {
            return '<span class="cnes-badge sim">Sim</span>';
        }
        if (nao) {
            return '<span class="cnes-badge nao">Não</span>';
        }
        return '<span class="cnes-badge">' + escapar(valor) + '</span>';
    }

    function formatarCnpj(valor) {
        var digitos = String(valor || '').replace(/\D/g, '');
        if (digitos.length !== 14) {
            return valorOuNaoInformado(valor);
        }
        return digitos.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/, '$1.$2.$3/$4-$5');
    }

    function formatarCep(valor) {
        var digitos = String(valor || '').replace(/\D/g, '');
        if (digitos.length !== 8) {
            return valorOuNaoInformado(valor);
        }
        return digitos.replace(/^(\d{5})(\d{3})$/, '$1-$2');
    }

    function montarEndereco(d) {
        var partes = [];
        if (d.endereco_estabelecimento) {
            partes.push(d.endereco_estabelecimento + (d.numero_estabelecimento ? ', ' + d.numero_estabelecimento : ''));
        }
        if (d.bairro_estabelecimento) {
            partes.push(d.bairro_estabelecimento);
        }
        return partes.length ? partes.join(' - ') : 'Não informado';
    }

    function campo(rotulo, valorHtml) {
        return '<div class="cnes-campo">' +
            '<span class="cnes-campo-rotulo">' + escapar(rotulo) + '</span>' +
            '<span class="cnes-campo-valor">' + valorHtml + '</span>' +
            '</div>';
    }

    function campoTexto(rotulo, valor) {
        return campo(rotulo, escapar(valorOuNaoInformado(valor)));
    }

    function montarDetalhes(d) {
        var coordenadas = (d.latitude_estabelecimento_decimo_grau != null && d.longitude_estabelecimento_decimo_grau != null)
            ? Number(d.latitude_estabelecimento_decimo_grau).toFixed(6) + ', ' + Number(d.longitude_estabelecimento_decimo_grau).toFixed(6)
            : 'Não informado';

        var html = '<div class="cnes-detalhes-grid">';

        html += '<div class="cnes-bloco"><h6><i class="fas fa-id-card mr-1"></i> Identificação</h6>';
        html += campoTexto('Razão social', d.nome_razao_social);
        html += campoTexto('Nome fantasia', d.nome_fantasia);
        html += campoTexto('Código CNES', d.codigo_cnes);
        html += campoTexto('CNPJ', formatarCnpj(d.numero_cnpj));
        html += campoTexto('CNPJ da entidade', formatarCnpj(d.numero_cnpj_entidade));
        html += campoTexto('Natureza jurídica', d.descricao_natureza_juridica_estabelecimento);
        html += campoTexto('Natureza da organização', d.descricao_natureza_juridica_estabelecimento ?? d.natureza_organizacao_entidade);
        html += campoTexto('Esfera administrativa', d.descricao_esfera_administrativa);
        html += campoTexto('Tipo de gestão', d.tipo_gestao);
        html += campoTexto('Tipo de unidade', d.codigo_tipo_unidade);
        html += campoTexto('Nível de hierarquia', d.descricao_nivel_hierarquia);
        html += '</div>';

        html += '<div class="cnes-bloco"><h6><i class="fas fa-map-marker-alt mr-1"></i> Endereço e contato</h6>';
        html += campoTexto('Endereço', montarEndereco(d));
        html += campoTexto('CEP', formatarCep(d.codigo_cep_estabelecimento));
        html += campoTexto('Telefone', d.numero_telefone_estabelecimento);
        html += campoTexto('E-mail', d.endereco_email_estabelecimento);
        html += campoTexto('Coordenadas', coordenadas);
        html += campoTexto('Código do município', d.codigo_municipio);
        html += campoTexto('Código do estabelecimento de saúde', d.codigo_estabelecimento_saude);
        html += '</div>';

        html += '<div class="cnes-bloco"><h6><i class="fas fa-stethoscope mr-1"></i> Atendimento e estrutura</h6>';
        html += campoTexto('Turno de atendimento', d.descricao_turno_atendimento);
        html += campo('Atendimento ambulatorial SUS', formatarSimNao(d.estabelecimento_faz_atendimento_ambulatorial_sus));
        html += campo('Atendimento hospitalar', formatarSimNao(d.estabelecimento_possui_atendimento_hospitalar));
        html += campo('Centro cirúrgico', formatarSimNao(d.estabelecimento_possui_centro_cirurgico));
        html += campo('Centro obstétrico', formatarSimNao(d.estabelecimento_possui_centro_obstetrico));
        html += campo('Centro neonatal', formatarSimNao(d.estabelecimento_possui_centro_neonatal));
        html += campo('Serviço de apoio', formatarSimNao(d.estabelecimento_possui_servico_apoio));
        html += campo('Atendimento ambulatorial', formatarSimNao(d.estabelecimento_possui_atendimento_ambulatorial));
        html += campoTexto('Atividade de ensino', d.codigo_atividade_ensino_unidade);
        html += campoTexto('Última atualização', d.data_atualizacao);
        html += '</div>';

        html += '</div>';
        return html;
    }

    function carregarDetalhes(card, codigo) {
        var alvo = card.querySelector('.cnes-detalhes');

        if (cache[codigo]) {
            alvo.innerHTML = montarDetalhes(cache[codigo]);
            alvo.dataset.estado = 'carregado';
            return;
        }

        alvo.dataset.estado = 'carregando';
        alvo.innerHTML = '<div class="cnes-carregando"><span class="cnes-spinner"></span> Consultando dados no CNES/DATASUS...</div>';

        // Primeiro tenta o JSON fixo copiado para o site; se nao existir,
        // consulta o proxy da API do CNES como contingencia.
        fetch(DADOS_LOCAIS + '/' + encodeURIComponent(codigo) + '.json', { cache: 'force-cache' })
            .then(function (resposta) {
                if (!resposta.ok) {
                    throw new Error('Arquivo local nao encontrado');
                }
                return resposta.json();
            })
            .catch(function () {
                return fetch(API_BASE + '/' + encodeURIComponent(codigo), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                }).then(function (resposta) {
                    return resposta.json().catch(function () { return {}; }).then(function (corpo) {
                        if (!resposta.ok) {
                            throw new Error(corpo.erro || 'Falha ao consultar os dados do CNES.');
                        }
                        return corpo;
                    });
                });
            })
            .then(function (dados) {
                cache[codigo] = dados;
                alvo.innerHTML = montarDetalhes(dados);
                alvo.dataset.estado = 'carregado';
            })
            .catch(function (erro) {
                alvo.dataset.estado = 'erro';
                alvo.innerHTML = '<div class="cnes-erro"><i class="fas fa-exclamation-triangle mr-1"></i> ' +
                    escapar(erro && erro.message ? erro.message : 'Não foi possível carregar os dados.') +
                    '</div>';
            });
    }

    function alternarCard(card) {
        var header = card.querySelector('.cnes-hospital-header');
        var body = card.querySelector('.cnes-hospital-body');
        var codigo = card.dataset.codigo;
        var estaAberto = card.classList.contains('aberto');

        card.classList.toggle('aberto', !estaAberto);
        body.hidden = estaAberto;
        header.setAttribute('aria-expanded', estaAberto ? 'false' : 'true');

        if (!estaAberto) {
            carregarDetalhes(card, codigo);
        }
    }

    lista.addEventListener('click', function (evento) {
        var botaoImprimir = evento.target.closest('.cnes-btn-imprimir');
        if (botaoImprimir) {
            var cardAtual = botaoImprimir.closest('.cnes-hospital');
            cards.forEach(function (card) {
                if (card !== cardAtual) {
                    card.classList.add('cnes-print-hide');
                }
            });
            window.print();
            return;
        }

        var header = evento.target.closest('.cnes-hospital-header');
        if (header) {
            alternarCard(header.closest('.cnes-hospital'));
        }
    });

    window.addEventListener('afterprint', function () {
        cards.forEach(function (card) {
            card.classList.remove('cnes-print-hide');
        });
    });

    if (busca) {
        busca.addEventListener('input', function () {
            var termo = normalizar(busca.value.trim());
            var visiveis = 0;

            cards.forEach(function (card) {
                var combina = !termo ||
                    normalizar(card.dataset.nome).indexOf(termo) !== -1 ||
                    normalizar(card.dataset.codigo).indexOf(termo) !== -1;
                card.hidden = !combina;
                if (combina) {
                    visiveis++;
                }
            });

            if (totalEl) {
                totalEl.textContent = visiveis + (visiveis === 1 ? ' estabelecimento' : ' estabelecimentos');
            }
            if (vazioEl) {
                vazioEl.hidden = visiveis !== 0;
            }
        });
    }
})();
</script>
@endpush
