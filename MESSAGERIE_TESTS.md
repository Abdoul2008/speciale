# 🧪 Tests de la Messagerie

## ✅ Liste de vérification

### Interface (Index)

- [ ] La page s'affiche correctement
- [ ] Les onglets "Messages Reçus" et "Messages Envoyés" fonctionnent
- [ ] La barre de recherche filtre les messages en temps réel
- [ ] Les avatars s'affichent avec les initiales
- [ ] Le compteur de messages non lus est correct
- [ ] Les badges rouges sont animés
- [ ] Le bouton "Toggle" ouvre/ferme les conversations
- [ ] Le clic sur la carte toggle la conversation
- [ ] Les messages sont groupés par expéditeur/destinataire
- [ ] La pagination fonctionne correctement
- [ ] Le bouton "Actualiser" recharge la page
- [ ] Le bouton "Nouveau message" redirige vers create

### Recherche

- [ ] La recherche fonctionne pour les expéditeurs
- [ ] La recherche fonctionne pour les destinataires
- [ ] La recherche fonctionne dans le contenu
- [ ] Le message "Aucun résultat" s'affiche si pas de résultat
- [ ] La recherche a un délai (debounce) de 300ms
- [ ] La recherche se réinitialise en changeant d'onglet

### Composer un Message

- [ ] Le formulaire s'affiche correctement
- [ ] Le selectpicker des destinataires fonctionne
- [ ] On peut sélectionner plusieurs destinataires
- [ ] Le compteur de destinataires s'affiche (count > 2)
- [ ] Le champ "Objet" est obligatoire
- [ ] Le champ "Message" est obligatoire
- [ ] Le compteur de caractères fonctionne (0/5000)
- [ ] Le warning s'affiche quand < 500 caractères restants
- [ ] Le danger s'affiche quand < 100 caractères restants
- [ ] L'upload de fichier affiche le nom du fichier
- [ ] L'upload de fichier affiche la taille
- [ ] L'upload refuse les fichiers > 10MB
- [ ] Le bouton "Envoyer" affiche un loader
- [ ] La validation côté client fonctionne
- [ ] La redirection vers index après envoi fonctionne

### Répondre à un Message

- [ ] Le bouton "Répondre" fonctionne
- [ ] Le destinataire est pré-sélectionné
- [ ] L'objet contient "Re: "
- [ ] Le message original est cité
- [ ] On peut modifier le message de réponse

### Afficher un Message

- [ ] Le message s'affiche correctement
- [ ] L'avatar de l'expéditeur s'affiche
- [ ] L'avatar du destinataire s'affiche
- [ ] Le statut "Lu" s'affiche si lu
- [ ] Le statut "Non lu" s'affiche si non lu
- [ ] La pièce jointe s'affiche si présente
- [ ] Le bouton "Télécharger" fonctionne
- [ ] La taille du fichier s'affiche
- [ ] Le message est marqué comme lu automatiquement
- [ ] Le bouton "Retour" fonctionne
- [ ] Le bouton "Répondre" fonctionne
- [ ] Le bouton "Supprimer" fonctionne

### Suppression

- [ ] La confirmation s'affiche
- [ ] Le message est supprimé côté serveur
- [ ] La pièce jointe est supprimée
- [ ] L'activité est enregistrée
- [ ] La redirection vers index fonctionne
- [ ] La notification de succès s'affiche

### Animations et Effets

- [ ] Les cards ont un effet hover
- [ ] Les badges pulsent toutes les 5 secondes
- [ ] L'icône chevron tourne lors du toggle
- [ ] Les messages apparaissent en fade-in
- [ ] Les notifications toast s'affichent correctement
- [ ] Les notifications toast se ferment après 3s

### Responsive

- [ ] L'affichage mobile est correct (< 768px)
- [ ] L'affichage tablet est correct (768-1024px)
- [ ] L'affichage desktop est correct (> 1024px)
- [ ] Les avatars s'adaptent à la taille
- [ ] Les onglets sont lisibles sur mobile

### Sécurité

- [ ] Le token CSRF est présent
- [ ] L'authentification est requise
- [ ] Les permissions sont vérifiées (vue, suppression)
- [ ] Les fichiers dangereux sont refusés
- [ ] La taille des fichiers est limitée
- [ ] Le XSS est prévenu (e() dans les vues)

### Performance

- [ ] La page charge en < 2 secondes
- [ ] La recherche ne lag pas
- [ ] Les animations sont fluides
- [ ] La pagination ne ralentit pas
- [ ] L'AJAX fonctionne sans recharger

### Raccourcis Clavier

- [ ] Ctrl+M ouvre "Nouveau message"
- [ ] Escape retourne à la liste

### Actualisation Automatique

- [ ] Le compteur se met à jour toutes les 30s
- [ ] L'appel AJAX ne génère pas d'erreur
- [ ] Le badge se met à jour dynamiquement

## 🐛 Bugs Connus

Aucun bug connu pour le moment.

## 📝 Notes de Test

### Test 1: Envoi de message simple
- Date: __/__/____
- Testeur: __________
- Résultat: [ ] ✅ Pass  [ ] ❌ Fail
- Commentaires: _______________

### Test 2: Envoi avec pièce jointe
- Date: __/__/____
- Testeur: __________
- Résultat: [ ] ✅ Pass  [ ] ❌ Fail
- Commentaires: _______________

### Test 3: Recherche
- Date: __/__/____
- Testeur: __________
- Résultat: [ ] ✅ Pass  [ ] ❌ Fail
- Commentaires: _______________

### Test 4: Suppression
- Date: __/__/____
- Testeur: __________
- Résultat: [ ] ✅ Pass  [ ] ❌ Fail
- Commentaires: _______________

### Test 5: Responsive mobile
- Date: __/__/____
- Testeur: __________
- Device: __________
- Résultat: [ ] ✅ Pass  [ ] ❌ Fail
- Commentaires: _______________

## 🎯 Tests Automatisés (À venir)

```php
// MessageTest.php
public function test_user_can_send_message()
{
    // ...
}

public function test_message_marked_as_read()
{
    // ...
}

public function test_user_can_delete_message()
{
    // ...
}

public function test_attachment_uploaded_successfully()
{
    // ...
}
```

---

**Statut Global: [ ] En cours  [ ] Terminé  [ ] Validé**
