@extends('app')

@section('Content')
    <div class="form-container">
        <h2>Registro de Cliente</h2>
        
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>

            <div class="form-group">
                <label>Apellido Paterno:</label>
                <input type="text" name="apaterno" required>
            </div>

            <div class="form-group">
                <label>Apellido Materno:</label>
                <input type="text" name="amaterno" required>
            </div>

            <div class="form-group">
                <label>Edad:</label>
                <input type="number" name="edad" required>
            </div>

            <div class="form-group">
                <label>Correo Electrónico:</label>
                <input type="email" name="correo" required>
            </div>

            <div class="form-group">
                <label>Teléfono:</label>
                <input type="text" name="telefono" required>
            </div>

            <button type="submit" class="btn-submit">Guardar Cliente</button>
        </form>
    </div>
@endsection