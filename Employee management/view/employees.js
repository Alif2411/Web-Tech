document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const designationSelect = document.getElementById('designation');
    const employeeCards = document.querySelectorAll('.employee-card');
    
    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const designation = designationSelect.value.toLowerCase();
        
        employeeCards.forEach(card => {
            const name = card.querySelector('.employee-name').textContent.toLowerCase();
            const desig = card.querySelector('.employee-designation').textContent.toLowerCase();
            const phone = card.querySelector('.employee-phone')?.textContent.toLowerCase() || '';
            const email = card.querySelector('.employee-email')?.textContent.toLowerCase() || '';
            
            const matchesSearch = searchTerm === '' || 
                name.includes(searchTerm) || 
                desig.includes(searchTerm) ||
                phone.includes(searchTerm) ||
                email.includes(searchTerm);
                
            const matchesDesignation = designation === '' || desig.includes(designation);
            
            if (matchesSearch && matchesDesignation) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    searchInput.addEventListener('input', applyFilters);
    designationSelect.addEventListener('change', applyFilters);
    
    // Apply filters on page load if any filters are set
    if (searchInput.value || designationSelect.value) {
        applyFilters();
    }
});