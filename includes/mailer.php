<?php
// Branded HTML emails with a plain-text copy for older mail apps.

// The logo travels inside each email, so it shows even when the mail app blocks pictures from the internet.
const EMAIL_LOGO_CID = 'psp-logo';
const EMAIL_LOGO_FILE = __DIR__ . '/../assets/img/logo/email-logo.png';

function email_html(string $heading, string $introHtml, array $rows = [], string $bodyHtml = '', array $config = []): string
{
    $navy = '#24344F'; $cream = '#F3EEDC'; $ink = '#1B2140'; $soft = '#5A6078';
    $h = fn(string $s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

    $table = '';
    if ($rows) {
        $table .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:8px 0 24px;">';
        foreach ($rows as $label => $value) {
            $table .= '<tr>'
                . '<td style="padding:10px 12px 10px 0;border-bottom:1px solid #E4DDC6;width:140px;vertical-align:top;font:600 13px/1.5 Arial,Helvetica,sans-serif;color:' . $soft . ';text-transform:uppercase;letter-spacing:.06em;">' . $h($label) . '</td>'
                . '<td style="padding:10px 0;border-bottom:1px solid #E4DDC6;vertical-align:top;font:15px/1.5 Arial,Helvetica,sans-serif;color:' . $ink . ';">' . nl2br($h($value)) . '</td>'
                . '</tr>';
        }
        $table .= '</table>';
    }

    $footer = $h($config['site_name'] ?? 'Paul Smith Publications') . '<br>'
        . '<a href="mailto:' . $h($config['email'] ?? '') . '" style="color:' . $cream . ';">' . $h($config['email'] ?? '') . '</a>'
        . (!empty($config['show_phone']) ? ' &middot; ' . $h($config['phone_display'] ?? '') : '');

    return '<!doctype html><html lang="en-GB"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . $h($heading) . '</title></head>'
        . '<body style="margin:0;padding:0;background:' . $cream . ';">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:' . $cream . ';"><tr><td align="center" style="padding:24px 12px;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#FFFFFF;border:1px solid #E4DDC6;">'
        // Header
        . '<tr><td style="background:' . $navy . ';padding:28px 32px;text-align:center;">'
        . '<img src="cid:' . EMAIL_LOGO_CID . '" width="300" alt="PSP, Paul Smith Publications" style="display:block;margin:0 auto;width:300px;max-width:100%;height:auto;border:0;font:bold 18px/1.4 Georgia,\'Times New Roman\',serif;color:' . $cream . ';">'
        . '</td></tr>'
        // Body
        . '<tr><td style="padding:32px;">'
        . '<h1 style="margin:0 0 16px;font:600 24px/1.25 Georgia,\'Times New Roman\',serif;letter-spacing:.08em;text-transform:uppercase;color:' . $navy . ';">' . $h($heading) . '</h1>'
        . '<div style="font:15px/1.6 Arial,Helvetica,sans-serif;color:' . $ink . ';">' . $introHtml . '</div>'
        . $table
        . ($bodyHtml !== '' ? '<div style="font:15px/1.6 Arial,Helvetica,sans-serif;color:' . $ink . ';">' . $bodyHtml . '</div>' : '')
        . '</td></tr>'
        // Footer
        . '<tr><td style="background:' . $navy . ';padding:20px 32px;text-align:center;font:13px/1.7 Arial,Helvetica,sans-serif;color:' . $cream . ';">' . $footer . '</td></tr>'
        . '</table></td></tr></table></body></html>';
}

/** Send one email with HTML and plain-text parts. */
function send_email(array $config, string $to, string $subject, string $html, string $text, string $replyTo): bool
{
    $boundary = 'psp_' . bin2hex(random_bytes(8));
    $headers = [
        'MIME-Version' => '1.0',
        'From' => $config['site_name'] . ' <' . $config['from_email'] . '>',
        'Reply-To' => $replyTo,
        'Content-Type' => 'multipart/alternative; boundary="' . $boundary . '"',
    ];
    $htmlPart = "Content-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($html));
    $logo = str_contains($html, 'cid:' . EMAIL_LOGO_CID) ? @file_get_contents(EMAIL_LOGO_FILE) : false;
    if ($logo !== false) {
        $inner = $boundary . '_html';
        $htmlPart = "Content-Type: multipart/related; type=\"text/html\"; boundary=\"$inner\"\r\n\r\n"
            . "--$inner\r\n" . $htmlPart
            . "--$inner\r\n"
            . "Content-Type: image/png; name=\"psp-logo.png\"\r\nContent-Transfer-Encoding: base64\r\n"
            . 'Content-ID: <' . EMAIL_LOGO_CID . ">\r\nContent-Disposition: inline; filename=\"psp-logo.png\"\r\n\r\n"
            . chunk_split(base64_encode($logo))
            . "--$inner--\r\n";
    }
    $body = "--$boundary\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($text))
        . "--$boundary\r\n"
        . $htmlPart
        . "--$boundary--\r\n";
    $subj = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    return mail($to, $subj, $body, $headers, '-f' . $config['from_email']);
}
