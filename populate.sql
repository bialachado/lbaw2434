-------------------------------------------------------
-- CLEAN ALL TABLES
-------------------------------------------------------
TRUNCATE TABLE askLeic.user CASCADE;
TRUNCATE TABLE askLeic.admin CASCADE;
TRUNCATE TABLE askLeic.moderator CASCADE;
TRUNCATE TABLE askLeic.authenticated_user CASCADE;
TRUNCATE TABLE askLeic.verified_user CASCADE;
TRUNCATE TABLE askLeic.question CASCADE;
TRUNCATE TABLE askLeic.tag CASCADE;
TRUNCATE TABLE askLeic.badge CASCADE;
TRUNCATE TABLE askLeic.report CASCADE;
TRUNCATE TABLE askLeic.answer CASCADE;
TRUNCATE TABLE askLeic.vote CASCADE;
TRUNCATE TABLE askLeic.notification CASCADE;
TRUNCATE TABLE askLeic.badge_notification CASCADE;
TRUNCATE TABLE askLeic.question_notification CASCADE;
TRUNCATE TABLE askLeic.answer_notification CASCADE;
TRUNCATE TABLE askLeic.awarded_badges CASCADE;
TRUNCATE TABLE askLeic.answer_to_question CASCADE;
TRUNCATE TABLE askLeic.answer_to_answer CASCADE;
TRUNCATE TABLE askLeic.user_verifies_answer CASCADE;
TRUNCATE TABLE askLeic.user_posts_answer CASCADE;
TRUNCATE TABLE askLeic.question_reports CASCADE;
TRUNCATE TABLE askLeic.answer_reports CASCADE;
TRUNCATE TABLE askLeic.question_has_tag CASCADE;
TRUNCATE TABLE askLeic.vote_on_question CASCADE;
TRUNCATE TABLE askLeic.vote_on_answer CASCADE;
TRUNCATE TABLE askLeic.user_has_notification CASCADE;

--------------------------------------------------------
--POPULATE
--------------------------------------------------------
INSERT INTO askLeic."user" (user_name, first_name, last_name, email_address, password, description)
VALUES 
('ana.silva', 'Ana', 'Silva', 'ana.silva@example.com', 'Ana$1234', 'Estudante de L.EIC apaixonada por desenvolvimento de software.'),
('bruno.santos', 'Bruno', 'Santos', 'bruno.santos@example.com', 'Bruno@2024', 'Futuro engenheiro com interesse em machine learning.'),
('catarina.martins', 'Catarina', 'Martins', 'catarina.martins@example.com', 'C@tarina5', 'Estudante de L.EIC interessada em cibersegurança.'),
('diego.pereira', 'Diego', 'Pereira', 'diego.pereira@example.com', 'D!ego9876', 'Entusiasta da tecnologia focado em IoT e sistemas inteligentes.'),
('elena.gomes', 'Elena', 'Gomes', 'elena.gomes@example.com', 'Elena!2023', 'Estudante dedicada ao desenvolvimento web e design UI/UX.'),
('filipe.brito', 'Filipe', 'Brito', 'filipe.brito@example.com', 'Fil!peB2023', 'Focado em engenharia de software e metodologias ágeis.'),
('guilherme.almeida', 'Guilherme', 'Almeida', 'guilherme.almeida@example.com', 'Gui!Almeida123', 'Estudante de L.EIC com paixão por robótica e automação.'),
('hugo.magalhães', 'Hugo', 'Magalhães', 'hugo.magalhaes@example.com', 'Hug0!Maga', 'Pensador inovador explorando a tecnologia na educação.'),
('isabel.coelho', 'Isabel', 'Coelho', 'isabel.coelho@example.com', 'Isab3l@2023', 'Analista de dados com interesse em big data e analytics.'),
('joao.torres', 'João', 'Torres', 'joao.torres@example.com', 'Jo@oTorres99', 'Desenvolvedor criativo apaixonado por desenvolvimento de jogos.'),
('karla.souza', 'Karla', 'Souza', 'karla.souza@example.com', 'Karla$1234', 'Estudante de L.EIC focada em computação em nuvem.'),
('luan.silveira', 'Luan', 'Silveira', 'luan.silveira@example.com', 'Luan@Silv3', 'Entusiasta de tecnologia e aplicações em negócios.'),
('maria.pinto', 'Maria', 'Pinto', 'maria.pinto@example.com', 'M@riaP123', 'Estudante focada em segurança de redes e protocolos.'),
('nuno.lopes', 'Nuno', 'Lopes', 'nuno.lopes@example.com', 'Nuno$Lop3s', 'Entusiasta de testes de software e qualidade.'),
('olga.santos', 'Olga', 'Santos', 'olga.santos@example.com', 'Olga@2024', 'Estudante dedicada ao desenvolvimento de soluções inovadoras.'),
('paulo.costa', 'Paulo', 'Costa', 'paulo.costa@example.com', 'PauloC@2023', 'Focado em inteligência artificial e suas aplicações práticas.'),
('quiteria.ferreira', 'Quitéria', 'Ferreira', 'quiteria.ferreira@example.com', 'Quit3ria!', 'Entusiasta de metodologias ágeis e gestão de projetos.'),
('rui.teixeira', 'Rui', 'Teixeira', 'rui.teixeira@example.com', 'RuiT@ex123', 'Estudante de L.EIC com paixão por análise de dados.'),
('silvia.reis', 'Silvia', 'Reis', 'silvia.reis@example.com', 'SilviaR@2023', 'Desenvolvedora web focada em front-end e UX.'),
('tiago.nogueira', 'Tiago', 'Nogueira', 'tiago.nogueira@example.com', 'Ti@goN2024', 'Estudante interessado em sistemas de informação e gestão.'),
('ula.silv', 'Ula', 'Silva', 'ula.silva@example.com', 'Ula$1234', 'Fascinada por desenvolvimento sustentável e energias renováveis.'),
('vitor.pereira', 'Vitor', 'Pereira', 'vitor.pereira@example.com', 'Vit0rP@2023', 'Estudante de L.EIC com interesse em microeletrónica.'),
('wellington.s', 'Wellington', 'Silva', 'wellington.silva@example.com', 'W3llington!', 'Apresentador em eventos de tecnologia e inovação.'),
('xenia.garcia', 'Xénia', 'García', 'xenia.garcia@example.com', 'XeN!@2024', 'Entusiasta do design gráfico e visualização de dados.'),
('yara.m', 'Yara', 'Mendes', 'yara.mendes@example.com', 'Yara$2023', 'Interessa-se por programação e desenvolvimento de aplicativos.'),
('zoe.martins', 'Zoe', 'Martins', 'zoe.martins@example.com', 'Zoe@1234', 'Focada em experiências de usuário e design de interface.'),
('andre.f', 'André', 'Ferreira', 'andre.ferreira@example.com', 'A!ndr3F2023', 'Estudante dedicado a soluções tecnológicas inovadoras.'),
('bruno.m', 'Bruno', 'Moura', 'bruno.moura@example.com', 'BrunO$@2024', 'Interesse em redes e cibersegurança.'),
('carla.m', 'Carla', 'Matos', 'carla.matos@example.com', 'C4rla@2023', 'Focada em ciência de dados e machine learning.'),
('daniel.t', 'Daniel', 'Teixeira', 'daniel.teixeira@example.com', 'D@ni3lT2023', 'Entusiasta em desenvolvimento de software ágil.'),
('elaine.b', 'Elaine', 'Barbosa', 'elaine.barbosa@example.com', 'El@ineB2023', 'Interesse em tecnologia educacional e desenvolvimento de apps.'),
('filipe.g', 'Filipe', 'Gomes', 'filipe.gomes@example.com', 'F!lipeG4$', 'Aficionado por automação e otimização de processos.'),
('gabriel.m', 'Gabriel', 'Melo', 'gabriel.melo@example.com', 'Gabriel$123', 'Estudante focado em desenvolvimento web e mobile.'),
('helena.a', 'Helena', 'Alves', 'helena.alves@example.com', 'H3lena@2023', 'Criativa e apaixonada por design e marketing digital.'),
('ivan.l', 'Ivan', 'Lima', 'ivan.lima@example.com', 'IvanL!@2024', 'Estudante de L.EIC com interesse em blockchain.'),
('joana.k', 'Joana', 'Klein', 'joana.klein@example.com', 'JoanaK!@2023', 'Interessa-se por pesquisa e inovação tecnológica.'),
('karl.fernandes', 'Karl', 'Fernandes', 'karl.fernandes@example.com', 'K@rlF3rn', 'Estudante em engenharia de computação e sistemas.'),
('luis.p', 'Luís', 'Pereira', 'luis.pereira@example.com', 'Lu!sP4@2023', 'Entusiasta em inteligência artificial e robótica.'),
('mariana.t', 'Mariana', 'Teixeira', 'mariana.teixeira@example.com', 'M@riana!4', 'Focada em desenvolvimento sustentável e tecnologia verde.'),
('nicolas.s', 'Nicolas', 'Santos', 'nicolas.santos@example.com', 'N!colasS7', 'Estudante de L.EIC com interesse em algoritmos.'),
('olga.n', 'Olga', 'Nunes', 'olga.nunes@example.com', '0lgaN@2023', 'Entusiasta do design digital e comunicação visual.'),
('pedro.b', 'Pedro', 'Barbosa', 'pedro.barbosa@example.com', 'P3dro!2023', 'Focado em desenvolvimento de software e gestão de projetos.'),
('quiteria.j', 'Quitéria', 'João', 'quiteria.joao@example.com', 'Quit3riaJ!', 'Interesse em big data e analytics.'),
('rafael.s', 'Rafael', 'Silva', 'rafael.silva@example.com', 'R@fael2023', 'Desenvolvedor com interesse em jogos eletrônicos.'),
('sara.c', 'Sara', 'Coutinho', 'sara.coutinho@example.com', 'SaraC@2024', 'Estudante focada em cibersegurança e proteção de dados.'),
('tiago.j', 'Tiago', 'Jorge', 'tiago.jorge@example.com', 'Ti@goJ!2023', 'Focado em tecnologias emergentes e inovação.'),
('ursula.m', 'Ursula', 'Medeiros', 'ursula.medeiros@example.com', 'Ursul@2023', 'Entusiasta de desenvolvimento de software e UX.'),
('victor.h', 'Victor', 'Henrique', 'victor.henrique@example.com', 'Victor$H2023', 'Interesse em soluções tecnológicas para o meio ambiente.'),
('wally.b', 'Wally', 'Bento', 'wally.bento@example.com', 'W@llyB4$', 'Estudante de L.EIC com foco em programação e design.'),
('xuxa.p', 'Xuxa', 'Pereira', 'xuxa.pereira@example.com', 'XuxaP@2024', 'Interessa-se por arte digital e programação criativa.'),
('yumi.t', 'Yumi', 'Tanaka', 'yumi.tanaka@example.com', 'YumiT@2023', 'Focada em desenvolvimento de jogos e IA.'),
('zara.m', 'Zara', 'Mendes', 'zara.mendes@example.com', 'Zara$1234', 'Entusiasta em ciência da computação e algoritmos.'),
('andre.s', 'André', 'Silva', 'andre.silva@example.com', 'Andr3$2023', 'Interesse em novas tecnologias e inovação.'),
('belinda.d', 'Belinda', 'Dias', 'belinda.dias@example.com', 'B3linda@2024', 'Estudante com interesse em redes sociais e marketing digital.'),
('cynthia.r', 'Cynthia', 'Ribeiro', 'cynthia.ribeiro@example.com', 'Cynthi@R2023', 'Interessa-se por desenvolvimento de aplicativos móveis.'),
('dani.g', 'Daniel', 'Gama', 'dani.gama@example.com', 'DaniG@2024', 'Entusiasta de UX/UI e design de interação.'),
('eloisa.b', 'Eloisa', 'Barros', 'eloisa.barros@example.com', 'Eloisa$1234', 'Estudante de L.EIC apaixonada por inovação.'),
('fiona.d', 'Fiona', 'Duarte', 'fiona.duarte@example.com', 'FionaD@2023', 'Interesse em big data e análise de dados.'),
('gilda.m', 'Gilda', 'Melo', 'gilda.melo@example.com', 'GildaM@2023', 'Focada em tecnologias emergentes e engenharia de software.'),
('hilary.p', 'Hilary', 'Pinto', 'hilary.pinto@example.com', 'H!laryP@2024', 'Entusiasta do desenvolvimento de jogos e animação.'),
('ivan.n', 'Ivan', 'Nunes', 'ivan.nunes@example.com', 'IvanN@2024', 'Estudante de L.EIC com foco em IA.'),
('joaquim.r', 'Joaquim', 'Reis', 'joaquim.reis@example.com', 'Jo@quimR2024', 'Interesse em engenharia de software e IoT.'),
('kelly.c', 'Kelly', 'Castro', 'kelly.castro@example.com', 'K3llyC@2024', 'Focada em desenvolvimento sustentável e tecnologia.'),
('lucas.s', 'Lucas', 'Santos', 'lucas.santos@example.com', 'LucaS@2024', 'Estudante de L.EIC apaixonado por inovação.'),
('madalena.b', 'Madalena', 'Braga', 'madalena.braga@example.com', 'Madal3na!2023', 'Interesse em UI/UX e design digital.'),
('nathalia.r', 'Nathalia', 'Ramos', 'nathalia.ramos@example.com', 'N@thalia2023', 'Focada em cibersegurança e privacidade.'),
('oliver.l', 'Oliver', 'Lopes', 'oliver.lopes@example.com', 'Oliv3r@2024', 'Estudante de L.EIC com interesse em robótica.'),
('pablo.t', 'Pablo', 'Teixeira', 'pablo.teixeira@example.com', 'Pab!oT2023', 'Interesse em novas tecnologias e inovação.'),
('quiteria.c', 'Quitéria', 'Castro', 'quiteria.castro@example.com', 'Quit3riaC!', 'Entusiasta de desenvolvimento web e mobile.'),
('rafaela.p', 'Rafaela', 'Pereira', 'rafaela.pereira@example.com', 'RafaelaP@2024', 'Focada em análise de dados e inteligência artificial.'),
('santiago.m', 'Santiago', 'Moraes', 'santiago.moraes@example.com', 'Santi@2023', 'Estudante de L.EIC com paixão por engenharia de software.'),
('tania.s', 'Tânia', 'Santos', 'tania.santos@example.com', 'T@nia2023', 'Interesse em big data e análise de sistemas.'),
('ursula.b', 'Ursula', 'Barreto', 'ursula.barreto@example.com', 'Ursul@B2023', 'Focada em desenvolvimento web e UX.'),
('vincent.a', 'Vincent', 'Alves', 'vincent.alves@example.com', 'V!ncentA@2023', 'Entusiasta de ciência da computação e IA.'),
('wendy.g', 'Wendy', 'Gomes', 'wendy.gomes@example.com', 'Wendy!G2024', 'Estudante de L.EIC com interesse em inovação.'),
('xander.j', 'Xander', 'Jardim', 'xander.jardim@example.com', 'XanderJ@2023', 'Focado em tecnologias emergentes e design de produtos.'),
('yara.t', 'Yara', 'Teixeira', 'yara.teixeira@example.com', 'Yara!T@2024', 'Entusiasta de programação e design gráfico.'),
('zelda.m', 'Zelda', 'Mendonça', 'zelda.mendonca@example.com', 'ZeldaM!2023', 'Interesse em desenvolvimento de software e design.');


INSERT INTO askLeic.admin(admin_id)
VALUES
(1),
(2),
(3),
(4),
(5),
(6),
(7),
(8),
(9),
(10);

INSERT INTO askLeic.moderator (moderator_id)
VALUES
(11),
(12),
(13),
(14),
(15),
(16),
(17),
(18),
(19),
(20);


INSERT INTO askLeic.verified_user (user_id, degree, school)
VALUES
(5, 'Bachelor in Computer Engineering', 'University of Porto'),
(6, 'Master in Computer Science', 'University of Lisbon'),
(7, 'Bachelor in Information Systems', 'University of Porto'),
(8, 'Master in Data Science', 'University of Porto');


INSERT INTO askLeic.question (title, content, created_date, edited_date, author_id)
VALUES
    ('Avaliação de Sistemas Operativos', 'Como funciona a avaliação na cadeira de Sistemas Operativos? Alguém pode partilhar as datas dos testes?', '2024-04-01 10:30:00', NULL, 1),
    ('Datas de Entregas em Programação', 'Quando são as entregas dos projetos em Programação? Alguém sabe as datas?', '2024-03-10 14:00:00', NULL, 2),
    ('Horários de Aulas', 'Pessoal, alguém tem o horário das aulas de Estruturas de Dados? Não consigo encontrar!', '2024-04-15 11:15:00', NULL, 3),
    ('Espaço de Estudo na FEUP', 'Onde é que costumam estudar na FEUP? Algum espaço tranquilo que recomendem?', '2024-03-20 16:45:00', NULL, 4),
    ('Funcionamento da Biblioteca', 'A biblioteca da FEUP tem algum horário específico para o estudo em grupo? Quais as regras?', '2024-02-25 13:20:00', NULL, 5),
    ('Bares e Cafés da FEUP', 'Quais são os melhores bares ou cafés na FEUP? Algum que tenham experimentado recentemente?', '2024-04-22 09:50:00', NULL, 6),
    ('Dúvidas sobre Avaliação', 'Alguém tem dúvidas sobre como funcionam os critérios de avaliação em Desenvolvimento Web?', '2024-03-28 15:00:00', NULL, 7),
    ('Seminários e Workshops', 'Quando são os seminários e workshops que temos de participar? Alguma informação sobre isso?', '2024-01-15 10:10:00', NULL, 8),
    ('Uso do Moodle', 'Como funcionam os recursos do Moodle para as cadeiras? Alguém pode explicar como aceder?', '2024-02-10 14:30:00', NULL, 9),
    ('Testes de Redes de Computadores', 'Alguém já fez o teste de Redes de Computadores? Como é a dinâmica? O que estudar?', '2024-05-05 11:45:00', NULL, 10),
    ('Mentorias com Professores', 'Como funcionam as mentorias com os professores? Alguém já participou?', '2024-03-12 13:30:00', NULL, 11),
    ('Atividades Extra-Curriculares', 'Que atividades extra-curriculares têm? Alguma que valha a pena?', '2024-04-05 17:00:00', NULL, 12),
    ('Materiais de Estudo', 'Alguém tem recomendações de livros ou sites úteis para a cadeira de Análise de Algoritmos?', '2024-05-01 12:30:00', NULL, 13),
    ('Eventos na FEUP', 'Sabem de eventos interessantes que vão acontecer na FEUP? Algum que devemos participar?', '2024-03-22 15:50:00', NULL, 14),
    ('Faltas e Justificações', 'Como devemos proceder se tivermos faltas? O que é necessário para justificar?', '2024-02-14 11:00:00', NULL, 15),
    ('Utilização de Laboratórios', 'Como é que funciona a utilização dos laboratórios de informática? Tem que reservar?', '2024-01-30 10:15:00', NULL, 16),
    ('Convivência entre Alunos', 'Alguém tem dicas sobre como fazer novas amizades na FEUP? Estou um pouco perdido!', '2024-04-09 14:20:00', NULL, 17),
    ('Ambiente da FEUP', 'Como é o ambiente geral na FEUP? O que devemos esperar como caloiros?', '2024-05-10 12:00:00', NULL, 18),
    ('Entregas em Gestão de Projetos', 'Quando é que são as entregas para a cadeira de Gestão de Projetos? E como são avaliadas?', '2024-03-18 13:50:00', NULL, 19),
    ('Cursos de Verão', 'Algum de vocês vai participar nos cursos de verão? Quais são os mais recomendados?', '2024-04-25 16:30:00', NULL, 20),
    ('Suporte Técnico na FEUP', 'Como posso aceder ao suporte técnico da FEUP para problemas com o Wi-Fi?', '2024-05-15 10:00:00', NULL, 1),
    ('Atividades de Integração', 'Quando acontecem as atividades de integração para os caloiros? Como funcionam?', '2024-01-20 14:45:00', NULL, 2),
    ('Bolsa de Estudo', 'Alguém sabe como funciona o processo de candidatura à bolsa de estudo? É complicado?', '2024-02-02 11:30:00', NULL, 3),
    ('Estágios e Oportunidades', 'Quando começam as candidaturas para estágios? Alguma dica sobre como se preparar?', '2024-06-03 09:00:00', NULL, 4);


INSERT INTO askLeic.tag(acronym, full_name, description)
VALUES
    ('AC', 'Algoritmos e Estruturas de Dados', 'Estudo de algoritmos e suas implementações em estruturas de dados.'),
    ('BD', 'Bases de Dados', 'Gerenciamento e manipulação de dados em sistemas de banco de dados.'),
    ('CA', 'Comunicações e Arquitetura de Computadores', 'Fundamentos de comunicação de dados e arquitetura de sistemas computacionais.'),
    ('ED', 'Engenharia de Software', 'Processos e métodos para o desenvolvimento de software de qualidade.'),
    ('ES', 'Engenharia de Sistemas', 'Projeto e análise de sistemas complexos e suas interações.'),
    ('IA', 'Inteligência Artificial', 'Técnicas e algoritmos que permitem máquinas aprenderem e tomarem decisões.'),
    ('MG', 'Matemática e Geometria', 'Conceitos matemáticos aplicados à resolução de problemas geométricos.'),
    ('MC', 'Métodos de Computação', 'Abordagens e técnicas para a resolução de problemas computacionais.'),
    ('PA', 'Programação Avançada', 'Técnicas e práticas em programação de alto nível e design de software.'),
    ('POO', 'Programação Orientada a Objetos', 'Paradigma de programação baseado em objetos e classes.'),
    ('RE', 'Redes de Computadores', 'Estudo de redes e protocolos de comunicação de dados.'),
    ('SO', 'Sistemas Operativos', 'Fundamentos e funcionamento de sistemas operacionais.'),
    ('TE', 'Teoria da Computação', 'Estudo de modelos computacionais e complexidade computacional.'),
    ('TP', 'Trabalho de Projeto', 'Desenvolvimento e gestão de projetos de software.'),
    ('FCE', 'Fundamentos de Computação e Engenharia', 'Fundamentos essenciais em computação e engenharia.'),
    
    -- Tags sociais
    ('Eventos', 'Eventos e Atividades', 'Informações sobre eventos e atividades na comunidade.'),
    ('Grupos', 'Grupos de Estudo', 'Formação de grupos para estudo colaborativo.'),
    ('Sociais', 'Interações Sociais', 'Atividades e interações sociais entre estudantes.'),
    ('Mentoria', 'Mentoria e Apoio Académico', 'Programas de mentoria para apoio acadêmico.'),
    ('Estágios', 'Oportunidades de Estágio', 'Informações sobre oportunidades de estágio.'),
    ('Voluntariado', 'Atividades de Voluntariado', 'Oportunidades de envolvimento em atividades de voluntariado.');


INSERT INTO askLeic.badge (name, description)
VALUES
('Iniciante', 'Publicaste a tua primeira pergunta!'),
('Explorador', 'Publicaste 5 perguntas no fórum!'),
('Contribuinte', 'Publicaste 10 perguntas e ajudaste a comunidade!'),
('Interagidor', 'Recebeste 10 upvotes nas tuas perguntas!'),
('Respondo sempre', 'Respondeste a 5 perguntas de outros utilizadores!'),
('Ajuda da comunidade', 'Recebeste 5 upvotes nas tuas respostas!'),
('Guru', 'Publicaste 20 perguntas e respondeste a 10!'),
('Colaborador ativo', 'Participaste em 50 interações no fórum!'),
('Mentor', 'Ajudaste outros utilizadores com 10 respostas úteis!'),
('Super Utilizador', 'Recebeste 100 upvotes no total nas tuas perguntas e respostas!');




INSERT INTO askLeic.answer (content, created_date, edited_date, verified)
VALUES
('A avaliação consiste em um exame final e dois minitestes. As datas são anunciadas no início do semestre.', '2024-09-12 14:00:00', NULL, TRUE),
('O exame de ALGA é no dia 15 de dezembro. Precisamos de estar atentos aos conteúdos abordados.', '2024-10-05 09:30:00', NULL, FALSE),
('Os projetos têm de ser entregues na última semana do semestre. Não se esqueçam de verificar as datas específicas na plataforma Moodle!', '2024-10-10 11:15:00', NULL, TRUE),
('O espaço da FEUP é bastante agradável, especialmente a nova área de estudo. Vale a pena conhecer!', '2024-09-20 16:45:00', NULL, TRUE),
('A biblioteca está aberta até às 22h durante a semana e até às 18h aos fins de semana.', '2024-09-18 12:00:00', NULL, TRUE),
('No bar da FEUP, a comida é razoável, mas os preços são um pouco elevados. Uma boa opção para um lanche rápido.', '2024-09-25 15:00:00', NULL, FALSE),
('O teste de Algoritmos é no dia 8 de novembro. É importante começar a estudar com antecedência.', '2024-10-12 10:30:00', NULL, TRUE),
('As aulas práticas de Programação são na segunda-feira à tarde. Não se esqueçam de levar o portátil!', '2024-09-30 14:20:00', NULL, FALSE),
('Os professores costumam ser acessíveis e estão dispostos a ajudar. Não hesitem em perguntar!', '2024-10-02 17:00:00', NULL, TRUE),
('O novo espaço de coworking da FEUP é ótimo para fazer trabalho de grupo. Tem muitas tomadas e boa internet!', '2024-09-28 13:40:00', NULL, TRUE);

INSERT INTO askLeic.report (motive, report_type, date, reporter_id)
VALUES
('Postagem considerada ofensiva.', 'answer_report', '2024-01-15 10:30:00', 1),
('Conteúdo que promove spam.', 'question_report', '2024-01-16 11:00:00', 2),
('Pergunta não relevante ao tópico.', 'question_report', '2024-01-18 13:15:00', 4),
('Postagem com informações falsas.', 'answer_report', '2024-01-19 14:45:00', 5),
('Solicitação de exclusão de resposta.', 'question_report', '2024-01-20 15:30:00', 6),
('Queixa sobre assédio.', 'answer_report', '2024-01-21 16:00:00', 7),
('Erro factual na resposta.', 'answer_report', '2024-01-22 09:00:00', 8);

--INSERT INTO askLeic.vote (vote_type)
--VALUES
--TRUE, FALSE;
--('upvote'),
--('downvote');

INSERT INTO askLeic.vote (vote_type, user_id) VALUES
(TRUE, 1),   -- Example: User with ID 1 liked a post
(FALSE, 2),  -- Example: User with ID 2 disliked a post
(TRUE, 3),   -- Example: User with ID 3 liked a post
(FALSE, 1),  -- Example: User with ID 1 disliked a different post
(TRUE, 4);   -- Example: User with ID 4 liked a post

/*
INSERT INTO askLeic.notification (date, message)
VALUES 
(NOW() - INTERVAL '1 day', 'Recebeste um novo badge!'),
(NOW() - INTERVAL '2 days', 'Novo comentário na tua pergunta.'),
(NOW() - INTERVAL '3 days', 'Novo comentário na tua resposta.'),
(NOW() - INTERVAL '4 days', 'Foste mencionado numa resposta.'),
(NOW() - INTERVAL '5 days', 'Um novo badge foi adicionado à tua conta.');
*/

INSERT INTO askLeic.notification (date)
VALUES 
(NOW() - INTERVAL '1 day'),
(NOW() - INTERVAL '2 days'),
(NOW() - INTERVAL '3 days'),
(NOW() - INTERVAL '4 days'),
(NOW() - INTERVAL '5 days');

-- LINK RELATIONS

INSERT INTO askLeic.badge_notification (notification_id, badge_id)
VALUES 
(1, 1),  -- Linking the first notification to badge ID 1
(5, 2);  -- Linking the fifth notification to badge ID 2

INSERT INTO askLeic.question_notification (notification_id, question_id, vote_id)
VALUES 
(2, 1, NULL),  -- Linking the second notification to question ID 1 without a vote
(3, 2, 1);     -- Linking the third notification to question ID 2 with vote ID 1

INSERT INTO askLeic.awarded_badges (user_id, badge_id)
VALUES 
(1, 1),  -- User ID 1 has been awarded Badge ID 1
(1, 2),  -- User ID 1 has been awarded Badge ID 2
(2, 1),  -- User ID 2 has been awarded Badge ID 1
(3, 3);  -- User ID 3 has been awarded Badge ID 3

INSERT INTO askLeic.answer_to_question (answer_id, question_id)
VALUES 
(1, 1),  -- Answer ID 1 corresponds to Question ID 1
(2, 1),  -- Answer ID 2 also corresponds to Question ID 1
(3, 2),  -- Answer ID 3 corresponds to Question ID 2
(4, 3);  -- Answer ID 4 corresponds to Question ID 3

INSERT INTO askLeic.answer_to_answer (answer_reply, answer)
VALUES 
(2, 1),  -- Answer ID 2 replies to Answer ID 1
(3, 1),  -- Answer ID 3 also replies to Answer ID 1
(4, 2);  -- Answer ID 4 replies to Answer ID 2

INSERT INTO askLeic.user_verifies_answer (answer_id, user_id)
VALUES 
(1, 1),  -- User ID 1 verifies Answer ID 1
(2, 2),  -- User ID 2 verifies Answer ID 2
(3, 1),  -- User ID 1 also verifies Answer ID 3
(4, 3);  -- User ID 3 verifies Answer ID 4

INSERT INTO askLeic.user_posts_answer (answer_id, user_id)
VALUES 
(1, 1),  -- User ID 1 posted Answer ID 1
(2, 2),  -- User ID 2 posted Answer ID 2
(3, 1),  -- User ID 1 posted Answer ID 3
(4, 3);  -- User ID 3 posted Answer ID 4

INSERT INTO askLeic.question_reports (report_id, question_id)
VALUES 
(1, 1),  -- Report ID 1 linked to Question ID 1
(2, 2),  -- Report ID 2 linked to Question ID 2
(1, 3);  -- Report ID 1 also linked to Question ID 3

INSERT INTO askLeic.answer_reports (report_id, answer_id)
VALUES 
(1, 1),  -- Report ID 1 linked to Answer ID 1
(2, 2),  -- Report ID 2 linked to Answer ID 2
(3, 3);  -- Report ID 3 linked to Answer ID 3

INSERT INTO askLeic.question_has_tag (question_id, tag_id)
VALUES 
(1, 1),  -- Question ID 1 tagged with Tag ID 1
(1, 2),  -- Question ID 1 also tagged with Tag ID 2
(2, 1),  -- Question ID 2 tagged with Tag ID 1
(3, 2);  -- Question ID 3 tagged with Tag ID 2

INSERT INTO askLeic.vote_on_question (vote_id, question_id)
VALUES 
(1, 1),  -- Vote ID 1 for Question ID 1
(2, 1),  -- Vote ID 2 for Question ID 1
(1, 2),  -- Vote ID 1 for Question ID 2
(3, 3);  -- Vote ID 3 for Question ID 3

INSERT INTO askLeic.vote_on_answer (vote_id, answer_id)
VALUES 
(1, 1),  -- Vote ID 1 for Answer ID 1
(2, 2),  -- Vote ID 2 for Answer ID 2
(3, 3),  -- Vote ID 3 for Answer ID 3
(1, 3);  -- Vote ID 1 for Answer ID 3

INSERT INTO askLeic.user_has_notification (notification_id, user_id)
VALUES 
(1, 1),  -- User ID 1 has Notification ID 1
(2, 1),  -- User ID 1 has Notification ID 2
(1, 2),  -- User ID 2 has Notification ID 1
(3, 3);  -- User ID 3 has Notification ID 3




