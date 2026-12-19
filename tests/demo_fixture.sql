-- Dados totalmente ficticios. Somente banco descartavel de CI.
INSERT INTO clientes(nome,email) VALUES ('Cliente Demo A','cliente-a@example.invalid'),('Cliente Demo B','cliente-b@example.invalid');
INSERT INTO produtos(nome,tipo,categoria,preco,estoque,estoque_minimo) VALUES ('Capa protetora','produto','Acessorios',39.90,25,5),('Tela de reposicao','peca','Pecas',189.90,8,2),('Carregador USB-C','produto','Acessorios',79.90,12,3);

SET @c=(SELECT MIN(id) FROM clientes);
SET @c2=(SELECT MAX(id) FROM clientes);
INSERT INTO ordens_servico (token,cliente_id,aparelho,marca,modelo,defeito_relatado,valor_servico,total,prazo_entrega,status) VALUES ('demo-os-1',@c,'Celular Demo A','Exemplo','Modelo A','Tela danificada',180,180,DATE_ADD(CURRENT_DATE,INTERVAL 2 DAY),'em_conserto'),('demo-os-2',@c2,'Celular Demo B','Exemplo','Modelo B','Bateria desgastada',120,120,DATE_ADD(CURRENT_DATE,INTERVAL 3 DAY),'aguardando_aprovacao');
