@extends('layout')

@section('title', 'Edit Tugas')
@section('heading', 'Edit Tugas')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="name" class="form-label">Nama Tugas</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $task->name) }}" maxlength="255" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="3" maxlength="1000" required>{{ old('description', $task->description) }}</textarea>
                @error('description') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-control">
                    @foreach (['pending', 'completed'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $task->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="actions">
                <button type="submit" class="btn-solid theme-primary">Simpan</button>
                <a href="{{ route('tasks.index') }}" class="btn-outline theme-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
