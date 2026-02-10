<x-app-layout>
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-3xl font-bold mb-4">About Page</h1>
        <h2>Hola desde el controlador de post</h2>
        <h3>El valor ingresado del parametro es: {{$parametro}}</h3>

        <x-alert2 type="warning" class="mb-4">
            <x-slot name="title">Titulo de la alerta</x-slot>
            Este es un mensaje personalizado
        </x-alert2>

        <p>Hola mundo</p>

        <x-button type="success" id="success">Boton de inicio</x-button>
        <x-button type="danger" id="danger">Boton de danger</x-button>
        <x-button type="warning" id="warning">Boton de warning</x-button>

        @if(!empty($nombre))
            <h4>El nombre ingresado es: {{$nombre}}</h4>
        @endif
    </div>
</x-app-layout>