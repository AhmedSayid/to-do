{{-- resources/views/projects/show.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row g-4">
            {{-- Sidebar المشاريع --}}
            <div class="col-md-3">
                <div class="soft-card p-3 sidebar">
                    <h6 class="mb-2 text-muted">المشاريع</h6>
                    <div class="list-group">
                        {{-- resources/views/projects/show.blade.php --}}
                        @foreach ($projects as $p)
                            <a href="{{ route('projects.show', $p) }}"
                                class="list-group-item list-group-item-action {{ $p->id === $project->id ? 'active' : '' }}">
                                <span class="proj-dot" style="background: {{ $p->color }}"></span>
                                {{ $p->name }}
                            </a>
                        @endforeach

                    </div>
                    <hr>
                    <form class="mt-2" method="POST" action="{{ route('tasks.store', $project) }}">
                        @csrf
                        <label class="form-label">مهمة جديدة</label>
                        <input name="title" class="form-control mb-2" placeholder="اسم المهمة" required>
                        <select name="stage" class="form-select mb-2">
                            <option value="todo">المطلوب</option>
                            <option value="in_progress">جاري التنفيذ</option>
                            <option value="done">تم التنفيذ</option> {{-- جديد --}}
                        </select>

                        <button class="btn btn-outline-primary w-100">إضافة</button>
                    </form>
                </div>
            </div>

            {{-- Kanban --}}
            <div class="col-md-9">
                <div class="soft-card p-3">
                    {{-- resources/views/projects/show.blade.php داخل الهيدر --}}
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="proj-dot" style="background: {{ $project->color }}"></span>
                            <h4 class="mb-0">{{ $project->name }}</h4>
                        </div>
                        <span class="badge badge-prio {{ $project->priority }}">{{ strtoupper($project->priority) }}</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <h6 class="mb-2">المطلوب</h6>
                            <div id="col-todo" class="kanban-col">
                                @foreach ($todo as $t)
                                    <div class="task-item" data-id="{{ $t->id }}">{{ $t->title }}</div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="mb-2">جاري التنفيذ</h6>
                            <div id="col-inprogress" class="kanban-col">
                                @foreach ($inProgress as $t)
                                    <div class="task-item" data-id="{{ $t->id }}">{{ $t->title }}</div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="mb-2">تم التنفيذ</h6>
                            <div id="col-done" class="kanban-col">
                                @foreach ($done as $t)
                                    <div class="task-item" data-id="{{ $t->id }}">{{ $t->title }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    {{-- JS للسحب والإفلات + حفظ الترتيب --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const saveOrder = (stage, container) => {
                const ids = Array.from(container.querySelectorAll('.task-item')).map(e => e.dataset.id);
                fetch("{{ route('tasks.reorder', $project) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        stage: stage,
                        task_ids: ids
                    })
                }).catch(() => alert('حدث خطأ أثناء الحفظ'));
            };

            const todo = document.getElementById('col-todo');
            const inProg = document.getElementById('col-inprogress');
            const done = document.getElementById('col-done');

            const common = {
                group: 'kanban',
                animation: 150,
                onEnd: function(evt) {
                    const to = evt.to.id === 'col-todo' ?
                        'todo' :
                        evt.to.id === 'col-inprogress' ?
                        'in_progress' :
                        'done';
                    saveOrder(to, evt.to);
                    // كمان احفظ العمود اللي اتسحب منه
                    const from = evt.from.id === 'col-todo' ?
                        'todo' :
                        evt.from.id === 'col-inprogress' ?
                        'in_progress' :
                        'done';
                    saveOrder(from, evt.from);
                }
            };

            new Sortable(todo, common);
            new Sortable(inProg, common);
            new Sortable(done, common);

        });
    </script>
@endsection
