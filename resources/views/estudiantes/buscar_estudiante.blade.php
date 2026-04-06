@extends('components.app')

@section('content')

<x-titulos>
    <x-slot name="titulo">Buscar Estudiante</x-slot>
    <x-slot name="modulo">Estudiantes / Buscar Estudiante</x-slot>
</x-titulos>


<div class="contenedor">

    <div class="main  d-flex align-items-center justify-content-center">
        <form action="#" class="d-flex" method="GET">
            @csrf
                <div class="p-3 d-flex align-items-center">
                    <label for="cedula" class="fs-5 form-label">Ingrese la cédula del estudiante</label>
                </div>

                <div class="p-3 d-flex align-items-center">
                    <input type="number" name="cedula" id="cedula" class="form-control " onkeydown="caracteresCedula(event)">
                </div>

                <input type="submit" value="Buscar" class="m-3 boton">
        </form>
    </div>
</div>

@endsection

@section('scripts')

    @if (session('error'))
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "{{session('error')}}"
            });
        </script>
        @php
            session()->forget('error');
        @endphp
    @endif
@endsection