# Requisitos Completos - Mini Ecommerce Slim Framework

**Versão**: 1.0  
**Data**: Janeiro 2026  
**Objetivo**: Projeto demo simples para demonstrar Slim 4, PHP 8.4, arquitetura em camadas e fluxo ecommerce básico.  
**Escopo**: Back-end API REST + sessão carrinho. Sem frontend SPA, pagamentos reais ou complexidades.  
**Tech Stack**: Slim 4, PDO/MySQL, Composer, DevContainers, Monolog, phpdotenv.

## Requisitos Gerais do Sistema

### Funcionais Globais
- **API REST JSON**: Responses padronizadas com `data`, `mensagem`, `erros`. Status HTTP: 200/201/204/400/401/404/422/500.
- **Paginação**: Query params `?page=1&limite=20` em listas (meta: total, paginas).
- **Autenticação**: JWT Bearer para admin/usuarios (exp 1h); clientes por email.
- **Sessão**: Carrinho em `$_SESSION['carrinho']` (array [produto_id => ['qtd', 'preco']]).
- **Validações**: Server-side (campos obrigatórios, tipos, regras negócio). Erros 422 JSON.
- **Logs**: Monolog ERROR/INFO para admin, vendas, exceções.
- **Regra Estoque**: **TODO ajuste de estoque SOMENTE via movimentações entrada/saida**. UPDATE direto na tabela `estoque` **PROIBIDO**.

### Não Funcionais
- **Banco**: MySQL. Transações ACID para movimentações/estoque.
- **Segurança**: bcrypt senhas, PDO prepared, CORS (`*` dev), rate limit login.
- **Performance**: Índices DB, queries <100ms.
- **Configuração**: `.env` (APP_ENV=dev/prod, DB_DSN, JWT_SECRET).
- **Estrutura**: Repository pattern (Controllers → Services → Repositories → PDO).

## Modelo de Dados (Schema Interno)

usuarios: id(PK), email(UQ), senha_hash, perfil(enum:'admin','usuario'), created_at
produtos: id(PK), nome, descricao, preco(decimal), ativo(bool), created_at
estoque: id(PK), produto_id(FK), quantidade(int DEFAULT 1), updated_at
clientes: id(PK), nome, email, telefone, cpf, endereco, created_at
TABELAS INTERNAS (não expostas diretamente)
movimento: id(PK), cliente_id(FK NULL), total(decimal), status(enum:'pendente','pago'), tipo_movimento(enum:'entrada','saida'), observacao(TEXT), created_at
movimento_produtos: id(PK), movimento_id(FK), produto_id(FK), quantidade(int), preco_unitario(decimal)

## Requisitos por Entidade (Nomenclatura Externa)

### 1. Usuários (Admin/Usuarios)
**Funcional**: CRUD usuarios (admin), login/logout, perfil.  
**Regras**: Email único, senha ≥8 chars (bcrypt), perfis controlam acesso.

| Método | Endpoint              | Auth      | Descrição              |
|--------|-----------------------|-----------|------------------------|
| POST   | `/auth/registrar`     | -         | Cria usuario comum     |
| POST   | `/auth/login`         | -         | JWT token              |
| POST   | `/auth/logout`        | usuario   | Invalida token         |
| GET    | `/admin/usuarios`     | admin     | Lista paginada         |
| GET    | `/admin/usuarios/{id}`| admin     | Detalhe                |
| POST   | `/admin/usuarios`     | admin     | Cria                   |
| PUT    | `/admin/usuarios/{id}`| admin     | Atualiza               |
| DELETE | `/admin/usuarios/{id}`| admin     | Deleta                 |
| GET/PUT| `/eu`                 | usuario   | Perfil próprio         |

### 2. Produtos (Catálogo)
**Funcional**: CRUD (admin), listagem pública com estoque atual.  
**Regras**: Preço >0.

| Método | Endpoint                   | Auth  | Descrição                  |
|--------|----------------------------|-------|----------------------------|
| GET    | `/produtos`                | -     | Lista (?busca) + estoque   |
| GET    | `/produtos/{id}`           | -     | Detalhe + estoque          |
| POST   | `/admin/produtos`          | admin | Cria                       |
| PUT    | `/admin/produtos/{id}`     | admin | Atualiza                   |
| DELETE | `/admin/produtos/{id}`     | admin | Deleta/soft                |

### 3. Estoque (Somente Consulta)
**Funcional**: **APENAS consulta** quantidade atual por produto.  
**Regra Crítica**: Ajustes **EXCLUSIVAMENTE** via movimentações internas.

| Método | Endpoint                   | Auth  | Descrição                  |
|--------|----------------------------|-------|----------------------------|
| GET    | `/estoque/{produto}`       | -     | qtd atual (default 0)      |
| GET    | `/admin/estoque/baixo?limite=5` | admin | Produtos baixos       |

### 4. Clientes (Compradores)
**Funcional**: Cria/merge por email, perfil com pedidos.  
**Regras**: Email não único.

| Método | Endpoint            | Auth     | Descrição              |
|--------|---------------------|----------|------------------------|
| POST   | `/clientes`         | -        | Cria/atualiza por email|
| GET    | `/clientes/{id}`    | cliente  | Perfil + pedidos       |
| GET    | `/admin/clientes`   | admin    | Lista paginada         |

### 5. Carrinho (Sessão)
**Funcional**: Adicionar/atualizar/remover/visualizar/limpar. Checa estoque real-time.

| Método | Endpoint                    | Auth | Descrição                  |
|--------|-----------------------------|------|----------------------------|
| POST   | `/carrinho/adicionar/{produto}` | -  | ?qtd=1 (checa estoque)     |
| PUT    | `/carrinho/{produto}`       | -    | Atualiza qtd               |
| DELETE | `/carrinho/{produto}`       | -    | Remove                     |
| GET    | `/carrinho`                 | -    | Itens + total              |
| POST   | `/carrinho/limpar`          | -    | Limpa carrinho             |

### 6. Pedidos (Usuário Final - Saída)
**Nomenclatura Externa**: "Pedidos" = movimentações tipo='saida'.  
**Funcional**: Checkout cria pedido (saida), usuário vê "seus pedidos".
**Status**: pendente → pago/cancelado. `cliente_id` NULL para entradas admin.

| Método | Endpoint            | Auth | Descrição                          |
|--------|---------------------|------|------------------------------------|
| POST   | `/checkout`         | -    | Carrinho → **pedido** (saida)      |
| GET    | `/pedidos`          | cliente | **Meus pedidos** paginados     |
| GET    | `/pedidos/{id}`     | cliente/admin | Detalhe pedido + itens     |

### 7. Compras (Admin - Entrada)
**Nomenclatura Externa**: "Compras" = movimentações tipo='entrada'.  
**Funcional**: Admin cria compras (entrada estoque), gerencia todas movimentações.

| Método | Endpoint                  | Auth  | Descrição                          |
|--------|---------------------------|-------|------------------------------------|
| POST   | `/admin/compras`          | admin | Nova **compra** (entrada)          |
| GET    | `/admin/compras`          | admin | Lista **compras** paginadas        |
| GET    | `/admin/compras/{id}`     | admin | Detalhe compra + itens             |
| GET    | `/admin/movimentos`       | admin | **Todas movimentações** (interno)  |
| PUT    | `/admin/movimentos/{id}`  | admin | Atualiza status (reverte estoque)  |

## Fluxo de Negócio Completo

Admin: POST /admin/compras {itens:[{produto_id:1, qtd:100}]} → cria movimento(entrada), estoque +=100
Público: GET /produtos → POST /carrinho/adicionar → POST /checkout → cria movimento(said), estoque -=qtd
Cliente: GET /pedidos → vê apenas suas saídas
Admin: GET /admin/compras (entradas) + GET /admin/movimentos (tudo)
Cancelar pedido: PUT /admin/movimentos/5 {status:'cancelado'} → estoque +=qtd reverso

## Regras de Negócio Críticas
- **Nomenclatura Interna vs Externa**:
  | Interna (DB)     | Externa (API/Usuário) |
  |------------------|----------------------|
  | movimento(saida)  | **pedidos**          |
  | movimento(entrada)| **compras**         |
  | movimento_produtos | itens movimento   |
- **Estoque**: 100% via `movimento`. Checkout=saida, admin=entrada via `/admin/compras`.
- **Cancelamento**: Reverso automático (saida→entrada, entrada→saida).
- **Visibilidade**: Cliente vê só `/pedidos` (suas saídas). Admin vê tudo.
- **Erros**: 422 "Estoque insuficiente", 401 "Não autorizado".

## Critérios de Aceitação (Demo)
- [ ] Checkout → `/pedidos` (cliente vê "pedido").
- [ ] Admin: `/admin/compras` cria entrada → estoque +.
- [ ] Cancelar pedido → estoque reverso.
- [ ] Sem endpoints UPDATE direto estoque.
- [ ] Logs/Validações OK.
- [ ] Deploy DevContainer OK.

---