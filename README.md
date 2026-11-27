# Portail Clients — Mini-projet SonarQube

Petit CRUD PHP utilisant un fichier JSON comme stockage. Le projet est volontairement simple et sert de support au TP 10.

## Fonctionnalités

- Afficher la liste des clients
- Ajouter un client
- Modifier un client
- Supprimer un client
- Enregistrer les données dans `data/clients.json`

## Prérequis

- PHP 8.0 ou version compatible
- SonarQube démarré sur `http://localhost:9000`
- SonarScanner CLI installé et ajouté au PATH

Aucune base de données ni bibliothèque externe n'est nécessaire.

## 1. Lancer le projet sous Windows

Ouvrir PowerShell dans le dossier du projet et exécuter :

```powershell
php -S localhost:8000
```

Ouvrir ensuite :

http://localhost:8000

Le serveur PHP doit rester ouvert pendant l'utilisation de l'application.

## 2. Tester le CRUD

1. Ajouter un client avec le formulaire.
2. Vérifier qu'il apparaît dans le tableau.
3. Cliquer sur « Modifier » et changer ses informations.
4. Cliquer sur « Supprimer » pour le retirer.
5. Vérifier le contenu du fichier `data/clients.json`.

Le dossier `data` doit être accessible en écriture par PHP.

## 3. Configurer SonarQube

1. Démarrer SonarQube et ouvrir `http://localhost:9000`.
2. Créer un projet avec la clé `DevWebClients`.
3. Générer un token d'analyse.
4. Vérifier que le fichier `sonar-project.properties` est à la racine du projet.

Ne placez pas votre token directement dans un fichier partagé ou dans Git.

## 4. Lancer l'analyse sous Windows (PowerShell)

Depuis la racine du projet :

```powershell
$env:SONAR_TOKEN = "COLLEZ_VOTRE_TOKEN_ICI"
sonar-scanner.bat -Dsonar.token="$env:SONAR_TOKEN"
```

Remplacez le texte entre guillemets par votre vrai token. Gardez-le privé.

Si votre installation utilise `sonar-scanner` au lieu de `sonar-scanner.bat`, utilisez cette commande :

```powershell
sonar-scanner -Dsonar.token="$env:SONAR_TOKEN"
```

## 5. Lancer l'analyse sous Linux

```bash
export SONAR_TOKEN="COLLEZ_VOTRE_TOKEN_ICI"
sonar-scanner -Dsonar.token="$SONAR_TOKEN"
```

Un script simplifié est également fourni dans `ci/sonar-scan.sh`.

## Structure du projet

```text
Portail-Clients-SonarQube/
├── index.html
├── css/
│   └── style.css
├── js/
│   └── app.js
├── php/
│   ├── common.php
│   ├── clients.php
│   ├── add_client.php
│   ├── edit_client.php
│   └── delete_client.php
├── data/
│   └── clients.json
├── ci/
│   └── sonar-scan.sh
├── sonar-project.properties
├── .gitignore
└── README.md
```

## Remarque pour le TP

Le nombre et le type d'issues affichés dépendent de la version de SonarQube, des analyseurs installés et du Quality Profile actif. Si aucun problème n'est détecté, cela ne signifie pas que le projet est incorrect : vérifiez les langages pris en charge et les règles activées. Le TP demande ensuite de relever des problèmes réels, de les corriger et de comparer les deux analyses.

Ce projet est un support pédagogique local, pas une application destinée à être mise en production.
