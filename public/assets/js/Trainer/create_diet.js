console.log('Initializing workout plan creation...');

document.addEventListener('DOMContentLoaded', function() {

    let idCounter = {
        category: 0,
        section: 0,
        dessert:0,
        exercise: 0,
        note: 0
    };

    const categoriesContainer = document.getElementById('categoriesContainer');
    const addCategoryBtn = document.getElementById('addCategoryBtn');
    const notesContainer = document.getElementById('notesContainer');
    const addNoteBtn = document.getElementById('addNoteBtn');

    const categoryTemplate = document.getElementById('categoryTemplate').innerHTML;
    const sectionTemplate = document.getElementById('sectionTemplate').innerHTML;
    const dessertTemplate = document.getElementById('dessertTemplate').innerHTML;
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

        initializeMealtimeSearch(categoryEl);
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
            const newSection = sectionsContainer.lastElementChild;
            initializeMealSearch(newSection);

            
            // Initialize events for the new section
            initSectionEvents(sectionsContainer.lastElementChild);
        });
        // Add dessert
        categoryEl.querySelector('.add-dessert-btn').addEventListener('click', function() {
            const dessertsContainer = categoryEl.querySelector('.desserts-container');
            const dessertId = `new_${idCounter.dessert++}`;
            const dessertHtml = dessertTemplate.replace('{{dessertId}}', dessertId);
            dessertsContainer.insertAdjacentHTML('beforeend', dessertHtml);
            const newDessert = dessertsContainer.lastElementChild;

            initializeDessertSearch(newDessert);

            // Initialize events for the new section
            initDessertEvents(dessertsContainer.lastElementChild);
        });
        
        // Update category name display when input changes
        const nameInput = categoryEl.querySelector('.mealtime-name-input');
        nameInput.addEventListener('input', function() {
            categoryEl.querySelector('.category-name').textContent = this.value || 'New Category';
        });
    }

    function initSectionEvents(sectionEl) {

        // Delete section
        sectionEl.querySelector('.delete-section').addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this section and all its exercises?')) {
                sectionEl.remove();
            }
        });
        
        // Update section name display when input changes
        const nameInput = sectionEl.querySelector('.section-name-input');
        nameInput.addEventListener('input', function() {
            sectionEl.querySelector('.section-name').textContent = this.value || 'New Section';
        });
    }

    function initDessertEvents(dessertEl) {
        // Delete section
        dessertEl.querySelector('.delete-dessert').addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this dessert?')) {
                dessertEl.remove();
            }
        });
        
        // Update section name display when input changes
        const nameInput = dessertEl.querySelector('.dessert-name-input');
        nameInput.addEventListener('input', function() {
            dessertEl.querySelector('.dessert-name').textContent = this.value || 'New Dessert';
        });
    }

    function initNoteEvents(noteEl) {
        // Delete note
        noteEl.querySelector('.delete-note').addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this note?')) {
                noteEl.remove();
            }
        });
    }

    function initializeMealSearch(sectionCard) {
        const searchInput = sectionCard.querySelector('.meal-search');
        const selectedInput = sectionCard.querySelector('.section-name-input');
        const hiddenInput = sectionCard.querySelector('.meal-id');
        const dropdown = sectionCard.querySelector('.meal-dropdown');
        const optionsList = sectionCard.querySelector('.meal-options');
    
        // Get meals data from PHP
        const meals = mealsData;
    
        function populateDropdown(meals) {
            optionsList.innerHTML = '';
            meals.forEach(meal => {
                const li = document.createElement('li');
                li.classList.add('meal-option');
                li.dataset.id = meal.id;
                li.textContent = meal.name;
                li.addEventListener('click', () => {
                    selectedInput.value = meal.name;
                    hiddenInput.value = meal.id;
                    searchInput.value = '';
                    dropdown.classList.remove('active');
                });
                optionsList.appendChild(li);
            });
        }
    
        // Initial population
        populateDropdown(meals);
    
        // Search functionality
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const filteredMeals = meals.filter(meal => 
                meal.name.toLowerCase().includes(searchTerm)
            );
            populateDropdown(filteredMeals);
            dropdown.classList.add('active');
        });
    
        // Show dropdown on search focus
        searchInput.addEventListener('focus', () => {
            dropdown.classList.add('active');
        });
    
        // Handle clicking outside
        document.addEventListener('click', (e) => {
            if (!sectionCard.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
    }

    function initializeMealtimeSearch(categoryEl) {
        const searchInput = categoryEl.querySelector('.mealtime-search');
        const selectedInput = categoryEl.querySelector('.mealtime-name-input');
        const hiddenInput = categoryEl.querySelector('.mealtime-id');
        const dropdown = categoryEl.querySelector('.mealtime-dropdown');
        const optionsList = categoryEl.querySelector('.mealtime-options');
    
        function populateDropdown(mealtimes) {
            optionsList.innerHTML = '';
            mealtimes.forEach(mealtime => {
                const li = document.createElement('li');
                li.classList.add('mealtime-option');
                li.dataset.id = mealtime.id;
                li.textContent = mealtime.name;
                li.addEventListener('click', () => {
                    selectedInput.value = mealtime.name;
                    hiddenInput.value = mealtime.id;
                    searchInput.value = '';
                    dropdown.classList.remove('active');
                });
                optionsList.appendChild(li);
            });
        }
    
        populateDropdown(mealtimesData);
    
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const filteredMealtimes = mealtimesData.filter(mealtime => 
                mealtime.name.toLowerCase().includes(searchTerm)
            );
            populateDropdown(filteredMealtimes);
            dropdown.classList.add('active');
        });
    
        searchInput.addEventListener('focus', () => {
            dropdown.classList.add('active');
        });
    
        document.addEventListener('click', (e) => {
            if (!categoryEl.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
    }
    
    function initializeDessertSearch(dessertEl) {
        const searchInput = dessertEl.querySelector('.dessert-search');
        const selectedInput = dessertEl.querySelector('.dessert-name-input');
        const hiddenInput = dessertEl.querySelector('.dessert-id');
        const dropdown = dessertEl.querySelector('.dessert-dropdown');
        const optionsList = dessertEl.querySelector('.dessert-options');
    
        function populateDropdown(desserts) {
            optionsList.innerHTML = '';
            desserts.forEach(dessert => {
                const li = document.createElement('li');
                li.classList.add('dessert-option');
                li.dataset.id = dessert.id;
                li.textContent = dessert.name;
                li.addEventListener('click', () => {
                    selectedInput.value = dessert.name;
                    hiddenInput.value = dessert.id;
                    searchInput.value = '';
                    dropdown.classList.remove('active');
                });
                optionsList.appendChild(li);
            });
        }
    
        populateDropdown(dessertsData);
    
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const filteredDesserts = dessertsData.filter(dessert => 
                dessert.name.toLowerCase().includes(searchTerm)
            );
            populateDropdown(filteredDesserts);
            dropdown.classList.add('active');
        });
    
        searchInput.addEventListener('focus', () => {
            dropdown.classList.add('active');
        });
    
        document.addEventListener('click', (e) => {
            if (!dessertEl.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
    }

    function collectFormData(){
        const planData = {
            clientID: document.getElementById('clientID').value,
            planName: document.getElementById('planName').value,
            startDate: document.getElementById('startDate').value,
            endDate: document.getElementById('endDate').value,
            planNotes: document.getElementById('planNotes').value,
            routineExample: document.getElementById('routineExample').value,
        }

        const goalData = {
            mpd: document.getElementById('meals').value,
            cals: document.getElementById('calories').value,
            protein: document.getElementById('protein').value,
            carbs: document.getElementById('carbs').value,
            fat: document.getElementById('fats').value,
        }

        const mealTimeData = [];
        document.querySelectorAll('.category-card').forEach(categoryEl => {
            const mealtimeId = categoryEl.querySelector('.mealtime-id').value;
        if (mealtimeId) {
            const mealTimeEntry = {
                mealtime_id: mealtimeId,
                meal_ids: [],
                dessert_ids: []
            };

            // Collect meals for this mealtime
            categoryEl.querySelectorAll('.section-card').forEach(sectionEl => {
                const mealId = sectionEl.querySelector('.meal-id').value;
                if (mealId) {
                    mealTimeEntry.meal_ids.push({
                        id: mealId,
                        //notes: sectionEl.querySelector('.meal-notes')?.value || ''
                    });
                }
            });

            // Collect desserts for this mealtime
            categoryEl.querySelectorAll('.dessert-card').forEach(dessertEl => {
                const dessertId = dessertEl.querySelector('.dessert-id').value;
                if (dessertId) {
                    mealTimeEntry.dessert_ids.push({
                        id: dessertId,
                        //notes: dessertEl.querySelector('.dessert-notes')?.value || ''
                    });
                }
            });

            mealTimeData.push(mealTimeEntry);
        }
        });

        const notes = [];
        document.querySelectorAll('.note-card').forEach(noteEl => {
            const noteContent = noteEl.querySelector('.note-content').value;
            if (noteContent.trim()) {  // Only add non-empty notes
                notes.push({
                    content: noteContent
                });
            }
        });

        const formData = new FormData();
        formData.append('clientID', planData.clientID);
        formData.append('planName', planData.planName);
        formData.append('startDate', planData.startDate);
        formData.append('endDate', planData.endDate);
        formData.append('planNotes', planData.planNotes);
        formData.append('routineExample', planData.routineExample);

        // Add goals
        Object.keys(goalData).forEach(key => {
            formData.append(key, goalData[key]);
        });

        // Add structured mealtime data
        formData.append('mealTimeData', JSON.stringify(mealTimeData));
        formData.append('notes', JSON.stringify(notes));

        return formData;


    }

    document.getElementById('dietPlanForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = collectFormData();
        console.log('Collected form data:', formData);
    
        // You can now send this data to your server
        fetch(`${ROOT}/TrainerController/new_diet_plan`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(text => {
            console.log('Raw response:', text);  // Debug log
            try {
                return JSON.parse(text);  // Try to parse as JSON
            } catch (e) {
                console.error('Raw response that failed to parse:', text);
                throw new Error(`Failed to parse JSON: ${e.message}`);
            }
        })
        .then(data => {
            console.log('Success:', data);
            // Handle successful submission
            if (data.success) {
                const clientID = document.getElementById('clientID').value;
                window.location.href = `${ROOT}/TrainerController/clientprofile/${clientID}`;
            }else {
                throw new Error(data.message || 'Failed to save diet plan');
            }
        })
        .catch((error) => {
            console.error('Error:', error);
            alert('Failed to save diet plan. Please try again.' + error.message);

            // Handle errors
        });
    });

})