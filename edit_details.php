<?php
    require_once 'session.php';
    require_once 'conn.php';

    $uid = (int) $_SESSION['user_id'];

    if(isset($_POST['update'])) {
        $recipient_name = $_POST['f_name'] . ' ' . $_POST['l_name'];
        $phone = $_POST['number'];
        $street = $_POST['street'];
        $city = $_POST['city'];
        $barangay = $_POST['barangay'];
        $province = $_POST['province'];
        $postcode = $_POST['postcode'];
        $sql = "INSERT INTO `address` (`user_id`, `recipient_name`, `phone`, `street`, `barangay`, `city`, `province`, `postal_code`) VALUES ('$uid', '$recipient_name', '$phone', '$street', '$barangay', '$city', '$province', '$postcode')";
        
        mysqli_query($connection, $sql);
        
        header("Location: cart.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Details • Ctrl A</title>
    <link rel="icon" type="image/x-icon" href="Icons/favicon.svg">
    <link rel="stylesheet" href="CSS/signup.css">
</head>
<body>

    <div class="demo-grid">
        <div><span class="lbl"></span>
            <form class="su su--red" action="" method="post" data-signup aria-labelledby="cb-title">
            <div class="su-brand">
                <div><span class="su-mark"><img src="Icons/person.svg" height="18px"></span>CtrlA</div>
                <div class="cancel"><a href="cart.php">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 14 4 9l5-5"/>
                        <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5a5.5 5.5 0 0 1-5.5 5.5H11"/>
                    </svg>
                    Cancel
                </a></div>
            </div>
                <h2 class="su-title" id="cb-title">Edit Contact and Address</h2>
                <p class="su-note"><span class="su-req" aria-hidden="true">*</span> Required field</p>
                <div class="su-row">
                    <div class="su-field su-fl">
                        <input class="su-input" id="cb-first" name="f_name" type="text" autocomplete="f_name" placeholder=" " required aria-describedby="cb-first-err" data-missing="Enter your first name.">
                        <label for="cb-first">First Name<span class="su-req" aria-hidden="true">*</span></label>
                    </div>
                    <div class="su-field su-fl">
                        <input class="su-input" id="cb-last" name="l_name" type="text" autocomplete="l_name" placeholder=" " required aria-describedby="cb-last-err" data-missing="Enter your last name.">
                        <label for="cb-last">Last Name <span class="su-req" aria-hidden="true">*</span></label>
                    </div>
                    </div>

                    <div class="su-field su-fl">
                    <input class="su-input" id="cb-email" name="number" type="tel" inputmode="tel" autocomplete="email" placeholder=" " required aria-describedby="cb-email-err" data-missing="Enter phone number.">
                    <label for="cb-email">Phone Number <span class="su-req" aria-hidden="true">*</span></label>
                    </div>
                <div class="su-row">
                    <div class="su-field su-fl">
                    <input class="su-input" id="cb-phone" name="street" type="text" autocomplete="street" placeholder=" " aria-describedby="cb-phone-err" data-missing="Enter your street address." data-bad="Enter a valid street address.">
                    <label for="cb-phone">Street<span class="su-req" aria-hidden="true">*</span></label>
                    </div>

                    <div class="su-field su-fl">
                    <input class="su-input" id="cb-email" name="barangay" autocomplete="barangay" placeholder=" " required aria-describedby="cb-email-err" data-missing="Enter your barangay" >
                    <label for="cb-email">Barangay<span class="su-req" aria-hidden="true">*</span></label>
                    </div>

                </div>      

                    <div class="su-field su-fl">
                    <input class="su-input" id="cb-phone" name="city" type="text" autocomplete="city" placeholder=" " aria-describedby="cb-phone-err" data-missing="Enter your city." data-bad="Enter a valid city.">
                    <label for="cb-phone">City<span class="su-req" aria-hidden="true">*</span></label>
                    </div>

                <div class="su-row">
                <div class="su-field su-fl">
                    <input class="su-input" id="cb-first" name="province" type="text" autocomplete="province" placeholder=" " required aria-describedby="cb-first-err" data-missing="Enter your province.">
                    <label for="cb-first">Province<span class="su-req" aria-hidden="true">*</span></label>
                </div>
                <div class="su-field su-fl">
                    <input class="su-input" id="cb-last" name="postcode" type="text" autocomplete="postal_code" placeholder=" " required aria-describedby="cb-last-err" data-missing="Enter your zipcode.">
                    <label for="cb-last">Postal Code <span class="su-req" aria-hidden="true">*</span></label>
                </div>
                </div>
                <p class="su-terms">By submitting your details you agree to the <a href="#">Terms</a> and <a href="#">Privacy Policy</a>.</p>
                <button class="su-btn" type="submit" name="update">Update Details</button>
                <p class="su-status" role="status" data-status></p>
            </form>
        </div>
    </div>
</body>
</html>