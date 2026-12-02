CREATE DATABASE IF NOT EXISTS academia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE academia;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS planos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE,
    valor DECIMAL(10,2) NOT NULL,
    duracao_meses INT NOT NULL,
    descricao VARCHAR(200) NOT NULL,
    beneficios TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefone VARCHAR(15) NOT NULL,
    data_nascimento DATE NOT NULL,
    plano_id INT NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Ativo', 'Inativo') NOT NULL DEFAULT 'Ativo',
    FOREIGN KEY (plano_id) REFERENCES planos(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO usuarios (nome, email, senha) VALUES
('Administrador', 'admin@smartinf.com', '$2y$12$zTG0wdBQqnJMwtjNw9w7ueuXoM4BIx.tTmvz/NOw.cRiRsFAkhXii');

INSERT IGNORE INTO planos (nome, valor, duracao_meses, descricao, beneficios) VALUES
('Mensal', 89.90, 1, 'Plano de 1 mês.', CONCAT('Acesso à musculação', CHAR(10), 'Área de cardio', CHAR(10), 'Acesso durante o horário de funcionamento')),
('Trimestral', 239.90, 3, 'Plano de 3 meses.', CONCAT('Acesso à musculação', CHAR(10), 'Área de cardio', CHAR(10), 'Desconto em relação ao plano mensal')),
('Anual', 799.90, 12, 'Plano de 12 meses.', CONCAT('Acesso à musculação', CHAR(10), 'Área de cardio', CHAR(10), 'Menor valor por mês'));
