<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notifications') }} ({{ Auth::user()->unReadNotifications->count() }})
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">


                    <div
                        class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                        <table class="w-full text-sm text-left rtl:text-right text-body">
                            <thead
                                class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Content
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Received
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Read or unread
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Mark as read
                                    </th>
                                    <th scope="col" class="px-6 py-3 font-medium">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (Auth::user()->notifications as $notification)
                                    <tr class="bg-neutral-primary border-b border-default">
                                        <td class="px-6 py-4">
                                            {{ $notification->data['message'] ?? '' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <a class="text-blue-600 underline"
                                                href="mailto:">{{ $notification->created_at->format('d/m/Y') ?? '' }}</a>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($notification->read_at === null)
                                                <span class="text-gray-500">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                            @else
                                                <span style="color:#34B7F1;">
                                                    <i class="fa-solid fa-check-double"></i>
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($notification->read_at === null)
                                                <a href="{{ route('dashboard.notifications.read', $notification->id) }}"
                                                    class="text-blue-600 underline">
                                                    Mark as read
                                                </a>
                                            @else
                                                <span class="text-green-600">Read</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <form class="inline"
                                                action="{{ route('dashboard.deleted_notification', $notification->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('delete')
                                                <x-danger-button onclick="return confirm('Are You Sure ?')"><i
                                                        class="fas fa-trash-can me-1"></i>

                                                </x-danger-button>
                                            </form>
                                        </td>

                                    @empty
                                    <tr class="bg-neutral-primary border-b border-default">
                                        <td colspan="6" class="px-6 py-4">No Data Found !</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
