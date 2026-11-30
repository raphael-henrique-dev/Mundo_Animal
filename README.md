# 🐾 Mundo Animal

Sistema web de gestão para petshop, com cadastro, consulta, alteração e remoção de clientes, funcionários, animais e atendimentos, além de relatórios com filtros. Os dados são persistidos em banco de dados MySQL.

🔗 **Sistema hospedado:** [mundo-animal.freedev.app](https://mundo-animal.freedev.app/) (InfinityFree)

---

## 📋 Funcionalidades

- **Menu inicial:** acesso às quatro entidades, com a quantidade de registros de cada uma.
- **CRUD completo** de clientes, funcionários, animais e atendimentos, feito por meio de um modal com formulário.
- **Consulta:** busca o registro no servidor e o exibe em modo somente leitura.
- **Seleção de linhas:** os botões *Consultar*, *Alterar* e *Remover* só são habilitados depois de selecionar um registro (por clique ou pelo teclado, com Enter ou Espaço).
- **Validação no servidor (PHP):** campos obrigatórios, e-mail, números, datas, opções válidas e valores únicos (CPF, matrícula e código do atendimento).
- **Integridade referencial:** não é possível remover cliente, animal ou funcionário que já tenha atendimentos.
- **Relatórios com filtros:** cada página possui uma seção de relatório com prévia dos resultados e total de registros.
- **PDF (simulado):** a visualização exibe título, filtros aplicados, data de emissão, tabela e total, mas nenhum arquivo é criado ou baixado.

### Campos de cada entidade

| Entidade | Campos |
|---|---|
| Cliente | Nome, telefone, e-mail, RG, CPF |
| Funcionário | Nome, matrícula, qualificação, descrição da função, carga horária semanal |
| Animal | Nome, peso (kg), altura (cm) |
| Atendimento | Código, data, cliente, animal, funcionário |

### Filtros dos relatórios

| Página | Filtros disponíveis |
|---|---|
| Clientes | Nome |
| Funcionários | Nome, Qualificação |
| Animais | Nome |
| Atendimentos | Cliente, Animal, Funcionário, Data (de/até) |

---

## 🛠️ Tecnologias

| Item | Utilizado |
|---|---|
| Ambiente de desenvolvimento | VS Code + XAMPP |
| Linguagem / back-end | PHP 8.1 ou superior (puro, sem framework), arquitetura MVC própria |
| Servidor web | Apache (XAMPP local e InfinityFree) ou servidor embutido do PHP |
| SGBD | MySQL / MariaDB, acessado via PDO (`pdo_mysql`) |
| Frameworks | Nenhum no back-end; Bootstrap 5.2.1 no front-end |
| Bibliotecas | [Bootstrap 5.2.1](https://getbootstrap.com/docs/5.2/) e [Bootstrap Icons 1.13.2](https://icons.getbootstrap.com/), ambos via CDN |
| Front-end | HTML5, CSS3 e JavaScript (vanilla) |

Como Bootstrap e Bootstrap Icons são carregados por CDN, é necessária conexão com a internet para a página ser exibida corretamente.

---

## 📁 Estrutura de pastas

```
htdocs/
├── .htaccess              # rewrite das rotas e bloqueio de app/ e database/
├── index.php              # front controller
├── assets/                # style.css, modal.js, relatorio.js, logo e favicon
├── app/
│   ├── bootstrap.php      # autoload e funções auxiliares
│   ├── routes.php         # rotas
│   ├── config.php         # credenciais do banco (criar, ver abaixo)
│   ├── core/              # Router, Database, Model, Controller, CrudController
│   ├── models/            # Cliente, Funcionario, Animal, Atendimento
│   ├── controllers/       # Home + um controller por entidade
│   └── views/             # layout/, home/ e crud/
└── database/
    └── schema.sql         # criação das tabelas
```

---

## 🚀 Instalação e execução

Requisitos: PHP 8.1+ com a extensão `pdo_mysql` e um servidor MySQL/MariaDB com phpMyAdmin (o XAMPP já inclui tudo isso).

### 1. Enviar os arquivos para o ambiente de execução

- **Servidor (InfinityFree):** envie todo o conteúdo do projeto por FTP ou pelo gerenciador de arquivos **diretamente em `htdocs/`**, mantendo a estrutura acima.
- **Máquina local:** copie o projeto para uma pasta de sua escolha ou para `C:\xampp\htdocs\`.

> Os caminhos do sistema são absolutos (`/assets/...`, `/clientes`). Por isso, o projeto deve ficar na **raiz** do servidor, e não em uma subpasta como `htdocs/petshop/`.

### 2. Criar o arquivo `app/config.php`

Esse arquivo guarda as credenciais do banco e **não deve ser versionado** (adicione-o ao `.gitignore`). Crie-o a partir do modelo abaixo:

```php
<?php
return [
    'host'    => 'localhost',          // local: localhost | InfinityFree: sqlXXX.infinityfree.com (veja no painel)
    'banco'   => 'nome_do_banco',      // o nome exato do banco criado
    'usuario' => 'usuario_do_banco',   // local (XAMPP): root
    'senha'   => 'senha_do_banco',     // local (XAMPP): vazia
];
```

O `host` deve conter apenas o nome do servidor, sem `http://` e sem porta.

### 3. Criar as tabelas (phpMyAdmin)

1. Crie o banco de dados (no InfinityFree, pelo painel *MySQL Databases*; no XAMPP, pelo phpMyAdmin em `http://localhost/phpmyadmin`).
2. Selecione o banco criado e abra a aba **Importar**.
3. Envie o arquivo `database/schema.sql` e clique em **Importar**. Se preferir, cole o conteúdo do arquivo na aba **SQL** e execute.

Esse passo é feito uma única vez por banco: o sistema **não** cria as tabelas automaticamente.

### 4. Executar

**Opção A: servidor embutido do PHP (local).** Com o MySQL do XAMPP iniciado, na pasta do projeto:

```bash
php -S localhost:8000 -t . index.php
```

Acesse `http://localhost:8000`. No Windows com XAMPP, o executável pode ser chamado por `C:\xampp\php\php.exe`.

**Opção B: Apache (XAMPP ou hospedagem).** Deixe todos os arquivos na raiz de `htdocs/`, com o `mod_rewrite` habilitado (o `.htaccess` já está incluído). No XAMPP, inicie Apache e MySQL e acesse `http://localhost`. No InfinityFree, acesse o endereço do site.

---

## 🔒 Observações de segurança

- Todas as consultas ao banco usam *prepared statements* (PDO).
- A saída HTML é escapada para evitar XSS.
- O `.htaccess` bloqueia o acesso direto às pastas `app/` e `database/` e a arquivos `.sql`.
- O sistema **não possui autenticação**, pois ela não faz parte da especificação do trabalho.

---

## 👥 Autores

| Nome | RA |
|---|---|
| Pedro Henrique Martins Alcantara | 145130 |
| Raphael Henrique Teixeira e Silva | 147190 |