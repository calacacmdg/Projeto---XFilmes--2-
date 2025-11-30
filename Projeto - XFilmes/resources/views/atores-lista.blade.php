<x-base-layout>
    <!-- Card Blog -->
    <div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">
        <!-- Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($atores as $ator)
                <!-- Card -->
                <div class="group flex flex-col h-full bg-white border border-gray-500 shadow-2xs rounded-xl">
                    <div class="h-52 flex flex-col justify-center items-center bg-red-600 rounded-t-xl">
                        <svg class="size-28" width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="56" height="56" rx="10" fill="white" />
                            <circle cx="28" cy="20" r="6" fill="currentColor"/>
                            <path d="M20 40h16v4H20z" fill="currentColor"/>
                            <path d="M24 30h8v10h-8z" fill="currentColor"/>
                        </svg>
                    </div>
                    <div class="p-4 md:p-6">
                        <span class="block mb-1 text-xs font-semibold uppercase text-red-600 dark:text-red-500">
                            Ator/Atriz
                        </span>
                        <h3 class="text-xl font-semibold text-gray-800">
                            {{$ator->nome}}
                        </h3>
                        <p class="mt-3 text-gray-500 dark:text-neutral-500">
                            {{ Str::limit($ator->descricao, 100) }}
                        </p>
                    </div>
                    <div class="mt-auto flex border-t border-gray-200 divide-x divide-gray-200">
                        <a class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-b-xl bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none"
                            href="{{route('detalhes-ator', $ator)}}">
                            Ver detalhes
                        </a>
                    </div>
                </div>
                <!-- End Card -->
            @endforeach
        </div>
        <!-- End Grid -->
    </div>
    <!-- End Card Blog -->
</x-base-layout>