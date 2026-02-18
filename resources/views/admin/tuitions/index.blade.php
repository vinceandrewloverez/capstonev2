<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin | Tuition Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex bg-gray-50 font-sans">



    {{-- Sidebar --}}
    @include('admin.layouts.sidebar')

    {{-- Main Content --}}
    <main class="flex-1 p-8">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-4xl font-bold text-gray-800">Tuition Configuration</h1>
                <p class="text-gray-500 mt-1">Set fee structures for each grade level</p>
            </div>
            <button id="openConfigModal"
                class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                {{-- Update the Form Action --}}
                <form action="{{ route('admin.tuitions.storeFee') }}" method="POST">
                    @csrf
                    {{-- Add error display for validation --}}
                    @if ($errors->any())
                        <div class="bg-red-100 text-red-700 p-4 mb-4 rounded-xl text-sm">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- ... rest of your form ... --}}
                </form>
                Add New Grade Fee
            </button>
        </div>

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Current Fee Overview --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h2 class="text-xl font-bold text-gray-800">Active Fee Structures</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Grade Level</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Base Tuition</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Total Misc</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Annual Total</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($feeStructures as $fee)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-green-700">Grade {{ $fee->grade_level }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-800">₱{{ number_format($fee->tuition_fee, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">₱1{{ number_format($fee->misc_total) }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="text-lg font-extrabold text-gray-900">₱{{ number_format($fee->tuition_fee + $fee->misc_total, 2) }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{route('admin.tuitions.edit', $fee->id) }}"
                                        class="text-indigo-600 hover:text-indigo-900 font-medium text-sm mr-3">
                                        Edit
                                    </a>
                                    <button class="text-red-600 hover:text-red-900 font-medium text-sm">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Configuration Modal --}}
        <div id="configModal"
            class="fixed inset-0 bg-black/60 hidden z-50 flex items-center justify-center p-4 backdrop-blur-sm">
            <div
                class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto p-8 transform transition-all scale-95 opacity-0 duration-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-3xl font-bold text-gray-800">Set Fees</h2>
                    <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="#" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        {{-- Left Column: Basic Info --}}
                        <div class="space-y-6">
                            <div class="bg-green-50 p-6 rounded-2xl">
                                <h3 class="text-green-800 font-bold mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    Target Level
                                </h3>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Select Grade Level</label>
                                <select name="grade_level"
                                    class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 outline-none border">
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}">Grade {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
                                <h3 class="text-gray-800 font-bold mb-4">Core Tuition</h3>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Tuition Fee Amount</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-3 text-gray-400 font-bold">₱</span>
                                    <input type="number" name="tuition_fee"
                                        class="w-full border-gray-200 rounded-xl pl-10 pr-4 py-3 focus:ring-2 focus:ring-green-500 outline-none border"
                                        placeholder="0.00">
                                </div>
                            </div>
                        </div>

                        {{-- Right Column: Itemized Misc --}}
                        <div class="space-y-4 bg-gray-50 p-6 rounded-2xl border border-dashed border-gray-300">
                            <h3 class="text-gray-800 font-bold mb-2">Miscellaneous Breakdown</h3>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label
                                        class="block text-[10px] uppercase font-bold text-gray-500">Registration</label>
                                    <input type="number" name="misc[registration]"
                                        class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm outline-none border focus:ring-2 focus:ring-green-500"
                                        placeholder="0">
                                </div>
                                <div>
                                    <label
                                        class="block text-[10px] uppercase font-bold text-gray-500">Medical/Dental</label>
                                    <input type="number" name="misc[medical]"
                                        class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm outline-none border focus:ring-2 focus:ring-green-500"
                                        placeholder="0">
                                </div>
                                <div>
                                    <label class="block text-[10px] uppercase font-bold text-gray-500">ID /
                                        Handbook</label>
                                    <input type="number" name="misc[id_handbook]"
                                        class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm outline-none border focus:ring-2 focus:ring-green-500"
                                        placeholder="0">
                                </div>
                                <div>
                                    <label class="block text-[10px] uppercase font-bold text-gray-500">Computer
                                        Fee</label>
                                    <input type="number" name="misc[computer]"
                                        class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm outline-none border focus:ring-2 focus:ring-green-500"
                                        placeholder="0">
                                </div>
                                <div>
                                    <label class="block text-[10px] uppercase font-bold text-gray-500">Library
                                        Fee</label>
                                    <input type="number" name="misc[library]"
                                        class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm outline-none border focus:ring-2 focus:ring-green-500"
                                        placeholder="0">
                                </div>
                                <div>
                                    <label class="block text-[10px] uppercase font-bold text-gray-500">Athletics</label>
                                    <input type="number" name="misc[athletics]"
                                        class="w-full border-gray-200 rounded-lg px-3 py-2 text-sm outline-none border focus:ring-2 focus:ring-green-500"
                                        placeholder="0">
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-200 mt-4">
                                <div class="flex justify-between items-center text-green-900 font-extrabold">
                                    <span>Estimated Total:</span>
                                    <span id="liveTotal">₱0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4 mt-10">
                        <button type="button" id="cancelModal"
                            class="flex-1 px-6 py-4 border-2 border-gray-200 rounded-2xl text-gray-600 font-bold hover:bg-gray-50 transition">Discard
                            Changes</button>
                        <button type="submit"
                            class="flex-1 px-6 py-4 bg-green-600 text-white rounded-2xl font-bold hover:bg-green-700 shadow-xl transition transform hover:-translate-y-1">Save
                            Fee Structure</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                    <h2 class="font-bold text-gray-800 tracking-tight">Breakdown of Miscellaneous Fees</h2>
                    <span class="text-[10px] font-bold px-2 py-1 rounded-lg bg-green-100 text-green-700 uppercase">Itemized</span>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-2">
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm border-b border-gray-50 py-1"><span class="text-gray-500">Registration Fee</span><span class="font-medium text-gray-800">₱2,000</span></div>
                            <div class="flex justify-between text-sm border-b border-gray-50 py-1"><span class="text-gray-500">Medical and Dental</span><span class="font-medium text-gray-800">₱600</span></div>
                            <div class="flex justify-between text-sm border-b border-gray-50 py-1"><span class="text-gray-500">ID Fee</span><span class="font-medium text-gray-800">₱250</span></div>
                            <div class="flex justify-between text-sm border-b border-gray-50 py-1"><span class="text-gray-500">AV / Computer Fee</span><span class="font-medium text-gray-800">₱2,000</span></div>
                            <div class="flex justify-between text-sm border-b border-gray-50 py-1"><span class="text-gray-500">Athletes / Energy Fee</span><span class="font-medium text-gray-800">₱1,200</span></div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm border-b border-gray-50 py-1"><span class="text-gray-500">HGP Modules</span><span class="font-medium text-gray-800">₱400</span></div>
                            <div class="flex justify-between text-sm border-b border-gray-50 py-1"><span class="text-gray-500">Learning / Testing Mats</span><span class="font-medium text-gray-800">₱1,000</span></div>
                            <div class="flex justify-between text-sm border-b border-gray-50 py-1"><span class="text-gray-500">Insurance / Handbook</span><span class="font-medium text-gray-800">₱350</span></div>
                            <div class="flex justify-between text-sm border-b border-gray-50 py-1"><span class="text-gray-500">Org & Membership Fees</span><span class="font-medium text-gray-800">₱450</span></div>
                            <div class="flex justify-between text-sm pt-2 mt-1">
                                <span class="font-bold text-gray-800">Sub-Total Misc</span>
                                <span class="font-bold text-green-700">₱8,550.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">
            <div class="max-w-sm bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
              
              <div class="h-2 bg-green-700"></div>
          
              <div class="p-8">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-6">
                  <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="id-5 13l4 4L19 7"></path>
                  </svg>
                </div>
          
                <h2 class="text-2xl font-bold text-gray-800 mb-3">Premium Integration</h2>
                <p class="text-gray-600 leading-relaxed mb-6">
                  Elevate your workflow with our optimized toolkit. Designed specifically for teams that value precision and speed.
                </p>
          
                <ul class="space-y-3 mb-8">
                  <li class="flex items-center text-sm text-gray-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-700 mr-2"></span>
                    Unlimited Cloud Storage
                  </li>
                  <li class="flex items-center text-sm text-gray-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-700 mr-2"></span>
                    24/7 Priority Support
                  </li>
                </ul>
          
                <button class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-3 px-6 rounded-xl transition duration-200 ease-in-out transform hover:-translate-y-1 shadow-md">
                  Get Started Now
                </button>
                
                <p class="text-center mt-4">
                  <a href="#" class="text-sm font-medium text-green-700 hover:text-green-900 transition-colors">
                    View all features &rarr;
                  </a>
                </p>
              </div>
            </div>
          </div>
    </main>

    <script>
        const modal = document.getElementById('configModal');
        const modalContent = modal.querySelector('div');
        const openBtn = document.getElementById('openConfigModal');
        const closeBtn = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelModal');

        function showModal() {
            modal.classList.remove('hidden');
            setTimeout(() => modalContent.classList.remove('scale-95', 'opacity-0'), 50);
        }

        function hideModal() {
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 200);
        }

        openBtn.addEventListener('click', showModal);
        [closeBtn, cancelBtn].forEach(btn => btn.addEventListener('click', hideModal));

        // Simple Live Calculator for the Admin
        const form = modal.querySelector('form');
        form.addEventListener('input', () => {
            const inputs = form.querySelectorAll('input[type="number"]');
            let total = 0;
            inputs.forEach(input => total += parseFloat(input.value || 0));
            document.getElementById('liveTotal').innerText = '₱' + total.toLocaleString(undefined, { minimumFractionDigits: 2 });
        });
    </script>
</body>

</html>