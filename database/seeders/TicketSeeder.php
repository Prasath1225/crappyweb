<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@helpdesk.local')->first();
        $alice = User::where('email', 'alice@helpdesk.local')->first();
        $bob   = User::where('email', 'bob@helpdesk.local')->first();

        if (!$admin || !$alice || !$bob) {
            return;
        }

        // Ticket 1 – admin ticket with internal notes (A01 target)
        $t1 = Ticket::firstOrCreate(
            ['id' => 1],
            [
                'user_id' => $admin->id,
                'title' => 'Server maintenance scheduled',
                'description' => 'Routine maintenance window for the production database servers.',
                'status' => 'in_progress',
                'priority' => 'high',
                'category' => 'infrastructure',
                'internal_notes' => 'INTERNAL: DB password rotation completed. New credentials in vault. Admin flag: CW-A01-TICKET-ADMIN-n0t3s',
                'assigned_to' => $admin->id,
            ]
        );

        // Ticket 2 – Alice's ticket
        Ticket::firstOrCreate(
            ['user_id' => $alice->id, 'title' => 'Cannot access the VPN'],
            [
                'description' => 'Since the update this morning I cannot connect to the VPN. Getting error 800.',
                'status' => 'open',
                'priority' => 'medium',
                'category' => 'network',
            ]
        );

        // Ticket 3 – Bob's ticket with a stored XSS comment (for training context)
        $t3 = Ticket::firstOrCreate(
            ['user_id' => $bob->id, 'title' => 'Email signature broken'],
            [
                'description' => 'My Outlook signature is showing HTML tags.',
                'status' => 'open',
                'priority' => 'low',
                'category' => 'email',
            ]
        );

        // Pre-seeded comment demonstrating stored XSS context
        TicketComment::firstOrCreate(
            ['ticket_id' => $t3->id, 'user_id' => $bob->id],
            [
                'body' => 'I tried fixing it with <b>bold text</b> but it still shows tags.',
                'is_internal' => false,
            ]
        );

        // Ticket 4 – for IDOR practice
        Ticket::firstOrCreate(
            ['user_id' => $alice->id, 'title' => 'Password reset not working'],
            [
                'description' => 'The password reset email never arrives.',
                'status' => 'resolved',
                'priority' => 'medium',
                'category' => 'authentication',
                'internal_notes' => 'Resolved: mail server SMTP configuration fixed.',
            ]
        );
    }
}
