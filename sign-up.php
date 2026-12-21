<?php
session_start();
$register_error = $_SESSION['register_error'] ?? '';
$saved_inputs = $_SESSION['saved_inputs'] ?? [];
unset($_SESSION['register_error'], $_SESSION['saved_inputs']);

function saved_inputs(array $saved_inputs, string $key) : string {
    return htmlspecialchars($saved_inputs[$key] ?? '');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-Up • Ctrl A</title>
    <link rel="icon" type="image/x-icon" href="Icons/favicon.svg">
    <link rel="stylesheet" href="CSS/signup.css">
</head>
<body>

    <div class="demo-grid">
        <div><span class="lbl"></span>
            <form class="su su--red" action="signup.php" method="post" data-signup aria-labelledby="cb-title">
            <div class="su-brand">
                <div><span class="su-mark"><img src="Icons/person.svg" height="18px"></span>CtrlA</div>
                <div class="cancel"><a href="index.php">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 14 4 9l5-5"/>
                        <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5a5.5 5.5 0 0 1-5.5 5.5H11"/>
                    </svg>
                    Cancel
                </a></div>
            </div>
                <h2 class="su-title" id="cb-title">Sign Up</h2>
                <p class="su-note"><span class="su-req" aria-hidden="true">*</span> Required field</p>
                <div class="su-row">
                    <div class="su-field su-fl">
                        <input class="su-input" id="cb-first" name="f_name" type="text" autocomplete="f_name-name" placeholder=" " required value="<?= saved_inputs($saved_inputs, 'f_name') ?>" required aria-describedby="cb-first-err" data-missing="Enter your first name.">
                        <label for="cb-first">First Name <span class="su-req" aria-hidden="true">*</span></label>
                        <p class="su-err" id="cb-first-err"></p>
                    </div>
                    <div class="su-field su-fl">
                        <input class="su-input" id="cb-last" name="l_name" type="text" autocomplete="l_name" placeholder=" " required value="<?= saved_inputs($saved_inputs, 'l_name') ?>" required aria-describedby="cb-last-err" data-missing="Enter your last name.">
                        <label for="cb-last">Last Name <span class="su-req" aria-hidden="true">*</span></label>
                        <p class="su-err" id="cb-last-err"></p>
                    </div>
                    </div>

                    <div class="su-field su-fl">
                        <input class="su-input<?= $register_error ? ' is-invalid' : '' ?>" id="cb-email" name="email" type="email" autocomplete="email" placeholder=" " required value="<?= saved_inputs($saved_inputs, 'email') ?>" required aria-describedby="cb-email-err" data-missing="Enter your e-mail address." data-bad="Enter an e-mail address like sam@example.com.">
                        <label for="cb-email">E-mail <span class="su-req" aria-hidden="true">*</span></label>
                        <p class="su-err" id="cb-email-err"><?= htmlspecialchars($register_error) ?></p>
                    </div>

                    <div class="su-field su-fl">
                    <input class="su-input" id="cb-phone" name="phone" type="tel" inputmode="tel" autocomplete="phone" placeholder=" " required value="<?= saved_inputs($saved_inputs, 'phone') ?>" pattern="09[0-9]{2} ?[0-9]{3} ?[0-9]{4}" aria-describedby="cb-phone-err" data-missing="Enter your phone number." data-bad="Enter a valid phone number.">
                    <label for="cb-phone">Phone Number <span class="su-req" aria-hidden="true">*</span></label>
                    <p class="su-err" id="cb-phone-err"></p>
                    </div>

                    <div class="su-field">
                    <div class="su-pw su-fl">
                        <input class="su-input" id="cb-pw" name="password_reg" type="password" autocomplete="new-password" minlength="8" placeholder=" " required aria-describedby="cb-pw-hint cb-pw-err" data-missing="Create a password." data-bad="Use at least 8 characters.">
                        <label for="cb-pw">Password <span class="su-req" aria-hidden="true">*</span></label>
                        <button class="su-eye" type="button" aria-controls="cb-pw" aria-pressed="false" aria-label="Show password" data-pw-toggle hidden>
                        <svg class="su-show" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="su-hide" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18M10.6 5.1A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a17.6 17.6 0 0 1-2.9 3.9M6.6 6.6C3.8 8.4 2 12 2 12s3.6 7 10 7a10 10 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </div>
                    <p class="su-hint" id="cb-pw-hint">At least 8 characters.</p>
                    <p class="su-err" id="cb-pw-err"></p>
                    </div>
                <p class="su-terms">By creating an account you agree to the <a href="#">Terms</a> and <a href="#">Privacy Policy</a>.</p>
                <button class="su-btn" type="submit" name="add">Create new account</button>
                <p class="su-status" role="status" data-status></p>
            </form>
        </div>
    </div>

    <script src="JS/signup.js"></script>

</body>
</html>