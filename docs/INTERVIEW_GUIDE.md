# Présenter Stagio en entretien

## Présentation en une minute

« J’ai développé Stagio à YouCode pour aider les étudiants à suivre leurs demandes de stage et les entreprises à traiter les dossiers reçus. L’étudiant recherche une mission et dépose son CV. Le recruteur consulte les candidatures de sa propre entreprise et accepte ou refuse une demande. J’ai choisi Laravel et Blade pour garder dans une seule application l’authentification, les vues et les règles métier. Le défi principal est la confidentialité des CV. Une route contrôle à la fois le rôle et la relation avec la candidature. Lors de la modernisation assistée, nous avons renforcé cette protection, ajouté une contrainte contre les doublons et créé une démonstration isolée. Je peux vous montrer le parcours étudiant et le point de vue du recruteur avec des données fictives. »

## Distinguer les contributions

Le projet initial proposait les comptes, les profils entreprise, les annonces, les candidatures, les décisions et trois tableaux de bord. La branche de maintenance avait déjà introduit le stockage privé et la lecture des anciens CV. La modernisation avec assistance a ajouté le catalogue filtré, les favoris, le contrôle de publication, la modification et la suspension des annonces, les vues françaises, la démo, les tests métier et le conditionnement Docker.

Pour illustrer ces changements, comparer main, fix/php-maintenance et feature/portfolio-modernization. Ouvrir routes/web.php, DashboardController, OffreController et CandidatureController. Suivre ensuite le test RecruitmentTest en expliquant les assertions.

## Parcours technique

La session identifie l’utilisateur après la connexion. Le middleware de rôle limite les pages. Les relations Eloquent filtrent les données accessibles. Une entreprise appartient à un utilisateur et publie plusieurs offres. Une candidature relie un étudiant à une offre et stocke le chemin du CV. Le tableau de bord agrège les statuts sur ce même périmètre.

Le rendu Blade côté serveur réduit le nombre de couches à maintenir. Une condition SQL protège la décision en cas de double clic. Le stockage des fichiers étant indépendant de la base, un échec d’insertion nécessite un nettoyage explicite.

Le conteneur assemble les ressources Vite puis lance Laravel sous Apache. En démo, les migrations et le seeder préparent SQLite. Un hébergement persistant conserve la base et les CV séparément. Le test local ne prouve pas la disponibilité d’une URL publique.

## Quinze questions et réponses

1. **Quel problème résous-tu ?** Le suivi dispersé des candidatures et la difficulté de retrouver une décision.
2. **Pourquoi MVC ?** Les modèles expriment les relations, les contrôleurs orchestrent les requêtes et Blade affiche les résultats.
3. **Pourquoi Laravel ?** Les migrations, les sessions, la validation et les tests HTTP donnent une base commune.
4. **Comment fonctionne l’inscription ?** Seuls les rôles étudiant et entreprise sont proposés. La transaction crée aussi le profil entreprise si nécessaire.
5. **Pourquoi vérifier le propriétaire après le rôle ?** Deux recruteurs ont le même rôle mais ne doivent jamais lire les dossiers l’un de l’autre.
6. **Comment éviter un doublon simultané ?** La vérification préalable améliore le message. L’index unique en base tranche les requêtes concurrentes.
7. **Que devient un CV si l’insertion échoue ?** Le traitement supprime le nouveau fichier et propage les erreurs inattendues.
8. **Comment protéger le téléchargement ?** Charger la candidature accessible à l’utilisateur, puis renvoyer un téléchargement privé sans cache.
9. **Pourquoi grouper les conditions OR ?** Sans parenthèses, une correspondance sur le nom peut contourner les contraintes appliquées avant la recherche.
10. **Comment réduire les requêtes N+1 ?** Charger les relations nécessaires avec with et calculer les indicateurs par groupes.
11. **Pourquoi suspendre une annonce ?** Une suppression en cascade ferait perdre des dossiers. La suspension conserve le suivi.
12. **Deux recruteurs peuvent-ils changer la même décision ?** Seule la première mise à jour sur un statut pending réussit.
13. **Comment fonctionne un favori ?** La table de liaison stocke un couple utilisateur et offre unique.
14. **Comment tester les permissions ?** Authentifier une entreprise différente dans le test, tenter le téléchargement et vérifier le refus ainsi que l’absence de modification.
15. **Pourquoi isoler la démo ?** Une base séparée, des rôles limités et le blocage des écritures permettent une visite sans données personnelles.
