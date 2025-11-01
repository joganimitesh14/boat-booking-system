<?php
// FILE: get_available_capacity.php
// આ ફાઇલને book-boat.php વાળા ફોલ્ડરમાં જ રાખો.

header('Content-Type: application/json');
include('includes/config.php');

$boat_id = isset($_GET['boat_id']) ? intval($_GET['boat_id']) : 0;
$selected_date = isset($_GET['selected_date']) ? $_GET['selected_date'] : '';

// ઇનપુટ વેલિડેશન
if ($boat_id <= 0 || !preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/", $selected_date)) {
    echo json_encode(['error' => 'Invalid input.']);
    exit();
}

// 1. બોટની કુલ કેપેસિટી મેળવો
$total_capacity = 0;
$stmt_total = $con->prepare("SELECT Capacity FROM tblboat WHERE ID = ?");
$stmt_total->bind_param("i", $boat_id);
$stmt_total->execute();
$res_total = $stmt_total->get_result();
if ($row_total = $res_total->fetch_assoc()) {
    $total_capacity = (int)$row_total['Capacity'];
}
$stmt_total->close();

if ($total_capacity == 0) {
    echo json_encode(['available_capacity' => 0]);
    exit();
}

// 2. પસંદ કરેલી તારીખે કેટલી સીટ બુક થયેલી છે તે ગણો
$booked_seats = 0;

// =================== અહીં ફેરફાર કરેલ છે ===================
//
// જૂની ક્વેરી ફક્ત BookingStatus = 'Accepted' ગણતી હતી.
// નવી ક્વેરી 'Accepted' અને 'Pending' બંનેની ગણતરી કરશે, 
// અને 'NULL' (જેનો અર્થ 'નવું બુકિંગ' હોઈ શકે) તેની પણ ગણતરી કરશે.
//
// -----------------------------------------------------------------
$stmt_booked = $con->prepare("
    SELECT SUM(NumberOfPeople) as total_booked 
    FROM tblbookings 
    WHERE BoatID = ? AND ? BETWEEN BookingDateFrom AND BookingDateTo 
    AND (BookingStatus = 'Accepted' OR BookingStatus = 'Pending' OR BookingStatus IS NULL)
");
// ============================================================

$stmt_booked->bind_param("is", $boat_id, $selected_date);
$stmt_booked->execute();
$res_booked = $stmt_booked->get_result();
if ($row_booked = $res_booked->fetch_assoc()) {
    $booked_seats = (int)$row_booked['total_booked'];
}
$stmt_booked->close();

// 3. ઉપલબ્ધ કેપેસિટીની ગણતરી
$available_capacity = $total_capacity - $booked_seats;

if ($available_capacity < 0) {
    $available_capacity = 0;
}

// 4. પરિણામ JSON ફોર્મેટમાં પાછું મોકલો
echo json_encode(['available_capacity' => $available_capacity]);

?>