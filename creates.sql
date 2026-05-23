CREATE TABLE livro (
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    isbn VARCHAR(13) NOT NULL
);

CREATE TABLE veiculo (
    placa VARCHAR(7) NOT NULL,
    modelo VARCHAR(150) NOT NULL,
    marca VARCHAR(150) NOT NULL
);

CREATE TABLE paciente (
    nmcompleto VARCHAR(150) NOT NULL,
    numprontuario SERIAL NOT NULL,
    tiposanguineo CHAR(3) NOT NULL
);

CREATE TABLE evento (
    nmevento VARCHAR(150) NOT NULL,
    dataevento DATE NOT NULL,
    localevento VARCHAR(150) NOT NULL
);

CREATE TABLE curso (
    nmcurso VARCHAR(150) NOT NULL,
    cargahoraria INT NOT NULL,
    categoria VARCHAR(150) NOT NULL
);