CREATE TABLE IF NOT EXISTS cliente (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    nome     TEXT NOT NULL,
    telefone TEXT NOT NULL,
    email    TEXT NOT NULL,
    rg       TEXT NOT NULL,
    cpf      TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS funcionario (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    nome             TEXT NOT NULL,
    matricula        TEXT NOT NULL UNIQUE,
    qualificacao     TEXT NOT NULL,
    descricao_funcao TEXT NOT NULL,
    carga_horaria    INTEGER NOT NULL
);

CREATE TABLE IF NOT EXISTS animal (
    id     INTEGER PRIMARY KEY AUTOINCREMENT,
    nome   TEXT NOT NULL,
    peso   REAL NOT NULL,
    altura REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS atendimento (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    codigo         TEXT NOT NULL UNIQUE,
    data           TEXT NOT NULL,
    cliente_id     INTEGER NOT NULL REFERENCES cliente(id)     ON DELETE RESTRICT,
    animal_id      INTEGER NOT NULL REFERENCES animal(id)      ON DELETE RESTRICT,
    funcionario_id INTEGER NOT NULL REFERENCES funcionario(id) ON DELETE RESTRICT
);
