CREATE TABLE IF NOT EXISTS tarefas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titulo      VARCHAR(100)  NOT NULL,
    descricao   TEXT,
    responsavel VARCHAR(100)  NOT NULL,
    prioridade  ENUM('baixa', 'media', 'alta') DEFAULT 'media',
    status      ENUM('pendente', 'em_andamento', 'concluida') DEFAULT 'pendente',
    prazo       DATE,
    criado_em   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tarefas (titulo, descricao, responsavel, prioridade, status, prazo) VALUES
('Revisar proposta comercial', 'Analisar e aprovar a proposta enviada pelo cliente Acme Corp.', 'Ana Souza', 'alta', 'em_andamento', '2026-06-05'),
('Atualizar documentação do sistema', 'Reescrever o manual de uso do módulo financeiro.', 'Carlos Lima', 'media', 'pendente', '2026-06-15'),
('Reunião com equipe de vendas', 'Alinhamento sobre metas do trimestre.', 'Beatriz Costa', 'baixa', 'concluida', '2026-05-20'),
('Deploy da versão 2.4', 'Publicar nova versão em produção após testes de homologação.', 'Diego Martins', 'alta', 'pendente', '2026-06-10');

CREATE USER IF NOT EXISTS 'exporter'@'%' IDENTIFIED BY 'exp0rter123' WITH MAX_USER_CONNECTIONS 3;
GRANT PROCESS, REPLICATION CLIENT, SELECT ON *.* TO 'exporter'@'%';
FLUSH PRIVILEGES;
