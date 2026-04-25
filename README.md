# Laravel

## Ce Guide Permet de _travailler en equipe_ Adapter A NAjah'S Core!

### Récuperation des depots GIT

```bash
 git add .
 git commit -m "le-message"
```

-   se positionner sur sa branche et recuperer toute le depot

```bash
 git fetch
```

-   switcher vers la branche develop

```bash
 git checkout develop
```

-   maintenant recuperer les donné actuel sur develop en local

```bash
 git pull
```

-   switcher sur ta branche

```bash
 git checkout ma-branch
```

-   merger le develop pour avoir merger les derniere modifications et gerer les conflit si il y en a

```bash
 git merge develop
```

-   et ensuite pusher

```bash
 git push
```

> [!CAUTION]
> Ceci si et seulement si tu dois Pusher ton travailler pour que le Lead merge si ton travail nest pas fini arrete toi à :

```bash
 git add .
 git commit -m "le-message"
 git push origin ta-branch
```

-   Commande a executer pour creer le super admin et ses permissions

```bash

php artisan permissions:sync -P
php artisan app:roles:generate
php artisan app:permissions:generate
php artisan db:seed --class PricingRuleTemplateSeeder
php artisan db:seed --class VehicleTypeSeeder  
php artisan db:seed --class LegalDocumentTypeSeeder


```

-   lier les stockage de fichier

```bash
php artisan storage:link

```

-   La documentation a generer et trouvé dans storage/app/specs/loaban.yaml a tester sur https://editor.swagger.io/

```bash
php artisan orion:specs --path="specs/loaban.yaml"

```

> [!CAUTION]
> pour voir sur l'admin les images bien generer garder dans le .env cette forme : APP_URL=http://127.0.0.1:8000

> [!CAUTION]
> Identifiant admin : najahscore@gmail.com mdp : ?0Ant1Work sur http://127.0.0.1:8000/admin/login




//dans la table transport voir combien la personne a gagne,la commission continuer avec les filtres 
