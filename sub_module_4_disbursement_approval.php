<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disbursement Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .modal {
            display: none;
            background-color: rgba(0, 0, 0, 0.6); /* Darker overlay */
        }
    </style>
</head>
<body class="bg-slate-50 font-sans leading-normal tracking-normal">

    <div class="container mx-auto p-8">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white rounded-2xl shadow-lg p-8 transform transition-transform duration-300 hover:scale-105">
                <h3 class="text-gray-500 text-sm font-semibold uppercase mb-3">Total Disbursement</h3>
                <p class="text-4xl font-extrabold text-slate-900">$250,000</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-8 transform transition-transform duration-300 hover:scale-105">
                <h3 class="text-gray-500 text-sm font-semibold uppercase mb-3">Total Completed Transactions</h3>
                <p class="text-4xl font-extrabold text-slate-900">4,521</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-8 transform transition-transform duration-300 hover:scale-105">
                <h3 class="text-gray-500 text-sm font-semibold uppercase mb-3">Pending Requests</h3>
                <p class="text-4xl font-extrabold text-amber-500">12</p>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-slate-900 mb-6">Pending Approvals</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-slate-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Ticket #</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Payment Method</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Due Date</th>
                            <th scope="col" class="relative px-6 py-4">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr class="hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">John Doe</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">TICKET-12345</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">$500.00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Cash</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2025-10-01</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button onclick="showModal()" class="text-indigo-600 hover:text-indigo-800 font-bold transition-colors duration-200">Approve</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div id="confirmation-modal" class="modal fixed inset-0 z-50 overflow-y-auto h-full w-full flex justify-center items-center">
        <div class="bg-white rounded-xl shadow-2xl p-8 w-96 transform transition-transform duration-300">
            <h3 class="text-2xl font-bold text-gray-900 mb-4 text-center">Confirm Disbursement</h3>
            <p class="text-base text-gray-600 mb-8 text-center">Are you sure you want to approve this disbursement of <span id="modal-amount" class="font-bold text-gray-800">$500.00</span> to <span id="modal-name" class="font-bold text-gray-800">John Doe</span>?</p>
            <div class="flex justify-center gap-4">
                <button onclick="hideModal()" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors duration-200 font-semibold">No</button>
                <button onclick="approveDisbursement()" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200 font-semibold">Yes</button>
            </div>
        </div>
    </div>

    <script src="ayout/resources/js/disbursement.js"></script>
</body>
</html>