// script.js - Simplified version
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            const icon = this.querySelector('i');
            if (icon.classList.contains('fa-bars')) {
                icon.classList.replace('fa-bars', 'fa-times');
            } else {
                icon.classList.replace('fa-times', 'fa-bars');
            }
        });
    }
    
    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.navbar') && navMenu) {
            navMenu.classList.remove('active');
            if (mobileMenuBtn) {
                const icon = mobileMenuBtn.querySelector('i');
                if (icon) icon.classList.replace('fa-times', 'fa-bars');
            }
        }
    });
    
    
    // Highlight Current Class
    function highlightCurrentClass() {
        const now = new Date();
        const currentHour = now.getHours();
        const classItems = document.querySelectorAll('.class-item');
        
        classItems.forEach(item => {
            const timeText = item.querySelector('.class-time').textContent;
            const classHour = parseInt(timeText.split(':')[0]);
            
            if (classHour === currentHour) {
                item.style.background = '#ff9800';
                item.style.color = 'white';
            }
        });
    }
    
    // Update Greeting
    function updateGreeting() {
        const welcomeMessage = document.querySelector('.welcome-message p');
        if (welcomeMessage) {
            const hour = new Date().getHours();
            let greeting = 'Good ';
            
            if (hour < 12) greeting += 'Morning';
            else if (hour < 18) greeting += 'Afternoon';
            else greeting += 'Evening';
            
            const text = welcomeMessage.textContent;
            welcomeMessage.textContent = text.replace('Welcome back', greeting);
        }
    }
    
    // Smooth Scroll for Anchor Links
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                window.scrollTo({
                    top: target.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Initialize functions
    highlightCurrentClass();
    updateGreeting();
    
    // Simple image fade-in
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        img.addEventListener('load', function() {
            this.style.opacity = '1';
        });
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.5s';
    });
});