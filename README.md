<div align="center">

# 📱 Annuaire mobile

**Application web de gestion de contacts, conçue autour d’une interface inspirée d’un répertoire mobile.**

![PHP](https://img.shields.io/badge/PHP-application%20web-777BB4)
![Base de données](https://img.shields.io/badge/base%20de%20donn%C3%A9es-SQLite-003B57)

![Aperçu de l’application](public/preview.png)

</div>

---

## Sommaire

- [Pourquoi ce projet ?](#pourquoi-ce-projet-)
- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Démarrage rapide](#démarrage-rapide)
- [Utilisation](#utilisation)
- [Structure du projet](#structure-du-projet)
- [Publication](#publication)
- [Licence](#licence)
- [Auteur](#auteur)

## Pourquoi ce projet ?

Cet annuaire mobile propose une façon simple de gérer un carnet de contacts depuis une
interface web adaptée à une utilisation sur téléphone. Les contacts sont stockés
localement dans une base SQLite.

## Fonctionnalités

- Affichage du nombre de contacts et de la liste des contacts enregistrés.
- Ajout d’un contact avec son nom, son numéro de téléphone et son adresse e-mail.
- Modification et suppression d’un contact depuis sa fiche.
- Recherche dans le répertoire et filtre par date.
- Détection des adresses e-mail déjà utilisées.
- Affichage des dates de création et de dernière modification.
- Interface responsive avec des fenêtres de consultation et de formulaire.

## Stack technique

| Partie | Technologies |
| --- | --- |
| Serveur et logique applicative | PHP, PDO |
| Base de données | SQLite |
| Interface | HTML, CSS et JavaScript |
| Icônes | Font Awesome 6.2.0 |
| Serveur web recommandé | Apache avec PHP |

La base `model/data.sqlite` est ouverte par `config/db.php`. À son initialisation,
l’application crée la table `contacts` si elle n’existe pas. Les feuilles de
style et les scripts JavaScript sont regroupés dans `assets/`.

## Démarrage rapide

### Prérequis

- PHP avec les extensions PDO et PDO SQLite activées.
- Un navigateur récent.
- Une connexion Internet pour charger Font Awesome et le widget externe intégré
  dans l’interface.

### Lancer en local

À la racine du projet, démarrez le serveur PHP intégré :

```sh
php -S localhost:8000
```

Ouvrez ensuite <http://localhost:8000> dans votre navigateur. Le processus PHP
doit pouvoir écrire dans `model/data.sqlite` afin de créer et mettre à jour les
contacts.

Vous pouvez aussi servir le projet avec Apache et PHP. Dans ce cas, vérifiez que
les modules requis sont activés et que le serveur peut écrire dans le fichier de
base de données.

## Utilisation

La barre de navigation permet d’ajouter un contact, de rechercher dans le
répertoire et de filtrer les contacts par date. Sélectionnez un contact pour
consulter ses coordonnées et ses dates de création et de modification. Depuis
cette fiche, vous pouvez ouvrir le formulaire de modification ou demander sa
suppression.

Les champs nom, téléphone et e-mail sont obligatoires. L’adresse e-mail doit être
unique : si elle est déjà associée à un autre contact, l’application affiche un
message d’erreur. La suppression demande une confirmation avant d’effacer le
contact.

Les données sont conservées dans `model/data.sqlite`; aucune étape d’import ou
de configuration de base de données séparée n’est nécessaire au premier
lancement.

## Structure du projet

```text
.
├── assets/
│   ├── css/
│   │   ├── src/                 # Règles responsive et animations
│   │   ├── footer.css           # Styles du pied de page
│   │   ├── main.css             # Styles principaux
│   │   ├── nav.css              # Styles de la navigation
│   │   └── style.css            # Feuille de style principale importée
│   └── js/
│       ├── filter.js            # Filtrage des contacts par date
│       ├── functions.js         # Recherche et gestion des fenêtres
│       └── main.js              # Interactions principales de l’interface
├── config/
│   └── db.php                   # Connexion SQLite, création et requêtes préparées
├── model/
│   └── data.sqlite              # Base SQLite des contacts
├── views/
│   ├── footer.html              # Pied de page intégré à la navigation
│   └── nav.php                  # Navigation et compteur de contacts
├── exemples readme/             # Exemples de structure pour ce README
├── .htaccess                    # Règles Apache de réécriture et HTTPS
├── index.php                    # Point d’entrée, affichage et actions des contacts
└── README.md
```

## Publication

Le projet peut être publié sur un hébergement prenant en charge PHP et SQLite.
Pointez la racine web vers le dossier du projet et autorisez le processus PHP à
écrire dans `model/data.sqlite`. Le fichier `.htaccess` contient des règles
destinées à Apache, notamment une redirection HTTPS et une réécriture d’URL.
Vérifiez ces règles selon la configuration de l’hébergeur avant la mise en ligne.

## Licence

Distribué sous licence MIT. Voir le fichier [LICENSE](LICENSE).

## Auteur

**RIBOTE--MORAL Noa** : [Portfolio](https://www.noaribote.fr) · [GitHub](https://github.com/noaribote) · [LinkedIn](https://www.linkedin.com/in/ribote-noa)
