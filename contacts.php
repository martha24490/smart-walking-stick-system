<?php

/*
 * Helpers for reaching the emergency contact of the person using a stick.
 */

// Keep only "+" and digits so the number works in tel:/sms: links.
function clean_phone($phone) {
    $phone = trim((string)$phone);
    if ($phone === "") {
        return "";
    }
    $plus = $phone[0] === "+" ? "+" : "";
    return $plus . preg_replace("/\D+/", "", $phone);
}

// WhatsApp needs the international format without "+", e.g. 256701234567.
// Local numbers like 0701234567 get the country code (COUNTRY_CODE env, default Uganda 256).
function whatsapp_number($number) {
    if ($number !== "" && $number[0] === "+") {
        return substr($number, 1);
    }
    if (strpos($number, "0") === 0) {
        $country = getenv("COUNTRY_CODE") ?: "256";
        return $country . substr($number, 1);
    }
    return $number;
}

// Ready-to-send text for the emergency contact.
function alert_sms_text($alert) {
    $name = $alert["full_name"] ?? "the stick user";
    return "Smart Walking Stick ALERT: " . $alert["alert_type"]
        . " for " . $name . " at " . $alert["created_at"] . ". "
        . "Please check on them as soon as possible.";
}

// Call / SMS / WhatsApp buttons for a phone number (HTML-escaped).
function contact_buttons($phone, $smsText = "") {
    $number = clean_phone($phone);
    if ($number === "") {
        return '<span class="missing">No phone number</span>';
    }

    $body = rawurlencode($smsText);
    $wa = whatsapp_number($number);

    return '<span class="contact-actions">'
        . '<a class="btn-call" href="tel:' . htmlspecialchars($number) . '">Call</a>'
        . '<a class="btn-sms" href="sms:' . htmlspecialchars($number) . '?body=' . $body . '">SMS</a>'
        . '<a class="btn-wa" target="_blank" rel="noopener" href="https://wa.me/' . htmlspecialchars($wa) . '?text=' . $body . '">WhatsApp</a>'
        . '</span>';
}
