
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('.announcement-form');
        
        form.addEventListener('submit', function(e) {
            let valid = true;
            
            document.querySelectorAll('.error-message').forEach(el => el.remove());
            
            const title = document.getElementById('title');
            if (!title.value.trim()) {
                showError(title, 'Title is required');
                valid = false;
            }
            
            const content = document.getElementById('content');
            if (!content.value.trim()) {
                showError(content, 'Content is required');
                valid = false;
            }
            
            if (!valid) {
                e.preventDefault();
            }
        });
        
        function showError(input, message) {
            const error = document.createElement('div');
            error.className = 'error-message';
            error.textContent = message;
            error.style.color = '#d32f2f';
            error.style.marginTop = '5px';
            error.style.fontSize = '14px';
            input.parentNode.appendChild(error);
        }
    });