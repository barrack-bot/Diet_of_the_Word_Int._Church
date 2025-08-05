// Sermons Management JavaScript
$(document).ready(function() {
    // Initialize
    loadSermons();
    setupEventHandlers();

    // Load sermons from API
    function loadSermons() {
        showLoadingState();
        
        // In a real implementation, you would fetch from your API
        // $.get('api/sermons_api.php?action=get_sermons')
        //     .done(renderSermons)
        //     .fail(function() {
        //         console.error('Failed to load sermons');
        //         toastr.error('Failed to load sermons. Using sample data.');
        //         loadSampleData();
        //     });
        
        // For now, use sample data
        setTimeout(() => {
            loadSampleData();
        }, 500);
    }

    // Render sermons in the grid
    function renderSermons(data) {
        const $grid = $('#sermons-grid');
        $grid.empty();
        
        if (!data || data.length === 0) {
            $grid.html(`
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-sermon text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">No sermons found. Add your first sermon to get started.</p>
                </div>
            `);
            return;
        }
        
        data.forEach(sermon => {
            const date = sermon.date ? new Date(sermon.date) : new Date();
            const formattedDate = date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
            
            const $card = $(`
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-indigo-100 rounded-md p-3">
                                <i class="fas fa-volume-up text-indigo-600 text-xl"></i>
                            </div>
                            <div class="ml-4 flex-1">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-medium text-gray-900">${sermon.title || 'Untitled Sermon'}</h3>
                                    ${sermon.featured ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Featured</span>' : ''}
                                </div>
                                <div class="mt-1 text-sm text-gray-500">${sermon.speaker || 'Guest Speaker'}</div>
                                <div class="mt-2 text-sm text-gray-500">${formattedDate}</div>
                            </div>
                        </div>
                        ${sermon.description ? `<div class="mt-4 text-sm text-gray-600 line-clamp-3">${sermon.description}</div>` : ''}
                        <div class="mt-4 flex justify-between items-center">
                            <div class="flex space-x-2">
                                ${sermon.audio_url ? `
                                    <button class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <i class="fas fa-play mr-1"></i> Play
                                    </button>
                                ` : ''}
                                ${sermon.video_url ? `
                                    <button class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <i class="fas fa-video mr-1"></i> Watch
                                    </button>
                                ` : ''}
                                ${sermon.notes_url ? `
                                    <a href="${sermon.notes_url}" target="_blank" class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <i class="fas fa-file-pdf mr-1"></i> Notes
                                    </a>
                                ` : ''}
                            </div>
                            <div class="flex space-x-2">
                                <button class="text-indigo-600 hover:text-indigo-900 edit-sermon" data-id="${sermon.id}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-red-600 hover:text-red-900 delete-sermon" data-id="${sermon.id}" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `);
            
            $grid.append($card);
        });
    }

    // Setup event handlers
    function setupEventHandlers() {
        // Add sermon button
        $('#add-sermon-btn').click(function() {
            $('#sermon-form')[0].reset();
            $('#sermon-id').val('');
            $('#modal-title').text('Add New Sermon');
            $('#sermon-modal').removeClass('hidden');
        });

        // Edit sermon button (delegated)
        $(document).on('click', '.edit-sermon', function() {
            const sermonId = $(this).data('id');
            // In a real implementation, fetch the sermon data and populate the form
            console.log('Edit sermon with ID:', sermonId);
            
            // For now, just show the modal with sample data
            $('#sermon-id').val(sermonId);
            $('#sermon-title').val('Sample Sermon Title');
            $('#sermon-speaker').val('Pastor John Doe');
            $('#sermon-date').val('2023-06-15');
            $('#sermon-description').val('This is a sample sermon description that explains what the sermon is about.');
            $('#sermon-notes').val('Key points:\n1. First point\n2. Second point\n3. Third point');
            $('#sermon-featured').prop('checked', true);
            
            $('#modal-title').text('Edit Sermon');
            $('#sermon-modal').removeClass('hidden');
        });

        // Delete sermon button (delegated)
        $(document).on('click', '.delete-sermon', function(e) {
            e.preventDefault();
            const sermonId = $(this).data('id');
            
            if (confirm('Are you sure you want to delete this sermon? This action cannot be undone.')) {
                // In a real implementation, make an AJAX call to delete the sermon
                console.log('Delete sermon with ID:', sermonId);
                
                // Show success message
                toastr.success('Sermon deleted successfully');
                
                // Reload the sermons
                loadSermons();
            }
        });

        // Save sermon form
        $('#save-sermon').click(function() {
            const form = $('#sermon-form')[0];
            const formData = new FormData(form);
            const sermonId = $('#sermon-id').val();
            const isEdit = !!sermonId;
            
            // Basic validation
            if (!formData.get('title')) {
                toastr.error('Please enter a sermon title');
                return;
            }
            
            // Show loading state
            const $submitBtn = $(this);
            const originalBtnText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Saving...');
            
            // In a real implementation, you would make an AJAX call to save the sermon
            console.log('Saving sermon:', Object.fromEntries(formData));
            
            // Simulate API call
            setTimeout(() => {
                // Show success message
                toastr.success(`Sermon ${isEdit ? 'updated' : 'created'} successfully`);
                
                // Close modal
                $('#sermon-modal').addClass('hidden');
                
                // Reload sermons
                loadSermons();
                
                // Reset button state
                $submitBtn.prop('disabled', false).html(originalBtnText);
            }, 1000);
        });
        
        // Cancel button
        $('#cancel-sermon, .modal-close').click(function() {
            $('#sermon-modal').addClass('hidden');
        });
        
        // Close modal when clicking outside
        $(document).click(function(e) {
            if ($(e.target).hasClass('modal-overlay')) {
                $('#sermon-modal').addClass('hidden');
            }
        });
    }

    // Show loading state
    function showLoadingState() {
        const $grid = $('#sermons-grid');
        $grid.html(`
            <div class="col-span-full text-center py-12">
                <div class="animate-pulse">
                    <div class="h-4 bg-gray-200 rounded w-1/4 mx-auto"></div>
                    <p class="mt-2 text-sm text-gray-500">Loading sermons...</p>
                </div>
            </div>
        `);
    }

    // Load sample data (fallback)
    function loadSampleData() {
        const sampleData = [
            {
                id: 1,
                title: 'The Power of Faith',
                speaker: 'Pastor John Doe',
                date: new Date(Date.now() - 7 * 86400000).toISOString(),
                description: 'Exploring the depths of faith and how it can move mountains in our lives.',
                audio_url: 'https://example.com/audio1.mp3',
                video_url: 'https://youtube.com/embed/example1',
                notes_url: 'https://example.com/notes1.pdf',
                featured: true
            },
            {
                id: 2,
                title: 'Walking in Love',
                speaker: 'Pastor Jane Smith',
                date: new Date(Date.now() - 14 * 86400000).toISOString(),
                description: 'Learning to walk in love towards one another as Christ loved us.',
                audio_url: 'https://example.com/audio2.mp3',
                featured: false
            },
            {
                id: 3,
                title: 'The Joy of Giving',
                speaker: 'Elder Michael Brown',
                date: new Date(Date.now() - 21 * 86400000).toISOString(),
                description: 'Discovering the blessings that come from a generous heart.',
                audio_url: 'https://example.com/audio3.mp3',
                notes_url: 'https://example.com/notes3.pdf',
                featured: true
            },
            {
                id: 4,
                title: 'Overcoming Trials',
                speaker: 'Pastor John Doe',
                date: new Date(Date.now() - 28 * 86400000).toISOString(),
                description: 'Finding strength and growth through life\'s challenges and difficulties.',
                audio_url: 'https://example.com/audio4.mp3',
                video_url: 'https://youtube.com/embed/example4',
                featured: false
            },
            {
                id: 5,
                title: 'The Holy Spirit Our Helper',
                speaker: 'Pastor Jane Smith',
                date: new Date(Date.now() - 35 * 86400000).toISOString(),
                description: 'Understanding the role of the Holy Spirit in our daily lives as believers.',
                audio_url: 'https://example.com/audio5.mp3',
                featured: true
            },
            {
                id: 6,
                title: 'Living in God\'s Purpose',
                speaker: 'Elder Michael Brown',
                date: new Date(Date.now() - 42 * 86400000).toISOString(),
                description: 'Discovering and walking in the unique purpose God has for each of us.',
                audio_url: 'https://example.com/audio6.mp3',
                notes_url: 'https://example.com/notes6.pdf',
                featured: false
            }
        ];
        
        renderSermons(sampleData);
    }
});
