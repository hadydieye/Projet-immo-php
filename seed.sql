-- Données mockées pour une agence immobilière guinéenne
-- Usage : mysql -u root gestion_immo < seed.sql

INSERT INTO proprietes (titre, description, ville, adresse, prix_location, prix_achat, photo) VALUES
('Villa haut standing - Minière', 'Superbe villa de 4 chambres avec piscine, jardin tropical et vue imprenable. Quartier calme et sécurisé, proche de toutes les commodités. Cuisine équipée, climatisation centrale, parking pour 2 voitures.', 'Conakry', 'Quartier Minière, Ratoma', 8500000, 850000000, ''),
('Appartement meublé - Kaloum', 'Appartement moderne 3 pièces au cœur du centre-ville. Idéal pour expatriés. Salon spacieux, 2 chambres, grande terrasse, groupe électrogène, internet fibre, sécurité 24h/24.', 'Conakry', 'Centre-ville, Kaloum', 5500000, 450000000, ''),
('Maison traditionnelle rénovée', 'Belle maison de type traditionnel entièrement rénovée. 3 chambres, grand salon, cour intérieure, puits et jardin potager. Idéal pour une famille. Proche du marché central.', 'Kankan', 'Quartier Centre, Kankan', 2500000, 180000000, ''),
('Terrain à bâtir - Nongo', 'Magnifique terrain plat de 600 m² dans un lotissement viabilisé. Titre foncier en règle. Idéal pour construction villa ou investissement. Eau, électricité et voirie disponibles.', 'Conakry', 'Nongo, Ratoma', 0, 350000000, ''),
('Duplex moderne - Cimenterie', 'Duplex contemporain de 5 pièces avec toit terrasse. Vue panoramique sur la ville. 3 chambres dont une suite parentale, grand salon lumineux, cuisine américaine, garage.', 'Conakry', 'Cimenterie, Dixinn', 7000000, 650000000, ''),
('Studio meublé - Taouyah', 'Studio tout équipé idéal pour étudiant ou jeune actif. Meublé, Wi-Fi, climatisation, accès plage à pied. Proche université et centre commercial.', 'Conakry', 'Taouyah, Ratoma', 1800000, 95000000, ''),
('Villa avec piscine - Lambanyi', 'Magnifique villa de luxe avec grande piscine, jardin paysagé, dépendance pour gardien. 5 chambres, salon double, salle de cinéma, barbecue. Sécurité privée.', 'Conakry', 'Lambanyi, Ratoma', 12000000, 1200000000, ''),
('Maison de campagne - Faranah', 'Maison de vacances au calme, entourée de nature. 3 chambres, grande véranda, terrain arboré de 2000 m². Idéal week-end ou télétravail. Puits et groupe électrogène.', 'Faranah', 'Route de Kissidougou, Faranah', 1500000, 120000000, ''),
('Appartement vue mer - Kaporo', 'Superbe appartement de standing avec vue directe sur l''océan Atlantique. 3 chambres, grand salon, terrasse aménagée, cuisine haut de gamme, parking souterrain.', 'Conakry', 'Kaporo, Ratoma', 9000000, 780000000, ''),
('Concession familiale - Labé', 'Grande concession traditionnelle au cœur du Fouta. 4 chambres, plusieurs salons, cour intérieure, mosquée à proximité. Idéal grande famille. Eau courante et électricité.', 'Labé', 'Quartier Madina, Labé', 1200000, 85000000, ''),
('Villa moderne - Kipé', 'Villa contemporaine de 3 chambres avec jardin paysager et garage. Quartier résidentiel calme, proche des écoles et commerces. Climatisation réversible, alarme.', 'Conakry', 'Kipé, Ratoma', 4500000, 380000000, ''),
('Appartement T2 - Sonfonia', 'Bel appartement 2 pièces dans résidence sécurisée. Salon/salle à manger, chambre, cuisine équipée, salle d''eau. Groupe électrogène et parking visiteur.', 'Conakry', 'Sonfonia, Ratoma', 2200000, 150000000, ''),
('Villa d''architecture soudanaise', 'Magnifique villa inspirée de l''architecture soudano-sahélienne. 4 chambres, grande cour, terrasse couverte. Mélange parfait de tradition et modernité.', 'Kindia', 'Quartier Plateau, Kindia', 2000000, 160000000, ''),
('Immeuble de rapport - Madina', 'Immeuble de 6 appartements (2 T2, 2 T3, 2 studios). Revenus locatifs réguliers. Idéal investisseur. Tous loués. Rendement annuel garanti.', 'Conakry', 'Madina, Ratoma', 0, 950000000, ''),
('Chambre meublée - Cosa', 'Chambre meublée avec salle de bain privative dans villa. Accès salon et cuisine partagés. Idéal étudiant ou stagiaire. Électricité et eau incluses.', 'Conakry', 'Cosa, Dixinn', 800000, 0, ''),
('Villa de standing - Koloma', 'Superbe villa de 4 chambres avec piscine, salle de sport et home cinéma. Prestations haut de gamme. Quartier sécurisé, proche centre commercial.', 'Conakry', 'Koloma, Ratoma', 10000000, 900000000, ''),
('Concession agricole - Mamou', 'Grande concession avec maison 4 chambres + dépendance + terrain cultivable 5000 m². Puits, verger, élevage possible. Idéal retraite ou investissement.', 'Mamou', 'Route de Dalaba, Mamou', 0, 200000000, ''),
('Bureaux meublés - Kaloum', 'Bureau spacieux (80 m²) entièrement meublé dans immeuble moderne. Réception, salle de réunion, climatisation, internet fibre, parking. Idéal PME/ONG.', 'Conakry', 'Immeuble Sona, Kaloum', 3500000, 0, ''),
('Villa de vacances - Îles de Loos', 'Charmante villa pieds dans l''eau sur l''île de Kassa. 2 chambres, grande terrasse, accès plage privé. Parfait week-end ou location saisonnière.', 'Conakry', 'Île de Kassa', 0, 250000000, ''),
('Maison mitoyenne - Bonfi', 'Maison de ville 3 chambres avec petite cour. Quartier populaire et animé. Proche gare routière, marchés et écoles. Idéal primo-accédant.', 'Conakry', 'Bonfi, Matam', 1500000, 110000000, '');

-- Création d'un client de démo
INSERT IGNORE INTO clients (nom, prenom, email, telephone, password, role) VALUES
('Diallo', 'Mamadou', 'client@demo.com', '+224 622 11 22 33', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client');
-- Mot de passe du client demo : password
