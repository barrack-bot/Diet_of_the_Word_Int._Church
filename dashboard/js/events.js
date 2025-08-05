// Events Management JavaScript
$(document).ready(function() {
    // Initialize calendar
    let calendar;
    
    // Initialize view type from localStorage or default to 'list'
    let currentView = localStorage.getItem('eventsView') || 'list';
    $('#view-type').val(currentView);
    toggleView(currentView);
    
    // View type toggle
    $('#view-type').on('change', function() {
        const view = $(this).val();
        localStorage.setItem('eventsView', view);
        toggleView(view);
    });
    
    // Toggle between list and calendar view
    function toggleView(view) {
        if (view === 'calendar') {
            $('#list-view').addClass('hidden');
            $('#calendar-view').removeClass('hidden');
            initCalendar();
        } else {
            $('#list-view').removeClass('hidden');
            $('#calendar-view').addClass('hidden');
            if (calendar) {
                calendar.destroy();
            }
        }
    }
    
    // Initialize FullCalendar
    function initCalendar() {
        const calendarEl = document.getElementById('event-calendar');
        if (!calendarEl) return;
        
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: '/dashboard/api/events_api.php?action=get_events',
            eventClick: function(info) {
                // Handle event click to show details or edit
                const event = info.event;
                editEvent(event.id);
                info.jsEvent.preventDefault();
            },
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            },
            eventClassNames: function(arg) {
                // Add status-based classes
                const status = arg.event.extendedProps.status || 'upcoming';
                return ['event-status-' + status];
            },
            eventContent: function(arg) {
                // Custom event rendering
                const title = document.createElement('div');
                title.classList.add('fc-event-title');
                title.innerHTML = `<div class="font-medium truncate">${arg.event.title}</div>`;
                return { domNodes: [title] };
            }
        });
        
        calendar.render();
    }
    // Initialize toastr with custom settings
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        timeOut: 5000,
        newestOnTop: true,
        preventDuplicates: true
    };
    
    // Initialize Tippy.js tooltips
    tippy('[data-tippy-content]', {
        placement: 'top',
        animation: 'scale',
        theme: 'light',
        arrow: true,
        delay: [100, 200]
    });
    
    // Event handlers for the modal
    const eventModal = {
        show: function() {
            $('#eventModal').removeClass('hidden');
            $('body').addClass('overflow-hidden');
        },
        hide: function() {
            $('#eventModal').addClass('hidden');
            $('body').removeClass('overflow-hidden');
            $('#event-form')[0].reset();
            $('#event-id').val('');
        }
    };

    // Initialize DataTable with error handling
    const eventsTable = $('#events-table').DataTable({
        ajax: {
            url: '/dashboard/api/events_api.php',
            data: { action: 'get_events' },
            dataSrc: 'data',
            error: function(xhr, error, thrown) {
                console.error('Error loading events:', error, thrown);
                // Show user-friendly error message
                const errorMessage = 'Failed to load events. ';
                if (xhr.status === 404) {
                    toastr.error(errorMessage + 'API endpoint not found. Please check the URL.');
                } else if (xhr.status === 500) {
                    toastr.error(errorMessage + 'Server error. Please try again later.');
                } else if (xhr.status === 0) {
                    toastr.error(errorMessage + 'Network error. Please check your connection.');
                } else {
                    toastr.error(errorMessage + 'Please try again later.');
                }
                // Return empty data to prevent DataTable error
                $('#events-table_processing').hide();
                $('#events-table tbody').html('<tr><td colspan="5" class="text-center py-4 text-red-500">Failed to load events. Please refresh the page to try again.</td></tr>');
            }
        },
        processing: true,
        serverSide: false,
        columns: [
            { 
                data: null,
                render: function(data, type, row) {
                    return `
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                <i class="fas fa-calendar-day text-indigo-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">${row.title || 'Untitled Event'}</div>
                                <div class="text-sm text-gray-500">${truncateText(row.description, 50) || 'No description'}</div>
                            </div>
                        </div>
                    `;
                }
            },
            { 
                data: 'event_date',
                render: function(data, type, row) {
                    if (!data) return 'N/A';
                    const date = new Date(data + 'T' + (row.event_time || '00:00:00'));
                    
                    let dateHtml = `
                        <div class="text-sm text-gray-900">${formatDate(date)}</div>
                        <div class="text-sm text-gray-500">${formatTime(date)}</div>
                    `;
                    
                    return dateHtml;
                }
            },
            { 
                data: 'location',
                render: function(data) {
                    return data ? 
                        `<span class="text-sm text-gray-900">${data}</span>` : 
                        '<span class="text-sm text-gray-400">No location</span>';
                }
            },
            { 
                data: 'status',
                render: function(data) {
                    const statuses = {
                        'upcoming': { class: 'bg-blue-100 text-blue-800', label: 'Upcoming' },
                        'ongoing': { class: 'bg-green-100 text-green-800', label: 'Ongoing' },
                        'completed': { class: 'bg-gray-100 text-gray-800', label: 'Completed' },
                        'cancelled': { class: 'bg-red-100 text-red-800', label: 'Cancelled' }
                    };
                    const status = statuses[data] || { class: 'bg-gray-100 text-gray-800', label: data };
                    return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${status.class}">
                        ${status.label}
                    </span>`;
                }
            },
            {
                data: null,
                orderable: false,
                className: 'text-right',
                render: function(data, type, row) {
                    return `
                        <div class="flex justify-end space-x-2">
                            <button class="text-indigo-600 hover:text-indigo-900 edit-event" data-id="${row.id}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-red-600 hover:text-red-900 delete-event" data-id="${row.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ],
        order: [[1, 'asc']], // Sort by date by default
        responsive: true,
        language: {
            emptyTable: 'No events found',
            loadingRecords: 'Loading...',
            zeroRecords: 'No matching events found'
        }
    });

    // Add Event button click handler
    $('#add-event-btn').click(function() {
        $('#event-form')[0].reset();
        $('#event-id').val('');
        $('#eventModalLabel').text('Add New Event');
        eventModal.show();
    });
    
    // Cancel button handler
    $('#cancel-event-btn, .bg-gray-500').on('click', function() {
        eventModal.hide();
    });
    
    // Close modal when clicking outside
    $(document).on('click', function(e) {
        if ($(e.target).hasClass('bg-gray-500')) {
            eventModal.hide();
        }
    });
    
    // Prevent modal from closing when clicking inside
    $('.inline-block').on('click', function(e) {
        e.stopPropagation();
    });

    // Edit Event function (used by both list and calendar views)
    function editEvent(eventId) {
        // Show loading state
        const $btn = $(`.edit-event[data-id="${eventId}"]`);
        if ($btn.length) {
            const $icon = $btn.find('i');
            const originalIcon = $icon.attr('class');
            $icon.attr('class', 'fas fa-spinner fa-spin');
        }
        
        // Load event data
        $.ajax({
            url: `../api/events_api.php?action=get_event&id=${eventId}`,
            method: 'GET',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    const event = response.data;
                    $('#event-id').val(event.id);
                    $('#title').val(event.title);
                    $('#description').val(event.description || '');
                    $('#event_date').val(event.event_date);
                    $('#event_time').val(event.event_time || '19:00');
                    $('#location').val(event.location || '');
                    $('#status').val(event.status || 'upcoming');
                    
                    $('#eventModalLabel').text('Edit Event');
                    eventModal.show();
                } else {
                    toastr.error('Failed to load event data');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading event:', error);
                toastr.error('Failed to load event data');
            },
            complete: function() {
                if ($btn.length) {
                    $btn.find('i').attr('class', 'fas fa-edit');
                }
            }
        });
    }
    
    // Edit Event button click handler
    $(document).on('click', '.edit-event', function(e) {
        e.preventDefault();
        const eventId = $(this).data('id');
        editEvent(eventId);
    });

    // Delete Event button click handler
    $(document).on('click', '.delete-event', function(e) {
        e.preventDefault();
        const eventId = $(this).data('id');
        
        // Show confirmation dialog
        if (confirm('Are you sure you want to delete this event? This action cannot be undone.')) {
            // Delete event
            $.ajax({
                url: `../api/events_api.php?action=delete_event&id=${eventId}`,
                method: 'DELETE',
                success: function(response) {
                    if (response.status === 'success') {
                        toastr.success('Event deleted successfully');
                        eventsTable.ajax.reload();
                    } else {
                        toastr.error(response.message || 'Failed to delete event');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting event:', error);
                    toastr.error('Failed to delete event');
                }
            });
        }
    });

    // Form submission handler
    $('#event-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            title: $('#title').val().trim(),
            description: $('#description').val().trim(),
            event_date: $('#event_date').val(),
            event_time: $('#event_time').val(),
            location: $('#location').val().trim(),
            status: $('#status').val()
        };
        
        // Basic validation
        if (!formData.title) {
            toastr.error('Please enter an event title');
            return;
        }
        
        if (!formData.event_date) {
            toastr.error('Please select an event date');
            return;
        }
        
        const eventId = $('#event-id').val();
        const isEdit = !!eventId;
        
        // Show loading state
        const $submitBtn = $('#submit-event-btn');
        const originalBtnText = $submitBtn.html();
        $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Processing...');
        
        // Determine URL and method
        const url = `../api/events_api.php?action=${isEdit ? 'update_event' : 'add_event'}${isEdit ? '&id=' + eventId : ''}`;
        const method = isEdit ? 'PUT' : 'POST';
        
        // Submit form
        $.ajax({
            url: url,
            method: method,
            data: JSON.stringify(formData),
            contentType: 'application/json',
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success(`Event ${isEdit ? 'updated' : 'added'} successfully`);
                    eventModal.hide();
                    
                    // Refresh the appropriate view
                    if (currentView === 'calendar' && calendar) {
                        calendar.refetchEvents();
                    } else {
                        eventsTable.ajax.reload(null, false);
                    }
                } else {
                    toastr.error(response.message || `Failed to ${isEdit ? 'update' : 'add'} event`);
                }
            },
            error: function(xhr, status, error) {
                console.error(`Error ${isEdit ? 'updating' : 'adding'} event:`, error);
                const errorMsg = xhr.responseJSON?.message || `Failed to ${isEdit ? 'update' : 'add'} event`;
                toastr.error(errorMsg);
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });

    // Helper function to format date
    function formatDate(date) {
        if (!(date instanceof Date)) {
            date = new Date(date);
        }
        return date.toLocaleDateString('en-US', {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }
    
    // Helper function to format time
    function formatTime(date) {
        if (!date) return '';
        
        if (!(date instanceof Date)) {
            // Handle both full date strings and time-only strings
            if (date.includes('T')) {
                date = new Date(date);
            } else {
                date = new Date('1970-01-01T' + date);
            }
        }
        
        return date.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
    }
    
    // Helper function to truncate text
    function truncateText(text, maxLength) {
        if (!text) return '';
        return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
    }

    // Search functionality
    let searchTimeout;
    $('#event-search').on('keyup', function() {
        clearTimeout(searchTimeout);
        const searchTerm = $(this).val();
        
        searchTimeout = setTimeout(function() {
            if (currentView === 'calendar' && calendar) {
                calendar.refetchEvents({
                    search: searchTerm
                });
            } else {
                eventsTable.search(searchTerm).draw();
            }
        }, 500);
    });
    
    // Status filter
    $('#status-filter').on('change', function() {
        const status = $(this).val();
        
        if (currentView === 'calendar' && calendar) {
            calendar.refetchEvents({
                status: status
            });
        } else {
            eventsTable.column(3).search(status).draw();
        }
    });
    
    // Clear filters
    $('#clear-filters').on('click', function() {
        $('#event-search').val('');
        $('#status-filter').val('');
        
        if (currentView === 'calendar' && calendar) {
            calendar.refetchEvents({
                search: '',
                status: ''
            });
        } else {
            eventsTable.search('').columns().search('').draw();
        }
    });
    
    // Initialize date and time pickers when modal is shown
    $('#eventModal').on('show.bs.modal', function() {
        // Initialize date picker
        const $dateInput = $('#event_date');
        $dateInput.attr('type', 'date');
        
        // Set min date to today if it's a new event
        if (!$('#event-id').val()) {
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const yyyy = today.getFullYear();
            $dateInput.attr('min', `${yyyy}-${mm}-${dd}`);
            
            // Set default time to next hour
            const now = new Date();
            const nextHour = new Date(now.getTime() + 60 * 60 * 1000);
            const hours = String(nextHour.getHours()).padStart(2, '0');
            const minutes = '00';
            $('#event_time').val(`${hours}:${minutes}`);
        }
    });
});
