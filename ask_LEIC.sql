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
);

CREATE TABLE moderator (
    moderator_id SERIAL PRIMARY KEY NOT NULL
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
    edited_date TIMESTAMP CHECK (edited_date IS NULL OR created_date < edited_date)
    verified BOOLEAN NOT NULL DEFAULT FALSE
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
    vote_type BOOLEAN NOT NULL CHECK(vote_type IN (TRUE, FALSE))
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
    PRIMARY KEY (notification_id, question_id),
    FOREIGN KEY (notification_id) REFERENCES notification(notification_id),
    FOREIGN KEY (question_id) REFERENCES question(question_id)
);

CREATE TABLE answer_notification (
    notification_id INTEGER,
    answer_id INTEGER,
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
    FOREIGN KEY (tag_acronym) REFERENCES tag(acronym)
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


-- test this e falta tmb adiciona lo ao git lab
----------------------
-- PERFORMANCE INDEXES
----------------------

-- tag filtering
CREATE INDEX idx_questiontag_tag_question_filter ON r_question_tag USING btree (tag_acronym);

--gets the questions of a certain user
CREATE INDEX idx_userquestion_user_question ON r_user_question USING hash (user_id);

--gets the answers of a certain user
CREATE INDEX idx_useranswer_user_answer ON r_user_answer USING hash (user_id);

-- gets the notifications of a certain user, not clustered since the notifications table ould be updated frequently
CREATE INDEX idx_usernotification_user_notification ON r_user_notification USING btree (user_id);

-- gets the votes of a question, nao e clustered ja que vai mudar frequentemente
CREATE INDEX idx_questionvote_question_vote ON r_question_vote USING btree (question_id);

-- gets the votes of an answer, not clustered since it will be updated frequently
CREATE INDEX idx_answervote_answer_vote ON r_answer_vote USING btree (answer_id);




-----------------
-- FULL TEXT SEARCH INDEXES
-----------------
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
    NEW.title_tsvectors = to_tsvector('english', NEW.title);
    RETURN NEW;
END $$ LANGUAGE plpgsql;

CREATE TRIGGER question_title_search_update
BEFORE INSERT OR UPDATE ON question
FOR EACH ROW
EXECUTE PROCEDURE question_title_search_update();

CREATE INDEX idx_question_title_tsvector ON question USING GIN (title_tsvectors);

-- index para procurar users pelo user name
ALTER TABLE "user" ADD COLUMN username_tsvectors TSVECTOR;

CREATE FUNCTION user_username_search_update() RETURNS TRIGGER AS $$
BEGIN
    NEW.username_tsvectors = to_tsvector('english', NEW.user_name);
    RETURN NEW;
END $$ LANGUAGE plpgsql;

CREATE TRIGGER user_username_search_update
BEFORE INSERT OR UPDATE ON "user"
FOR EACH ROW
EXECUTE PROCEDURE user_username_search_update();

CREATE INDEX idx_user_username_tsvector ON "user" USING GIN (username_tsvectors);

