let nameInput = document.getElementById('nameInput');
let registerForm = document.getElementById('login-form');
let surnameInput = document.getElementById('surnameInput');
let emailInput = document.getElementById('emailInput');
let nicknameInput = document.getElementById('nicknameInput');
let passwordInput = document.getElementById('passwordInput');
let confirmPasswordInput = document.getElementById('confirmPasswordInput');
let registerButton = document.getElementById('registerButton');
let feedbackMessage = document.getElementById('feedbackMessage');

registerForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    let name = nameInput.value;
    let surname = surnameInput.value;
    let email = emailInput.value;
    let nickname = nicknameInput.value;
    let password = passwordInput.value;
    let confirmPassword = confirmPasswordInput.value;

    const jsonData = { 
        name: name,
        surname: surname,
        email: email,
        nickname: nickname,
        password: password,
        conf_password: confirmPassword
    };

    try {
        const response = await fetch('../api/register.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(jsonData)
        });

        const data = await response.json();

        if (!response.ok) {
            feedbackMessage.classList.add('error');
            feedbackMessage.textContent = data.message + '. Registrazione fallita';
        } else {
            feedbackMessage.classList.add('success');
            feedbackMessage.textContent = 'Registrazione completata con successo! Verrai reindirizzato alla pagina di login.';
            setTimeout(() => { window.location.href = 'login_form.php'; }, 2000);
        }
    }
    catch (error) { 
        console.log('Errore:' + error);
    }
});