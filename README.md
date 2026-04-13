# 📰 Meu Blog em Laravel

Um sistema de blog (Full Stack) desenvolvido do zero utilizando **Laravel**. O projeto conta com um painel administrativo, sistema de autenticação, upload de imagens e uma vitrine pública com URLs amigáveis para SEO.

## ✨ Funcionalidades

* **Autenticação de Usuários:** Sistema de Login, Registro e Logout protegido por Middleware.
* **Painel Administrativo (CRUD):** * Criação, listagem, edição e exclusão de artigos.
  * Upload e gerenciamento físico de imagens de capa.
* **Área Pública (Vitrine):**
  * Listagem dinâmica de artigos em formato de *cards*.
  * Leitura de artigo completo com exibição do autor e data de publicação.
* **SEO Amigável:** Geração automática de *slugs* para as URLs das notícias (ex: `/noticia/titulo-do-meu-post`).

## 🛠️ Tecnologias Utilizadas

* **Back-end:** PHP 8+ / Laravel 13
* **Front-end:** Blade Templates, Bootstrap 5, Bootstrap Icons
* **Banco de Dados:** MySQL / SQLite
* **Segurança:** Proteção CSRF, Hash de Senhas (Bcrypt), Tratamento de Sessões.

