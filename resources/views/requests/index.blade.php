<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between items-center">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('OCN Request Records') }}
      </h2>
      <a href="{{ route('requests.ocn') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
        + New Request
      </a>
    </div>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      @if(session('success'))
      <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm">
        {{ session('success') }}
      </div>
      @endif

      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Case No</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient Name</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @foreach($requests as $req)
            <tr>
              <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $req->created_at->format('M d, Y') }}</td>
              <td class="px-6 py-4 text-sm font-bold">{{ $req->case_no }}</td>
              <td class="px-6 py-4 text-sm">{{ $req->last_name }}, {{ $req->first_name }}</td>
              <td class="px-6 py-4 text-sm">{{ $req->concern_department }}</td>

              <td class="px-6 py-4 whitespace-nowrap">
                @if($req->status == 'pending')
                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                  Pending
                </span>
                @elseif($req->status == 'approved')
                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                  Approved
                </span>
                @else
                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                  {{ ucfirst($req->status) }}
                </span>
                @endif
              </td>

              <td class="px-6 py-4 text-sm font-medium">
                <a href="{{ route('requests.show', $req->id) }}" class="text-indigo-600 hover:text-indigo-900">
                  View Details
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
          <
            </table>

            @if($requests->isEmpty())
            <p class="text-center py-4 text-gray-500">No records found. Start by creating a new request!</p>
            @endif
      </div>
    </div>
  </div>
</x-app-layout>