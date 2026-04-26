document.addEventListener("DOMContentLoaded", () => {
    // Get elements
    const loginModal = document.getElementById("login-modal");
    const signupModal = document.getElementById("signup-modal");
    const closeLogin = document.getElementById("close-login");
    const closeSignup = document.getElementById("close-signup");
    const loginLinks = document.querySelectorAll(".auth-link.login");
    const signupLinks = document.querySelectorAll(".auth-link:not(.login)");
  
    // Open login modal
    loginLinks.forEach(link => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        loginModal.style.display = "flex";
      });
    });
  
    // Open signup modal
    signupLinks.forEach(link => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        signupModal.style.display = "flex";
      });
    });
  
    // Close login modal
    closeLogin.addEventListener("click", () => {
      loginModal.style.display = "none";
    });
  
    // Close signup modal
    closeSignup.addEventListener("click", () => {
      signupModal.style.display = "none";
    });
  
    // Close modals on outside click
    window.addEventListener("click", (e) => {
      if (e.target === loginModal) {
        loginModal.style.display = "none";
      }
      if (e.target === signupModal) {
        signupModal.style.display = "none";
      }
    });
  });
  