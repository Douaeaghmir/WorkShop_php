USE espace_member;
INSERT INTO users (name, email, password, formation)
VALUES
('Léa Martin', 'lea.martin@example.com', '123456', 'Développement web'),
('Hugo Bernard', 'hugo.bernard@example.com', '123456', 'Développement web'),
('Emma Laurent', 'emma.laurent@example.com', '123456', 'Design graphique'),
('Lucas Moreau', 'lucas.moreau@example.com', '123456', 'Développement web'),
('Chloé Petit', 'chloe.petit@example.com', '123456', 'Data'),
('Nathan Roux', 'nathan.roux@example.com', '123456', 'Design graphique');

INSERT INTO connexion (date_connexion, date_deconnexion, user_id)
VALUES
('2026-12-21 09:05:00', '2026-12-22 09:10:00', 1),
('2026-12-24 14:30:00', NULL, 1),

('2026-12-21 09:12:00', '2026-12-23 10:00:00', 2),

('2026-12-22 08:55:00', NULL, 3),

('2026-12-23 16:20:00', '2026-12-24 09:00:00', 5);

UPDATE users SET password = '$2y$12$tEsXUV9hhGSJURbr3G0yXuSggKV.qNn3/GBlXHAdEBTud7e.qc2Au';

INSERT INTO formateur (name)
VALUES
('Ahmed Alami'),
('Sara Bennani'),
('Youssef Idrissi');

INSERT INTO formation (name, DESCRIPTION, user_id, formateur_id)
VALUES
('Développement web', 'HTML, CSS, JavaScript et SQL', 1, 1),
('Développement web', 'HTML, CSS, JavaScript et SQL', 2, 1),
('Design graphique', 'Photoshop et Figma', 3, 2),
('Développement web', 'HTML, CSS, JavaScript et SQL', 4, 1),
('Data', 'Analyse de données avec SQL et Python', 5, 3),
('Design graphique', 'Photoshop et Figma', 6, 2);