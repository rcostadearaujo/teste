# Sistema de Ouvidoria

Sistema de ouvidoria online desenvolvido em Laravel/PHP que permite aos cidadãos registrar manifestações (reclamações, sugestões, elogios e denúncias) de forma segura com proteção Google reCAPTCHA v2.

## Funcionalidades

- **Formulário de Manifestação Completo**
  - Campos para identificação do cidadão (nome, email, telefone, CPF)
  - Tipos de manifestação: Reclamação, Sugestão, Elogio, Denúncia
  - Descrição detalhada da manifestação
  - Validação completa de dados
  - Proteção anti-spam com Google reCAPTCHA v2

- **Sistema de Protocolo**
  - Geração automática de número de protocolo único
  - Formato: YYYYMMDD-XXXXXXXX
  - Página de confirmação com protocolo

- **Acompanhamento de Manifestação**
  - Consulta por número de protocolo e email
  - Visualização do status em tempo real
  - Linha do tempo do atendimento
  - Exibição da resposta da ouvidoria

- **Status de Manifestação**
  - Pendente: Aguardando análise inicial
  - Em Análise: Sendo avaliada pela equipe
  - Respondida: Resposta enviada ao cidadão
  - Arquivada: Manifestação finalizada

## Requisitos

- PHP 8.0 ou superior
- Composer
- MySQL 5.7+ ou PostgreSQL 9.6+
- Servidor web (Apache/Nginx)
- Conta Google reCAPTCHA v2 (gratuita)

## Instalação

### 1. Clone o repositório

```bash
git clone https://github.com/seu-usuario/ouvidoria.git
cd ouvidoria
```

### 2. Instale as dependências

```bash
composer install
```

### 3. Configure o ambiente

```bash
cp .env.example .env
```

Edite o arquivo `.env` e configure:

```env
APP_NAME="Sistema de Ouvidoria"
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ouvidoria
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha

# Configure suas chaves do Google reCAPTCHA
RECAPTCHA_SITE_KEY=sua_site_key_aqui
RECAPTCHA_SECRET_KEY=sua_secret_key_aqui
```

### 4. Gere a chave da aplicação

```bash
php artisan key:generate
```

### 5. Execute as migrations

```bash
php artisan migrate
```

### 6. Inicie o servidor

```bash
php artisan serve
```

Acesse: `http://localhost:8000`

## Configuração do Google reCAPTCHA

### 1. Obtenha as chaves do reCAPTCHA

1. Acesse: https://www.google.com/recaptcha/admin
2. Faça login com sua conta Google
3. Clique em "Criar" (+)
4. Preencha o formulário:
   - **Label**: Nome do seu projeto (ex: "Sistema de Ouvidoria")
   - **Tipo de reCAPTCHA**: Selecione "reCAPTCHA v2" → "Caixa de seleção 'Não sou um robô'"
   - **Domínios**:
     - Para desenvolvimento: `localhost` ou `127.0.0.1`
     - Para produção: seu domínio (ex: `ouvidoria.example.com`)
   - Aceite os termos e clique em "Enviar"

5. Copie as chaves geradas:
   - **Site Key** (Chave do Site)
   - **Secret Key** (Chave Secreta)

### 2. Configure no Laravel

Edite o arquivo `.env`:

```env
RECAPTCHA_SITE_KEY=sua_chave_do_site_aqui
RECAPTCHA_SECRET_KEY=sua_chave_secreta_aqui
```

## Estrutura do Banco de Dados

### Tabela: complaints

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | ID único auto-incremento |
| protocol | string | Número único do protocolo |
| name | string | Nome do cidadão |
| email | string | Email do cidadão |
| phone | string (nullable) | Telefone |
| cpf | string (nullable) | CPF |
| type | enum | Tipo: reclamacao, sugestao, elogio, denuncia |
| subject | string | Assunto da manifestação |
| description | text | Descrição detalhada |
| status | enum | Status: pendente, em_analise, respondida, arquivada |
| response | text (nullable) | Resposta da ouvidoria |
| responded_at | timestamp (nullable) | Data/hora da resposta |
| created_at | timestamp | Data de criação |
| updated_at | timestamp | Data de atualização |

## Rotas Disponíveis

### Rotas Públicas

| Método | URL | Descrição |
|--------|-----|-----------|
| GET | `/` | Redireciona para nova manifestação |
| GET | `/ouvidoria/nova-manifestacao` | Formulário de nova manifestação |
| POST | `/ouvidoria/nova-manifestacao` | Processar nova manifestação |
| GET | `/ouvidoria/sucesso/{protocol}` | Página de confirmação |
| GET | `/ouvidoria/acompanhar` | Formulário de acompanhamento |
| POST | `/ouvidoria/acompanhar` | Buscar manifestação |

## Uso

### Cadastrar Nova Manifestação

1. Acesse `/ouvidoria/nova-manifestacao`
2. Preencha o formulário com suas informações
3. Selecione o tipo de manifestação
4. Descreva detalhadamente sua manifestação (mínimo 20 caracteres)
5. Complete o reCAPTCHA
6. Clique em "Enviar Manifestação"
7. Anote o número de protocolo gerado

### Acompanhar Manifestação

1. Acesse `/ouvidoria/acompanhar`
2. Informe o número do protocolo
3. Informe o email cadastrado
4. Clique em "Consultar Protocolo"
5. Visualize o status e detalhes da sua manifestação

## Segurança

- **reCAPTCHA v2**: Proteção contra bots e spam
- **Validação CSRF**: Todos os formulários protegidos
- **Validação de Dados**: Validação server-side de todos os campos
- **LGPD**: Apenas dados necessários são coletados
- **Consulta Segura**: Protocolo + Email para consultar manifestação

## Personalização

### Cores e Estilos

Edite o arquivo `resources/views/layouts/app.blade.php` para personalizar:
- Cores do gradiente no header
- Estilos dos botões
- Layout geral

### Tipos de Manifestação

Edite a migration e o model para adicionar/remover tipos:
- `database/migrations/2024_01_01_000000_create_complaints_table.php`
- `app/Models/Complaint.php`

### Prazo de Resposta

O prazo padrão é 10 dias úteis. Para alterar, edite as views:
- `resources/views/complaints/track.blade.php`
- `resources/views/complaints/success.blade.php`

## Email de Notificação (Opcional)

Para enviar emails de confirmação, configure o SMTP no `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=seu_email@gmail.com
MAIL_PASSWORD=sua_senha_app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="ouvidoria@example.com"
MAIL_FROM_NAME="Sistema de Ouvidoria"
```

## Produção

### Otimizações Recomendadas

```bash
# Cache de configuração
php artisan config:cache

# Cache de rotas
php artisan route:cache

# Cache de views
php artisan view:cache

# Otimizar autoload do composer
composer install --optimize-autoloader --no-dev
```

### Segurança em Produção

No arquivo `.env`:

```env
APP_ENV=production
APP_DEBUG=false
```

## Licença

Este projeto está sob a licença MIT.

## Suporte

Para dúvidas e suporte:
- Abra uma issue no GitHub
- Entre em contato através do email: suporte@example.com

## Créditos

Desenvolvido com Laravel Framework e Google reCAPTCHA.

---

**Desenvolvido para facilitar a comunicação entre cidadãos e instituições públicas/privadas.**
