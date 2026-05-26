<?php

declare(strict_types=1);

function drawMessagesTable(array $messages): void
{ ?>
    <section class="mgmt-table-section">
        <h2 class="section-title">All Contact Messages</h2>
        <div class="card card--flush">
            <table class="table mgmt-table">
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                        <tr>
                            <td colspan="5" class="table-empty-state">No messages found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td class="cell-date"><?= e(date('Y-m-d H:i', strtotime($message->created_at))) ?></td>
                                <td><?= e($message->name) ?></td>
                                <td><a href="mailto:<?= e($message->email) ?>"><?= e($message->email) ?></a></td>
                                <td><?= e($message->subject ?? '-') ?></td>
                                <td class="cell-message"><?= nl2br(e($message->message)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php }
