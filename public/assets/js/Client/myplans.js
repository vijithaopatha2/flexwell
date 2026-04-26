document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.Rectangle22');
    const workoutText = document.getElementById('workout-text');
    const dietText = document.getElementById('diet-text');
    const contentDisplay = document.getElementById('content-display');
    const workoutContent = document.getElementById('workout-content');
    const dietContent = document.getElementById('diet-content');

    

    const loadContent = (type) => {
        fetch(`${type}`)
            .then(response => response.text())
            .then(data => {
                contentDisplay.innerHTML = data;
            })
            .catch(error => {
                contentDisplay.innerHTML = "Error loading content.";
                console.error(error);
            });
    };

    toggle.addEventListener('click', () => {
        toggle.classList.toggle('active');

        if (toggle.classList.contains('active')) {
            loadContent('diet');
        } else {
            loadContent('workout');
        }
    });

    // Initial load
    loadContent('workout');
});