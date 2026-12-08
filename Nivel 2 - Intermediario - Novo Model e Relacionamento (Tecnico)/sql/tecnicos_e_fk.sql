CREATE TABLE tecnicos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especialidade VARCHAR(80) NOT NULL,
    ativo SMALLINT NOT NULL DEFAULT 1
);


-- 4. TABELA DE CHAMADOS COM RELACIONAMENTO (Exercícios 1, 2 e 3)

CREATE TABLE chamados (
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    descricao TEXT NOT NULL,
    prioridade prioridade_chamado NOT NULL DEFAULT 'Media',
    status status_chamado NOT NULL DEFAULT 'Aberto',
    tecnico_id INT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_chamado_tecnico
        FOREIGN KEY (tecnico_id) REFERENCES tecnicos(id)
        ON DELETE SET NULL
);


-- 5. CARGA INICIAL DE DADOS PARA TESTE 

INSERT INTO tecnicos (nome, especialidade, ativo) VALUES
('Carlos Mendes', 'Redes e Infraestrutura', 1),
('Fernanda Lima', 'Hardware e Suporte N1', 1),
('Roberto Alves', 'Sistemas e Banco de Dados', 0);

INSERT INTO chamados (titulo, descricao, prioridade, status, tecnico_id) VALUES
('Servidor de arquivos offline', E'O compartilhamento \\\\SRV01 não responde na rede interna.', 'Alta', 'Aberto', 1),
('Troca de teclado estação 14', 'Tecla Enter danificada no setor financeiro.', 'Baixa', 'Concluido', 2),
('Lentidão no sistema ERP', 'Usuários relatam travamentos ao emitir notas fiscais.', 'Alta', 'Em Andamento', 1),
('Impressora sem rede', 'Impressora do RH não responde ao ping (sem técnico atribuído ainda).', 'Media', 'Aberto', NULL);


-- 6. CONSULTAS DE VERIFICAÇÃO

SELECT * FROM tecnicos;

SELECT c.id, c.titulo, c.prioridade, c.status, t.nome AS tecnico_nome
FROM chamados c
LEFT JOIN tecnicos t ON c.tecnico_id = t.id
ORDER BY c.id DESC;