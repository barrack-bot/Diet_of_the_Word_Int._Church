// Donations Management JavaScript
$(document).ready(function() {
    // Initialize DataTable
    const donationsTable = $('#donations-table').DataTable({
        ajax: {
            url: 'api/donations_api.php?action=get_donations',
            dataSrc: 'data',
            error: handleDataLoadError
        },
        columns: [
            { 
                data: 'donor_name',
                render: renderDonorCell
            },
            { 
                data: 'amount',
                render: renderAmountCell
            },
            { 
                data: 'type',
                render: renderTypeCell
            },
            { 
                data: 'donation_date',
                render: renderDateCell
            },
            { 
                data: 'status',
                render: renderStatusCell
            },
            {
                data: null,
                orderable: false,
                className: 'text-right',
                render: renderActionButtons
            }
        ],
        order: [[3, 'desc']],
        responsive: true,
        language: tableLanguageOptions(),
        dom: tableDomOptions(),
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]]
    });

    // Initialize chart
    let donationChart = null;
    
    // Load chart data
    function loadChartData() {
        const chartData = getSampleChartData();
        const ctx = document.getElementById('donation-trends-chart').getContext('2d');
        
        if (donationChart) {
            donationChart.destroy();
        }
        
        donationChart = new Chart(ctx, getChartOptions(chartData));
    }

    // Load stats
    function loadStats() {
        // In a real implementation, fetch from API
        $('#total-donations').text('$12,450.00');
        $('#month-donations').text('$3,200.00');
        $('#last-month-donations').text('$2,850.00');
        $('#avg-donation').text('$85.27');
        $('#donation-change').text('12.3%');
    }

    // Event handlers
    function setupEventHandlers() {
        // Search functionality
        $('#donation-search').on('keyup', function() {
            donationsTable.search(this.value).draw();
        });

        // Export button
        $('#export-donations').click(function() {
            toastr.info('Export functionality will be implemented here');
        });
    }

    // Initialize
    loadChartData();
    loadStats();
    setupEventHandlers();

    // Helper functions
    function handleDataLoadError(xhr, error, thrown) {
        console.error('Error loading donations:', error);
        toastr.error('Failed to load donations. Using sample data.');
        loadSampleData();
    }

    function renderDonorCell(data, type, row) {
        return `
            <div class="flex items-center">
                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                    <i class="fas fa-user text-indigo-600"></i>
                </div>
                <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">${data || 'Anonymous Donor'}</div>
                    <div class="text-sm text-gray-500">${row.donor_email || ''}</div>
                </div>
            </div>
        `;
    }

    function renderAmountCell(data) {
        return `<span class="font-medium">$${parseFloat(data || 0).toFixed(2)}</span>`;
    }

    function renderTypeCell(data) {
        const types = {
            'tithe': { class: 'bg-blue-100 text-blue-800', icon: 'fa-church' },
            'offering': { class: 'bg-green-100 text-green-800', icon: 'fa-hand-holding-usd' },
            'mission': { class: 'bg-purple-100 text-purple-800', icon: 'fa-globe-americas' },
            'building': { class: 'bg-yellow-100 text-yellow-800', icon: 'fa-hammer' },
            'other': { class: 'bg-gray-100 text-gray-800', icon: 'fa-gift' }
        };
        const type = types[data] || { class: 'bg-gray-100 text-gray-800', icon: 'fa-gift' };
        return `
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${type.class}">
                <i class="fas ${type.icon} mr-1"></i>
                ${(data || 'other').charAt(0).toUpperCase() + (data || 'other').slice(1)}
            </span>
        `;
    }

    function renderDateCell(data) {
        if (!data) return 'N/A';
        const date = new Date(data);
        return `
            <div class="text-sm text-gray-900">${formatDate(date)}</div>
            <div class="text-sm text-gray-500">${formatTime(date)}</div>
        `;
    }

    function renderStatusCell(data) {
        const statuses = {
            'completed': { class: 'bg-green-100 text-green-800', label: 'Completed' },
            'pending': { class: 'bg-yellow-100 text-yellow-800', label: 'Pending' },
            'failed': { class: 'bg-red-100 text-red-800', label: 'Failed' },
            'refunded': { class: 'bg-gray-100 text-gray-800', label: 'Refunded' }
        };
        const status = statuses[data] || { class: 'bg-gray-100 text-gray-800', label: data || 'Unknown' };
        return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${status.class}">
            ${status.label}
        </span>`;
    }

    function renderActionButtons(data, type, row) {
        return `
            <div class="flex justify-end space-x-2">
                <button class="text-indigo-600 hover:text-indigo-900 view-donation" data-id="${row.id}" title="View Details">
                    <i class="fas fa-eye"></i>
                </button>
                <button class="text-green-600 hover:text-green-900" onclick="window.open('${row.receipt_url || '#'}', '_blank')" ${!row.receipt_url ? 'disabled' : ''} title="View Receipt">
                    <i class="fas fa-receipt"></i>
                </button>
                <button class="text-red-600 hover:text-red-900 refund-donation" data-id="${row.id}" ${row.status !== 'completed' ? 'disabled' : ''} title="Refund">
                    <i class="fas fa-undo"></i>
                </button>
            </div>
        `;
    }

    function tableLanguageOptions() {
        return {
            emptyTable: 'No donations found',
            loadingRecords: 'Loading...',
            zeroRecords: 'No matching donations found'
        };
    }

    function tableDomOptions() {
        return '<"flex flex-col md:flex-row items-center justify-between py-4"<"flex-1 w-full mb-4 md:mb-0"l><"flex items-center space-x-4"f>>rt<"flex flex-col md:flex-row items-center justify-between py-4"<"flex-1 w-full mb-4 md:mb-0"i><"flex items-center space-x-4"p>>';
    }

    function getSampleChartData() {
        return {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Donations',
                data: [1200, 1900, 1500, 2800, 2000, 2500, 2200, 3000, 2800, 2500, 3000, 3500],
                backgroundColor: 'rgba(99, 102, 241, 0.2)',
                borderColor: 'rgba(99, 102, 241, 1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        };
    }

    function getChartOptions(data) {
        return {
            type: 'line',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => `$${ctx.parsed.y.toLocaleString()}`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => `$${value.toLocaleString()}`
                        }
                    }
                }
            }
        };
    }

    function formatDate(date) {
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function formatTime(date) {
        return date.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function loadSampleData() {
        const sampleData = {
            data: [
                {
                    id: 1,
                    donor_name: 'John Doe',
                    donor_email: 'john@example.com',
                    amount: '150.00',
                    type: 'tithe',
                    donation_date: new Date().toISOString(),
                    status: 'completed',
                    receipt_url: '#'
                },
                {
                    id: 2,
                    donor_name: 'Jane Smith',
                    donor_email: 'jane@example.com',
                    amount: '75.50',
                    type: 'offering',
                    donation_date: new Date(Date.now() - 86400000).toISOString(),
                    status: 'completed',
                    receipt_url: '#'
                },
                {
                    id: 3,
                    donor_name: 'Anonymous',
                    amount: '200.00',
                    type: 'mission',
                    donation_date: new Date(Date.now() - 172800000).toISOString(),
                    status: 'pending',
                    receipt_url: null
                }
            ]
        };

        donationsTable.clear();
        donationsTable.rows.add(sampleData.data).draw();
    }
});
