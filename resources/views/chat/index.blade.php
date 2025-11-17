<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Live Chat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex h-[70vh]">
                    <div class="w-1/3 border-r border-gray-200 dark:border-gray-700 flex flex-col">
                        <div class="p-4 border-b dark:border-gray-700">
                            <h3 class="font-semibold text-gray-900 dark:text-white">Daftar Kontak</h3>
                        </div>
                        <div class="overflow-y-auto flex-1">
                            @forelse ($kontak as $k)
                                <a href="{{ route('chat.show', $k->id_user) }}"
                                    class="flex items-center space-x-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700 border-b dark:border-gray-700
                                      {{ (request()->routeIs('chat.show') && request()->route('userId') == $k->id_user) ? 'bg-gray-100 dark:bg-gray-700' : '' }}">

                                    <div
                                        class="h-10 w-10 rounded-full bg-indigo-500 text-white flex items-center justify-center text-sm font-bold">
                                        {{ substr($k->username, 0, 1) }}
                                    </div>

                                    <div>
                                        <div class="font-semibold text-gray-900 dark:text-white">{{ $k->username }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $k->jabatan == 'pt' ? 'Personal Trainer' : 'Pelanggan' }}
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="p-4 text-gray-500">Tidak ada kontak ditemukan.</p>
                            @endforelse

                        </div>
                    </div>

                    <div class="w-2/3 flex flex-col">

                        @if ($selectedUser)
                            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ $selectedUser->username }}</h3>
                            </div>

                            <div class="flex-1 p-6 overflow-y-auto space-y-4">
                                @forelse ($messages as $message)

                                    @if ($message->id_pengirim == Auth::id())
                                        <div class="flex justify-end">
                                            <div class="bg-indigo-600 text-white p-3 rounded-lg max-w-xs">
                                                <p>{{ $message->pesan }}</p>
                                                <span class="text-xs text-indigo-200 block text-right mt-1">
                                                    {{ $message->waktu_kirim->format('H:i') }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex justify-start">
                                            <div
                                                class="bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white p-3 rounded-lg max-w-xs">
                                                <p>{{ $message->pesan }}</p>
                                                <span class="text-xs text-gray-500 dark:text-gray-400 block text-left mt-1">
                                                    {{ $message->waktu_kirim->format('H:i') }}
                                                </span>
                                            </div>
                                        </div>
                                    @endif

                                @empty
                                    <div class="flex justify-center items-center h-full">
                                        <p class="text-gray-500">Mulai percakapan...</p>
                                    </div>
                                @endforelse
                            </div>

                            <div class="p-4 bg-gray-50 dark:bg-gray-700 border-t dark:border-gray-600">
                                <form action="{{ route('chat.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_penerima" value="{{ $selectedUser->id_user }}">
                                    <div class="flex space-x-3">
                                        <input type="text" name="pesan"
                                            class="flex-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                                            placeholder="Ketik pesan Anda..." required>
                                        <button type="submit"
                                            class="px-4 py-2 bg-indigo-600 border rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                                            Kirim
                                        </button>
                                    </div>
                                </form>
                            </div>

                        @else
                            <div class="flex-1 p-6 overflow-y-auto">
                                <div class="flex justify-center items-center h-full">
                                    <p class="text-gray-500">Pilih kontak di sebelah kiri untuk memulai obrolan.</p>
                                </div>
                            </div>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>