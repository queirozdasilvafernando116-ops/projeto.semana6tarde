-- banco_instala.sql
CREATE DATABASE IF NOT EXISTS pizzaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pizzaria;

-- usuarios
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  senha VARCHAR(255) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- pizzas
CREATE TABLE pizzas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  descricao TEXT,
  preco DECIMAL(8,2) NOT NULL,
  categoria VARCHAR(50) NOT NULL,
  imagem VARCHAR(255),
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- pedidos
CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  total DECIMAL(8,2) NOT NULL,
  status VARCHAR(50) DEFAULT 'pendente',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- itens_pedido
CREATE TABLE itens_pedido (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  pizza_id INT NOT NULL,
  quantidade INT NOT NULL DEFAULT 1,
  preco_unitario DECIMAL(8,2) NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  FOREIGN KEY (pizza_id) REFERENCES pizzas(id) ON DELETE CASCADE
);

-- Inserir usuário de teste (senha: 123)
INSERT INTO usuarios (nome, email, senha) VALUES ('Cliente Teste','cliente@teste.com', '123');

-- Inserir pizzas iniciais
INSERT INTO pizzas (nome, descricao, preco, categoria, imagem) VALUES
('Mussarela','Queijo mussarela derretido com orégano',35.00,'Tradicional', NULL),
('Calabresa','Calabresa fatiada com cebola e azeitona',38.00,'Tradicional', NULL),
('Portuguesa','Presunto, ovo, cebola, pimentão e azeitonas',35.00,'Tradicional', NULL),
('Frango com Catupiry','Frango desfiado coberto com catupiry',35.00,'Especial', NULL),
('Quatro Queijos','Mussarela, provolone, gorgonzola e parmesão',30.00,'Especial', NULL),
('Bacon','Mussarela, bacon crocante e orégano',34.00,'Especial', NULL),
('Chocolate','Chocolate ao leite derretido com granulado',30.00,'Doce', NULL),
('Romeu e Julieta','Queijo mussarela e goiabada cremosa',32.00,'Doce', NULL),
('Banana com Canela','Banana caramelizada com canela e açúcar',38.00,'Doce', NULL);
