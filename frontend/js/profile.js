// Profile Management JavaScript

// Initialize profile functionality
document.addEventListener('DOMContentLoaded', function() {
    initProfileForm();
});

// Initialize profile form
function initProfileForm() {
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', updateProfile);
    }
    
    // Cancel button functionality
    const cancelBtn = document.querySelector('.cancel-btn');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to cancel? All changes will be lost.')) {
                // Reset form to original values
                profileForm.reset();
            }
        });
    }
}

// Update profile
function updateProfile(e) {
    e.preventDefault();
    
    const form = e.target;
    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    // Show loading state
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    // Collect form data
    const formData = new FormData(form);
    
    // Send AJAX request
    fetch('../backend/update_profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message || 'Profile updated successfully');
        } else {
            showAlert('danger', data.message || 'Error updating profile');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'An unexpected error occurred while updating profile');
    })
    .finally(() => {
        // Restore button state
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    });
}

// Export functions for global use
window.initProfileForm = initProfileForm;
window.updateProfile = updateProfile;