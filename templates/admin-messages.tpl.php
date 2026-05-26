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
                            <td colspan="5" style="text-align: center; padding: 2rem;">No messages found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td style="white-space: nowrap;"><?= e(date('Y-m-d H:i', strtotime($message->created_at))) ?></td>
                                <td><?= e($message->name) ?></td>
                                <td><a href="mailto:<?= e($message->email) ?>"><?= e($message->email) ?></a></td>
                                <td><?= e($message->subject ?? '-') ?></td>
                                <td style="max-width: 300px; white-space: normal; word-wrap: break-word;"><?= nl2br(e($message->message)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php }
