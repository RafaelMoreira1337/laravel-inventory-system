# 📦 Sistema de Inventário — Laravel

Sistema de gestão de inventário desenvolvido em Laravel 10 como projeto de prática e portfólio.

O objetivo é permitir o controlo de produtos, categorias e movimentos de stock, com autenticação de utilizadores e histórico completo das operações.

---

## 🚀 Tecnologias

- PHP 8  
- Laravel 10  
- MySQL  
- Bootstrap 5  
- JavaScript / jQuery  
- Vite  
- Git  

---

## 🧠 Lógica do Sistema

O stock não é alterado diretamente pelo utilizador.  
É sempre atualizado através de movimentos de stock:

- in → entrada de stock  
- out → saída de stock  
- adjust → ajuste manual  

Cada movimento:
- atualiza o stock do produto  
- fica registado no histórico  
- fica associado ao utilizador que o realizou  

Isto garante:
- rastreabilidade  
- histórico completo  
- consistência dos dados  

---

## 🏗 Arquitetura

O projeto segue o padrão MVC (Model–View–Controller):

- Models: Product, Category, StockMovement, User  
- Controllers: lógica de negócio e validação  
- Views (Blade): interface  
- Migrations: estrutura da base de dados  

Utiliza:
- Eloquent ORM  
- Validação de formulários  
- Transações (DB::transaction) para garantir integridade do stock  

---

## ✨ Funcionalidades

- Autenticação (Login e Registo)  
- Gestão de categorias (CRUD)  
- Gestão de produtos (CRUD)  
- Registo de movimentos de stock:
  - Entrada  
  - Saída (com validação de stock disponível)  
  - Ajuste  
- Associação de cada movimento ao utilizador  
- Dashboard com:
  - Total de produtos  
  - Total de categorias  
  - Stock total  
  - Produtos com stock baixo  
  - Valor estimado do inventário  
  - Movimentos recentes  
- Histórico de movimentos por produto  
- API REST protegida com Laravel Sanctum  

---

## 🗄 Estrutura simples da Base de Dados

### products
- id  
- category_id  
- sku  
- name  
- description  
- stock  
- price  

### categories
- id  
- name  

### stock_movements
- id  
- product_id  
- user_id  
- type (in | out | adjust)  
- quantity  
- reason  

### users
- id  
- name  
- email  
- password  


---

## 🛠️ Instalação

    git clone https://github.com/RafaelMoreira1337/laravel-inventory-system.git
    cd laravel-inventory-system
    composer install
    npm install
    cp .env.example .env
    php artisan key:generate

Configurar o ficheiro .env:

    DB_DATABASE=
    DB_USERNAME=
    DB_PASSWORD=

Depois:

    php artisan migrate
    npm run dev
    php artisan serve

Abrir no browser:

    http://127.0.0.1:8000

---

## 🔐 Autenticação

O sistema possui:
- Registo de utilizadores  
- Login com sessões web  
- API protegida por token (Sanctum)  

Cada movimento de stock é associado ao utilizador autenticado.

---

## 🔌 API (resumo)

    POST   /api/login
    GET    /api/products
    GET    /api/products/{id}
    POST   /api/stock-movements

Autenticação via:

    Authorization: Bearer {token}

---

## 📸 Algumas Screenshots

### Login
![Login](screenshots/login.png)

### HomePage
![Home](screenshots/homepage.png)

### ProdutosPage
![Produtos](screenshots/productspage.png)

### CategoriesPage
![Categories](screenshots/categoriespage.png)

### Registar Movimento
![Movimento](screenshots/registarmovimento.png)

### Movimentos Histórico
![HistoricoMovimentos](screenshots/historicomovimentos.png)

---

## 👨‍💻 Autor

Rafael Moreira  

Licenciado em Engenharia Informática  
Projeto desenvolvido para portfólio.

---


