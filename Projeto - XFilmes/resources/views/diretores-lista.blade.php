<x-base-layout>
    <!-- Card Blog -->
    <div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">
        <!-- Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($diretores as $diretor)
                <!-- Card -->
                <div class="group flex flex-col h-full bg-white border border-gray-500 shadow-2xs rounded-xl">
                    <div class="h-52 flex flex-col justify-center items-center bg-green-600 rounded-t-xl">
                        <svg class="size-28" width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="56" height="56" rx="10" fill="white" />
                            <path d="M28 20l6 12-6 12-6-12 6-12z" fill="currentColor"/>
                            <circle cx="28" cy="32" r="4" fill="white"/>
                        </svg>
                    </div>
                    <div class="p-4 md:p-6">
                        <span class="block mb-1 text-xs font-semibold uppercase text-green-600 dark:text-green-500">
                            Diretor
                        </span>
                        <h3 class="text-xl font-semibold text-gray-800">
                            {{$diretor->nome}}
                        </h3>
                        <p class="mt-3 text-gray-500 dark:text-neutral-500">
                            {{ Str::limit($diretor->descricao, 100) }}
                        </p>
                    </div>
                    <div class="mt-auto flex border-t border-gray-200 divide-x divide-gray-200">
                        <a class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-b-xl bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none"
                            href="{{route('detalhes-diretor', $diretor)}}">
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