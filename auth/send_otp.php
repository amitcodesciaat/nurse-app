
<?php
$otp = rand(100000,999999);

/* Save OTP */
$stmt = $conn->prepare(
  "INSERT INTO otp_codes (mobile, otp, expires_at)
   VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))"
);
$stmt->bind_param("ss", $mobile, $otp);
$stmt->execute();
?>
/* SEND OTP using SMS API here */
