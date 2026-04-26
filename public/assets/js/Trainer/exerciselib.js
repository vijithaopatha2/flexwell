document.addEventListener('DOMContentLoaded', function() {
    const exerciseItems = document.querySelectorAll('.exercise-item');
    const exerciseName = document.getElementById('exercise-name');
    const exerciseEquipments = document.getElementById('exercise-equipments');
    const exercisePrimaryMuscle = document.getElementById('exercise-primary-muscle');
    const exerciseType = document.getElementById('exercise-type');
    const exerciseAttachmentLink = document.getElementById('exercise-attachment-link');
    const exerciseInstructions = document.getElementById('exercise-instructions');
    const exerciseDescription = document.getElementById('exercise-description');
    const exerciseDifficulty = document.getElementById('exercise-difficulty');

    function setExerciseDetails(exerciseItem) {
        exerciseName.textContent = exerciseItem.dataset.name;
        exercisePrimaryMuscle.textContent = exerciseItem.dataset.primaryMuscle;
        exerciseType.textContent = exerciseItem.dataset.type;
        exerciseDescription.textContent = exerciseItem.dataset.description;
        exerciseDifficulty.textContent = exerciseItem.dataset.difficulty;

        const attachmentContainer = document.getElementById('exercise-attachment-link');
        if (attachmentContainer) {
            const iframe = attachmentContainer.querySelector('iframe');
            if (iframe) {
                iframe.src = exerciseItem.dataset.attachment;
            }
        }
    
        // Clear existing instructions first
        exerciseInstructions.innerHTML = '';
    
        // Update instructions
        let instructions = [];
        instructions = JSON.parse(exerciseItem.dataset.instructions);
    
        if (instructions.length > 0) {
            instructions.forEach(instruction => {
                const li = document.createElement('li');
                li.textContent = instruction.InstructionText;
                exerciseInstructions.appendChild(li);
            });
        } else {
            const li = document.createElement('li');
            li.textContent = 'No instructions available.';
            exerciseInstructions.appendChild(li);
            console.log('No instructions available.');
        }
    
        console.log('Parsed instructions:', instructions);

        const equipmentContainer = document.querySelector('.exercise-equipments');
        if (equipmentContainer) {
            equipmentContainer.innerHTML = '';
            let equipments = [];
            equipments = JSON.parse(exerciseItem.dataset.equipments);

            if (equipments.length > 0) {
                equipments.forEach(equipment => {
                    const div = document.createElement('div');
                    div.className = 'value';
                    div.textContent = equipment.EquipmentName;
                    equipmentContainer.appendChild(div);
                });
            } else {
                const div = document.createElement('div');
                div.className = 'value';
                div.textContent = 'No equipment available.';
                equipmentContainer.appendChild(div);
            }
            console.log('Parsed equipments:', equipments);
        } else {
            console.error('Equipment container not found in the DOM.');
        }
    }

    // Initialize both searchable dropdowns
    initializeSearchableDropdown('equipmentSearch', 'Equipment');
    initializeSearchableDropdown('categorySearch', 'CategoryID');
    initializeSearchableDropdown('muscleGroupSearch', 'PrimaryMuscleGroup');


    exerciseItems.forEach(item => {
        console.log('Adding event listener to item:', item.dataset.id);
        item.addEventListener('click', function() {
            console.log('Item clicked:', this.dataset.id);

            // Remove active class from all items
            exerciseItems.forEach(i => i.classList.remove('exercise-item-active'));

            // Add active class to the clicked item
            this.classList.add('exercise-item-active');

            console.log('Clicked item:', this.dataset);
            setExerciseDetails(this);
        });
    });

    if (exerciseItems.length > 0) {
        const firstExerciseItem = exerciseItems[0];
        firstExerciseItem.classList.add('exercise-item-active');
        setExerciseDetails(firstExerciseItem);
    }

    const exerciseList = document.querySelector('.exercise-list');
    const isMobile = window.innerWidth <= 576;

    if (exerciseList) {
        exerciseList.addEventListener('click', function(e) {
            const exerciseItem = e.target.closest('.exercise-item');
            if (exerciseItem && isMobile) {
                // Wait for content to load/update
                setTimeout(() => {
                    const content = document.querySelector('.content');
                    if (content) {
                        content.scrollIntoView({ 
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }, 100);
            }
        });
    }
});

function convertToEmbedUrl(url) {
    if (!url) return '';
    
    try {
        // Handle different YouTube URL formats
        let videoId = '';
        const urlObj = new URL(url);
        
        // Standard youtube.com URL formats
        if (urlObj.hostname.includes('youtube.com')) {
            if (url.includes('watch?')) {
                videoId = new URLSearchParams(urlObj.search).get('v');
            } else if (url.includes('/embed/')) {
                videoId = url.split('/embed/')[1].split('?')[0];
            } else if (url.includes('/v/')) {
                videoId = url.split('/v/')[1].split('?')[0];
            }
        }
        // Short youtu.be URL format
        else if (urlObj.hostname === 'youtu.be') {
            videoId = urlObj.pathname.substring(1);
        }
        
        // Clean up video ID and validate
        if (videoId) {
            videoId = videoId.split('&')[0]; // Remove additional parameters
            // Check if video ID matches YouTube format (11 characters)
            if (/^[a-zA-Z0-9_-]{11}$/.test(videoId)) {
                return `https://www.youtube.com/embed/${videoId}`;
            }
        }
        
        console.warn('Invalid YouTube URL format:', url);
        return '';
    } catch (error) {
        console.error('Error converting YouTube URL:', error);
        return '';
    }
}


// Add event listener to the Attachment input
const attachmentInput = document.getElementById('Attachment');
if (attachmentInput) {
    let timeoutId;
    attachmentInput.addEventListener('input', function() {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => {
            const embedUrl = convertToEmbedUrl(this.value);
            if (embedUrl) {
                this.value = embedUrl;
                // Optional: Show preview
                const previewContainer = document.getElementById('video-preview');
                if (previewContainer) {
                    previewContainer.innerHTML = `
                        <iframe 
                            width="100%" 
                            height="200" 
                            src="${embedUrl}" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                        </iframe>
                    `;
                }
            }
        }, 500); // Wait 500ms after user stops typing
    });
}

function addInstruction() {
    const container = document.getElementById('instructions-container');
    const rows = container.getElementsByClassName('instruction-row');
    const newStepNumber = rows.length + 1;
    
    const newRow = document.createElement('div');
    newRow.className = 'instruction-row';
    newRow.innerHTML = `
        <input type="number" name="StepNumber[]" value="${newStepNumber}" min="1" class="step-number" required>
        <input type="text" name="InstructionText[]" placeholder="Instruction text" class="instruction-text" required>
        <button type="button" class="remove-instruction" onclick="removeInstruction(this)">×</button>
    `;
    container.appendChild(newRow);
    updateStepNumbers();
}

function removeInstruction(button) {
    const container = document.getElementById('instructions-container');
    if (container.children.length > 1) {
        button.parentElement.remove();
        updateStepNumbers();
    }
}

function updateStepNumbers() {
    const container = document.getElementById('instructions-container');
    const rows = container.getElementsByClassName('instruction-row');
    Array.from(rows).forEach((row, index) => {
        const stepInput = row.querySelector('input[name="StepNumber[]"]');
        stepInput.value = index + 1;
    });
}

function addEquipment() {
    const container = document.getElementById('equipment-container');
    const rows = container.getElementsByClassName('equipment-row');
    const newStepNumber = rows.length + 1;
    
    const newRow = document.createElement('div');
    newRow.className = 'equipment-row';
    const equipmentOptions = `
    <option value="">Select equipment</option>
    ${equipments.map(equipment => `
        <option value="${equipment.EquipmentID}" data-name="${equipment.EquipmentName.toLowerCase()}">
            ${equipment.EquipmentName}
        </option>
    `).join('')}
`;

    // Set the inner HTML for the new row
    const uniqueId = `equipmentSearch-${Date.now()}`; // Unique ID for the search input
    const selectId = `Equipment-${Date.now()}`; // Unique ID for the select dropdown
    newRow.innerHTML = `
        <input type="text" id="${uniqueId}" placeholder="Search equipment..." class="search-input">
        <select id="${selectId}" name="EquipmentID[]">
            ${equipmentOptions}
        </select>
        <select name="Status[]" id="">
            <option value="">Select status</option>
            <option value="Required">Required</option>
            <option value="Optional">Optional</option>
        </select>
        <button type="button" class="remove-equipment" onclick="removeEquipment(this)">×</button>
    `;
    container.appendChild(newRow);
    initializeSearchableDropdown(uniqueId, selectId);
}

function removeEquipment(button) {
    const container = document.getElementById('equipment-container');
    if (container.children.length > 1) {
        button.parentElement.remove();
    }
}

function initializeSearchableDropdown(searchInputId, selectId) {
    const searchInput = document.getElementById(searchInputId);
    const selectElement = document.getElementById(selectId);

    if (searchInput && selectElement) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const options = selectElement.options;

            for (let i = 0; i < options.length; i++) {
                const option = options[i];
                const optionName = option.getAttribute('data-name');
                
                if (optionName) {
                    if (optionName.includes(searchTerm)) {
                        option.style.display = '';
                    } else {
                        option.style.display = 'none';
                    }
                }
            }
        });

        // Clear search when selecting an option
        selectElement.addEventListener('change', function() {
            searchInput.value = '';
            Array.from(selectElement.options).forEach(option => {
                option.style.display = '';
            });
        });
    }
}
