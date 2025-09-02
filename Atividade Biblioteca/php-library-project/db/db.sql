CREATE TABLE autores (
    id_autor INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    nacionalidade VARCHAR(100),
    ano_nascimento YEAR CHECK (ano_nascimento <= YEAR(CURDATE()))
);

CREATE TABLE livros (
    id_livro INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    genero VARCHAR(100),
    ano_publicacao YEAR CHECK (ano_publicacao > 1500 AND ano_publicacao <= YEAR(CURDATE())),
    id_autor INT,
    FOREIGN KEY (id_autor) REFERENCES autores(id_autor)
);

CREATE TABLE leitores (
    id_leitor INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    telefone VARCHAR(20)
);

CREATE TABLE emprestimos (
    id_emprestimo INT AUTO_INCREMENT PRIMARY KEY,
    id_livro INT,
    id_leitor INT,
    data_emprestimo DATE NOT NULL,
    data_devolucao DATE,
    FOREIGN KEY (id_livro) REFERENCES livros(id_livro),
    FOREIGN KEY (id_leitor) REFERENCES leitores(id_leitor),
    CHECK (data_devolucao IS NULL OR data_devolucao >= data_emprestimo)
);

INSERT INTO autores (nome, nacionalidade, ano_nascimento) VALUES
('J.K. Rowling', 'Britânica', 1965),
('George R.R. Martin', 'Americana', 1948),
('J.R.R. Tolkien', 'Britânica', 1892);

INSERT INTO livros (titulo, genero, ano_publicacao, id_autor) VALUES
('Harry Potter e a Pedra Filosofal', 'Fantasia', 1997, 1),
('A Guerra dos Tronos', 'Fantasia', 1996, 2),
('O Senhor dos Anéis', 'Fantasia', 1954, 3);

INSERT INTO leitores (nome, email, telefone) VALUES
('Alice Silva', 'alice@example.com', '123456789'),
('Bob Santos', 'bob@example.com', '987654321'),
('Carlos Oliveira', 'carlos@example.com', '456789123');

INSERT INTO emprestimos (id_livro, id_leitor, data_emprestimo) VALUES
(1, 1, '2023-01-15'),
(2, 2, '2023-02-20');