document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.Rectangle22');
    const workoutText = document.getElementById('workout-text');
    const dietText = document.getElementById('diet-text');
    const contentDisplay = document.getElementById('content-display');

    const updateColors = (isDiet) => {
        if (isDiet) {
            workoutText.style.color = '#FF3D00';
            dietText.style.color = 'white';
        } else {
            workoutText.style.color = 'white';
            dietText.style.color = '#FF3D00';
        }
    };

    // Load content based on type
    const loadContent = (isDiet) => {
        fetch(`${ROOT}/ClientPlansController/${isDiet ? 'getDietPricing' : 'getWorkoutPricing'}`)
            .then(response => response.text())
            .then(html => {
                contentDisplay.innerHTML = html;
                updateColors(isDiet);
            })
            .catch(error => {
                contentDisplay.innerHTML = "Error loading content.";
                console.error(error);
            });
    };

    // Handle toggle click
    toggle.addEventListener('click', function() {
        toggle.classList.toggle('active');
        const isDiet = toggle.classList.contains('active');
        loadContent(isDiet);
    });

    // Initial load - workout plans by default
    loadContent(false);
});