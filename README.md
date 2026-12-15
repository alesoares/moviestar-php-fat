# 🎬 MovieStar — Plataforma de Catálogo e Gestão de Filmes

Aplicação web full stack desenvolvida em **PHP 8.2 puro** com arquitetura orientada a objetos (**MVC / DAO**), banco de dados relacional **MySQL 8.0** e infraestrutura isolada via **Docker**.

O projeto vai além de um CRUD tradicional ao implementar regras reais de negócio inspiradas em plataformas de streaming: controle de disponibilidade de catálogo (*Disponível / Indisponível*), gestão de status pessoal (*Já Assisti / Quero Ver*), política de não reutilização de senhas e proteção rigorosa de rotas e uploads.

---

## 🚀 Diferenciais Técnicos e Segurança

* **Arquitetura Limpa (DAO & Models):** Separação clara entre regras de negócio, modelos de entidade e persistência de dados, facilitando a manutenção e escalabilidade.
* **Segurança de Dados e Autenticação:**
  * Senhas criptografadas com **Bcrypt** (`password_hash` / `password_verify`) e bloqueio contra repetição da senha atual.
  * Autenticação baseada em tokens seguros (`random_bytes`) e autorização por proprietário do registro.
  * 100% das consultas SQL blindadas contra *SQL Injection* via **PDO Prepared Statements**.
* **Processamento Seguro de Imagens:** Validação de MIME type real e tratamento de capas (JPEG/PNG) via extensão nativa **PHP GD**.
* **UI/UX Responsiva (Zero Dependências Externas):** Interface *Dark Mode* construída com **CSS Grid e Flexbox nativos**, garantindo carregamento instantâneo, formulários simétricos sem barra de rolagem desnecessária e adaptação fluida para desktop e mobile.

---

## 🛠️ Stack Tecnológica

* **Back-end:** PHP 8.2 (POO, PDO, GD Library)
* **Banco de Dados:** MySQL 8.0
* **Front-end:** HTML5, CSS3 (Grid/Flexbox), JavaScript
* **Infraestrutura & DevOps:** Docker, Docker Network, Apache, Linux (WSL2), Git & GitHub

---

## 📸 Preview da Aplicação

### Catálogo de Filmes (Vitrine Pública)
![Login de Usuários](screenshots/login.png)

### Catálogo de Filmes (Vitrine Pública)
![Catálogo de Filmes](screenshots/catalogo.png)

### Painel "Meus Filmes" (Gestão Pessoal e Status)
![Painel Meus Filmes](screenshots/dashboard.png)

### Inclusão de Filmes (Formulário Responsivo)
![Formulário de Inclusão](screenshots/cadastro.png)

---

## ⚙️ Como Executar Localmente com Docker

1. Clone este repositório:
   ```bash
   git clone https://github.com/alesoares/moviestar-php-fat.git
   cd moviestar-php-fat
   ```

2. Crie a rede isolada e suba os contêineres do MySQL e PHP:
   ```bash
   docker network create rede_fat
   docker run -d --name meu_mysql_fat --network rede_fat -e MYSQL_ROOT_PASSWORD=root -e MYSQL_DATABASE=moviestar -p 3306:3306 mysql:8.0
   docker run -d --name meu_php_fat --network rede_fat -v "\$(pwd):/var/www/html" -p 8085:80 php:8.2-apache
   ```

3. Ative as extensões `pdo_mysql` e `gd` no contêiner PHP e acesse `http://localhost:8085`.

---

## 👨‍💻 Desenvolvido por Alessandro Soares

Desenvolvedor Back-end & Full Stack com foco em **Java (Spring Boot)**, **PHP**, **APIs REST**, **Bancos de Dados Relacionais** e **Arquitetura Multi-Tenant**. Aberto a oportunidades profissionais, consultorias e desenvolvimento de sistemas sob medida.

* **GitHub:** [github.com/alesoares](https://github.com/alesoares)

