<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student | Tuition Balance</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="min-h-screen flex bg-slate-50">

    @include('student.layouts.sidebar')

    <main class="flex-1 overflow-y-auto">

        <!-- Header -->
        <section class="relative overflow-hidden rounded-3xl bg-[#057E2E] p-8 shadow-xl m-4 lg:m-8">
            <div class="relative z-10">
                <h1 class="text-3xl font-semibold text-white">
                    Tuition Balance
                </h1>
                <p class="text-white mt-2 text-sm">
                    {{ $user->name ?? 'Student' }}
                </p>
            </div>
        </section>

        <!-- Summary Cards -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 m-4 lg:m-8">

            <!-- Total Tuition -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest">
                    Total Tuition
                </p>
                <h2 class="mt-4 text-3xl font-bold text-slate-800">
                    ₱{{ number_format($totalTuition ?? 0, 2) }}
                </h2>
            </div>

            <!-- Total Paid -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest">
                    Total Paid
                </p>
                <h2 class="mt-4 text-3xl font-bold text-green-600">
                    ₱{{ number_format($totalPaid ?? 0, 2) }}
                </h2>
            </div>

            <!-- Remaining Balance -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest">
                    Remaining Balance
                </p>

                <div class="mt-4 flex items-center justify-between">
                    <h2 class="text-3xl font-bold {{ ($balance ?? 0) <= 0 ? 'text-green-600' : 'text-red-600' }}">
                        ₱{{ number_format($balance ?? 0, 2) }}
                    </h2>

                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        {{ ($balance ?? 0) <= 0
                            ? 'bg-green-100 text-green-700'
                            : 'bg-red-100 text-red-700' }}">
                        {{ ($balance ?? 0) <= 0 ? 'Fully Paid' : 'With Balance' }}
                    </span>
                </div>
            </div>

        </section>

        <!-- Payment History Table -->
        <section class="m-4 lg:m-8">
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-600">Date</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-600">Amount</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-600">Payment Method</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-600">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($payments ?? [] as $payment)
                            <tr>
                                <td class="px-6 py-4">
                                    {{ $payment->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 font-semibold">
                                    ₱{{ number_format($payment->amount, 2) }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ ucfirst($payment->payment_method) }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-xs font-medium
                                        {{ $payment->status == 'approved'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    No payment history found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>
</html>
