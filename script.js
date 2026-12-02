//pour mettre des sons a certains moments XD
const son = document.getElementById('testSound');

document.querySelectorAll('.button').forEach(btn => {
  btn.addEventListener('click', () => {
    son.currentTime = 0;
    son.play().catch(e => console.warn('Son bloqué :', e));
  });
});

//pour que ca passe d'une case a l'autre, obligé de faire du js

document.querySelectorAll('.grille input').forEach((input, i, inputs) => {
    input.addEventListener('input', () => {
        if (input.value && i < inputs.length - 1) {
            inputs[i + 1].focus();
        }
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !input.value && i > 0) {
            inputs[i - 1].value = '';
            inputs[i - 1].focus();
        }
    });
});
var height = 5;
var width = 5;

var row = 0;
var col = 0;

var gameover = false;
var word = '';

const casesGrille = [...document.querySelectorAll('.grille input.case')];
let indexCaseActive = 0;

if (casesGrille.length) {
    casesGrille[0].focus();

    document.addEventListener('focusin', (event) => {
        const index = casesGrille.indexOf(event.target);
        if (index !== -1) indexCaseActive = index;
    });

    document.querySelectorAll('.keyboard').forEach((touche) => {
        touche.addEventListener('click', () => {
            const cellule = casesGrille[indexCaseActive];
            cellule.value = touche.textContent.trim().toUpperCase();
            cellule.dispatchEvent(new Event('input', { bubbles: true }));
        });
    });

    document.querySelector('.delete')?.addEventListener('click', () => {
        if (casesGrille[indexCaseActive].value) {
            casesGrille[indexCaseActive].value = '';
            casesGrille[indexCaseActive].focus();
        } else if (indexCaseActive > 0) {
            indexCaseActive--;
            casesGrille[indexCaseActive].value = '';
            casesGrille[indexCaseActive].focus();
        }
    });

    document.querySelector('.enter')?.addEventListener('click', () => {
        casesGrille[0].form?.requestSubmit();
    });
}
