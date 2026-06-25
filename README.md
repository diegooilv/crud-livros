# Trabalho Trimestral

> **Programação para Internet II — IFRS**

Desenvolva um mini sistema web contendo as seguintes funcionalidades.

## 1. Autenticação de Usuário

O sistema deve possuir uma tela de login que realize a autenticação do usuário no banco de dados.

### Requisitos

* Todas as páginas, exceto a de login, devem exigir autenticação prévia do usuário;
* Após o login bem-sucedido, o usuário deve ser redirecionado para a página principal do sistema.

---

## 2. Gerenciamento de Livros

Implemente um CRUD (**Create, Retrieve, Update e Delete**) para a tabela **livros**.

O formulário de cadastro e edição deverá conter, no mínimo, os seguintes campos:

* **Título**
* **Autor**
* **Gênero** (campo do tipo *select*, com os gêneros cadastrados previamente em uma tabela separada chamada **generos**, estabelecendo relação entre as duas tabelas)
* **Editora**
* **Ano de publicação**
* **Indicação** (campo do tipo *radio button*, com as opções):

  * Para crianças
  * Para todas as idades
  * Para adultos

Além disso, implemente um CRUD para a tabela **gêneros**, permitindo o gerenciamento dos gêneros de livros.

Essa tabela pode conter apenas os seguintes campos:

* **id** (PK)
* **gênero**

---

## Banco de Dados

Com base nos requisitos, deve ser modelado o banco de dados, definindo:

* As relações entre as tabelas;
* Os tipos de dados compatíveis com as informações solicitadas.

---

## Recomendáveis / Desejáveis

* A interface do sistema deve seguir um padrão visual coerente, com boa usabilidade;
* Podem ser utilizados frameworks frontend para facilitar o desenvolvimento e manter o layout responsivo;
* Procure evitar a repetição de código, utilizando funções e/ou inclusão de arquivos (por exemplo: menus, conexão com o banco de dados, entre outros).
