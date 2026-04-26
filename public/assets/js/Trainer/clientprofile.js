document.addEventListener('DOMContentLoaded', function() {
    const weightData = processWeightData(clientWeights);

    const ctx = document.getElementById('weightChart').getContext('2d');
    let weightChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: weightData.labels,
            datasets: [{
                label: 'Weight Progress (kg)',
                data: weightData.values, // Ensure this array has the correct data
                borderColor: '#aa71e8',
                tension: 0.4,
                fill: false
            }] 
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }, 
                    ticks: {
                        color: '#888'
                    }
                },
                x: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    },
                    ticks: {
                        color: '#888'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#888'
                    }
                }
            }
        }
    });

    // Add event listener for timeRange select
    document.getElementById('timeRange').addEventListener('change', function(e) {
        // Here you would fetch new data based on the selected time range
        updateChartData(e.target.value, weightChart);    
    });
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

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric'
    });
}

function updateChartData(months, chart) {
    // Example: Fetch new data based on the selected time range
    // This is a placeholder for actual data fetching logic

    const endDate = new Date();
    const startDate = new Date();
    startDate.setMonth(startDate.getMonth() - parseInt(months));

    const filteredWeights = clientWeights.filter(weight => {
        const weightDate = new Date(weight.UpdatedDate);
        return weightDate >= startDate && weightDate <= endDate;
    });

    if (filteredWeights.length > 0) {
        const weightData = processWeightData(filteredWeights);
        chart.data.labels = weightData.labels;
        chart.data.datasets[0].data = weightData.values;
        chart.update();
    } else {
        console.log('No data found for selected time range');
    }

    const weightData = processWeightData(filteredWeights);
    chart.data.labels = weightData.labels;
    chart.data.datasets[0].data = weightData.values;
    chart.update();
}