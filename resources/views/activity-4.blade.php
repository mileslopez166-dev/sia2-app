<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ __('Activity 4') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('View or download the attached activity file.') }}
                </p>
            </div>

            <a
                href="{{ asset('docs/activity-4.pdf') }}"
                download
                class="inline-flex items-center justify-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-gray-700 focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-gray-900"
            >
                {{ __('Download PDF') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <iframe
                    src="{{ asset('docs/activity-4.pdf') }}"
                    title="{{ __('Activity 4 PDF') }}"
                    class="h-[75vh] w-full border-0"
                ></iframe>
            </div>
        </div>
    </div>
</x-app-layout>
