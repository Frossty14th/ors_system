<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between items-center">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        OCN Details: <span class="text-blue-600">{{ $request->case_no }}</span>
      </h2>
      <a href="{{ route('requests.index') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-blue-600 transition">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Records List
      </a>
    </div>
  </x-slot>

  <div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

      @if(session('success'))
      <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 shadow-sm rounded-r-lg">
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
          </svg>
          <span class="font-bold">{{ session('success') }}</span>
        </div>
      </div>
      @endif

      <div class="bg-white shadow-2xl sm:rounded-xl overflow-hidden border border-gray-100">
        <div class="h-2 bg-blue-600 w-full"></div>

        <div class="p-8">
          <div class="flex justify-between items-start mb-8 pb-6 border-b border-gray-100">
            <div>
              <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Requesting Personnel</h3>
              <p class="text-xl font-bold text-gray-900">{{ $request->requestor_name }}</p>
              <p class="text-sm text-gray-500 font-mono italic">Emp ID: {{ $request->employee_no }}</p>
            </div>
            <div class="text-right">
              <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Submission Date</h3>
              <p class="text-lg font-medium text-gray-800">{{ $request->created_at->format('M d, Y') }}</p>
              <p class="text-sm text-gray-500">{{ $request->created_at->format('h:i A') }}</p>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
              <h4 class="text-xs font-bold text-gray-500 uppercase mb-2">Hospital Case #</h4>
              <p class="text-lg font-mono font-bold text-gray-900">{{ $request->case_no }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
              <h4 class="text-xs font-bold text-gray-500 uppercase mb-2">Patient Full Name</h4>
              <p class="text-lg font-semibold text-gray-900">{{ $request->last_name }}, {{ $request->first_name }}</p>
            </div>
            <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
              <h4 class="text-xs font-bold text-blue-500 uppercase mb-2">Department</h4>
              <p class="text-lg font-bold text-blue-900">{{ $request->concern_department }}</p>
            </div>
          </div>

          <div class="mb-10">
            <h4 class="text-xs font-bold text-gray-400 uppercase mb-3">Reason for Request / Remarks</h4>
            <div class="bg-yellow-50 p-6 rounded-xl border border-yellow-100 relative">
              <svg class="absolute top-2 left-2 w-6 h-6 text-yellow-200" fill="currentColor" viewBox="0 0 20 20">
                <path d="M14 6a4 4 0 01-4.899 3.899l-1.955 1.955a.5.5 0 01-.353.146H5v1.5a.5.5 0 01-.5.5h-2a.5.5 0 01-.5-.5v-2.293a.5.5 0 01.146-.353l3.955-3.955A4 4 0 1114 6zm-4-2a.75.75 0 000 1.5.5.5 0 01.5.5.75.75 0 001.5 0 2 2 0 00-2-2z"></path>
              </svg>
              <p class="text-gray-700 italic leading-relaxed pl-4">
                "{{ $request->purpose }}"
              </p>
            </div>
          </div>

          <div class="mt-8 flex flex-col md:flex-row justify-between items-center p-6 bg-gray-50 rounded-2xl border border-gray-200 gap-4">
            <div>
              <button onclick="window.print()" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Print Official OCN
              </button>
            </div>

            <div class="flex items-center space-x-3">
              @if($request->status == 'pending')
              <form action="{{ route('requests.updateStatus', $request->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="approved">
                <button type="submit" class="px-8 py-2.5 bg-green-600 text-white rounded-lg font-bold hover:bg-green-700 shadow-md transition-all duration-200">
                  Approve OCN
                </button>
              </form>

              <form action="{{ route('requests.updateStatus', $request->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="approved">

                <button type="submit" class="bg-green-500 text-white px-10 py-3 rounded font-bold shadow-lg hover:bg-green-600 transition">
                  APPROVE OCN
                </button>

              </form>
              @else
              <div class="flex flex-col items-end">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Processing Result</span>
                <span class="text-xl font-black {{ $request->status == 'approved' ? 'text-green-600' : 'text-red-600' }}">
                  {{ strtoupper($request->status) }}
                </span>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>