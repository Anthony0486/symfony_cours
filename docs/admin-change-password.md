Tests fonctionnels :

| Test | Résultat attendu | OK / KO |
| --- | --- | --- |
| Ouverture depuis la liste | Page personnalisée et compte correct | OK |
| Navigation Annuler | Retour à la liste sans modification | OK |
| GET direct sur la page | Aucun changement de mot de passe | OK |
| Soumission vide | Erreur de validation, aucune modification | OK |
| Confirmation différente | Erreur, aucune modification | OK |
| Mot de passe trop court | Erreur, aucune modification | OK |
| Jeton CSRF absent ou altéré | Soumission rejetée, aucune modification | OK |
| Soumission valide | Redirection et message de succès | OK |
| Connexion du compte cible avec le nouveau mot de passe | Connexion réussie | OK |
| Connexion du compte cible avec l'ancien mot de passe | Connexion refusée | OK |
| Vérification du compte témoin et des autres attributs | Aucune modification inattendue | OK |
| Accès GET direct avec ROLE_USER | Accès refusé (403) | OK |
| Tentative POST directe avec ROLE_USER | Accès refusé, aucune modification | OK |
| Accès sans authentification | Redirection vers la connexion, aucune modification | OK |
| Identifiant inexistant (admin connecté) | 404 | OK |
| Création et édition standard d'un utilisateur | Fonctionnement initial conservé | OK |

Tous les 16 scénarios fonctionnels ont été exécutés via PHPUnit et tous sont passés (OK — 16 tests, 96 assertions).

Questions : 

Questions : pourquoi le champ password n'apparaît-il pas dans le formulaire d'édition ? La contrainte Length appliquée à l'attribut qui contient un hash garantit-elle la longueur du mot de passe saisi ?

Grâce à la fonction 'onlyWhenCreating()' qui permet de masquer le champs quand on pas en mode création.

Question : quelle est la différence entre linkToCrudAction() et linkToRoute() ?

linkToCrudAction() concerne les routes utilisée dans le dashboard admin et linkToRoute() les routes 'générales' de l'appli .

Questions : pourquoi utiliser le layout du bundle plutôt que base.html.twig ? Quel est l'intérêt de conserver le contexte EasyAdmin 

Pour garder une cohérence de design entre les pages de l'espace admin.

Questions : pourquoi ne pas utiliser md5() ou sha256() ? Pourquoi persist() n'est-il pas nécessaire pour une entité existante déjà managée ? Quel serait l'intérêt de réutiliser ce service depuis une commande Symfony ?

Question : quel problème le pattern Post/Redirect/Get permet-il d'éviter lorsque l'utilisateur actualise la page après une modification réussie ?


Questions de synthèse sécurité :

Masquer une action dans une interface suffit-il à empêcher l'accès direct à son URL ? Quel rôle jouent access_control et IsGranted ?

Non, il faut restreindre l'accès grâce access_control et IsGranted pour eviter un potentiel accès depuis l'url.

Pourquoi un jeton CSRF est-il nécessaire même lorsque l'utilisateur est connecté ?
Pourquoi RepeatedType et PasswordType ne hachent-ils pas automatiquement le mot de passe dans ce formulaire ?
Un administrateur devrait-il pouvoir changer le mot de passe d'un autre administrateur ? Comment un Voter pourrait-il affiner cette autorisation ?
Que devrait-on journaliser lors d'une modification administrative de mot de passe ? Quelles données ne doivent jamais être journalisées ?