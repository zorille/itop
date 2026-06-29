# ticket-screen-time

Module iTop compatible iTop 3.2.0+ qui mesure le temps pendant lequel un ticket est affiché dans le back-office.

## Fonctionnement

- Affiche un compteur flottant sur les pages d'objet avec `class` et `id`.
- Le compteur tourne si l'onglet est visible, non inactif et non mis en pause.
- Le bouton `play/pause` permet de suspendre ou reprendre le comptage.
- Le temps est persisté par paliers dans `TicketScreenTime` avec : ticket, utilisateur connecté, secondes, dernière mise à jour.
- La saisie dans les journaux public/privé est automatiquement comptée car les événements `input`/`change`/`keydown` maintiennent la session active.

## Compatibilité

- Version minimale iTop : 3.2.0.
- Dépendance module : `itop-tickets/3.2.0`.
- Format XML datamodel : `itop_design version="3.0"`, compatible avec iTop 3.x.

## Installation

1. Copier le dossier `ticket-screen-time` dans `extensions/`. Le fichier `extension.xml` déclare `itop_version_min=3.2.0`.
2. Lancer `/setup/` et sélectionner le module.
3. Vérifier/mettre à jour avec `/toolkit/` sur une instance de développement avant production.

## Paramètres

Dans `conf/production/config-itop.php`, section du module :

- `heartbeat_seconds` : fréquence d'enregistrement, 15 secondes par défaut.
- `idle_timeout_seconds` : arrêt du comptage après inactivité, 300 secondes par défaut.

## Attention

Ce module cible iTop 3.2.0 minimum. Valider avec `/toolkit/` puis `/setup/` sur une instance de développement iTop 3.2.x avant production.
