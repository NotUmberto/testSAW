let startButton= document.createElement('button');
startButton.id = 'startButton';
startButton.textContent = 'Iniziamo lo spettacolo?';
startButton.style.display = 'none';

document.body.appendChild(startButton);

let gameDiv = document.getElementById('gameDiv');

startButton.addEventListener('click', function() {
    startButton.style.display = 'none';
    gameDiv.style.display = 'block';
    nextQuestion();
});

let data = [];
let totalquestion = 5;
let currentquestion = 1;
//let score = 0;
let question = document.getElementById('questionH2');

let lastResult = null;

let resultP = document.getElementById('resultP');
let endP = document.getElementById('endP');
endP.style.display = 'none';

let option1 = document.getElementById('option1');
option1.dataset.option = '1';
let option2 = document.getElementById('option2');
option2.dataset.option = '2';
let option3 = document.getElementById('option3');
option3.dataset.option = '3';
let option4 = document.getElementById('option4');
option4.dataset.option = '4';

let buttons = [option1, option2, option3, option4];

document.addEventListener('DOMContentLoaded', async function() {
    try {
        const response = await fetch('../api/getquestion.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                'questionType': '1'
            })
        });
        data = await response.json();

        if (!response.ok) {
            question.textContent = 'Errore nel recupero delle domande: ' + data.error;
        }

        startButton.style.display = 'block';

    } catch (error) {
        console.log('Errore:' + error);
        question.textContent = 'Errore nel recupero delle domande.';
    }
});

async function checkAnswer(selectedOption) {
    let questionId = data[currentquestion - 1].id_quiz;

    try { 
        const response = await fetch('../api/checkanswer.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                questionId: questionId,
                selectedOption: selectedOption
            })
        });
        lastResult = await response.json();
        if (!response.ok) {
            console.log('Errore nella verifica della risposta: ' + lastResult.message);
        }
        return lastResult.isCorrect;
    } catch (error) {
        console.log('Errore:' + error);
    }
}

function nextQuestion(event) {

    resultP.style.display = 'none';

    for (let btn of buttons) {
        btn.disabled = false;
    }

    if (currentquestion > totalquestion) {
        //gioco finito
        endP = document.getElementById('endP');
        endP.style.display = 'block';
        endP.textContent = `Hai risposto correttamente a ${lastResult.score} domande su ${totalquestion}!`;

        gameDiv.style.marginTop = '50px';

        for (let btn of buttons) {
            btn.style.display = 'none';
        }

        question.style.display = 'none';
        resultP.style.display = 'none';

        fetch('../api/savegame.php', {
            method: 'POST'})
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Punteggio salvato con successo.');
            } else {
                console.log('Errore nel salvataggio del punteggio: ' + data.message);
            }
        });

        let homeButton = document.createElement('button');
        homeButton.id = 'homeButton';
        homeButton.textContent = '➜ Torna alla Home';
        homeButton.addEventListener('click', function() {
            window.location.href = '../pages/intranet.php';
        });
        document.getElementById('endDiv').appendChild(homeButton);

        //creiamo un div con i link delle canzoni chieste
        let songsDiv = document.createElement('div');
        songsDiv.id = 'songsDiv';
        songsDiv.innerHTML = '<h3 id="songsH3"> <i id="songsIcon" class="fas fa-headphones"> </i> Ascolta le canzoni che ti sono state chieste:</h3>';
        let songList = document.createElement('ul');
        songList.id = 'songList';
        data.forEach(item => {
            let listItem = document.createElement('li');
            let link = document.createElement('a');
            link.classList.add('songListItem');
            link.href = item.link;
            link.textContent = item.titolo;
            link.target = '_blank';
            listItem.appendChild(link);
            songList.appendChild(listItem);
        });
        songsDiv.appendChild(songList);
        //lo aggiungiamo al body
        document.body.appendChild(songsDiv);

        return;
    }

    let currentData = data[currentquestion - 1];

    question.textContent = currentData.domanda;

    let answers = [currentData.risposta1, currentData.risposta2, currentData.risposta3, currentData.risposta4];

    buttons.forEach((button, index) => {
        button.textContent = answers[index];
        
        button.onclick = async function() {

            for (let btn of buttons) {
                btn.disabled = true;
            }

            if (await checkAnswer(button.dataset.option)) {
                // Risposta corretta
                resultP = document.getElementById('resultP');
                resultP.classList.remove('incorrectAnswer');
                resultP.style.display = 'block';
                resultP.textContent = 'Risposta corretta!';
                //aggiungilo alla classe corretta
                resultP.classList.add('correctAnswer');
            } else { 
                // Risposta sbagliata
                resultP = document.getElementById('resultP');
                resultP.classList.remove('correctAnswer');
                resultP.style.display = 'block';
                resultP.textContent = 'Risposta sbagliata!';
                //aggiungilo alla classe sbagliata
                resultP.classList.add('incorrectAnswer');
            }

            setTimeout(() => {
                currentquestion++;
                nextQuestion();
            }, 100);
        };

    })

}