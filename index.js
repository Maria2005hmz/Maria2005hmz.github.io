
    // === TOAST MESSAGE ===
    function showToast(msg, isError = false) {
      const toast = document.getElementById('toastMessage');
      toast.style.display = 'flex';
      toast.innerHTML = `${isError ? '❌' : '✅'} ${msg}`;
      toast.style.background = isError ? '#2a1a0f' : '#1a2a0f';
      toast.style.borderLeftColor = isError ? '#e06c2e' : '#5a9e3e';
      setTimeout(() => {
        toast.style.display = 'none';
      }, 3000);
    }

    // === FONCTIONS DE CONNEXION ===
    function getConnectedUser() {
      const user = localStorage.getItem('connectedUser');
      return user ? JSON.parse(user) : null;
    }

    function saveConnectedUser(firstName, lastName, email) {
      localStorage.setItem('connectedUser', JSON.stringify({
        firstName: firstName,
        lastName: lastName,
        email: email,
        isConnected: true
      }));
    }

    function logout() {
      localStorage.removeItem('connectedUser');
      updateNavbarUser();
      showToast('🔓 Vous êtes déconnecté');
    }

    function checkCredentials(email, password) {
      const users = JSON.parse(localStorage.getItem('registeredUsers') || '[]');
      const found = users.find(u => u.email === email && u.password === password);
      if (found) {
        saveConnectedUser(found.firstName, found.lastName, found.email);
        return true;
      }
      return false;
    }

    // Mettre à jour la navbar : afficher le nom à côté du panier
    function updateNavbarUser() {
      const user = getConnectedUser();
      const userInfoDiv = document.getElementById('userInfoDisplay');
      const userNameSpan = document.getElementById('userNameText');
      
      if (user && user.isConnected) {
        // Afficher le nom à côté du panier
        userInfoDiv.style.display = 'flex';
        userNameSpan.innerHTML = `${user.firstName}`;
      } else {
        // Cacher la zone utilisateur
        userInfoDiv.style.display = 'none';
      }
    }

    // Déconnexion depuis le header
    function initLogoutButton() {
      const logoutBtn = document.getElementById('logoutBtnHeader');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
          logout();
        });
      }
    }

    // Gestion du formulaire de connexion dans le footer
    function initLoginForm() {
      const form = document.getElementById('loginForm');
      if (!form) return;
      
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('loginEmailFooter').value.trim();
        const password = document.getElementById('loginPasswordFooter').value;
        
        if (!email || !password) {
          showToast('Veuillez remplir tous les champs', true);
          return;
        }
        
        if (checkCredentials(email, password)) {
          const user = getConnectedUser();
          showToast(`🎉 Bienvenue ${user.firstName} !`);
          updateNavbarUser();
          // Vider les champs
          document.getElementById('loginEmailFooter').value = '';
          document.getElementById('loginPasswordFooter').value = '';
        } else {
          showToast('Email ou mot de passe incorrect', true);
        }
      });
    }

    // Initialiser un compte démo si besoin
    function initDemoAccount() {
      if (!localStorage.getItem('registeredUsers')) {
        const demoUser = {
          firstName: "Amine",
          lastName: "Benali",
          email: "amine@test.com",
          password: "123456"
        };
        localStorage.setItem('registeredUsers', JSON.stringify([demoUser]));
        console.log("✅ Compte démo créé");
      }
    }

    // LANCEMENT
    document.addEventListener('DOMContentLoaded', () => {
      initDemoAccount();
      updateNavbarUser();
      initLoginForm();
      initLogoutButton();
      
      const user = getConnectedUser();
      if (user) {
        console.log(`✅ Connecté en tant que : ${user.firstName}`);
      }
    });
  