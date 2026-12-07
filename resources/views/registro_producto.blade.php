@extends('app')

@section('Content')
    <div class="form-container">
        <h2>Registrar Nuevo Producto</h2>
        
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('productos.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Nombre del Producto</label>
                <input type="text" name="nombre" placeholder="Ej. Laptop Dell" required>
            </div>
            
            <div class="form-group">
                <label>Precio (MXN)</label>
                <input type="number" name="precio" step="0.01" placeholder="0.00" required>
            </div>
            
            <button type="submit" class="btn-submit">Guardar Producto</button>
        </form>
    </div>
@endsection