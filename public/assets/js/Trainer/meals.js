const ROOT = document.querySelector('meta[name="root"]')?.content || '';

document.addEventListener('DOMContentLoaded', function() {
    const mealItems = document.querySelectorAll('.meal-item');
    const mealName = document.getElementById('meal-name');
    const mealPrimary = document.getElementById('meal-equipment');
    const mealType = document.getElementById('meal-type');
    const mealImage = document.getElementById('meal-image')
    const mealInstructions = document.getElementById('meal-instructions');
    const mealIngredients = document.getElementById('meal-ingredients');
    const mealTotCals = document.getElementById('meal-tot-cals');
    const Cals = document.getElementById('meal-calories')
    const Protein = document.getElementById('meal-protein') 
    const Carbs = document.getElementById('meal-carbs')
    const Fat = document.getElementById('meal-fats')

    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(message => {
        setTimeout(() => {
            message.remove();
        }, 5000); // Remove after 5 seconds
    });

    const searchBar = document.getElementById('searchBar');
    if(searchBar) {
        searchBar.addEventListener('input', searchMeals);
    }

    function setMealDetails(mealItem) {    
        // Calculate total calories
        let totalMealCalories = 0;
        let ingredients = [];
        
        try {
            ingredients = JSON.parse(mealItem.dataset.ingredients || '[]');
            
            if (Array.isArray(ingredients)) {
                ingredients.forEach(ingredient => {
                    if (ingredient && ingredient.TotalCalories) {
                        totalMealCalories += parseInt(ingredient.TotalCalories);
                    }
                });
            }
        } catch (error) {
            console.error('Error parsing ingredients:', error);
            ingredients = [];
        }
    
        // Update meal details
        if (mealName) mealName.textContent = mealItem.dataset.name || '';
        if (mealPrimary) mealPrimary.textContent = mealItem.dataset.name || '';
        if (mealType) mealType.textContent = mealItem.dataset.category || '';
        if (Cals) Cals.textContent = mealItem.dataset.calories || '';
        if (Protein) Protein.textContent = mealItem.dataset.protein || '';
        if (Carbs) Carbs.textContent = mealItem.dataset.carbs || '';
        if (Fat) Fat.textContent = mealItem.dataset.fats || '';

        // Update meal image
        if (mealImage) {
            console.log('Image data:', {
                imageElement: mealImage,
                datasetImage: mealItem.dataset.image,
                root: ROOT
            });
            
            if (mealItem.dataset.image && mealItem.dataset.image !== '0') {
                const filename = mealItem.dataset.image.split('/').pop();
                const imagePath = `${ROOT}/uploads/meals/${filename}`;
                console.log('Setting image path:', imagePath);
                mealImage.src = imagePath;
                mealImage.alt = mealItem.dataset.name || '';
                mealImage.onerror = () => {
                    console.error('Failed to load image:', imagePath);
                    //mealImage.src = `${ROOT}/assets/images/white_bg.png`;
                };
            } else {
                const defaultPath = `https://placehold.co/600x400?text=${mealName.textContent}`;
                console.log('Setting default image:', defaultPath);
                mealImage.src = defaultPath;
                mealImage.alt = 'Default meal image';
            }
        }

        // Update instructions
        if (mealInstructions) {
            mealInstructions.innerHTML = '';
            let instructions = [];
            
            try {
                instructions = JSON.parse(mealItem.dataset.instructions || '[]');
                
                if (instructions.length > 0) {
                    instructions.forEach(instruction => {
                        const li = document.createElement('li');
                        li.textContent = instruction.InstrucText;
                        mealInstructions.appendChild(li);
                    });
                } else {
                    const p = document.createElement('p');
                    p.textContent = 'No instructions available.';
                    mealInstructions.appendChild(p);
                }
            } catch (error) {
                console.error('Error parsing instructions:', error);
                const p = document.createElement('p');
                p.textContent = 'Error loading instructions.';
                mealInstructions.appendChild(p);
            }
        }
    
        // Update ingredients table
        if (mealIngredients) {
            mealIngredients.innerHTML = ingredients.length > 0 ? `
                <table class="ingredient-table">
                    <thead>
                        <tr>
                            <th>Ingredient</th>
                            <th>Quantity</th>
                            <th>Calories</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${ingredients.map(ingredient => `
                            <tr>
                                <td>${ingredient.IngredientName}</td>
                                <td>${ingredient.Quantity} *(${ingredient.PortionDescription})</td>
                                <td>${ingredient.TotalCalories} calories</td>
                            </tr>
                        `).join('')}
                        <tr class="total-row">
                            <td colspan="2"><strong>Total Calories:</strong></td>
                            <td><strong>${totalMealCalories} calories</strong></td>
                        </tr>
                    </tbody>
                </table>
            ` : '<p>No ingredients available.</p>';
        }
    }

    mealItems.forEach(item => {
        item.addEventListener('click', function() {
            // Remove active class from all items
            mealItems.forEach(i => i.classList.remove('meal-item-active'));

            // Add active class to clicked item
            this.classList.add('meal-item-active');

            setMealDetails(this);
        });
    });

    // Set initial active meal
    if (mealItems.length > 0) {
        const firstMealItem = mealItems[0];
        firstMealItem.classList.add('meal-item-active');
        setMealDetails(firstMealItem);
    }
});



function searchMeals(){
    const input = document.getElementById('searchBar');
    const filter = input.value.toLowerCase();
    const MealList = document.getElementById('meal-list');
    const mealItems = MealList.getElementsByClassName('meal-item');

    for(let i =0; i<mealItems.length; i++){
        const mealName = mealItems[i].getAttribute('data-name');
        const mealCategory = mealItems[i].getAttribute('data-category');
        if(mealName.toLowerCase().indexOf(filter) > -1 || 
           mealCategory.toLowerCase().indexOf(filter) > -1) {
            mealItems[i].style.display = '';
        } else {
            mealItems[i].style.display = 'none';
        }
    }
}

function closeEditedModal() {
    const successModal = document.getElementById('editedModal');
    successModal.style.display = 'none';
    window.location.href = `${ROOT}/MealController`;
    console.log('Update success modal hidden');
}

