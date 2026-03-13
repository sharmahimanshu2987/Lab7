// Theme toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const themeToggleBtn = document.getElementById('themeToggleBtn');
    const body = document.body;
    
    // Check for saved theme preference or default to dark mode
    const currentTheme = localStorage.getItem('theme') || 'dark';
    
    // Apply the saved theme
    if (currentTheme === 'light') {
        body.classList.add('light-mode');
        themeToggleBtn.classList.add('light-active');
    } else {
        body.classList.remove('light-mode');
        themeToggleBtn.classList.add('dark-active');
    }
    
    // Theme toggle event listener
    themeToggleBtn.addEventListener('click', function() {
        if (body.classList.contains('light-mode')) {
            body.classList.remove('light-mode');
            this.classList.remove('light-active');
            this.classList.add('dark-active');
            localStorage.setItem('theme', 'dark');
        } else {
            body.classList.add('light-mode');
            this.classList.remove('dark-active');
            this.classList.add('light-active');
            localStorage.setItem('theme', 'light');
        }
    });
    
    // Search functionality
    const searchInput = document.querySelector('.form-control');
    const searchButton = document.querySelector('.btn-outline-secondary');
    
    searchButton.addEventListener('click', function() {
        performSearch();
    });
    
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    });
    
    function performSearch() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        if (searchTerm) {
            console.log('Searching for:', searchTerm);
            // In a real application, this would filter the cards or make an API call
            // For now, we'll just highlight matching cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                const title = card.querySelector('.card-title').textContent.toLowerCase();
                const text = card.querySelector('.card-text').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || text.includes(searchTerm)) {
                    card.style.border = '2px solid #007bff';
                    setTimeout(() => {
                        card.style.border = '';
                    }, 2000);
                }
            });
        }
    }
    
    // Navigation active state management
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all links
            navLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            // Store the active navigation item
            localStorage.setItem('activeNav', this.textContent);
        });
    });
    
    // Restore active navigation state
    const activeNav = localStorage.getItem('activeNav');
    if (activeNav) {
        navLinks.forEach(link => {
            if (link.textContent === activeNav) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }
    
    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
});
