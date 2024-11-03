DROP SCHEMA IF EXISTS askLeic CASCADE;
CREATE SCHEMA askLeic;

SET search_path TO askLeic;

----------------------
-- DROP TABLES
----------------------
DROP TABLE IF EXISTS "user"; -- R01
DROP TABLE IF EXISTS admin; -- R02
DROP TABLE IF EXISTS moderator; -- R03
DROP TABLE IF EXISTS authenticated_user; -- R04
DROP TABLE IF EXISTS verified_user; -- R05
DROP TABLE IF EXISTS question; -- R06
DROP TABLE IF EXISTS tag; -- R07
DROP TABLE IF EXISTS badge; -- R08
DROP TABLE IF EXISTS report; -- R09
DROP TABLE IF EXISTS question_report; -- R10
DROP TABLE IF EXISTS answer_report; -- R11
DROP TABLE IF EXISTS answer; -- R12
DROP TABLE IF EXISTS vote; -- R13
DROP TABLE IF EXISTS notification; -- R14
DROP TABLE IF EXISTS badge_notification; -- R15
DROP TABLE IF EXISTS question_notification; -- R16
DROP TABLE IF EXISTS answer_notification; -- R17

DROP TABLE IF EXISTS r_user_badge; -- R18
DROP TABLE IF EXISTS voted_answer; -- R19
DROP TABLE IF EXISTS r_user_report; -- R20
DROP TABLE IF EXISTS r_user_question; -- R22
DROP TABLE IF EXISTS r_user_answer; -- R23
DROP TABLE IF EXISTS r_user_verifies_answer; -- R24
DROP TABLE IF EXISTS r_question_report; -- R25
DROP TABLE IF EXISTS r_question_answer; -- R26
DROP TABLE IF EXISTS r_question_tag; -- R27
DROP TABLE IF EXISTS r_question_vote; -- R28
DROP TABLE IF EXISTS r_answer_vote; -- R29
DROP TABLE IF EXISTS r_answer_answer; -- R30
DROP TABLE IF EXISTS r_user_notification; -- R31


DROP TYPE IF EXISTS question_notification_types;
DROP TYPE IF EXISTS answer_notification_types;
DROP TYPE IF EXISTS vote_types ;
DROP TYPE IF EXISTS report_types;


----------------------
-- TABLE CREATION
----------------------
CREATE TABLE "user" (
    user_id SERIAL PRIMARY KEY NOT NULL,
    user_name TEXT UNIQUE NOT NULL CHECK (LENGTH(user_name) BETWEEN 3 AND 20),
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    email_address TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL CHECK (LENGTH(password) >= 6),
    description TEXT CHECK (LENGTH(description) <= 150)
);

CREATE TABLE admin (
    admin_id SERIAL PRIMARY KEY NOT NULL
    FOREIGN KEY (admin_id) REFERENCES "user"(user_id)
);

CREATE TABLE moderator (
    moderator_id SERIAL PRIMARY KEY NOT NULL
    FOREIGN KEY (user_id) REFERENCES "user"(user_id)

);

CREATE TABLE authenticated_user (
    user_id INTEGER PRIMARY KEY NOT NULL,
    FOREIGN KEY (user_id) REFERENCES "user"(user_id)
);

CREATE TABLE verified_user (
    user_id INTEGER PRIMARY KEY NOT NULL,
    degree TEXT NOT NULL,
    school TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES "user"(user_id)
);

CREATE TABLE question (
    question_id SERIAL PRIMARY KEY NOT NULL,
    title TEXT NOT NULL CHECK(LENGTH(title) <= 150),
    content TEXT NOT NULL CHECK(LENGTH(content) <= 1500),
    created_date TIMESTAMP NOT NULL,
    edited_date TIMESTAMP CHECK (edited_date IS NULL OR created_date < edited_date),
);

CREATE TABLE tag (
    tag_id SERIAL PRIMARY KEY NOT NULL,
    acronym TEXT UNIQUE NOT NULL,
    full_name TEXT UNIQUE NOT NULL,
    description TEXT NOT NULL CHECK (LENGTH(description) <= 300)
);

CREATE TABLE badge (
    badge_id SERIAL PRIMARY KEY NOT NULL,
    name TEXT UNIQUE NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE report (
    report_id SERIAL PRIMARY KEY NOT NULL,
    motive TEXT NOT NULL CHECK(LENGTH(motive) <= 500),
    report_type report_types NOT NULL,
    date TIMESTAMP NOT NULL
);

CREATE TABLE answer (
    answer_id SERIAL PRIMARY KEY NOT NULL,
    content TEXT NOT NULL CHECK(LENGTH(content) <= 1500),
    created_date TIMESTAMP NOT NULL,
    edited_date TIMESTAMP CHECK (edited_date IS NULL OR edited_date > created_date),
    verified BOOLEAN DEFAULT FALSE
);

CREATE TABLE vote (
    vote_id SERIAL PRIMARY KEY NOT NULL,
    vote_type BOOLEAN NOT NULL
);


CREATE TABLE notification (
    notification_id SERIAL PRIMARY KEY NOT NULL,
    date TIMESTAMP NOT NULL
);


CREATE TABLE voted_answer (
    user_id INTEGER,
    answer_id INTEGER,
    type TEXT NOT NULL,
    PRIMARY KEY (user_id, answer_id),
    FOREIGN KEY (user_id) REFERENCES "user"(user_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id)
);

CREATE TABLE replied_answer (
    user_id INTEGER,
    answer_id INTEGER,
    PRIMARY KEY (user_id, answer_id),
    FOREIGN KEY (user_id) REFERENCES "user"(user_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id)
);

CREATE TABLE badge_notification (
    notification_id INTEGER,
    badge_id INTEGER,
    PRIMARY KEY (notification_id, badge_id),
    FOREIGN KEY (notification_id) REFERENCES notification(notification_id),
    FOREIGN KEY (badge_id) REFERENCES badge(badge_id)
);


CREATE TABLE question_notification (
    notification_id INTEGER,
    question_id INTEGER,
    notification_type question_notification_types NOT NULL,
    PRIMARY KEY (notification_id, question_id),
    FOREIGN KEY (notification_id) REFERENCES notification(notification_id),
    FOREIGN KEY (question_id) REFERENCES question(question_id)  
);

CREATE TABLE answer_notification (
    notification_id INTEGER,
    answer_id INTEGER,
    notification_type answer_notification_types NOT NULL,
    PRIMARY KEY (notification_id, answer_id),
    FOREIGN KEY (notification_id) REFERENCES notification(notification_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id)
);


CREATE TABLE question_report (
    report_id INTEGER,
    question_id INTEGER,
    PRIMARY KEY (report_id, question_id),
    FOREIGN KEY (report_id) REFERENCES report(report_id),
    FOREIGN KEY (question_id) REFERENCES question(question_id)
);

CREATE TABLE answer_report (
    report_id INTEGER,
    answer_id INTEGER,
   -- PRIMARY KEY (report_id, answer_id),
    FOREIGN KEY (report_id) REFERENCES report(report_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id)
);

CREATE TABLE r_user_badge (
    user_id INTEGER NOT NULL,
    badge_id INTEGER NOT NULL,
    --PRIMARY KEY (user_id, badge_id),
    FOREIGN KEY (user_id) REFERENCES "user"(user_id),
    FOREIGN KEY (badge_id) REFERENCES badge(badge_id)
);

CREATE TABLE r_user_vote (
    user_id INTEGER NOT NULL,
    vote_id INTEGER NOT NULL,
   -- PRIMARY KEY (user_id, vote_id),
    FOREIGN KEY (user_id) REFERENCES "user"(user_id),
    FOREIGN KEY (vote_id) REFERENCES vote(vote_id)
);

CREATE TABLE r_user_report (
    user_id INTEGER NOT NULL,
    report_id INTEGER NOT NULL,
   -- PRIMARY KEY (user_id, report_id),
    FOREIGN KEY (user_id) REFERENCES "user"(user_id),
    FOREIGN KEY (report_id) REFERENCES report(report_id)
);

CREATE TABLE r_user_question (
    user_id INTEGER NOT NULL,
    question_id INTEGER NOT NULL,
   -- PRIMARY KEY (user_id, question_id),
    FOREIGN KEY (user_id) REFERENCES "user"(user_id),
    FOREIGN KEY (question_id) REFERENCES question(question_id)
);

CREATE TABLE r_user_answer (
    user_id INTEGER NOT NULL,
    answer_id INTEGER NOT NULL,
   -- PRIMARY KEY (user_id, answer_id),
    FOREIGN KEY (user_id) REFERENCES "user"(user_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id)
);

CREATE TABLE r_user_verifies_answer (
    user_id INTEGER NOT NULL,
    answer_id INTEGER NOT NULL,
    --PRIMARY KEY (user_id, answer_id),
    FOREIGN KEY (user_id) REFERENCES "user"(user_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id)
);

CREATE TABLE r_question_report (
    question_id INTEGER NOT NULL,
    report_id INTEGER NOT NULL,
    --PRIMARY KEY (question_id, report_id),
    FOREIGN KEY (question_id) REFERENCES question(question_id),
    FOREIGN KEY (report_id) REFERENCES report(report_id)
);

CREATE TABLE r_question_answer (
    question_id INTEGER NOT NULL,
    answer_id INTEGER NOT NULL,
    --PRIMARY KEY (question_id, answer_id),
    FOREIGN KEY (question_id) REFERENCES question(question_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id)
);

CREATE TABLE r_answer_report (
    answer_id INTEGER NOT NULL,
    report_id INTEGER NOT NULL,
    --PRIMARY KEY (answer_id, report_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id),
    FOREIGN KEY (report_id) REFERENCES report(report_id)
);

CREATE TABLE r_question_tag (
    question_id INTEGER NOT NULL,
    tag_id INTEGER NOT NULL,
    tag_acronym TEXT NOT NULL,
    --PRIMARY KEY (question_id, tag_id),
    FOREIGN KEY (question_id) REFERENCES question(question_id),
    FOREIGN KEY (tag_id) REFERENCES tag(tag_id)
);

CREATE TABLE r_question_vote (
    question_id INTEGER NOT NULL,
    vote_id INTEGER NOT NULL,
    --PRIMARY KEY (question_id, vote_id),
    FOREIGN KEY (question_id) REFERENCES question(question_id),
    FOREIGN KEY (vote_id) REFERENCES vote(vote_id)
);

CREATE TABLE r_answer_vote (
    answer_id INTEGER NOT NULL,
    vote_id INTEGER NOT NULL,
    --PRIMARY KEY (answer_id, vote_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id),
    FOREIGN KEY (vote_id) REFERENCES vote(vote_id)
);

CREATE TABLE r_answer_answer (
    answer_id INTEGER NOT NULL,
    answer_reply_id INTEGER NOT NULL,
    --PRIMARY KEY (answer_id, answer_reply_id),
    FOREIGN KEY (answer_id) REFERENCES answer(answer_id),
    FOREIGN KEY (answer_reply_id) REFERENCES answer(answer_id)
);

CREATE TABLE r_user_notification (
    user_id INTEGER NOT NULL,
    notification_id INTEGER NOT NULL,
    --PRIMARY KEY (user_id, notification_id),
    FOREIGN KEY (user_id) REFERENCES "user"(user_id),
    FOREIGN KEY (notification_id) REFERENCES notification(notification_id)
);



----------------------
-- Types
----------------------
-- Tipo ENUM para tipos de notificação de perguntas
CREATE TYPE question_notification_types AS ENUM ('Voted_up', 'Voted_down', 'Reply');

-- Tipo ENUM para tipos de notificação de respostas
CREATE TYPE answer_notification_types AS ENUM ('Voted_up', 'Voted_down', 'Reply', 'Verified');

-- Tipo ENUM para tipos de votos
CREATE TYPE vote_types AS ENUM ('upvote', 'downvote');

-- Tipo ENUM para tipos de reports
CREATE TYPE report_types AS ENUM ('answer_report', 'question_report');



----------------------
-- PERFORMANCE INDEXES
----------------------

-- Index for filtering questions by tags
CREATE INDEX idx_questiontag_tag_question_filter ON r_question_tag USING btree (tag_acronym);


-------- Indexes for accessing user-specific data quickly
-- gets the questions of a certain user
CREATE INDEX idx_userquestion_user_question ON r_user_question USING hash (user_id);
--gets the answers of a certain user
CREATE INDEX idx_useranswer_user_answer ON r_user_answer USING hash (user_id);
-- gets the notifications of a certain user, not clustered since the notifications table ould be updated frequently
CREATE INDEX idx_usernotification_user_notification ON r_user_notification USING btree (user_id);
CREATE INDEX idx_r_user_question_user ON r_user_question(user_id);
CREATE INDEX idx_r_user_answer_user ON r_user_answer(user_id);


-------- Indexes for date-based access to improve retrieval of newly created or updated content
CREATE INDEX idx_question_creation ON Question(created_date);
CREATE INDEX idx_answer_creation ON Answer(created_date);


-------- Indexes to optimize the performance of voting functionality
-- gets the votes of a question, não é clustered já que vai mudar frequentemente
CREATE INDEX idx_questionvote_question_vote ON r_question_vote USING btree (question_id);
-- gets the votes of an answer, not clustered since it will be updated frequently
CREATE INDEX idx_answervote_answer_vote ON r_answer_vote USING btree (answer_id);


-------- Full-text search capabilities to enhance content discoverability
CREATE INDEX idx_fts_questions ON Question USING GIN (to_tsvector('english', content));
CREATE INDEX idx_fts_answers ON Answer USING GIN (to_tsvector('english', content));


----- Additional utility indexes for moderation and administrative functionalities
CREATE INDEX idx_tag_usage ON R_Question_Tag(tag_id);


-- Índice para facilitar a contagem de votos em questões
CREATE INDEX idx_question_vote_count ON r_question_vote (question_id);

-- Índice para facilitar a contagem de votos em respostas
CREATE INDEX idx_answer_vote_count ON r_answer_vote (answer_id);



-----------------
-- FULL TEXT SEARCH INDEXES
-----------------
-- Enhances the searchability of tags and titles within the questions
-- index das tags mas sem ser em filtro, da search das questions that have a certain tag (looks with the id)
ALTER TABLE question ADD COLUMN tag_tsvectors TSVECTOR;

CREATE FUNCTION questions_tag_search_update() RETURNS TRIGGER AS $$
BEGIN
    NEW.tsvectors = to_tsvector('english', NEW.title);
    RETURN NEW;
END $$ LANGUAGE plpgsql;

CREATE TRIGGER questions_tag_search_update
BEFORE INSERT OR UPDATE ON question
FOR EACH ROW
EXECUTE PROCEDURE questions_tag_search_update();
CREATE INDEX idx_questions_tsvector ON question USING GIN (tag_tsvectors);


-- index para procurar por titles das questions
ALTER TABLE question ADD COLUMN title_tsvectors TSVECTOR;
CREATE FUNCTION question_title_search_update() RETURNS TRIGGER AS $$
BEGIN
    NEW.title_tsvectors = to_tsvector('english', coalesce(NEW.title, ''));
    RETURN NEW;
END $$ LANGUAGE plpgsql;
CREATE TRIGGER question_title_search_update
BEFORE INSERT OR UPDATE ON question
FOR EACH ROW
EXECUTE PROCEDURE question_title_search_update();
CREATE INDEX idx_question_title_tsvector ON question USING GIN (title_tsvectors);






-- Triggers 

-- Melhora a eficiência da pesquisa de utilizadores pelo nome de utilizador

-- Adiciona a coluna `username_tsvectors` se não existir
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 
        FROM information_schema.columns 
        WHERE table_name='user' AND column_name='username_tsvectors'
    ) THEN
        ALTER TABLE "user" ADD COLUMN username_tsvectors TSVECTOR;
    END IF;
END $$;

-- Cria a função `user_username_search_update`
CREATE OR REPLACE FUNCTION user_username_search_update() RETURNS TRIGGER AS $$
BEGIN
    NEW.username_tsvectors := to_tsvector('english', NEW.user_name);
    RETURN NEW;
END $$ LANGUAGE plpgsql;

-- Cria o índice `idx_user_username_tsvector`
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 
        FROM pg_class 
        WHERE relname = 'idx_user_username_tsvector'
    ) THEN
        CREATE INDEX idx_user_username_tsvector ON "user" USING GIN (username_tsvectors);
    END IF;
END $$;

-- Cria o trigger `user_username_search_update`
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 
        FROM pg_trigger 
        WHERE tgname = 'user_username_search_update'
    ) THEN
        CREATE TRIGGER user_username_search_update
        BEFORE INSERT OR UPDATE ON "user"
        FOR EACH ROW
        EXECUTE FUNCTION user_username_search_update();
    END IF;
END $$;



-- Função para ocultar uma pergunta automaticamente quando é reportada várias vezes
CREATE OR REPLACE FUNCTION fn_auto_hide_post() RETURNS TRIGGER AS $$
BEGIN
    -- Define a pergunta como invisível se o número de reports for igual ou maior que 7
    UPDATE question
    SET visible = FALSE
    WHERE question_id = NEW.question_id 
    AND (SELECT COUNT(*) FROM report WHERE question_id = NEW.question_id) >= 7;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- Trigger que chama a função fn_auto_hide_post após a inserção de um report
CREATE TRIGGER AutoHidePost
AFTER INSERT ON report
FOR EACH ROW
EXECUTE FUNCTION fn_auto_hide_post();


-- creates a notification when a new answer is added to a question, notifying the question's author
CREATE OR REPLACE FUNCTION fn_notify_new_answer() RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO notifications (user_id, message, date)
    VALUES ((SELECT user_id FROM question WHERE question_id = NEW.question_id), 
            'A new answer has been posted to your question!', CURRENT_TIMESTAMP);
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_new_answer
AFTER INSERT ON answer
FOR EACH ROW
EXECUTE FUNCTION fn_notify_new_answer();



-- Creates a notification when a new vote is added to a question
CREATE OR REPLACE FUNCTION fn_notify_new_vote() RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO notifications (user_id, message, date)
    VALUES (
        (SELECT user_id FROM question WHERE question_id = NEW.question_id), 
        'Your question has received a new vote!', 
        CURRENT_TIMESTAMP
    );
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_new_vote
AFTER INSERT ON r_question_vote
FOR EACH ROW
EXECUTE FUNCTION fn_notify_new_vote();


-- Creates a notification when a new answer is added as a reply to another answer
CREATE OR REPLACE FUNCTION fn_notify_new_reply() RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO notifications (user_id, message, date)
    VALUES (
        (SELECT user_id FROM answer WHERE answer_id = NEW.answer_reply_id), 
        'Your answer has received a new reply!', 
        CURRENT_TIMESTAMP
    );
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_new_reply
AFTER INSERT ON r_answer_answer
FOR EACH ROW
EXECUTE FUNCTION fn_notify_new_reply();


-- Creates a notification when a new vote is added to an answer
CREATE OR REPLACE FUNCTION fn_notify_new_vote_on_answer() RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO notifications (user_id, message, date)
    VALUES (
        (SELECT user_id FROM answer WHERE answer_id = NEW.answer_id), 
        'Your answer has received a new vote!', 
        CURRENT_TIMESTAMP
    );
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_new_vote_on_answer
AFTER INSERT ON r_answer_vote
FOR EACH ROW
EXECUTE FUNCTION fn_notify_new_vote_on_answer();



CREATE OR REPLACE FUNCTION fn_notify_question_reported() RETURNS TRIGGER AS $$
DECLARE
    admin_or_mod INTEGER;
BEGIN
    -- Notify all admins
    FOR admin_or_mod IN SELECT admin_id AS user_id FROM admin LOOP
        INSERT INTO notifications (user_id, message, date)
        VALUES (admin_or_mod, 'A question has been reported and needs review.', CURRENT_TIMESTAMP);
    END LOOP;

    -- Notify all moderators
    FOR admin_or_mod IN SELECT moderator_id AS user_id FROM moderator LOOP
        INSERT INTO notifications (user_id, message, date)
        VALUES (admin_or_mod, 'A question has been reported and needs review.', CURRENT_TIMESTAMP);
    END LOOP;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_question_reported
AFTER INSERT ON question_report
FOR EACH ROW
EXECUTE FUNCTION fn_notify_question_reported();



CREATE OR REPLACE FUNCTION fn_verify_answer() RETURNS TRIGGER AS $$
BEGIN
    IF NEW.verified_by IS NOT NULL THEN
        UPDATE answer SET verified = TRUE WHERE answer_id = NEW.answer_id;
    END IF;
    RETURN NEW;
END $$ LANGUAGE plpgsql;

CREATE TRIGGER trg_verify_answer
AFTER UPDATE ON answer
FOR EACH ROW
WHEN (NEW.verified = TRUE)
EXECUTE FUNCTION fn_verify_answer();


-- Creates a notification when an answer is verified
CREATE OR REPLACE FUNCTION fn_notify_answer_verified() RETURNS TRIGGER AS $$
BEGIN
    -- Check if the answer is being set to verified
    IF NEW.verified = TRUE AND OLD.verified = FALSE THEN
        INSERT INTO notifications (user_id, message, date)
        VALUES (
            NEW.user_id, -- Assuming there is a user_id field in the answer table directly
            'Your answer has been verified!', 
            CURRENT_TIMESTAMP
        );
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_answer_verified
AFTER UPDATE ON answer
FOR EACH ROW
EXECUTE FUNCTION fn_notify_answer_verified();


-- So pode reportar um post uma vez 
CREATE OR REPLACE FUNCTION enforce_one_report_per_user() RETURNS TRIGGER AS $$
DECLARE
    count INT;
BEGIN
    -- Verificar se já existe um report para esta combinação de user_id e question_id ou answer_id
    SELECT COUNT(*) INTO count FROM report
    WHERE user_id = NEW.user_id AND (question_id = NEW.question_id OR answer_id = NEW.answer_id);
    
    IF count > 0 THEN
        RAISE EXCEPTION 'You can only report once per question or answer.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER check_user_report_before_insert
BEFORE INSERT ON report
FOR EACH ROW
EXECUTE FUNCTION enforce_one_report_per_user();



-- restrição para nao poder editar answers se forem verificadas
CREATE OR REPLACE FUNCTION enforce_edit_unverified_answer() RETURNS TRIGGER AS $$
BEGIN
    -- Verifica se a resposta já foi verificada
    IF OLD.verified THEN
        RAISE EXCEPTION 'You cannot edit a verified answer.';
    END IF;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER check_answer_edit_before_update
BEFORE UPDATE ON answer
FOR EACH ROW
EXECUTE FUNCTION enforce_edit_unverified_answer();
