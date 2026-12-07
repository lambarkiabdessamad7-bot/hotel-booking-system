<?php
/**
 * includes/mail_config.php
 *
 * SMTP / PHPMailer configuration, kept separate from the password-reset
 * logic so credentials live in exactly one place and can be rotated
 * without touching forgot-password.php.
 *
 * Nothing about the email flow changed - same Gmail account, same
 * SMTP settings, same behavior. Only the location of these values moved.
 *
 * NOTE: for a production deployment, move these values out of source
 * control entirely (e.g. environment variables) and add this file to
 * .gitignore. They are kept here as constants for now to match the
 * project's existing structure with zero behavior change.
 */

return [
    "host"       => "smtp.gmail.com",
    "username"   => "lambarkiabdessamad7@gmail.com",
    "password"   => "gtqb rqck hziv tpgm",
    "port"       => 587,
    "from_email" => "lambarkiabdessamad7@gmail.com",
    "from_name"  => "Hotel Booking"
];
