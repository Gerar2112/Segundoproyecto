<x-app-layout>
    <div class="max-w-4x1 mx-auto px-4">
    <h1 class="text-3x1 font-bold mb-4">About Page </h1>
    <h2>Hola desde el controlador de post </h2>
    <h3>El valor ingresado del parametro es: {{$parametro}}</h3>
    <x-alert2 type="Warning" class="mb-4">
        <x-slot name="title">Titulo de la alerta </x-slot>
        Este es un mensaje personalizado
</x-alert2>
<p>Hola mundo</p>

<x-button type='success' id="success">Boton de inicio</x-button>
<x-button type='danger' id='danger'>Boton de danger</x-button>
<x-button type='warning' id='warning'>boton de warning</x-button>
        </x-slot>
    
        </h1>    
    </div> 
 @if(!@empty($nombre))
     <h4> el nombre ingresado es: {{$nombre}}</h4>
     @endif
 @endempty)
</x-app-layout>