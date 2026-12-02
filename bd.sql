CREATE DATABASE acientista;

USE acientista;

CREATE TABLE usuario(
    id_usuario int AUTO_INCREMENT PRIMARY KEY NOT null,
    nome varchar(200) not null,
    email varchar(200) not null,
    senha varchar(200) not null,
    tipo_usuario boolean DEFAULT 0
);
    
CREATE TABLE oportunidade(
    id_oportunidade int AUTO_INCREMENT PRIMARY KEY not null,
    nome varchar(400) not null,
    descricao text not null,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_inicio date,
    data_termino date,
    prazo_inscricao date not null,
    foto varchar(400),
    link varchar(400),
    exclusivo boolean default 0 not null,
    pais ENUM (
    'Afeganistão', 'África do Sul', 'Albânia', 'Alemanha', 'Andorra', 'Angola', 
    'Antígua e Barbuda', 'Arábia Saudita', 'Argélia', 'Argentina', 'Armênia', 
    'Austrália', 'Áustria', 'Azerbaijão', 'Bahamas', 'Bangladesh', 'Barbados', 
    'Bahrein', 'Bélgica', 'Belize', 'Benim', 'Bielorrússia', 'Bolívia', 
    'Bósnia e Herzegovina', 'Botsuana', 'Brasil', 'Brunei', 'Bulgária', 
    'Burquina Faso', 'Burundi', 'Butão', 'Cabo Verde', 'Camarões', 'Camboja', 
    'Canadá', 'Catar', 'Cazaquistão', 'Chade', 'Chile', 'China', 'Chipre', 
    'Colômbia', 'Comores', 'Congo-Brazzaville', 'Coreia do Norte', 'Coreia do Sul', 
    'Costa do Marfim', 'Costa Rica', 'Croácia', 'Cuba', 'Dinamarca', 'Djibuti', 
    'Dominica', 'Egito', 'El Salvador', 'Emirados Árabes Unidos', 'Equador', 
    'Eritreia', 'Eslováquia', 'Eslovênia', 'Espanha', 'Estado da Palestina', 
    'Estados Unidos', 'Estônia', 'Eswatini', 'Etiópia', 'Fiji', 'Filipinas', 
    'Finlândia', 'França', 'Gabão', 'Gâmbia', 'Gana', 'Geórgia', 'Granada', 
    'Grécia', 'Guatemala', 'Guiana', 'Guiné', 'Guiné Equatorial', 'Guiné-Bissau', 
    'Haiti', 'Honduras', 'Hungria', 'Iêmen', 'Ilhas Marshall', 'Ilhas Salomão', 
    'Índia', 'Indonésia', 'Irã', 'Iraque', 'Irlanda', 'Islândia', 'Israel', 
    'Itália', 'Jamaica', 'Japão', 'Jordânia', 'Kiribati', 'Kuwait', 'Laos', 
    'Lesoto', 'Letônia', 'Líbano', 'Libéria', 'Líbia', 'Liechtenstein', 
    'Lituânia', 'Luxemburgo', 'Macedônia do Norte', 'Madagascar', 'Malásia', 
    'Malaui', 'Maldivas', 'Mali', 'Malta', 'Marrocos', 'Maurícia', 'Mauritânia', 
    'México', 'Micronésia', 'Moçambique', 'Moldávia', 'Mônaco', 'Mongólia', 
    'Montenegro', 'Myanmar', 'Namíbia', 'Nauru', 'Nepal', 'Nicarágua', 
    'Níger', 'Nigéria', 'Noruega', 'Nova Zelândia', 'Omã', 'Países Baixos', 
    'Palau', 'Panamá', 'Papua-Nova Guiné', 'Paquistão', 'Paraguai', 'Peru', 
    'Polônia', 'Portugal', 'Quênia', 'Quirguistão', 'Reino Unido', 
    'República Centro-Africana', 'República Checa', 'República Democrática do Congo', 
    'República Dominicana', 'Romênia', 'Ruanda', 'Rússia', 'Samoa', 'San Marino', 
    'Santa Lúcia', 'São Cristóvão e Neves', 'São Tomé e Príncipe', 'São Vicente e Granadinhas', 
    'Senegal', 'Serra Leoa', 'Sérvia', 'Seicheles', 'Singapura', 'Síria', 
    'Somália', 'Sri Lanka', 'Sudão', 'Sudão do Sul', 'Suécia', 'Suíça', 
    'Suriname', 'Tailândia', 'Taiwan', 'Tajiquistão', 'Tanzânia', 'Togo', 
    'Tonga', 'Trinidad e Tobago', 'Tunísia', 'Turcomenistão', 'Turquia', 
    'Tuvalu', 'Ucrânia', 'Uganda', 'Uruguai', 'Uzbequistão', 'Vanuatu', 
    'Vaticano', 'Venezuela', 'Vietnã', 'Zâmbia', 'Zimbábue') not null,
   	estado ENUM ('Acre', 'Alagoas', 'Amapá', 'Amazonas', 'Bahia', 'Ceará', 'Distrito Federal', 'Espírito Santo', 'Goiás', 'Maranhão', 'Mato Grosso', 'Mato Grosso do Sul', 'Minas Gerais', 'Pará', 'Paraíba', 'Paraná', 'Pernambuco', 'Piauí', 'Rio de Janeiro', 'Rio Grande do Norte', 'Rio Grande do Sul', 'Rondônia', 'Roraima', 'Santa Catarina', 'São Paulo', 'Sergipe', 'Tocantins'),
    local varchar(200),
    fk_id_categoria int,
    fk_id_usuario_cadastrou INT NOT NULL,
    status ENUM('analise', 'aprovada', 'rejeitada') NOT NULL DEFAULT 'analise',
    fk_id_usuario_aprovou INT NULL
);
    
CREATE TABLE categoria(
    id_categoria int AUTO_INCREMENT PRIMARY KEY NOT null,
    nome varchar(50),
    fk_id_usuario INT
);
    
CREATE TABLE contem(
    fk_id_categoria int,
    fk_id_oportunidade int
);

CREATE TABLE lista (
    id_lista int AUTO_INCREMENT PRIMARY KEY NOT NULL,
    nome varchar(100) NOT NULL,
    fk_id_usuario int NOT NULL
);

CREATE TABLE guarda (
    fk_id_lista int NOT NULL,
    fk_id_oportunidade int NOT NULL,
    PRIMARY KEY (fk_id_lista, fk_id_oportunidade)
);

ALTER TABLE categoria ENGINE INNODB;
ALTER TABLE contem ENGINE INNODB;
ALTER TABLE oportunidade ENGINE INNODB;
ALTER TABLE usuario ENGINE INNODB;
ALTER TABLE lista ENGINE INNODB;
ALTER TABLE guarda ENGINE INNODB;

ALTER TABLE oportunidade ADD FOREIGN KEY (fk_id_categoria) REFERENCES categoria(id_categoria);
ALTER TABLE oportunidade ADD FOREIGN KEY (fk_id_usuario_cadastrou) REFERENCES usuario(id_usuario);
ALTER TABLE oportunidade ADD FOREIGN KEY (fk_id_usuario_aprovou) REFERENCES usuario(id_usuario);
ALTER TABLE contem ADD FOREIGN KEY (fk_id_categoria) REFERENCES categoria(id_categoria);
ALTER TABLE contem ADD FOREIGN KEY (fk_id_oportunidade) REFERENCES oportunidade(id_oportunidade);
ALTER TABLE lista ADD FOREIGN KEY (fk_id_usuario) REFERENCES usuario(id_usuario);
ALTER TABLE guarda ADD FOREIGN KEY (fk_id_lista) REFERENCES lista(id_lista);
ALTER TABLE guarda ADD FOREIGN KEY (fk_id_oportunidade) REFERENCES oportunidade(id_oportunidade);