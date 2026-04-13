# 📰 Meu Blog em Laravel

Um sistema de blog (Full Stack) desenvolvido do zero utilizando **Laravel**. O projeto conta com um painel administrativo, sistema de autenticação, upload de imagens e uma vitrine pública com URLs amigáveis para SEO. 

Todo o ambiente de desenvolvimento foi dockerizado para garantir consistência e facilidade de execução em qualquer máquina.

---

## ✨ Funcionalidades

* **Autenticação de Usuários:** Sistema de Login, Registro e Logout protegido por Middleware.
* **Painel Administrativo (CRUD):** * Criação, listagem, edição e exclusão de artigos.
  * Upload e gerenciamento físico de imagens de capa.
* **Área Pública (Vitrine):**
  * Listagem dinâmica de artigos em formato de *cards*.
  * Leitura de artigo completo com exibição do autor e data de publicação.
* **SEO Amigável:** Geração automática de *slugs* para as URLs das notícias (ex: `/noticia/titulo-do-meu-post`).

---

## 🛠️ Tecnologias Utilizadas

* **Back-end:** PHP 8.5 / Laravel 13
* **Front-end:** Blade Templates, Bootstrap 5, Bootstrap Icons
* **Banco de Dados:** MySQL 8.0
* **Infraestrutura:** Docker & Docker Compose
* **Segurança:** Proteção CSRF, Hash de Senhas (Bcrypt), Tratamento de Sessões.

---

## 🚀 Como executar o projeto localmente

### Pré-requisitos
* [Docker](https://www.docker.com/products/docker-desktop) instalado e rodando na sua máquina.
* Git instalado.

### Passo a Passo

**1. Clone o repositório**
```bash
git clone [https://github.com/SEU-USUARIO/SEU-REPOSITORIO.git](https://github.com/SEU-USUARIO/SEU-REPOSITORIO.git)
cd nomedapasta 
```
**2. Configure as Variáveis de Ambiente**

Faça uma cópia do arquivo .env.example e renomeie para .env.
Certifique-se de que as configurações do Banco de Dados no .env estejam apontando para o container do Docker:

Snippet de código
```bash
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=sistemablog
DB_USERNAME=root
DB_PASSWORD=root
```

**3. Suba os containers do Docker**
Este comando vai baixar o PHP, o MySQL e instalar as dependências do Laravel via Composer automaticamente:

```bash
docker-compose up -d --build
(Aguarde cerca de 30 segundos após este comando para que o MySQL termine de inicializar o banco de dados pela primeira vez).
```

**4. Gere a chave de segurança do Laravel**
```bash
docker-compose exec app php artisan key:generate
```

**5. Crie as tabelas no Banco de Dados**
```bash
docker-compose exec app php artisan migrate
```

**6. Crie o atalho para o upload de imagens**
Isso garante que as imagens de capa dos posts apareçam corretamente na vitrine:
```bash
docker-compose exec app php artisan storage:link
```

**7. Acesse o projeto!**
Abra o seu navegador e acesse:
👉 http://localhost:8000
