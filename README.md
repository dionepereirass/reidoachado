# Rei do Achado - Plataforma de Afiliados e Automação

**Domínio:** reidoachado.shop
**Idioma:** Português do Brasil (pt-BR)
**Timezone:** America/Sao_Paulo (UTC-3)

## Objetivo do Sistema
Plataforma completa para encontrar ofertas, gerenciar produtos afiliados, gerar conteúdo com IA (OpenAI) e publicar automaticamente em canais de marketing (Telegram, WhatsApp e futuramente Instagram). O sistema possui um painel administrativo completo e controle de acesso por perfis (Admin, Editor e Operador).

## Tecnologias e Arquitetura
- Backend: Laravel 12 (PHP 8.3+)
- Banco de Dados: MySQL (neste repositório de desenvolvimento, utiliza sqlite. Para produção, MySQL).
- Frontend: Blade + Bootstrap 5.
- Autenticação: Laravel Breeze
- Serviços Externos: OpenAI API, Telegram Bot API.

## Padrão Arquitetural
- MVC (Model-View-Controller)
- Services (Regras de Negócio e Integrações)
- Repositories (Persistência e Buscas)
- Jobs (Filas Assíncronas)
- Console Scheduling (Cron)

Para instruções completas de instalação, confira o arquivo `INSTALACAO_COMPLETA.md`.
