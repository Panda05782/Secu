# TP1 - Fiche de Reconnaissance ACME

## Mission 1 : La vitrine

### 1. Personnes et Rôles
- **Dirigeant / Patron :** [Nom, Prénom, Rôle]
- **Responsable financier / Facturation :** [Nom, Prénom, Rôle]
- **Autres membres de l'équipe :** [Nom, Prénom, Rôle]

### 2. Adresses E-mail
- **Format identifié :** (ex: `prenom.nom@acme.com`, `p.nom@acme.com`, etc.)
- **Adresses trouvées :**
  - `...`

### 3. Informations non destinées à être visibles (2 Flags)
- **Flag 1 :** [Valeur/Texte du flag] *(Source : ex. commentaire HTML, robots.txt, etc.)*
- **Flag 2 :** [Valeur/Texte du flag] *(Source : ex. fichier caché, meta-data, etc.)*

### 4. Analyse et Réflexion
- **Informations publiées volontairement :** Noms des employés, descriptions de l'entreprise, adresses de contact générales.
- **Fuites d'informations :** Flags masqués dans le code source, fichiers de configuration accessibles, répertoires non indexés mais lisibles.
- **Pourquoi la différence compte-t-elle ?** 
  - Ce qui est publié volontairement sert à l'image de marque mais aide l'attaquant à cartographier l'organisation et à préparer de l'ingénierie sociale (phishing ciblé / spear-phishing).
  - Les fuites traduisent une erreur de configuration ou un manque de rigidité dans la mise en production, ce qui peut directement offrir des vecteurs d'attaque ou des données sensibles.
