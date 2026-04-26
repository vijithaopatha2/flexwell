let categories = [];
const loader = document.getElementById('loader');

async function fetchCategories() {
    try {
        loader.style.display = 'flex'; // Show loader
        const response = await fetch(`${ROOT}/CategoryController/getCategories`);
        console.log("Response:"+ response);
        if (!response.ok) throw new Error('Failed to fetch categories');

        categories = await response.json();
        console.log("Categorys in fetch", categories)
        populateCategories(categories);
    } catch (error) {
        console.error('Error fetching categories:', error);
        document.querySelector('.category-grid').innerHTML = '<p class="error">Failed to load categories. Please try again later.</p>';
    } finally {
        loader.style.display = 'none'; // Hide loader
    }
}

function populateCategories(categories) {
    const tableContainer = document.querySelector('.table-responsive');

    if (!tableContainer) {
        console.error('Table container not found on the page.');
        return;
    }

    // Clear existing table content
    if (categories.length === 0) {
        tableContainer.innerHTML = '<p class="no-category">No category added yet.</p>';
    } else {
        // Create table structure
        let tableHTML = `
            <table class="category-table">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
        `;

        // Add rows for each category
        categories.forEach(category => {
            tableHTML += `
                <tr>
                    <td>${category.CategoryName}</td>
                    <td>${category.Description}</td>
                    <td class="action-cell">
                        <button class="icon-btn edit-btn" onclick="openEditModal(${category.CategoryID})">
                            <img src="${ROOT}/assets/images/icon-editw.svg" alt="Edit">
                        </button>
                    </td>
                </tr>
            `;
        });

        tableHTML += `
                </tbody>
            </table>
        `;
        
        tableContainer.innerHTML = tableHTML;
    }
}


function openAddModal() {
    document.getElementById('addModal').style.display = 'block';
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editModal');
    if (event.target == addModal) {
        addModal.style.display = 'none';
    }
    if (event.target == editModal) {
        editModal.style.display = 'none';
    }
} 

function openEditModal(id) { 
    const category = categories.find(e => Number(e.CategoryID) === id);
    console.log("cateogory in edit modal",category)
    if (category) {
        // Populate the form fields
        document.getElementById('editCategoryID').value = category.CategoryID;
        document.getElementById('editCategoryName').value = category.CategoryName;
        document.getElementById('editDescription').value = category.Description;

        // Update the form action with the category ID
        const form = document.getElementById('editCategoryForm');
        form.action = `${ROOT}/CategoryController/update/${category.CategoryID}`;
        console.log("form action",form.action)
        // Show the modal
        document.getElementById('editModal').style.display = 'block';
    } else {
        console.error('Category not found for ID:', id);
    }
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

fetchCategories(); 