let loginButton = document.getElementById('loginButton');
let loginForm = document.getElementById('login-form');
let emailInput = document.getElementById('emailInput');
let passwordInput = document.getElementById('passwordInput');
let feedbackMessage = document.getElementById('feedbackMessage');

loginForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    let email = emailInput.value;
    let password = passwordInput.value;

    try { 
        const response = await fetch('../api/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ email: email, password: password })
        });

        const data = await response.json();

        if (!response.ok) {
            feedbackMessage.classList.add('error');
            feedbackMessage.textContent = data.message + '. Login fallito';
        } else {
            feedbackMessage.classList.add('success');
            feedbackMessage.textContent = 'Login completato con successo! Verrai reindirizzato alla pagina principale.';
            setTimeout(() => { window.location.href = 'intranet.php'; }, 2000);
        }
    }
    catch (error) { 
        console.log('Errore:' + error);
    }
});