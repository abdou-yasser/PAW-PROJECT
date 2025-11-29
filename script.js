function calculateStudent(row) {
    let abs = 0, part = 0;
    for (let i = 1; i <= 6; i++) {
        if (!row.querySelector(`.present[data-session="${i}"]`).checked) abs++;
        if (row.querySelector(`.participate[data-session="${i}"]`).checked) part++;
    }
    row.querySelector('.absences').textContent = abs + ' Abs';
    row.querySelector('.participation').textContent = part + ' Par';
    row.classList.remove('row-green', 'row-yellow', 'row-red');
    if (abs < 3) row.classList.add('row-green');
    else if (abs <= 4) row.classList.add('row-yellow');
    else row.classList.add('row-red');
    const msg = row.querySelector('.message');
    if (part < 3) {
        msg.textContent = 'Excluded – too many absences – You need to participate more';
    } else if (abs < 3) {
        msg.textContent = 'Good attendance - Excellent participation';
    } else if (abs <= 4) {
        msg.textContent = 'Warning - attendance low - You need to participate more';
    } else {
        msg.textContent = 'Excluded - too many absences - You need to participate more';
    }
}

function showError(fieldId, message) {
    document.getElementById(fieldId + 'Error').textContent = message;
}

function validateForm() {
    let valid = true;
    const id = document.getElementById('id').value.trim();
    const lname = document.getElementById('lname').value.trim();
    const fname = document.getElementById('fname').value.trim();
    const email = document.getElementById('email').value.trim();
    
    if (!id || !/^\d+$/.test(id)) {
        showError('id', 'Student ID must contain only numbers');
        valid = false;
    } else showError('id', '');
    
    if (!lname || !/^[a-zA-Z]+$/.test(lname)) {
        showError('lname', 'Last Name must contain only letters');
        valid = false;
    } else showError('lname', '');
    
    if (!fname || !/^[a-zA-Z]+$/.test(fname)) {
        showError('fname', 'First Name must contain only letters');
        valid = false;
    } else showError('fname', '');
    
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showError('email', 'Email must be in valid format (e.g., name@example.com)');
        valid = false;
    } else showError('email', '');
    
    return valid;
}

function addStudentToTable(id, lname, fname, email) {
    const table = document.getElementById('attendanceTable');
    const existingRows = document.querySelectorAll('#attendanceTable tr[data-student]');
    const newStudentId = existingRows.length + 1;
    
    const newRow = document.createElement('tr');
    newRow.setAttribute('data-student', newStudentId);
    
    // Create Last Name and First Name cells
    const lnameCell = document.createElement('td');
    lnameCell.textContent = lname;
    newRow.appendChild(lnameCell);
    
    const fnameCell = document.createElement('td');
    fnameCell.textContent = fname;
    newRow.appendChild(fnameCell);
    
    // Create checkboxes for 6 sessions
    for (let i = 1; i <= 6; i++) {
        const presentCell = document.createElement('td');
        const presentCheckbox = document.createElement('input');
        presentCheckbox.type = 'checkbox';
        presentCheckbox.className = 'present';
        presentCheckbox.setAttribute('data-session', i);
        presentCell.appendChild(presentCheckbox);
        newRow.appendChild(presentCell);
        
        const participateCell = document.createElement('td');
        const participateCheckbox = document.createElement('input');
        participateCheckbox.type = 'checkbox';
        participateCheckbox.className = 'participate';
        participateCheckbox.setAttribute('data-session', i);
        participateCell.appendChild(participateCheckbox);
        newRow.appendChild(participateCell);
    }
    
    // Create Absences, Participation, and Message cells
    const absencesCell = document.createElement('td');
    absencesCell.className = 'absences';
    absencesCell.textContent = '0';
    newRow.appendChild(absencesCell);
    
    const participationCell = document.createElement('td');
    participationCell.className = 'participation';
    participationCell.textContent = '0';
    newRow.appendChild(participationCell);
    
    const messageCell = document.createElement('td');
    messageCell.className = 'message';
    newRow.appendChild(messageCell);
    
    // Insert the new row before the closing table tag (after the last student row)
    const tbody = table.querySelector('tbody') || table;
    tbody.appendChild(newRow);
    
    // Add event listeners to the new checkboxes
    newRow.querySelectorAll('input[type="checkbox"]').forEach(cb => {
        cb.addEventListener('change', () => calculateStudent(newRow));
    });
    
    // Calculate initial values for the new student
    calculateStudent(newRow);
    
    // Setup jQuery interactions for the new row (Exercise 5)
    if (typeof $ !== 'undefined') {
        $(newRow).on('mouseenter', function() {
            if (!$(this).hasClass('excellent-highlight')) {
                $(this).css('background-color', '#e0e0e0');
            }
        }).on('mouseleave', function() {
            if (!$(this).hasClass('excellent-highlight')) {
                $(this).css('background-color', '');
            }
        });
        
        $(newRow).on('click', function(e) {
            // Don't trigger if clicking on a checkbox
            if ($(e.target).is('input[type="checkbox"]')) {
                return;
            }
            
            const row = this;
            const lname = $(row).find('td:first').text();
            const fname = $(row).find('td:eq(1)').text();
            const absencesText = $(row).find('.absences').text();
            const absences = parseInt(absencesText) || 0;
            
            alert(`Student: ${fname} ${lname}\nAbsences: ${absences}`);
        });
    }
}

// Exercise 4: Show Report functionality with Donut Chart
function showReport() {
    const students = document.querySelectorAll('#attendanceTable tr[data-student]');
    let totalStudents = students.length;
    let presentStudents = 0;
    let participatedStudents = 0;
    
    students.forEach(row => {
        let isPresent = false;
        let hasParticipated = false;
        
        for (let i = 1; i <= 6; i++) {
            const presentCheckbox = row.querySelector(`.present[data-session="${i}"]`);
            const participateCheckbox = row.querySelector(`.participate[data-session="${i}"]`);
            
            if (presentCheckbox && presentCheckbox.checked) {
                isPresent = true;
            }
            if (participateCheckbox && participateCheckbox.checked) {
                hasParticipated = true;
            }
        }
        
        if (isPresent) presentStudents++;
        if (hasParticipated) participatedStudents++;
    });
    
    // Update chart values
    document.getElementById('totalStudentsValue').textContent = totalStudents;
    document.getElementById('presentStudentsValue').textContent = presentStudents;
    document.getElementById('participatedStudentsValue').textContent = participatedStudents;
    
    // Calculate donut chart segments
    // Circumference of the circle (2 * PI * radius = 2 * PI * 80 ≈ 502)
    const circumference = 2 * Math.PI * 80;
    
    // Total Students Donut - always 100% (full circle)
    const totalArc = circumference;
    document.getElementById('totalDonut').setAttribute('stroke-dasharray', `${totalArc} 0`);
    
    // Present Students Donut - percentage of total
    let presentPercent = totalStudents > 0 ? (presentStudents / totalStudents) * 100 : 0;
    const presentArc = (presentPercent / 100) * circumference;
    document.getElementById('presentDonut').setAttribute('stroke-dasharray', `${presentArc} ${circumference - presentArc}`);
    
    // Participated Students Donut - percentage of total
    let participatedPercent = totalStudents > 0 ? (participatedStudents / totalStudents) * 100 : 0;
    const participatedArc = (participatedPercent / 100) * circumference;
    document.getElementById('participatedDonut').setAttribute('stroke-dasharray', `${participatedArc} ${circumference - participatedArc}`);
    
    // Toggle report section visibility
    const reportSection = document.getElementById('reportSection');
    if (reportSection.style.display === 'block') {
        reportSection.style.display = 'none';
    } else {
        reportSection.style.display = 'block';
    }
}

// Exercise 5: jQuery hover and click effects
function setupRowInteractions() {
    $(document).ready(function() {
        // Remove existing handlers to avoid duplicates
        $('#attendanceTable tr[data-student]').off('mouseenter mouseleave click');
        
        // Hover effect
        $('#attendanceTable tr[data-student]').on('mouseenter', function() {
            if (!$(this).hasClass('excellent-highlight')) {
                $(this).css('background-color', '#e0e0e0');
            }
        }).on('mouseleave', function() {
            if (!$(this).hasClass('excellent-highlight')) {
                $(this).css('background-color', '');
            }
        });
        
        // Click to show student info (but not when clicking on checkboxes)
        $('#attendanceTable tr[data-student]').on('click', function(e) {
            // Don't trigger if clicking on a checkbox or input
            if ($(e.target).is('input[type="checkbox"]')) {
                return;
            }
            
            const row = this;
            const lname = $(row).find('td:first').text();
            const fname = $(row).find('td:eq(1)').text();
            const absencesText = $(row).find('.absences').text();
            const absences = parseInt(absencesText) || 0;
            
            alert(`Student: ${fname} ${lname}\nAbsences: ${absences}`);
        });
    });
}

// Exercise 6: Highlight excellent students
function highlightExcellentStudents() {
    $(document).ready(function() {
        $('#attendanceTable tr[data-student]').each(function() {
            const row = this;
            let abs = 0;
            
            for (let i = 1; i <= 6; i++) {
                const presentCheckbox = row.querySelector(`.present[data-session="${i}"]`);
                if (presentCheckbox && !presentCheckbox.checked) {
                    abs++;
                }
            }
            
            if (abs < 3) {
                $(row).addClass('excellent-highlight');
                $(row).css('background-color', '#90EE90');
            }
        });
    });
}

// Exercise 6: Reset colors
function resetColors() {
    $(document).ready(function() {
        $('#attendanceTable tr[data-student]').each(function() {
            $(this).removeClass('excellent-highlight');
            $(this).css('background-color', '');
            // Recalculate to restore original colors
            calculateStudent(this);
        });
        // Re-setup interactions after reset
        setupRowInteractions();
    });
}

// Exercise 7: Search functionality
function searchByName() {
    $(document).ready(function() {
        const searchTerm = $('#searchInput').val().toLowerCase().trim();
        
        $('#attendanceTable tr[data-student]').each(function() {
            const row = $(this);
            const lname = row.find('td:first').text().toLowerCase();
            const fname = row.find('td:eq(1)').text().toLowerCase();
            const fullName = fname + ' ' + lname;
            
            if (searchTerm === '' || lname.includes(searchTerm) || fname.includes(searchTerm) || fullName.includes(searchTerm)) {
                row.show();
            } else {
                row.hide();
            }
        });
    });
}

// Exercise 7: Sort by Absences (Ascending)
function sortByAbsences() {
    $(document).ready(function() {
        const rows = $('#attendanceTable tr[data-student]').detach().toArray();
        
        rows.sort(function(a, b) {
            const absTextA = $(a).find('.absences').text();
            const absTextB = $(b).find('.absences').text();
            const absA = parseInt(absTextA) || 0;
            const absB = parseInt(absTextB) || 0;
            return absA - absB; // Ascending order
        });
        
        // Re-append sorted rows after the header rows
        const table = $('#attendanceTable');
        rows.forEach(function(row) {
            table.append(row);
        });
        
        // Update sort status message
        updateSortStatus('absences', 'ascending');
        
        // Re-setup interactions after sorting
        setupRowInteractions();
    });
}

// Exercise 7: Sort by Participation (Descending)
function sortByParticipation() {
    $(document).ready(function() {
        const rows = $('#attendanceTable tr[data-student]').detach().toArray();
        
        rows.sort(function(a, b) {
            const partTextA = $(a).find('.participation').text();
            const partTextB = $(b).find('.participation').text();
            const partA = parseInt(partTextA) || 0;
            const partB = parseInt(partTextB) || 0;
            return partB - partA; // Descending order
        });
        
        // Re-append sorted rows after the header rows
        const table = $('#attendanceTable');
        rows.forEach(function(row) {
            table.append(row);
        });
        
        // Update sort status message
        updateSortStatus('participation', 'descending');
        
        // Re-setup interactions after sorting
        setupRowInteractions();
    });
}

// Exercise 7: Update sort status message
function updateSortStatus(criterion, order) {
    const message = `Currently sorted by ${criterion} (${order})`;
    document.getElementById('sortStatusMessage').textContent = message;
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('#attendanceTable tr[data-student]').forEach(r => calculateStudent(r));
    document.querySelectorAll('#attendanceTable input[type="checkbox"]').forEach(cb => {
        cb.addEventListener('change', () => calculateStudent(cb.closest('tr[data-student]')));
    });
    
    // Exercise 4: Show Report button
    document.getElementById('showReportBtn').addEventListener('click', showReport);
    
    // Exercise 6: Highlight Excellent Students button
    document.getElementById('highlightExcellentBtn').addEventListener('click', highlightExcellentStudents);
    
    // Exercise 6: Reset Colors button
    document.getElementById('resetColorsBtn').addEventListener('click', resetColors);
    
    // Exercise 7: Search functionality
    document.getElementById('searchInput').addEventListener('input', searchByName);
    
    // Exercise 7: Sort buttons
    document.getElementById('sortAbsencesBtn').addEventListener('click', sortByAbsences);
    document.getElementById('sortParticipationBtn').addEventListener('click', sortByParticipation);
    
    // Exercise 5: Setup row interactions with jQuery
    setupRowInteractions();
    
    document.getElementById('studentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        if (validateForm()) {
            const id = document.getElementById('id').value.trim();
            const lname = document.getElementById('lname').value.trim();
            const fname = document.getElementById('fname').value.trim();
            const email = document.getElementById('email').value.trim();
            
            addStudentToTable(id, lname, fname, email);
            
            // Show confirmation message
            alert(`Student "${fname} ${lname}" has been successfully added to the attendance table!`);
            
            // Clear the form
            document.getElementById('id').value = '';
            document.getElementById('lname').value = '';
            document.getElementById('fname').value = '';
            document.getElementById('email').value = '';
            
            // Clear error messages
            showError('id', '');
            showError('lname', '');
            showError('fname', '');
            showError('email', '');
        }
    });
});

