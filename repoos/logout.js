

document.getElementById('logoutBtn').addEventListener('click', function() {
    const token = localStorage.getItem('user_token');

    if (!token) {
        window.location.href='index.html';
        return;
    }

    var myHeaders = new Headers();
    myHeaders.append("Authorization", "Bearer " + token);

    var requestOptions = {
        method: 'GET',
        headers: myHeaders,
        redirect: 'follow'
    };

    fetch("http://bvynhjb-m2.wsr.ru/api-cafe/logout", requestOptions)
      .then(response => response.text())
      .then(result => {
          console.log('Logout result:', result);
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