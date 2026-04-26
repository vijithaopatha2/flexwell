document.addEventListener('DOMContentLoaded', function() {
    console.log('Script loaded and DOM ready');
    
    initializeElements();
    // Try immediate initialization
    function initializeNotes() {
        // Debug: Document structure
        //const exerciseWrappers = document.querySelectorAll('.exercise-wrapper');
        //console.log('Exercise wrappers found:', exerciseWrappers.length);
        
        //const allButtons = document.querySelectorAll('button');
        /*console.log('All buttons on page:', allButtons.length);
        allButtons.forEach(btn => {
            console.log('Button found:', {
                text: btn.textContent.trim(),
                classes: btn.className,
                html: btn.outerHTML
            });
        });*/
    
        // Look for note buttons
        const noteButtons = document.querySelectorAll('.toggle-notes');
        /*console.log('Note buttons found:', noteButtons.length);
    
        if (noteButtons.length === 0) {
            console.warn('Debug info:');
            console.warn('- Total buttons:', allButtons.length);
            console.warn('- Exercise wrappers:', exerciseWrappers.length);
            console.warn('- Document body:', document.body.innerHTML.substring(0, 500) + '...');
            return;
        }*/
    
        // Add click handlers
        noteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const targetId = this.getAttribute('data-target');
                const notesSection = document.getElementById(targetId);
                
                if (notesSection) {
                    notesSection.classList.toggle('hidden');
                    this.classList.toggle('active');
                    //console.log('Toggled notes:', targetId);
                } else {
                    //console.error('Notes section not found:', targetId);
                }
            });
        });
    }
    initializeNotes();
    initializeSectionHeaders();
    
    // Also try after a short delay to ensure DOM is fully loaded
    setTimeout(initializeNotes, 1000);
    setTimeout(initializeSectionHeaders, 1000);
});

function initializeSectionHeaders() {
    const sectionHeaders = document.querySelectorAll('.section-header');
        
        sectionHeaders.forEach(header => {
            header.addEventListener('click', function() {
                this.classList.toggle('expanded');
            });
        });

        console.log('Section Headers found:', sectionHeaders.length);
}

function initializeElements() {
    const submitButtons = document.querySelectorAll('.submit-button');
    const checkboxes = document.querySelectorAll('.exercise-check');
    
    //console.log('Found submit buttons:', submitButtons.length);
    
    if (submitButtons.length === 0 ) {
        //console.log('Elements not found, retrying in 500ms...');
        setTimeout(initializeElements, 500);
        return;
    }

    // Initialize submit buttons
    submitButtons.forEach(button => {
        button.addEventListener('click', handleSubmit);
    });

    // Initialize checkboxes
    checkboxes.forEach(checkbox => {
        const exerciseOption = checkbox.closest('.exercise-item');
        
        // Set initial state
        if (checkbox.checked) {
            exerciseOption.classList.add('selected');
            const logButton = exerciseOption.querySelector('.submit-button');
            if (logButton) {
                logButton.disabled = true;
                logButton.textContent = 'Logged';
            }
        }

        checkbox.addEventListener('change', function() {
            if (this.checked) {
                exerciseOption.classList.add('selected');
            } else {
                exerciseOption.classList.remove('selected');
            }
        });
    });
}

function handleSubmit(event) {
    event.preventDefault();
    const button = this;
    const exerciseOption = button.closest('.exercise-item');
    const checkbox = exerciseOption.querySelector('.exercise-check');
    
    // Check if meal is selected
    if (!checkbox.checked) {
        alert('Please select the exercise before logging');
        return;
    }

    // Get the data attributes
    const clientId = button.dataset.client;
    const exerciseId = button.dataset.exercise;
    const planId = button.dataset.plan;

    button.disabled = true;
    checkbox.disabled = true;
    button.textContent = 'Logged';
    
    // Redirect to log page after confirmation
    window.location.href = `${ROOT}/Workout/WorkoutLog/${clientId}/${exerciseId}/${planId}`;
}