create table artistas(
    id INT AUTO_INCREMENT NOT NULL,
    
    /*Tipo de artista: C(cantor), B(banda), D(dublador) e A(ator)*/
    tipo VARCHAR(1) NOT NULL,
    
    /*oq todos tem em comum*/
    nome VARCHAR(70) NOT NULL,
    anosCarreira int NOT NULL,
    
    /*cantor*/
    generoMusical VARCHAR(70),
    album int,
    
    /*banda, herda do cantor tbm*/
    integrantes varchar(150),
    
    /*dublador*/
    atuacao varchar(100),
    
    /*ator, herda do cantor tbm*/
    oscar int,
    
    CONSTRAINT pk_artistas PRIMARY KEY (id)
);