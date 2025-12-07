// PAUD AN-NUR System JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Checkbox group validation - ensure only one checkbox is selected per row per semester
    document.querySelectorAll('.development-table input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const name = this.name;
            const parts = name.split('[');
            const bagian = parts[1].replace(']', '');
            const no = parts[2].replace(']', '');
            const semester = parts[3].replace(']', '');
            
            // Get all checkboxes in the same row and semester
            const selector = `input[name^="perkembangan[${bagian}][${no}][${semester}]"]`;
            const allCheckboxes = document.querySelectorAll(selector);
            
            if (this.checked) {
                // Uncheck others in the same row and semester
                allCheckboxes.forEach(cb => {
                    if (cb !== this) {
                        cb.checked = false;
                    }
                });
            }
        });
    });

    // Auto-calculate age from birth date
    const birthDateInputs = document.querySelectorAll('input[name="tanggal_lahir"]');
    birthDateInputs.forEach(input => {
        input.addEventListener('change', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            // Auto-select kelompok umur based on age
            const kelompokSelect = document.querySelector('select[name="kelompok_umur"]');
            if (kelompokSelect && age >= 2 && age <= 6) {
                let kelompok = '';
                if (age >= 2 && age < 3) kelompok = '2-3';
                else if (age >= 3 && age < 4) kelompok = '3-4';
                else if (age >= 4 && age < 5) kelompok = '4-5';
                else if (age >= 5 && age <= 6) kelompok = '5-6';
                
                kelompokSelect.value = kelompok;
            }
        });
    });

    // Print functionality
    window.printRaport = function(button) {
        const card = button.closest('.card');
        const printContent = card.innerHTML;
        const originalContent = document.body.innerHTML;
        
        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
        window.location.reload();
    };

    // Export table to CSV
    window.exportToCSV = function(tableId, filename) {
        const table = document.getElementById(tableId);
        const rows = table.querySelectorAll('tr');
        let csv = [];
        
        for (let i = 0; i < rows.length; i++) {
            const row = [], cols = rows[i].querySelectorAll('td, th');
            
            for (let j = 0; j < cols.length; j++) {
                // Clean and escape data
                let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, '').replace(/(\s\s)/gm, ' ');
                data = data.replace(/"/g, '""');
                row.push('"' + data + '"');
            }
            
            csv.push(row.join(','));
        }
        
        // Download CSV file
        const csvString = csv.join('\n');
        const blob = new Blob([csvString], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        
        a.setAttribute('hidden', '');
        a.setAttribute('href', url);
        a.setAttribute('download', filename + '.csv');
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    };

    // Auto-fill NISN when student is selected
    const studentSelects = document.querySelectorAll('select[name="siswa_id"]');
    studentSelects.forEach(select => {
        select.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const nisnMatch = selectedOption.textContent.match(/NISN: (\w+)/);
            if (nisnMatch) {
                const nisnDisplay = document.getElementById('nisn_display');
                if (nisnDisplay) {
                    nisnDisplay.value = nisnMatch[1];
                }
            }
        });
    });
});

// Dynamic form rows for ekstrakurikuler
let rowCount = 1;
function addRow() {
    const table = document.getElementById('ekstrakurikulerTable').getElementsByTagName('tbody')[0];
    const newRow = table.insertRow();
    rowCount++;
    newRow.innerHTML = `
        <td>${rowCount}</td>
        <td><input type="text" name="ekstrakurikuler[${rowCount}][nama]" class="form-control"></td>
        <td><input type="text" name="ekstrakurikuler[${rowCount}][nilai]" class="form-control"></td>
        <td><input type="text" name="ekstrakurikuler[${rowCount}][keterangan]" class="form-control"></td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button></td>
    `;
}

function removeRow(button) {
    const row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);
    // Update row numbers
    const rows = document.getElementById('ekstrakurikulerTable').getElementsByTagName('tbody')[0].rows;
    for (let i = 0; i < rows.length; i++) {
        rows[i].cells[0].innerText = i + 1;
    }
    rowCount = rows.length;
}

// Confirm before delete
function confirmDelete(message = 'Yakin ingin menghapus?') {
    return confirm(message);
}

// Show loading spinner
function showLoading() {
    const spinner = document.createElement('div');
    spinner.className = 'loading-spinner';
    spinner.innerHTML = `
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    `;
    spinner.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    `;
    document.body.appendChild(spinner);
}

// Hide loading spinner
function hideLoading() {
    const spinner = document.querySelector('.loading-spinner');
    if (spinner) {
        spinner.remove();
    }
}