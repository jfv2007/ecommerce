<x-admin-layout :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'route' => route('admin.dashboard'),
    ],
    [
        'name' => 'Potadas',
        'route' => route('admin.covers.index'),
    ],
    [
        'name' => 'Editar',
    ]
]">

    <form action="{{ route('admin.covers.update', $cover) }}" 
        method="POST"
        enctype="multipart/form-data"
        >
        @csrf
        @method('PUT')

        <figure class="relative mb-4">
            <x-validation-errors class="mb-4"/>
            <div class="absolute top-8 right-8">
                <label class="flex items-center px-4 py-2 rounded-lg bg-white cursor-pointer text-gray-700">
                    <i class="fas fa-camera mr-2"></i>
                    Actualizar imagen

                    <input type="file" class="hidden" accept="image/*" name="image"  onchange="previewImage(event, '#imgPreview')" >

                </label>
            </div>
            <img src="{{ $cover->image }}" alt="Portada"
                class="aspect-[3/1] w-full object-cover object-center"
                id="imgPreview">
        </figure>

        <div class="mb-4">
            <label for="">
                Titulo
            </label>
            <x-input name="title" value="{{ old('title', $cover->title ) }}" class="w-full" placeholder="Por favor ingrese el Titulo de la portada" />
        </div>

        <div class="mb-4">
            <label >
                Fecha de Incio
            </label>

             <x-input type="date" name="start_at" value="{{ old('start_at', $cover->start_at->format('Y-m-d') ) }}" class="w-full"  />

        </div>

        <div class="mb-4">
            <label >
                Fecha Fin
            </label>

             <x-input type="date" name="end_at" value="{{ old('end_at', $cover->end_at ? $cover->end_at->format('Y-m-d') : '' ) }}" class="w-full"  />
        </div>

        <div class="mb-4 flex space-x-2">
             <label >
                Activo
            </label>

             <x-input type="radio" name="is_active" value="1"   
                :checked="$cover->is_active ==1" />

            <label >
                Inactivo
            </label>

             <x-input type="radio" name="is_active" value="0"   
                :checked="$cover->is_active ==0"/>
        </div>

        <div class="flex justify-end">
            <x-button>
                Actualizar Portada
            </x-button>
        </div>


    </form>

    @push('js')
        <script>
            function previewImage(event, querySelector) {

                //Recuperamos el input que desencadeno la acción
                let input = event.target;

                //Recuperamos la etiqueta img donde cargaremos la imagen
                let imgPreview = document.querySelector(querySelector);

                // Verificamos si existe una imagen seleccionada
                if (!input.files.length) return

                //Recuperamos el archivo subido
                let file = input.files[0];

                //Creamos la url
                let objectURL = URL.createObjectURL(file);

                //Modificamos el atributo src de la etiqueta img
                imgPreview.src = objectURL;

            }
        </script>
    @endpush
</x-admin-layout>