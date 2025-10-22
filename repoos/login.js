document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const login = document.getElementById('login').value;
    const password = document.getElementById('password').value;
    const statusDiv = document.getElementById('status');

    fetch('http://bvynhjb-m2.wsr.ru/api-cafe/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ login: login, password: password })
    })
    .then(response => response.json())
    .then(data => {
        if (data.data && data.data.user_token && data.data.role_id) {
            const token = data.data.user_token;
            const roleId = data.data.role_id;
            localStorage.setItem('user_token', token);
            localStorage.setItem('role_id', roleId);
            if (roleId ===1) {
                window.location.href='Admin_Page.html';
            } else if (roleId===2) {
                window.location.href='Waiter_Page.html';
            } else if (roleId===3) {
                window.location.href='Cook_Page.html';
            } else {
                statusDiv.innerText='Неизвестная роль пользователя.';
            }
        } else {
            statusDiv.innerText='Ошибка входа или неверные данные.';
        }
    })
    .catch(error => {
        console.error('Ошибка:', error);
        statusDiv.innerText='Ошибка при соединении с сервером.';
    });
});