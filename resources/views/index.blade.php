@extends('layout')

@section('content')
<div class="card">
    <div class="card-body">
        <h5>Tambah Tugas</h5>
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <div class="field">
                <label for="name" class="form-label">Nama Tugas</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" maxlength="255" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="3" maxlength="1000" required>{{ old('description') }}</textarea>
                @error('description') <div class="error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn-solid theme-primary">Tambah</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Daftar Tugas</h5>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr><th>Nama Tugas</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td><strong>{{ $task->name }}</strong></td>
                        <td>{{ $task->description }}</td>
                        <td>
                            <span class="badge {{ $task->status === 'completed' ? 'theme-success' : 'theme-warning' }}">{{ $task->status }}</span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn-outline theme-primary btn-sm">Edit</a>
                                <form action="{{ route('tasks.delete', $task->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-outline theme-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center">Belum ada tugas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
