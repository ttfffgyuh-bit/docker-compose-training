CREATE TABLE person (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

INSERT INTO person (name) VALUES
    ('Alice'),
    ('Bob'),
    ('Charlie');
