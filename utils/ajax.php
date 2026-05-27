<?php
declare(strict_types=1);

function handleAjaxRedirect(Session $session) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'messages' => $session->getMessages()
        ]);
        exit;
    }
}

