<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

include_once "../config/db.php";

$db = (new Database())->getConnection();

$stmt = $db->query("SELECT od.*, u.name as customer_name 
                    FROM order_details od 
                    LEFT JOIN users u ON od.user_id = u.id 
                    ORDER BY od.created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare HTML for PDF
$html = "<h2>All Orders Report</h2>";
$html .= "<table border='1' cellpadding='6' cellspacing='0' width='100%'>";
$html .= "<thead><tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Phone</th>
    <th>Payment</th>
    <th>Status</th>
    <th>Total</th>
    <th>Date</th>
</tr></thead><tbody>";

foreach ($orders as $order) {
    $html .= "<tr>
        <td>#{$order['id']}</td>
        <td>" . htmlspecialchars($order['customer_name'] ?: $order['full_name']) . "</td>
        <td>{$order['phone']}</td>
        <td>{$order['payment_method']}</td>
        <td>{$order['status']}</td>
        <td>" . number_format($order['total_amount'], 2) . " RWF</td>
        <td>" . date('d M Y H:i', strtotime($order['created_at'])) . "</td>
    </tr>";
}

$html .= "</tbody></table>";

// Generate PDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$pdf = new Dompdf($options);
$pdf->loadHtml($html);
$pdf->setPaper('A4', 'landscape');
$pdf->render();
$pdf->stream("orders_report.pdf", ["Attachment" => true]);

exit;
?>