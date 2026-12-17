# Scripts PostgreSQL (Rémilefabo)

Instance cible : **PostgreSQL 18.4** (Kappsul — base `remilefabo`, accès via VPN UL).

## Ordre d'exécution

1. `01_schema.sql` — Types énumérés (`ETroc`, `TFonction`), tables, clés étrangères, contraintes `CHECK` et déclencheurs
   (exécuté par `admin_mathieu` ou `admin_remi`).
2. `02_grants.sql` — Création du rôle applicatif `app_remilefabo` et attribution des privilèges minimaux (`SELECT`,
   `INSERT`, `UPDATE`, sans `DELETE`, avec `USAGE`/`SELECT` sur les séquences et `UPDATE` sur `Signalement`).
3. `03_seed.sql` — Jeu de données de test (comptes d'association, membres standards et Bureau, fèves, trocs et
   signalements pour la recette).

## Points d'attention (Rendu 3)

- `ETroc` doit inclure `'EN_ATTENTE_VALIDATION'`.
- `Signalement.dateSignalement` doit être en `TIMESTAMP NOT NULL`.
- `Signalement.resolu` doit être en `BOOLEAN NOT NULL DEFAULT FALSE`.
