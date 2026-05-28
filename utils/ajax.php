<?php
declare(strict_types=1);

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
}

function handleAjaxRedirect(Session $session): void
{
    if (($_SERVER['HTTP_X_AJAX_REQUEST'] ?? '') === 'true') {
        AjaxResponse::send(true, '', $session->getMessages());
    }
}
