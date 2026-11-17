# 🎬 MovieStar — Plataforma de Avaliação de Filmes

Projeto web desenvolvido em PHP puro aplicando arquitetura MVC/DAO, autenticação de usuários e conexão segura com banco de dados relacional via PDO. Desenvolvido durante o curso Técnico em Desenvolvimento de Sistemas (Escola Técnica FAT).

## 🛠️ Tecnologias e Infraestrutura
- **Back-end:** PHP 8.2 (Orientado a Objetos, PDO Prepared Statements)
- **Banco de Dados:** MySQL 8.0
- **Front-end:** HTML5, CSS3, Bootstrap 5.2, FontAwesome 6
- **Ambiente:** Virtualizado via Docker (Apache + MySQL em rede isolada)

## 🚀 Como executar o projeto via Docker
1. Clone este repositório.
2. Suba a rede e os contêineres:
   ```bash
   docker network create rede_fat
   docker run -d --name meu_mysql_fat --network rede_fat -e MYSQL_ROOT_PASSWORD=root -e MYSQL_DATABASE=moviestar -p 3306:3306 mysql:8.0
   docker run -d --name meu_php_fat --network rede_fat -v "\$(pwd):/var/www/html" -p 8085:80 php:8.2-apache
   ```
3. Acesse `http://localhost:8085` no navegador.
