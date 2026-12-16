# ✨ Brilho Máximo — Sistema de Gestão e Estética Automotiva

Sistema web completo desenvolvido para o gerenciamento de serviços, clientes, veículos e agendamentos de uma estética automotiva, unindo uma vitrine moderna em identidade visual **Dark & Gold** com controle operacional integrado.

---
## 🌐 Demonstração Online

Acesse o sistema em produção: **[Brilho Máximo — Web App](https://brilho-maximo.onrender.com/servicos)**

> *Nota: Como a aplicação está hospedada no plano gratuito do Render, o primeiro acesso após 15 minutos de inatividade pode levar cerca de 30 a 50 segundos para iniciar o servidor.*

---

## 🚀 Funcionalidades

- **Catálogo de Serviços:** Cadastro, listagem em cards, edição e exclusão de pacotes de estética automotiva (valores, descrições e tempo estimado).
- **Gestão de Clientes:** Registro completo de clientes com histórico de veículos vinculados.
- **Controle de Veículos:** Cadastro de veículos por placa, modelo, marca, cor e ano associados ao proprietário.
- **Agenda de Atendimentos:** Agendamento de serviços vinculando cliente, veículo, data/hora e controle de status (*Pendente*, *Em andamento*, *Concluído*, *Cancelado*).

---

## 🛠️ Tecnologias Utilizadas

- **Back-end:** PHP 8.4 & Laravel 13
- **Front-end:** Laravel Blade, HTML5, CSS3, Bootstrap 5 & Bootstrap Icons
- **Banco de Dados:** PostgreSQL 17
- **Versionamento:** Git & GitHub

---

## ⚙️ Como Executar o Projeto Localmente

### Pré-requisitos
- PHP 8.2+
- Composer
- PostgreSQL 15+

### Passo a passo

- 1. **Clone o repositório:**
```bash
   git clone [https://github.com/anavitoriauribe/brilho-maximo.git](https://github.com/anavitoriauribe/brilho-maximo.git)
   cd brilho-maximo
```

- 2. **Instale as dependências do PHP:**

```bash
    composer install
```

- 3. **Configure as variáveis de ambiente:**

```bash
    cp .env.example .env
    php artisan key:generate
```
- 4. **Configure o banco de dados PostgreSQL no arquivo .env:**


```Snippet de código
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=brilho_maximo
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

- 5. **Execute as migrations para criar as tabelas:**

```bash
php artisan migrate
```
- 6. **Inicie o servidor local:**

```bash
php artisan serve
```
*Acesse no navegador: http://127.0.0.1:8000*

👩‍💻 Autoras
Ana Vitória Uribe e Evelyn Munhoz


