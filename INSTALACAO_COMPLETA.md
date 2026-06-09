# GUIA DE INSTALAÇÃO DEFINITIVA - REI DO ACHADO

Este documento explica como configurar e rodar todo o sistema do zero em sua hospedagem Hostinger. Siga o passo a passo com muita calma.

---

### Passo 1: Como contratar hospedagem Hostinger
1. Acesse hostinger.com.br
2. Escolha um plano de hospedagem Business ou superior (por conta de espaço e processamento).
3. Conclua sua compra e acesse o HPanel (painel de controle da Hostinger).

### Passo 2: Como apontar domínio
1. Acesse o painel de onde registrou o domínio `reidoachado.shop` (Registro.br, Hostinger, Cloudflare, etc.).
2. Altere os servidores DNS para os da Hostinger (ex: ns1.dns-parking.com, ns2.dns-parking.com).
3. Aguarde até 24h para propagação (normalmente, ocorre em algumas horas).

### Passo 3: Como criar banco MySQL
1. No HPanel da Hostinger, vá em **Banco de Dados -> Bancos de dados MySQL**.
2. Crie um novo banco (ex: `u123456_achado`), um usuário (`u123456_user`) e uma senha forte.
3. Anote essas informações (Nome, Usuário e Senha), você precisará delas no `.env`.

### Passo 4: Como subir arquivos
1. Faça o download/exportação deste projeto.
2. No HPanel, acesse **Arquivos -> Gerenciador de Arquivos**.
3. Envie todo o código para a pasta `/domains/reidoachado.shop/public_html` (apenas extraia o arquivo `.zip`).
4. Atenção: Por segurança e uso padrão do Laravel, o documento root deve ser apontado para a pasta `/public` do projeto. Na Hostinger, nas configurações do domínio, ajuste o diretório de destino para `/domains/reidoachado.shop/public_html/public`.

### Passo 5: Como configurar .env
1. Localize o arquivo `.env` na raiz do sistema. Se só existir `.env.example`, renomeie-o para `.env`.
2. Altere as configurações de Banco de Dados:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=u123456_achado
   DB_USERNAME=u123456_user
   DB_PASSWORD=SuaSenhaAqui
   ```
3. Garanta que o timezone e linguagem estejam corretos:
   ```env
   APP_LOCALE=pt_BR
   APP_TIMEZONE=America/Sao_Paulo
   ```

### Passo 6: Como rodar migrations
1. No HPanel, procure por **Avançado -> Acesso SSH** e habilite.
2. Acesse sua hospedagem via terminal (SSH).
3. Navegue até a pasta: `cd domains/reidoachado.shop/public_html`.
4. Execute o comando: `php artisan migrate --force`. (Para o primeiro acesso, você também pode usar `php artisan migrate:fresh --seed` para ter usuários iniciais).

### Passo 7: Como criar usuário administrador
1. O seeder inicial já deve ter criado o usuário admin padrão.
2. Email: `admin@reidoachado.shop` | Senha: `password`.
3. Altere a senha pelo painel na primeira vez que acessar.

### Passo 8: Como configurar Telegram
1. Crie um bot falando com o `@BotFather` no Telegram e copie o TOKEN.
2. Crie um canal no Telegram e adicione o bot recém-criado como Administrador.
3. Acesse o Painel Admin do Rei do Achado -> aba **Telegram**.
4. Insira o Token do Bot e o `@nomedoseucanal` (ou ID numérico).

### Passo 9: Como configurar OpenAI
1. Acesse platform.openai.com, crie uma conta e vá em API Keys.
2. Gere uma nova secret key e copie-a.
3. Acesse o Painel Admin do Rei do Achado -> aba **IA**.
4. Insira a API KEY.

### Passo 10: Como configurar Cron Jobs
1. Na Hostinger, vá em **Avançado -> Tarefas Cron (Cron Jobs)**.
2. Crie uma nova tarefa para ser executada a cada minuto (`* * * * *`).
3. O comando deve ser (altere os caminhos de acordo):
   ```bash
   php /home/u123456/domains/reidoachado.shop/public_html/artisan schedule:run >> /dev/null 2>&1
   ```

### Passo 11: Como acessar o painel
1. Acesse: `https://reidoachado.shop` no seu navegador.
2. O sistema te redirecionará para a tela de login.
3. Preencha com os dados de administrador.

### Passo 12: Como publicar ofertas
1. No painel, vá em **Produtos**. Clique em "Novo Produto".
2. Preencha os campos de preço, link afiliado etc. e Salve.
3. Vá na tela de agendamento/publicações, selecione o produto, escolha a data, a hora e pronto! O Cron Job fará o restante em tempo real para os canais (Telegram) selecionados!
