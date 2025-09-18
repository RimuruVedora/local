<?php
// Include the database connection file
include 'database/connection.php';

// Check if the connection is successful
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => "Connection failed: " . $conn->connect_error]));
}

// Check for a specific GET parameter to fetch DSO trend data
if (isset($_GET['fetch_dso_trend']) && $_GET['fetch_dso_trend'] == 'true') {
    // SQL query to calculate monthly DSO trend for the last 6 months
    // It sums the balance (as a proxy for receivables) and the total amount (as a proxy for sales)
    $sql_dso = "SELECT
                DATE_FORMAT(date_time, '%Y-%m') AS month,
                SUM(balance) AS total_receivables,
                SUM(Amount) AS total_sales,
                DAY(LAST_DAY(date_time)) AS days_in_month
            FROM
                ticket_receivable
            WHERE
                date_time >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY
                month
            ORDER BY
                month ASC";

    $result_dso = $conn->query($sql_dso);

    $dso_data = [];
    if ($result_dso->num_rows > 0) {
        while ($row = $result_dso->fetch_assoc()) {
            $dso_value = 0;
            if ($row['total_sales'] > 0) {
                // Simplified DSO calculation: (Total Receivables / Total Sales) * Days in Month
                $dso_value = ($row['total_receivables'] / $row['total_sales']) * $row['days_in_month'];
            }
            $dso_data[] = [
                'month' => $row['month'],
                'dso' => round($dso_value, 2)
            ];
        }
    }

    header('Content-Type: application/json');
    echo json_encode($dso_data);
    $conn->close();
    exit;
}

// Check for a specific GET parameter to fetch only available collectors
if (isset($_GET['fetch_collectors']) && $_GET['fetch_collectors'] == 'true') {
    // Modify the query to filter by the 'status' column
    $sql_collectors = "SELECT collector_id, collector_name FROM collectors WHERE status = 'avaialble'";
    $result_collectors = $conn->query($sql_collectors);

    $collectors_data = array();
    if ($result_collectors->num_rows > 0) {
        while($row = $result_collectors->fetch_assoc()) {
            $collectors_data[] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($collectors_data);
    $conn->close();
    exit;
}

// Check for POST request to assign a collector
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    $ticketId = $data['ticketId'] ?? null;
    $collectorId = $data['collectorId'] ?? null;
    $dueDate = $data['dueDate'] ?? null;
    
    if (!$ticketId || !is_numeric($collectorId) || !$dueDate) {
        echo json_encode(['success' => false, 'message' => 'Invalid or missing data for collector assignment.']);
        exit;
    }

    // Prepare and execute the statement
    // Note: The `reminders` table schema suggests `collector_id`, but not `due_date`. Assuming a simplified scenario.
    // The previous code had a syntax error. Fixed it here to use `reminders` table as intended.
    $stmt = $conn->prepare("UPDATE reminders SET collector_id = ?, due_date = ? WHERE ticket_id = ?");
    $stmt->bind_param("isi", $collectorId, $dueDate, $ticketId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Collector assigned successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to assign collector. Error: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

// Check for a specific GET parameter to fetch aging data
if (isset($_GET['fetch_aging_data']) && $_GET['fetch_aging_data'] == 'true') {
    // SQL query to count the number of tickets in each aging bucket
    $sql_aging_counts = "SELECT
                            COUNT(CASE WHEN ab.down_payment IS NOT NULL THEN 1 END) AS current,
                            COUNT(CASE WHEN ab.30_Days IS NOT NULL THEN 1 END) AS thirty_days,
                            COUNT(CASE WHEN ab.60_Days IS NOT NULL THEN 1 END) AS sixty_days,
                            COUNT(CASE WHEN ab.90_Days IS NOT NULL THEN 1 END) AS ninety_plus_days
                        FROM
                            ticket_receivable tr
                        JOIN
                            aging_bucket ab ON tr.aging_id = ab.aging_id";

    $result_aging_counts = $conn->query($sql_aging_counts);

    if ($result_aging_counts->num_rows > 0) {
        $counts = $result_aging_counts->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode($counts);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['current' => 0, 'thirty_days' => 0, 'sixty_days' => 0, 'ninety_plus_days' => 0]);
    }
    $conn->close();
    exit;
}

// Existing GET request logic to fetch and display data
$sql = "SELECT 
            tr.ticket_Entry,
            tr.Amount AS total_due,
            tr.Ticket_ID,
            c.name AS customer_name,
            c.amount AS last_payment,
            c.date AS last_payment_date,
            ab.down_payment AS current_amount,
            ab.30_Days AS thirty_days,
            ab.60_Days AS sixty_days,
            ab.90_Days AS ninety_days,
            col.collector_name AS collector
        FROM 
            ticket_receivable tr
        LEFT JOIN 
            collections c ON tr.collection_id = c.collection_id
        LEFT JOIN 
            aging_bucket ab ON tr.aging_id = ab.aging_id
        LEFT JOIN 
            collectors col ON tr.collector_id = col.collector_id";
    
$result = $conn->query($sql);

$data = array();
if ($result->num_rows > 0) {
    // Fetch all rows and store them in an array
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Set the header to application/json
header('Content-Type: application/json');

// Encode the data array to a JSON string and echo it
echo json_encode($data);

// Close the database connection
$conn->close();
?>
