// Student Report JavaScript for Student Dashboard

// Initialize student report functionality
document.addEventListener('DOMContentLoaded', function() {
    loadStudentReport();
});

// Load student report data
function loadStudentReport() {
    // Show loading state
    const reportContainer = document.querySelector('.dashboard-content');
    if (reportContainer) {
        // We'll update specific sections rather than the entire container
    }
    
    // Fetch student report data
    fetch('../backend/student_report.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            renderStudentReport(data);
        } else {
            showAlert('danger', data.message || 'Error loading report data');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'An unexpected error occurred while loading report data');
    });
}

// Render student report data
function renderStudentReport(data) {
    // Update subject-wise attendance
    renderSubjectAttendance(data.subjects);
    
    // Update recent attendance records
    renderRecentRecords(data.recent_records);
}

// Render subject-wise attendance
function renderSubjectAttendance(subjects) {
    const subjectCards = document.querySelectorAll('.stat-card');
    
    // For simplicity, we'll just update the first few cards
    subjects.forEach((subject, index) => {
        if (index < subjectCards.length) {
            const card = subjectCards[index];
            const percentageElement = card.querySelector('.attendance-percentage');
            const progressBar = card.querySelector('.progress-bar');
            const progressInfo = card.querySelector('.progress-info');
            const alertElement = card.querySelector('.alert');
            
            if (percentageElement) {
                percentageElement.textContent = subject.percentage + '%';
            }
            
            if (progressBar) {
                progressBar.style.width = subject.percentage + '%';
            }
            
            if (progressInfo) {
                progressInfo.innerHTML = `
                    <span>${subject.present_days || 0} Present</span>
                    <span>${subject.absent_days || 0} Absent</span>
                `;
            }
            
            // Show alert if attendance is low
            if (alertElement) {
                if (subject.percentage < 75) {
                    alertElement.style.display = 'flex';
                    alertElement.innerHTML = `
                        <i class="fas fa-exclamation-circle"></i>
                        <div>
                            <strong>Alert!</strong> Your attendance in ${subject.subject_name} is below 75%.
                        </div>
                    `;
                } else {
                    alertElement.style.display = 'none';
                }
            }
        }
    });
}

// Render recent attendance records
function renderRecentRecords(records) {
    const tableBody = document.querySelector('.attendance-table tbody');
    if (!tableBody) return;
    
    // Clear existing rows
    tableBody.innerHTML = '';
    
    // Add new rows
    records.forEach(record => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${formatDate(record.date)}</td>
            <td>${record.subject_name}</td>
            <td>${record.teacher_name}</td>
            <td class="${record.status === 'Present' ? 'status-present' : 'status-absent'}">${record.status}</td>
            <td>${record.remarks || '-'}</td>
        `;
        tableBody.appendChild(row);
    });
    
    // If no records, show a message
    if (records.length === 0) {
        const row = document.createElement('tr');
        row.innerHTML = `<td colspan="5">No attendance records found</td>`;
        tableBody.appendChild(row);
    }
}

// Format date for display
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

// Export functions for global use
window.loadStudentReport = loadStudentReport;
window.renderStudentReport = renderStudentReport;