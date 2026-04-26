// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded');
    
    // Debug DOM structure
    
    function initializeElements() {
        const submitButtons = document.querySelectorAll('.submit-button');
        const arrows = document.querySelectorAll('.arrow-below');
        const checkboxes = document.querySelectorAll('.meal-check');
        
        //console.log('Found submit buttons:', submitButtons.length);
        console.log('Found arrows:', arrows.length); 
        
        if (submitButtons.length === 0 || arrows.length === 0) {
            //console.log('Elements not found, retrying in 500ms...');
            setTimeout(initializeElements, 500);
            return;
        }

        // Initialize submit buttons
        submitButtons.forEach(button => {
            button.addEventListener('click', handleSubmit);
        });

        // Initialize arrows
        arrows.forEach((arrow, index) => {
            //console.log(`Initializing arrow ${index}`);
            arrow.addEventListener('click', handleArrowClick);
        });

        // Initialize checkboxes
        checkboxes.forEach(checkbox => {
            const mealOption = checkbox.closest('.meal-option');
            
            // Set initial state
            if (checkbox.checked) {
                mealOption.classList.add('selected');
                // Disable the log button for already logged meals
                const logButton = mealOption.querySelector('.submit-button');
                if (logButton) {
                    logButton.disabled = true;
                    logButton.textContent = 'Logged';
                }
            }
    
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    mealOption.classList.add('selected');
                } else {
                    mealOption.classList.remove('selected');
                }
            });
        });
    }

    function handleSubmit(event) {
        event.preventDefault();
        const button = this; 
        const mealOption = button.closest('.meal-option');
        const checkbox = mealOption.querySelector('.meal-check');
        
        if (!checkbox.checked) {
            alert('Please select the meal before logging');
            return;
        }
    
        // Get the data attributes
        const clientId = button.dataset.client;
        const mealId = button.dataset.meal;
        const planId = button.dataset.plan;
        const type = button.dataset.type;

        button.disabled = true;
        checkbox.disabled = true;
        button.textContent = 'Logged';
        
        // Redirect to log page after confirmation
        window.location.href = `${ROOT}/Diet/DietLog/${clientId}/${mealId}/${planId}/${type}`;
    }



    function handleArrowClick(event) {
        const header = this.closest('.meal-time-header');
        const mealSelection = header.nextElementSibling;
        const arrow = this;
        
        if (!mealSelection || !mealSelection.classList.contains('meal-selection')) {
            console.error('Associated meal selection not found');
            return;
        }
    
        // Toggle the hidden class on the meal selection
        mealSelection.classList.toggle('hidden');
        
        // Toggle the arrow rotation
        arrow.classList.toggle('rotated');
        
        // Update the accessibility attributes
        const isExpanded = !mealSelection.classList.contains('hidden');
        header.setAttribute('aria-expanded', isExpanded);
        mealSelection.setAttribute('aria-hidden', !isExpanded);
    }

    // Start initialization
    initializeElements();
});