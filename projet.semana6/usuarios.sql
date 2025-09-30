CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL, -- futuramente criptografada com password_hash
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
