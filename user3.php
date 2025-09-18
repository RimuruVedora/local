<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account Receivables</title>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<?php include 'layout/admin_sidebar.php'; ?>
<script src="layout/resources/js/sidebar.js"></script>
<main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 transition-slow ">
     
     <div class="pb-5 border-b border-base-300 animate-fadeIn">
       <h1 class="text-2xl font-bold bg-white bg-clip-text text-[#191970]">Dashboard</h1>
     </div>
  
       <section class="p-5">
       <div class="container mx-auto p-6 bg-white rounded-lg shadow-md mt-8 max-w-7xl">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Receivables & Aging Analysis</h2>

    <div class="border-b border-gray-200">
      <nav class="-mb-px flex space-x-8" id="analysisTab" role="tablist">
        <a class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 text-indigo-600 border-indigo-500" id="receivables-tab" href="#receivables" role="tab" aria-controls="receivables" aria-selected="true">Receivables Table</a>
        <a class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="aging-tab" href="#aging" role="tab" aria-controls="aging" aria-selected="false">Aging by Bucket</a>
        <a class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="dso-tab" href="#dso" role="tab" aria-controls="dso" aria-selected="false">DSO Trend</a>
      </nav>
    </div>

    <div class="mt-6" id="analysisTabContent">

      <div class="tab-pane show active" id="receivables" role="tabpanel" aria-labelledby="receivables-tab">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
          <div class="bg-gray-50 p-6 rounded-lg shadow-sm text-center">
            <div class="text-sm font-semibold text-gray-600">Total Receivables</div>
            <div class="mt-1 text-xl font-bold text-gray-900" id="total-receivables">₱</div>
          </div>
          <div class="bg-gray-50 p-6 rounded-lg shadow-sm text-center">
            <div class="text-sm font-semibold text-gray-600">% Overdue</div>
            <div class="mt-1 text-xl font-bold text-gray-900" id="percent-overdue">0%</div>
          </div>
          <div class="bg-gray-50 p-6 rounded-lg shadow-sm text-center">
            <div class="text-sm font-semibold text-gray-600">Average DSO</div>
            <div class="mt-1 text-xl font-bold text-gray-900" id="average-dso">0 days</div>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 shadow-sm rounded-lg">
            <thead class="bg-gray-50">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Due</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aging Buckets</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Payment Date</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Collector Assigned</th>
                <th scope="col" class="relative px-6 py-3">
                  <span class="sr-only">Action</span>
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="receivables-table-body">
              <!-- Data will be dynamically populated here -->
            </tbody>
          </table>
        </div>
      </div>

      <div class="hidden tab-pane" id="aging" role="tabpanel" aria-labelledby="aging-tab">
      <div style="height:400px;">
        <canvas id="agingChart" class="w-full"></canvas>
      </div>

    </div>

      <div class="hidden tab-pane" id="dso" role="tabpanel" aria-labelledby="dso-tab">
      <div style="height:400px;">
        <canvas id="dsoTrendChart" class="w-full"></canvas>
      </div>
</div>
    </div>
  </div>
    
  <!-- Existing Modal: View Aging Detail Modal -->
  <div class="fixed inset-0 z-50 overflow-y-auto hidden flex items-center justify-center" id="viewAgingDetailModal" aria-labelledby="viewAgingDetailModalLabel" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full z-50">
      <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
        <div class="sm:flex sm:items-start">
          <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
            <h3 class="text-lg leading-6 font-medium text-gray-900" id="viewAgingDetailModalLabel">View Aging Detail</h3>
            <div class="mt-2">
              <p class="text-sm text-gray-500">Details of aging per invoice, payment notes, and escalation logs...</p>
            </div>
          </div>
        </div>
      </div>
      <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
        <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" data-modal-hide="viewAgingDetailModal">Close</button>
      </div>
    </div>
  </div>

  <!-- New Modal: Assign Collector Modal -->
<div class="fixed inset-0 z-50 overflow-y-auto hidden flex items-center justify-center" id="sendReminderModal" aria-labelledby="sendReminderModalLabel" role="dialog" aria-modal="true">
  <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
  <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full z-50">
    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
      <div class="sm:flex sm:items-start">
        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
          <h3 class="text-lg leading-6 font-medium text-gray-900" id="sendReminderModalLabel">Assign Collector</h3>
          <div class="mt-4">
            <form id="assign-collector-form">
              <!-- Hidden input to store the ticket ID -->
              <input type="hidden" id="ticket-id" name="ticketId">
              <div class="mb-4">
                <label for="collector-select" class="block text-sm font-medium text-gray-700">Available Collector</label>
                <select id="collector-select" name="collector" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md shadow-sm">
                  <!-- Options will be populated by JavaScript -->
                </select>
              </div>
              <div class="mb-4">
                <label for="due-date" class="block text-sm font-medium text-gray-700">Due Date</label>
                <input type="date" id="due-date" name="dueDate" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
      <button type="button" class="inline-flex justify-center w-full rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm" id="save-assignment-btn">Save</button>
      <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm" data-modal-hide="sendReminderModal">Close</button>
    </div>
  </div>
</div>

  <!-- New Modal: View Statement Modal -->
  <div class="fixed inset-0 z-50 overflow-y-auto hidden flex items-center justify-center" id="viewStatementModal" aria-labelledby="viewStatementModalLabel" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full z-50">
      <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
        <div class="sm:flex sm:items-start">
          <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
            <h3 class="text-lg leading-6 font-medium text-gray-900" id="viewStatementModalLabel">View Statement</h3>
            <div class="mt-4" style="height: 70vh;">
              <iframe id="pdfViewer" src="" frameborder="0" class="w-full h-full"></iframe>
            </div>
          </div>
        </div>
      </div>
      <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
        <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" data-modal-hide="viewStatementModal">Close</button>
      </div>
    </div>
  </div>


  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script>
    // Custom JS to handle tab and modal functionality since Bootstrap's JS is no longer used
    $(document).ready(function() {
      // Tab functionality
      $('#analysisTab a').on('click', function (e) {
        e.preventDefault();
        const target = $(this).attr('href');

        $('#analysisTab a').removeClass('text-indigo-600 border-indigo-500').addClass('border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300');
        $(this).removeClass('border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300').addClass('text-indigo-600 border-indigo-500');

        $('.tab-pane').removeClass('show active').addClass('hidden');
        $(target).removeClass('hidden').addClass('show active');
      });

      // Modal functionality
      // Use event delegation to ensure click handlers work for dynamically added buttons
      $(document).on('click', '[data-modal-target]', function() {
        const target = $(this).attr('data-modal-target');
        $('#' + target).removeClass('hidden').addClass('flex');
      });

      $(document).on('click', '[data-modal-hide]', function() {
        const target = $(this).closest('.fixed').attr('id');
        $('#' + target).removeClass('flex').addClass('hidden');
      });

      // Handle the opening of the View Statement modal and loading the PDF
      $(document).on('click', '[data-modal-target="viewStatementModal"]', function() {
        const pdfUrl = $(this).data('pdf-url');
        const modal = $('#viewStatementModal');
        const iframe = modal.find('#pdfViewer');

        if (pdfUrl) {
          iframe.attr('src', pdfUrl);
        } else {
          // You can handle a case with no URL if needed
          console.error('No PDF URL found for this statement.');
          iframe.attr('src', '');
        }
        modal.removeClass('hidden').addClass('flex');
      });
      
      // Data fetching and rendering
      function fetchDataAndRender() {
        // Fetch data for the main table
        $.ajax({
          url: 'php/sub_module_2__Account_Receivable_backend.php',
          method: 'GET',
          dataType: 'json',
          success: function(data) {
            console.log('Data fetched successfully:', data);
            renderReceivablesTable(data);
            updateSummaryCards(data);
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.error('Error fetching data:', textStatus, errorThrown);
          }
        });

        // Fetch data for the aging and DSO charts
        updateCharts();
      }
      
      function renderReceivablesTable(data) {
        const tableBody = $('#receivables-table-body');
        tableBody.empty(); // Clear existing rows
        if (data.length === 0) {
            tableBody.append('<tr><td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">No receivables data available.</td></tr>');
            return;
        }

        data.forEach(item => {
          const row = `
            <tr>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${item.customer_name || 'N/A'}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">₱ ${item.total_due.toLocaleString()}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                <p>Current: ₱ ${item.current_amount ? item.current_amount.toLocaleString() : 0}</p>
                <p>30 Days: ₱ ${item.thirty_days ? item.thirty_days.toLocaleString() : 0}</p>
                <p>60 Days: ₱ ${item.sixty_days ? item.sixty_days.toLocaleString() : 0}</p>
                <p>90+ Days: ₱ ${item.ninety_days ? item.ninety_days.toLocaleString() : 0}</p>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.last_payment_date || 'N/A'}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.collector || 'N/A'}</td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
              <button onclick="openAssignCollectorModal(${item.Ticket_ID})" class="text-indigo-600 hover:text-indigo-900">Assign</button>
              <button class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" data-modal-target="viewStatementModal" data-pdf-url="https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf">View Statement</button>
              </td>
            </tr>
          `;
          tableBody.append(row);
        });
      }

      function updateSummaryCards(data) {
        let totalReceivables = 0;
        let totalOverdue = 0;
        
        data.forEach(item => {
          totalReceivables += item.total_due || 0;
          if (item.thirty_days || item.sixty_days || item.ninety_days) {
            totalOverdue += (item.thirty_days || 0) + (item.sixty_days || 0) + (item.ninety_days || 0);
          }
        });

        const percentOverdue = totalReceivables > 0 ? (totalOverdue / totalReceivables) * 100 : 0;
        const averageDSO = 45; // Placeholder for now, needs calculation logic

        $('#total-receivables').text(`₱ ${totalReceivables.toLocaleString()}`);
        $('#percent-overdue').text(`${percentOverdue.toFixed(2)}%`);
        $('#average-dso').text(`${averageDSO} days`);
      }

      let agingChart, dsoTrendChart;

      // Update the updateCharts function to fetch data from the new backend
      function updateCharts() {
        // Fetch data for the aging chart
        fetch('php/sub_module_2__Account_Receivable_backend.php?fetch_aging_data=true')
          .then(response => {
            if (!response.ok) throw new Error('Failed to fetch aging chart data.');
            return response.json();
          })
          .then(data => {
            // Data is the object with counts: { current, thirty_days, sixty_days, ninety_plus_days }
            const agingData = [
                data.current, 
                data.thirty_days, 
                data.sixty_days, 
                data.ninety_plus_days
            ];

            // Destroy existing chart if it exists
            if (agingChart) {
                agingChart.destroy();
            }

            // Re-create the Aging Chart
            var ctx = document.getElementById('agingChart').getContext('2d');
            agingChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Current', '30 Days', '60 Days', '90+ Days'],
                    datasets: [{
                        data: agingData,
                        backgroundColor: ['#36A2EB', '#FFCE56', '#FF6384', '#4BC0C0']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Number of Customers by Aging Bucket'
                        }
                    }
                }
            });
          })
          .catch(error => {
            console.error('Error fetching aging chart data:', error);
          });


        // Fetch data for the DSO trend chart
        fetch('php/sub_module_2__Account_Receivable_backend.php?fetch_dso_trend=true')
            .then(response => {
                if (!response.ok) throw new Error('Failed to fetch DSO trend data.');
                return response.json();
            })
            .then(data => {
                const dsoLabels = data.map(item => item.month);
                const dsoValues = data.map(item => item.dso);

                // Destroy existing DSO chart if it exists
                if (dsoTrendChart) {
                    dsoTrendChart.destroy();
                }

                // Re-create the DSO Trend Chart
                var ctx2 = document.getElementById('dsoTrendChart').getContext('2d');
                dsoTrendChart = new Chart(ctx2, {
                    type: 'line',
                    data: {
                        labels: dsoLabels,
                        datasets: [{
                            label: 'DSO Trend',
                            data: dsoValues,
                            borderColor: '#FF6384',
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            title: {
                                display: true,
                                text: 'DSO Trend Over the Last 6 Months'
                            }
                        }
                    }
                });
            })
            .catch(error => {
                console.error('Error fetching DSO trend data:', error);
            });
      }

      // Initial data fetch on page load
      fetchDataAndRender();
    });

    // Function to show the modal and populate the collector dropdown
async function openAssignCollectorModal(ticketId) {
    const modal = document.getElementById('sendReminderModal');
    const ticketIdInput = document.getElementById('ticket-id');
    const collectorSelect = document.getElementById('collector-select');
    const saveBtn = document.getElementById('save-assignment-btn');

    // Set the hidden input value
    ticketIdInput.value = ticketId;

    // Reset form fields
    document.getElementById('assign-collector-form').reset();
    
    // Fetch collectors from the backend using the new parameter
    try {
        const response = await fetch('php/sub_module_2__Account_Receivable_backend.php?fetch_collectors=true');
        const collectors = await response.json();
        
        collectorSelect.innerHTML = '<option value="">Select a Collector</option>'; // Clear existing options
        collectors.forEach(collector => {
            const option = document.createElement('option');
            option.value = collector.collector_id;
            option.textContent = collector.collector_name;
            collectorSelect.appendChild(option);
        });

        // Show the modal
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
    } catch (error) {
        console.error('Error fetching collectors:', error);
        // You might want to display a message to the user here
    }
}

// Function to close the modal
function closeModal() {
    const modal = document.getElementById('sendReminderModal');
    modal.classList.add('hidden');
}

// Add event listener to the "Close" button
document.querySelector('[data-modal-hide="sendReminderModal"]').addEventListener('click', closeModal);

// Function to handle the form submission
async function assignCollectorAndTicket() {
    const ticketId = document.getElementById('ticket-id').value;
    const collectorId = document.getElementById('collector-select').value;
    const dueDate = document.getElementById('due-date').value;

    if (!ticketId || !collectorId || !dueDate) {
        console.error("Please fill all fields.");
        return;
    }
    
    const data = {
        ticketId: ticketId,
        collectorId: collectorId,
        dueDate: dueDate
    };

    try {
        const response = await fetch('php/sub_module_2__Account_Receivable_backend.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();

        if (result.success) {
            console.log(result.message);
            // Optional: Re-fetch and re-render the table to show the new assignment
            fetchDataAndRender();
            closeModal();
        } else {
            console.error(result.message);
        }
    } catch (error) {
        console.error('Error assigning collector:', error);
    }
}

// Add event listener to the "Save" button
document.getElementById('save-assignment-btn').addEventListener('click', assignCollectorAndTicket);
  </script>
</main>
</body>
</html>
