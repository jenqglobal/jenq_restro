@extends('admin.layouts.main')

@section('title', 'Edit Menu Item - JenQ Restro')
@section('page_title', 'Edit Menu Item')
@section('page_subtitle', $item->name)

@section('styles')
<style>
    .edit-layout {
        max-width: 800px;
        margin: 0 auto;
    }

    .form-card {
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: var(--space-6);
    }

    .form-group {
        margin-bottom: var(--space-5);
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: var(--space-2);
        color: var(--text-primary);
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        font-size: 14px;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-4);
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: var(--space-2);
    }

    .checkbox-group input {
        width: 18px;
        height: 18px;
    }

    .btn-row {
        display: flex;
        gap: var(--space-3);
        margin-top: var(--space-6);
        padding-top: var(--space-5);
        border-top: 1px solid var(--border);
    }

    .btn {
        padding: 12px 24px;
        border-radius: var(--radius-md);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        border: none;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: var(--primary-hover);
    }

    .btn-secondary {
        background: var(--gray-100);
        color: var(--text-primary);
    }
</style>
@endsection

@section('content')
<form method="POST" action="/admin/menu/items/{{ $item->id }}" class="edit-layout">
    @csrf
    @method('PUT')
    
    <div class="form-card">
        <div class="form-group">
            <label>Item Name</label>
            <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $cat->id == $item->category_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Price (£)</label>
                <input type="number" name="price" class="form-control" value="{{ $item->price }}" step="0.01" required>
            </div>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $item->description }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Preparation Time (minutes)</label>
                <input type="number" name="preparation_time" class="form-control" value="{{ $item->preparation_time ?? 15 }}">
            </div>
            <div class="form-group">
                <label>Cost Price (£) <small>(optional)</small></label>
                <input type="number" name="cost_price" class="form-control" value="{{ $item->cost_price ?? 0 }}" step="0.01">
            </div>
        </div>

        <div class="form-group checkbox-group">
            <input type="checkbox" name="is_featured" id="is_featured" {{ $item->is_featured ? 'checked' : '' }}>
            <label for="is_featured" style="margin:0">Featured Item</label>
        </div>

        <div class="form-group checkbox-group">
            <input type="checkbox" name="is_available" id="is_available" {{ $item->is_available ? 'checked' : '' }}>
            <label for="is_available" style="margin:0">Available for Order</label>
        </div>

        <div class="btn-row">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/admin/menu" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</form>
@endsection