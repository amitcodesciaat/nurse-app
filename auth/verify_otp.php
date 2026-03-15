
<?php
$stmt = $conn->prepare(
  "SELECT * FROM otp_codes 
   WHERE mobile=? AND otp=? AND expires_at > NOW()"
);
$stmt->bind_param("ss", $mobile, $otp);
$stmt->execute();

if ($stmt->get_result()->num_rows === 1) {
    // verified
}



?>