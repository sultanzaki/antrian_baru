<div>
<div class="container mx-auto py-1 p-4">
<div class="mb-4 border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px" role="tablist">
            <li class="mr-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg {{ $activeTab === 'log_user' ? 'border-blue-500 text-blue-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}" 
                        wire:click="changeTab('log_user')" type="button">
                    Log User
                </button>
            </li>
            <li class="mr-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg {{ $activeTab === 'log_laravel' ? 'border-blue-500 text-blue-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}"
                        wire:click="changeTab('log_laravel')" type="button">
                    Log Laravel
                </button>
            </li>
        </ul>
    </div>
    @if($activeTab === 'log_laravel')
        <h2 class="text-lg font-bold mb-4">Log Laravel</h2>
            <div class="bg-gray-900 text-green-400 p-4 rounded-lg overflow-y-auto h-screen" style="font-family: monospace;">
                <pre>{{ $logs }}</pre>
            </div>
    @elseif ($activeTab === 'log_user')
        <h2 class="text-lg font-bold mb-4">Log User</h2>
        <div class="overflow-x-auto shadow-md sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Log Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($logs_user as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                {{ $log->causer ? $log->causer->name : 'System' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $log->event === 'Loket' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $log->event === 'Touchscreen' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ !in_array($log->event, ['Loket', 'Touchscreen']) ? 'bg-gray-100 text-gray-800' : '' }}">
                                {{ $log->event }}
                            </span>
                            {{ $log->description }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- PAGINATE -->
        <div class="mt-4">
            {{ $logs_user->links() }}
        </div>
    @endif
</div>
</div>
