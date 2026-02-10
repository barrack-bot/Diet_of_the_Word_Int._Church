// js/super_admin.js
$(document).ready(function() {
    // Initialize dashboard
    initializeDashboard();
    
    // Set up auto-refresh every 30 seconds
    setInterval(loadDashboardStats, 30000);
    
    // Manual refresh button
    $('#refresh-dashboard').on('click', function() {
        $(this).addClass('animate-spin');
        loadDashboardStats(() => {
            $(this).removeClass('animate-spin');
        });
    });
});

/**
 * Initialize dashboard components
 */
function initializeDashboard() {
    // Load initial stats
    loadDashboardStats();
    
    // Update last updated timestamp
    updateLastUpdatedTime();
    
    // Configure toastr options
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
}

/**
 * Load dashboard statistics from API
 */
function loadDashboardStats(callback) {
    $.ajax({
        url: 'api/dashboard_stats.php',
        type: 'GET',
        dataType: 'json',
        timeout: 10000,
        success: function(response) {
            if (response.success) {
                updateDashboardStats(response.data);
                updateLastUpdatedTime();
                
                // Show success notification (only for manual refresh)
                if (callback) {
                    toastr.success('Dashboard updated successfully');
                }
            } else {
                handleStatsError(response.error);
            }
        },
        error: function(xhr, status, error) {
            console.error('Dashboard stats error:', error);
            handleStatsError('Connection error. Using sample data.');
            loadSampleData();
        },
        complete: function() {
            if (callback) callback();
        }
    });
}

/**
 * Update dashboard statistics in the UI
 */
function updateDashboardStats(data) {
    try {
        // Update user statistics
        $('.stat-total-users').text(formatNumber(data.total_users || 0));
        $('.stat-active-users').text(formatNumber(data.active_users || 0));
        $('.stat-pending-users').text(formatNumber(data.pending_users || 0));
        $('.stat-admin-users').text(formatNumber(data.admin_users || 0));
        $('.stat-subscriber-users').text(formatNumber(data.subscriber_users || 0));
        $('.stat-other-users').text(formatNumber(data.other_users || 0));
        
        // Update growth trend
        if (data.user_growth_percentage !== undefined) {
            const trendElement = $('.trend-users');
            const percentage = Math.abs(data.user_growth_percentage);
            const direction = data.user_growth_direction;
            
            trendElement.removeClass('text-green-600 text-red-600');
            trendElement.addClass(direction === 'up' ? 'text-green-600' : 'text-red-600');
            
            const icon = direction === 'up' ? 'fa-arrow-up' : 'fa-arrow-down';
            trendElement.html(`<i class="fas ${icon}"></i> ${percentage}%`);
        }
        
        // Update active now (if provided, otherwise use sample data)
        if (data.active_now !== undefined) {
            $('.active-now-count').text(formatNumber(data.active_now));
        }
        
        // Update donations
        if (data.total_donations !== undefined) {
            $('.total-donations').text(formatCurrency(data.total_donations));
        }
        
        // Update upcoming events
        if (data.upcoming_events !== undefined) {
            $('.upcoming-events-count').text(formatNumber(data.upcoming_events));
        }
        
        // Update recent activity
        if (data.recent_activity && data.recent_activity.length > 0) {
            updateRecentActivity(data.recent_activity);
        }
        
        console.log('Dashboard stats updated successfully');
        
    } catch (error) {
        console.error('Error updating dashboard stats:', error);
        toastr.error('Error updating dashboard display');
    }
}

/**
 * Update recent activity section
 */
function updateRecentActivity(activities) {
    const activityList = $('.recent-activity-list');
    if (activityList.length === 0) return;
    
    let html = '';
    
    activities.forEach(function(activity) {
        const timeAgo = getTimeAgo(activity.timestamp);
        let icon, bgColor, textColor, title, description;
        
        switch (activity.type) {
            case 'user_registration':
                icon = 'fa-user-plus';
                bgColor = 'bg-indigo-100';
                textColor = 'text-indigo-600';
                title = 'New user registered';
                description = activity.details + ' just signed up';
                break;
            case 'donation':
                icon = 'fa-donate';
                bgColor = 'bg-green-100';
                textColor = 'text-green-600';
                title = 'New donation received';
                description = activity.details;
                break;
            case 'event_created':
                icon = 'fa-calendar-check';
                bgColor = 'bg-blue-100';
                textColor = 'text-blue-600';
                title = 'Event created';
                description = activity.details;
                break;
            default:
                icon = 'fa-info-circle';
                bgColor = 'bg-gray-100';
                textColor = 'text-gray-600';
                title = 'Activity';
                description = activity.details;
        }
        
        html += `
            <li class="px-6 py-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center rounded-full ${bgColor} ${textColor}">
                        <i class="fas ${icon}"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900">${title}</p>
                        <p class="text-sm text-gray-500">${description}</p>
                    </div>
                    <div class="ml-auto text-sm text-gray-500">${timeAgo}</div>
                </div>
            </li>
        `;
    });
    
    activityList.html(html);
}

/**
 * Handle statistics loading errors
 */
function handleStatsError(errorMessage) {
    console.warn('Stats loading error:', errorMessage);
    
    // Update last updated indicator to show error
    const lastUpdated = $('#last-updated span');
    lastUpdated.html('<span class="text-red-500">Connection error</span>');
    
    // Show error notification
    toastr.warning(errorMessage);
}

/**
 * Load sample data as fallback
 */
function loadSampleData() {
    const sampleData = {
        total_users: 156,
        active_users: 143,
        pending_users: 8,
        admin_users: 5,
        subscriber_users: 125,
        other_users: 31,
        user_growth_percentage: 3.2,
        user_growth_direction: 'up',
        active_now: 23,
        total_donations: 24567,
        upcoming_events: 4
    };
    
    updateDashboardStats(sampleData);
    
    // Add sample recent activity
    const sampleActivity = [
        {
            type: 'user_registration',
            details: 'John Doe',
            timestamp: new Date(Date.now() - 2 * 60 * 1000).toISOString()
        },
        {
            type: 'donation',
            details: '$250.00 from Jane Smith',
            timestamp: new Date(Date.now() - 60 * 60 * 1000).toISOString()
        },
        {
            type: 'event_created',
            details: 'Sunday Service - August 15',
            timestamp: new Date(Date.now() - 3 * 60 * 60 * 1000).toISOString()
        }
    ];
    
    updateRecentActivity(sampleActivity);
}

/**
 * Update last updated timestamp
 */
function updateLastUpdatedTime() {
    const now = moment().format('HH:mm:ss');
    const lastUpdated = $('#last-updated span');
    lastUpdated.html(`<span class="text-xs text-gray-500">Updated at ${now}</span>`);
}

/**
 * Format number with commas
 */
function formatNumber(num) {
    return parseInt(num).toLocaleString();
}

/**
 * Format currency
 */
function formatCurrency(amount) {
    return '$' + parseFloat(amount).toLocaleString('en-US', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

/**
 * Get time ago string
 */
function getTimeAgo(timestamp) {
    const now = moment();
    const time = moment(timestamp);
    const diff = now.diff(time, 'minutes');
    
    if (diff < 1) return 'Just now';
    if (diff < 60) return diff + 'm ago';
    if (diff < 1440) return Math.floor(diff / 60) + 'h ago';
    return Math.floor(diff / 1440) + 'd ago';
}

/**
 * Animate counter elements
 */
function animateCounter(element, finalValue, duration = 1000) {
    const $element = $(element);
    const startValue = 0;
    const increment = finalValue / (duration / 16);
    let currentValue = startValue;
    
    const timer = setInterval(function() {
        currentValue += increment;
        if (currentValue >= finalValue) {
            currentValue = finalValue;
            clearInterval(timer);
        }
        $element.text(formatNumber(Math.floor(currentValue)));
    }, 16);
}