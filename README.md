# CovoitGo - Application Web de Covoiturage

CovoitGo est une application web permettant de digitaliser les services de covoiturage. Elle met en relation des conducteurs et des passagers afin de publier des trajets, rechercher des destinations, réserver des places et partager des avis en toute sécurité.

## Fonctionnalités principales

- **Authentification sécurisée** : Inscription, connexion et déconnexion avec gestion des sessions PHP et hachage des mots de passe (`password_hash` / `password_verify`).
- **Gestion des trajets (Trips)** : Publication, consultation, modification et suppression de trajets par le conducteur. Recherche par ville de départ et d'arrivée.
- **Gestion des réservations (Reservations)** : Réservation d'une ou plusieurs places par un passager avec vérification automatique des places disponibles et gestion des statuts.
- **Gestion des avis (Reviews)** : Notation et commentaires laissés uniquement par les passagers ayant effectué une réservation valide.
- **Bonus** : Filtrage par date/prix, tableau de bord (statistiques conducteur/passager) et historique des trajets.

## Technologies utilisées

- **Back-End** : PHP (PDO, requêtes préparées, sessions)
- **Base de données** : MySQL
- **Front-End** : HTML5, CSS3 (conforme aux normes W3C)
- **Conteneurisation** : Docker & Docker Compose
- **Modélisation UML / BDD** : PlantUML / draw.io

## Base de données (4 tables)

L'architecture relationnelle repose sur exactement 4 tables normalisées :
1. `users` : Comptes utilisateurs (conducteurs et passagers).
2. `trips` : Trajets publiés par les conducteurs.
3. `reservations` : Places réservées par les passagers sur un trajet.
4. `reviews` : Avis et notes associés aux trajets effectués.

## Diagrammes

- **Diagramme de cas d'utilisation** : `/docs/use_case.png`
- **Diagramme Entité-Association (ERD)** : `/docs/erd.png`

*(Assurez-vous de placer vos images PNG ou PDF dans le dossier `/docs` et d'adapter les chemins ci-dessus.)*

## Installation et lancement avec Docker

1. **Cloner le dépôt :**
   ```bash
   git clone [https://github.com/votre-utilisateur/covoitgo.git](https://github.com/votre-utilisateur/covoitgo.git)
   cd covoitgo
