// Initialize feather icons
feather.replace();

// Global variables
let donationChart;
const ctx = document.getElementById('donationChart')?.getContext('2d');

// Single showSection function - fixed version
function showSection(sectionName) {
  // Hide all content sections
  const sections = document.querySelectorAll('.content-section');
  sections.forEach(section => {
    section.classList.add('hidden');
  });

  // Show the selected section
  const targetSection = document.getElementById(sectionName + '-section');
  if (targetSection) {
    targetSection.classList.remove('hidden');
  }

  // Update nav link active states
  const navLinks = document.querySelectorAll('.nav-link');
  navLinks.forEach(link => {
    link.classList.remove('active', 'text-blue-600', 'bg-blue-50');
    link.classList.add('text-gray-700');
  });

  // Find the clicked nav link and make it active
  const clickedLink = event?.target?.closest('.nav-link');
  if (clickedLink) {
    clickedLink.classList.add('active', 'text-blue-600', 'bg-blue-50');
    clickedLink.classList.remove('text-gray-700');
  }

  // Load manage users content dynamically
  if (sectionName === 'manage-users') {
    loadManageUsers();
  }
}

// Load manage users function
function loadManageUsers() {
  const container = document.getElementById('manage-users-container');
  if (!container) return;

  fetch('../ajax/load_manage_users.php')
    .then(response => {
      if (!response.ok) {
        throw new Error('Network response was not ok');
      }
      return response.text();
    })
    .then(html => {
      container.innerHTML = html;
      feather.replace(); // Re-initialize icons
    })
    .catch(error => {
      console.error('Error loading manage users:', error);
      container.innerHTML =
        '<div class="text-red-600 p-4">Failed to load Manage Users content. Please check if the file exists.</div>';
    });
}

// Sidebar toggle functionality
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  
  if (sidebar && overlay) {
    if (sidebar.classList.contains('-translate-x-full')) {
      sidebar.classList.remove('-translate-x-full');
      overlay.classList.remove('hidden');
    } else {
      sidebar.classList.add('-translate-x-full');
      overlay.classList.add('hidden');
    }
  }
}

// Enhanced donation data loading with error handling
async function loadDonationData(filter = 'week') {
  const spinner = document.getElementById('spinner');
  
  try {
    // Show spinner if it exists
    if (spinner) {
      spinner.classList.remove('hidden');
    }

    const response = await fetch(`../ajax/fetch_donations.php?filter=${filter}`);
    
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    const data = await response.json();
    
    // Validate data structure
    if (!Array.isArray(data)) {
      throw new Error('Invalid data format received');
    }

    const labels = data.map(item => item.date || 'Unknown');
    const amounts = data.map(item => parseFloat(item.total || 0));

    // Create gradient only if context exists
    let backgroundStyle = '#667eea';
    if (ctx) {
      const gradient = ctx.createLinearGradient(0, 0, 0, 400);
      gradient.addColorStop(0, 'rgba(102, 126, 234, 0.8)');
      gradient.addColorStop(1, 'rgba(118, 75, 162, 0.1)');
      backgroundStyle = gradient;
    }

    // Destroy existing chart
    if (donationChart) {
      donationChart.destroy();
    }

    // Create new chart only if context exists
    if (ctx) {
      donationChart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Donations (Ksh)',
            data: amounts,
            backgroundColor: backgroundStyle,
            borderColor: '#667eea',
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          animation: {
            duration: 2000,
            easing: 'easeOutQuart'
          },
          plugins: {
            legend: { 
              display: true,
              position: 'top'
            },
            title: {
              display: true,
              text: `Donations Overview - ${filter.charAt(0).toUpperCase() + filter.slice(1)}`
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: { 
                color: '#666',
                callback: function(value) {
                  return 'Ksh ' + value.toLocaleString();
                }
              },
              grid: { 
                color: 'rgba(0,0,0,0.1)', 
                drawBorder: false 
              }
            },
            x: {
              ticks: { color: '#666' },
              grid: { display: false }
            }
          }
        }
      });
    }

  } catch (error) {
    console.error('Error loading donation data:', error);
    
    // Show error message to user
    const chartContainer = document.getElementById('donationChart')?.parentElement;
    if (chartContainer) {
      const errorDiv = document.createElement('div');
      errorDiv.className = 'text-red-600 text-center p-4 bg-red-50 rounded-lg';
      errorDiv.innerHTML = `
        <i data-feather="alert-circle" class="inline-block w-5 h-5 mr-2"></i>
        Failed to load donation data: ${error.message}
      `;
      chartContainer.appendChild(errorDiv);
      feather.replace();
    }
  } finally {
    // Hide spinner
    if (spinner) {
      spinner.classList.add('hidden');
    }
  }
}

// Filter dropdown event listeners (only if elements exist)
function initializeFilterButtons() {
  const filterButtons = document.querySelectorAll('.filter-btn');
  filterButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const filter = btn.dataset.filter;
      if (filter) {
        loadDonationData(filter);
        
        // Update active button state
        filterButtons.forEach(b => b.classList.remove('active', 'bg-blue-500', 'text-white'));
        btn.classList.add('active', 'bg-blue-500', 'text-white');
      }
    });
  });
}

// Dark mode toggle (only if element exists)
function initializeDarkMode() {
  const darkToggle = document.getElementById('darkToggle');
  if (darkToggle) {
    darkToggle.addEventListener('click', () => {
      const html = document.documentElement;
      html.classList.toggle('dark');
      localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
      
      const icon = darkToggle.querySelector('i');
      if (icon) {
        icon.classList.add('transition-transform', 'duration-500');
        icon.classList.toggle('rotate-180');
        icon.dataset.feather = html.classList.contains('dark') ? 'sun' : 'moon';
        feather.replace();
      }
    });
  }

  // Auto-load theme
  if (localStorage.getItem('theme') === 'dark') {
    document.documentElement.classList.add('dark');
    const icon = document.querySelector('#darkToggle i');
    if (icon) {
      icon.dataset.feather = 'sun';
      feather.replace();
    }
  }
}

// Live notifications with error handling
function initializeLiveNotifications() {
  const notificationBadge = document.getElementById('notificationBadge');
  if (!notificationBadge) return;

  const updateNotifications = async () => {
    try {
      const response = await fetch('../ajax/fetch_donations.php');
      if (!response.ok) {
        throw new Error('Failed to fetch notifications');
      }
      
      const data = await response.json();
      if (Array.isArray(data)) {
        const total = data.reduce((acc, cur) => acc + parseFloat(cur.total || 0), 0);
        notificationBadge.innerText = `Ksh ${total.toLocaleString()}`;
      }
    } catch (error) {
      console.error('Error updating notifications:', error);
    }
  };

  // Update every 30 seconds (reduced frequency to avoid server overload)
  setInterval(updateNotifications, 30000);
}

// Initialize the original static chart (fallback)
function initializeStaticChart() {
  const staticCtx = document.getElementById('donationChart');
  if (!staticCtx || donationChart) return; // Don't create if dynamic chart exists

  try {
    const chart = new Chart(staticCtx, {
      type: 'line',
      data: {
        labels: <?php echo json_encode($labels ?? []); ?>,
        datasets: [{
          label: 'Donations (Ksh)',
          data: <?php echo json_encode($donationData ?? []); ?>,
          borderColor: 'rgb(59, 130, 246)',
          backgroundColor: 'rgba(59, 130, 246, 0.1)',
          tension: 0.1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
          },
          title: {
            display: true,
            text: 'Last 7 Days Donations'
          }
        }
      }
    });
  } catch (error) {
    console.error('Error initializing static chart:', error);
  }
}

// Initialize page when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  // Initialize feather icons
  feather.replace();
  
  // Initialize components that exist
  initializeFilterButtons();
  initializeDarkMode();
  initializeLiveNotifications();
  
  // Try to load dynamic donation data, fallback to static chart
  if (ctx) {
    loadDonationData().catch(() => {
      console.log('Dynamic chart failed, using static chart');
      initializeStaticChart();
    });
  } else {
    initializeStaticChart();
  }
});

// Window load event
window.addEventListener('load', () => {
  // Additional initialization if needed
  feather.replace();
});