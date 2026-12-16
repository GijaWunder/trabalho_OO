create table artistas(
    id INT AUTO_INCREMENT NOT NULL,
    
    /*Tipo de artista: C(cantor), B(banda), D(dublador) e A(ator)*/
    tipo VARCHAR(1) NOT NULL,
    
    /*oq todos tem em comum*/
    nome VARCHAR(70) NOT NULL,
    anosCarreira int NOT NULL,
    
    /*cantor*/
    generoMusical VARCHAR(70),
    /*album int, excluido*/
    
    /*banda, herda do cantor tbm, excluido*/
    /*integrantes int, excluido*/
    
    /*dublador*/
    atuacao varchar(100),
    
    /*ator, herda do cantor tbm, excluido*/
    oscar varchar(10),

    /*todos, adicionado*/
    nacionalidade varchar(10),
    
    CONSTRAINT pk_artistas PRIMARY KEY (id)
);