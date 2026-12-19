// Attendance Management JavaScript for Teacher Dashboard

// Initialize attendance functionality
document.addEventListener('DOMContentLoaded', function() {
    initAttendanceToggle();
    initBulkActions();
    initSaveAttendance();
});

// Toggle switch functionality for attendance marking
function initAttendanceToggle() {
    const toggleSwitches = document.querySelectorAll('.toggle-switch input');
    toggleSwitches.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const statusSpan = this.closest('.status-toggle').querySelector('span');
            statusSpan.textContent = this.checked ? 'Present' : 'Absent';
            statusSpan.className = this.checked ? 'status-present' : 'status-absent';
        });
    });
}

// Bulk actions for marking all present or absent
function initBulkActions() {
    const markAllPresentBtn = document.querySelector('.bulk-actions .btn:nth-child(2)');
    const markAllAbsentBtn = document.querySelector('.bulk-actions .btn:nth-child(3)');
    
    if (markAllPresentBtn) {
        markAllPresentBtn.addEventListener('click', function() {
            setAllAttendance(true);
        });
    }
    
    if (markAllAbsentBtn) {
        markAllAbsentBtn.addEventListener('click', function() {
            setAllAttendance(false);
        });
    }
}

// Set all attendance to present or absent
function setAllAttendance(isPresent) {
    const toggleSwitches = document.querySelectorAll('.toggle-switch input');
    toggleSwitches.forEach(checkbox => {
        checkbox.checked = isPresent;
        // Trigger the change event to update the UI
        checkbox.dispatchEvent(new Event('change'));
    });
}

// Save attendance functionality
function initSaveAttendance() {
    const saveBtn = document.querySelector('.actions .btn.save-btn');
    if (saveBtn) {
        saveBtn.addEventListener('click', saveAttendance);
    }
}

// Save attendance data
function saveAttendance() {
    // Collect attendance data
    const attendanceData = {};
    const toggleSwitches = document.querySelectorAll('.toggle-switch input');
    
    toggleSwitches.forEach(checkbox => {
        const studentId = checkbox.closest('tr').querySelector('td:first-child').textContent;
        attendanceData[studentId] = checkbox.checked ? 'Present' : 'Absent';
    });
    
    // Get form data
    const classId = document.getElementById('class').value;
    const subjectId = document.getElementById('subject').value;
    const date = document.getElementById('date').value;
    
    // Validate required fields
    if (!classId || !subjectId || !date) {
        showAlert('warning', 'Please select class, subject, and date');
        return;
    }
    
    // Prepare data for submission
    const formData = new FormData();
    formData.append('class_id', classId);
    formData.append('subject_id', subjectId);
    formData.append('date', date);
    formData.append('attendance', JSON.stringify(attendanceData));
    
    // Show loading state
    const saveBtn = document.querySelector('.actions .btn.save-btn');
    const originalText = saveBtn.innerHTML;
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    // Send data to server
    fetch('../backend/save_attendance.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message || 'Attendance saved successfully');
        } else {
            showAlert('danger', data.message || 'Error saving attendance');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'An unexpected error occurred while saving attendance');
    })
    .finally(() => {
        // Restore button state
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalText;
    });
}

// Export functions for global use
window.initAttendanceToggle = initAttendanceToggle;
window.initBulkActions = initBulkActions;
window.initSaveAttendance = initSaveAttendance;