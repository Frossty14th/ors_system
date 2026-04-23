<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New OCN Request') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-8">
                <form action="{{ route('ocn.store') }}" method="POST">
                    @csrf
                    
                    <div class="space-y-6">
                         <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Requestor Name</label>
                                <input type="text" value="{{ Auth::user()->name }}" class="mt-1 block w-full border-gray-300 bg-gray-100 rounded-md shadow-sm" readonly>
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Requisition Date & Time</label>
                                <input type="text" value="{{ date('m/d/Y h:i A') }}" class="mt-1 block w-full border-gray-300 bg-gray-100 rounded-md shadow-sm" readonly>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block font-medium text-sm text-gray-700">PX. Category</label>
                                <select name="px_category" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option>Emergency</option>
                                    <option>Outpatient</option>
                                    <option>Inpatient</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Case No.</label>
                                <input type="text" name="case_no" placeholder="Enter Case No." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block font-medium text-sm text-gray-700">First Name</label>
                                <input type="text" name="first_name" placeholder="Enter First Name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Middle Name</label>
                                <input type="text" name="middle_name" placeholder="Enter Middle Name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Last Name</label>
                                <input type="text" name="last_name" placeholder="Enter Last Name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Reason for Request</label>
                                <textarea name="purpose" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="State reason..."></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end mt-6">
                        <button type="submit" class="bg-green-800 hover:bg-green-900 text-white font-bold py-2 px-6 rounded-lg shadow-md">
                            Submit Request
                        </button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>
</x-app-layout>