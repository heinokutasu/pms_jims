<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'contact'   => 'required|string|max:100',
            'room_type' => 'nullable|string|max:100',
            'checkin'   => 'nullable|date',
            'duration'  => 'nullable|string',
            'message'   => 'nullable|string|max:2000',
        ]);

        try {
            Mail::send([], [], function ($mail) use ($data) {
                $mail->to('reception@jimsresidence.com')
                     ->subject('New Room Enquiry — ' . $data['name'])
                     ->html("
                        <p><strong>Name:</strong> {$data['name']}</p>
                        <p><strong>Contact:</strong> {$data['contact']}</p>
                        <p><strong>Room Type:</strong> " . ($data['room_type'] ?? '—') . "</p>
                        <p><strong>Check-in:</strong> " . ($data['checkin'] ?? '—') . "</p>
                        <p><strong>Duration:</strong> " . ($data['duration'] ?? '—') . "</p>
                        <p><strong>Message:</strong><br>" . nl2br(e($data['message'] ?? '—')) . "</p>
                     ");
            });

            return redirect()->to(route('welcome') . '#contact')
                             ->with('enquiry_sent', true);

        } catch (\Exception $e) {
            return redirect()->to(route('welcome') . '#contact')
                             ->with('enquiry_error', true);
        }
    }
}