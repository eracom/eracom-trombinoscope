# Prompts utilisés pour créer cette extension

## 1. Prompt initial

Dans wordpress, est-il possible de créer une extension qui gère le contenu d'une page particulière?

J'aimerais que dans cette page soit affiché un tableau généré à partir d'un Custom Post Type.

Je n'ai pas envie de modifier le thème ou créer un thème enfant, j'aimerais faire ça plutôt via une extension.

## Réponse IA

Oui, c'est tout à fait possible et c'est même la bonne pratique : pas besoin de toucher au thème pour ça. Une extension (plugin) peut parfaitement enregistrer un Custom Post Type (CPT) et injecter du contenu dans une page précise. Il existe plusieurs façons de le faire, selon le niveau d'automatisation que tu veux :

Les 3 approches possibles

1. Shortcode — tu écris [tableau_cpt] dans le contenu de la page via l'éditeur. Simple, flexible (tu places le tableau où tu veux dans la page), mais nécessite une action manuelle une fois.

2. Injection automatique via the_content — le plugin détecte que c'est la page ciblée (par ID ou slug) et ajoute le tableau automatiquement, sans rien à faire dans l'éditeur. Idéal si tu veux que ce soit "set and forget".

3. Template personnalisé via template_include — le plugin remplace entièrement le rendu de la page par son propre template PHP. Utile si tu veux un contrôle total sur le HTML autour du tableau (pas seulement dans le flux du contenu), mais c'est plus lourd.

## 2. Clarification

Je vais prendre l'option 2. Par contre le CPT va être géré avec ACF déjà utilisé, pas besoin de le déclarer dans le plugin.  
Le key de ce CPT: trombinoscope  
La page affectée par le plugin sera détectée via son "slug": trombinoscope  
Première étape pour la page: Lister tous les CPT de type trombinoscope, et afficher les champs suivants:

- prenom
- nom_de_famille
- photo (champ ACF image)
- fonction

## Suite: affinement du code

Dialogue dans le logiciel [OpenCode](https://opencode.ai/) 

Je lui fournis le code proposé par Claude.

Hi, I need help with a little programming: I am creating a wordpress extension for a custom fuctionality. there is already a functioning file: eracom-trombinoscope.php

Can you have a look and tell me what it does?

---

I would like to add one more information: the custom taxonomy named "filiere". I want that the taxonomy terms are displayed as well for each item.

---

Cool. Now i want to change the markup that is produced. Instead of a table layout, I want each item to have this markup: In this example:  
- PA and GR : are terms of the "filiere" taxonomy.  
- the image comes from ACF field "photo".  
- .firstName takes the content of the ACF field "prenom".
- .lastName : ACF field "nom_de_famille".
- .description : ACF field "fonction"

```html
<div id="buclin_christine" class="PA GR"> <img src="images/buclin_christine.jpg">				<p class="tags"><span class="PA">PA</span><span class="GR">GR</span></p>															<p class="name">	<span class="firstName">Christine</span>		<span class="lastName">Buclin</span></p>	<p class="description">Médiatrice</p>	</div>
```

---

Another change: I want that page to load some custom CSS. The files are already located in the same folder. Something like this should be added to the header (for that page only), but with correct file path leading to the folder of this plugin.

```html
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="style-screen-only.css">
<link rel="stylesheet" href="style-print-only.css">
```

for the images: don't use the 300x300 thumbnail, use the "large" version.

If no image is present, replace it with the placeholder.webp which is present in the plugin root folder. it's size is width:480px, height:640 px

Now, I want to add a section at the top of the list, that will allow to dynamically filter the items. (providing Markup)

---

Make a change in style.css : there are several classes like .tags .CG or #Interface .tags span.ADMIN with uppercase.
Replace all-uppercase classnames such as .CG with all-lowercase.

