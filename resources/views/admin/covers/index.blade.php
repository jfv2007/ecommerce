<x-admin-layout :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard'),
    ],
    [
        'name' => 'Potadas',
    ],
]">

    <x-slot name="action">
        <a href="{{ route('admin.covers.create') }}" class="btn btn-blue">
            Nuevo
        </a>
    </x-slot>

    <ul class="space-y-4" id="covers">
        @foreach ($covers as $cover)
            <li class="bg-white rounded-lg shadow-lg overflow-hidden lg:flex cursor-move" data-id="{{ $cover->id }}">
                <img src="{{ $cover->image }}" alt=""
                    class="w-full lg:w-64 aspect-[3/1] object-cover object-center">
                <div class="p-4  lg:flex-1 lg:flex lg:justify-between lg:items-center space-y-3 lg:space-y-0">
                    <div>
                        <h1 class="font-semibold">
                            {{ $cover->title }}
                        </h1>
                        @if ($cover->is_active)
                        <span class="bg-green-100 text-green-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-green-900 dark:text-green-300">
                            Activo
                        </span>    
                        
                        @else
                            <span class="bg-red-100 text-red-800 text-sm font-medium me-2 px-2.5 py-0.5 rounded-sm dark:bg-red-900 dark:text-red-300">
                                Inactivo
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="text-sm font-bold">
                            Fecha de Inicio
                        </p>
                        <p>
                             {{ $cover->start_at->format('d-m-Y') }} 
                           {{--  {{ $cover->start_at }} --}}
                        </p>

                    </div>
                    <div>
                        <p class="text-sm font-bold">
                            Fecha de Finalizacion
                        </p>
                        <p>
                            {{ $cover->end_at ? $cover->end_at->format('d-m-Y') : '-' }} 
                           
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin.covers.edit', $cover) }}" class="btn btn-blue">
                            Editar
                        </a>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>

    @push('js')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.6/Sortable.min.js"></script>
        <script>
            new Sortable(covers, {
                animation: 150,
                ghostClass: 'bg-blue-100',
                store: {
                    set: (sortable) => {
                        const sorts = sortable.toArray();
                        console.log();
                         
                        axios.post("{{ route('api.sort.covers') }}", {
                            sorts: sorts
                        }).catch((erros) => {
                            console.log(error);
                        }); 
                        
                    }
                }
            });
        </script>
    @endpush

</x-admin-layout>
