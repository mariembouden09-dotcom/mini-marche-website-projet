-- =====================================================================
-- Mini-Supermarket — base de données « mini_marche_mariem »
-- Réalisé par : Mariem Bouden
-- Ce fichier crée la base, les 4 tables et les produits de départ
-- (les produits viennent des pages HTML de la première version du site).
-- Utilisation : soit ouvrir install.php dans le navigateur,
--               soit phpMyAdmin > Importer > ce fichier.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS mini_marche_mariem
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_marche_mariem;

-- 1) Les comptes (clients et administrateurs)
CREATE TABLE IF NOT EXISTS utilisateurs (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nom           VARCHAR(100) NOT NULL,
  prenom        VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe  VARCHAR(255) NOT NULL,           -- mot de passe haché (password_hash)
  role          ENUM('client','admin') NOT NULL DEFAULT 'client',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2) Le catalogue
CREATE TABLE IF NOT EXISTS produits (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nom         VARCHAR(150) NOT NULL,
  description TEXT NULL,
  prix        DECIMAL(10,2) NOT NULL,
  ancien_prix DECIMAL(10,2) NULL,                -- rempli seulement si le produit est en promotion
  image       VARCHAR(255) NULL,                 -- nom du fichier dans le dossier images1
  categorie   VARCHAR(50) NOT NULL,
  stock       INT NOT NULL DEFAULT 0,
  date_ajout  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3) Une ligne par commande
CREATE TABLE IF NOT EXISTS commandes (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  utilisateur_id    INT NOT NULL,
  total             DECIMAL(10,2) NOT NULL,
  adresse_livraison VARCHAR(255) NOT NULL,
  telephone         VARCHAR(20) NOT NULL,
  mode_paiement     VARCHAR(50) NOT NULL DEFAULT 'Paiement à la livraison',
  statut            ENUM('En attente','Confirmée','Livrée','Annulée') NOT NULL DEFAULT 'En attente',
  date_commande     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
) ENGINE=InnoDB;

-- 4) Les produits de chaque commande (relation plusieurs-à-plusieurs)
CREATE TABLE IF NOT EXISTS details_commande (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  commande_id INT NOT NULL,
  produit_id  INT NOT NULL,
  quantite    INT NOT NULL,
  prix        DECIMAL(10,2) NOT NULL,            -- prix au moment de l'achat
  FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
  FOREIGN KEY (produit_id)  REFERENCES produits(id)
) ENGINE=InnoDB;

-- Produits de départ (91 produits)
INSERT INTO produits (nom, description, prix, ancien_prix, image, categorie, stock) VALUES
('Sprite', NULL, 6, NULL, 'sprite canette.jpg', 'Boisson', 50),
('7up', NULL, 6, NULL, '7up.jpg', 'Boisson', 50),
('Coca-Cola', NULL, 6, NULL, 'coca canette.jpg', 'Boisson', 50),
('Fanta', NULL, 6, NULL, 'fanta canete.jpg', 'Boisson', 50),
('Pepsi', NULL, 6, NULL, 'pepsi.jpg', 'Boisson', 50),
('Monster', NULL, 20, NULL, 'monster.jpg', 'Boisson', 50),
('RedBull', NULL, 20, NULL, 'redbull.jpg', 'Boisson', 50),
('Speed', NULL, 20, NULL, 'speed.jpg', 'Boisson', 50),
('Hell', NULL, 12, NULL, 'Hell Energy Drink.jpg', 'Boisson', 50),
('Orange jus', NULL, 7, NULL, 'orange-juce.jpg', 'Boisson', 50),
('Mango jus', NULL, 7, NULL, 'mango juce.jpg', 'Boisson', 50),
('Apple jus', NULL, 7, NULL, 'pomme juce.jpg', 'Boisson', 50),
('Watermelon-juce', NULL, 7, NULL, 'Watermelon-juce.jpg', 'Boisson', 50),
('Ananas 1KG', 'Prix au kilo', 25, NULL, 'ananas.jpg', 'Fruit & légume', 50),
('Avocat 1KG', 'Prix au kilo', 21, NULL, 'avocat.jpg', 'Fruit & légume', 50),
('Banane 1KG', 'Prix au kilo', 13, NULL, 'banane.jpg', 'Fruit & légume', 50),
('Kiwi 1KG', 'Prix au kilo', 23, NULL, 'kiwi.jpg', 'Fruit & légume', 50),
('Orange 1KG', 'Prix au kilo', 7, NULL, 'orange.jpg', 'Fruit & légume', 50),
('Mangue 1KG', 'Prix au kilo', 30, NULL, 'mangue.jpg', 'Fruit & légume', 50),
('Poire 1KG', 'Prix au kilo', 17, NULL, 'poire.jpg', 'Fruit & légume', 50),
('Raisins 1KG', 'Prix au kilo', 16, NULL, 'raisins عنب.jpg', 'Fruit & légume', 50),
('Aubergine 1KG', 'Prix au kilo', 13.50, NULL, 'aubergine  باذنجان.jpg', 'Fruit & légume', 50),
('Carrote 1KG', 'Prix au kilo', 8, NULL, 'carrote.jpg', 'Fruit & légume', 50),
('Chou-fleur 1KG', 'Prix au kilo', 12, NULL, 'Chou-fleur.jpg', 'Fruit & légume', 50),
('citrouille 1KG', 'Prix au kilo', 9, NULL, 'citrouille.jpg', 'Fruit & légume', 50),
('Onion 1KG', 'Prix au kilo', 10, NULL, 'onion.jpg', 'Fruit & légume', 50),
('Poivre 1KG', 'Prix au kilo', 16, NULL, 'poivre.jpg', 'Fruit & légume', 50),
('Pomme de terre 1KG', 'Prix au kilo', 9, NULL, 'pomme de terre.jpg', 'Fruit & légume', 50),
('Tomate 1KG', 'Prix au kilo', 7, NULL, 'Tomate.jpg', 'Fruit & légume', 50),
('Baguette', NULL, 1.5, NULL, 'baguette.jpg', 'Boulangerie', 50),
('Pain', NULL, 1.5, NULL, 'pain.jpg', 'Boulangerie', 50),
('Mini galettte beldi', NULL, 3.75, NULL, 'minin galette beldi.webp', 'Boulangerie', 50),
('Pain rond', NULL, 2, NULL, 'pain rend.webp', 'Boulangerie', 50),
('Chocolate Croissant', NULL, 1.5, NULL, 'chocolat croissant.webp', 'Boulangerie', 50),
('Croissant courbé', NULL, 1.5, NULL, 'croissant courbé.jpg', 'Boulangerie', 50),
('Croissant pur beurre', NULL, 3, NULL, 'Croissant pur beurre.webp', 'Boulangerie', 50),
('Pain suisse aux pépites de chocolat noir', NULL, 2.5, NULL, 'Pain suisse aux pépites de chocolat noir.webp', 'Boulangerie', 50),
('Briouate amande 500g', NULL, 112, NULL, 'Briouate amande 500g.jpg', 'Boulangerie', 50),
('Briouates aux amandes 200g', NULL, 55.90, NULL, 'Briouates aux amandes 200g.jpg', 'Boulangerie', 50),
('Plateau Sablé - Grand', NULL, 189.90, NULL, 'Plateau Sablé - Grand.jpg', 'Boulangerie', 50),
('Plateau Prestige - Grand', NULL, 330, NULL, 'Plateau Prestige - Grand.jpg', 'Boulangerie', 50),
('Danone activia', NULL, 3, NULL, 'danone activia.jpg', 'Produits laitiers', 50),
('Danone fraise', NULL, 3, NULL, 'danone fraise.jpg', 'Produits laitiers', 50),
('lait', NULL, 6, NULL, 'lait.jpg', 'Produits laitiers', 50),
('Nido', NULL, 132, NULL, 'nido promo.jpg', 'Produits laitiers', 50),
('Kiri', NULL, 22, NULL, 'kiri.jpg', 'Produits laitiers', 50),
('Beurre', NULL, 70, NULL, 'beurre.jpg', 'Produits laitiers', 50),
('LA HOLLANDAISE', NULL, 31.90, NULL, 'hollandaise.webp', 'Produits laitiers', 50),
('Fromage frais à tartiner Jben duo 2x190g - CHERGUI', NULL, 29, NULL, 'CHERGUI fromage.jpg', 'Produits laitiers', 50),
('Fromage Edam boule environ 900g - KROON', NULL, 120, NULL, 'Fromage Edam boule environ 900g - KROON.jpg', 'Produits laitiers', 50),
('Fromage cuisine bloc goût Edam 90g - LA VACHE QUI RIT', NULL, 19.50, NULL, 'Fromage cuisine bloc goût Edam 90g - LA VACHE QUI RIT.jpg', 'Produits laitiers', 50),
('Coffee machine', NULL, 750, NULL, 'Coffee Machine.jpg', 'Electromenager', 50),
('Toaster', NULL, 499, NULL, 'toaster.jpg', 'Electromenager', 50),
('Waffle maker', NULL, 455, NULL, 'waffle maker.jpg', 'Electromenager', 50),
('moulinex', NULL, 366.90, NULL, 'moulinex.jpg', 'Electromenager', 50),
('Hache viande ME106832 1400W noir - MOULINEX', NULL, 799, NULL, 'Hache viande ME106832 1400W noir - MOULINEX.jpg', 'Electromenager', 50),
('Barbecue et plancha électrique SGB 106BK - SENCOR', NULL, 799, NULL, 'Barbecue et plancha électrique SGB 106BK - SENCOR.jpg', 'Electromenager', 50),
('Kitchen machine', NULL, 899, NULL, 'Barbecue et plancha électrique SGB 106BK - SENCOR.webp', 'Electromenager', 50),
('Friteuse air fryer 5L 1450W - MGS', NULL, 480, NULL, 'Friteuse air fryer 5L 1450W - MGS.jpg', 'Electromenager', 50),
('Air fryer easy fry mega ss 7,5L ey855d10 - TEFAL', NULL, 1750, NULL, 'Air fryer easy fry mega ss 7,5L ey855d10 - TEFAL.jpg', 'Electromenager', 50),
('Dual air fryer 3L + 6L = 9L 2850W AF324AC - DENWA', NULL, 1230, NULL, 'Dual air fryer 3L + 6L = 9L 2850W AF324AC - DENWA.jpg', 'Electromenager', 50),
('Aspirateur ASPIRATEUR LX7-2-ECO - AEG', NULL, 1559, NULL, 'Aspirateur ASPIRATEUR LX7-2-ECO - AEG.jpg', 'Electromenager', 50),
('Aspirateur ASPIRATEUR SS SAC CY7089 800W - SEVERIN', NULL, 1399, NULL, 'Aspirateur ASPIRATEUR SS SAC CY7089 800W - SEVERIN.jpg', 'Electromenager', 50),
('Shampoo baea', NULL, 37.50, NULL, 'shampoo balea men.jpg', 'Cosmetique', 50),
('Shampoo ultrado', NULL, 36, NULL, 'shampoo ultrado.jpg', 'Cosmetique', 50),
('HEAD & SHOULDERS', NULL, 37, NULL, 'Shampoing Menthol 400ml - HEAD & SHOULDERS.webp', 'Cosmetique', 50),
('Les Karités', NULL, 59, NULL, 'Après-shampoing ultra hydratant au beurre de karité 400ml - LES KARITÉS.webp', 'Cosmetique', 50),
('Gel douche dove', NULL, 36, NULL, 'gel douche dove.jpg', 'Cosmetique', 50),
('Gel douche Abricot 250ml - NIVEA', NULL, 42, NULL, 'Gel douche Abricot 250ml - NIVEA.webp', 'Cosmetique', 50),
('Baume douche Vanille & Beurre de Jojoba USHUAIA', NULL, 39.50, NULL, 'Baume douche Vanille & Beurre de Jojoba 300 ml - USHUAIA.webp', 'Cosmetique', 50),
('Gel douche 3en1 Sport 250ml - NIVEA MEN', NULL, 46, NULL, 'Gel douche 3en1 Sport 250ml - NIVEA MEN.webp', 'Cosmetique', 50),
('Gillette', NULL, 40, NULL, 'gillette deodorant.jpg', 'Cosmetique', 50),
('Déodorant NIVEA MEN', NULL, 25.50, NULL, 'Déodorant bille Homme Black & White Original 50ml - NIVEA MEN.webp', 'Cosmetique', 50),
('Déodorant L''ORÉAL WOMEN EXPERT', NULL, 26, NULL, 'Déodorant anti-traces 48H Shirt Protect 50ml - L''ORÉAL woMEN EXPERT.jpg', 'Cosmetique', 50),
('Déodorant spray AXE', NULL, 41.75, NULL, 'Lot de 2 déodorant spray excite 2x150ml - AXE.webp', 'Cosmetique', 50),
('lames de rasoir mach3 turbo GILLETTE', NULL, 246.75, NULL, '8 Recharges de lames de rasoir mach3 turbo - GILLETTE.webp', 'Cosmetique', 50),
('4 rasoirs parfum-BIC', NULL, 53.95, NULL, '4 rasoirs parfum lavande et eucalyptus 3 lames Soleil Escape - BIC.webp', 'Cosmetique', 50),
('Mousse à raser NIVEA', NULL, 61, NULL, 'Mousse à raser Sensitive 200ml - NIVEA MEN.webp', 'Cosmetique', 50),
('Baume après-rasage NIVEA', NULL, 64.99, NULL, 'Baume après-rasage Sensitive 100ml - NIVEA MEN.webp', 'Cosmetique', 50),
('Montre avec ecouteurs', NULL, 265, 454, 'montre avec ecouteure.jpg', 'Autres', 50),
('Vr casque', NULL, 200, 306, 'Vr casque.jpg', 'Autres', 50),
('4 Manchons de doigt', NULL, 19, 31, 'manchons de doigt.jpg', 'Autres', 50),
('Clavier & souris gaming', NULL, 275, 454, 'souris clavier gaming.jpg', 'Autres', 50),
('Jeux de Bébé', NULL, 130, 170, 'Aquarium colore push n spin.jpg', 'Autres', 50),
('8 flèches excel mk3 - AUCHAN', NULL, 70, 99, '8 flèches excel mk3 - AUCHAN.jpg', 'Autres', 50),
('Coffret cadeau bébé', NULL, 269, 300, 'Coffret cadeau bébé.webp', 'Autres', 50),
('Assortiment perles bijoux', NULL, 89.99, 120, 'Assortiment perles bijoux.webp', 'Autres', 50),
('Mug etoiles du maroc', NULL, 14.99, 20, 'Mug etoiles du maroc.webp', 'Autres', 50),
('Mug fenetre zellige', NULL, 14.99, 20, 'Mug fenetre zellige.webp', 'Autres', 50),
('Mug passion foot morocco', NULL, 14.99, 20, 'Mug passion foot morocco.webp', 'Autres', 50),
('Mug ferveur rouge', NULL, 14.99, 20, 'Mug ferveur rouge.webp', 'Autres', 50);
