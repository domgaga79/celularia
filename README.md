# Celularia Express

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

## Instalação rápida

1. Crie o banco MySQL/MariaDB.
2. Importe o arquivo `database.sql` pelo phpMyAdmin ou terminal.
3. Ajuste as credenciais em `config/config.php`.
4. Envie a pasta para o servidor.
5. Acesse `public/login.php`.

## Acesso inicial

- Admin: `admin@celularia.test`
- Técnico: `tecnico@celularia.test`
- Caixa: `caixa@celularia.test`
- Senha de todos: `123456`

Troque essas senhas após instalar.

## Estrutura

```text
celularia_express/
├── app/                 # conexão, sessão, autenticação, helpers e layout
├── config/              # configuração do banco
├── public/              # páginas públicas do sistema
│   ├── api/             # endpoints JSON
│   └── assets/          # CSS, JS e favicon
├── docs/                # documentação complementar
└── database.sql         # estrutura e dados iniciais
```

## Configuração recomendada

Em hospedagem compartilhada, aponte o domínio/subdomínio para a pasta `public/` quando possível. Se não puder, acesse diretamente por `/public/login.php`.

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
