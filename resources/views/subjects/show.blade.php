<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Notas: {{ $subject->name }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary mb-3">⬅ Volver a Materias</a>
        
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0 text-center">Calificaciones de {{ $subject->name }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('grades.store', $subject->id) }}" method="POST" class="row g-3 border-bottom pb-4 mb-4">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label small">Tipo de Actividad</label>
                        <select name="type" class="form-select" required>
                            <option value="Tarea">Tarea</option>
                            <option value="Actividad">Actividad</option>
                            <option value="Examen Rápido">Examen Rápido</option>
                            <option value="Examen Parcial">Examen Parcial</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Calificación</label>
                        <input type="number" step="0.1" name="score" class="form-control" placeholder="0-100" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Fecha</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Comentario (Opcional)</label>
                        <input type="text" name="comment" class="form-control" placeholder="Nota extra...">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">➕</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Tipo</th>
                                <th>Nota</th>
                                <th>Fecha</th>
                                <th>Comentario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subject->grades as $grade)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $grade->type }}</span></td>
                                <td><h5 class="mb-0">{{ $grade->score }}</h5></td>
                                <td>{{ $grade->date }}</td>
                                <td><small class="text-muted">{{ $grade->comment }}</small></td>
                                <td>
                                    <form action="{{ route('grades.destroy', $grade->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Borrar esta nota?')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>