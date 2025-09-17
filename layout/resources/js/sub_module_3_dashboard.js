// dashboard.js
document.addEventListener('DOMContentLoaded', function() {
    // Data for the charts (example data)
    const revenueData = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Revenue',
            data: [150000, 210000, 250000, 320000, 400000, 450000],
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
        }]
    };

    const incomingData = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Incoming',
            data: [80000, 95000, 110000, 130000, 150000, 180000],
            backgroundColor: 'rgb(255, 205, 86)',
            borderColor: 'rgb(255, 205, 86)',
        }]
    };

    const departmentsData = {
        labels: ['R&D', 'Sales', 'Marketing', 'HR'],
        datasets: [{
            label: 'Departments',
            data: [5, 4, 3, 3],
            backgroundColor: ['#4299e1', '#6b46c1', '#f6ad55', '#a0aec0']
        }]
    };

    const disbursementData = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Disbursement',
            data: [100000, 120000, 150000, 180000, 200000, 220000],
            backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            tension: 0.1
        }]
    };

    // Chart configurations
    new Chart(
        document.getElementById('totalRevenueChart'), {
            type: 'line',
            data: revenueData,
        }
    );

    new Chart(
        document.getElementById('incomingRevenueChart'), {
            type: 'bar',
            data: incomingData,
        }
    );

    new Chart(
        document.getElementById('totalDepartmentsChart'), {
            type: 'doughnut',
            data: departmentsData,
        }
    );

    new Chart(
        document.getElementById('totalDisbursementChart'), {
            type: 'line',
            data: disbursementData,
        }
    );
});