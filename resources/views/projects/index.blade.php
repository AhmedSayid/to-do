{{-- resources/views/projects/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="soft-card p-3">
                    <h5 class="mb-3">إنشاء مشروع</h5>
                    <form action="{{ route('projects.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">اسم المشروع</label>
                            <input name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الأهمية</label>
                            <select name="priority" class="form-select">
                                <option value="low">منخفضة</option>
                                <option value="medium" selected>متوسطة</option>
                                <option value="high">عالية</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">لون المشروع</label>
                            <input type="color" name="color" class="form-control form-control-color" value="#3b82f6"
                                title="اختر لونًا">
                        </div>
                        <button class="btn btn-primary w-100">حفظ</button>
                    </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="soft-card p-3">
                    <h5 class="mb-3">مشاريعك</h5>
                    <div class="list-group">
                        {{-- resources/views/projects/index.blade.php --}}
                        @foreach ($projects as $project)
                            <a href="{{ route('projects.show', $project) }}"
                                class="list-group-item list-group-item-action list-project">
                                <span class="left">
                                    <span class="proj-dot" style="background: {{ $project->color }}"></span>
                                    {{ $project->name }}
                                </span>
                                <span
                                    class="badge badge-prio {{ $project->priority }}">{{ strtoupper($project->priority) }}</span>
                            </a>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
