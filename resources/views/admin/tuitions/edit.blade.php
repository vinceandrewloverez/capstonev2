<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Tuition Fee</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex bg-gray-50 font-sans">

    @include('admin.layouts.sidebar')

    <main class="flex-1 p-8">

        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800">
                Edit Grade {{ $fee->grade_level }} Fee Structure
            </h1>
            <p class="text-gray-500 mt-1">
                Update tuition and miscellaneous breakdown
            </p>
        </div>

        @php
            $breakdown = $fee->breakdown ?? [];
        @endphp

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <form action="{{ route('admin.tuitions.update', $fee) }}" method="POST"> @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    {{-- Left Side --}}
                    <div class="space-y-6">

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Grade Level
                            </label>

                            <select name="grade_level"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-green-500">

                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $fee->grade_level == $i ? 'selected' : '' }}>
                                        Grade {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Tuition Fee
                            </label>

                            <input type="number" name="tuition_fee" step="0.01" value="{{ $fee->tuition_fee }}"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 border focus:ring-2 focus:ring-green-500">
                        </div>

                    </div>

                    {{-- Right Side --}}
                    <div class="space-y-4 bg-gray-50 p-6 rounded-2xl border border-dashed border-gray-300">

                        <h3 class="font-bold text-gray-800">Miscellaneous Breakdown</h3>

                        @php
                            $fields = [
                                'registration' => 'Registration',
                                'medical' => 'Medical/Dental',
                                'id_handbook' => 'ID / Handbook',
                                'computer' => 'Computer Fee',
                                'library' => 'Library Fee',
                                'athletics' => 'Athletics'
                            ];
                        @endphp

                        <div class="grid grid-cols-2 gap-4">
                            @foreach($fields as $key => $label)
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase">
                                        {{ $label }}
                                    </label>

                                    <input type="number" step="0.01" name="misc[{{ $key }}]"
                                        value="{{ $breakdown[$key] ?? 0 }}"
                                        class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm border focus:ring-2 focus:ring-green-500">
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-4 border-t mt-4 flex justify-between font-extrabold text-green-900">
                            <span>Estimated Total:</span>
                            <span id="liveTotal">
                                ₱{{ number_format($fee->tuition_fee + $fee->misc_total, 2) }}
                            </span>
                        </div>

                    </div>

                </div>

                <div class="flex gap-4 mt-10">
                    <a href="{{ route('admin.tuitions.index') }}"
                        class="flex-1 px-6 py-4 border-2 border-gray-200 rounded-2xl text-center font-bold">
                        Cancel
                    </a>

                    <button type="submit"
                        class="flex-1 px-6 py-4 bg-green-600 text-white rounded-2xl font-bold hover:bg-green-700">
                        Update Fee Structure
                    </button>
                </div>

            </form>
        </div>

    </main>

    <script>
        const form = document.querySelector('form');

        form.addEventListener('input', () => {
            const inputs = form.querySelectorAll('input[type="number"]');
            let total = 0;

            inputs.forEach(input => {
                total += parseFloat(input.value || 0);
            });

            document.getElementById('liveTotal').innerText =
                '₱' + total.toLocaleString(undefined, { minimumFractionDigits: 2 });
        });
    </script>

</body>

</html>