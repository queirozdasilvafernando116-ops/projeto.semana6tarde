CREATE TABLE pizzas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(8,2) NOT NULL,
    categoria ENUM('Tradicional','Especial','Doce') NOT NULL,
    imagem VARCHAR(255) -- caminho para foto da pizza
);
