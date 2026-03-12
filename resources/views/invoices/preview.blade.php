<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Invoice #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}"/>
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}"/>
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}"/>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            /* Force exact colors and backgrounds when printing */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Match print page margins to screen preview margins */
            @page {
                size: A4;
                margin: 0.5cm;
            }

            @media print {
                body {
                    background: white !important;
                }

                /* Hide the top bar */
                header {
                    display: none !important;
                }

                /* Remove the screen-only spacing around the document */
                #invoice-doc {
                    margin: 0 !important;
                    border: none !important;
                    max-width: 100% !important;
                    box-shadow: none !important;
                }

                /* Prevent page breaks inside key sections */
                .no-break {
                    page-break-inside: avoid;
                    break-inside: avoid;
                }
            }
        </style>
    </head>
    <body class="bg-stone-50 text-stone-800 font-mono min-h-screen">

        <!-- Top bar (screen only) -->
        <header class="flex items-center justify-between px-8 py-4 border-b border-stone-200 bg-white">
            <div>
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-0.5">Billing</p>
                <h1 class="font-serif text-xl text-stone-800">Invoice</h1>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="history.back()"
                        class="border border-stone-300 text-stone-600 px-5 py-2 text-xs tracking-widest uppercase hover:bg-stone-100">
                    ← Back
                </button>
                <button onclick="window.print()"
                   class="bg-primary text-white px-5 py-2 text-xs tracking-widest uppercase hover:bg-primary-dark">
                    Print Invoice
                </button>
            </div>
        </header>

        <!-- Invoice Document — id used by print CSS above -->
        <div id="invoice-doc" class="max-w-3xl mx-auto my-8 bg-white border border-stone-200">

            <!-- Invoice Header -->
            <div class="no-break flex justify-between items-start px-10 pt-10 pb-8 border-b border-stone-100">
                <div>
                    <p class="text-xs tracking-widest uppercase text-green-700 mb-1">Property</p>
                    <h2 class="font-serif text-3xl text-primary leading-tight">Jim's<br/>Residence</h2>
                    <div class="mt-4 text-xs text-stone-500 space-y-0.5 leading-relaxed">
                        <p>Jl. Uluwatu Gang Buanasari No. 88</p>
                        <p>Jimbaran, Bali</p>
                        <p>+62 812 3133 1403</p>
                        <p>reception@jimsresidence.com</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="bg-primary-light px-5 py-3 inline-block mb-4">
                        <p class="text-xs tracking-widest uppercase text-primary font-medium">Invoice</p>
                        <p class="font-serif text-2xl text-primary">#INV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="text-xs text-stone-500 space-y-2">
                        <div class="flex justify-end items-baseline">
                            <span class="text-stone-400 min-w-20">Issue Date</span>
                            <span class="text-stone-700 font-medium text-right min-w-28">{{ now()->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-end items-baseline">
                            <span class="text-stone-400 min-w-20">Due Date</span>
                            <span class="text-stone-700 font-medium text-right min-w-28">{{ $booking->check_out->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-end items-baseline">
                            <span class="text-stone-400 min-w-20">Status</span>
                            <span class="text-right min-w-28">
                                <span class="{{ $booking->is_fully_paid ? 'bg-primary-light text-primary' : 'bg-amber-100 text-amber-500' }} text-xs px-2 py-0.5 font-medium">
                                    {{ $booking->is_fully_paid ? 'Paid' : 'Unpaid' }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guest & Stay Info -->
            <div class="no-break grid grid-cols-2 gap-px bg-stone-100 border-b border-stone-100">
                <div class="bg-white px-10 py-6">
                    <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Billed To</p>
                    <p class="font-serif text-xl text-stone-800 mb-1">{{ $booking->guest->full_name }}</p>
                    <div class="text-xs text-stone-500 space-y-0.5">
                        @if($booking->guest->email)
                            <p>{{ $booking->guest->email }}</p>
                        @endif
                        @if($booking->guest->phone)
                            <p>{{ $booking->guest->phone }}</p>
                        @endif
                        @if($booking->guest->address)
                            <p>{{ $booking->guest->address }}</p>
                        @endif
                    </div>
                </div>
                <div class="bg-white px-10 py-6">
                    <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Stay Details</p>
                    <div class="text-xs text-stone-600 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-stone-400">Room</span>
                            <span class="font-medium">{{ $booking->room->room_number }} — {{ $booking->room->roomType->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Check-in</span>
                            <span class="font-medium">{{ $booking->check_in->format('j F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Check-out</span>
                            <span class="font-medium">{{ $booking->check_out->format('j F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-stone-400">Duration</span>
                            <span class="font-medium">{{ $booking->duration_label }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Line Items -->
            <div class="no-break px-10 py-6">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-4">Charges</p>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-stone-200">
                            <th class="text-left text-xs tracking-widest uppercase text-stone-400 pb-3 font-medium">Description</th>
                            <th class="text-right text-xs tracking-widest uppercase text-stone-400 pb-3 font-medium">Qty</th>
                            <th class="text-right text-xs tracking-widest uppercase text-stone-400 pb-3 font-medium">Unit</th>
                            <th class="text-right text-xs tracking-widest uppercase text-stone-400 pb-3 font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <tr>
                            <td class="py-3 text-stone-700">
                                {{ $booking->room->roomType->name }} Room — {{ ucfirst($booking->duration_type) }} Rate
                            </td>
                            <td class="py-3 text-right text-stone-500">{{ $booking->duration_value }}</td>
                            <td class="py-3 text-right text-stone-500">
                                @php
                                    $unitLabel = match($booking->duration_type) { 'daily' => 'Days', 'weekly' => 'Weeks', default => 'Months' };
                                    $unitPrice = $booking->total_price / max(1, $booking->duration_value);
                                @endphp
                                Rp {{ number_format($unitPrice, 0, ',', '.') }}/{{ $unitLabel }}
                            </td>
                            <td class="py-3 text-right font-medium text-stone-800">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                        @if($booking->discount_amount > 0)
                        <tr>
                            <td class="py-3 text-stone-400 italic">
                                @if($booking->discount_type === 'percentage')
                                    Discount: {{ number_format($booking->discount_value, 0, ',', '.') }}%
                                @else
                                    Discount: Fixed amount
                                @endif
                            </td>
                            <td class="py-3 text-right text-stone-400">—</td>
                            <td class="py-3 text-right text-stone-400">—</td>
                            <td class="py-3 text-right font-medium text-primary">
                                –Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="no-break px-10 pb-8">
                <div class="border-t border-stone-200 pt-5 space-y-2 max-w-xs ml-auto text-sm">
                    <div class="flex justify-between text-stone-500">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($booking->final_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-stone-500">
                        <span>Paid</span>
                        <span class="text-primary">Rp {{ number_format($booking->total_paid, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t border-stone-300 pt-3 flex justify-between font-medium text-stone-800">
                        <span class="text-base">Total Due</span>
                        <span class="font-serif text-2xl">Rp {{ number_format($booking->remaining, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="no-break px-10 pb-8 grid grid-cols-1 gap-8 border-t border-stone-100 pt-6">
                <div>
                    <p class="text-xs tracking-widest uppercase text-stone-400 mb-2">Notes</p>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Thank you for staying at Jim's Residence. We hope to welcome you back soon.
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="no-break bg-primary px-10 py-5 flex items-center justify-between">
                <div>
                    <p class="font-serif text-lg text-white">Jim's Residence</p>
                    <p class="text-xs text-green-300 mt-0.5">Jl. Uluwatu Gang Buanasari No. 88, Jimbaran, Bali</p>
                    <p class="text-xs text-green-300 mt-0.5">reception@jimsresidence.com</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-green-300 tracking-widest uppercase">Invoice</p>
                    <p class="text-white text-sm font-medium">#INV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>

        </div>
        <div class="pb-12" style="display:block"></div>
    </body>
</html>