<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Medical Practitioner Consultation</title>
</head>
<body class="bg-black font-outfit text-gray-200">

<?php require_once __DIR__ . '/../header.view.php'; ?>

<div class="container mx-auto mt-8 px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-blue-400">Past Medical Consultations</h2>
            <p class="text-gray-400 mt-1">Review your previous medical consultations and prescriptions</p>
        </div>
        <a href="<?=ROOT?>/meeting/medicalPractitionerMeeting" class="inline-flex items-center px-4 py-2 bg-blue-900 text-blue-300 rounded-lg hover:bg-blue-800 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Medical Consultations
        </a>
    </div>

    <?php if(empty($meetings)): ?>
        <div class="bg-blue-900 border border-blue-700 text-blue-300 px-4 py-3 rounded-lg flex items-center">
            <i class="fas fa-info-circle mr-2"></i> You don't have any past medical consultations.
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach($meetings as $meeting): ?>
                <div class="bg-gray-900 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="flex justify-between items-center bg-gray-800 p-4 rounded-t-xl">
                        <span class="font-semibold text-gray-300">
                            <i class="fas fa-calendar-check mr-2 text-blue-400"></i>
                            <?=date('d M Y', strtotime($meeting->date))?>
                        </span>
                        <span class="bg-green-900 text-green-300 text-sm font-medium px-2.5 py-1 rounded-full">Completed</span>
                    </div>
                    <div class="p-4">
                        <h5 class="text-lg font-semibold text-gray-200">
                            <i class="fas fa-user-md mr-2 text-gray-400"></i>
                            Dr. <?=$meeting->consultant_name?>
                        </h5>
                        <p class="text-gray-400 mb-1">
                            <i class="fas fa-tag mr-2 text-gray-400"></i>
                            <span class="capitalize"><?=$meeting->specialization?></span>
                        </p>
                        <p class="text-gray-400 mb-1">
                            <i class="fas fa-clock mr-2 text-gray-400"></i>
                            <?=date('h:i A', strtotime($meeting->start_time))?>
                        </p>
                        <?php if(!empty($meeting->notes)): ?>
                            <div class="mt-3">
                                <h6 class="font-semibold text-gray-300">Notes:</h6>
                                <p class="text-gray-400 text-sm"><?=$meeting->notes?></p>
                            </div>
                        <?php endif; ?>
                        <div class="mt-4">
                            <?php if($meeting->has_prescription == '1'): ?>
                                <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition"
                                        onclick="loadExistingPrescription(<?=$meeting->id?>)">
                                    <i class="fas fa-prescription mr-2"></i>View Prescription
                                </button>
                            <?php else: ?>
                                <button class="w-full bg-gray-700 text-gray-400 py-2 rounded-lg cursor-not-allowed" disabled>
                                    <i class="fas fa-prescription-bottle mr-2"></i>No Prescription
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Prescription Popup -->
<div id="prescriptionPopup" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-gray-900 rounded-xl max-w-3xl w-full mx-4 max-h-[80vh] overflow-y-auto">
        <div class="bg-blue-900 p-3 flex justify-between items-center rounded-t-xl">
            <h5 class="text-lg font-semibold text-blue-400">Prescription Details</h5>
            <button onclick="closePrescriptionPopup()" class="text-gray-400 hover:text-gray-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-4">
            <div id="loadingPrescription" class="hidden">
                <div class="text-center py-3">
                    <div class="animate-spin inline-block w-6 h-6 border-4 border-blue-400 border-t-transparent rounded-full"></div>
                    <p class="mt-1 text-gray-400 text-sm">Loading prescription details...</p>
                </div>
            </div>
            <div id="prescriptionDetails" class="space-y-3"></div>
            <div id="prescriptionForm" class="hidden"></div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.view.php'; ?>

<script>
function showPrescriptionPopup() {
    console.log('Showing prescription popup');
    const popup = document.getElementById('prescriptionPopup');
    if (popup) {
        popup.classList.remove('hidden');
    } else {
        console.error('Prescription popup element not found');
    }
}

function closePrescriptionPopup() {
    console.log('Closing prescription popup');
    const popup = document.getElementById('prescriptionPopup');
    if (popup) {
        popup.classList.add('hidden');
    }
    // Ensure scroll is preserved
    document.body.style.overflow = 'auto';
}

function loadExistingPrescription(meetingId) {
    console.log('Starting loadExistingPrescription for meetingId:', meetingId);
    try {
        // Show popup
        showPrescriptionPopup();

        // Show loading state
        console.log('Showing loading state');
        const loadingPrescription = document.getElementById('loadingPrescription');
        const prescriptionDetails = document.getElementById('prescriptionDetails');
        const prescriptionForm = document.getElementById('prescriptionForm');
        
        if (loadingPrescription && prescriptionDetails && prescriptionForm) {
            loadingPrescription.classList.remove('hidden');
            prescriptionDetails.classList.add('hidden');
            prescriptionForm.classList.add('hidden');
        } else {
            console.error('DOM elements missing');
            closePrescriptionPopup();
            return;
        }

        // Fetch prescription data
        console.log('Fetching prescription data');
        fetch(`<?=ROOT?>/MedicalConsultant/getPrescription/${meetingId}`)
            .then(response => {
                console.log('Fetch response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('API Response:', data);
                loadingPrescription.classList.add('hidden');
                
                if (data.success && data.prescriptions && data.prescriptions.length > 0) {
                    console.log('Displaying prescription details');
                    displayPrescriptionDetails(data.prescriptions[0]);
                } else {
                    const errorMessage = data.message || (data.prescriptions && data.prescriptions.length === 0 ? 'No prescriptions found' : 'Unknown error');
                    console.error('Error:', errorMessage);
                    prescriptionDetails.innerHTML = 
                        `<div class="bg-red-900 border border-red-700 text-red-300 px-4 py-2 rounded-lg">Error loading prescription: ${errorMessage}</div>`;
                    prescriptionDetails.classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                loadingPrescription.classList.add('hidden');
                prescriptionDetails.innerHTML = 
                    `<div class="bg-red-900 border border-red-700 text-red-300 px-4 py-2 rounded-lg">Error: ${error.message}</div>`;
                    prescriptionDetails.classList.remove('hidden');
            });
    } catch (error) {
        console.error('Popup error:', error);
        closePrescriptionPopup();
    }
}

function displayPrescriptionDetails(prescription) {
    console.log('Rendering prescription details:', prescription);
    try {
        let formattedConsultationDate = 'N/A';
        let formattedCreatedDate = 'N/A';
        
        if (prescription.consultation_date) {
            const consultationDate = new Date(prescription.consultation_date);
            formattedConsultationDate = consultationDate.toLocaleDateString('en-US', { 
                year: 'numeric', month: 'long', day: 'numeric' 
            });
        }
        
        if (prescription.created_at) {
            const createdDate = new Date(prescription.created_at);
            formattedCreatedDate = createdDate.toLocaleDateString('en-US', { 
                year: 'numeric', month: 'long', day: 'numeric' 
            });
        }
        
        const prescriptionHTML = `
            <div id="prescriptionView" class="prescription-view bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-700">
                <div class="prescription-header mb-4">
                    <h4 class="text-xl font-semibold text-blue-400 text-center">Medical Prescription</h4>
                    <div class="flex justify-between text-xs text-gray-400 mt-1">
                        <div><strong>Consultation Date:</strong> ${formattedConsultationDate}</div>
                        <div><strong>Prescription Date:</strong> ${formattedCreatedDate}</div>
                    </div>
                </div>
                
                <div class="prescription-section mb-4">
                    <h5 class="text-base font-semibold text-blue-400 border-b border-gray-700 pb-1 mb-2">Patient Information</h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                        <div>
                            <div><strong>Name:</strong> ${prescription.client_name || 'N/A'}</div>
                            <div><strong>Age:</strong> ${prescription.age || 'N/A'}</div>
                        </div>
                        <div>
                            <div><strong>Gender:</strong> ${prescription.gender || 'N/A'}</div>
                            <div><strong>Contact:</strong> ${prescription.patient_contact || 'N/A'}</div>
                        </div>
                    </div>
                </div>
                
                <div class="prescription-section mb-4">
                    <h5 class="text-base font-semibold text-blue-400 border-b border-gray-700 pb-1 mb-2">Medication</h5>
                    <div class="bg-gray-700 p-3 rounded-lg text-sm">
                        <div><strong>Medication:</strong> ${prescription.medication_name || 'N/A'}</div>
                        <div><strong>Dosage:</strong> ${prescription.dosage || 'N/A'}</div>
                        <div><strong>Frequency:</strong> ${prescription.frequency || 'N/A'}</div>
                        <div><strong>Duration:</strong> ${prescription.duration || 'N/A'}</div>
                    </div>
                </div>
                
                <div class="prescription-section mb-4">
                    <h5 class="text-base font-semibold text-blue-400 border-b border-gray-700 pb-1 mb-2">Instructions</h5>
                    <div class="bg-yellow-900 p-3 rounded-lg border-l-4 border-yellow-600 text-sm">
                        ${prescription.instructions || 'No specific instructions provided.'}
                    </div>
                </div>
                
                <div class="prescription-section mb-4">
                    <h5 class="text-base font-semibold text-blue-400 border-b border-gray-700 pb-1 mb-2">Doctor Information</h5>
                    <div class="text-sm">
                        <div><strong>Doctor:</strong> Dr. ${prescription.doctor_name || 'N/A'}</div>
                        <div><strong>Specialization:</strong> ${prescription.specialization || 'N/A'}</div>
                    </div>
                </div>
                
                <div class="prescription-footer text-center text-xs text-gray-500">
                    This is a digital copy of your prescription.
                </div>
            </div>
            
            <div class="text-center mt-3">
                <button class="inline-flex items-center px-4 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm"
                        onclick="printPrescription()">
                    <i class="fas fa-print mr-2"></i>Print Prescription
                </button>
            </div>
        `;
        
        const prescriptionDetails = document.getElementById('prescriptionDetails');
        if (prescriptionDetails) {
            prescriptionDetails.innerHTML = prescriptionHTML;
            prescriptionDetails.classList.remove('hidden');
            console.log('Prescription details rendered');
        } else {
            console.error('prescriptionDetails element not found');
            closePrescriptionPopup();
        }
    } catch (error) {
        console.error('Error in displayPrescriptionDetails:', error);
        closePrescriptionPopup();
    }
}

function printPrescription() {
    console.log('Starting printPrescription');
    try {
        const printContent = document.getElementById('prescriptionView');
        if (!printContent) {
            console.error('prescriptionView element not found');
            return;
        }
        
        const originalBody = document.body.innerHTML;
        
        document.body.innerHTML = `
            <div class="max-w-4xl mx-auto my-8 p-8 bg-white border border-gray-200">
                ${printContent.innerHTML}
            </div>
        `;
        
        window.print();
        
        document.body.innerHTML = originalBody;
        console.log('Print completed');
    } catch (error) {
        console.error('Print error:', error);
        closePrescriptionPopup();
    }
}
</script>

<style>
body {
    font-family: 'Outfit', sans-serif;
}

/* Popup styles */
#prescriptionPopup {
    transition: opacity 0.3s ease;
}

#prescriptionPopup .max-h-[80vh] {
    scrollbar-width: thin;
    scrollbar-color: #4b5563 #1f2937;
}

#prescriptionPopup::-webkit-scrollbar {
    width: 8px;
}

#prescriptionPopup::-webkit-scrollbar-track {
    background: #1f2937;
}

#prescriptionPopup::-webkit-scrollbar-thumb {
    background: #4b5563;
    border-radius: 4px;
}

#prescriptionPopup .overflow-y-auto {
    overflow-y: auto !important;
}

@media print {
    body {
        background-color: #fff;
    }
    
    .btn, .modal-header, .text-center.mt-4 {
        display: none !important;
    }
    
    .prescription-view {
        border: none;
        box-shadow: none;
        color: #000 !important;
    }
    
    .prescription-view * {
        color: #000 !important;
        border-color: #000 !important;
    }
}
</style>
</body>
</html>