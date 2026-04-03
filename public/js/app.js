document.addEventListener('DOMContentLoaded', () => {
  //-----------------------
  // PETICIÓN REGISTER
  //-----------------------
  const formRegister = document.getElementById('formRegister');

  if (formRegister) {
    formRegister.addEventListener('submit', async (e) => {
      e.preventDefault();

      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;

      const res = await fetch('/api/register.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password }),
      });

      const data = await res.json();
      alert(data.message || data.error);
    });
  }

  //-----------------------
  // PETICIÓN LOGIN
  //-----------------------
  const formLogin = document.getElementById('formLogin');

  if (formLogin) {
    formLogin.addEventListener('submit', async (e) => {
      e.preventDefault();

      const email = document.getElementById('loginEmail').value;
      const password = document.getElementById('loginPassword').value;

      const res = await fetch('/api/login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password }),
      });

      const data = await res.json();

      if (data.token) {
        // Guardar token en localStorage
        localStorage.setItem('token', data.token);
        window.location.href = '/protected.php';
      } else {
        alert(data.error);
      }
    });
  }

  //-----------------------
  // DASHBOARD PROTECTED
  //-----------------------
  if (window.location.pathname.endsWith('protected.php')) {
    const token = localStorage.getItem('token');
    if (!token) {
      alert('No autorizado, inicia sesión');
      window.location.href = '/login.php';
      return;
    }

    const res = fetch('/api/protected.php', {
      headers: { Authorization: 'Bearer ' + token },
    })
      .then((r) => r.json())
      .then((data) => {
        if (data.error) {
          alert(data.error);
          window.location.href = '/login.php';
        } else {
          document.getElementById('welcome').textContent =
            `Bienvenido, ${data.user_email}`;
        }
      });

    // Logout
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
      logoutBtn.addEventListener('click', () => {
        localStorage.removeItem('token');
        window.location.href = '/login.php';
      });
    }
  }
  //=====
  // boton hamburgueas
  //=============
  document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('nav-menu');

    if (hamburger && navMenu) {
      hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
      });
    }
  });
});
