CREATE TABLE role (
    id_role   INT AUTO_INCREMENT PRIMARY KEY,
    libelle   VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE hihi (
    id_hihi      INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(50)  NOT NULL UNIQUE,
    description  TEXT         NOT NULL,
    mythologie   TEXT,
    traits       TEXT,
    symbolique   TEXT,
    image        VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE utilisateur (
    id_utilisateur    INT AUTO_INCREMENT PRIMARY KEY,
    pseudo            VARCHAR(50)  NOT NULL UNIQUE,
    email             VARCHAR(255) NOT NULL UNIQUE CHECK (email LIKE '%_@_%._%'),
    mot_de_passe      VARCHAR(255) NOT NULL,
    language          VARCHAR(2)   NOT NULL DEFAULT 'fr' CHECK (language IN ('fr', 'en')),
    date_inscription  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_attribution  DATETIME     NULL,
    code_partage      VARCHAR(32)  NULL UNIQUE,
    id_role           INT          NOT NULL DEFAULT 1,
    id_hihi           INT          NULL,
    FOREIGN KEY (id_role) REFERENCES role(id_role),
    FOREIGN KEY (id_hihi) REFERENCES hihi(id_hihi) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE question (
    id_question  INT AUTO_INCREMENT PRIMARY KEY,
    texte        TEXT         NOT NULL,
    texte_en     TEXT         NULL,
    image        VARCHAR(255),
    ordre        INT          NOT NULL UNIQUE CHECK (ordre > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE choix (
    id_choix     INT AUTO_INCREMENT PRIMARY KEY,
    ordre        INT          NOT NULL CHECK (ordre > 0),
    libelle      VARCHAR(255) NOT NULL,
    libelle_en   VARCHAR(255) NULL,
    id_question  INT          NOT NULL,
    UNIQUE (id_question, ordre),
    FOREIGN KEY (id_question) REFERENCES question(id_question) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE calcul (
    id_calcul  INT AUTO_INCREMENT PRIMARY KEY,
    point      INT NOT NULL DEFAULT 0 CHECK (point >= 0),
    id_hihi    INT NOT NULL,
    id_choix   INT NOT NULL,
    UNIQUE (id_choix, id_hihi),
    FOREIGN KEY (id_hihi)  REFERENCES hihi(id_hihi)   ON DELETE CASCADE,
    FOREIGN KEY (id_choix) REFERENCES choix(id_choix) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reponse (
    id_reponse      INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur  INT NOT NULL,
    id_choix        INT NOT NULL,
    UNIQUE (id_utilisateur, id_choix),
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (id_choix)       REFERENCES choix(id_choix) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Données de référence ----------

-- Rôles
INSERT INTO role (id_role, libelle) VALUES
(1, 'utilisateur'),
(2, 'administrateur');

-- Les 4 HiHi
SET @sag  = 1;  -- Ulvoë, sagesse
SET @alt  = 2;  -- Ménaë, altruisme
SET @esp  = 3;  -- Pizkë, espièglerie
SET @pass = 4;  -- Varrhë, passion

INSERT INTO hihi (id_hihi, nom, description, traits, image) VALUES
(1, 'Ulvoë',  'Description provisoire.', 'Sagesse',     'img/hihi/ulvoe.png'),
(2, 'Ménaë',  'Description provisoire.', 'Altruisme',   'img/hihi/menae.png'),
(3, 'Pizkë',  'Description provisoire.', 'Espièglerie', 'img/hihi/pizke.png'),
(4, 'Varrhë', 'Description provisoire.', 'Passion',     'img/hihi/varrhe.png');

-- Questions
INSERT INTO question (id_question, ordre, texte, texte_en) VALUES
(1, 1, 'Il pleut à verse un dimanche après-midi. Tu…', 'It''s pouring rain on a Sunday afternoon. You…'),
(2, 2, 'Tu trouves une clé inconnue par terre dans la rue.', 'You find an unknown key on the ground in the street.'),
(3, 3, 'Il est 2h du matin à une fête. On te trouve…', 'It''s 2 a.m. at a party. You''re found…'),
(4, 4, 'Tu es transporté dans un centre commercial magique où tout est gratuit pendant 1 heure.', 'You''re transported to a magical mall where everything is free for 1 hour.'),
(5, 5, 'Ta plus grande peur ?', 'Your biggest fear?'),
(6, 6, 'Tu manges une pizza avec ton ami. Il ne reste qu''une part.', 'You''re eating pizza with a friend. There''s only one slice left.'),
(7, 7, 'Quel est ton style de film préféré ?', 'What''s your favourite kind of film?'),
(8, 8, 'Si tu devais te réincarner en animal mythologique…', 'If you were reincarnated as a mythological creature…');

-- Choix
INSERT INTO choix (id_choix, id_question, ordre, libelle, libelle_en) VALUES
(1,  1, 1, 'Sors (sans ton parapluie)', 'Go out (without your umbrella)'),
(2,  1, 2, 'En profites pour travailler', 'Use the time to work'),
(3,  1, 3, 'Doomscrolles et regardes des séries sans modération', 'Doomscroll and binge-watch series'),
(4,  1, 4, 'Écris à quelqu''un à qui tu n''as pas parlé depuis longtemps', 'Text someone you haven''t talked to in ages'),

(5,  2, 1, 'Tu cherches à qui elle pourrait manquer', 'You try to find out who might be missing it'),
(6,  2, 2, 'Tu la laisses là, au cas où quelqu''un la chercherait', 'You leave it there in case someone comes looking for it'),
(7,  2, 3, 'Tu sens que ça veut dire quelque chose', 'You feel like it means something'),
(8,  2, 4, 'Tu l''essaies sur toutes les serrures que tu croises', 'You try it on every lock you come across'),

(9,  3, 1, 'En train de danser', 'Dancing'),
(10, 3, 2, 'Au milieu d''une conversation sur le monde avec quelqu''un', 'Deep in a conversation about the world with someone'),
(11, 3, 3, 'En train de remplir les verres vides', 'Refilling the empty glasses'),
(12, 3, 4, 'En pleine quête secondaire', 'On a side quest'),

(13, 4, 1, 'Tu fonces à la banque prendre le plus d''argent possible, pour le réinvestir pour toi et tes proches', 'You rush to the bank to grab as much money as possible and invest it for you and your loved ones'),
(14, 4, 2, 'Tu entres dans toutes les boutiques sur ton chemin et prends tout ce qui te fait envie sur le moment', 'You walk into every shop on your way and take whatever you want in the moment'),
(15, 4, 3, 'Tu sors ta wishlist et pars chercher ce qu''il y a dessus', 'You pull out your wishlist and go find everything on it'),
(16, 4, 4, 'Tu te perds, te laisses distraire par les arcades et repars sans rien', 'You get lost, get distracted by the arcades and leave with nothing'),

(17, 5, 1, 'Ne plus avoir goût à la vie', 'Losing your zest for life'),
(18, 5, 2, 'Que le monde sombre dans le conflit et l''égoïsme', 'The world sinking into conflict and selfishness'),
(19, 5, 3, 'La monotonie', 'Monotony'),
(20, 5, 4, 'Te perdre toi-même', 'Losing yourself'),

(21, 6, 1, 'Tu le supplies de te laisser la dernière part', 'You beg them to let you have the last slice'),
(22, 6, 2, 'Tu lui donnes la part, sans négocier', 'You give it to them, no negotiation'),
(23, 6, 3, 'Tu attends qu''il détourne le regard et tu avales la part d''un coup', 'You wait until they look away and wolf it down'),
(24, 6, 4, 'Tu lui proposes de couper la part en deux', 'You suggest cutting it in half'),

(25, 7, 1, 'Les films épiques et grandioses', 'Epic, grandiose films'),
(26, 7, 2, 'Les films à scénario qui te retournent le cerveau', 'Mind-bending films'),
(27, 7, 3, 'Les films profonds, peu importe le genre', 'Deep films, whatever the genre'),
(28, 7, 4, 'Les films feel good (on n''est pas là pour souffrir)', 'Feel-good films (we''re not here to suffer)'),

(29, 8, 1, 'Le phénix', 'The phoenix'),
(30, 8, 2, 'Le griffon', 'The griffin'),
(31, 8, 3, 'Le kitsune', 'The kitsune'),
(32, 8, 4, 'La sirène', 'The mermaid');

-- Quel choix donne 1 point à quelle HiHi
INSERT INTO calcul (id_choix, id_hihi, point) VALUES
(1, @esp, 1),   (2, @sag, 1),   (3, @pass, 1),  (4, @alt, 1),
(5, @alt, 1),   (6, @sag, 1),   (7, @pass, 1),  (8, @esp, 1),
(9, @pass, 1),  (10, @sag, 1),  (11, @alt, 1),  (12, @esp, 1),
(13, @alt, 1),  (14, @pass, 1), (15, @sag, 1),  (16, @esp, 1),
(17, @pass, 1), (18, @alt, 1),  (19, @esp, 1),  (20, @sag, 1),
(21, @pass, 1), (22, @alt, 1),  (23, @esp, 1),  (24, @sag, 1),
(25, @pass, 1), (26, @esp, 1),  (27, @sag, 1),  (28, @alt, 1),
(29, @pass, 1), (30, @sag, 1),  (31, @esp, 1),  (32, @alt, 1);
