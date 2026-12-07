@extends('app')

@section('contenido')
    <h2>Bienvenido al Home</h2>
    <p>Este es el contenido principal.</p>
@endsection

@section('footer')
    @parent
    <p>Footer adicional desde home</p>
@endsection