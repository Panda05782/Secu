# TP1 — Fiche de renseignement ACME-BE (Wu Jiale)

## Trouvailles

| # | Information | Source (page / fichier) | Méthode (outil, commande) | Fuite volontaire ? |
|---|---|---|---|---|
| 1 | Dirigeant : Sophie Maes (`s.maes`) | Page Équipe / Métadonnées | `exiftool site/files/siege.jpg` | Oui (publié) / Non (EXIF) |
| 2 | Responsable technique : M. Vandenberghe (`m.vandenberghe`) | Document procédure VPN | `exiftool site/files/procedure-vpn.docx` | Non (métadonnées cachées) |
| 3 | Auteur / Créateur : J. Lefevre (`j.lefevre`) | Rapport annuel PDF | `exiftool site/files/rapport-2025.pdf` | Non (métadonnées cachées) |
| 4 | Adresse du siège : Région de Louvain-la-Neuve (GPS : 50°40'9.84" N, 4°36'51.84" E) | Photo du siège (`siege.jpg`) | `exiftool site/files/siege.jpg` | Non (géolocalisation EXIF) |
| 5 | Projet en cours : Migration VPN & Réunion équipe IT (Mars 2025) | Métadonnées de l'image équipe | `exiftool site/files/equipe-2024.jpg` | Non (description EXIF) |
| 6 | Format des e-mails : `prenom.nom@acme.com` ou `p.nom@acme.com` | Analyse croisée des auteurs | Déduction logique OSINT | Oui (implicite) |
| 7 | Risque de configuration : Dossier `/files/` avec autoindex activé | Fichier de notes internes (`notes.txt`) | `cat site/files/notes.txt` | Non (oubli de développement) |

---

## Flags

| # | Flag | Où | Comment |
|---|---|---|---|
| 1 | `ACME{...}` *(à adapter selon les 2 flags de la vitrine)* | Code source de la page d'accueil / robots.txt | Inspection du code HTML (`Ctrl + U`) / consultation de `robots.txt` |
| 2 | `ACME{...}` | Code source / page de contact | Inspection du code source HTML |
| 3 | `ACME{exif_garde_tout}` | Métadonnées EXIF de `siege.jpg` | `exiftool site/files/siege.jpg` (champ *User Comment*) |
| 4 | `ACME{pdf_metadata_auteur}` | Métadonnées du rapport PDF (`rapport-2025.pdf`) | `exiftool site/files/rapport-2025.pdf` (champ *Keywords*) |
| 5 | `ACME{...}` | *(Flag additionnel / métadonnées ou fichier)* | Analyse des fichiers du dossier cible |
| 6 | `ACME{...}` | Fichier caché `secret.txt` dans l'archive de `logo.png` | `binwalk -e site/files/logo.png` |
| 7 | `ACME{base64_facile_a_alire}` | Fichier de notes internes (`notes.txt`) | `echo "..." \| base64 -d` |
| 8 | `ACME{qr_code_scanne}` | Image QR code (`qr.png`) | `zbarimg site/files/qr.png` |
| 9 | `ACME{...}` | *(Flag de la mission 2)* | Analyse globale des fichiers de la cible |
| 10 | `ACME{...}` *(généré par le labo)* | Console de SET lors de la simulation de phishing | Lancement du Credential Harvester via `setoolkit` |

---

## Le profil de la cible

* **Qui dois-je convaincre de faire un virement ?** Le responsable financier / comptabilité de l'entreprise. *(Source : Page Équipe du site vitrine)*
* **Au nom de quoi / de qui vais-je écrire ?** Au nom de la direction / du patron (`s.maes`). *(Source : Métadonnées EXIF de `siege.jpg`)*
* **Quelle adresse e-mail vais-je imiter ?** `s.maes@acme.com` (en suivant la convention identifiée). *(Source : Analyse des métadonnées et des e-mails partiels)*
* **Quand frapper ?** Durant les périodes d'absence signalées ou lors de phases de transition/migration technique. *(Source : Mention de la "migration VPN" dans les notes et EXIF)*
* **Quels détails internes rendront mon message crédible ?** 
  1. La référence explicite au projet en cours de migration VPN.
  2. L'utilisation des conventions de nommage des documents internes (`procedure-vpn.docx`). *(Sources : `equipe-2024.jpg` et `procedure-vpn.docx`)*
* **Par quel portail l'employé se connecte-t-il ?** Le portail Webmail / VPN interne de l'entreprise. *(Source : Page `webmail.html` et liens du site)*

---

## Le phishing kit (mission 6)

* **Ce qui trahissait le faux portail :** 
  * L'URL dans la barre d'adresse du navigateur (qui pointait vers l'adresse IP locale ou d'écoute `127.0.0.1` au lieu du nom de domaine officiel de l'entreprise).
  * L'absence de certificat SSL/TLS valide pour le domaine légitime.
* **Pourquoi le MFA protège :** Même si un attaquant parvient à intercepter ou capturer le mot de passe en clair via la fausse page, il ne dispose pas du second facteur d'authentification (jeton OTP temporaire ou clé physique FIDO2) généré en temps réel sur l'appareil de la victime.
* **Pourquoi le gestionnaire de mots de passe protège :** Les gestionnaires stockent les identifiants en les liant strictement à l'URL exacte du site officiel. Face à une page clonée hébergée sur une autre URL, le gestionnaire refuse de remplir automatiquement les champs, ce qui alerte immédiatement l'utilisateur.

---

## Recommandations pour ACME (3, dont une anti-phishing)

1. **Nettoyage des métadonnées (EXIF/PDF) :** Mettre en place un processus automatisé de suppression des métadonnées (via des outils comme `mat2` ou des scripts intégrés en CI/CD) avant toute publication de documents ou de photos sur le site web public.
2. **Sécurisation du serveur web (Désactivation de l'autoindex) :** Désactiver l'option de listage automatique des répertoires (`autoindex off` sur Nginx/Apache) pour empêcher l'exposition publique de fichiers de notes, de configurations ou d'archives oubliées dans les sous-dossiers.
3. **Protection contre le phishing (Anti-phishing & MFA) :** Déployer une authentification multifacteur (MFA) robuste et résistante au phishing (clés de sécurité physiques ou notifications push contextuelles) pour l'ensemble des accès aux portails sensibles (webmail, VPN), combinée à des campagnes de sensibilisation régulières des employés aux vérifications d'URL.

---

## Une action pour moi

* **Action personnelle :** Activer systématiquement la double authentification (MFA) par application (TOTP) sur tous mes comptes en ligne critiques (e-mails, espaces étudiants, plateformes de code), et réaliser un audit de nettoyage de mes anciens comptes et de ma visibilité numérique publique.
