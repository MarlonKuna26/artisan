
@section ('content')
<div class="table table-bordered">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>id</th>
                <th>Cedula</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Direccion</th>
                <th>Telefono</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alumnos as $alumno)
            <tr>
                <td>{{ $alumno->id }}</td>
                <td>{{ $alumno->cedula }}</td>
                <td>{{ $alumno->nombre }}</td>
                <td>{{ $alumno->apellido }}</td>
                <td>{{ $alumno->direccion }}</td>
                <td>{{ $alumno->telefono }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>