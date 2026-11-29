# Mundo Animal - Sistema de gerenciamento de petshop (Parte 2)

Link do sistema hospedado: _(preencher após o deploy)_

## Tecnologias
- **Ambiente(s) de desenvolvimento:** _(ex.: VS Code)_
- **Servidor web:** Apache 2.4 (container `php:8.3-apache`); em desenvolvimento, servidor embutido do PHP
- **Linguagem:** PHP 8.3 (puro, sem framework), arquitetura MVC própria
- **SGBD:** SQLite 3 (via PDO) - arquivo `database/petshop.sqlite`, criado automaticamente
- **Frameworks:** nenhum no back-end; Bootstrap 5.2.1 no front-end
- **Bibliotecas:** Bootstrap 5.2.1 e Bootstrap Icons 1.13.2 (via CDN)

## Estrutura (MVC)
```
public/        único diretório exposto (index.php = front controller, assets/)
app/core/      Router, Database, Model, Controller, CrudController
app/models/    Cliente, Funcionario, Animal, Atendimento
app/controllers/
app/views/     layout/ (header, footer), home/, crud/ (tabela + relatório)
database/      schema.sql
```

## Instalação e execução local
Requisito: PHP 8.1+ com extensão `pdo_sqlite` (já vem habilitada na maioria das instalações).
```
php -S localhost:8000 -t public public/index.php
```
Acesse http://localhost:8000. Não há etapa de instalação além disso.

## Execução com Docker
```
docker build -t mundo-animal .
docker run -p 8080:80 mundo-animal
```
Acesse http://localhost:8080. Para manter os dados entre execuções: `-v $(pwd)/database:/var/www/html/database`.

## Funcionalidades
Cadastro, consulta, alteração e remoção de clientes, funcionários, animais e atendimentos, e relatório (com filtros) de cada entidade.
