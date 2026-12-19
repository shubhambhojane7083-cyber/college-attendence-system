// Reports Management JavaScript for Admin Dashboard

// Initialize reports functionality
document.addEventListener('DOMContentLoaded', function() {
    initReportFilters();
    initExportButtons();
    loadReportData();
});

// Initialize report filters
function initReportFilters() {
    const generateBtn = document.querySelector('.filter-section .btn');
    if (generateBtn) {
        generateBtn.addEventListener('click', loadReportData);
    }
    
    // Initialize date pickers with default values
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    
    const dateFromInput = document.getElementById('dateFrom');
    const dateToInput = document.getElementById('dateTo');
    
    if (dateFromInput && !dateFromInput.value) {
        dateFromInput.value = firstDay.toISOString().split('T')[0];
    }
    
    if (dateToInput && !dateToInput.value) {
        dateToInput.value = lastDay.toISOString().split('T')[0];
    }
}

// Initialize export buttons
function initExportButtons() {
    const excelBtn = document.querySelector('.export-btn.excel-btn');
    const pdfBtn = document.querySelector('.export-btn.pdf-btn');
    
    if (excelBtn) {
        excelBtn.addEventListener('click', function() {
            exportReport('excel');
        });
    }
    
    if (pdfBtn) {
        pdfBtn.addEventListener('click', function() {
            exportReport('pdf');
        });
    }
}

// Load report data
function loadReportData() {
    const reportType = document.getElementById('reportType').value;
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    const classId = document.getElementById('class').value;
    
    // Show loading state
    const tableContainer = document.querySelector('.reports-table');
    if (tableContainer) {
        tableContainer.innerHTML = '<p>Loading report data...</p>';
    }
    
    // Prepare query parameters
    const params = new URLSearchParams({
        report_type: reportType,
        date_from: dateFrom,
        date_to: dateTo,
        class_id: classId
    });
    
    // Fetch report data
    fetch(`../backend/admin_report.php?${params}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            renderReportData(data);
        } else {
            showAlert('danger', data.message || 'Error loading report data');
            if (tableContainer) {
                tableContainer.innerHTML = '<p>Error loading report data</p>';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'An unexpected error occurred while loading report data');
        if (tableContainer) {
            tableContainer.innerHTML = '<p>Error loading report data</p>';
        }
    });
}

// Render report data
function renderReportData(data) {
    const tableContainer = document.querySelector('.reports-table');
    if (!tableContainer) return;
    
    if (data.report_type === 'overall') {
        renderOverallReport(data);
    } else if (data.report_type === 'student_wise') {
        renderStudentWiseReport(data);
    }
}

// Render overall report
function renderOverallReport(data) {
    const tableContainer = document.querySelector('.reports-table');
    if (!tableContainer) return;
    
    let html = `
        <h3 style="margin-bottom: 20px; color: #1a2a6c;">Overall Attendance Report</h3>
        <p><strong>Date Range:</strong> ${data.date_range.from} to ${data.date_range.to}</p>
        <table>
            <thead>
                <tr>
                    <th>Metric</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total Students</td>
                    <td>${data.overall_stats.total_students || 0}</td>
                </tr>
                <tr>
                    <td>Total Records</td>
                    <td>${data.overall_stats.total_records || 0}</td>
                </tr>
                <tr>
                    <td>Total Present</td>
                    <td>${data.overall_stats.total_present || 0}</td>
                </tr>
                <tr>
                    <td>Total Absent</td>
                    <td>${data.overall_stats.total_absent || 0}</td>
                </tr>
                <tr>
                    <td>Overall Percentage</td>
                    <td>${data.overall_stats.overall_percentage || 0}%</td>
                </tr>
            </tbody>
        </table>
    `;
    
    tableContainer.innerHTML = html;
}

// Render student-wise report
function renderStudentWiseReport(data) {
    const tableContainer = document.querySelector('.reports-table');
    if (!tableContainer) return;
    
    let html = `
        <h3 style="margin-bottom: 20px; color: #1a2a6c;">Student-wise Attendance Report</h3>
        <p><strong>Date Range:</strong> ${data.date_range.from} to ${data.date_range.to}</p>
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Total Days</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    if (data.student_stats && data.student_stats.length > 0) {
        data.student_stats.forEach(student => {
            html += `
                <tr>
                    <td>${student.student_id}</td>
                    <td>${student.name}</td>
                    <td>${student.class_name}</td>
                    <td>${student.total_days || 0}</td>
                    <td>${student.present_days || 0}</td>
                    <td>${student.absent_days || 0}</td>
                    <td>${student.percentage || 0}%</td>
                </tr>
            `;
        });
    } else {
        html += `<tr><td colspan="7">No data available</td></tr>`;
    }
    
    html += `
            </tbody>
        </table>
    `;
    
    tableContainer.innerHTML = html;
}

// Export report
function exportReport(format) {
    const reportType = document.getElementById('reportType').value;
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    const classId = document.getElementById('class').value;
    
    // Prepare query parameters
    const params = new URLSearchParams({
        report_type: reportType,
        date_from: dateFrom,
        date_to: dateTo,
        class_id: classId,
        export: format
    });
    
    // Redirect to export endpoint
    window.location.href = `../backend/export_report.php?${params}`;
    
    showAlert('info', `Generating ${format.toUpperCase()} report...`);
}

// Export functions for global use
window.initReportFilters = initReportFilters;
window.initExportButtons = initExportButtons;
window.loadReportData = loadReportData;
window.exportReport = exportReport;