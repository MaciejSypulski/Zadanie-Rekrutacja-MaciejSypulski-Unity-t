-- Zadanie:
-- Zaprojektuj schemat bazy danych dla PostgreSQL 14, który będzie przechowywał autorów
-- książek, książki i recenzje, spełniający następujące wymagania:
-- • Tabela autorów powinna zawierać pola imię i nazwisko,
-- • Tabela książek powinna zawierać tytuł, rok publikacji oraz numer ISBN,
-- • Tabela recenzji powinna zawierać ocenę w skali 1-10 oraz treść.
-- 1. Zapisz zapytanie SQL tworzące schemat.
-- 2. Zapisz zapytanie zwracające imiona i nazwiska autorów, wraz z liczbą napisanych przez
-- nich książek.
-- 3. Zapisz zapytanie tworzące perspektywę (widok) zawierający 5-ciu autorów, których średnia
-- ocen wszystkich książek jest najwyższa.




-- AD 1. Zapytanie SQL tworzące schemat.
-- Tabela autorów powinna zawierać pola imię i nazwisko,
CREATE TABLE authors (
    id SERIAL PRIMARY KEY,
    first_name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL
);

-- Tabela książek powinna zawierać tytuł, rok publikacji oraz numer ISBN,
CREATE TABLE books (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    publishing_year INT,
    isbn VARCHAR(13) UNIQUE
);


-- Tabela recenzji powinna zawierać ocenę w skali 1-10 oraz treść.
CREATE TABLE reviews (
    id SERIAL PRIMARY KEY,
    book_id INT REFERENCES books(id) ON DELETE CASCADE,
    rating INT CHECK (rating >= 1 AND rating <= 10) NOT NULL,
    content TEXT
);

-- Ponieważ  jedna ksiązka może mieć wielu autorów propomuję relację wiele do wielu
-- Tabela dla relacji łącząca autorów z książkami
CREATE TABLE author_books (
    author_id INT REFERENCES authors(id) ON DELETE CASCADE,
    book_id INT REFERENCES books(id) ON DELETE CASCADE,
    PRIMARY KEY (author_id, book_id)
);


-- Ad 2. Zapytanie zwracające imiona i nazwiska autorów, wraz z liczbą napisanych przez nich książek
SELECT 
    a.first_name,
    a.last_name,
    count(ab.book_id) AS number_of_books
FROM
    authors AS a
LEFT JOIN
    author_books AS ab ON a.id = ab.author_id
GROUP BY
    a.first_name, a.last_name
ORDER BY
    number_of_books DESC;


-- Ad 3. Zapytanie tworzące perspektywę (widok) zawierający 5-ciu autorów,
-- których średnia ocen wszystkich książek jest najwyższa.
CREATE VIEW top_five AS
SELECT
    a.first_name,
    a.last_name,
    AVG(r.rating) AS average_rating
FROM
    authors AS a
JOIN
    author_books AS ab ON a.id = ab.author_id
JOIN
    reviews AS r ON ab.book_id = r.book_id
GROUP BY
    a.id
ORDER BY
    average_rating DESC
LIMIT 5;
