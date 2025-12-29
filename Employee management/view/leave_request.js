
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('leave-request-form');
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');
    
    // Set min date to today
    const today = new Date().toISOString().split('T')[0];
    startDateInput.min = today;
    endDateInput.min = today;
    
    // Update end date min when start date changes
    startDateInput.addEventListener('change', function() {
        endDateInput.min = this.value;
        
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
    });
    
    // Form validation
    form.addEventListener('submit', function(e) {
        let valid = true;
        
        document.querySelectorAll('.error-message').forEach(el => el.remove());
        
        const leaveType = document.getElementById('leaveType');
        if (!leaveType.value) {
            showError(leaveType, 'Please select a leave type');
            valid = false;
        }
        
        if (!startDateInput.value) {
            showError(startDateInput, 'Please select a start date');
            valid = false;
        }
        
        if (!endDateInput.value) {
            showError(endDateInput, 'Please select an end date');
            valid = false;
        }
        
        if (startDateInput.value && endDateInput.value && startDateInput.value > endDateInput.value) {
            showError(endDateInput, 'End date must be after start date');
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