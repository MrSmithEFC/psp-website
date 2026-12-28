<?php
/**
 * How somebody heard about us: only their own answer on the form (Mr Smith, 28 Dec 2026).
 * Where visitors come from (Instagram, X, Google...) is counted as daily totals by the Visitor Counter on his dashboard.
 * Nothing about it is kept in the visitor's browser or sent with their enquiry: that would need their permission first.
 * heard_about is a field of the dashboard's leads API.
 */

/** The question: one tap, always optional. */
function heard_about_field(array $options, string $chosen): void {
    echo '<fieldset class="kit-field psp-checks psp-heard"><legend class="kit-field__label">How did you hear about us? <span class="psp-heard__opt">(optional)</span></legend><div class="psp-heard__row">';
    foreach ($options as $value => $label) {
        echo '<label class="psp-heard__pick"><input type="radio" name="heard_about" value="' . e($value) . '"' . ($chosen === $value ? ' checked' : '') . '> <span>' . e($label) . '</span></label>';
    }
    echo '</div></fieldset>';
}

/** Their answer, or '' when it's blank or not one of ours. */
function heard_about_from_post(array $options): string {
    $heard = $_POST['heard_about'] ?? '';
    return is_string($heard) && isset($options[$heard]) ? $heard : '';
}

/** Row for the enquiry email. */
function heard_about_rows(array $options, string $heard): array {
    return ['Heard about us from' => $options[$heard] ?? 'They didn\'t say'];
}
