let equipments = [];
const loader = document.getElementById('loader');

async function fetchEquipments() {
    try {
        loader.style.display = 'flex'; // Show loader
        const response = await fetch(`${ROOT}/EquipmentController/getEquipments`);
        console.log("Response:"+ response);
        if (!response.ok) throw new Error('Failed to fetch equipments');

        equipments = await response.json();
        console.log("Equipments in fetch", equipments)
        populateEquipments(equipments);
    } catch (error) {
        console.error('Error fetching equipments:', error);
        document.querySelector('.equipment-grid').innerHTML = '<p class="error">Failed to load equipments. Please try again later.</p>';
    } finally {
        loader.style.display = 'none'; // Hide loader
    }
}

function populateEquipments(equipments) {
    const equipmentGrid = document.querySelector('.equipment-grid');

    if (!equipmentGrid) {
        console.error('Equipment grid not found on the page.');
        return; 
    }
 
    // Clear existing equipment cards
    equipmentGrid.innerHTML = '';

    // Populate with new equipment cards
    if (equipments.length === 0) {
        equipmentGrid.innerHTML = '<p class="no-equipment">No equipment added yet.</p>';
    } else {
        equipments.forEach(equipment => {
            const equipmentCard = `
                <div class="equipment-card">
                    <img src="${ROOT}/${equipment.Image}" alt="${equipment.EquipmentName}">
                    <div class="equipment-info">
                        <h3>${equipment.EquipmentName}</h3>
                        <p>${equipment.Description}</p>
                    </div>
                    <div class="action-buttons">
                        <button class="icon-btn edit-btn" onclick="openEditModal(${equipment.EquipmentID})">
                            <img src="${ROOT}/assets/images/icon-editw.svg" alt="Edit">
                        </button>
                    </div>
                </div>
            `;
            equipmentGrid.innerHTML += equipmentCard;
        });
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
    const equipment = equipments.find(e => Number(e.EquipmentID) === id);
    console.log("equip in edit modal",equipment)
    if (equipment) {

        const form = document.getElementById('editEquipmentForm');
        form.action = `${ROOT}/EquipmentController/update/${equipment.EquipmentID}`;
        console.log("form action",form.action)

        // Populate the form fields
        document.getElementById('editEquipmentID').value = equipment.EquipmentID;
        document.getElementById('editEquipmentName').value = equipment.EquipmentName;
        document.getElementById('editDescription').value = equipment.Description;

        const previewContainer = document.getElementById('currentImagePreview');
        if (equipment.Image) {
            previewContainer.innerHTML = `
                <img src="${ROOT}/${equipment.Image}" alt="Current image" class="current-image-preview">
                <p class="image-note">Current image will be kept if no new image is selected</p>
            `;
        }else {
            previewContainer.innerHTML = '<p class="image-note">No image available</p>';
        }
        // Show the modal
        document.getElementById('editModal').style.display = 'block';
    } else {
        console.error('Equipment not found for ID:', id);
    }
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Add image preview for edit form
document.getElementById('edit-equip-image')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewContainer = document.getElementById('currentImagePreview');
            previewContainer.innerHTML = `
                <img src="${e.target.result}" alt="New image preview" class="new-image-preview">
                <p class="image-note">New image selected</p>
            `;
        }
        reader.readAsDataURL(file);
    }
});

fetchEquipments(); 


function showSuccessModal() {
    const successModal = document.getElementById('successModal');

    addModal.style.display = 'none';
    successModal.style.display = 'flex';
    console.log('Modal shown');

    // Automatically close the modal after 3 seconds (3000 milliseconds)
    setTimeout(() => {
        successModal.style.display = 'none';
        console.log('Modal hidden'); 
    }, 5000); 
    console.log('Modal hidden123');
}


function closeSuccessModal() {
    document.getElementById('successModal').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('equipmentForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            //event.preventDefault(); // Prevent the default form submission
            showSuccessModal();
        });
    } else {
        console.error("Form not found");
    }

    document.getElementById('equip-image')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewContainer = document.getElementById('addImagePreview');
                previewContainer.innerHTML = `
                    <img src="${e.target.result}" alt="New image preview" class="new-image-preview">
                    <p class="image-note">Selected image preview</p>
                `;
            }
            reader.readAsDataURL(file);
        }
    });


});

