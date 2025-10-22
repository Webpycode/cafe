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
