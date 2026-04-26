document.addEventListener('DOMContentLoaded', function() {

      // Initialize date input with today's date
        document.getElementById('date').valueAsDate = new Date();
        const weightData = processWeightData(weights);
        const heightData = processHeightData(heights);
        // Sample data for charts
        
        const bmis = weightData.values.map((weight, i) => (weight / ((heightData.values[i] / 100) * (heightData.values[i] / 100))).toFixed(1));        
        // Set up weight chart
        const weightCtx = document.getElementById('weightChart').getContext('2d');
        const weightChart = new Chart(weightCtx, {
            type: 'line',
            data: {
                labels: weightData.labels,
                datasets: [{
                    label: 'Weight (kg)',
                    data: weightData.values,
                    backgroundColor: 'rgba(67, 83, 255, 0.2)',
                    borderColor: 'rgba(67, 83, 255, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointBackgroundColor: 'rgba(67, 83, 255, 1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: false
                    }
                }
            }
        });
        
        // Set up height chart
        const heightCtx = document.getElementById('heightChart').getContext('2d');
        const heightChart = new Chart(heightCtx, {
            type: 'line',
            data: {
                labels: heightData.labels,
                datasets: [{
                    label: 'Height (cm)',
                    data: heightData.values,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointBackgroundColor: 'rgba(75, 192, 192, 1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: false
                    }
                }
            }
        });
        
        // Set up BMI chart
        const bmiCtx = document.getElementById('bmiChart').getContext('2d');
        const bmiChart = new Chart(bmiCtx, {
            type: 'line',
            data: {
                labels: weightData.labels,
                datasets: [{
                    label: 'BMI',
                    data: bmis,
                    backgroundColor: 'rgba(255, 159, 64, 0.2)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointBackgroundColor: 'rgba(255, 159, 64, 1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: false
                    }
                }
            }
        });
        
        // Tab switching functionality
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked tab
                tab.classList.add('active');
                document.getElementById(`${tab.dataset.tab}-tab`).classList.add('active');
            });
        });
        
        // Form submission handling (for demonstration)
        /*document.getElementById('measurements-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // In a real application, you would send this data to the server
            const weight = document.getElementById('weight').value;
            const height = document.getElementById('height').value;
            const date = document.getElementById('date').value;
            
            alert(`Measurement saved!\nWeight: ${weight} kg\nHeight: ${height} cm\nDate: ${date}`);
            
            // Reset form
            this.reset();
            document.getElementById('date').valueAsDate = new Date();
        });*/

    });

    function processWeightData(weights) {
        // Sort weights by date
        const sortedWeights = weights.sort((a, b) => 
            new Date(a.UpdatedDate) - new Date(b.UpdatedDate)
        );
    
        return {
            labels: sortedWeights.map(w => formatDate(w.UpdatedDate)),
            values: sortedWeights.map(w => parseFloat(w.Weight))
        };
    }

    function processHeightData(heights) {
        // Sort heights by date
        const sortedHeights = heights.sort((a, b) => 
            new Date(a.UpdatedDate) - new Date(b.UpdatedDate)
        );
    
        return {
            labels: sortedHeights.map(h => formatDate(h.UpdatedDate)),
            values: sortedHeights.map(h => parseFloat(h.ClientHeight))
        };
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric'
        });
    }

    function deleteWeight(id) {
        // Implement the delete functionality here
        console.log(`Deleting weight with ID: ${id}`);
        alert(`Deleting weight with ID: ${id}`);
        window.location.href = `${ROOT}/ClientProfile/deleteWeight/${id}`;
        // You can make an AJAX call to delete the weight from the server
    }

    function deleteHeight(id) {
        // Implement the delete functionality here
        console.log(`Deleting height with ID: ${id}`);
        alert(`Deleting height with ID: ${id}`);
        window.location.href = `${ROOT}/ClientProfile/deleteHeight/${id}`;
        // You can make an AJAX call to delete the height from the server
    }