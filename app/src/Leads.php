<?php
declare(strict_types=1);

final class Leads
{
    public static function handle(string $type): void
    {
        Security::startSession();
        $ajax = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
        $fail = function (string $msg, int $code = 422) use ($ajax, $type) {
            if ($ajax) {
                http_response_code($code);
                header('Content-Type: application/json');
                echo json_encode(['ok' => false, 'error' => $msg]);
                exit;
            }
            $_SESSION['form_error'] = $msg;
            $_SESSION['form_old'] = array_map(fn($v) => is_string($v) ? mb_substr($v, 0, 2000) : '', $_POST);
            redirect('/' . $type . '#form');
        };

        if (!Security::checkCsrf()) {
            $fail('Your session expired. Please submit the form again.', 419);
        }
        // Honeypot and minimum fill time: silently accept bots without storing anything.
        $started = (int) ($_POST['_ts'] ?? 0);
        if (!empty($_POST['website']) || ($started && time() - $started < 3)) {
            self::done($ajax);
        }
        if (!Security::rateLimit('lead', 5, 3600)) {
            $fail('Too many submissions from your connection. Please message us on WhatsApp instead.', 429);
        }
        if (!Security::verifyTurnstile()) {
            $fail('Please complete the verification and try again.');
        }

        $f = fn(string $k, int $max = 200) => trim(mb_substr(strip_tags((string) ($_POST[$k] ?? '')), 0, $max));
        $data = [
            'type' => $type === 'quote' ? 'quote' : 'contact',
            'name' => $f('name', 120),
            'phone' => preg_replace('/[^0-9+ ()-]/', '', $f('phone', 40)),
            'email' => $f('email', 160),
            'location' => $f('location', 120),
            'service' => $f('service', 120),
            'message' => $f('message', 4000),
            'source_page' => $f('source_page', 255),
            'utm' => $f('utm', 500),
        ];
        if ($data['name'] === '' || mb_strlen($data['name']) < 2) {
            $fail('Please tell us your name.');
        }
        if ($data['phone'] === '' && $data['email'] === '') {
            $fail('Please give a phone number or an email address so we can reply.');
        }
        if ($data['phone'] !== '' && strlen(preg_replace('/\D/', '', $data['phone'])) < 7) {
            $fail('Please check your phone number.');
        }
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $fail('Please check your email address.');
        }
        if (preg_match_all('#https?://#i', $data['message']) > 2) {
            $fail('Please remove the links from your message.');
        }

        $data['ip_hash'] = Security::ipHash();
        $data['status'] = 'new';
        $data['created_at'] = date('Y-m-d H:i:s');
        $id = DB::insert('leads', $data);

        $lines = ["New {$data['type']} enquiry #$id from " . site('brand') . ' website', ''];
        foreach (['name', 'phone', 'email', 'location', 'service', 'message', 'source_page', 'utm'] as $k) {
            if ($data[$k] !== '') {
                $lines[] = ucfirst(str_replace('_', ' ', $k)) . ': ' . $data[$k];
            }
        }
        $lines[] = '';
        $lines[] = 'View all enquiries: ' . url(rtrim((string) config('admin.path'), '/') . '/leads');
        $sent = Mailer::send('New ' . $data['type'] . ' enquiry: ' . $data['name'], implode("\n", $lines), $data['email'] ?: null);
        log_line('leads.log', "Lead #$id stored; mail " . ($sent ? 'sent' : 'FAILED'));
        unset($_SESSION['form_old'], $_SESSION['form_error']);
        self::done($ajax);
    }

    private static function done(bool $ajax): void
    {
        if ($ajax) {
            header('Content-Type: application/json');
            echo json_encode(['ok' => true, 'redirect' => '/thank-you']);
            exit;
        }
        redirect('/thank-you', 303);
    }
}
