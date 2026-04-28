<x-app-layout>
    <div class="py-6 bg-gray-100 min-h-screen">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">

            <h1 class="text-2xl font-black text-gray-800 mb-6 uppercase tracking-tight">Live Dashboard</h1>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
                @php
                $cards = [
                ['label' => 'Resubmit', 'key' => 'resubmit', 'color' => 'border-orange-500'],
                ['label' => 'For Verifying', 'key' => 'verifying', 'color' => 'border-blue-500'],
                ['label' => 'For Approval', 'key' => 'approval', 'color' => 'border-yellow-500'],
                ['label' => 'Processing', 'key' => 'processing', 'color' => 'border-indigo-500'],
                ['label' => 'Cancelled', 'key' => 'cancelled', 'color' => 'border-red-500'],
                ['label' => 'Completed', 'key' => 'completed', 'color' => 'border-green-500'],
                ];
                @endphp

                @foreach($cards as $card)
                <div class="bg-white p-6 rounded-xl shadow-sm border-b-4 {{ $card['color'] }}">
                    <p class="text-xs font-bold text-gray-400 uppercase">{{ $card['label'] }}</p>
                    <p class="text-3xl font-black text-gray-800">{{ $counts[$card['key']] ?? 0 }}</p>
                </div>
                @endforeach
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                    <h3 class="font-bold text-gray-700">Active Request Feed</h3>
                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-full animate-pulse font-bold">● LIVE UPDATES</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                            <tr>
                                <th class="px-6 py-4">Doc No / Case</th>
                                <th class="px-6 py-4">Patient Name</th>
                                <th class="px-6 py-4">Department</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Submitted</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($live_requests as $live)
                            <tr class="hover:bg-blue-50 transition pointer-cursor" onclick="window.location='{{ route('requests.show', $live->id) }}'">
                                <td class="px-6 py-4 font-bold text-blue-600">{{ $live->document_no ?? $live->case_no }}</td>
                                <td class="px-6 py-4 font-medium">{{ $live->last_name }}, {{ $live->first_name }}</td>
                                <td class="px-6 py-4 italic text-gray-600">{{ $live->concern_department }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-xs font-bold uppercase 
                                        {{ $live->status == 'pending' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $live->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400">{{ $live->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-400">No active requests found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>