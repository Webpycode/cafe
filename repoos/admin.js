document.addEventListener('DOMContentLoaded', () => {
  console.log('DOM полностью загружен');
  const navButtons = document.querySelectorAll('.nav-buttons button');
  const sections = document.querySelectorAll('.section');

  navButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('data-section');
      sections.forEach(sec => {
        if (sec.id === target) {
          sec.style.display = 'block';
        } else {
          sec.style.display = 'none';
        }
      });
    });
  });

  const userNameSpan = document.getElementById('userName');
  if (userNameSpan) {
    userNameSpan.innerText = 'Admin';
  }
  const logoutBtn = document.getElementById('logoutBtn');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', () => {
      fetch("http://bvynhjb-m2.wsr.ru/api-cafe/logout", {
        method:'GET',
        headers:{'Authorization':'Bearer '+localStorage.getItem('user_token')},
        redirect:'follow'
      }).then(res => res.text())
        .then(result => {
          console.log('Logout:', result);
          localStorage.removeItem('user_token');
          localStorage.removeItem('role_id');
          window.location.href='index.html';
        })
        .catch(error => {
          console.log('Ошибка при выходе:', error);
          localStorage.removeItem('user_token');
          localStorage.removeItem('role_id');
          window.location.href='index.html';
        });
    });
  } else {
    console.warn('Элемент #logoutBtn не найден');
  }
  const addEmployeeForm = document.getElementById('addEmployeeForm');
  if (addEmployeeForm) {
    addEmployeeForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const name = document.getElementById('employeeName').value;
      const position = document.getElementById('employeePosition').value;
      alert(`Добавлен сотрудник ${name} на должность ${position}`);
    });
  }
  document.querySelectorAll('.dropdown-content button').forEach(btn => {
    btn.addEventListener('click', () => {
      showSection(btn.textContent);
    });
  });

  function showSection() {
    const sectionText = arguments[0] || 'Раздел выбран';
    showBottomMessage(sectionText);
  }

  function showBottomMessage(text) {
    const bottomMsgEl = document.getElementById('bottomMessage');
    if (bottomMsgEl) {
      bottomMsgEl.innerText = text || '';
    }
  }
});
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('backButton').addEventListener('click', () => {
        window.location.href = 'Admin_Page.html';
    });
    document.getElementById('addEmployeeForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const token = localStorage.getItem('user_token');

        if (!token) {
            alert('Пожалуйста, войдите в систему для выполнения этой операции.');
            window.location.href = 'login.html';
            return;
        }

        const name = document.getElementById('name').value.trim();
        const login = document.getElementById('login').value.trim();
        const password = document.getElementById('password').value.trim();
        const role_id = document.getElementById('role_id').value.trim();

        const myHeaders = new Headers();
        myHeaders.append("Authorization", "Bearer " + token);

        const formdata = new FormData();
        formdata.append("name", name);
        formdata.append("login", login);
        formdata.append("password", password);
        formdata.append("role_id", role_id);

        const requestOptions = {
            method: 'POST',
            headers: myHeaders,
            body: formdata,
            redirect: 'follow'
        };

        fetch("http://bvynhjb-m2.wsr.ru/api-cafe/user", requestOptions)
            .then(response => {
                if (response.ok) {
                    return response.json().then(data => ({status: response.status, data}));
                } else {
                    return response.text().then(text => ({status: response.status, text}));
                }
            })
            .then(result => {
                let message = '';
                if (result.status >= 200 && result.status < 300) {
                    message = `Сотрудник успешно создан!`;
                } else {
                    switch (result.status) {
                        case 400: message = 'Ошибка в запросе (400): Проверьте данные.'; break;
                        case 401: message = 'Не авторизован (401): Проверьте токен.'; break;
                        case 403: message = 'Доступ запрещен (403): Нет прав.'; break;
                        case 404: message = 'Не найдено (404): Проверьте URL или ресурс.'; break;
                        case 422: message = 'Ошибка валидации (422): Логин или имя уже заняты.'; break;
                        case 500: message = 'Ошибка сервера (500). Попробуйте позже.'; break;
                        default: message = `Статус ${result.status}: ${result.text || ''}`;
                    }
                }

                showResultModal(message, result.status >= 200 && result.status < 300);
            })
            .catch(error => {
                showResultModal('Произошла ошибка сети:\n' + error, false);
            });
    });
    function showResultModal(message, isSuccess) {
        const modal = document.getElementById('resultModal');
        const resultMessage = document.getElementById('resultMessage');
        const closeModal = document.getElementById('closeModal');

        resultMessage.textContent = message;

        if (isSuccess) {
            modal.classList.add('success');
        } else {
            modal.classList.remove('success');
        }

        modal.style.display = 'block';

        closeModal.onclick = () => {
            modal.style.display = 'none';
        };

        window.onclick = (event) => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        };
    }
});