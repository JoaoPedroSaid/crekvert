-- CrekVert | MySQL 8 / MariaDB
-- Instalação e atualização não destrutivas. Preserva a tabela usuarios anterior.
CREATE DATABASE IF NOT EXISTS crekvert
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crekvert;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(30) NOT NULL,
    email VARCHAR(120) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_username (username),
    UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categorias (
    slug VARCHAR(40) NOT NULL,
    nome VARCHAR(80) NOT NULL,
    PRIMARY KEY (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categorias (slug, nome) VALUES
    ('temperatura','Temperatura'), ('energia','Energia'), ('pressao','Pressão'),
    ('tempo','Tempo'), ('velocidade','Velocidade'), ('comprimento','Comprimento'),
    ('massa','Massa'), ('volume','Volume'), ('area','Área'), ('angulo','Ângulo'),
    ('armazenamento','Armazenamento'), ('moeda','Moeda')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

CREATE TABLE IF NOT EXISTS historico_conversoes (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id INT UNSIGNED NOT NULL,
    categoria_slug VARCHAR(40) NOT NULL,
    unidade_origem VARCHAR(30) NOT NULL,
    unidade_destino VARCHAR(30) NOT NULL,
    valor DOUBLE NOT NULL,
    resultado DOUBLE NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_historico_usuario (usuario_id, id),
    KEY idx_historico_categoria (categoria_slug),
    CONSTRAINT fk_historico_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE RESTRICT,
    CONSTRAINT fk_historico_categoria FOREIGN KEY (categoria_slug)
        REFERENCES categorias(slug) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Planos/pagamentos antigos, se existirem, não são usados e não são apagados.
