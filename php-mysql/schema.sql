CREATE TABLE IF NOT EXISTS users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','guest') NOT NULL DEFAULT 'guest',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reservas (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(150) NOT NULL,
 telefone VARCHAR(40) NOT NULL,
 email VARCHAR(190) NOT NULL,
 check_in DATE NOT NULL,
 check_out DATE NOT NULL,
 adultos TINYINT UNSIGNED NOT NULL,
 criancas TINYINT UNSIGNED NOT NULL DEFAULT 0,
 idades_criancas VARCHAR(255) DEFAULT NULL,
 mensagem TEXT DEFAULT NULL,
 status ENUM('pendente','confirmada','cancelada') NOT NULL DEFAULT 'pendente',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_reservas_status (status),
 INDEX idx_reservas_checkin (check_in)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS videos (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 titulo VARCHAR(180) NOT NULL,
 descricao TEXT DEFAULT NULL,
 url VARCHAR(1000) NOT NULL,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 ordem INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Depois de importar o SQL, crie o primeiro administrador pela tela de instalação descrita no README.
