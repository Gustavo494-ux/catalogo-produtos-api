-- schema.sql - Mini Ecommerce Slim Framework
-- Banco: catalogo_produtos
-- MySQL 8.0+ / MariaDB 10.6+
-- Executar: mysql -u root -p catalogo_produtos < schema.sql

CREATE DATABASE IF NOT EXISTS catalogo_produtos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catalogo_produtos;

-- Tabela usuarios
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    perfil ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_perfil (perfil)
);

-- Tabela produtos
CREATE TABLE produtos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (preco >= 0),
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nome (nome),
    INDEX idx_ativo (ativo),
    INDEX idx_preco (preco)
);

-- Tabela estoque (somente consulta, atualizado via triggers movimentacao)
CREATE TABLE estoque (
    id INT PRIMARY KEY AUTO_INCREMENT,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 0 CHECK (quantidade >= 0),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    UNIQUE KEY uk_produto (produto_id),
    INDEX idx_produto (produto_id)
);

-- Tabela clientes
CREATE TABLE clientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    cpf VARCHAR(14),
    endereco TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_cpf (cpf)
);

-- Tabela movimento (INTERNA - controle estoque)
CREATE TABLE movimento (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cliente_id INT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('pendente', 'pago', 'cancelado') NOT NULL DEFAULT 'pendente',
    tipo_movimento ENUM('entrada', 'saida') NOT NULL,
    observacao TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
    INDEX idx_cliente (cliente_id),
    INDEX idx_tipo_status (tipo_movimento, status),
    INDEX idx_data (created_at)
);

-- Tabela movimento_produtos (itens do movimento)
CREATE TABLE movimento_produtos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    movimento_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL CHECK (quantidade > 0),
    preco_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) GENERATED ALWAYS AS (quantidade * preco_unitario) STORED,
    FOREIGN KEY (movimento_id) REFERENCES movimento(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE RESTRICT,
    INDEX idx_movimento (movimento_id),
    INDEX idx_produto (produto_id)
);

-- TRIGGER: Atualiza estoque automaticamente após INSERT em movimento_produtos
DELIMITER //
CREATE TRIGGER trg_movimento_produtos_after_insert AFTER INSERT ON movimento_produtos
FOR EACH ROW
BEGIN
    DECLARE novo_estoque INT DEFAULT 0;
    
    -- Calcula novo estoque baseado no tipo do movimento pai
    IF (SELECT tipo_movimento FROM movimento WHERE id = NEW.movimento_id) = 'entrada' THEN
        SET novo_estoque = (SELECT COALESCE(quantidade, 0) FROM estoque WHERE produto_id = NEW.produto_id) + NEW.quantidade;
    ELSE -- saida
        SET novo_estoque = (SELECT COALESCE(quantidade, 0) FROM estoque WHERE produto_id = NEW.produto_id) - NEW.quantidade;
    END IF;
    
    -- Atualiza ou insere no estoque
    INSERT INTO estoque (produto_id, quantidade, updated_at) 
    VALUES (NEW.produto_id, novo_estoque, CURRENT_TIMESTAMP)
    ON DUPLICATE KEY UPDATE quantidade = novo_estoque, updated_at = CURRENT_TIMESTAMP;
END//

-- TRIGGER: Reverso estoque ao cancelar movimento (status='cancelado')
CREATE TRIGGER trg_movimento_update_cancelado AFTER UPDATE ON movimento
FOR EACH ROW
BEGIN
    IF OLD.status != 'cancelado' AND NEW.status = 'cancelado' THEN
        -- Reverso movimentacao_produtos
        INSERT INTO movimento_produtos (movimento_id, produto_id, quantidade, preco_unitario)
        SELECT NEW.id, mp.produto_id, -mp.quantidade, mp.preco_unitario
        FROM movimento_produtos mp WHERE mp.movimento_id = NEW.id;
    END IF;
END//
DELIMITER ;

-- DADOS INICIAIS (Admin padrão)
INSERT INTO usuarios (email, senha_hash, perfil) VALUES 
('admin@exemplo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- VIEWs para relatórios
CREATE VIEW vw_estoque_completo AS
SELECT p.id, p.nome, p.preco, COALESCE(e.quantidade, 0) as quantidade, e.updated_at
FROM produtos p LEFT JOIN estoque e ON p.id = e.produto_id
WHERE p.ativo = 1;

CREATE VIEW vw_movimentos_resumo AS
SELECT m.id, m.total, m.status, m.tipo_movimento, m.observacao, 
       c.nome as cliente_nome, m.created_at
FROM movimento m LEFT JOIN clientes c ON m.cliente_id = c.id;

-- Validação final
SHOW TABLES;
SELECT DATABASE() as 'Banco atual';
SELECT 'Schema catalogo_produtos criado com sucesso!' AS status;
