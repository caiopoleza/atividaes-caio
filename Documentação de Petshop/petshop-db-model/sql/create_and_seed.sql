CREATE DATABASE petshop_db;
USE petshop_db;

CREATE TABLE Cliente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(11) UNIQUE NOT NULL,
    telefone VARCHAR(15),
    email VARCHAR(100)
);

CREATE TABLE Pet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    nome VARCHAR(100) NOT NULL,
    especie ENUM('Cachorro', 'Gato', 'Pássaro', 'Outro') NOT NULL,
    porte ENUM('Pequeno', 'Médio', 'Grande') NOT NULL,
    nascimento DATE,
    FOREIGN KEY (cliente_id) REFERENCES Cliente(id) ON DELETE CASCADE
);

CREATE TABLE Servico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) UNIQUE NOT NULL,
    preco DECIMAL(10, 2) CHECK (preco >= 0),
    duracao_min INT CHECK (duracao_min > 0)
);

CREATE TABLE Agendamento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT,
    servico_id INT,
    data_hora DATETIME NOT NULL,
    status ENUM('agendado', 'concluido', 'cancelado') NOT NULL,
    observacoes TEXT,
    FOREIGN KEY (pet_id) REFERENCES Pet(id) ON DELETE CASCADE,
    FOREIGN KEY (servico_id) REFERENCES Servico(id) ON DELETE CASCADE,
    INDEX (data_hora)
);

INSERT INTO Cliente (nome, cpf, telefone, email) VALUES
('João Silva', '12345678901', '11987654321', 'joao@example.com'),
('Maria Oliveira', '10987654321', '11876543210', 'maria@example.com'),
('Carlos Pereira', '11223344556', '11765432109', 'carlos@example.com');

INSERT INTO Pet (cliente_id, nome, especie, porte, nascimento) VALUES
(1, 'Rex', 'Cachorro', 'Grande', '2020-01-15'),
(1, 'Miau', 'Gato', 'Médio', '2019-05-20'),
(2, 'Tweety', 'Pássaro', 'Pequeno', '2021-03-10');

INSERT INTO Servico (nome, preco, duracao_min) VALUES
('Banho', 50.00, 30),
('Tosa', 70.00, 45),
('Vacina', 100.00, 15);

INSERT INTO Agendamento (pet_id, servico_id, data_hora, status, observacoes) VALUES
(1, 1, '2023-10-15 10:00:00', 'agendado', 'Banho semanal'),
(2, 2, '2023-10-16 11:00:00', 'agendado', 'Tosa de verão'),
(3, 3, '2023-10-17 09:00:00', 'agendado', 'Vacinação anual');