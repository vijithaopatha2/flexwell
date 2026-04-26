document.addEventListener('DOMContentLoaded', function() {

    let idCounter = {
        category: 0,
        section: 0,
        exercise: 0,
        note: 0
    };

    const categoriesContainer = document.getElementById('categoriesContainer');
    const notesContainer = document.getElementById('notesContainer');
    const addNoteBtn = document.getElementById('addNoteBtn');
    const addCategoryBtn = document.getElementById('addCategoryBtn');
    const workoutPlanForm = document.getElementById('workoutPlanForm');

    const categoryTemplate = document.getElementById('categoryTemplate').innerHTML;
    const sectionTemplate = document.getElementById('sectionTemplate').innerHTML;
    const exerciseTemplate = document.getElementById('exerciseTemplate').innerHTML;
    const noteTemplate = document.getElementById('noteTemplate').innerHTML;


    addCategoryBtn.addEventListener('click', function() {
        const categoryId = `new_${idCounter.category++}`;
        const categoryHtml = categoryTemplate.replace('{{categoryId}}', categoryId);
        categoriesContainer.insertAdjacentHTML('beforeend', categoryHtml);
        
        // Initialize event listeners for the new category
        initCategoryEvents(categoriesContainer.lastElementChild);
    });

    addNoteBtn.addEventListener('click', function() {
        const noteId = `new_${idCounter.note++}`;
        const noteHtml = noteTemplate.replace('{{noteId}}', noteId);
        notesContainer.insertAdjacentHTML('beforeend', noteHtml);
        
        // Initialize event listeners for the new note
        initNoteEvents(notesContainer.lastElementChild);
    });

    function initCategoryEvents(categoryEl) {
        // Edit category
        categoryEl.querySelector('.edit-category').addEventListener('click', function() {
            const categoryForm = categoryEl.querySelector('.category-form');
            categoryForm.classList.toggle('hidden');
        });
        
        // Delete category
        categoryEl.querySelector('.delete-category').addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this category and all its sections?')) {
                categoryEl.remove();
            }
        });
        
        // Add section
        categoryEl.querySelector('.add-section-btn').addEventListener('click', function() {
            const sectionsContainer = categoryEl.querySelector('.sections-container');
            const sectionId = `new_${idCounter.section++}`;
            const sectionHtml = sectionTemplate.replace('{{sectionId}}', sectionId);
            sectionsContainer.insertAdjacentHTML('beforeend', sectionHtml);
            
            // Initialize events for the new section
            initSectionEvents(sectionsContainer.lastElementChild);
        });
        
        // Update category name display when input changes
        const nameInput = categoryEl.querySelector('.category-name-input');
        nameInput.addEventListener('input', function() {
            categoryEl.querySelector('.category-name').textContent = this.value || 'New Category';
        });
    }

    // Initialize section events
    function initSectionEvents(sectionEl) {
        // Edit section
        sectionEl.querySelector('.edit-section').addEventListener('click', function() {
            const sectionForm = sectionEl.querySelector('.section-form');
            sectionForm.classList.toggle('hidden');
        });
        
        // Delete section
        sectionEl.querySelector('.delete-section').addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this section and all its exercises?')) {
                sectionEl.remove();
            }
        });
        
        // Add exercise
        sectionEl.querySelector('.add-exercise-btn').addEventListener('click', function() {
            const exercisesContainer = sectionEl.querySelector('.exercises-container');
            const exerciseId = `new_${idCounter.exercise++}`;
            const exerciseHtml = exerciseTemplate.replace('{{exerciseId}}', exerciseId);
            exercisesContainer.insertAdjacentHTML('beforeend', exerciseHtml);
            
            // Initialize events for the new exercise
            const newExerciseCard = exercisesContainer.lastElementChild;
            initExerciseEvents(newExerciseCard);
            initializeExerciseSearch(newExerciseCard);
        });
        
        // Update section name display when input changes
        const nameInput = sectionEl.querySelector('.section-name-input');
        nameInput.addEventListener('input', function() {
            sectionEl.querySelector('.section-name').textContent = this.value || 'New Section';
        });
    }

    // Initialize exercise events
    function initExerciseEvents(exerciseEl) {
        // Edit exercise
        exerciseEl.querySelector('.edit-exercise').addEventListener('click', function() {
            const exerciseForm = exerciseEl.querySelector('.exercise-form');
            exerciseForm.classList.toggle('hidden');
        });
        
        // Delete exercise
        exerciseEl.querySelector('.delete-exercise').addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this exercise?')) {
                exerciseEl.remove();
            }
        });
        
        // Update exercise name display when selection changes
        const selector = exerciseEl.querySelector('.exercise-selector');
        if (selector) {
            selector.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption && selectedOption.value) {
                    exerciseEl.querySelector('.exercise-name').textContent = 
                        selectedOption.getAttribute('data-name') || 'New Exercise';
                }
            });
        }
    }

    function initNoteEvents(noteEl) {
        // Delete note
        noteEl.querySelector('.delete-note').addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this note?')) {
                noteEl.remove();
            }
        });
    }

    function setupToggleArrows() {
        // Set up toggle arrows for all categories, sections, and exercises
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('toggle-arrow')) {
                e.target.classList.toggle('collapsed');
                
                const parentCard = e.target.closest('.card');
                const contentClass = e.target.classList.contains('category-toggle') ? '.category-content' :
                                   e.target.classList.contains('section-toggle') ? '.section-content' :
                                   '.exercise-content';
                
                const contentElement = parentCard.querySelector(contentClass);
                if (contentElement) {
                    contentElement.classList.toggle('collapsed-content');
                }
            }
        });
    }

    setupToggleArrows();

    const originalAddCategoryBtn = document.getElementById('addCategoryBtn');
    if (originalAddCategoryBtn) {
        const originalClickHandler = originalAddCategoryBtn.onclick;
        originalAddCategoryBtn.onclick = function(e) {
            if (originalClickHandler) {
                originalClickHandler.call(this, e);
            }
            // Wait a bit for the DOM to update
            setTimeout(setupToggleArrows, 10);
        }; 
    }

    document.addEventListener('click', function(e) {
        if (e.target && (e.target.classList.contains('add-section-btn') || 
                       e.target.classList.contains('add-exercise-btn'))) {
            // Wait a bit for the DOM to update
            setTimeout(setupToggleArrows, 10);
        }
    });

    workoutPlanForm.addEventListener('submit', function(e) {
        //e.preventDefault();
        
        // Example of collecting data from the form - in a real app, you'd send this to your backend
        const formData = collectFormData();
        console.log('Workout Plan Data:', formData);

        const dataInput = document.createElement('input');
        dataInput.type = 'hidden';
        dataInput.name = 'workoutData';
        dataInput.value = JSON.stringify(formData);
        this.appendChild(dataInput);

        this.submit();
        
        alert('Workout plan created successfully! (Check console for data)');
    });

    function collectFormData() {
        // Plan data
        const planData = {
            title: document.getElementById('planTitle').value,
            level: document.getElementById('planLevel').value,
            startDate: document.getElementById('startDate').value,
            endDate: document.getElementById('endDate').value,
            notes: document.getElementById('planNotes').value,
            routineExample: document.getElementById('routineExample').value
        };

        // Categories, sections, and exercises
        const categories = [];
        document.querySelectorAll('.category-card').forEach(categoryEl => {
            const category = {
                name: categoryEl.querySelector('.category-name-input').value,
                frequency: categoryEl.querySelector('.category-frequency').value,
                sections: []
            };

            categoryEl.querySelectorAll('.section-card').forEach(sectionEl => {
                const section = {
                    name: sectionEl.querySelector('.section-name-input').value,
                    description: sectionEl.querySelector('.section-description').value,
                    exercises: []
                };

                sectionEl.querySelectorAll('.exercise-card').forEach(exerciseEl => {
                    const exerciseSelector = exerciseEl.querySelector('.exercise-selector');
                    const selectedOption = exerciseSelector ? exerciseSelector.options[exerciseSelector.selectedIndex] : null;
                    
                    const exercise = {
                        exerciseId: selectedOption ? selectedOption.value : null,
                        name: selectedOption ? selectedOption.getAttribute('data-name') : '',
                        sets: exerciseEl.querySelector('.exercise-sets').value,
                        reps: exerciseEl.querySelector('.exercise-reps').value,
                        duration: exerciseEl.querySelector('.exercise-duration').value,
                        restTime: exerciseEl.querySelector('.exercise-rest').value,
                        notes: exerciseEl.querySelector('.exercise-notes').value
                    };
                    section.exercises.push(exercise);
                });

                category.sections.push(section);
            });

            categories.push(category);
        });

        // Notes
        const notes = [];
        document.querySelectorAll('.note-card').forEach(noteEl => {
            notes.push({
                content: noteEl.querySelector('.note-content').value
            });
        });

        return {
            plan: planData,
            categories: categories,
            notes: notes
        };
    }

    // Add initial category to start with
    addCategoryBtn.click();
});

function initializeExerciseSearch(exerciseCard) {
    const searchInput = exerciseCard.querySelector('.exercise-search');
    const select = exerciseCard.querySelector('.exercise-selector');
    const options = Array.from(select.options);

    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        
        options.forEach(option => {
            const name = option.getAttribute('data-name')?.toLowerCase() || '';
            const muscle = option.getAttribute('data-muscle')?.toLowerCase() || '';
            const equipment = option.getAttribute('data-equipment')?.toLowerCase() || '';
            const category = option.getAttribute('data-category')?.toLowerCase() || '';
            
            const matches = name.includes(searchTerm) || 
                          muscle.includes(searchTerm) || 
                          equipment.includes(searchTerm) ||
                          category.includes(searchTerm);
            
            option.style.display = matches ? '' : 'none';
        });
    });

    // Update exercise details when selection changes
    select.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const exerciseCard = this.closest('.exercise-card');
        
        if (selectedOption.value) {
            exerciseCard.querySelector('.exercise-name').textContent = selectedOption.getAttribute('data-name');
            // You can add more details here if needed
        }
    });
}


