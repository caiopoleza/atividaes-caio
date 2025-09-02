-- SQL Queries for Petshop Database

-- Query to list upcoming appointments
SELECT 
    a.id AS agendamento_id,
    c.nome AS cliente_nome,
    p.nome AS pet_nome,
    s.nome AS servico_nome,
    a.data_hora,
    a.status
FROM 
    Agendamento a
JOIN 
    Pet p ON a.pet_id = p.id
JOIN 
    Cliente c ON p.cliente_id = c.id
JOIN 
    Servico s ON a.servico_id = s.id
WHERE 
    a.data_hora > NOW()
ORDER BY 
    a.data_hora;

-- Query to retrieve pets for a specific client
SELECT 
    p.id AS pet_id,
    p.nome AS pet_nome,
    p.especie,
    p.porte,
    p.nascimento
FROM 
    Pet p
JOIN 
    Cliente c ON p.cliente_id = c.id
WHERE 
    c.id = ?;  -- Replace ? with the specific client ID

-- Query to identify the most scheduled services
SELECT 
    s.id AS servico_id,
    s.nome AS servico_nome,
    COUNT(a.id) AS total_agendamentos
FROM 
    Servico s
LEFT JOIN 
    Agendamento a ON s.id = a.servico_id
GROUP BY 
    s.id, s.nome
ORDER BY 
    total_agendamentos DESC;