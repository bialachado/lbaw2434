DROP SCHEMA IF EXISTS askLeic CASCADE;
CREATE SCHEMA askLeic;

SET search_path TO askLeic;

DROP TABLE IF EXISTS User;
CREATE TABLE User (
    user_id SERIAL PRIMARY KEY NOT NULL,
   user_name TEXT UNIQUE NOT NULL CHECK (LENGTH(user_name) BETWEEN 3 AND 20),
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    email_address TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL CHECK (LENGTH(password) >= 6),
    description TEXT CHECK (LENGTH(description) <= 150)
);

DROP TABLE IF EXISTS Question;
CREATE TABLE Question (
    question_id SERIAL PRIMARY KEY NOT NULL,
    content TEXT NOT NULL,
    created_date TIMESTAMP NOT NULL,
    edited_date TIMESTAMP CHECK (edited_date IS NULL OR created_date < edited_date)
);

DROP TABLE IF EXISTS Tag;
CREATE TABLE Tag (
    tag_id SERIAL PRIMARY KEY NOT NULL,
    acronym TEXT UNIQUE NOT NULL,
    full_name TEXT UNIQUE NOT NULL,
    description TEXT NOT NULL CHECK (LENGTH(description) <= 150)
);

DROP TABLE IF EXISTS Vote;
CREATE TABLE Vote (
    vote_id SERIAL PRIMARY KEY NOT NULL,
    vote_type BOOLEAN NOT NULL CHECK(vote_type IN (0,1)),
    question_id INTEGER,
    answer_id INTEGER,
    user_id INTEGER,
    FOREIGN KEY (question_id) REFERENCES Question(question_id),
    FOREIGN KEY (answer_id) REFERENCES Answer(answer_id),
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

DROP TABLE IF EXISTS Answer;
CREATE TABLE Answer (
    answer_id SERIAL PRIMARY KEY NOT NULL,
    content TEXT NOT NULL CHECK(LENGTH(content) <= 300),
    created_date TIMESTAMP NOT NULL,
    verified BOOLEAN,
    edited_date TIMESTAMP CHECK (edited_date IS NULL OR edited_date > created_date)
);

DROP TABLE IF EXISTS Report;
CREATE TABLE Report (
    report_id SERIAL PRIMARY KEY NOT NULL,
    motive TEXT NOT NULL CHECK(LENGTH(motive) <= 500),
    date TIMESTAMP NOT NULL
);

DROP TABLE IF EXISTS Notification;
CREATE TABLE Notification (
    notification_id SERIAL PRIMARY KEY NOT NULL,
    date TIMESTAMP NOT NULL,
    user_id INTEGER,
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

DROP TABLE IF EXISTS Admin;
CREATE TABLE Admin (
    admin_id SERIAL PRIMARY KEY NOT NULL,
);

DROP TABLE IF EXISTS Moderator;
CREATE TABLE Moderator (
    moderator_id SERIAL PRIMARY KEY NOT NULL,
);

DROP TABLE IF EXISTS VerifiedUser;
CREATE TABLE VerifiedUser (
    user_id INTEGER PRIMARY KEY NOT NULL,
    degree TEXT NOT NULL,
    school TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES User(user_id)
);

DROP TABLE IF EXISTS Badge;
CREATE TABLE Badge (
    badge_id SERIAL PRIMARY KEY NOT NULL,
    name TEXT UNIQUE NOT NULL,
    description TEXT NOT NULL
);

DROP TABLE IF EXISTS BadgeAwarded;
CREATE TABLE BadgeAwarded (
    user_id INTEGER,
    badge_id INTEGER,
    PRIMARY KEY (user_id, badge_id),
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    FOREIGN KEY (badge_id) REFERENCES Badge(badge_id)
);

DROP TABLE IF EXISTS Posts;
CREATE TABLE Posts (
    user_id INTEGER,
    question_id INTEGER,
    PRIMARY KEY (user_id, question_id),
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    FOREIGN KEY (question_id) REFERENCES Question(question_id)
);

DROP TABLE IF EXISTS QuestionTag;
CREATE TABLE QuestionTag (
    tag_id INTEGER,
    question_id INTEGER,
    PRIMARY KEY (tag_id, question_id),
    FOREIGN KEY (tag_id) REFERENCES Tag(tag_id),
    FOREIGN KEY (question_id) REFERENCES Question(question_id)
);

DROP TABLE IF EXISTS VotedAnswer;
CREATE TABLE VotedAnswer (
    user_id INTEGER,
    answer_id INTEGER,
    type TEXT NOT NULL,
    PRIMARY KEY (user_id, answer_id),
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    FOREIGN KEY (answer_id) REFERENCES Answer(answer_id)
);

DROP TABLE IF EXISTS RepliedAnswer;
CREATE TABLE RepliedAnswer (
    user_id INTEGER,
    answer_id INTEGER,
    PRIMARY KEY (user_id, answer_id),
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    FOREIGN KEY (answer_id) REFERENCES Answer(answer_id)
);

DROP TABLE IF EXISTS AnswerNotification;
CREATE TABLE AnswerNotification (
    notification_id INTEGER,
    answer_id INTEGER,
    PRIMARY KEY (notification_id, answer_id),
    FOREIGN KEY (notification_id) REFERENCES Notification(notification_id),
    FOREIGN KEY (answer_id) REFERENCES Answer(answer_id)
);

DROP TABLE IF EXISTS QuestionNotification;
CREATE TABLE QuestionNotification (
    notification_id INTEGER,
    question_id INTEGER,
    PRIMARY KEY (notification_id, question_id),
    FOREIGN KEY (notification_id) REFERENCES Notification(notification_id),
    FOREIGN KEY (question_id) REFERENCES Question(question_id)
);

DROP TABLE IF EXISTS LikedQuestion;
CREATE TABLE LikedQuestion (
    user_id INTEGER,
    question_id INTEGER,
    type TEXT NOT NULL,
    PRIMARY KEY (user_id, question_id),
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    FOREIGN KEY (question_id) REFERENCES Question(question_id)
);

DROP TABLE IF EXISTS Replies;
CREATE TABLE Replies (
    user_id INTEGER,
    question_id INTEGER,
    PRIMARY KEY (user_id, question_id),
    FOREIGN KEY (user_id) REFERENCES Users(user_id),
    FOREIGN KEY (question_id) REFERENCES Question(question_id)
);

DROP TABLE IF EXISTS VerifiedNotification;
CREATE TABLE VerifiedNotification (
    notification_id INTEGER,
    user_id INTEGER,
    PRIMARY KEY (notification_id, user_id),
    FOREIGN KEY (notification_id) REFERENCES Notification(notification_id),
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

DROP TABLE IF EXISTS BadgeNotification;
CREATE TABLE BadgeNotification (
    notification_id INTEGER,
    badge_id INTEGER,
    PRIMARY KEY (notification_id, badge_id),
    FOREIGN KEY (notification_id) REFERENCES Notification(notification_id),
    FOREIGN KEY (badge_id) REFERENCES Badge(badge_id)
);

DROP TABLE IF EXISTS UserReport;
CREATE TABLE UserReport (
    report_id INTEGER,
    user_id INTEGER,
    flags INTEGER CHECK (flags >= 0),
    timeout INTEGER CHECK (timeout >= 0),
    PRIMARY KEY (report_id, user_id),
    FOREIGN KEY (report_id) REFERENCES Report(report_id),
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
);

DROP TABLE IF EXISTS QuestionReport;
CREATE TABLE QuestionReport (
    report_id INTEGER,
    question_id INTEGER,
    PRIMARY KEY (report_id, question_id),
    FOREIGN KEY (report_id) REFERENCES Report(report_id),
    FOREIGN KEY (question_id) REFERENCES Question(question_id)
);

DROP TABLE IF EXISTS AnswerReport;
CREATE TABLE AnswerReport (
    report_id INTEGER,
    answer_id INTEGER,
    PRIMARY KEY (report_id, answer_id),
    FOREIGN KEY (report_id) REFERENCES Report(report_id),
    FOREIGN KEY (answer_id) REFERENCES Answer(answer_id)
);
