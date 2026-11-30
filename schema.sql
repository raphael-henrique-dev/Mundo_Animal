CREATE TABLE cliente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    telefone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    rg VARCHAR(30) NOT NULL,
    cpf VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE funcionario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    matricula VARCHAR(30) NOT NULL UNIQUE,
    qualificacao VARCHAR(100) NOT NULL,
    descricao_funcao VARCHAR(255) NOT NULL,
    carga_horaria INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE animal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    peso DECIMAL(7,2) NOT NULL,
    altura DECIMAL(7,2) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE atendimento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(30) NOT NULL UNIQUE,
    data DATE NOT NULL,
    cliente_id INT NOT NULL,
    animal_id INT NOT NULL,
    funcionario_id INT NOT NULL,
    FOREIGN KEY (cliente_id)     REFERENCES cliente(id)     ON DELETE RESTRICT,
    FOREIGN KEY (animal_id)      REFERENCES animal(id)      ON DELETE RESTRICT,
    FOREIGN KEY (funcionario_id) REFERENCES funcionario(id) ON DELETE RESTRICT
) ENGINE=InnoDB;