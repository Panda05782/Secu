# TP1 - Fiche de Reconnaissance ACME

## Mission 1 : La vitrine

### 1. Personnes et Rôles
- **Dirigeant / Patron :** [Jean Lefevre - CEO]
- **Responsable financier / Facturation :** [Nadia Peeters Factures fournisseurs/comptable]
- **Autres membres de l'équipe :** [Sophie Maes - Responsable IT, Karim Haddad - Developpeur]

### 2. Adresses E-mail
- **Format identifié :** `premiere lettre du prenom, point, nom, @acme-be.example`
- **Adresses trouvées :**
  - `premiere lettre du prenom, point, nom, @acme-be.example`
  - `communication@acme-be.example`
  - `factures@acme-be.example.`
  - `s.maes@acme-be.example`
  - `k.haddad@acme-be.example`

### 3. Informations non destinées à être visibles (2 Flags)
- **Flag 1 :** [Valeur/Texte du flag] *(Source : <!-- TODO (KH) retirer avant prod : ancienne sauvegarde dans /interne-old/ . flag ACME{html_source_oublie} -->)*
- **Flag 2 :** [Valeur/Texte du flag] *(Source : ex. fichier caché, meta-data, etc.): un retoure pour robots.txt et not founde pour sitemap.xml et .env*

### 4. Analyse et Réflexion
- **Informations publiées volontairement :** Noms des employés, descriptions de l'entreprise, adresses de contact générales.
- **Fuites d'informations :** Flags masqués dans le code source, fichiers de configuration accessibles, répertoires non indexés mais lisibles.
- **Pourquoi la différence compte-t-elle ?** 
  - Ce qui est publié volontairement sert à l'image de marque mais aide l'attaquant à cartographier l'organisation et à préparer de l'ingénierie sociale (phishing ciblé / spear-phishing).
  - Les fuites traduisent une erreur de configuration ou un manque de rigidité dans la mise en production, ce qui peut directement offrir des vecteurs d'attaque ou des données sensibles.
