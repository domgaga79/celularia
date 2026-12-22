# Celularia Express

[![PHP 8.4 — sintaxe](https://github.com/domgaga79/celularia/actions/workflows/php-lint.yml/badge.svg)](https://github.com/domgaga79/celularia/actions/workflows/php-lint.yml)

**Site do projeto:** [celularia.bacuridigital.com](https://celularia.bacuridigital.com) · [Catálogo Bacuri Digital](https://github.com/domgaga79/bacuri-sistemas)

> **Escopo deste repositório:** importação inicial parcial do código-fonte. A estrutura SQL foi extraída sem dados de produção; credenciais, dados pessoais e dependências adicionais não acompanham a publicação. A instalação completa ainda precisa ser validada.

Sistema completo em **PHP + MySQL + JavaScript** para lojas de venda e conserto de celulares.

## Recursos incluídos

- Login com perfis: admin, atendente, técnico, caixa e estoque
- Dashboard com vendas, OS, estoque baixo, contas a receber e garantias
- Cadastro de clientes
- Cadastro de produtos, serviços, peças e celulares com IMEI/serial
- PDV com carrinho, múltiplas formas de pagamento e baixa de estoque
- Caixa com abertura, sangria, suprimento, fechamento e impressão
- Ordens de serviço com diagnóstico, status, peças, pagamentos e histórico
- Painel técnico
- Link público para acompanhamento/aprovação da OS
- Garantias automáticas ao entregar OS
- Relatórios básicos
- Configurações da empresa
- Layout responsivo/mobile-first
- Sem Composer, sem Node e sem dependências obrigatórias no servidor

## Instalação no ambiente de teste

[Guia detalhado de instalação e homologação](docs/INSTALACAO.md) (banco vazio, configuração local, administrador fictício e checklist).

1. Prepare um ambiente PHP e MySQL/MariaDB compatível com os requisitos do projeto.
2. Crie um banco vazio exclusivamente para teste e revise [database/schema.sql](database/schema.sql) antes de importá-lo. O arquivo contém estrutura selecionada; ajustes e dados iniciais podem ser necessários.
3. Copie `config/config.example.php` para `config/config.php` e configure as credenciais localmente. Não comite o arquivo de configuração real.
4. Configure a raiz pública conforme a estrutura da aplicação e valide autenticação, permissões e os módulos antes de qualquer implantação.
5. Crie os usuários iniciais por um procedimento administrativo seguro; não reutilize credenciais de demonstração.

## Acesso inicial

A importação não inclui contas pré-configuradas nem dados iniciais de produção. Crie usuários autorizados no ambiente de teste e defina senhas próprias.

## Estrutura

```text
celularia_express/
├── app/                 # conexão, sessão, autenticação, helpers e layout
├── config/              # configuração do banco
├── public/              # páginas públicas do sistema
│   ├── api/             # endpoints JSON
│   └── assets/          # CSS, JS e favicon
├── docs/                # documentação complementar
└── database/schema.sql         # estrutura SQL selecionada
```

## Configuração recomendada

Em hospedagem compartilhada, aponte o domínio/subdomínio para a pasta `public/` quando possível. Se a hospedagem não permitir apontar o domínio para `public/`, solicite a configuração ao provedor; não exponha a raiz privada.

## Próximas evoluções sugeridas

- Upload de fotos do aparelho na OS
- Controle avançado de seriais por unidade
- Contas a receber com baixa posterior
- Comissão por técnico/vendedor
- Impressão 58mm dedicada por CSS
- Multiempresa/multitenant
- Planos FREE/PRO
- Backup automático
- Integração WhatsApp API

## Validação automatizada

O GitHub Actions verifica a sintaxe dos arquivos PHP versionados com PHP 8.4. Essa checagem não executa a aplicação, não acessa banco de dados e não realiza deploy. A instalação e os fluxos de negócio precisam de homologação separada.

O [workflow de schema MariaDB](https://github.com/domgaga79/celularia/actions/workflows/schema-check.yml) verifica a importação das 19 tabelas em banco descartável, sem dados reais, além da ausência de contas iniciais. Consulte o status da execução antes de considerar a estrutura validada.

O [workflow de autenticação HTTP](https://github.com/domgaga79/celularia/actions/workflows/auth-check.yml) verifica login, CSRF, usuário inativo, renovação de sessão, painel e logout em PHP e MariaDB descartáveis. Não realiza deploy nem substitui a homologação dos módulos.

## Acesso fácil à demonstração

No ambiente de teste isolado, defina a variável `BACURI_DEMO=1` para exibir e preencher automaticamente o acesso de exemplo. O usuário deve existir no banco de demonstração; essa opção não cria contas nem muda senhas. Os dados de exemplo não devem ser usados em produção. Sem a variável, os campos ficam vazios.

O workflow de autenticação permite gerar novas capturas pela opção **Run workflow**, usando um banco descartável e uma conta fictícia.

## Telas do sistema

Capturas reais geradas em homologação isolada, com registros inteiramente fictícios. O login de demonstração é preenchido automaticamente somente quando o modo de teste está habilitado.

### Painel principal

![Painel principal — celularia](docs/screenshots/dashboard.jpg)

### Cadastro e gestão de clientes

![Cadastro e gestão de clientes — celularia](docs/screenshots/clientes.jpg)

### Produtos e estoque

![Produtos e estoque — celularia](docs/screenshots/produtos.jpg)

### Ordens de serviço

![Ordens de serviço — celularia](docs/screenshots/ordens_servico.jpg)

### Relatórios gerenciais

![Relatórios gerenciais — celularia](docs/screenshots/relatorios.jpg)

### Acesso de demonstração

![Acesso de demonstração — celularia](docs/screenshots/login.jpg)

[Execução que gerou as capturas](https://github.com/domgaga79/celularia/actions/runs/50483241163).

[Execução das telas operacionais](https://github.com/domgaga79/celularia/actions/runs/50483924268).


<!-- BACURI-COPYRIGHT-BEGIN -->

## Direitos autorais e licenciamento

**Copyright (c) 2026 Bacuri Digital - Iuri Abreu Garcia.**

Todos os direitos reservados sobre o codigo
proprietario de titularidade de seus autores.

O uso comercial do codigo proprietario depende
de autorizacao expressa ou licenciamento.

Consulte [Direitos autorais](COPYRIGHT.md).

Licencas de terceiros e direitos anteriormente
concedidos permanecem respeitados.

**Contratacao e demonstracoes:**
https://bacuridigital.com

<!-- BACURI-COPYRIGHT-END -->
