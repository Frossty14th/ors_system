<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Official Charge Note (OCN)') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('requests.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="bg-white p-8 shadow-sm rounded-xl border border-gray-200">
                    <div class="border-b border-gray-100 pb-4 mb-6">
                        <h3 class="text-lg font-bold text-blue-600">Request Information</h3>
                        <p class="text-sm text-gray-500">Document tracking and department routing</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Document No.</label>
                            <input type="text" name="document_no" placeholder="e.g. OCN-2026-001" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Concerned Department</label>
                            <select name="concern_department" class="w-full border-gray-300 rounded-lg shadow-sm">
                                <option value="">-- Select Department --</option>
                                <option value="HIS">HIS (Hospital Info System)</option>
                                <option value="MMS">MMS (Materials Management)</option>
                                <option value="PIS">PIS (Pharmacy System)</option>
                                <option value="FMS">FMS (Financial Management)</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Items & Quantity</label>
                            <textarea name="items_list" rows="3" placeholder="Example: 10x Gloves, 5x Syringes..." class="w-full border-gray-300 rounded-lg shadow-sm"></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 shadow-sm rounded-xl border border-gray-200">
                    <div class="border-b border-gray-100 pb-4 mb-6">
                        <h3 class="text-lg font-bold text-blue-600">Patient & Requestor Details</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <label class="block text-xs font-black uppercase text-gray-400 mb-1">Requestor Name</label>
                            <p class="font-bold text-gray-800">{{ Auth::user()->name }}</p>
                            <input type="hidden" name="requestor_name" value="{{ Auth::user()->name }}">
                        </div>

                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-2">PX. Category</label>
                            <select name="px_category" class="w-full border-gray-300 rounded-lg shadow-sm">
                                <option value="Emergency">Emergency</option>
                                <option value="In-Patient">In-Patient</option>
                                <option value="Out-Patient">Out-Patient</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Case No.</label>
                            <input type="text" name="case_no" class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">First Name</label>
                            <input type="text" name="first_name" class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Middle Name</label>
                            <input type="text" name="middle_name" class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Last Name</label>
                            <input type="text" name="last_name" class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-10 py-4 bg-blue-600 text-white font-black rounded-xl shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1">
                        SUBMIT FOR VERIFICATION
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>