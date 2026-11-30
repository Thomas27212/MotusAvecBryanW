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
