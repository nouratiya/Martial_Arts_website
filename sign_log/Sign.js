document.addEventListener('DOMContentLoaded', function() {
// Password (signup )
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        const strengthMeter = document.querySelector('.password-strength-meter');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            if (/[^A-Za-z0-9]/.test(password)) strength += 25;
            
            strengthMeter.style.width = strength + '%';
            
            if (strength < 50) {
                strengthMeter.style.background = 'var(--danger-color)';
            } else if (strength < 75) {
                strengthMeter.style.background = 'var(--warning-color)';
            } else {
                strengthMeter.style.background = 'var(--success-color)';
            }
        });
    }
    
// validation 
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = this.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error-field');
                    
                    setTimeout(() => {
                        field.classList.remove('error-field');
                    }, 500);
                }
                
// Email (signup)
                if (field.type === 'email') {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(field.value)) {
                        isValid = false;
                        field.classList.add('error-field');
                        
                        setTimeout(() => {
                            field.classList.remove('error-field');
                        }, 500);
                    }
                }
            });
            
// Terms checkbox (signup)
            const termsCheckbox = document.getElementById('terms');
            if (termsCheckbox && !termsCheckbox.checked) {
                isValid = false;
                alert('Please agree to the Terms & Conditions');
            }
            
            if (!isValid) {
                e.preventDefault();
                return false;
            }
            
// Show loading 
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.classList.add('loading');
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            }
        });
    });
    
 // Date of birth (signup)
    const dobInput = document.getElementById('dob');
    if (dobInput) {
        dobInput.addEventListener('change', function() {
            const dob = new Date(this.value);
            const today = new Date();
            const age = today.getFullYear() - dob.getFullYear();
            const monthDiff = today.getMonth() - dob.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                age--;
            }
            
            if (age < 16) {
                alert('You must be at least 16 years old to sign up');
                this.value = '';
            }
        });
    }
    
// Terms modal (signup)
    const termsLink = document.querySelector('.terms-link');
    if (termsLink) {
        termsLink.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Terms & Conditions: \n\n1. You must be at least 16 years old\n2. Follow gym rules and regulations\n3. Respect other members and instructors\n4. Cancel membership with 30 days notice\n5. No refunds for unused sessions');
        });
    }
});