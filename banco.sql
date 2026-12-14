-- Banco de Dados: ClinFlow - Gestão de Atendimentos em Clínicas
-- Baseado na estrutura do simulado09 com expansão para controle de fila, confirmação e perfis

CREATE DATABASE IF NOT EXISTS clinflow_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinflow_db;

CREATE TABLE IF NOT EXISTS usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('recepcao', 'profissional', 'gestor', 'cliente') DEFAULT 'recepcao',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO usuario (nome, email, senha, perfil) VALUES
('Administrador ClinFlow', 'admin@clinflow.com.br', '0307', 'gestor'),
('Ana Clara (Recepção)', 'recepcao@clinflow.com.br', '1234', 'recepcao'),
('Dr. Ricardo Mendes', 'ricardo@clinflow.com.br', '1234', 'profissional');

CREATE TABLE IF NOT EXISTS paciente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    cpf TEXT NOT NULL,
    telefone VARCHAR(30) NOT NULL,
    email VARCHAR(120) NOT NULL,
    prioridade_legal ENUM('normal', 'idoso', 'gestante', 'pcd', 'lactante') DEFAULT 'normal',
    historico_medico TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cliente_paciente (
    cliente_id INT NOT NULL PRIMARY KEY,
    paciente_id INT NOT NULL UNIQUE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_cliente_paciente_usuario
        FOREIGN KEY (cliente_id) REFERENCES usuario(id) ON DELETE CASCADE,
    CONSTRAINT fk_cliente_paciente_paciente
        FOREIGN KEY (paciente_id) REFERENCES paciente(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS profissional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    registro_conselho VARCHAR(50) NOT NULL,
    especialidade VARCHAR(100) NOT NULL,
    telefone VARCHAR(30) NOT NULL,
    paciente_id INT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_profissional_paciente FOREIGN KEY (paciente_id) REFERENCES paciente(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS agendamento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data_agendamento DATE NOT NULL,
    hora_agendamento TIME NOT NULL,
    procedimento VARCHAR(150) NOT NULL,
    status ENUM('pendente', 'confirmado', 'aguardando', 'em_atendimento', 'concluido', 'cancelado') DEFAULT 'pendente',
    hora_checkin TIME NULL,
    paciente_id INT NOT NULL,
    profissional_id INT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_agendamento_paciente FOREIGN KEY (paciente_id) REFERENCES paciente(id) ON DELETE CASCADE,
    CONSTRAINT fk_agendamento_profissional FOREIGN KEY (profissional_id) REFERENCES profissional(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
