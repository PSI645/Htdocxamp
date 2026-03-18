-- ============================================================
-- Sistema de Gestão de Futebol - Banco de Dados
-- Arquivo: bdFutebol1603.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS bdFutebol1603
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bdFutebol1603;

-- ------------------------------------------------------------
-- Tabela: pais
-- ------------------------------------------------------------
CREATE TABLE pais (
    pais_id INT PRIMARY KEY AUTO_INCREMENT,
    nome_pais VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabela: estado
-- ------------------------------------------------------------
CREATE TABLE estado (
    estado_id INT PRIMARY KEY AUTO_INCREMENT,
    nome_estado VARCHAR(100) NOT NULL,
    pais_id INT,
    FOREIGN KEY (pais_id) REFERENCES pais(pais_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabela: cidades
-- ------------------------------------------------------------
CREATE TABLE cidades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    estado_id INT,
    nome VARCHAR(100) NOT NULL,
    FOREIGN KEY (estado_id) REFERENCES estado(estado_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabela: posicoes
-- ------------------------------------------------------------
CREATE TABLE posicoes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabela: uniformes
-- ------------------------------------------------------------
CREATE TABLE uniformes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tipo ENUM('calção','meião','camisa') DEFAULT NULL,
    nome VARCHAR(255) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabela: tecnicos
-- ------------------------------------------------------------
CREATE TABLE tecnicos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(255) DEFAULT NULL,
    descricao VARCHAR(100),
    foto VARCHAR(255) DEFAULT NULL,
    data_nascimento DATE DEFAULT NULL,
    data_falecimento DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabela: competicoes
-- ------------------------------------------------------------
CREATE TABLE competicoes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(255) DEFAULT NULL,
    internacional INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabela: jogadores
-- ------------------------------------------------------------
CREATE TABLE jogadores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    posicao_id INT,
    nome VARCHAR(255) DEFAULT NULL,
    nome_real VARCHAR(255) DEFAULT NULL,
    descricao VARCHAR(255) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    data_nascimento DATE DEFAULT NULL,
    data_falecimento DATE DEFAULT NULL,
    id_cid_nas INT,
    FOREIGN KEY (posicao_id) REFERENCES posicoes(id) ON DELETE SET NULL,
    FOREIGN KEY (id_cid_nas) REFERENCES cidades(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Dados iniciais
-- ============================================================

INSERT INTO pais (nome_pais) VALUES
('Brasil'), ('Argentina'), ('Portugal'), ('Espanha');

INSERT INTO estado (nome_estado, pais_id) VALUES
('São Paulo', 1), ('Rio de Janeiro', 1),
('Buenos Aires', 2), ('Lisboa', 3);

INSERT INTO cidades (estado_id, nome) VALUES
(1, 'Santos'), (1, 'São Paulo'), (2, 'Rio de Janeiro'),
(3, 'La Plata'), (4, 'Lisboa');

INSERT INTO posicoes (nome) VALUES
('Goleiro'), ('Zagueiro'), ('Lateral'), ('Meio Campo'), ('Atacante');

INSERT INTO uniformes (tipo, nome, foto) VALUES
('camisa', 'Camisa Titular', 'camisa_titular.png'),
('camisa', 'Camisa Reserva', 'camisa_reserva.png'),
('calção', 'Calção Branco', 'calcao_branco.png'),
('meião', 'Meião Preto', 'meiao_preto.png');

INSERT INTO tecnicos (nome, descricao, foto, data_nascimento, data_falecimento) VALUES
('Telê Santana', 'Treinador histórico do futebol brasileiro', 'tele.png', '1931-07-26', '2006-04-21'),
('Luiz Felipe Scolari', 'Técnico campeão mundial 2002', 'felipao.png', '1948-11-09', NULL),
('Pep Guardiola', 'Treinador espanhol famoso pelo tiki-taka', 'pep.png', '1971-01-18', NULL);

INSERT INTO competicoes (nome, internacional) VALUES
('Campeonato Brasileiro', 0), ('Copa do Brasil', 0),
('Copa Libertadores', 1), ('Copa do Mundo', 1);

INSERT INTO jogadores (posicao_id, nome, nome_real, descricao, foto, data_nascimento, data_falecimento, id_cid_nas) VALUES
(5, 'Pelé', 'Edson Arantes do Nascimento', 'Considerado um dos maiores jogadores da história', 'pele.png', '1940-10-23', '2022-12-29', 1),
(4, 'Zico', 'Arthur Antunes Coimbra', 'Ídolo do Flamengo e da seleção brasileira', 'zico.png', '1953-03-03', NULL, 3),
(5, 'Messi', 'Lionel Andrés Messi', 'Craque argentino multicampeão', 'messi.png', '1987-06-24', NULL, 4),
(3, 'Cafu', 'Marcos Evangelista de Morais', 'Lateral direito campeão do mundo', 'cafu.png', '1970-06-07', NULL, 2);
