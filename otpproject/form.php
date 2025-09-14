<?php
$conn = new mysqli("localhost", "root", "", "login_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT COUNT(*) AS total FROM liflet");
$row = $result->fetch_assoc();
$total = $row['total'];

// Counter start from 6000
$counter = 6000 + $total;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Seller Inquiry Form | Electrosoni</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: Arial, sans-serif; background: url("images/power-electronics.jpg") no-repeat center center fixed; background-size: cover; }
    .container { display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
    .form-wrapper { background: #fff; padding: 30px 40px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); max-width: 500px; width: 100%; }
    .form-wrapper img { max-width: 150px; display: block; margin: 0 auto 20px; }
    h2 { text-align: center; margin-bottom: 20px; }
    input, select, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; font-family: Arial, sans-serif; }
    .checkbox-row { display: flex; gap: 20px; margin-bottom: 15px; }
    button { padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; margin-bottom: 10px; }
    #otpSection { display: none; margin-bottom: 15px; }
    @media (max-width: 600px) {
      .container { padding: 10px; }
      .form-wrapper { max-width: 100%; padding: 20px; border-radius: 0; box-shadow: none; }
      .checkbox-row { flex-direction: column; }
    }
    input, select, textarea {
  pointer-events: auto;
}
.checkbox-row {
  display: flex;
   /* बीच में रखें */
  gap: 40px; /* checkbox के बीच का अंतर */
}

.checkbox-item {
  display: flex;
  flex-direction: row;
  align-items: center; /* checkbox और label को center करें */
}
  </style>
</head>
<body>
  <div class="container">
    <div class="form-wrapper">
      <img src="images/logo.jpg" alt="Electrosoni Logo"/>
      <h2>Kindly fill below details</h2>
      <form id="dataForm" method="post" action="save.php">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="tel" name="phone" placeholder="Mobile Number" required>
        <textarea name="company" placeholder="Define Your Company?" required></textarea>
       <div class="checkbox-row">
  <div class="checkbox-item">
    <input type="checkbox" name="seller" value="Seller" id="seller">
    <label for="seller">Seller</label>
  </div>
  <div class="checkbox-item">
    <input type="checkbox" name="buyer" value="Buyer" id="buyer">
    <label for="buyer">Buyer</label>
  </div>
</div>
        <select name="sector" required>
          <option value="">Select Sector</option>
          <option>Automotive</option>
          <option>Industrial</option>
          <option>EMS</option>
          <option>Healthcare / Medical</option>
          <option>Aerospace & Defense</option>
          <option>Telecommunications</option>
          <option>Home Automation / IoT</option>
          <option>Agriculture</option>
          <option>Marine / Shipping</option>
          <option>Others</option>
        </select>
        <input type="text" name="location" placeholder="Location" required>

        <button type="button" onclick="getOtp()">Get OTP</button>

        <div id="otpSection" style="display: none;">
          <input type="text" name="otp" placeholder="Enter OTP" required>
        </div>

        <input type="hidden" id="generatedOtp" name="generatedOtp" value="">
        <button type="submit">Submit</button>

      </form> 
      <p>till now <b><?php echo $counter; ?></b> peoples visited</p>
    </div>
  </div>

  <script>
    function getOtp() {
      let otp = Math.floor(100000 + Math.random() * 900000);
      document.getElementById('generatedOtp').value = otp;
      document.getElementById('otpSection').style.display = 'block';

      const formData = new FormData(document.getElementById('dataForm'));
      formData.append('otp', otp);

      fetch('otp_send.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(data => alert(data))
      .catch(error => console.error('Error:', error));
    }
  </script>
</body>
</html>
