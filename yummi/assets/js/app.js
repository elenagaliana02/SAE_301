document.addEventListener('DOMContentLoaded', () => {
  // Partager (Web Share API, sinon copie du lien)
  document.querySelectorAll('[data-partager]').forEach(b => b.addEventListener('click', async () => {
    const url = new URL(b.dataset.partager, location.href).href;
    try { navigator.share ? await navigator.share({ url }) : await navigator.clipboard.writeText(url); } catch (e) {}
  }));

  // Formulaire d'ajout en 6 étapes
  const photo = document.querySelector('#form-photo input[type=file]');
if (photo) photo.addEventListener('change', () => photo.form.submit());
  const f = document.getElementById('form-ajout'); if (!f) return;
  document.documentElement.classList.add('js');
  const etapes = [...f.querySelectorAll('.etape')], retour = f.querySelector('#retour'), suiv = f.querySelector('#suivant'), val = f.querySelector('#valider'), etat = f.querySelector('#etat-etape');
  let i = 0;
  const maj = () => {
    etapes.forEach((e, k) => e.classList.toggle('visible', k === i));
    retour.hidden = i === 0; suiv.hidden = i === etapes.length - 1; val.hidden = i !== etapes.length - 1;
    etat.textContent = `Étape ${i + 1} sur ${etapes.length}`;
    if (i === etapes.length - 1) apercu();
  };
  const apercu = () => {
    const v = n => [...f.querySelectorAll(`[name="${n}"]`)].map(x => x.value.trim());
    f.querySelector('#ap-titre').textContent = f.titre.value.trim().toUpperCase() || 'TITRE RECETTE';
    const q = v('qte[]'), g = v('ing[]');
    f.querySelector('#ap-ing').innerHTML = ''; g.forEach((x, k) => { if (x) { const li = document.createElement('li'); li.textContent = `${q[k]} ${x}`.trim(); f.querySelector('#ap-ing').append(li); } });
    f.querySelector('#ap-etapes').innerHTML = ''; v('etape[]').filter(Boolean).forEach(x => { const li = document.createElement('li'); li.textContent = x; f.querySelector('#ap-etapes').append(li); });
    f.querySelector('#ap-mots').innerHTML = ''; f.querySelectorAll('[name="mots[]"]:checked').forEach((c, k) => { const li = document.createElement('li'); li.className = 'tag tag-' + (k % 2 ? 'rose' : 'bleu'); li.textContent = c.parentElement.textContent.trim(); f.querySelector('#ap-mots').append(li); });
  };
  suiv.addEventListener('click', () => { if (i === 0 && !f.titre.value.trim()) { f.titre.focus(); return; } i++; maj(); window.scrollTo(0, 0); });
  retour.addEventListener('click', () => { i--; maj(); window.scrollTo(0, 0); });
  f.querySelector('#plus-ing').addEventListener('click', () => {
    const g = f.querySelector('#liste-ing'), n = g.querySelectorAll('input[name="ing[]"]').length + 1;
    g.insertAdjacentHTML('beforeend', `<input name="qte[]" aria-label="Quantité ${n}"><input name="ing[]" aria-label="Ingrédient ${n}">`);
  });
  f.querySelector('#rech-mot').addEventListener('input', e => f.querySelectorAll('[data-mot]').forEach(l => l.hidden = !l.dataset.mot.includes(e.target.value.toLowerCase())));
  maj();
});
