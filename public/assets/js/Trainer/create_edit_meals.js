function addInstruction() {
    const container = document.getElementById('instructions-container');
    const newRow = document.createElement('div');
    newRow.className = 'instruction-row';
    const stepNumber = container.children.length + 1;
    
    newRow.innerHTML = `
        <input type="number" name="StepNumber[]" 
               value="${stepNumber}" 
               min="1" 
               class="step-number" 
               step="0.01"
               required>
        <input type="text" name="InstrucText[]" 
               placeholder="Instruction text" 
               class="instruction-text" 
               required>
        <button type="button" class="remove-instruction" onclick="removeInstruction(this)">×</button>
    `;
    
    container.appendChild(newRow);
    updateStepNumbers(); // Ensure step numbers are sequential
} 

function updateStepNumbers() {
    const container = document.getElementById('instructions-container');
    const rows = container.getElementsByClassName('instruction-row');
    Array.from(rows).forEach((row, index) => {
        const stepInput = row.querySelector('input[name="StepNumber[]"]');
        if (stepInput) {
            stepInput.value = index + 1;
        }
    });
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


document.addEventListener('DOMContentLoaded', function() {
    // Initialize first row
    const firstSelect = document.querySelector('.ingredient-select');
    if (firstSelect) {
        firstSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const unit = selectedOption.dataset.unit;
            const unitInput = this.parentElement.querySelector('.unit-input');
            const unitDisplay = this.parentElement.querySelector('.unit-display');
            
            //unitInput.value = unit;
            unitDisplay.textContent = unit;
        });
    }
});
 
function removeIngredient(button) {
    button.parentElement.remove();
}

let ingredientsData = [];

document.addEventListener('DOMContentLoaded', async function() {
    try {
        // Ensure ROOT exists
        if (typeof ROOT === 'undefined') {
            console.error('ROOT not defined - waiting for definition');
            return;
        }

        const response = await fetch(`${ROOT}/IngredientController/getIngredients`);
        ingredientsData = await response.json();

        initializeIngredientHandlers();

        // Initialize first ingredient row
        
    } catch (error) {
        console.error('Error initializing:', error);
    }

    const mealImageInput = document.getElementById('meal_image');
    if (mealImageInput) {
        mealImageInput.addEventListener('change', function(e) {
            const preview = document.createElement('img');
            preview.className = 'image-preview';
            const file = e.target.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            
            if(file) {
                reader.readAsDataURL(file);
                this.parentNode.appendChild(preview);
            }
        });
    }
});

function initializeIngredientHandlers() {
    document.querySelectorAll('.ingredient-select').forEach(select => {
        select.addEventListener('change', function() {
            const row = this.closest('.ingredient-row');
            if (!row) return;

            const selectedOption = this.options[this.selectedIndex];
            const unitDisplay = row.querySelector('.unit-display');
            const unitInput = row.querySelector('.unit-input');

            if (selectedOption && unitDisplay && unitInput) {
                const unit = selectedOption.dataset.unit || 'Unit';
                unitInput.value = unit;
                unitDisplay.textContent = unit;
            }
        });
    });

    // Initialize search functionality
    initializeIngredientSearch();
}

function initializeIngredientSearch() {
    document.querySelectorAll('.ingredient-search').forEach(searchInput => {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const select = this.nextElementSibling;
            const options = select.getElementsByTagName('option');

            for (let option of options) {
                if (option.value === '') continue; // Skip the placeholder option
                const text = option.textContent.toLowerCase();
                option.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        });
    });
}

function addIngredient() {
    const container = document.getElementById('ingredients-container');
    const newRow = document.createElement('div');
    newRow.className = 'ingredient-row';
    newRow.innerHTML = `
        <div class="select-container">
            <input type="text" 
                   class="ingredient-search" 
                   placeholder="Search ingredient..."
                   autocomplete="off">
            <select name="ingredient[]" class="ingredient-select" required>
                <option value="">Select an ingredient</option>
                ${document.querySelector('.ingredient-select').innerHTML}
            </select>
        </div>
        <input type="number" name="quantity[]" class="number-input" min="0" step="0.01" placeholder="Quantity" required>
        <span class="unit-display">Unit</span>
        <input type="hidden" name="unit[]" class="unit-input">
        <button type="button" class="remove-ingredient" onclick="removeIngredient(this)">×</button>
    `;
    container.appendChild(newRow);

    // Initialize handlers for the new row
    const select = newRow.querySelector('.ingredient-select');
    if (select) {
        select.addEventListener('change', function() {
            const unitDisplay = newRow.querySelector('.unit-display');
            const unitInput = newRow.querySelector('.unit-input');
            const selectedOption = this.options[this.selectedIndex];

            if (selectedOption && unitDisplay && unitInput) {
                const unit = selectedOption.dataset.unit || 'Unit';
                unitInput.value = unit;
                unitDisplay.textContent = unit;
            }
        });
    }

    // Initialize search for the new row
    initializeIngredientSearch();
}