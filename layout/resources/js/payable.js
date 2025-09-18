function loadVendorData() {
    fetch('php/vendor_data_api.php')
        .then(response => response.json())
        .then(data => {
            const tableBody = document.getElementById('records-table-body-vendor');
            tableBody.innerHTML = ''; // Clear existing data
            if (data.length > 0) {
                data.forEach(row => {
                    const newRow = document.createElement('tr');
                    // Add a data attribute to the row to store all vendor data
                    newRow.setAttribute('data-vendor', JSON.stringify(row));
                    newRow.innerHTML = `
                        <td>${row.Payable_Customer_ID}</td>
                        <td>${row.Company_Name || 'N/A'}</td>
                        <td>$${parseFloat(row.Amount).toFixed(2)}</td>
                        <td>${row.date_created}</td>
                        <td>${row.due_date}</td>
                        <td>${row.Status}</td>
                        <td class="actions-cell">
                            <button onclick="showModal('vendor', this)">Review</button>
                        </td>
                    `;
                    tableBody.appendChild(newRow);
                });
            } else {
                const noRecordsRow = document.createElement('tr');
                noRecordsRow.innerHTML = `<td colspan="7" class="text-center">No records found.</td>`;
                tableBody.appendChild(noRecordsRow);
            }
        })
        .catch(error => {
            console.error('Error fetching vendor data:', error);
            const tableBody = document.getElementById('records-table-body-vendor');
            tableBody.innerHTML = `<tr><td colspan="7" class="text-center text-red-500">Error loading data.</td></tr>`;
        });
}

// Call the function to load data when the page loads
window.onload = loadVendorData;

function showTab(tabName, element) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    // Remove active class from all buttons
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active');
    });
    
    // Show the selected tab content and add active class to the clicked button
    document.getElementById(tabName + '-tab').classList.add('active');
    element.classList.add('active');

    // Update the dashboard title based on the selected tab
    const dashboardTitle = document.getElementById('dashboard-title');
    const companyFilterContainer = document.getElementById('company-filter-container');


    // Title ng Dashboard
    if (tabName === 'employee') {
        dashboardTitle.textContent = "Payable Dashboard: Employee Only";
    } else if (tabName === 'vendor') {
        dashboardTitle.textContent = "Payable Dashboard: Supplier Only";
        loadVendorData(); // Load data pag na click yung button na vendor
    }
}

function showModal(type, button) {
    if (type === 'vendor') {
        const row = button.closest('tr');
        const vendorData = JSON.parse(row.getAttribute('data-vendor'));
        
        // Populate the modal with the vendor's information
        const modal = document.getElementById('vendor-modal');
        modal.querySelector('p:nth-child(1) strong').textContent = `Vendor Name: ${vendorData.First_Name || ''} ${vendorData.Last_Name || ''}`;
        modal.querySelector('p:nth-child(2) strong').textContent = `Company Name: ${vendorData.Company_Name || 'N/A'}`;
        modal.querySelector('p:nth-child(3) strong').textContent = `Contact number: ${vendorData.contact_number || 'N/A'}`;
        modal.querySelector('p:nth-child(4) strong').textContent = `Email: ${vendorData.Email || 'N/A'}`;
        modal.querySelector('p:nth-child(5) strong').textContent = `Company Address: ${vendorData.Address || 'N/A'}`;
        modal.querySelector('p:nth-child(6) strong').textContent = `Amount Requested: $${parseFloat(vendorData.Amount).toFixed(2)}`;
        modal.querySelector('p:nth-child(7) strong').textContent = `Time stamp: ${vendorData.date_created}`;
        modal.querySelector('p:nth-child(8) strong').textContent = `Due date: ${vendorData.due_date}`;
        modal.querySelector('p:nth-child(9) strong').textContent = `Payment Method: ${vendorData.Payment_Method || 'N/A'}`;
        modal.querySelector('p:nth-child(10) strong').textContent = `Priority: ${vendorData.Status}`;

        // Show the modal
        modal.classList.add('is-visible');
    } else {
        document.getElementById(type + '-modal').classList.add('is-visible');
    }
}

function hideModal(type) {
    document.getElementById(type + '-modal').classList.remove('is-visible');
}

function changeText(element, text) {
    element.querySelector('span').textContent = text;
}

function showFilterModal(tabType) {
    const companyFilterContainer = document.getElementById('company-filter-container');
    if (tabType === 'employee') {
        companyFilterContainer.classList.add('hidden');
    } else {
        companyFilterContainer.classList.remove('hidden');
    }
    document.getElementById('filter-modal').classList.remove('hidden');
}

function hideFilterModal() {
    document.getElementById('filter-modal').classList.add('hidden');
}

function applyFilter() {
    // Implement your filtering logic here.
    // Get the selected values from the dropdowns:
    const dateOrder = document.getElementById('date-filter').value;
    const timeOrder = document.getElementById('time-filter').value;
    const companyName = document.getElementById('company-filter').value;
    
    console.log('Applying filters:', { dateOrder, timeOrder, companyName });
    
    // After applying the filters, you would typically refresh the table data.
    // For now, we will just hide the modal.
    hideFilterModal();
}

function filterTable(tabName) {
    const searchInput = document.getElementById(tabName + '-search');
    const filter = searchInput.value.toLowerCase();
    const tableBody = document.getElementById('records-table-body-' + tabName);
    const rows = tableBody.getElementsByTagName('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        const cells = row.getElementsByTagName('td');
        let found = false;
        for (let j = 0; j < cells.length; j++) {
            const cellText = cells[j].textContent.toLowerCase();
            if (cellText.includes(filter)) {
                found = true;
                break;
            }
        }
        if (found) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
}