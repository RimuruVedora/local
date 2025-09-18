<?php
// Your existing PHP code for includes, if any.
// The main backend logic has been moved to a separate file.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payable Dashboard</title>
    <link rel="stylesheet" href="layout/resources/css/payable_table.css">
    <link rel="stylesheet" href="layout/resources/css/payable_modal.css">
</head>
<body>

<?php include 'layout/sidebar.php'; ?>
<script src="layout/resources/js/sidebar.js"></script>

<main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 transition-slow mx-auto w-full max-w-6xl">
    <header class="flex flex-col md:flex-row justify-between items-center pb-5 border-b border-gray-300 animate-fadeIn">
        <h1 id="dashboard-title" class="text-2xl font-bold text-[#191970]">Payable Dashboard: Employee Only</h1>
    </header>

    <section class="p-5">
        <div class="flex justify-center items-center">
            <div class="w-full max-w-4xl p-6 bg-white rounded-2xl shadow-xl border border-gray-200">
                <div class="tab-buttons">
                    <button class="tab-button active" onclick="showTab('employee', this)">Employee</button>
                    <button class="tab-button" onclick="showTab('vendor', this)">Vendor</button>
                </div>

                <div id="employee-tab" class="tab-content active">
                    <header class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
                        <div class="relative w-full sm:w-1/2">
                            <input type="text" id="employee-search" onkeyup="filterTable('employee')" placeholder="Search..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                        <button onclick="showFilterModal('employee')" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-xl font-semibold hover:bg-gray-300 transition-colors duration-200">
                            filter
                        </button>
                    </header>
                    <div class="overflow-x-auto shadow-lg rounded-xl">
                        <table class="table w-full">
                            <thead>
                                <tr class="bg-primary text-primary-content">
                                    <th>No#</th>
                                    <th>Name</th>
                                    <th>Requested Amount</th>
                                    <th>Time Stamp</th>
                                    <th>Due Date</th>
                                    <th>Priority</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="records-table-body-employee">
                                <tr>
                                    <td>1</td>
                                    <td>Jude Martin</td>
                                    <td>$500.00</td>
                                    <td>2025-08-26 10:00 AM</td>
                                    <td>2025-09-01</td>
                                    <td>High</td>
                                    <td class="actions-cell">
                                        <button onclick="showModal('employee')">Review</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Hirano Kuro</td>
                                    <td>$500.00</td>
                                    <td>2025-08-26 10:00 AM</td>
                                    <td>2025-09-01</td>
                                    <td>High</td>
                                    <td class="actions-cell">
                                        <button onclick="showModal('employee')">Review</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Celherson</td>
                                    <td>₱1,000,000.00</td>
                                    <td>2025-08-26 10:00 AM</td>
                                    <td>2025-09-01</td>
                                    <td>High</td>
                                    <td class="actions-cell">
                                        <button onclick="showModal('employee')">Review</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="no-records-message-employee" class="text-center mt-8 text-gray-500 hidden">
                        <p>No records found. Please add a new record to get started.</p>
                    </div>
                </div>

                <div id="vendor-tab" class="tab-content">
                    <header class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
                        <div class="relative w-full sm:w-1/2">
                            <input type="text" id="vendor-search" onkeyup="filterTable('vendor')" placeholder="Search..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                        <button onclick="showFilterModal('vendor')" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-xl font-semibold hover:bg-gray-300 transition-colors duration-200">
                            filter
                        </button>
                    </header>
                    <div class="overflow-x-auto shadow-lg rounded-xl">
                        <table class="table w-full">
                            <thead>
                                <tr class="bg-primary text-primary-content">
                                    <th>ID</th>
                                    <th>Company Name</th>
                                    <th>Requested Amount</th>
                                    <th>Time Stamp</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="records-table-body-vendor">
                                </tbody>
                        </table>
                    </div>
                    <div id="no-records-message-vendor" class="text-center mt-8 text-gray-500 hidden">
                        <p>No records found. Please add a new record to get started.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<div id="employee-modal" class="modal-backdrop">
    <div class="modal-container">
        <button class="modal-close-btn" onclick="hideModal('employee')">&times;</button>
        <div class="modal-content">
            <div class="modal-header">
                <img src="layout/resources/images/sample.png" alt="Employee Image" class="modal-image">
            </div>
            <div class="modal-content-details">
                <p><strong>Employee Name</strong></p>
                <p><strong>Position</strong></p>
                <p><strong>Department</strong></p>
                <p><strong>Age</strong></p>
                <p><strong>Contact number</strong></p>
                <p><strong>Email</strong></p>
                <p><strong>Gender</strong></p>
                <p><strong>Amount Requested</strong></p>
                <p><strong>Time stamp</strong></p>
                <p><strong>Due date</strong></p>
                <p><strong>Payment Method</strong></p>
                <p><strong>Priority</strong></p>
            </div>
            <div class="pdf-uploaded-btn" onmouseover="changeText(this, 'Click to Download')" onmouseout="changeText(this, 'pdf uploaded')">
                <span>pdf uploaded</span>
            </div>
            <div class="modal-actions">
                <button class="approve-btn">approve</button>
                <button class="reject-btn">reject</button>
            </div>
        </div>
    </div>
</div>

<div id="vendor-modal" class="modal-backdrop">
    <div class="modal-container">
        <button class="modal-close-btn" onclick="hideModal('vendor')">&times;</button>
        <div class="modal-content">
            <div class="modal-header">
                <img src="layout/resources/images/sample.png" alt="Vendor Image" class="modal-image">
            </div>
            <div class="modal-content-details">
                <p><strong>Vendor Name</strong></p>
                <p><strong>Company Name</strong></p>
                <p><strong>Contact number</strong></p>
                <p><strong>Email</strong></p>
                <p><strong>Company Address</strong></p>
                <p><strong>Amount Requested</strong></p>
                <p><strong>Time stamp</strong></p>
                <p><strong>Due date</strong></p>
                <p><strong>Payment Method</strong></p>
                <p><strong>Priority</strong></p>
            </div>
            <div class="pdf-uploaded-btn" onmouseover="changeText(this, 'Click to Download')" onmouseout="changeText(this, 'pdf uploaded')">
                <span>pdf uploaded</span>
            </div>
            <div class="modal-actions">
                <button class="approve-btn">approve</button>
                <button class="reject-btn">reject</button>
            </div>
        </div>
    </div>
</div>

<div id="filter-modal" class="modal-backdrop hidden">
    <div class="modal-container">
        <div class="modal-content">
            <h2 class="text-xl font-bold mb-4">Filter Options</h2>
            <div class="flex flex-col gap-4">
                <div>
                    <label for="date-filter" class="block text-sm font-medium text-gray-700">Sort by Date</label>
                    <select id="date-filter" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-gray-400 focus:border-gray-400 sm:text-sm rounded-md">
                        <option value="">Select Option</option>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                </div>
                <div>
                    <label for="time-filter" class="block text-sm font-medium text-gray-700">Sort by Time</label>
                    <select id="time-filter" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-gray-400 focus:border-gray-400 sm:text-sm rounded-md">
                        <option value="">Select Option</option>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                </div>
                <div id="company-filter-container" class="hidden">
                    <label for="company-filter" class="block text-sm font-medium text-gray-700">Company Name</label>
                    <select id="company-filter" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-gray-400 focus:border-gray-400 sm:text-sm rounded-md">
                        <option value="">Select Company</option>
                        <option value="Tech Solutions Inc.">Tech Solutions Inc.</option>
                        <option value="Global Innovations">Global Innovations</option>
                        </select>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button onclick="hideFilterModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-colors duration-200">
                    Close
                </button>
                <button onclick="applyFilter()" class="px-4 py-2 bg-[#191970] text-white rounded-xl font-semibold hover:bg-[#191970]/90 transition-colors duration-200">
                    Apply Filter
                </button>
            </div>
        </div>
    </div>
</div>

<script src="layout/resources/js/"></script>

</body>
</html>