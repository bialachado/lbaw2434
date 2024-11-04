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
DROP TABLE IF EXISTS answer; -- R10
DROP TABLE IF EXISTS vote; -- R11
DROP TABLE IF EXISTS notification; -- R12
DROP TABLE IF EXISTS badge_notification; -- R13
DROP TABLE IF EXISTS question_notification; -- R14
DROP TABLE IF EXISTS answer_notification; -- R15
DROP TABLE IF EXISTS awarded_badges; -- R16
DROP TABLE IF EXISTS answer_to_question; -- R17 
DROP TABLE IF EXISTS answer_to_answer; -- R18
DROP TABLE IF EXISTS user_verifies_answer; -- R19 
DROP TABLE IF EXISTS user_posts_answer; -- R20
DROP TABLE IF EXISTS question_reports; -- R21
DROP TABLE IF EXISTS answer_reports; -- R22
DROP TABLE IF EXISTS question_has_tag; -- R23
DROP TABLE IF EXISTS vote_on_question; -- R24
DROP TABLE IF EXISTS vote_on_answer; -- R25
DROP TABLE IF EXISTS user_has_notification; -- R26




----------------------
-- Drop Types
----------------------
DROP TYPE IF EXISTS question_notification_types;
DROP TYPE IF EXISTS answer_notification_types;
DROP TYPE IF EXISTS vote_types ;
DROP TYPE IF EXISTS report_types;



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
-- TABLE CREATION
----------------------
CREATE TABLE "user" ( -- R01
    user_id SERIAL PRIMARY KEY NOT NULL,
    user_name TEXT UNIQUE NOT NULL CHECK (LENGTH(user_name) BETWEEN 3 AND 20),
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    email_address TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL CHECK (LENGTH(password) >= 6),
    description TEXT CHECK (LENGTH(description) <= 150)
);

CREATE TABLE admin ( -- R02
    admin_id INTEGER PRIMARY KEY NOT NULL,
    FOREIGN KEY (admin_id) REFERENCES askLeic."user"(user_id)
);


CREATE TABLE moderator ( -- R03
    moderator_id INTEGER PRIMARY KEY NOT NULL,
    FOREIGN KEY (moderator_id) REFERENCES askLeic."user"(user_id)
);

CREATE TABLE authenticated_user ( -- R04
    user_id INTEGER PRIMARY KEY NOT NULL,
    FOREIGN KEY (user_id) REFERENCES askLeic."user"(user_id)
);

CREATE TABLE verified_user ( -- R05
    user_id INTEGER PRIMARY KEY NOT NULL,
    degree TEXT NOT NULL,
    school TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES askLeic."user"(user_id)
);

CREATE TABLE question ( -- R06
    question_id SERIAL PRIMARY KEY NOT NULL,
    title TEXT NOT NULL CHECK(LENGTH(title) <= 150),
    content TEXT NOT NULL CHECK(LENGTH(content) <= 1500),
    created_date TIMESTAMP NOT NULL CHECK (created_date <= CURRENT_DATE),
    edited_date TIMESTAMP CHECK (edited_date IS NULL OR created_date < edited_date),
    author_id INTEGER NOT NULL,
    FOREIGN KEY (author_id) REFERENCES askLeic."user"(user_id)
);

CREATE TABLE tag ( --R07
    tag_id SERIAL PRIMARY KEY NOT NULL,
    acronym TEXT UNIQUE NOT NULL,
    full_name TEXT UNIQUE NOT NULL,
    description TEXT NOT NULL CHECK (LENGTH(description) <= 300)
);

CREATE TABLE badge ( --R08
    badge_id SERIAL PRIMARY KEY NOT NULL,
    name TEXT UNIQUE NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE report ( -- R09
    report_id SERIAL PRIMARY KEY NOT NULL,
    motive TEXT NOT NULL CHECK(LENGTH(motive) <= 1500),
    report_type report_types NOT NULL, -- confirmar
    date TIMESTAMP NOT NULL,
    reporter_id INTEGER NOT NULL,
    FOREIGN KEY (reporter_id) REFERENCES askLeic."user"(user_id)
);

CREATE TABLE answer ( --R10
    answer_id SERIAL PRIMARY KEY NOT NULL,
    content TEXT NOT NULL CHECK(LENGTH(content) <= 1500),
    created_date TIMESTAMP NOT NULL CHECK (created_date <= CURRENT_DATE),
    edited_date TIMESTAMP CHECK (edited_date IS NULL OR edited_date > created_date),
    verified BOOLEAN NOT NULL DEFAULT FALSE
);

CREATE TABLE vote ( -- R11
    vote_id SERIAL PRIMARY KEY NOT NULL,
    vote_type BOOLEAN NOT NULL,
    user_id INTEGER NOT NULL,
    FOREIGN KEY (user_id) REFERENCES askLeic."user"(user_id)
);


CREATE TABLE notification ( --R12
    notification_id SERIAL PRIMARY KEY NOT NULL,
    date TIMESTAMP NOT NULL CHECK (date <= CURRENT_DATE)
);


CREATE TABLE badge_notification ( -- R13
    notification_id INTEGER NOT NULL,
    badge_id INTEGER NOT NULL,
    PRIMARY KEY (notification_id, badge_id),
    FOREIGN KEY (notification_id) REFERENCES askLeic.notification(notification_id),
    FOREIGN KEY (badge_id) REFERENCES askLeic.badge(badge_id)
);

CREATE TABLE question_notification ( -- R14
    notification_id INTEGER NOT NULL,
    question_id INTEGER NOT NULL,
    vote_id INTEGER,
    PRIMARY KEY (notification_id, question_id),
    FOREIGN KEY (notification_id) REFERENCES askLeic.notification(notification_id),
    FOREIGN KEY (question_id) REFERENCES askLeic.question(question_id),
    FOREIGN KEY (vote_id) REFERENCES askLeic.vote(vote_id)
);

CREATE TABLE answer_notification ( -- R15
    notification_id INTEGER NOT NULL,
    answer_id INTEGER NOT NULL,
    vote_id INTEGER,
    PRIMARY KEY (notification_id, answer_id),
    FOREIGN KEY (notification_id) REFERENCES askLeic.notification(notification_id),
    FOREIGN KEY (answer_id) REFERENCES askLeic.answer(answer_id),
    FOREIGN KEY (vote_id) REFERENCES askLeic.vote(vote_id)
);

CREATE TABLE awarded_badges ( -- R16
    user_id INTEGER NOT NULL,
    badge_id INTEGER NOT NULL,
    PRIMARY KEY (user_id, badge_id),
    FOREIGN KEY (user_id) REFERENCES askLeic."user"(user_id),
    FOREIGN KEY (badge_id) REFERENCES askLeic.badge(badge_id)
);

CREATE TABLE answer_to_question ( -- R17
    answer_id INTEGER NOT NULL,
    question_id INTEGER NOT NULL,
    PRIMARY KEY (answer_id, question_id),
    FOREIGN KEY (answer_id) REFERENCES askLeic.answer(answer_id),
    FOREIGN KEY (question_id) REFERENCES askLeic.question(question_id)
);

CREATE TABLE answer_to_answer ( -- R18
    answer_reply INTEGER NOT NULL,
    answer INTEGER NOT NULL,
    PRIMARY KEY (answer_reply, answer),
    FOREIGN KEY (answer_reply) REFERENCES askLeic.answer(answer_id),
    FOREIGN KEY (answer) REFERENCES askLeic.answer(answer_id)
);

CREATE TABLE user_verifies_answer ( -- R19
    answer_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    PRIMARY KEY (answer_id, user_id),
    FOREIGN KEY (answer_id) REFERENCES askLeic.answer(answer_id),
    FOREIGN KEY (user_id) REFERENCES askLeic."user"(user_id)
);

CREATE TABLE user_posts_answer ( -- R20
    answer_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    PRIMARY KEY (answer_id, user_id),
    FOREIGN KEY (answer_id) REFERENCES askLeic.answer(answer_id),
    FOREIGN KEY (user_id) REFERENCES askLeic."user"(user_id)
);

CREATE TABLE question_reports ( -- R21
    report_id INTEGER NOT NULL,
    question_id INTEGER NOT NULL,
    PRIMARY KEY (report_id, question_id),
    FOREIGN KEY (report_id) REFERENCES askLeic.report(report_id),
    FOREIGN KEY (question_id) REFERENCES askLeic.question(question_id)
);

CREATE TABLE answer_reports ( -- R22
    report_id INTEGER NOT NULL,
    answer_id INTEGER NOT NULL,
    PRIMARY KEY (report_id, answer_id),
    FOREIGN KEY (report_id) REFERENCES askLeic.report(report_id),
    FOREIGN KEY (answer_id) REFERENCES askLeic.answer(answer_id)
);

CREATE TABLE question_has_tag ( -- R23
    question_id INTEGER NOT NULL,
    tag_id INTEGER NOT NULL,
    PRIMARY KEY (question_id, tag_id),
    FOREIGN KEY (question_id) REFERENCES askLeic.question(question_id),
    FOREIGN KEY (tag_id) REFERENCES askLeic.tag(tag_id)
);

CREATE TABLE vote_on_question ( -- R24
    vote_id INTEGER NOT NULL,
    question_id INTEGER NOT NULL,
    PRIMARY KEY (vote_id, question_id),
    FOREIGN KEY (vote_id) REFERENCES askLeic.vote(vote_id),
    FOREIGN KEY (question_id) REFERENCES askLeic.question(question_id)
);

CREATE TABLE vote_on_answer ( -- R25
    vote_id INTEGER NOT NULL,
    answer_id INTEGER NOT NULL,
    PRIMARY KEY (vote_id, answer_id),
    FOREIGN KEY (vote_id) REFERENCES askLeic.vote(vote_id),
    FOREIGN KEY (answer_id) REFERENCES askLeic.answer(answer_id)
);

CREATE TABLE user_has_notification ( -- R26
    notification_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    PRIMARY KEY (notification_id, user_id),
    FOREIGN KEY (notification_id) REFERENCES askLeic.notification(notification_id),
    FOREIGN KEY (user_id) REFERENCES askLeic."user"(user_id)
);





----------------------------------
-- INDICES
----------------------------------

---------------------------
-- PERFORMANCE INDICES


-- Index for filtering questions by tags
CREATE INDEX idx_questiontag_tag_question_filter ON askLeic.question_has_tag USING hash (tag_id); -- later may be change to btree

-------- Indices for date-based access to improve retrieval of newly created or updated content
CREATE INDEX idx_question_creation ON askLeic.question USING btree (created_date);
CREATE INDEX idx_answer_creation ON askLeic.answer USING btree (created_date);

--Index to facilitate vote counting in questions
CREATE INDEX idx_question_vote ON askLeic.vote_on_question USING hash (question_id);-- later may be change to btree

-- Index to facilitate vote counting in answers
CREATE INDEX idx_answer_vote ON askLeic.vote_on_answer USING hash (answer_id);-- later may be change to btree


----- Additional utility index for moderation and administrative functionalities
CREATE INDEX idx_tag_usage ON askLeic.question_has_tag USING btree (tag_id);

----- Indices for accessing user-specific data quickly:
-- get the questions of a certain user
CREATE INDEX idx_user_posts_question ON askLeic.question USING hash (author_id);
--get the answers of a certain user
CREATE INDEX idx_user_posts_answer ON askLeic.user_posts_answer USING hash (user_id);
-- get the notifications of a certain user, not clustered since the notifications table should be updated frequently
CREATE INDEX idx_user_notification_user ON askLeic.user_has_notification USING btree (user_id);




---------------------------
-- FULL TEXT SEARCH INDICES


-- Full-text search capabilities to enhance content discoverability
CREATE INDEX idx_fts_questions ON askLeic.question USING GIN (to_tsvector('english', content));
CREATE INDEX idx_fts_answers ON askLeic.answer USING GIN (to_tsvector('english', content));

-- Enhances the searchability of tags and titles within the questions
-- tag index w/o filter of question search that possess specific tags(looks with the id)

ALTER TABLE askLeic.question ADD COLUMN tag_tsvectors TSVECTOR; --add the tsvector column for tags and titles in the question table

CREATE FUNCTION questions_tag_search_update() RETURNS TRIGGER AS $$ --populate ts vector
BEGIN
    NEW.tag_tsvectors = to_tsvector('english', NEW.title);
    RETURN NEW;
END $$ LANGUAGE plpgsql;

CREATE TRIGGER questions_tag_search_update
BEFORE INSERT OR UPDATE ON askLeic.question
FOR EACH ROW
EXECUTE PROCEDURE questions_tag_search_update();

CREATE INDEX idx_questions_tsvector ON askLeic.question USING GIN (tag_tsvectors);--gin index


-- index para procurar por titles das questions
ALTER TABLE askLeic.question ADD COLUMN title_tsvectors TSVECTOR;
CREATE FUNCTION question_title_search_update() RETURNS TRIGGER AS $$
BEGIN
    NEW.title_tsvectors := to_tsvector('english', coalesce(NEW.title, ''));
    RETURN NEW;
END $$ LANGUAGE plpgsql;


CREATE TRIGGER question_title_search_update
BEFORE INSERT OR UPDATE ON askLeic.question
FOR EACH ROW
EXECUTE PROCEDURE question_title_search_update();
CREATE INDEX idx_question_title_tsvector ON askLeic.question USING GIN (title_tsvectors);

------------------------------------------------
-- TRIGGERS
------------------------------------------------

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
    AND (SELECT COUNT(*) FROM question_reports WHERE question_id = NEW.question_id) >= 7;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- Trigger que chama a função fn_auto_hide_post após a inserção de um report
CREATE TRIGGER AutoHidePost
AFTER INSERT ON question_reports
FOR EACH ROW
EXECUTE FUNCTION fn_auto_hide_post();


-- creates a notification when a new answer is added to a question, notifying the question's author
CREATE OR REPLACE FUNCTION fn_notify_new_answer() RETURNS TRIGGER AS $$
DECLARE
    author_id INTEGER;
BEGIN
    SELECT author_id INTO author_id FROM question WHERE question_id = NEW.question_id;

    INSERT INTO notifications (date)
    VALUES (CURRENT_TIMESTAMP);


    INSERT INTO user_has_notification (user_id, notification_id)
    VALUES (author_id, CURRVAL(pg_get_serial_sequence('notification', 'notification_id')));

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_new_answer
AFTER INSERT ON answer
FOR EACH ROW
EXECUTE FUNCTION fn_notify_new_answer();



-- Creates a notification when a new vote is added to a question
CREATE OR REPLACE FUNCTION fn_notify_new_vote() RETURNS TRIGGER AS $$
DECLARE
    author_id INTEGER;
BEGIN
    -- Obtém o ID do autor da pergunta
    SELECT author_id INTO author_id FROM question WHERE question_id = NEW.question_id;

    -- Insere a notificação
    INSERT INTO notification (date)
    VALUES (CURRENT_TIMESTAMP);

    -- Associa a notificação ao utilizador
    INSERT INTO user_has_notification (user_id, notification_id)
    VALUES (author_id, CURRVAL(pg_get_serial_sequence('notification', 'notification_id')));

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_new_vote
AFTER INSERT ON vote_on_question
FOR EACH ROW
EXECUTE FUNCTION fn_notify_new_vote();


-- Creates a notification when a new answer is added as a reply to another answer
CREATE OR REPLACE FUNCTION fn_notify_new_reply() RETURNS TRIGGER AS $$
DECLARE
    original_author_id INTEGER;
BEGIN
    -- Obtém o ID do autor da resposta original
    SELECT author_id INTO original_author_id FROM answer WHERE answer_id = NEW.answer_reply_id;

    -- Insere a notificação
    INSERT INTO notification (date)
    VALUES (CURRENT_TIMESTAMP);

    -- Associa a notificação ao utilizador
    INSERT INTO user_has_notification (user_id, notification_id)
    VALUES (original_author_id, CURRVAL(pg_get_serial_sequence('notification', 'notification_id')));

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_new_reply
AFTER INSERT ON answer_to_answer
FOR EACH ROW
EXECUTE FUNCTION fn_notify_new_reply();


-- Creates a notification when a new vote is added to an answer
CREATE OR REPLACE FUNCTION fn_notify_new_vote_on_answer() RETURNS TRIGGER AS $$
DECLARE
    author_id INTEGER;
BEGIN
    -- Obtém o ID do autor da resposta
    SELECT user_id INTO author_id FROM answer WHERE answer_id = NEW.answer_id;

    -- Insere a notificação
    INSERT INTO notification (date)
    VALUES (CURRENT_TIMESTAMP);

    -- Associa a notificação ao utilizador
    INSERT INTO user_has_notification (user_id, notification_id)
    VALUES (author_id, CURRVAL(pg_get_serial_sequence('notification', 'notification_id')));

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_new_vote_on_answer
AFTER INSERT ON vote_on_answer
FOR EACH ROW
EXECUTE FUNCTION fn_notify_new_vote_on_answer();



CREATE OR REPLACE FUNCTION fn_notify_question_reported() RETURNS TRIGGER AS $$
DECLARE
    admin_or_mod INTEGER;
BEGIN
    -- Notifica todos os administradores
    FOR admin_or_mod IN SELECT admin_id AS user_id FROM admin LOOP
        -- Insere a notificação
        INSERT INTO notification (date)
        VALUES (CURRENT_TIMESTAMP);

        -- Associa a notificação ao administrador
        INSERT INTO user_has_notification (user_id, notification_id)
        VALUES (admin_or_mod, CURRVAL(pg_get_serial_sequence('notification', 'notification_id')));
    END LOOP;

    -- Notifica todos os moderadores
    FOR admin_or_mod IN SELECT moderator_id AS user_id FROM moderator LOOP
        -- Insere a notificação
        INSERT INTO notification (date)
        VALUES (CURRENT_TIMESTAMP);

        -- Associa a notificação ao moderador
        INSERT INTO user_has_notification (user_id, notification_id)
        VALUES (admin_or_mod, CURRVAL(pg_get_serial_sequence('notification', 'notification_id')));
    END LOOP;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_question_reported
AFTER INSERT ON question_reports
FOR EACH ROW
EXECUTE FUNCTION fn_notify_question_reported();



CREATE OR REPLACE FUNCTION fn_verify_answer() RETURNS TRIGGER AS $$
BEGIN
    IF NEW.verified = TRUE THEN
        UPDATE answer SET verified = TRUE WHERE answer_id = NEW.answer_id;

    --IF NEW.verified_by IS NOT NULL THEN
        --UPDATE answer SET verified = TRUE WHERE answer_id = NEW.answer_id;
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
DECLARE
    author_id INTEGER;
BEGIN
    -- Verifica se a resposta foi alterada para verificada
    IF NEW.verified = TRUE AND OLD.verified = FALSE THEN
        -- Obtém o ID do autor da resposta
        SELECT user_id INTO author_id FROM answer WHERE answer_id = NEW.answer_id;

        -- Insere a notificação
        INSERT INTO notification (date)
        VALUES (CURRENT_TIMESTAMP);

        -- Associa a notificação ao autor da resposta
        INSERT INTO user_has_notification (user_id, notification_id)
        VALUES (author_id, CURRVAL(pg_get_serial_sequence('notification', 'notification_id')));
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
    -- Verifica se já existe um report associado a esse user_id e question_id ou answer_id
    SELECT COUNT(*) INTO count 
    FROM report
    JOIN question_reports ON report.report_id = question_reports.report_id
    WHERE report.reporter_id = NEW.reporter_id 
    AND question_reports.question_id = NEW.question_id;

    IF count = 0 THEN
        SELECT COUNT(*) INTO count 
        FROM report
        JOIN answer_reports ON report.report_id = answer_reports.report_id
        WHERE report.reporter_id = NEW.reporter_id 
        AND answer_reports.answer_id = NEW.answer_id;
    END IF;

    -- Lança uma exceção se já houver um report correspondente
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



-- Restrição para impedir a edição de respostas verificadas
CREATE OR REPLACE FUNCTION enforce_edit_unverified_answer() RETURNS TRIGGER AS $$
BEGIN
    -- Verifica se a resposta já foi verificada e impede a edição
    IF OLD.verified = TRUE THEN
        RAISE EXCEPTION 'You cannot edit a verified answer.';
    END IF;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER check_answer_edit_before_update
BEFORE UPDATE ON answer
FOR EACH ROW
EXECUTE FUNCTION enforce_edit_unverified_answer();

-------------------------------------
-- TRANSACTIONS
-------------------------------------
-- transaction when an answer is added to a question

CREATE OR REPLACE FUNCTION submit_answer(
    p_content TEXT,                 -- Content of the answer
    p_question_id INTEGER,          -- ID of the question
    p_question_owner_id INTEGER      -- ID of the question owner for notifications
) 
RETURNS VOID AS $$
DECLARE
    v_answer_id INT;                -- Variable to hold the new answer ID
BEGIN
    -- Insert the new answer into the answer table
    INSERT INTO answer (content, created_date, verified)
    VALUES (p_content, CURRENT_TIMESTAMP, FALSE) -- Assuming verified is set to FALSE initially
    RETURNING answer_id INTO v_answer_id; -- Get the new answer ID

    -- Insert into answer_to_question linking the new answer with the provided question ID
    INSERT INTO answer_to_question (answer_id, question_id)
    VALUES (v_answer_id, p_question_id); -- Use the new answer ID and the provided question ID

    -- Insert a notification for the question owner
    INSERT INTO notification (user_id, created_date, related_id)
    VALUES (p_question_owner_id,  
            CURRENT_TIMESTAMP, 
            v_answer_id); -- Use the new answer ID

    -- No need to explicitly commit, as PL/pgSQL functions are transactional

EXCEPTION
    WHEN OTHERS THEN
        -- Handle the error: log it, rollback, etc.
        RAISE; -- Optionally re-raise the exception for further handling
END;
$$ LANGUAGE plpgsql;


-- transaction that manages the voting process and notifications for both questions and answers
CREATE OR REPLACE FUNCTION submit_vote(
    p_user_id INTEGER,                 -- ID of the user casting the vote
    p_item_id INTEGER,                 -- ID of the item being voted on (question or answer)
    p_vote_type BOOLEAN,               -- Vote type (TRUE for upvote, FALSE for downvote)
    p_is_question BOOLEAN               -- Flag to indicate if the item is a question (TRUE) or answer (FALSE)
) 
RETURNS VOID AS $$
DECLARE
    v_vote_id INT;                     -- Variable to hold the new vote ID
    v_notification_id INT;             -- Variable to hold the new notification ID
BEGIN
    -- Insert a new vote into the vote table
    INSERT INTO vote (vote_type, user_id)
    VALUES (p_vote_type, p_user_id)
    RETURNING vote_id INTO v_vote_id;  -- Get the new vote ID

    -- Update the respective vote table
    IF p_is_question THEN
        INSERT INTO vote_on_question (vote_id, question_id)
        VALUES (v_vote_id, p_item_id);  -- Use the new vote ID and question ID

        -- Create a notification for the question vote
        INSERT INTO notification (date)
        VALUES (CURRENT_TIMESTAMP)
        RETURNING notification_id INTO v_notification_id; -- Get the new notification ID

        INSERT INTO question_notification (notification_id, question_id, vote_id)
        VALUES (v_notification_id, p_item_id, v_vote_id);  -- Link notification with question and vote
    ELSE
        INSERT INTO vote_on_answer (vote_id, answer_id)
        VALUES (v_vote_id, p_item_id);  -- Use the new vote ID and answer ID

        -- Create a notification for the answer vote
        INSERT INTO notification (date)
        VALUES (CURRENT_TIMESTAMP)
        RETURNING notification_id INTO v_notification_id; -- Get the new notification ID

        INSERT INTO answer_notification (notification_id, answer_id, vote_id)
        VALUES (v_notification_id, p_item_id, v_vote_id);  -- Link notification with answer and vote
    END IF;

EXCEPTION
    WHEN OTHERS THEN
        -- Handle the error: log it, rollback, etc.
        RAISE;  -- Optionally re-raise the exception for further handling
END;
$$ LANGUAGE plpgsql;
