<?php
declare(strict_types=1);

function isAjaxRequest(): bool
{
    return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
        || ($_SERVER['HTTP_X_AJAX_REQUEST'] ?? '') === 'true';
}

class AjaxResponse
{
    public static function send(
        bool $success,
        string $message = '',
        array $messages = array(),
        ?string $redirect = null,
        array $refresh = array()
    ): void {
        header('Content-Type: application/json');
        echo json_encode(array(
            'success' => $success,
            'message' => $message,
            'messages' => $messages,
            'redirect' => $redirect,
            'refresh' => $refresh,
        ));
        exit;
    }

    public static function error(int $code, string $error): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode(array('success' => false, 'error' => $error));
        exit;
    }

    public static function sendJson(mixed $data): void
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

function handleAjaxRedirect(Session $session): void
{
    if (isAjaxRequest()) {
        AjaxResponse::send(true, '', $session->getMessages());
    }
}

function requireValidPostRequest(Session $session, string $errorRedirectUrl): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
        $session->addMessage('error', 'Invalid request.');
        if (isAjaxRequest()) {
            AjaxResponse::error(403, 'Invalid request.');
        }
        header('Location: ' . $errorRedirectUrl);
        exit;
    }
}

function finishAction(Session $session, string $redirectUrl, array $refreshSelectors = array()): void
{
    if (isAjaxRequest()) {
        $hasError = false;
        $messages = $session->getMessages();
        foreach ($messages as $msg) {
            if ($msg['type'] === 'error') {
                $hasError = true;
                break;
            }
        }
        AjaxResponse::send(!$hasError, '', $messages, $redirectUrl, $refreshSelectors);
    } else {
        header('Location: ' . $redirectUrl);
        exit;
    }
}
