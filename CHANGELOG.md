# Changelog — Simulador Farmácia Popular (SFP)

Uma seção por atividade, da mais recente para a mais antiga. A versão segue semver
(`MAJOR.MINOR.PATCH`) e fica no arquivo `VERSION` (lido por `SYS_VERSAO` em `inc/global.php`).

## 2.0.1 — 2026-12-17 — 2026-12-03-novo-simulador-real
- 

## 2.0.0 — 2026-12-17 — 2026-12-03-novo-simulador-real
- Novo simulador real e telas novas

## Não lançado — Novo Simulador Real (2026-12-03-novo-simulador-real)
- Novos perfis: Operador (substitui Aluno) e Responsável; vínculo usuário x perfil x empresa; cadastro de empresas com marca.
- Área `/painel/` (tema `simulador`) no layout do protótipo: início, simulador por casos, simulação livre, resultado, comprovante, histórico, ajuda, operadores (Responsável) e minha conta.
- Simulação real: pacientes por empresa (CPF único por empresa), idade calculada pelo nascimento.
- Motor de regras extraído para `class/motorSimulacao.php`.
- Remoção do módulo Aluno e dos módulos sem uso (site antigo, FAQ, Notícias, Páginas).
- Médicos: CRM e UF em colunas separadas; importação em lote do CNES (`importacoes/cnes/`, arquivo na pasta do servidor, só insere quem não existe); consulta do CRM sob demanda (base local + CFM) na simulação livre.

## 1.0.0 — 2026-12-03
- Versão inicial sob o novo fluxo de desenvolvimento (branch por atividade + `Banco/Atualizações`).
- Inclusão de `.gitignore`, `.gitattributes`, `VERSION` e `CHANGELOG.md`.
- `SYS_VERSAO` passa a ser lida do arquivo `VERSION` e exibida no rodapé do módulo administrativo.
