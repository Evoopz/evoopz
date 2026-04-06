// Evoopz Default Theme JavaScript
(function() {
    'use strict';
    
    // Theme initialization
    document.addEventListener('DOMContentLoaded', function() {
        initializeTheme();
        initializeForms();
        initializeNavigation();
    });
    
    /**
     * Initialize theme functionality
     */
    function initializeTheme() {
        // Add responsive classes
        if (window.innerWidth < 768) {
            document.body.classList.add('mobile');
        }
        
        // Handle window resize
        window.addEventListener('resize', debounce(function() {
            if (window.innerWidth < 768) {
                document.body.classList.add('mobile');
            } else {
                document.body.classList.remove('mobile');
            }
        }, 250));
    }
    
    /**
     * Initialize form enhancements
     */
    function initializeForms() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(function(form) {
            // Add validation feedback
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    showFormErrors(form);
                }
            });
            
            // Add real-time validation
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(function(input) {
                input.addEventListener('blur', function() {
                    validateField(input);
                });
            });
        });
    }
    
    /**
     * Initialize navigation enhancements
     */
    function initializeNavigation() {
        // Mobile menu toggle
        const header = document.querySelector('.xoops-header');
        if (header) {
            const menuToggle = document.createElement('button');
            menuToggle.className = 'mobile-menu-toggle';
            menuToggle.innerHTML = '☰';
            menuToggle.setAttribute('aria-label', 'Toggle navigation menu');
            
            menuToggle.addEventListener('click', function() {
                const nav = document.querySelector('.main-nav');
                if (nav) {
                    nav.classList.toggle('mobile-open');
                }
            });
            
            header.querySelector('.container').insertBefore(menuToggle, header.querySelector('.user-menu'));
        }
    }
    
    /**
     * Show form validation errors
     */
    function showFormErrors(form) {
        const inputs = form.querySelectorAll(':invalid');
        
        inputs.forEach(function(input) {
            input.classList.add('error');
            
            // Add error message
            let message = input.validationMessage || 'This field is required';
            if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('error-message')) {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.textContent = message;
                input.parentNode.insertBefore(errorDiv, input.nextSibling);
            }
        });
    }
    
    /**
     * Validate individual field
     */
    function validateField(input) {
        input.classList.remove('error');
        
        // Remove existing error messages
        const nextSibling = input.nextElementSibling;
        if (nextSibling && nextSibling.classList.contains('error-message')) {
            nextSibling.remove();
        }
        
        // Basic validation
        if (input.hasAttribute('required') && !input.value.trim()) {
            input.classList.add('error');
        }
    }
    
    /**
     * Debounce function for performance
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction() {
            const context = this;
            const args = arguments;
            const later = function() {
                timeout = null;
                func.apply(context, args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    /**
     * AJAX helper for Evoopz
     */
    window.XoopsAjax = {
        post: function(url, data, callback) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', url, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            callback(null, response);
                        } catch (e) {
                            callback(e, null);
                        }
                    } else {
                        callback(new Error('Request failed with status: ' + xhr.status), null);
                    }
                }
            };
            
            const formData = new FormData();
            for (const key in data) {
                formData.append(key, data[key]);
            }
            
            xhr.send(formData);
        },
        
        get: function(url, callback) {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', url, true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            callback(null, response);
                        } catch (e) {
                            callback(e, null);
                        }
                    } else {
                        callback(new Error('Request failed with status: ' + xhr.status), null);
                    }
                }
            };
            
            xhr.send();
        }
    };
    
})();
