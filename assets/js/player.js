let profileInfo = document.getElementById('profileInfo');

document.addEventListener('DOMContentLoaded', async function() {
    try {
        const response = await fetch('../api/profile.php');
        const data = await response.json();

        if (!response.ok) {
            messageDiv = document.createElement('p');
            messageDiv.textContent = 'Errore nel recupero delle informazioni del profilo: ' + data.message;
            profileInfo.appendChild(messageDiv);
        } else {
            if (data.best_score === null) {
                data.best_score = 'Nessun punteggio registrato';
            }
            let profileHTML = `<h2 id="profileH2">Profilo Giocatore:</h2>
                               <p><i class="fas fa-user"></i><span class="profileP">Nickname:</span> ${data.nickname}</p>
                               <p><i class="fas fa-user"></i><span class="profileP">Nome:</span> ${data.nome}</p>
                               <p><i class="fas fa-user"></i><span class="profileP">Cognome:</span> ${data.cognome}</p>
                               <p><i class="fas fa-envelope"></i><span class="profileP">Email:</span> ${data.email}</p>
                               <p><i class="fas fa-trophy"></i><span class="profileP">Miglior punteggio:</span> ${data.best_score}</p>`;
            profileInfo.innerHTML = profileHTML;
        }
        } catch (error) {
            console.error('Errore durante il recupero delle informazioni del profilo:', error);
        }
});