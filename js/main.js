const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];

// Menu sur téléphone
const bouton = $('.menu-bouton');
const menu = $('#menu');
function ouvrirMenu(ouvert) {
  menu.classList.toggle('ouvert', ouvert);
  bouton.setAttribute('aria-expanded', ouvert);
}
bouton.addEventListener('click', () => ouvrirMenu(!menu.classList.contains('ouvert')));
menu.addEventListener('click', e => { if (e.target.closest('a')) ouvrirMenu(false); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') ouvrirMenu(false); });

// Dates : par défaut demain, pour 3 jours
const form = $('#recherche');
const { depart, retour, lieu } = form.elements;
const message = $('.recherche__message');
const iso = d => new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
const plus = (d, n) => { const r = new Date(d); r.setDate(r.getDate() + n); return r; };
const aujourdhui = new Date();
depart.min = iso(aujourdhui);
retour.min = iso(plus(aujourdhui, 1));
depart.value = iso(plus(aujourdhui, 1));
retour.value = iso(plus(aujourdhui, 4));
depart.addEventListener('change', () => {
  if (!depart.value) return;
  const suivant = iso(plus(new Date(depart.value + 'T12:00'), 1));
  retour.min = suivant;
  if (retour.value < suivant) retour.value = suivant;
});

// Totaux selon les dates
function nombreDeJours() {
  return Math.round((new Date(retour.value) - new Date(depart.value)) / 86400000);
}
function afficherTotaux() {
  const jours = nombreDeJours();
  let erreur = '';
  if (!depart.value || !retour.value) erreur = 'Indiquez la date de départ et la date de retour.';
  else if (depart.value < depart.min) erreur = 'La date de départ est passée.';
  else if (jours < 1) erreur = 'Le retour doit être après le départ.';
  message.classList.toggle('erreur', !!erreur);
  $$('.total').forEach(t => { t.hidden = !!erreur; });
  if (erreur) { message.textContent = erreur; return false; }
  const duree = jours + (jours > 1 ? ' jours' : ' jour');
  $$('.voiture').forEach(v => {
    $('.total', v).textContent = (v.dataset.prix * jours).toLocaleString('fr-FR') + ' DH pour ' + duree;
  });
  message.textContent = 'Prix affichés pour ' + duree + ', retrait : ' + lieu.selectedOptions[0].text + '.';
  return true;
}
form.addEventListener('submit', e => {
  e.preventDefault();
  if (afficherTotaux()) $('#vehicules').scrollIntoView();
});

// Filtres par catégorie
$$('[data-filtre]').forEach(b => b.addEventListener('click', () => {
  $$('[data-filtre]').forEach(x => x.setAttribute('aria-pressed', x === b));
  $$('.voiture').forEach(v => {
    v.hidden = b.dataset.filtre !== 'tous' && v.dataset.categorie !== b.dataset.filtre;
  });
}));

// Demande de réservation (enregistrée par reservation.php)
const fenetre = $('#reservation');
const demande = $('#demande');
const confirmation = $('.confirmation', fenetre);
const jourMois = v => new Date(v + 'T12:00').toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' });
$$('.choisir').forEach(b => b.addEventListener('click', () => {
  if (!afficherTotaux()) { form.scrollIntoView({ block: 'center' }); return; }
  const v = b.closest('.voiture');
  $('#reservation-titre').textContent = v.dataset.nom;
  $('#res-image').src = $('img', v).getAttribute('src');
  $('#res-lieu').textContent = lieu.selectedOptions[0].text;
  $('#res-dates').textContent = 'Du ' + jourMois(depart.value) + ' au ' + jourMois(retour.value);
  $('#res-total').textContent = $('.total', v).textContent;
  demande.reset();
  demande.elements.vehicule_id.value = v.dataset.id;
  demande.hidden = false;
  confirmation.hidden = true;
  fenetre.showModal();
}));
$('.fermer', fenetre).addEventListener('click', () => fenetre.close());
fenetre.addEventListener('click', e => { if (e.target === fenetre) fenetre.close(); });
demande.addEventListener('submit', async e => {
  e.preventDefault();
  const envoyer = $('button', demande);
  const donnees = new FormData(demande);
  for (const champ of [depart, retour, lieu]) donnees.set(champ.name, champ.value);
  envoyer.disabled = true;
  let ok = false;
  let texte = 'Connexion impossible. Vérifiez votre réseau puis réessayez.';
  try {
    const reponse = await fetch('reservation.php', { method: 'POST', body: donnees });
    texte = (await reponse.json()).message;
    ok = reponse.ok;
  } catch {}
  envoyer.disabled = false;
  demande.hidden = ok;
  confirmation.hidden = false;
  confirmation.classList.toggle('erreur', !ok);
  confirmation.textContent = texte;
});

// Destinations
$$('.route__ligne button').forEach(b => b.addEventListener('click', () => {
  $$('.route__ligne button').forEach(x => x.setAttribute('aria-pressed', x === b));
  $('#route-km').textContent = b.dataset.km;
  $('#route-duree').textContent = b.dataset.duree;
  $('#route-conseil').textContent = b.dataset.conseil;
}));
