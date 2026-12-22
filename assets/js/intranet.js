let playersDiv = document.getElementById('playersDiv');

document.addEventListener('DOMContentLoaded', async function() {
    try {
        const response = await fetch('../api/leaderboard.php');
        const data = await response.json();

        if (!response.ok) {
            playersDiv.textContent = 'Errore nel recupero della classifica: ' + data.message;
        } else {
            let leaderboardHTML = '<h2 id="leaderboardH2">Classifica Giocatori:</h2><ul>';
            let i = 1;
            data.forEach(player => {
                if (i === 1) {
                    leaderboardHTML += `<li class="leaderboard-item first-place"><span>${i}.</span> <span><i class="fas fa-crown"></i> ${player.nickname}</span> <span>Punteggio: ${player.punteggio}</span></li>`;
                } else if (i === 2) {
                    leaderboardHTML += `<li class="leaderboard-item second-place"><span>${i}.</span> <span><i class="fas fa-medal"></i> ${player.nickname}</span> <span>Punteggio: ${player.punteggio}</span></li>`;
                } else if (i === 3) {
                    leaderboardHTML += `<li class="leaderboard-item third-place"><span>${i}.</span> <span><i class="fas fa-medal"></i> ${player.nickname}</span> <span>Punteggio: ${player.punteggio}</span></li>`;
                } else {
                    leaderboardHTML += `<li class="leaderboard-item"><span>${i}.</span> <span>${player.nickname}</span> <span>Punteggio: ${player.punteggio}</span></li>`;
                }
                i++;
            });
            leaderboardHTML += '</ul>';
            playersDiv.innerHTML = leaderboardHTML;
        }
    } catch (error) {
        console.log('Errore:' + error);
        playersDiv.textContent = 'Errore nel recupero della classifica.';
    }
});